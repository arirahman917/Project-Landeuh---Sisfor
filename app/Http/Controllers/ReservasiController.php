<?php

namespace App\Http\Controllers;

use App\Mail\BookingSuccessMail;
use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\DateSetting;
use App\Services\BookingRescheduleService;
use App\Services\MidtransService;
use App\Services\WhatsAppService;
use App\Support\BookingPaymentSchema;
use App\Support\ReservationAvailability;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ReservasiController extends Controller
{
    public function __construct(
        private readonly MidtransService $midtrans,
        private readonly BookingRescheduleService $rescheduleService
    ) {
    }

    /**
     * Menyimpan data booking awal dengan status 'pending'.
     */
    public function store(Request $request)
    {
        try {
            BookingPaymentSchema::ensureColumns();
            ReservationAvailability::expireStalePendingBookings();

            // Normalisasi nomor telepon: hapus karakter spasi, tanda strip (-), dan kurung
            if ($request->has('pemesan_telp')) {
                $cleanedPhone = preg_replace('/[\s\-\(\)]/', '', (string) $request->input('pemesan_telp'));
                $request->merge(['pemesan_telp' => $cleanedPhone]);
            }

            $validated = $request->validate([
                'booking_no' => 'nullable|string|max:255',
                'accommodation_id' => 'nullable|exists:accommodations,id',
                'corporate_package_id' => 'nullable|exists:corporate_packages,id',
                'pemesan_nama' => 'required|string|max:255',
                'pemesan_telp' => [
                    'required',
                    'string',
                    'regex:/^(08[0-9]{8,11}|(\+62|62)[0-9]{9,12})$/',
                ],
                'pemesan_email' => 'required|email|max:255',
                'nama_tamu' => 'required|string|max:255',
                'check_in_date' => 'required|string',
                'malam' => 'required|integer|min:1',
                'tambahan_anak' => 'nullable|integer|min:0',
                'tambahan_dewasa' => 'nullable|integer|min:0',
                'jumlah_pax' => 'nullable|integer|min:25|max:150',
                'total' => 'required',
                'metode_pembayaran' => 'nullable|string|max:255',
            ], [
                'pemesan_telp.required' => 'Nomor Handphone (WhatsApp) wajib diisi.',
                'pemesan_telp.regex' => 'Nomor Handphone (WhatsApp) harus diawali 08 atau +62 dengan 10-15 digit angka yang valid.',
            ]);

            if (empty($validated['accommodation_id']) && empty($validated['corporate_package_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Harus memilih akomodasi atau paket corporate.',
                ], 400);
            }

            $isCorporate = !empty($validated['corporate_package_id']);

            // Parsing tanggal check-in dari format Indonesia ke YYYY-MM-DD
            $checkInDate = $this->parseIndonesianDate($validated['check_in_date']);
            $malam = intval($validated['malam']);
            $checkOutDate = $checkInDate->copy()->addDays($malam);

            if ($isCorporate) {
                $target = CorporatePackage::findOrFail($validated['corporate_package_id']);
            } else {
                $target = Accommodation::findOrFail($validated['accommodation_id']);
            }

            $scope = ReservationAvailability::resolveScope($target, $isCorporate);
            $globalLibur = DateSetting::where('type', 'libur_landeuh')->get();
            $effectiveBlocked = $this->resolveEffectiveBlockedPeriods($target, $isCorporate);

            $tambahanAnak = $isCorporate ? 0 : intval($validated['tambahan_anak'] ?? 0);
            $tambahanDewasa = $isCorporate ? 0 : intval($validated['tambahan_dewasa'] ?? 0);
            $jumlahPax = isset($validated['jumlah_pax']) ? intval($validated['jumlah_pax']) : null;

            // Hitung nominal otoritatif dari harga DB dan pengaturan tanggal agar nominal valid & anti-tampering
            $serverTotal = $this->calculateAuthoritativeTotal(
                $target,
                $isCorporate,
                $checkInDate,
                $malam,
                $tambahanAnak,
                $tambahanDewasa,
                $jumlahPax
            );
            $clientTotalStr = str_replace(['IDR', '.', ',', ' '], '', (string) $validated['total']);
            $clientTotal = floatval($clientTotalStr);
            $total = $serverTotal > 0 ? $serverTotal : $clientTotal;

            $draftKey = $this->draftSessionKey($isCorporate, (int) $target->id, $checkInDate->format('Y-m-d'), $malam);

            $txResult = DB::transaction(function () use (
                $request,
                $validated,
                $isCorporate,
                $target,
                $scope,
                $globalLibur,
                $effectiveBlocked,
                $checkInDate,
                $checkOutDate,
                $malam,
                $tambahanAnak,
                $tambahanDewasa,
                $jumlahPax,
                $total,
                $draftKey
            ): array {
                ReservationAvailability::lockInventoryScope($scope);

                // Prioritaskan booking_no dari payload; jika kosong, hanya gunakan draft overview yang belum disubmit.
                $candidateBookingNo = trim((string) ($validated['booking_no'] ?? ''));
                if ($candidateBookingNo === '') {
                    $sessionDraftNo = trim((string) $request->session()->get($draftKey, ''));
                    if ($sessionDraftNo !== '' && $request->session()->get('overview_draft_unsubmitted.' . $sessionDraftNo, false)) {
                        $candidateBookingNo = $sessionDraftNo;
                    }
                }
                $existingPending = $this->findReusablePendingBooking(
                    $candidateBookingNo,
                    $isCorporate,
                    (int) $target->id,
                    lockForUpdate: true
                );

                // Validasi Pencegahan Double Booking (Ketersediaan Slot Kamar / Paket Corporate)
                $unavailableError = $this->findUnavailableNightMessage(
                    $target,
                    $isCorporate,
                    $checkInDate,
                    $checkOutDate,
                    $globalLibur,
                    $effectiveBlocked,
                    $existingPending?->id,
                    $scope
                );

                if ($unavailableError !== null) {
                    return [
                        'error' => $unavailableError,
                    ];
                }

                if ($existingPending) {
                    $amountChanged = (int) round((float) $existingPending->total) !== (int) round((float) $total);
                    $datesChanged = $existingPending->check_in_date?->format('Y-m-d') !== $checkInDate->format('Y-m-d')
                        || $existingPending->check_out_date?->format('Y-m-d') !== $checkOutDate->format('Y-m-d');

                    $existingPending->pemesan_nama = $validated['pemesan_nama'];
                    $existingPending->pemesan_telp = $validated['pemesan_telp'];
                    $existingPending->pemesan_email = $validated['pemesan_email'];
                    $existingPending->nama_tamu = $validated['nama_tamu'];
                    $existingPending->check_in_date = $checkInDate->format('Y-m-d');
                    $existingPending->check_out_date = $checkOutDate->format('Y-m-d');
                    $existingPending->malam = $malam;
                    $existingPending->jumlah_pax = $jumlahPax;
                    $existingPending->tambahan_anak = $tambahanAnak;
                    $existingPending->tambahan_dewasa = $tambahanDewasa;
                    $existingPending->total = $total;

                    if ($amountChanged || $datesChanged) {
                        $existingPending->midtrans_order_id = null;
                        $existingPending->midtrans_transaction_id = null;
                        $existingPending->payment_payload = null;
                    }

                    $existingPending->save();
                    return ['booking' => $existingPending];
                }

                $created = Booking::create([
                    'no_pesanan' => $this->generateUniqueBookingNo(),
                    'accommodation_id' => $isCorporate ? null : $validated['accommodation_id'],
                    'corporate_package_id' => $isCorporate ? $validated['corporate_package_id'] : null,
                    'pemesan_nama' => $validated['pemesan_nama'],
                    'pemesan_telp' => $validated['pemesan_telp'],
                    'pemesan_email' => $validated['pemesan_email'],
                    'nama_tamu' => $validated['nama_tamu'],
                    'check_in_date' => $checkInDate->format('Y-m-d'),
                    'check_out_date' => $checkOutDate->format('Y-m-d'),
                    'malam' => $malam,
                    'jumlah_pax' => $jumlahPax,
                    'tambahan_anak' => $tambahanAnak,
                    'tambahan_dewasa' => $tambahanDewasa,
                    'total' => $total,
                    'metode_pembayaran' => $validated['metode_pembayaran'] ?? 'pending',
                    'payment_expired_at' => Carbon::now()->addMinutes(MidtransService::PAYMENT_TIMEOUT_MINUTES),
                    'status' => 'pending',
                ]);

                return ['booking' => $created];
            });

            if (!empty($txResult['error'])) {
                return response()->json([
                    'success' => false,
                    'message' => $txResult['error'],
                ], 400);
            }

            $booking = $txResult['booking'];
            $this->forgetDraftFromSession($request, $booking->no_pesanan);

            return response()->json([
                'success' => true,
                'message' => 'Pemesanan berhasil dibuat di database MySQL',
                'booking' => [
                    'id' => $booking->id,
                    'no_pesanan' => $booking->no_pesanan,
                    'total' => $booking->total,
                    'created_at' => $booking->created_at->toIso8601String(),
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan pemesanan: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Menampilkan halaman overview / pengisian data pemesan (langkah 1) sekaligus mengunci slot sebagai pending.
     */
    public function showOverview(Request $request, $id)
    {
        BookingPaymentSchema::ensureColumns();
        ReservationAvailability::expireStalePendingBookings();

        $isCorporate = $request->query('is_corporate') == '1';
        $accommodation = $isCorporate
            ? CorporatePackage::findOrFail($id)
            : Accommodation::findOrFail($id);

        $pendingBooking = null;
        $bookingNo = trim((string) $request->query('booking_no', ''));
        if ($bookingNo !== '') {
            $candidate = Booking::where('no_pesanan', $bookingNo)->first();
            if ($candidate) {
                $sameTarget = $isCorporate
                    ? (int) $candidate->corporate_package_id === (int) $id
                    : (int) $candidate->accommodation_id === (int) $id;

                if ($sameTarget) {
                    if ($this->isPaidOrRescheduledStatus($candidate->status)) {
                        return redirect()->route('reservasi.konfirmasi', ['booking_no' => $candidate->no_pesanan]);
                    }
                    if ($candidate->status === 'pending' && $this->isBookingExpired($candidate)) {
                        $this->markBookingFailedIfPending($candidate);
                    } elseif ($candidate->status === 'pending') {
                        $pendingBooking = $candidate;
                    }
                }
            }
        }

        $checkinParam = $request->query('checkin');
        $malam = max(1, intval($request->query('malam') ?? ($pendingBooking?->malam ?? 1)));

        try {
            if ($checkinParam) {
                $checkInDate = Carbon::parse($checkinParam);
            } elseif ($pendingBooking && $pendingBooking->check_in_date) {
                $checkInDate = Carbon::parse($pendingBooking->check_in_date);
            } else {
                $checkInDate = Carbon::now();
            }
        } catch (Exception $e) {
            $checkInDate = Carbon::now();
        }

        $checkOutDate = $checkInDate->copy()->addDays($malam);
        $checkInYmd = $checkInDate->format('Y-m-d');
        $jumlahPax = $isCorporate
            ? max(25, intval($request->query('pax') ?? ($pendingBooking?->jumlah_pax ?? 25)))
            : null;
        $draftKey = $this->draftSessionKey($isCorporate, (int) $id, $checkInYmd, $malam);

        if (!$pendingBooking) {
            $sessionDraftNo = trim((string) $request->session()->get($draftKey, ''));
            if ($sessionDraftNo !== '' && $request->session()->get('overview_draft_unsubmitted.' . $sessionDraftNo, false)) {
                $pendingBooking = $this->findReusablePendingBooking($sessionDraftNo, $isCorporate, (int) $id);
                if (!$pendingBooking) {
                    $request->session()->forget($draftKey);
                    $request->session()->forget('overview_draft_unsubmitted.' . $sessionDraftNo);
                }
            }
        }

        $slotUnavailableMessage = null;
        if (!$pendingBooking) {
            $scope = ReservationAvailability::resolveScope($accommodation, $isCorporate);
            $globalLibur = DateSetting::where('type', 'libur_landeuh')->get();
            $effectiveBlocked = $this->resolveEffectiveBlockedPeriods($accommodation, $isCorporate);
            $initialTotal = $this->calculateAuthoritativeTotal(
                $accommodation,
                $isCorporate,
                $checkInDate,
                $malam,
                0,
                0,
                $jumlahPax
            );
            $authUser = Auth::user();

            $draftResult = DB::transaction(function () use (
                $accommodation,
                $isCorporate,
                $scope,
                $globalLibur,
                $effectiveBlocked,
                $checkInDate,
                $checkOutDate,
                $malam,
                $jumlahPax,
                $initialTotal,
                $authUser
            ): array {
                ReservationAvailability::lockInventoryScope($scope);

                $unavailableError = $this->findUnavailableNightMessage(
                    $accommodation,
                    $isCorporate,
                    $checkInDate,
                    $checkOutDate,
                    $globalLibur,
                    $effectiveBlocked,
                    null,
                    $scope
                );

                if ($unavailableError !== null) {
                    return ['error' => $unavailableError];
                }

                $created = Booking::create([
                    'no_pesanan' => $this->generateUniqueBookingNo(),
                    'accommodation_id' => $isCorporate ? null : (int) $accommodation->id,
                    'corporate_package_id' => $isCorporate ? (int) $accommodation->id : null,
                    'pemesan_nama' => (string) ($authUser->name ?? ''),
                    'pemesan_telp' => (string) ($authUser->phone ?? ''),
                    'pemesan_email' => (string) ($authUser->email ?? ''),
                    'nama_tamu' => (string) ($authUser->name ?? ''),
                    'check_in_date' => $checkInDate->format('Y-m-d'),
                    'check_out_date' => $checkOutDate->format('Y-m-d'),
                    'malam' => $malam,
                    'jumlah_pax' => $jumlahPax,
                    'tambahan_anak' => 0,
                    'tambahan_dewasa' => 0,
                    'total' => $initialTotal,
                    'metode_pembayaran' => 'pending',
                    'payment_expired_at' => Carbon::now()->addMinutes(MidtransService::PAYMENT_TIMEOUT_MINUTES),
                    'status' => 'pending',
                ]);

                return ['booking' => $created];
            });

            if (!empty($draftResult['booking'])) {
                $pendingBooking = $draftResult['booking'];
                $request->session()->put($draftKey, $pendingBooking->no_pesanan);
                $request->session()->put('overview_draft_unsubmitted.' . $pendingBooking->no_pesanan, true);
            } else {
                $slotUnavailableMessage = $draftResult['error'] ?? 'Tanggal atau unit yang dipilih sudah terpesan.';
            }
        } elseif ($isCorporate && $request->filled('pax') && (int) $pendingBooking->jumlah_pax !== $jumlahPax) {
            $pendingBooking->jumlah_pax = $jumlahPax;
            $pendingBooking->total = $this->calculateAuthoritativeTotal(
                $accommodation,
                true,
                $checkInDate,
                $malam,
                0,
                0,
                $jumlahPax
            );
            $pendingBooking->save();
        }

        $isDraftSubmitted = false;
        if ($pendingBooking) {
            $isMarkedUnsubmitted = (bool) $request->session()->get('overview_draft_unsubmitted.' . $pendingBooking->no_pesanan, false);
            $hasDetails = trim((string) $pendingBooking->pemesan_nama) !== ''
                && trim((string) $pendingBooking->pemesan_telp) !== ''
                && trim((string) $pendingBooking->pemesan_email) !== ''
                && trim((string) $pendingBooking->nama_tamu) !== '';
            $isDraftSubmitted = $hasDetails && !$isMarkedUnsubmitted;
        }

        $remainingSlots = ReservationAvailability::remainingSlotsForRange(
            $accommodation,
            $isCorporate,
            $checkInDate,
            $checkOutDate,
            $pendingBooking?->id
        );
        $dateSettings = DateSetting::all();

        return response()
            ->view('reservasi.overview', [
                'id' => $id,
                'accommodation' => $accommodation,
                'dateSettings' => $dateSettings,
                'remainingSlots' => $remainingSlots,
                'totalSlots' => $accommodation->slot,
                'isCorporate' => $isCorporate,
                'pendingBooking' => $pendingBooking,
                'isDraftSubmitted' => $isDraftSubmitted,
                'slotUnavailableMessage' => $slotUnavailableMessage,
                'resolvedCheckin' => $checkInYmd,
                'resolvedMalam' => $malam,
            ])
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Menampilkan halaman pemilihan metode pembayaran.
     */
    public function showMetode(Request $request, $id)
    {
        BookingPaymentSchema::ensureColumns();

        $booking = $this->resolveBookingFromRequest($request, pendingOnlyFallback: true);
        if ($booking) {
            if ($this->isPaidOrRescheduledStatus($booking->status)) {
                return redirect()->route('reservasi.konfirmasi', ['booking_no' => $booking->no_pesanan]);
            }
            if ($booking->status === 'failed' || $this->isBookingExpired($booking)) {
                $this->markBookingFailedIfPending($booking);
                return redirect()->route('reservasi.konfirmasi', [
                    'booking_no' => $booking->no_pesanan,
                    'status' => 'failed',
                ]);
            }
        }

        $midtransConfig = $this->midtrans->resolveConfig();
        $bookingNominal = $booking ? (int) round((float) $booking->total) : null;
        $activeMethodLabels = [
            'Mandiri Virtual Account',
            'BRI Virtual Account',
            'BNI Virtual Account',
            'BSI Virtual Account',
            'CIMB Niaga Virtual Account',
            'PermataBank Virtual Account',
            'QRIS',
            'GoPay',
        ];
        $methodEligibility = [];
        foreach ($activeMethodLabels as $methodLabel) {
            $methodEligibility[$methodLabel] = $this->midtrans->evaluateMethodEligibility($methodLabel, $bookingNominal);
        }

        return response()
            ->view('reservasi.metode', [
                'id' => $id,
                'booking' => $booking,
                'midtransConfig' => $midtransConfig,
                'methodEligibility' => $methodEligibility,
            ])
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Menampilkan salah satu halaman instruksi pembayaran kustom (Production UI/UX + Midtrans Core API).
     */
    public function showPaymentPage(Request $request, string $page)
    {
        BookingPaymentSchema::ensureColumns();

        $pageMap = [
            'virtual-account' => ['view' => 'payment.virtual-account', 'query' => 'va', 'default' => 'BNI Virtual Account'],
            'atm' => ['view' => 'payment.atm', 'query' => null, 'default' => 'ATM'],
            'minimarket' => ['view' => 'payment.minimarket', 'query' => 'market', 'default' => 'Alfamart / Alfamidi'],
            'qris' => ['view' => 'payment.qris', 'query' => null, 'default' => 'QRIS'],
            'e-wallet' => ['view' => 'payment.e-wallet', 'query' => 'wallet', 'default' => 'GoPay'],
        ];

        abort_unless(isset($pageMap[$page]), 404);
        $meta = $pageMap[$page];

        $booking = $this->resolveBookingFromRequest($request, pendingOnlyFallback: true);
        $midtransConfig = $this->midtrans->resolveConfig();
        $paymentError = null;

        if ($booking) {
            if ($this->isPaidOrRescheduledStatus($booking->status)) {
                return redirect()->route('reservasi.konfirmasi', ['booking_no' => $booking->no_pesanan]);
            }
            if ($booking->status === 'failed' || $this->isBookingExpired($booking)) {
                $this->markBookingFailedIfPending($booking);
                return redirect()->route('reservasi.konfirmasi', [
                    'booking_no' => $booking->no_pesanan,
                    'status' => 'failed',
                ]);
            }

            if ($midtransConfig['is_production']) {
                $queryMethod = $meta['query'] ? $request->query($meta['query']) : null;
                $targetMethod = $queryMethod ?: ($booking->metode_pembayaran && $booking->metode_pembayaran !== 'pending' ? $booking->metode_pembayaran : $meta['default']);
                $spec = $this->midtrans->resolveMethodSpec($targetMethod);

                if ($spec['route'] !== 'payment.' . $page) {
                    $targetMethod = $queryMethod ?: $meta['default'];
                    $spec = $this->midtrans->resolveMethodSpec($targetMethod);
                }

                $payload = is_array($booking->payment_payload) ? $booking->payment_payload : [];
                $needsCharge = empty($payload)
                    || ($payload['method_key'] ?? null) !== $spec['key']
                    || ($payload['environment'] ?? null) !== 'production'
                    || (int) ($payload['gross_amount'] ?? 0) !== (int) round((float) $booking->total);

                if ($needsCharge) {
                    $initRes = $this->midtrans->initiatePayment($booking, $targetMethod);
                    if ($initRes['success']) {
                        $booking->refresh();
                    } else {
                        $paymentError = $initRes['message'] ?? 'Gagal menghubungi Midtrans Production.';
                    }
                }
            }
        }

        $paymentData = $booking && is_array($booking->payment_payload) ? $booking->payment_payload : [];
        $remainingSeconds = $this->getRemainingSeconds($booking);
        $backUrl = $booking ? $this->buildResumePaymentUrl($booking) : '/pesanan';

        return response()
            ->view($meta['view'], [
                'booking' => $booking,
                'paymentData' => $paymentData,
                'remainingSeconds' => $remainingSeconds,
                'midtransConfig' => $midtransConfig,
                'paymentError' => $paymentError,
                'backUrl' => $backUrl ?? '/pesanan',
            ])
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Menampilkan halaman konfirmasi status pembayaran.
     */
    public function showKonfirmasi(Request $request)
    {
        BookingPaymentSchema::ensureColumns();

        $booking = $this->resolveBookingFromRequest($request, pendingOnlyFallback: false);
        $resumePaymentUrl = $booking ? $this->buildResumePaymentUrl($booking) : null;
        $splitSiblings = $booking ? Booking::findSplitSiblings($booking) : collect();

        return view('reservasi.konfirmasi', compact('booking', 'resumePaymentUrl', 'splitSiblings'));
    }

    /**
     * Proxy unduhan gambar QRIS Midtrans agar terunduh langsung sebagai file PNG.
     */
    public function downloadQrisImage(string $no_pesanan)
    {
        BookingPaymentSchema::ensureColumns();

        $booking = Booking::where('no_pesanan', $no_pesanan)->firstOrFail();
        $qrUrl = is_array($booking->payment_payload) ? ($booking->payment_payload['qr_url'] ?? null) : null;

        if ($qrUrl) {
            $bytes = $this->midtrans->fetchQrisImage($qrUrl);
            if ($bytes !== null) {
                return response($bytes, 200, [
                    'Content-Type' => 'image/png',
                    'Content-Disposition' => 'attachment; filename="QRIS-' . $booking->no_pesanan . '.png"',
                ]);
            }
        }

        $fallbackPath = public_path('images/partner-pembayaran/qris-code.png');
        if (file_exists($fallbackPath)) {
            return response()->download($fallbackPath, 'QRIS-' . $booking->no_pesanan . '.png');
        }

        abort(404, 'Kode QRIS tidak tersedia.');
    }

    /**
     * Memperbarui status pesanan (misal: 'pending' -> 'success', atau aksi admin reschedule).
     */
    public function updateStatus(Request $request)
    {
        try {
            BookingPaymentSchema::ensureColumns();

            $validated = $request->validate([
                'no_pesanan' => 'required|string|exists:bookings,no_pesanan',
                'status' => 'required|string|in:success,failed,pending,refund_pending,refunded,refund_rejected,reschedule_pending,rescheduled,reschedule_rejected',
                'metode_pembayaran' => 'nullable|string',
            ]);

            $booking = Booking::where('no_pesanan', $validated['no_pesanan'])->firstOrFail();

            $protectedStatuses = ['refund_pending', 'refunded', 'refund_rejected', 'reschedule_pending', 'rescheduled', 'reschedule_rejected'];
            $incomingStatus = $validated['status'];
            if (in_array($booking->status, $protectedStatuses, true) && in_array($incomingStatus, ['success', 'failed'], true)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Status tidak diubah karena booking sudah dalam proses refund/reschedule.',
                    'booking' => $booking,
                ]);
            }

            if ($booking->status === 'failed' && $incomingStatus === 'success') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pembayaran ditolak karena pesanan telah dibatalkan (melewati batas waktu).',
                    'booking' => $booking,
                ], 400);
            }

            $isAdmin = $this->isApprovedAdmin();
            $adminOnlyStatuses = ['rescheduled', 'reschedule_rejected', 'refunded', 'refund_rejected'];
            if (!$isAdmin && in_array($incomingStatus, $adminOnlyStatuses, true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak: Status ini hanya dapat diubah oleh Admin.',
                ], 403);
            }

            if (!$isAdmin && $booking->status === 'success' && $incomingStatus === 'failed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan yang sudah lunas tidak dapat dibatalkan.',
                    'booking' => $booking,
                ], 400);
            }

            if ($booking->status === 'failed' && $incomingStatus === 'failed') {
                return response()->json([
                    'success' => true,
                    'message' => 'Pesanan sudah berstatus dibatalkan.',
                    'booking' => $booking,
                ]);
            }

            $isTransitioning = ($booking->status === 'pending' && $incomingStatus === 'success');
            $midtransConfig = $this->midtrans->resolveConfig();

            // Di mode Production, pemesan non-admin tidak boleh memaksa pending -> success tanpa verifikasi Midtrans
            if ($isTransitioning && !$isAdmin && $midtransConfig['is_production']) {
                $orderIdToCheck = $booking->midtrans_order_id ?: $booking->no_pesanan;
                $midStatus = $this->midtrans->getTransactionStatus($orderIdToCheck);
                $trx = $midStatus['data'] ?? [];
                $mapped = !empty($midStatus['success']) ? $this->midtrans->mapMidtransStatus($trx) : 'pending';

                if ($mapped !== 'success' || !$this->midtrans->amountsMatch($booking, $trx['gross_amount'] ?? null)) {
                    return response()->json([
                        'success' => false,
                        'status' => $mapped,
                        'message' => 'Pembayaran belum terverifikasi oleh Midtrans.',
                        'booking' => $booking,
                    ], 402);
                }

                if (!empty($trx['transaction_id'])) {
                    $booking->midtrans_transaction_id = $trx['transaction_id'];
                }
            }

            Log::info('updateStatus called', [
                'no_pesanan' => $booking->no_pesanan,
                'old_status' => $booking->status,
                'new_status' => $incomingStatus,
                'isTransitioning' => $isTransitioning,
                'email' => $booking->pemesan_email,
            ]);

            if ($isTransitioning) {
                $didTransition = $this->transitionToSuccess(
                    $booking,
                    $booking->midtrans_transaction_id,
                    $validated['metode_pembayaran'] ?? null
                );
                $booking->refresh();

                if ($didTransition) {
                    if ($isAdmin) {
                        \App\Models\ActivityLog::log('Mengubah status pesanan #' . $booking->no_pesanan . ' menjadi success');
                    }
                    $this->sendSuccessNotifications($booking);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Status pembayaran berhasil diverifikasi di MySQL',
                    'booking' => $booking,
                ]);
            }

            if ($incomingStatus === 'rescheduled') {
                $originalNoPesanan = $booking->no_pesanan;
                $resultingBookings = collect([$booking]);

                if ($booking->reschedule_check_in || !empty($booking->reschedule_dates)) {
                    $dateSettings = DateSetting::all();
                    $txResult = DB::transaction(function () use ($booking, $validated, $dateSettings): array {
                        $locked = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();
                        if (!empty($validated['metode_pembayaran'])) {
                            $locked->metode_pembayaran = $validated['metode_pembayaran'];
                        }

                        $newNights = $locked->rescheduleNightDates();
                        if (empty($newNights)) {
                            $locked->reschedule_check_in = null;
                            $locked->reschedule_check_out = null;
                            $locked->reschedule_dates = null;
                            $locked->status = 'rescheduled';
                            $locked->save();

                            return ['bookings' => collect([$locked])];
                        }

                        $isCorporate = !is_null($locked->corporate_package_id);
                        $target = $isCorporate
                            ? CorporatePackage::findOrFail($locked->corporate_package_id)
                            : Accommodation::findOrFail($locked->accommodation_id);

                        $scope = ReservationAvailability::resolveScope($target, $isCorporate);
                        ReservationAvailability::lockInventoryScope($scope);

                        $unavailableReason = $this->rescheduleService->findUnavailableReason(
                            $newNights,
                            $target,
                            $isCorporate,
                            $locked->id,
                            $scope
                        );
                        if ($unavailableReason !== null) {
                            return ['error' => $unavailableReason];
                        }

                        $splitBookings = $this->rescheduleService->applyReschedule(
                            $locked,
                            $newNights,
                            $target,
                            $isCorporate,
                            $dateSettings
                        );

                        return ['bookings' => $splitBookings];
                    });

                    if (!empty($txResult['error'])) {
                        return response()->json([
                            'success' => false,
                            'message' => $txResult['error'],
                        ], 400);
                    }

                    $resultingBookings = $txResult['bookings'];
                    $booking = $resultingBookings->first();
                } else {
                    $booking->status = 'rescheduled';
                    if (!empty($validated['metode_pembayaran'])) {
                        $booking->metode_pembayaran = $validated['metode_pembayaran'];
                    }
                    $booking->save();
                    $resultingBookings = collect([$booking]);
                }

                if ($isAdmin) {
                    $detailSummary = $this->rescheduleService->formatScheduleLogSummary($resultingBookings);
                    $splitSuffix = $resultingBookings->count() > 1
                        ? " (dipecah menjadi {$resultingBookings->count()} pesanan: {$detailSummary})"
                        : '';
                    \App\Models\ActivityLog::log('Menyetujui pengajuan reschedule pesanan #' . $originalNoPesanan . $splitSuffix);
                }

                $this->rescheduleService->notifyRescheduleSuccess($resultingBookings);

                return response()->json([
                    'success' => true,
                    'message' => 'Status pembayaran berhasil diverifikasi di MySQL',
                    'booking' => $booking,
                    'bookings' => $resultingBookings->values(),
                    'split_count' => $resultingBookings->count(),
                ]);
            }

            $booking->status = $incomingStatus;
            if (!empty($validated['metode_pembayaran'])) {
                $booking->metode_pembayaran = $validated['metode_pembayaran'];
            }
            $booking->save();

            if ($incomingStatus === 'failed') {
                $this->forgetDraftFromSession($request, $booking->no_pesanan);
            }

            if ($incomingStatus === 'reschedule_rejected') {
                if ($isAdmin) {
                    \App\Models\ActivityLog::log('Menolak pengajuan reschedule pesanan #' . $booking->no_pesanan);
                }
            } else {
                if ($isAdmin) {
                    \App\Models\ActivityLog::log('Mengubah status pesanan #' . $booking->no_pesanan . ' menjadi ' . $incomingStatus);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Status pembayaran berhasil diverifikasi di MySQL',
                'booking' => $booking,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Memeriksa apakah session aktif merupakan admin dengan status approved.
     */
    private function isApprovedAdmin(): bool
    {
        if (!auth()->guard('admin')->check()) {
            return false;
        }

        $user = auth()->guard('admin')->user();
        return ($user->role ?? null) === 'admin' && ($user->status ?? null) === 'approved';
    }

    /**
     * Memeriksa status pembayaran dari user saat tombol 'Cek Status Pembayaran' diklik.
     */
    public function checkPaymentStatus(Request $request)
    {
        try {
            BookingPaymentSchema::ensureColumns();

            $validated = $request->validate([
                'no_pesanan' => 'required|string|exists:bookings,no_pesanan',
                'metode_pembayaran' => 'nullable|string',
            ]);

            $booking = Booking::where('no_pesanan', $validated['no_pesanan'])->firstOrFail();

            if (!empty($validated['metode_pembayaran']) && $booking->status === 'pending') {
                $booking->metode_pembayaran = $validated['metode_pembayaran'];
                $booking->save();
            }

            if ($this->isPaidOrRescheduledStatus($booking->status)) {
                return response()->json([
                    'success' => true,
                    'status' => $booking->status,
                    'message' => 'Pembayaran telah berhasil diverifikasi.',
                    'booking' => $booking,
                ]);
            }

            if ($booking->status === 'failed') {
                return response()->json([
                    'success' => false,
                    'status' => 'failed',
                    'message' => 'Pembayaran telah dibatalkan atau melewati batas waktu.',
                    'booking' => $booking,
                ]);
            }

            $orderIdToCheck = $booking->midtrans_order_id ?: $booking->no_pesanan;
            $midStatus = $this->midtrans->getTransactionStatus($orderIdToCheck);

            if (!empty($midStatus['success']) && !empty($midStatus['data'])) {
                $trx = $midStatus['data'];
                $mappedStatus = $this->midtrans->mapMidtransStatus($trx);

                if ($mappedStatus === 'success') {
                    if (!$this->midtrans->amountsMatch($booking, $trx['gross_amount'] ?? null)) {
                        Log::warning('Midtrans gross_amount mismatch during status check', [
                            'no_pesanan' => $booking->no_pesanan,
                            'expected' => $booking->total,
                            'received' => $trx['gross_amount'] ?? null,
                        ]);

                        return response()->json([
                            'success' => false,
                            'status' => 'pending',
                            'message' => 'Nominal pembayaran Midtrans tidak sesuai dengan total pesanan.',
                            'booking' => $booking,
                        ]);
                    }

                    $didTransition = $this->transitionToSuccess(
                        $booking,
                        $trx['transaction_id'] ?? null,
                        $validated['metode_pembayaran'] ?? null
                    );
                    $booking->refresh();

                    if ($didTransition) {
                        $this->sendSuccessNotifications($booking);
                    }

                    return response()->json([
                        'success' => true,
                        'status' => 'success',
                        'message' => 'Pembayaran telah berhasil diverifikasi via Midtrans.',
                        'booking' => $booking,
                    ]);
                }

                if ($mappedStatus === 'failed') {
                    $this->markBookingFailedIfPending($booking);
                    $booking->refresh();

                    return response()->json([
                        'success' => false,
                        'status' => 'failed',
                        'message' => 'Pembayaran telah dibatalkan atau kedaluwarsa.',
                        'booking' => $booking,
                    ]);
                }
            }

            if ($this->isBookingExpired($booking)) {
                $this->markBookingFailedIfPending($booking);
                $booking->refresh();

                return response()->json([
                    'success' => false,
                    'status' => 'failed',
                    'message' => 'Batas waktu pembayaran (30 menit) telah habis.',
                    'booking' => $booking,
                ]);
            }

            return response()->json([
                'success' => false,
                'status' => 'pending',
                'message' => 'Pembayaran belum terdeteksi. Pesanan Anda tetap tersimpan di menu Pesanan Saya (Belum Dibayar).',
                'booking' => $booking,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status' => 'pending',
                'message' => 'Gagal memeriksa status: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Endpoint Webhook Notification resmi dari Midtrans (Server-to-Server).
     */
    public function midtransNotification(Request $request)
    {
        BookingPaymentSchema::ensureColumns();

        $payload = $request->all();
        $orderId = trim((string) ($payload['order_id'] ?? ''));
        $isDashboardTestPing = str_starts_with($orderId, 'payment_notif_test')
            || str_contains(strtolower((string) ($payload['status_message'] ?? '')), 'payment_notif_test');

        $signatureValid = $this->midtrans->isValidNotificationSignature($payload);

        // Ping "Test notification URL" dari Midtrans Dashboard tidak menyentuh DB maupun email/WA
        if ($isDashboardTestPing) {
            Log::info('Midtrans dashboard test notification received', [
                'order_id' => $orderId ?: null,
                'signature_valid' => $signatureValid,
            ]);

            return response()->json([
                'success' => true,
                'signature_valid' => $signatureValid,
                'message' => 'Test notification acknowledged',
            ]);
        }

        if ($orderId === '') {
            Log::warning('Midtrans notification rejected: empty payload or missing order_id');
            return response()->json(['success' => false, 'message' => 'Invalid signature'], 403);
        }

        $booking = Booking::where('midtrans_order_id', $orderId)
            ->orWhere('no_pesanan', $orderId)
            ->first();

        $effectivePayload = $payload;

        if (!$signatureValid) {
            if (!$booking) {
                Log::warning('Midtrans notification rejected: invalid signature', [
                    'order_id' => $orderId,
                ]);
                return response()->json(['success' => false, 'message' => 'Invalid signature'], 403);
            }

            // Fallback verifikasi server-to-server ke API Status Midtrans memakai Server Key di .env
            $midStatus = $this->midtrans->getTransactionStatus($orderId);
            $apiData = $midStatus['data'] ?? [];
            $apiMapped = !empty($midStatus['success']) ? $this->midtrans->mapMidtransStatus($apiData) : 'pending';

            if (empty($midStatus['success']) || $apiMapped === 'pending') {
                Log::warning('Midtrans notification rejected: invalid signature', [
                    'order_id' => $orderId,
                ]);
                return response()->json(['success' => false, 'message' => 'Invalid signature'], 403);
            }

            // Gunakan data otoritatif langsung dari API Midtrans, bukan body request yang signature-nya tidak cocok
            $effectivePayload = $apiData;
        }

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found'], 404);
        }

        if (!$this->midtrans->amountsMatch($booking, $effectivePayload['gross_amount'] ?? null)) {
            Log::warning('Midtrans notification rejected: gross_amount mismatch', [
                'order_id' => $orderId,
                'expected' => $booking->total,
                'received' => $effectivePayload['gross_amount'] ?? null,
            ]);
            return response()->json(['success' => false, 'message' => 'Amount mismatch'], 400);
        }

        $mappedStatus = $this->midtrans->mapMidtransStatus($effectivePayload);
        $protectedStatuses = ['refund_pending', 'refunded', 'refund_rejected', 'reschedule_pending', 'rescheduled', 'reschedule_rejected'];

        if (in_array($booking->status, $protectedStatuses, true)) {
            return response()->json(['success' => true, 'message' => 'Booking in protected status']);
        }

        if ($mappedStatus === 'success') {
            $didTransition = $this->transitionToSuccess(
                $booking,
                $effectivePayload['transaction_id'] ?? null,
                null
            );
            $booking->refresh();
            if ($didTransition) {
                $this->sendSuccessNotifications($booking);
            }
        } elseif ($mappedStatus === 'failed') {
            $this->markBookingFailedIfPending($booking);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Download Invoice PDF.
     */
    public function downloadInvoice($no_pesanan)
    {
        $booking = Booking::with(['accommodation', 'corporatePackage'])->where('no_pesanan', $no_pesanan)->firstOrFail();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['booking' => $booking])->setPaper('a4', 'portrait');
        return $pdf->download('Invoice_' . $booking->no_pesanan . '.pdf');
    }

    /**
     * Memulai transaksi Midtrans (Core API pada Production UI kustom, atau Snap Token pada Sandbox / CC).
     */
    public function getSnapToken(Request $request)
    {
        try {
            BookingPaymentSchema::ensureColumns();

            $validated = $request->validate([
                'no_pesanan' => 'required|string',
                'metode_pembayaran' => 'required|string',
                'card_token_id' => 'nullable|string',
            ]);

            $booking = Booking::where('no_pesanan', $validated['no_pesanan'])->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan.',
                ], 404);
            }

            if ($this->isPaidOrRescheduledStatus($booking->status)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan ini sudah dibayar.',
                    'custom_redirect' => route('reservasi.konfirmasi', ['booking_no' => $booking->no_pesanan]),
                ], 400);
            }

            $result = $this->midtrans->initiatePayment(
                $booking,
                $validated['metode_pembayaran'],
                $validated['card_token_id'] ?? null
            );

            $httpStatus = $result['success'] ? 200 : ($result['http_status'] ?? 400);
            unset($result['http_status']);

            return response()->json($result, $httpStatus);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pembayaran Midtrans: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Helper untuk parsing string tanggal Indonesia (misal: "Selasa, 28 April 2026") menjadi Carbon.
     */
    private function parseIndonesianDate($dateStr)
    {
        if (str_contains($dateStr, ',')) {
            $parts = explode(',', $dateStr);
            $dateStr = trim($parts[1]);
        }

        $months = [
            'Januari' => '01', 'Februari' => '02', 'Maret' => '03', 'April' => '04',
            'Mei' => '05', 'Juni' => '06', 'Juli' => '07', 'Agustus' => '08',
            'September' => '09', 'Oktober' => '10', 'November' => '11', 'Desember' => '12',
        ];

        foreach ($months as $indo => $num) {
            if (str_contains($dateStr, $indo)) {
                $dateStr = str_replace($indo, $num, $dateStr);
                break;
            }
        }

        $dateParts = explode(' ', $dateStr);
        if (count($dateParts) === 3) {
            $day = str_pad($dateParts[0], 2, '0', STR_PAD_LEFT);
            $month = str_pad($dateParts[1], 2, '0', STR_PAD_LEFT);
            $year = $dateParts[2];
            return Carbon::createFromFormat('Y-m-d', "$year-$month-$day");
        }

        return Carbon::parse($dateStr);
    }

    /**
     * Submit reschedule request dari user.
     */
    public function submitReschedule(Request $request)
    {
        BookingPaymentSchema::ensureColumns();

        try {
            $validated = $request->validate([
                'no_pesanan' => 'required|string|exists:bookings,no_pesanan',
                'selected_dates' => 'nullable|array|min:1',
                'selected_dates.*' => 'date',
                'new_check_in' => 'nullable|date',
            ]);

            $booking = Booking::with(['accommodation', 'corporatePackage'])->where('no_pesanan', $validated['no_pesanan'])->firstOrFail();

            if ($booking->status !== 'success') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya pesanan berstatus sukses/lunas yang dapat diajukan reschedule.',
                ], 400);
            }

            $now = Carbon::now()->startOfDay();
            $originalCheckin = Carbon::parse($booking->check_in_date)->startOfDay();
            $diffDays = $now->diffInDays($originalCheckin, false);

            if ($diffDays < 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan reschedule hanya bisa dilakukan minimal H-3 sebelum tanggal check-in.',
                ], 400);
            }

            $originalNights = $booking->nightDates();
            $requiredNightCount = max(1, count($originalNights) ?: (int) $booking->malam);

            if (!empty($validated['selected_dates'])) {
                $selectedDates = ReservationAvailability::normalizeDateList($validated['selected_dates']);
            } elseif (!empty($validated['new_check_in'])) {
                $ci = Carbon::parse($validated['new_check_in'])->startOfDay();
                $selectedDates = ReservationAvailability::expandNightRange($ci, $ci->copy()->addDays($requiredNightCount));
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan pilih tanggal reschedule yang valid.',
                ], 422);
            }

            if (count($selectedDates) !== $requiredNightCount) {
                return response()->json([
                    'success' => false,
                    'message' => "Jumlah malam reschedule harus tepat {$requiredNightCount} malam (saat ini dipilih " . count($selectedDates) . " malam).",
                ], 400);
            }

            $minAllowed = $now->copy()->addDays(3)->format('Y-m-d');
            foreach ($selectedDates as $dateStr) {
                if ($dateStr < $minAllowed) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tanggal reschedule hanya dapat dipilih mulai H+3 dari hari ini.',
                    ], 400);
                }
            }

            $settings = DateSetting::all();
            $isCorporate = !empty($booking->corporate_package_id);
            $target = $isCorporate ? $booking->corporatePackage : $booking->accommodation;
            $isSamePrice = ($target->harga_weekday == $target->harga_weekend && $target->harga_weekend == $target->harga_highseason);

            if (!$isSamePrice) {
                $origCounts = ReservationAvailability::countByCategory($originalNights, $settings);
                $newCounts = ReservationAvailability::countByCategory($selectedDates, $settings);

                foreach (['weekday' => 'Weekday', 'weekend' => 'Weekend', 'highseason' => 'Highseason'] as $catKey => $catLabel) {
                    if (($newCounts[$catKey] ?? 0) !== ($origCounts[$catKey] ?? 0)) {
                        return response()->json([
                            'success' => false,
                            'message' => "Kuota kategori {$catLabel} harus tepat {$origCounts[$catKey]} malam (saat ini dipilih {$newCounts[$catKey]} malam).",
                        ], 400);
                    }
                }
            }

            $globalLibur = $settings->where('type', 'libur_landeuh');
            $effectiveBlocked = $this->resolveEffectiveBlockedPeriods($target, $isCorporate);
            $scope = ReservationAvailability::resolveScope($target, $isCorporate);

            foreach ($selectedDates as $currentDate) {
                if (CorporatePackage::isDateInGlobalHoliday($currentDate, $globalLibur)
                    || CorporatePackage::isDateInBlockedList($effectiveBlocked, $currentDate)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maaf, tanggal ' . $currentDate . ' sedang diliburkan/diblokir dan tidak dapat dipilih untuk reschedule.',
                    ], 400);
                }

                if (!ReservationAvailability::isNightAvailable($target, $isCorporate, $currentDate, $booking->id, $scope)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maaf, tanggal ' . $currentDate . ' sudah penuh atau terkunci oleh reservasi lain.',
                    ], 400);
                }
            }

            $ranges = ReservationAvailability::groupContiguousRanges($selectedDates);
            $booking->reschedule_dates = count($ranges) > 1 ? $selectedDates : null;
            $booking->reschedule_check_in = $selectedDates[0];
            $booking->reschedule_check_out = Carbon::parse(end($selectedDates))->addDay()->format('Y-m-d');
            $booking->status = 'reschedule_pending';
            $booking->save();

            try {
                \App\Services\WebPushService::notifyRescheduleRequest($booking);
            } catch (\Throwable $pushEx) {
                Log::warning('Gagal mengirim Web Push reschedule ' . $booking->no_pesanan . ': ' . $pushEx->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan reschedule berhasil dikirim. Menunggu persetujuan admin.',
                'booking' => $booking,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengajukan reschedule: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get booked dates for a specific accommodation (for datepicker).
     */
    public function getBookedDates(Request $request, $id)
    {
        BookingPaymentSchema::ensureColumns();
        $isCorporate = $request->query('is_corporate') == '1';

        if ($isCorporate) {
            $accommodation = CorporatePackage::findOrFail($id);
        } else {
            $accommodation = Accommodation::findOrFail($id);
        }

        $totalSlots = (int) $accommodation->slot;
        $scope = ReservationAvailability::resolveScope($accommodation, $isCorporate);

        $corpBookings = empty($scope['corporate_package_ids'])
            ? collect()
            : Booking::whereIn('corporate_package_id', $scope['corporate_package_ids'])
                ->whereNotIn('status', ['failed', 'refunded'])
                ->get(['id', 'check_in_date', 'check_out_date', 'booked_dates']);

        $unitBookings = empty($scope['accommodation_ids'])
            ? collect()
            : Booking::whereIn('accommodation_id', $scope['accommodation_ids'])
                ->whereNotIn('status', ['failed', 'refunded'])
                ->get(['id', 'check_in_date', 'check_out_date', 'booked_dates']);

        $excludeId = $request->query('exclude_booking_id');
        $excludeBookingId = $excludeId ? (int) $excludeId : null;

        $bookedDates = [];
        $startDate = Carbon::now()->startOfDay();
        $endDate = $startDate->copy()->addDays(365);

        $globalLibur = DateSetting::where('type', 'libur_landeuh')->get();
        $pkgBlocked = $this->resolveEffectiveBlockedPeriods($accommodation, $isCorporate);

        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            $currentDate = $d->format('Y-m-d');

            $isLibur = CorporatePackage::isDateInGlobalHoliday($currentDate, $globalLibur)
                || CorporatePackage::isDateInBlockedList($pkgBlocked, $currentDate);

            $isAvailable = !$isLibur && ReservationAvailability::isNightAvailableFromCollections(
                $isCorporate,
                $currentDate,
                $corpBookings,
                $unitBookings,
                $totalSlots,
                $scope['total_unit_slots'],
                $excludeBookingId
            );

            if (!$isAvailable) {
                $bookedDates[] = $currentDate;
            }
        }

        return response()->json([
            'success' => true,
            'booked_dates' => $bookedDates,
            'slot' => $totalSlots,
            'date_settings' => DateSetting::all(),
            'is_same_price' => ($accommodation->harga_weekday == $accommodation->harga_weekend && $accommodation->harga_weekend == $accommodation->harga_highseason),
        ]);
    }

    /**
     * Snapshot ketersediaan slot real-time untuk halaman /akomodasi, /paket-corporate, dan Overview.
     */
    public function realtimeAvailability(Request $request)
    {
        ReservationAvailability::expireStalePendingBookings();

        $scope = (string) $request->query('scope', 'all');

        if ($scope === 'check' || $scope === 'overview') {
            $isCorporate = $request->query('is_corporate') == '1';
            $targetId = intval($request->query('id', 0));
            $target = $isCorporate
                ? CorporatePackage::findOrFail($targetId)
                : Accommodation::findOrFail($targetId);

            $malam = max(1, intval($request->query('malam', 1)));
            try {
                $checkInDate = $request->query('checkin')
                    ? Carbon::parse((string) $request->query('checkin'))
                    : Carbon::now();
            } catch (Exception $e) {
                $checkInDate = Carbon::now();
            }
            $checkOutDate = $checkInDate->copy()->addDays($malam);

            $bookingNo = trim((string) $request->query('booking_no', ''));
            $ownBooking = $bookingNo !== '' ? Booking::where('no_pesanan', $bookingNo)->first() : null;
            $excludeId = ($ownBooking && $ownBooking->status === 'pending') ? $ownBooking->id : null;

            $resolvedScope = ReservationAvailability::resolveScope($target, $isCorporate);
            $globalLibur = DateSetting::where('type', 'libur_landeuh')->get();
            $effectiveBlocked = $this->resolveEffectiveBlockedPeriods($target, $isCorporate);

            $unavailableError = $this->findUnavailableNightMessage(
                $target,
                $isCorporate,
                $checkInDate,
                $checkOutDate,
                $globalLibur,
                $effectiveBlocked,
                $excludeId,
                $resolvedScope
            );

            $remainingSlots = $unavailableError === null
                ? ReservationAvailability::remainingSlotsForRange($target, $isCorporate, $checkInDate, $checkOutDate, $excludeId)
                : 0;

            return response()
                ->json([
                    'available' => $unavailableError === null && $remainingSlots > 0,
                    'remaining_slots' => $remainingSlots,
                    'booking_status' => $ownBooking?->status,
                    'message' => $unavailableError,
                ])
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
        }

        $allowedScope = in_array($scope, ['akomodasi', 'corporate', 'all'], true) ? $scope : 'all';
        $clientVersion = trim((string) $request->query('v', ''));
        $currentVersion = ReservationAvailability::computeCatalogVersion($allowedScope);

        if ($clientVersion !== '' && hash_equals($currentVersion, $clientVersion)) {
            return response()
                ->json([
                    'unchanged' => true,
                    'version' => $currentVersion,
                ])
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
        }

        return response()
            ->json(ReservationAvailability::buildCatalogSnapshot($allowedScope))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    /**
     * Resolve deduplicated blocked date periods for either a corporate package (across its category)
     * or an individual accommodation (including corporate packages linked to it).
     */
    private function resolveEffectiveBlockedPeriods($target, bool $isCorporate): array
    {
        if ($isCorporate) {
            return $target->effectiveBlockedDatesWithUnits();
        }

        return CorporatePackage::effectiveBlockedDatesForAccommodation($target);
    }

    /**
     * Helper untuk menentukan tipe tanggal (highseason, weekend, weekday)
     */
    private function getDateType($dateString, $settings)
    {
        return ReservationAvailability::classifyDateType($dateString, $settings);
    }

    /**
     * Hitung total harga reservasi di sisi server secara konsisten dengan overview & invoice.
     */
    private function calculateAuthoritativeTotal(
        $target,
        bool $isCorporate,
        Carbon $checkInDate,
        int $malam,
        int $tambahanAnak,
        int $tambahanDewasa,
        ?int $jumlahPax
    ): float {
        $dateSettings = DateSetting::all();
        $daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jum\'at', 'Sabtu'];

        $weekdaySetting = $dateSettings->firstWhere('type', 'weekday');
        $weekendSetting = $dateSettings->firstWhere('type', 'weekend');
        $highseasonSettings = $dateSettings->where('type', 'highseason');

        $weekdayDates = $weekdaySetting && $weekdaySetting->dates ? array_map('trim', explode(',', $weekdaySetting->dates)) : [];
        $weekendDates = $weekendSetting && $weekendSetting->dates ? array_map('trim', explode(',', $weekendSetting->dates)) : [];
        $highseasonDates = [];
        foreach ($highseasonSettings as $hs) {
            if ($hs->dates) {
                foreach (explode(',', $hs->dates) as $dStr) {
                    $trimmed = trim($dStr);
                    if ($trimmed && !in_array($trimmed, $highseasonDates, true)) {
                        $highseasonDates[] = $trimmed;
                    }
                }
            }
        }

        $hargaWeekday = floatval($target->harga_weekday ?? 0);
        $hargaWeekend = floatval($target->harga_weekend ?? 0);
        $hargaHighseason = floatval($target->harga_highseason ?? 0);

        $isCorporatePricing = ($isCorporate || in_array($target->jenis ?? '', ['Corporate Glamping', 'Corporate Cabin'], true)) && !empty($jumlahPax);
        $baseTotal = 0.0;

        for ($i = 0; $i < $malam; $i++) {
            $d = $checkInDate->copy()->addDays($i);
            $dateStr = $d->format('Y-m-d');
            $dayName = $daysIndo[$d->dayOfWeek];

            if (in_array($dateStr, $highseasonDates, true)) {
                $nightPrice = $hargaHighseason;
            } elseif (in_array($dateStr, $weekendDates, true) || in_array($dayName, $weekendDates, true)) {
                $nightPrice = $hargaWeekend;
            } elseif (in_array($dateStr, $weekdayDates, true) || in_array($dayName, $weekdayDates, true)) {
                $nightPrice = $hargaWeekday;
            } else {
                $nightPrice = ($d->dayOfWeek === 5 || $d->dayOfWeek === 6) ? $hargaWeekend : $hargaWeekday;
            }

            if ($isCorporatePricing) {
                $nightPrice *= $jumlahPax;
            }

            $baseTotal += $nightPrice;
        }

        $extraAnak = $tambahanAnak * 75000 * $malam;
        $extraDewasa = $tambahanDewasa * 100000 * $malam;

        return $baseTotal + $extraAnak + $extraDewasa;
    }

    /**
     * Transisi atomik pending -> success agar email & WA tidak terkirim ganda saat webhook + polling bersamaan.
     */
    private function transitionToSuccess(Booking $booking, ?string $transactionId, ?string $paymentMethod): bool
    {
        return DB::transaction(function () use ($booking, $transactionId, $paymentMethod): bool {
            $locked = Booking::where('id', $booking->id)->lockForUpdate()->first();
            if (!$locked || $locked->status !== 'pending') {
                return false;
            }

            $locked->status = 'success';
            if (!empty($transactionId)) {
                $locked->midtrans_transaction_id = $transactionId;
            }
            if (!empty($paymentMethod)) {
                $locked->metode_pembayaran = $paymentMethod;
            }
            $locked->save();

            return true;
        });
    }

    private function markBookingFailedIfPending(Booking $booking): void
    {
        if ($booking->status === 'pending') {
            $booking->status = 'failed';
            $booking->save();
        }
    }

    private function isPaidOrRescheduledStatus(string $status): bool
    {
        return in_array($status, ['success', 'reschedule_pending', 'rescheduled', 'reschedule_rejected'], true);
    }

    private function isBookingExpired(Booking $booking): bool
    {
        if ($booking->status !== 'pending') {
            return false;
        }
        $expiresAt = $booking->resolvePaymentExpiry(MidtransService::PAYMENT_TIMEOUT_MINUTES);
        if (!$expiresAt) {
            return false;
        }
        return Carbon::now()->gte($expiresAt);
    }

    private function getRemainingSeconds(?Booking $booking): int
    {
        $expiresAt = $booking?->resolvePaymentExpiry(MidtransService::PAYMENT_TIMEOUT_MINUTES);
        if (!$expiresAt) {
            return MidtransService::PAYMENT_TIMEOUT_MINUTES * 60;
        }
        return max(0, Carbon::now()->diffInSeconds($expiresAt, false));
    }

    private function resolveBookingFromRequest(Request $request, bool $pendingOnlyFallback): ?Booking
    {
        $bookingNo = $request->query('booking_no') ?? $request->query('order_id');
        if ($bookingNo) {
            return Booking::where('no_pesanan', $bookingNo)
                ->with(['accommodation', 'corporatePackage'])
                ->first();
        }

        if (Auth::check()) {
            $userEmail = trim(strtolower(Auth::user()->email ?? ''));
            if ($userEmail !== '') {
                $query = Booking::whereRaw('LOWER(TRIM(pemesan_email)) = ?', [$userEmail])
                    ->with(['accommodation', 'corporatePackage'])
                    ->orderBy('id', 'desc');

                if ($pendingOnlyFallback) {
                    $query->where('status', 'pending');
                }

                return $query->first();
            }
        }

        return null;
    }

    private function generateUniqueBookingNo(): string
    {
        return 'LDH-' . strtoupper(substr(uniqid(), -6)) . rand(10, 99);
    }

    private function draftSessionKey(bool $isCorporate, int $targetId, string $checkInYmd, int $malam): string
    {
        return 'overview_drafts.' . ($isCorporate ? 'corp' : 'unit') . "_{$targetId}_{$checkInYmd}_{$malam}";
    }

    private function findReusablePendingBooking(
        string $bookingNo,
        bool $isCorporate,
        int $targetId,
        bool $lockForUpdate = false
    ): ?Booking {
        if ($bookingNo === '') {
            return null;
        }

        $query = Booking::where('no_pesanan', $bookingNo)->where('status', 'pending');
        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $candidate = $query->first();
        if (!$candidate) {
            return null;
        }

        $sameTarget = $isCorporate
            ? (int) $candidate->corporate_package_id === $targetId
            : (int) $candidate->accommodation_id === $targetId;

        if (!$sameTarget) {
            return null;
        }

        if ($this->isBookingExpired($candidate)) {
            $this->markBookingFailedIfPending($candidate);
            return null;
        }

        return $candidate;
    }

    private function findUnavailableNightMessage(
        $target,
        bool $isCorporate,
        Carbon $checkInDate,
        Carbon $checkOutDate,
        Collection $globalLibur,
        array $effectiveBlocked,
        ?int $excludeBookingId,
        array $scope
    ): ?string {
        for ($d = $checkInDate->copy(); $d->lt($checkOutDate); $d->addDay()) {
            $currentDate = $d->format('Y-m-d');

            if (CorporatePackage::isDateInGlobalHoliday($currentDate, $globalLibur)
                || CorporatePackage::isDateInBlockedList($effectiveBlocked, $currentDate)) {
                return 'Maaf, tanggal yang Anda pilih sedang diliburkan/diblokir untuk paket/akomodasi ini.';
            }

            if (!ReservationAvailability::isNightAvailable(
                $target,
                $isCorporate,
                $currentDate,
                $excludeBookingId,
                $scope
            )) {
                return 'Maaf, tipe akomodasi/paket ' . $target->judul . ' sudah penuh/terdapat reservasi lain pada tanggal yang Anda pilih.';
            }
        }

        return null;
    }

    private function forgetDraftFromSession(Request $request, string $bookingNo): void
    {
        $request->session()->forget('overview_draft_unsubmitted.' . $bookingNo);
        $drafts = $request->session()->get('overview_drafts', []);
        if (!is_array($drafts)) {
            return;
        }
        foreach ($drafts as $key => $val) {
            if ($val === $bookingNo) {
                $request->session()->forget('overview_drafts.' . $key);
            }
        }
    }

    private function buildResumePaymentUrl(Booking $booking): ?string
    {
        if ($booking->status !== 'pending') {
            return null;
        }

        $isCorp = !is_null($booking->corporate_package_id);
        $targetId = $isCorp ? $booking->corporate_package_id : ($booking->accommodation_id ?? 1);
        $corpQuery = $isCorp ? '&is_corporate=1' : '';

        return '/reservasi/metode-pembayaran/' . $targetId . '?booking_no=' . urlencode($booking->no_pesanan) . $corpQuery;
    }

    /**
     * Mengirimkan notifikasi PDF, Email E-Invoice, dan WhatsApp Fonnte saat pembayaran sukses.
     */
    private function sendSuccessNotifications(Booking $booking): void
    {
        $booking->loadMissing(['accommodation', 'corporatePackage']);

        // 1. Generate PDF (Memory only)
        $pdfContent = null;
        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['booking' => $booking])->setPaper('a4', 'portrait');
            $pdfContent = $pdf->output();
            Log::info('PDF generated for ' . $booking->no_pesanan);
        } catch (Exception $e) {
            Log::error('Gagal membuat PDF untuk pesanan ' . $booking->no_pesanan . ': ' . $e->getMessage());
        }

        // 2. Kirim E-Invoice via Email
        try {
            Mail::to($booking->pemesan_email)->send(new BookingSuccessMail($booking, $pdfContent));
            Log::info('Email E-Invoice SENT for ' . $booking->no_pesanan . ' to ' . $booking->pemesan_email);
        } catch (Exception $mailEx) {
            Log::error('Gagal mengirim email E-Invoice untuk pesanan ' . $booking->no_pesanan . ': ' . $mailEx->getMessage());
        }

        // 3. Kirim Konfirmasi WhatsApp via Fonnte (Template: booking_confirmation)
        try {
            WhatsAppService::sendBookingConfirmation($booking);
        } catch (\Throwable $waEx) {
            Log::error('Gagal mengirim WhatsApp untuk pesanan ' . $booking->no_pesanan . ': ' . $waEx->getMessage());
        }

        // 4. Kirim Web Push Notification real-time ke seluruh perangkat Admin terdaftar
        try {
            \App\Services\WebPushService::notifyBookingSuccess($booking);
        } catch (\Throwable $pushEx) {
            Log::warning('Gagal mengirim Web Push booking ' . $booking->no_pesanan . ': ' . $pushEx->getMessage());
        }
    }
}
