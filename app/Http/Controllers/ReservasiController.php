<?php

namespace App\Http\Controllers;

use App\Mail\BookingSuccessMail;
use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\DateSetting;
use App\Services\MidtransService;
use App\Services\WhatsAppService;
use App\Support\BookingPaymentSchema;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ReservasiController extends Controller
{
    public function __construct(private readonly MidtransService $midtrans)
    {
    }

    /**
     * Menyimpan data booking awal dengan status 'pending'.
     */
    public function store(Request $request)
    {
        try {
            BookingPaymentSchema::ensureColumns();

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

            // Saat user kembali dari metode pembayaran lalu mengirim ulang form overview,
            // perbarui booking pending aktif miliknya agar tidak duplikat atau memblokir slot sendiri.
            $existingPending = null;
            if (!empty($validated['booking_no'])) {
                $candidate = Booking::where('no_pesanan', $validated['booking_no'])
                    ->where('status', 'pending')
                    ->first();
                if ($candidate) {
                    $sameTarget = $isCorporate
                        ? (int) $candidate->corporate_package_id === (int) $validated['corporate_package_id']
                        : (int) $candidate->accommodation_id === (int) $validated['accommodation_id'];
                    if ($sameTarget) {
                        if ($this->isBookingExpired($candidate)) {
                            $this->markBookingFailedIfPending($candidate);
                        } else {
                            $existingPending = $candidate;
                        }
                    }
                }
            }

            // Parsing tanggal check-in dari format Indonesia ke YYYY-MM-DD
            $checkInDate = $this->parseIndonesianDate($validated['check_in_date']);
            $malam = intval($validated['malam']);
            $checkOutDate = $checkInDate->copy()->addDays($malam);

            // Validasi Pencegahan Double Booking (Ketersediaan Slot Kamar)
            if ($isCorporate) {
                $target = CorporatePackage::findOrFail($validated['corporate_package_id']);
            } else {
                $target = Accommodation::findOrFail($validated['accommodation_id']);
            }
            $totalSlots = $target->slot;
            $globalLibur = DateSetting::where('type', 'libur_landeuh')->get();
            $effectiveBlocked = $this->resolveEffectiveBlockedPeriods($target, $isCorporate);

            // Loop untuk setiap malam dari check-in hingga check-out - 1 hari
            for ($d = $checkInDate->copy(); $d->lt($checkOutDate); $d->addDay()) {
                $currentDate = $d->format('Y-m-d');
                $isAvailable = true;

                if (CorporatePackage::isDateInGlobalHoliday($currentDate, $globalLibur)
                    || CorporatePackage::isDateInBlockedList($effectiveBlocked, $currentDate)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maaf, tanggal yang Anda pilih sedang diliburkan/diblokir untuk paket/akomodasi ini.',
                    ], 400);
                }

                if ($isCorporate) {
                    $targetJenis = $target->jenis_akomodasi;
                    $corpBookingsCount = Booking::whereHas('corporatePackage', function ($q) use ($targetJenis) {
                        $q->where('jenis_akomodasi', $targetJenis);
                    })
                        ->when($existingPending, fn ($q) => $q->where('id', '!=', $existingPending->id))
                        ->whereNotIn('status', ['failed', 'refunded'])
                        ->where(function ($query) use ($currentDate) {
                            $query->where('check_in_date', '<=', $currentDate)
                                ->where('check_out_date', '>', $currentDate);
                        })
                        ->count();

                    if ($corpBookingsCount >= 1) {
                        $isAvailable = false;
                    }
                } else {
                    $activeBookingsCount = Booking::where('accommodation_id', $target->id)
                        ->when($existingPending, fn ($q) => $q->where('id', '!=', $existingPending->id))
                        ->whereNotIn('status', ['failed', 'refunded'])
                        ->where(function ($query) use ($currentDate) {
                            $query->where('check_in_date', '<=', $currentDate)
                                ->where('check_out_date', '>', $currentDate);
                        })
                        ->count();

                    if ($activeBookingsCount + 1 > $totalSlots) {
                        $isAvailable = false;
                    } else {
                        $accomJenis = $target->jenis;
                        $corpBooked = Booking::whereHas('corporatePackage', function ($q) use ($accomJenis) {
                            $q->where('jenis_akomodasi', $accomJenis);
                        })
                            ->when($existingPending, fn ($q) => $q->where('id', '!=', $existingPending->id))
                            ->whereNotIn('status', ['failed', 'refunded'])
                            ->where('check_in_date', '<=', $currentDate)
                            ->where('check_out_date', '>', $currentDate)
                            ->exists();
                        if ($corpBooked) {
                            $isAvailable = false;
                        }
                    }
                }

                if (!$isAvailable) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maaf, tipe akomodasi/paket ' . $target->judul . ' sudah penuh/terdapat reservasi lain pada tanggal yang Anda pilih.',
                    ], 400);
                }
            }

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
                $booking = $existingPending;
            } else {
                // Membuat No. Pesanan unik
                $noPesanan = 'LDH-' . strtoupper(substr(uniqid(), -6)) . rand(10, 99);

                $booking = Booking::create([
                    'no_pesanan' => $noPesanan,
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
            }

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
     * Menampilkan halaman overview / pengisian data pemesan (langkah 1).
     */
    public function showOverview(Request $request, $id)
    {
        BookingPaymentSchema::ensureColumns();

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

        // Hitung maksimum booking aktif pada setiap malam (mengecualikan pending booking milik user ini sendiri)
        $maxBookedCount = 0;
        for ($d = $checkInDate->copy(); $d->lt($checkOutDate); $d->addDay()) {
            $currentDate = $d->format('Y-m-d');

            $query = Booking::whereNotIn('status', ['failed', 'refunded'])
                ->when($pendingBooking, fn ($q) => $q->where('id', '!=', $pendingBooking->id))
                ->where(function ($q) use ($currentDate) {
                    $q->where('check_in_date', '<=', $currentDate)
                        ->where('check_out_date', '>', $currentDate);
                });

            if ($isCorporate) {
                $targetJenis = $accommodation->jenis_akomodasi;
                $query->whereHas('corporatePackage', function ($q) use ($targetJenis) {
                    if ($targetJenis) {
                        $q->where('jenis_akomodasi', $targetJenis);
                    }
                });
            } else {
                $query->where('accommodation_id', $id);
            }

            $count = $query->count();
            if ($count > $maxBookedCount) {
                $maxBookedCount = $count;
            }
        }

        $remainingSlots = max(0, $accommodation->slot - $maxBookedCount);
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
                'resolvedCheckin' => $checkInDate->format('Y-m-d'),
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
        $remainingSeconds = $this->getRemainingSeconds($booking);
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
                'remainingSeconds' => $remainingSeconds,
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

        return view('reservasi.konfirmasi', compact('booking', 'resumePaymentUrl'));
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

            $isAdmin = auth()->guard('admin')->check();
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

            $booking->status = $incomingStatus;
            if (!empty($validated['metode_pembayaran'])) {
                $booking->metode_pembayaran = $validated['metode_pembayaran'];
            }

            if ($incomingStatus === 'rescheduled' && $booking->reschedule_check_in && $booking->reschedule_check_out) {
                $booking->check_in_date = $booking->reschedule_check_in;
                $booking->check_out_date = $booking->reschedule_check_out;
                $booking->reschedule_check_in = null;
                $booking->reschedule_check_out = null;
            }

            $booking->save();

            if ($incomingStatus === 'rescheduled') {
                if ($isAdmin) {
                    \App\Models\ActivityLog::log('Menyetujui pengajuan reschedule pesanan #' . $booking->no_pesanan);
                }

                $pdfContent = null;
                try {
                    $booking->loadMissing(['accommodation', 'corporatePackage']);
                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['booking' => $booking])->setPaper('a4', 'portrait');
                    $pdfContent = $pdf->output();

                    $invoicesDir = public_path('invoices');
                    if (!file_exists($invoicesDir)) {
                        @mkdir($invoicesDir, 0755, true);
                    }
                    @file_put_contents($invoicesDir . '/Invoice_' . $booking->no_pesanan . '.pdf', $pdfContent);
                    Log::info('PDF Invoice reschedule generated for #' . $booking->no_pesanan);
                } catch (Exception $pdfEx) {
                    Log::error('Gagal membuat PDF reschedule untuk pesanan ' . $booking->no_pesanan . ': ' . $pdfEx->getMessage());
                }

                if (!empty($booking->pemesan_email)) {
                    try {
                        Mail::to($booking->pemesan_email)->send(new BookingSuccessMail($booking, $pdfContent, true));
                        Log::info('Email konfirmasi reschedule BERHASIL dikirim ke ' . $booking->pemesan_email . ' untuk pesanan #' . $booking->no_pesanan);
                    } catch (Exception $mailEx) {
                        Log::error('Gagal mengirim email konfirmasi reschedule untuk pesanan ' . $booking->no_pesanan . ': ' . $mailEx->getMessage());
                    }
                }

                try {
                    WhatsAppService::sendRescheduleApproved($booking);
                } catch (Exception $waEx) {
                    Log::error('Gagal mengirim WhatsApp reschedule untuk pesanan ' . $booking->no_pesanan . ': ' . $waEx->getMessage());
                }
            } elseif ($incomingStatus === 'reschedule_rejected') {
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
        try {
            $validated = $request->validate([
                'no_pesanan' => 'required|string|exists:bookings,no_pesanan',
                'new_check_in' => 'required|date',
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

            $settings = DateSetting::all();
            $originalType = $this->getDateType($booking->check_in_date, $settings);
            $newType = $this->getDateType($validated['new_check_in'], $settings);

            $isCorporate = !empty($booking->corporate_package_id);
            $target = $isCorporate ? $booking->corporatePackage : $booking->accommodation;

            $isSamePrice = ($target->harga_weekday == $target->harga_weekend && $target->harga_weekend == $target->harga_highseason);

            if (!$isSamePrice && $originalType !== $newType) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan reschedule ditolak. Anda hanya dapat memindahkan jadwal ke tipe hari yang sama (' . ucfirst($originalType) . ').',
                ], 400);
            }

            $newCheckIn = Carbon::parse($validated['new_check_in']);
            $newCheckOut = $newCheckIn->copy()->addDays($booking->malam);
            $totalSlots = $target->slot;
            $globalLibur = $settings->where('type', 'libur_landeuh');
            $effectiveBlocked = $this->resolveEffectiveBlockedPeriods($target, $isCorporate);

            for ($d = $newCheckIn->copy(); $d->lt($newCheckOut); $d->addDay()) {
                $currentDate = $d->format('Y-m-d');
                $isAvailable = true;

                if (CorporatePackage::isDateInGlobalHoliday($currentDate, $globalLibur)
                    || CorporatePackage::isDateInBlockedList($effectiveBlocked, $currentDate)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maaf, tanggal yang Anda pilih sedang diliburkan/diblokir dan tidak dapat dipilih untuk reschedule.',
                    ], 400);
                }

                if ($isCorporate) {
                    $targetJenis = $target->jenis_akomodasi ?? '';
                    $corpBookingsCount = Booking::whereHas('corporatePackage', function ($q) use ($targetJenis) {
                        if ($targetJenis) {
                            $q->where('jenis_akomodasi', $targetJenis);
                        }
                    })
                        ->whereNotIn('status', ['failed', 'refunded'])
                        ->where('id', '!=', $booking->id)
                        ->where(function ($query) use ($currentDate) {
                            $query->where('check_in_date', '<=', $currentDate)
                                ->where('check_out_date', '>', $currentDate);
                        })
                        ->count();

                    if ($corpBookingsCount + 1 > $totalSlots) {
                        $isAvailable = false;
                    } else {
                        if ($targetJenis) {
                            $maxUnits = Accommodation::where('jenis', $targetJenis)->sum('slot') ?: (strtolower($targetJenis) === 'glamping' ? 13 : 8);
                            $regularBookedCount = Booking::whereHas('accommodation', function ($q) use ($targetJenis) {
                                $q->where('jenis', $targetJenis);
                            })
                                ->whereNotIn('status', ['failed', 'refunded'])
                                ->where('id', '!=', $booking->id)
                                ->where('check_in_date', '<=', $currentDate)
                                ->where('check_out_date', '>', $currentDate)
                                ->count();
                            if ($regularBookedCount >= $maxUnits) {
                                $isAvailable = false;
                            }
                        }
                    }
                } else {
                    $activeBookingsCount = Booking::where('accommodation_id', $target->id)
                        ->whereNotIn('status', ['failed', 'refunded'])
                        ->where('id', '!=', $booking->id)
                        ->where(function ($query) use ($currentDate) {
                            $query->where('check_in_date', '<=', $currentDate)
                                ->where('check_out_date', '>', $currentDate);
                        })
                        ->count();

                    if ($activeBookingsCount + 1 > $totalSlots) {
                        $isAvailable = false;
                    } else {
                        $accomJenis = $target->jenis;
                        $corpBooked = Booking::whereHas('corporatePackage', function ($q) use ($accomJenis) {
                            $q->where('jenis_akomodasi', $accomJenis);
                        })
                            ->whereNotIn('status', ['failed', 'refunded'])
                            ->where('check_in_date', '<=', $currentDate)
                            ->where('check_out_date', '>', $currentDate)
                            ->exists();
                        if ($corpBooked) {
                            $isAvailable = false;
                        }
                    }
                }

                if (!$isAvailable) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maaf, tanggal yang Anda pilih sudah penuh atau terkunci oleh reservasi lain.',
                    ], 400);
                }
            }

            $booking->reschedule_check_in = $newCheckIn->format('Y-m-d');
            $booking->reschedule_check_out = $newCheckOut->format('Y-m-d');
            $booking->status = 'reschedule_pending';
            $booking->save();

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
        $isCorporate = $request->query('is_corporate') == '1';

        if ($isCorporate) {
            $accommodation = CorporatePackage::findOrFail($id);
        } else {
            $accommodation = Accommodation::findOrFail($id);
        }

        $totalSlots = $accommodation->slot;

        $bookings = Booking::where(function ($q) use ($isCorporate, $id, $accommodation) {
            if ($isCorporate) {
                $targetJenis = $accommodation->jenis_akomodasi;
                $q->whereHas('corporatePackage', function ($sq) use ($targetJenis) {
                    if ($targetJenis) {
                        $sq->where('jenis_akomodasi', $targetJenis);
                    }
                });
            } else {
                $q->where('accommodation_id', $id);
            }
        })
            ->whereNotIn('status', ['failed', 'refunded'])
            ->get();

        $excludeId = $request->query('exclude_booking_id');

        $bookedDates = [];
        $startDate = Carbon::now()->startOfDay();
        $endDate = $startDate->copy()->addDays(365);

        $globalLibur = DateSetting::where('type', 'libur_landeuh')->get();
        $pkgBlocked = $this->resolveEffectiveBlockedPeriods($accommodation, $isCorporate);

        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            $currentDate = $d->format('Y-m-d');

            $isLibur = CorporatePackage::isDateInGlobalHoliday($currentDate, $globalLibur)
                || CorporatePackage::isDateInBlockedList($pkgBlocked, $currentDate);

            $count = $bookings->filter(function ($b) use ($currentDate, $excludeId) {
                if ($excludeId && $b->id == $excludeId) {
                    return false;
                }
                return $b->check_in_date->format('Y-m-d') <= $currentDate
                    && $b->check_out_date->format('Y-m-d') > $currentDate;
            })->count();

            $isBooked = false;

            if ($isCorporate) {
                if ($count >= 1) {
                    $isBooked = true;
                }
            } else {
                $accomJenis = $accommodation->jenis;
                if ($accomJenis === 'Glamping' || $accomJenis === 'Cabin') {
                    $corpBooked = Booking::whereHas('corporatePackage', function ($q) use ($accomJenis) {
                        $q->where('jenis_akomodasi', $accomJenis);
                    })
                        ->whereNotIn('status', ['failed', 'refunded'])
                        ->when($excludeId, function ($q) use ($excludeId) {
                            return $q->where('id', '!=', $excludeId);
                        })
                        ->where('check_in_date', '<=', $currentDate)
                        ->where('check_out_date', '>', $currentDate)
                        ->count();
                    if ($corpBooked > 0 || $count >= $totalSlots) {
                        $isBooked = true;
                    }
                } else {
                    if ($count >= $totalSlots) {
                        $isBooked = true;
                    }
                }
            }

            if ($isLibur) {
                $isBooked = true;
            }

            if ($isBooked) {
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
     * Resolve deduplicated blocked date periods for either a corporate package (across its category)
     * or an individual accommodation (including corporate packages linked to it).
     */
    private function resolveEffectiveBlockedPeriods($target, bool $isCorporate): array
    {
        if ($isCorporate) {
            $pkgBlocked = $target->effectiveBlockedDates();
            $assocAccomIds = array_map('intval', (array) ($target->accommodation_ids ?? []));
            $assocBlocked = empty($assocAccomIds)
                ? []
                : Accommodation::whereIn('id', $assocAccomIds)
                    ->get()
                    ->pluck('blocked_dates')
                    ->filter()
                    ->flatten(1)
                    ->toArray();

            return CorporatePackage::deduplicateBlockedDates(array_merge($pkgBlocked, $assocBlocked));
        }

        $unitBlocked = (array) ($target->blocked_dates ?? []);
        $allCorp = CorporatePackage::all();
        $relatedCorpBlocked = [];
        foreach ($allCorp as $cp) {
            if (in_array((int) $target->id, array_map('intval', (array) ($cp->accommodation_ids ?? [])), true)) {
                $relatedCorpBlocked = array_merge($relatedCorpBlocked, $cp->effectiveBlockedDates($allCorp));
            }
        }

        return CorporatePackage::deduplicateBlockedDates(array_merge($unitBlocked, $relatedCorpBlocked));
    }

    /**
     * Helper untuk menentukan tipe tanggal (highseason, weekend, weekday)
     */
    private function getDateType($dateString, $settings)
    {
        $date = Carbon::parse($dateString);
        $dateStr = $date->format('Y-m-d');

        $daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jum\'at', 'Sabtu'];
        $dayName = $daysIndo[$date->dayOfWeek];

        $hsSettings = $settings->where('type', 'highseason');
        foreach ($hsSettings as $hs) {
            if ($hs->dates && str_contains($hs->dates, $dateStr)) {
                return 'highseason';
            }
        }

        $weSetting = $settings->where('type', 'weekend')->first();
        if ($weSetting && $weSetting->dates) {
            if (str_contains($weSetting->dates, $dateStr) || str_contains($weSetting->dates, $dayName)) {
                return 'weekend';
            }
        }

        return 'weekday';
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
        if ($booking->status !== 'pending' || !$booking->created_at) {
            return false;
        }
        return Carbon::now()->gte($booking->created_at->copy()->addMinutes(MidtransService::PAYMENT_TIMEOUT_MINUTES));
    }

    private function getRemainingSeconds(?Booking $booking): int
    {
        if (!$booking || !$booking->created_at) {
            return MidtransService::PAYMENT_TIMEOUT_MINUTES * 60;
        }
        $expiresAt = $booking->created_at->copy()->addMinutes(MidtransService::PAYMENT_TIMEOUT_MINUTES);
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
        } catch (Exception $waEx) {
            Log::error('Gagal mengirim WhatsApp untuk pesanan ' . $booking->no_pesanan . ': ' . $waEx->getMessage());
        }
    }
}
