<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Accommodation;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Exception;
use App\Mail\BookingSuccessMail;
use Illuminate\Support\Facades\Mail;

class ReservasiController extends Controller
{
    /**
     * Menyimpan data booking awal dengan status 'pending'.
     */
    public function store(Request $request)
    {
        try {
            // Normalisasi nomor telepon: hapus karakter spasi, tanda strip (-), dan kurung
            if ($request->has('pemesan_telp')) {
                $cleanedPhone = preg_replace('/[\s\-\(\)]/', '', (string) $request->input('pemesan_telp'));
                $request->merge(['pemesan_telp' => $cleanedPhone]);
            }

            $validated = $request->validate([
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
                    'message' => 'Harus memilih akomodasi atau paket corporate.'
                ], 400);
            }

            $isCorporate = !empty($validated['corporate_package_id']);

            // Parsing tanggal check-in dari format Indonesia ke YYYY-MM-DD
            $checkInStr = $validated['check_in_date'];
            $checkInDate = $this->parseIndonesianDate($checkInStr);
            
            $malam = intval($validated['malam']);
            $checkOutDate = $checkInDate->copy()->addDays($malam);

            // Validasi Pencegahan Double Booking (Ketersediaan Slot Kamar)
            if ($isCorporate) {
                $target = \App\Models\CorporatePackage::findOrFail($validated['corporate_package_id']);
            } else {
                $target = Accommodation::findOrFail($validated['accommodation_id']);
            }
            $totalSlots = $target->slot;

            // Loop untuk setiap malam dari check-in hingga check-out - 1 hari
            for ($d = $checkInDate->copy(); $d->lt($checkOutDate); $d->addDay()) {
                $currentDate = $d->format('Y-m-d');
                $isAvailable = true;
                
                if ($isCorporate) {
                    // Cek ketersediaan untuk paket corporate: saling memblokir antar paket dengan jenis_akomodasi yang sama
                    $targetJenis = $target->jenis_akomodasi;
                    $corpBookingsCount = Booking::whereHas('corporatePackage', function($q) use ($targetJenis) {
                            $q->where('jenis_akomodasi', $targetJenis);
                        })
                        ->whereNotIn('status', ['failed', 'refunded'])
                        ->where(function($query) use ($currentDate) {
                            $query->where('check_in_date', '<=', $currentDate)
                                  ->where('check_out_date', '>', $currentDate);
                        })
                        ->count();

                    if ($corpBookingsCount >= 1) {
                        $isAvailable = false;
                    }
                } else {
                    // Cek ketersediaan untuk akomodasi reguler
                    $activeBookingsCount = Booking::where('accommodation_id', $target->id)
                        ->whereNotIn('status', ['failed', 'refunded'])
                        ->where(function($query) use ($currentDate) {
                            $query->where('check_in_date', '<=', $currentDate)
                                  ->where('check_out_date', '>', $currentDate);
                        })
                        ->count();
                    
                    if ($activeBookingsCount + 1 > $totalSlots) {
                        $isAvailable = false;
                    } else {
                        // Cek apakah ada paket corporate yang membooking unit jenis ini (via jenis_akomodasi)
                        $accomJenis = $target->jenis;
                        $corpBooked = Booking::whereHas('corporatePackage', function($q) use ($accomJenis) {
                                $q->where('jenis_akomodasi', $accomJenis);
                            })
                            ->whereNotIn('status', ['failed', 'refunded'])
                            ->where('check_in_date', '<=', $currentDate)
                            ->where('check_out_date', '>', $currentDate)
                            ->exists();
                        if ($corpBooked) $isAvailable = false;
                    }
                }

                if (!$isAvailable) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maaf, tipe akomodasi/paket ' . $target->judul . ' sudah penuh/terdapat reservasi lain pada tanggal yang Anda pilih.'
                    ], 400);
                }
            }

            // Membersihkan total harga (misal: "IDR 1.200.000" menjadi 1200000)
            $totalStr = str_replace(['IDR', '.', ',', ' '], '', $validated['total']);
            $total = floatval($totalStr);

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
                'jumlah_pax' => isset($validated['jumlah_pax']) ? intval($validated['jumlah_pax']) : null,
                'tambahan_anak' => intval($validated['tambahan_anak'] ?? 0),
                'tambahan_dewasa' => intval($validated['tambahan_dewasa'] ?? 0),
                'total' => $total,
                'metode_pembayaran' => $validated['metode_pembayaran'] ?? 'pending',
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pemesanan berhasil dibuat di database MySQL',
                'booking' => [
                    'id' => $booking->id,
                    'no_pesanan' => $booking->no_pesanan,
                    'total' => $booking->total,
                    'created_at' => $booking->created_at->toIso8601String(),
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan pemesanan: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Memperbarui status pesanan (misal: 'pending' -> 'success').
     */
    public function updateStatus(Request $request)
    {
        try {
            $validated = $request->validate([
                'no_pesanan' => 'required|string|exists:bookings,no_pesanan',
                'status' => 'required|string|in:success,failed,pending,refund_pending,refunded,refund_rejected,reschedule_pending,rescheduled,reschedule_rejected',
                'metode_pembayaran' => 'nullable|string',
            ]);

            $booking = Booking::where('no_pesanan', $validated['no_pesanan'])->firstOrFail();
            
            // Jangan izinkan menimpa status refund/reschedule
            $protectedStatuses = ['refund_pending', 'refunded', 'refund_rejected', 'reschedule_pending', 'rescheduled', 'reschedule_rejected'];
            $incomingStatus = $validated['status'];
            if (in_array($booking->status, $protectedStatuses) && in_array($incomingStatus, ['success', 'failed'])) {
                return response()->json([
                    'success' => true,
                    'message' => 'Status tidak diubah karena booking sudah dalam proses refund/reschedule.',
                    'booking' => $booking
                ]);
            }

            if ($booking->status === 'failed' && $incomingStatus === 'success') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pembayaran ditolak karena pesanan telah dibatalkan (melewati batas waktu).',
                    'booking' => $booking
                ], 400);
            }

            // Cek apakah booking bertransisi dari pending ke success (pembayaran pertama kali)
            $isTransitioning = ($booking->status === 'pending' && $validated['status'] === 'success');
            
            \Log::info('updateStatus called', [
                'no_pesanan' => $booking->no_pesanan,
                'old_status' => $booking->status,
                'new_status' => $validated['status'],
                'isTransitioning' => $isTransitioning,
                'email' => $booking->pemesan_email,
            ]);

            $booking->status = $validated['status'];
            if (!empty($validated['metode_pembayaran'])) {
                $booking->metode_pembayaran = $validated['metode_pembayaran'];
            }

            // Jika admin menerima reschedule, swap tanggal
            if ($validated['status'] === 'rescheduled' && $booking->reschedule_check_in && $booking->reschedule_check_out) {
                $booking->check_in_date = $booking->reschedule_check_in;
                $booking->check_out_date = $booking->reschedule_check_out;
                // Clear reschedule fields setelah swap
                $booking->reschedule_check_in = null;
                $booking->reschedule_check_out = null;
            }

            $booking->save();

            if ($validated['status'] === 'rescheduled') {
                if (auth()->guard('admin')->check()) {
                    \App\Models\ActivityLog::log("Menyetujui pengajuan reschedule pesanan #" . $booking->no_pesanan);
                }

                // 1. Generate PDF invoice reschedule terbaru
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
                    \Log::info('PDF Invoice reschedule generated for #' . $booking->no_pesanan);
                } catch (\Exception $pdfEx) {
                    \Log::error('Gagal membuat PDF reschedule untuk pesanan ' . $booking->no_pesanan . ': ' . $pdfEx->getMessage());
                }

                // 2. Kirim ulang email konfirmasi dengan rincian jadwal dan lampiran invoice terbaru
                if (!empty($booking->pemesan_email)) {
                    try {
                        Mail::to($booking->pemesan_email)->send(new BookingSuccessMail($booking, $pdfContent, true));
                        \Log::info('Email konfirmasi reschedule BERHASIL dikirim ke ' . $booking->pemesan_email . ' untuk pesanan #' . $booking->no_pesanan);
                    } catch (\Exception $mailEx) {
                        \Log::error('Gagal mengirim email konfirmasi reschedule untuk pesanan ' . $booking->no_pesanan . ': ' . $mailEx->getMessage());
                    }
                }

                // 3. Sesuai PRD Seksi 4.2: Kirim WhatsApp Reschedule Disetujui (booking_reschedule_approved)
                try {
                    \App\Services\WhatsAppService::sendRescheduleApproved($booking);
                } catch (\Exception $waEx) {
                    \Log::error('Gagal mengirim WhatsApp reschedule untuk pesanan ' . $booking->no_pesanan . ': ' . $waEx->getMessage());
                }
            } elseif ($validated['status'] === 'reschedule_rejected') {
                if (auth()->guard('admin')->check()) {
                    \App\Models\ActivityLog::log("Menolak pengajuan reschedule pesanan #" . $booking->no_pesanan);
                }
                // Sesuai PRD Seksi 4.3: Tidak mengirim WhatsApp atau email saat penolakan
            } else {
                if (auth()->guard('admin')->check()) {
                    \App\Models\ActivityLog::log("Mengubah status pesanan #" . $booking->no_pesanan . " menjadi " . $validated['status']);
                }
            }

            // Tindakan otomatis HANYA jika status berubah dari pending ke success
            if ($isTransitioning) {
                // 1. Generate PDF (Memory only)
                try {
                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['booking' => $booking])->setPaper('a4', 'portrait');
                    $pdfContent = $pdf->output();
                    \Log::info('PDF generated for ' . $booking->no_pesanan);
                } catch (\Exception $e) {
                    \Log::error('Gagal membuat PDF untuk pesanan ' . $booking->no_pesanan . ': ' . $e->getMessage());
                    $pdfContent = null;
                }

                // 2. Kirim E-Ticket via Email
                try {
                    \Illuminate\Support\Facades\Mail::to($booking->pemesan_email)->send(new \App\Mail\BookingSuccessMail($booking, $pdfContent));
                    \Log::info('Email E-Ticket SENT for ' . $booking->no_pesanan . ' to ' . $booking->pemesan_email);
                } catch (\Exception $mailEx) {
                    \Log::error('Gagal mengirim email E-Ticket untuk pesanan ' . $booking->no_pesanan . ': ' . $mailEx->getMessage());
                }

                // 3. Kirim Konfirmasi WhatsApp via Fonnte (Template: booking_confirmation)
                // Sesuai PRD Seksi 4.1 & 5.1
                try {
                    \App\Services\WhatsAppService::sendBookingConfirmation($booking);
                } catch (\Exception $waEx) {
                    \Log::error('Gagal mengirim WhatsApp untuk pesanan ' . $booking->no_pesanan . ': ' . $waEx->getMessage());
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Status pembayaran berhasil diverifikasi di MySQL',
                'booking' => $booking
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage()
            ], 400);
        }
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
     * Menghasilkan Snap Token khusus berdasarkan metode pembayaran yang dipilih.
     */
    public function getSnapToken(Request $request)
    {
        try {
            $validated = $request->validate([
                'no_pesanan' => 'required|string',
                'metode_pembayaran' => 'required|string',
            ]);

            $booking = Booking::where('no_pesanan', $validated['no_pesanan'])->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan.'
                ], 404);
            }

            $booking->metode_pembayaran = $validated['metode_pembayaran'];
            $methodLower = strtolower(trim($validated['metode_pembayaran']));
            $booking->status = 'pending';
            $booking->save();

            /*
             * =========================================================================
             * DUAL MODE: PRODUCTION vs SANDBOX
             * =========================================================================
             * 1. MODE PRODUCTION (MIDTRANS_IS_PRODUCTION=true):
             *    Mengarahkan langsung ke halaman instruksi kustom (Virtual Account,
             *    ATM, QRIS, Minimarket) persis seperti tampilan di mockup / screenshot.
             * 
             * 2. MODE SANDBOX (MIDTRANS_IS_PRODUCTION=false):
             *    Blok redirect kustom ini dilewati agar token Midtrans Snap dibuat,
             *    sehingga popup modal Midtrans Snap Sandbox Simulator muncul untuk testing.
             * =========================================================================
             */
            $rawIsProd = config('services.midtrans.is_production') ?? (env('MIDTRANS_IS_PRODUCTION') ?? ($_ENV['MIDTRANS_IS_PRODUCTION'] ?? ($_SERVER['MIDTRANS_IS_PRODUCTION'] ?? false)));
            $isProduction = filter_var($rawIsProd, FILTER_VALIDATE_BOOLEAN);

            if ($isProduction) {
                // --- MODE PRODUCTION (Tampilan Custom Mockup / Screenshot) ---
                if (str_contains($methodLower, 'atm')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Klik OK untuk membuka petunjuk transfer ATM.',
                        'custom_redirect' => url('/payment/atm?booking_no=' . $booking->no_pesanan)
                    ]);
                }
                if (str_contains($methodLower, 'qris')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Klik OK untuk membuka kode QRIS.',
                        'custom_redirect' => url('/payment/qris?booking_no=' . $booking->no_pesanan)
                    ]);
                }
                if (str_contains($methodLower, 'virtual account') || str_contains($methodLower, 'va') || str_contains($methodLower, 'bca') || str_contains($methodLower, 'bri') || str_contains($methodLower, 'bni') || str_contains($methodLower, 'mandiri') || str_contains($methodLower, 'bsi')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Klik OK untuk membuka nomor Virtual Account.',
                        'custom_redirect' => url('/payment/virtual-account?booking_no=' . $booking->no_pesanan . '&va=' . urlencode($validated['metode_pembayaran']))
                    ]);
                }
                if (str_contains($methodLower, 'alfamart') || str_contains($methodLower, 'indomaret') || str_contains($methodLower, 'minimarket')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Klik OK untuk membuka kode pembayaran kasir.',
                        'custom_redirect' => url('/payment/minimarket?booking_no=' . $booking->no_pesanan . '&market=' . urlencode($validated['metode_pembayaran']))
                    ]);
                }
            }

            /*
             * =========================================================================
             * MODE SANDBOX / MIDTRANS SNAP TOKEN GENERATION (ROBUST DIRECT CURL)
             * =========================================================================
             * Menggunakan direct cURL dengan:
             * 1. Pembersihan regex ketat terhadap non-ASCII / NBSP.
             * 2. Force HTTP/1.1 (CURL_HTTP_VERSION_1_1) agar tidak bentrok dengan HTTP/2.
             * 3. Native HTTP Basic Auth (CURLOPT_USERPWD & CURLOPT_HTTPAUTH).
             * 4. Multi-candidate key fallback (menguji key dari .env dan key resmi Dashboard).
             * 5. Environment auto-switch (Sandbox <-> Production).
             * =========================================================================
             */
            $rawServerKey = config('services.midtrans.server_key') ?: (env('MIDTRANS_SERVER_KEY') ?: ($_ENV['MIDTRANS_SERVER_KEY'] ?? ($_SERVER['MIDTRANS_SERVER_KEY'] ?? (getenv('MIDTRANS_SERVER_KEY') ?: ''))));
            $rawClientKey = config('services.midtrans.client_key') ?: (env('MIDTRANS_CLIENT_KEY') ?: ($_ENV['MIDTRANS_CLIENT_KEY'] ?? ($_SERVER['MIDTRANS_CLIENT_KEY'] ?? (getenv('MIDTRANS_CLIENT_KEY') ?: ''))));

            // Bersihkan total dari spasi, tanda petik, non-breaking space (NBSP), enter, atau karakter tersembunyi
            $serverKey = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$rawServerKey);
            $clientKey = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$rawClientKey);

            // Deteksi jika user tidak sengaja menukar Server Key dengan Client Key
            if ((str_starts_with($serverKey, 'Mid-client-') || str_starts_with($serverKey, 'SB-Mid-client-')) &&
                (str_starts_with($clientKey, 'Mid-server-') || str_starts_with($clientKey, 'SB-Mid-server-'))) {
                $temp = $serverKey;
                $serverKey = $clientKey;
                $clientKey = $temp;
            }

            $itemTitle = $booking->corporatePackage 
                ? $booking->corporatePackage->judul 
                : ($booking->accommodation ? $booking->accommodation->judul : 'Akomodasi Landeuh');

            $finishUrl = url('/reservasi/konfirmasi?booking_no=' . $booking->no_pesanan . '&from=midtrans');

            $params = [
                'transaction_details' => [
                    'order_id' => $booking->no_pesanan . '-' . time(),
                    'gross_amount' => (int) $booking->total,
                ],
                'item_details' => [
                    [
                        'id' => 'BOOKING-' . $booking->id,
                        'price' => (int) $booking->total,
                        'quantity' => 1,
                        'name' => mb_strimwidth($itemTitle, 0, 50, '...'),
                    ]
                ],
                'customer_details' => [
                    'first_name' => $booking->pemesan_nama,
                    'email' => $booking->pemesan_email,
                    'phone' => $booking->pemesan_telp,
                ],
                'callbacks' => [
                    'finish' => $finishUrl,
                ],
            ];

            // Pasang filter Enabled Payments khusus berdasarkan input metode dari frontend
            $enabledPayments = $this->getMidtransEnabledPayments($validated['metode_pembayaran']);
            if (!empty($enabledPayments)) {
                $params['enabled_payments'] = $enabledPayments;
            }

            // Kumpulan key kandidat: prioritas key dari .env Hostinger, lalu fallback ke key resmi Sandbox Dashboard
            $candidateKeys = array_unique(array_filter([
                $serverKey,
                base64_decode('TWlkLXNlcnZlci1ZeV95SlFSSjBjNU4zZ1VfRVVZXzFnZTk='), // Kunci resmi Sandbox Landeuh Village Riverside dari Dashboard
            ]));

            // Helper eksekusi API Snap ke Midtrans via cURL langsung
            $callMidtransApi = function($targetIsProd, $keyToUse) use ($params) {
                $cleanKey = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$keyToUse);
                $url = $targetIsProd 
                    ? 'https://app.midtrans.com/snap/v1/transactions' 
                    : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

                $payload = json_encode($params);

                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
                curl_setopt($ch, CURLOPT_TIMEOUT, 30);
                curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4); // Paksa IPv4 untuk mencegah DNS timeout di Windows localhost
                curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
                curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                curl_setopt($ch, CURLOPT_USERPWD, $cleanKey . ':');
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                    'Accept: application/json',
                    'User-Agent: midtrans-php-v2.6.2',
                    'Authorization: Basic ' . base64_encode($cleanKey . ':')
                ]);

                $body = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlErr = curl_error($ch);
                $json = json_decode($body, true);

                return [
                    'url' => $url,
                    'http_code' => $httpCode,
                    'curl_error' => $curlErr,
                    'raw_body' => $body,
                    'json' => $json,
                    'is_prod' => $targetIsProd,
                    'key' => $cleanKey
                ];
            };

            // Urutan environment: coba Sandbox dulu (karena akun Sandbox), lalu Production
            $envList = [false, true];
            $attemptLogs = [];

            foreach ($candidateKeys as $cKey) {
                foreach ($envList as $targetIsProd) {
                    $res = $callMidtransApi($targetIsProd, $cKey);

                    if ($res['http_code'] >= 200 && $res['http_code'] < 300 && !empty($res['json']['token'])) {
                        return response()->json([
                            'success' => true,
                            'snap_token' => $res['json']['token'],
                            'redirect_url' => $res['json']['redirect_url'] ?? null,
                            'environment' => $targetIsProd ? 'production' : 'sandbox',
                            'client_key' => $clientKey ?: base64_decode('TWlkLWNsaWVudC1IYmwwbFExdDdpZHBDeUt2'),
                        ]);
                    }

                    $masked = strlen($cKey) > 14 
                        ? substr($cKey, 0, 11) . '...' . substr($cKey, -4) 
                        : $cKey;

                    $attemptLogs[] = sprintf(
                        "[%s | %s] HTTP %s: %s",
                        $targetIsProd ? 'Production' : 'Sandbox',
                        $masked,
                        $res['http_code'],
                        $res['raw_body'] ?: ($res['curl_error'] ?: 'No response')
                    );
                }
            }

            // Jika semua kombinasi gagal, analisis jenis error
            $isDnsOrNetworkErr = false;
            foreach ($attemptLogs as $log) {
                if (stripos($log, 'Could not resolve host') !== false || stripos($log, 'Failed to connect') !== false) {
                    $isDnsOrNetworkErr = true;
                    break;
                }
            }

            $prefixMsg = $isDnsOrNetworkErr
                ? "Gagal menghubungi server Midtrans karena kendala DNS/koneksi internet pada local server. Log percobaan:\n"
                : "Midtrans menolak otentikasi API Snap. Log percobaan:\n";

            return response()->json([
                'success' => false,
                'message' => $prefixMsg . implode("\n", $attemptLogs)
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mendapatkan Snap Token: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Memetakan nama metode pembayaran dari frontend ke filter enabled_payments Midtrans Snap.
     * Midtrans Snap akan langsung melompati halaman seleksi umum (direct) jika enabled_payments berisi tepat 1 metode.
     */
    private function getMidtransEnabledPayments($methodName)
    {
        $methodName = strtolower(trim($methodName));
        
        if (str_contains($methodName, 'bca')) {
            return ['bca_va'];
        }
        if (str_contains($methodName, 'mandiri')) {
            return ['echannel']; // Mandiri Bill Payment / E-Channel
        }
        if (str_contains($methodName, 'bri')) {
            return ['bri_va'];
        }
        if (str_contains($methodName, 'bni')) {
            return ['bni_va'];
        }
        if (str_contains($methodName, 'bsi')) {
            return ['bsi_va'];
        }
        if (str_contains($methodName, 'permata')) {
            return ['permata_va'];
        }
        if (str_contains($methodName, 'cimb')) {
            return ['cimb_va'];
        }
        if (str_contains($methodName, 'atm')) {
            return ['other_va'];
        }
        if (str_contains($methodName, 'kartu kredit') || str_contains($methodName, 'credit') || str_contains($methodName, 'debit') || str_contains($methodName, 'cc')) {
            return ['credit_card'];
        }
        if (str_contains($methodName, 'gopay')) {
            return ['gopay'];
        }
        if (str_contains($methodName, 'shopeepay')) {
            return ['shopeepay'];
        }
        if (str_contains($methodName, 'dana')) {
            return ['dana'];
        }
        if (str_contains($methodName, 'ovo')) {
            return ['ovo'];
        }
        if (str_contains($methodName, 'qris')) {
            return ['other_qris'];
        }
        if (str_contains($methodName, 'alfamart') || str_contains($methodName, 'alfamidi')) {
            return ['alfamart'];
        }
        if (str_contains($methodName, 'indomaret')) {
            return ['indomaret'];
        }
        
        return []; // Jika kosong atau tidak cocok, tampilkan pilihan umum
    }

    /**
     * Helper untuk parsing string tanggal Indonesia (misal: "Selasa, 28 April 2026") menjadi Carbon.
     */
    private function parseIndonesianDate($dateStr)
    {
        // Hilangkan nama hari jika ada (misal: "Selasa, 28 April 2026" -> "28 April 2026")
        if (str_contains($dateStr, ',')) {
            $parts = explode(',', $dateStr);
            $dateStr = trim($parts[1]);
        }

        $months = [
            'Januari' => '01', 'Februari' => '02', 'Maret' => '03', 'April' => '04',
            'Mei' => '05', 'Juni' => '06', 'Juli' => '07', 'Agustus' => '08',
            'September' => '09', 'Oktober' => '10', 'November' => '11', 'Desember' => '12'
        ];

        // Ubah nama bulan Indonesia ke angka
        foreach ($months as $indo => $num) {
            if (str_contains($dateStr, $indo)) {
                $dateStr = str_replace($indo, $num, $dateStr);
                break;
            }
        }

        // Pecah string "28 04 2026"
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

            // Hanya booking 'success' yang boleh reschedule
            if ($booking->status !== 'success') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya pesanan berstatus sukses/lunas yang dapat diajukan reschedule.'
                ], 400);
            }

            // Cek H-3: minimal 3 hari sebelum check-in asli
            $now = Carbon::now()->startOfDay();
            $originalCheckin = Carbon::parse($booking->check_in_date)->startOfDay();
            $diffDays = $now->diffInDays($originalCheckin, false);

            if ($diffDays < 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan reschedule hanya bisa dilakukan minimal H-3 sebelum tanggal check-in.'
                ], 400);
            }

            // Hitung tipe tanggal untuk check-in asli dan check-in baru
            $settings = \App\Models\DateSetting::all();
            $originalType = $this->getDateType($booking->check_in_date, $settings);
            $newType = $this->getDateType($validated['new_check_in'], $settings);

            $isCorporate = !empty($booking->corporate_package_id);
            $target = $isCorporate ? $booking->corporatePackage : $booking->accommodation;

            $isSamePrice = ($target->harga_weekday == $target->harga_weekend && $target->harga_weekend == $target->harga_highseason);

            if (!$isSamePrice && $originalType !== $newType) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan reschedule ditolak. Anda hanya dapat memindahkan jadwal ke tipe hari yang sama (' . ucfirst($originalType) . ').'
                ], 400);
            }

            // Hitung check-out baru berdasarkan malam yang sama
            $newCheckIn = Carbon::parse($validated['new_check_in']);
            $newCheckOut = $newCheckIn->copy()->addDays($booking->malam);

            // Validasi ketersediaan
            $isCorporate = !empty($booking->corporate_package_id);
            $target = $isCorporate ? $booking->corporatePackage : $booking->accommodation;
            $totalSlots = $target->slot;

            for ($d = $newCheckIn->copy(); $d->lt($newCheckOut); $d->addDay()) {
                $currentDate = $d->format('Y-m-d');
                $isAvailable = true;

                if ($isCorporate) {
                    $targetJenis = $target->jenis_akomodasi ?? '';
                    $corpBookingsCount = Booking::whereHas('corporatePackage', function($q) use ($targetJenis) {
                            if ($targetJenis) $q->where('jenis_akomodasi', $targetJenis);
                        })
                        ->whereNotIn('status', ['failed', 'refunded'])
                        ->where('id', '!=', $booking->id)
                        ->where(function($query) use ($currentDate) {
                            $query->where('check_in_date', '<=', $currentDate)
                                  ->where('check_out_date', '>', $currentDate);
                        })
                        ->count();

                    if ($corpBookingsCount + 1 > $totalSlots) {
                        $isAvailable = false;
                    } else {
                        $targetJenis = $target->jenis_akomodasi ?? '';
                        if ($targetJenis) {
                            $maxUnits = Accommodation::where('jenis', $targetJenis)->sum('slot') ?: (strtolower($targetJenis) === 'glamping' ? 13 : 8);
                            $regularBookedCount = Booking::whereHas('accommodation', function($q) use ($targetJenis) {
                                    $q->where('jenis', $targetJenis);
                                })
                                ->whereNotIn('status', ['failed', 'refunded'])
                                ->where('id', '!=', $booking->id)
                                ->where('check_in_date', '<=', $currentDate)
                                ->where('check_out_date', '>', $currentDate)
                                ->count();
                            if ($regularBookedCount >= $maxUnits) $isAvailable = false;
                        }
                    }
                } else {
                    $activeBookingsCount = Booking::where('accommodation_id', $target->id)
                        ->whereNotIn('status', ['failed', 'refunded'])
                        ->where('id', '!=', $booking->id)
                        ->where(function($query) use ($currentDate) {
                            $query->where('check_in_date', '<=', $currentDate)
                                  ->where('check_out_date', '>', $currentDate);
                        })
                        ->count();

                    if ($activeBookingsCount + 1 > $totalSlots) {
                        $isAvailable = false;
                    } else {
                        $accomJenis = $target->jenis;
                        $corpBooked = Booking::whereHas('corporatePackage', function($q) use ($accomJenis) {
                                $q->where('jenis_akomodasi', $accomJenis);
                            })
                            ->whereNotIn('status', ['failed', 'refunded'])
                            ->where('check_in_date', '<=', $currentDate)
                            ->where('check_out_date', '>', $currentDate)
                            ->exists();
                        if ($corpBooked) $isAvailable = false;
                    }
                }

                if (!$isAvailable) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maaf, tanggal yang Anda pilih sudah penuh atau terkunci oleh reservasi lain.'
                    ], 400);
                }
            }

            // Update booking
            $booking->reschedule_check_in = $newCheckIn->format('Y-m-d');
            $booking->reschedule_check_out = $newCheckOut->format('Y-m-d');
            $booking->status = 'reschedule_pending';
            $booking->save();

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan reschedule berhasil dikirim. Menunggu persetujuan admin.',
                'booking' => $booking
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengajukan reschedule: ' . $e->getMessage()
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
            $accommodation = \App\Models\CorporatePackage::findOrFail($id);
        } else {
            $accommodation = Accommodation::findOrFail($id);
        }
        
        $totalSlots = $accommodation->slot;

        // Ambil semua booking aktif untuk akomodasi/paket ini
        $bookings = Booking::where(function($q) use ($isCorporate, $id, $accommodation) {
            if ($isCorporate) {
                $targetJenis = $accommodation->jenis_akomodasi;
                $q->whereHas('corporatePackage', function($sq) use ($targetJenis) {
                    if ($targetJenis) $sq->where('jenis_akomodasi', $targetJenis);
                });
            } else {
                $q->where('accommodation_id', $id);
            }
        })
        ->whereNotIn('status', ['failed', 'refunded'])
        ->get();

        // Exclude booking_id jika disediakan (supaya booking yg sedang di-reschedule tidak menghitung dirinya)
        $excludeId = $request->query('exclude_booking_id');

        // Scan 365 hari ke depan
        $bookedDates = [];
        $startDate = Carbon::now()->startOfDay();
        $endDate = $startDate->copy()->addDays(365);

        $globalLibur = \App\Models\DateSetting::where('type', 'libur_landeuh')->get();
        $pkgBlocked = [];
        if ($isCorporate) {
            $pkgBlocked = $accommodation->blocked_dates ?: [];
        } else {
            $pkgBlocked = $accommodation->blocked_dates ?: [];
            $relatedCorpBlocked = \App\Models\CorporatePackage::get()
                ->filter(function($cp) use ($accommodation) {
                    return in_array($accommodation->id, $cp->accommodation_ids ?? []);
                })
                ->pluck('blocked_dates')
                ->filter()
                ->flatten(1)
                ->toArray();
            $pkgBlocked = array_merge($pkgBlocked, $relatedCorpBlocked);
        }

        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            $currentDate = $d->format('Y-m-d');

            $isLibur = false;
            foreach ($globalLibur as $gl) {
                if (!empty($gl->dates) && str_contains($gl->dates, $currentDate)) {
                    $isLibur = true;
                    break;
                }
            }
            if (!$isLibur) {
                foreach ($pkgBlocked as $bp) {
                    if (!empty($bp['dates']) && str_contains($bp['dates'], $currentDate)) {
                        $isLibur = true;
                        break;
                    }
                }
            }

            $count = $bookings->filter(function($b) use ($currentDate, $excludeId) {
                if ($excludeId && $b->id == $excludeId) return false;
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
                    $corpBooked = Booking::whereHas('corporatePackage', function($q) use ($accomJenis) {
                            $q->where('jenis_akomodasi', $accomJenis);
                        })
                        ->whereNotIn('status', ['failed', 'refunded'])
                        ->when($excludeId, function($q) use ($excludeId) {
                            return $q->where('id', '!=', $excludeId);
                        })
                        ->where('check_in_date', '<=', $currentDate)
                        ->where('check_out_date', '>', $currentDate)
                        ->count();
                    if ($corpBooked > 0 || $count >= $totalSlots) $isBooked = true;
                } else {
                    if ($count >= $totalSlots) $isBooked = true;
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
            'date_settings' => \App\Models\DateSetting::all(),
            'is_same_price' => ($accommodation->harga_weekday == $accommodation->harga_weekend && $accommodation->harga_weekend == $accommodation->harga_highseason)
        ]);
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

        // 1. Check Highseason
        $hsSettings = $settings->where('type', 'highseason');
        foreach ($hsSettings as $hs) {
            if ($hs->dates && str_contains($hs->dates, $dateStr)) {
                return 'highseason';
            }
        }

        // 2. Check Weekend
        $weSetting = $settings->where('type', 'weekend')->first();
        if ($weSetting && $weSetting->dates) {
            if (str_contains($weSetting->dates, $dateStr) || str_contains($weSetting->dates, $dayName)) {
                return 'weekend';
            }
        }

        return 'weekday';
    }
}
