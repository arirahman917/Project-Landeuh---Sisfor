<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ReservasiController;

Route::get('/', [LandingController::class, 'index'])->name('home');



Route::get('/akomodasi', [LandingController::class, 'akomodasi'])->name('akomodasi.index');
Route::get('/paket-corporate', [LandingController::class, 'corporate'])->name('akomodasi.corporate');

Route::get('/sitemap.xml', function () {
    $candidates = [
        public_path('sitemap.xml'),
        base_path('public/sitemap.xml'),
        base_path('public_html/sitemap.xml'),
    ];
    foreach ($candidates as $path) {
        if (file_exists($path)) {
            return response(file_get_contents($path), 200, ['Content-Type' => 'application/xml; charset=utf-8']);
        }
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    <url>
        <loc>https://landeuhvillage.com/</loc>
        <lastmod>2026-10-28</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
        <image:image>
            <image:loc>https://landeuhvillage.com/images/akomodasi/carousel/a.webp</image:loc>
            <image:title>Landeuh Village Riverside - Glamping &amp; Villa Tepi Sungai Bogor</image:title>
            <image:caption>Suasana asri glamping dan kabin tepi sungai di Landeuh Village Riverside Bogor</image:caption>
        </image:image>
    </url>
    <url>
        <loc>https://landeuhvillage.com/akomodasi</loc>
        <lastmod>2026-10-28</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
        <image:image>
            <image:loc>https://landeuhvillage.com/images/akomodasi/glamping_vip/c.webp</image:loc>
            <image:title>Akomodasi Glamping dan Kabin Landeuh Village Riverside</image:title>
        </image:image>
    </url>
    <url>
        <loc>https://landeuhvillage.com/paket-corporate</loc>
        <lastmod>2026-10-28</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
        <image:image>
            <image:loc>https://landeuhvillage.com/images/akomodasi/paket_corporate/a.webp</image:loc>
            <image:title>Paket Gathering Kantor dan Outbound Landeuh Village Riverside</image:title>
        </image:image>
    </url>
</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
});

Route::get('/debug-session-set', function () {
    session(['test_key' => 'Hello from session! ' . time()]);
    return 'Session set. Now go to /debug-session-get';
});

Route::get('/debug-session-get', function () {
    return 'Session value: ' . session('test_key', 'NOT SET') . ' | Driver: ' . config('session.driver');
});

Route::get('/debug-login', function () {
    $user = \App\Models\User::first();
    if (!$user) {
        return 'No users in database. Please register first.';
    }
    Auth::login($user);
    // Don't regenerate session here just to see if regenerate() is the culprit
    return 'Logged in as ' . $user->email . '. Now go to /debug-check';
});

Route::get('/debug-check', function () {
    if (Auth::check()) {
        return 'LOGGED IN: ' . Auth::user()->email;
    } else {
        return 'NOT LOGGED IN. Session data: ' . json_encode(session()->all());
    }
});

Route::get('/clear-cache', function () {
    $cleared = [];
    $bootstrapCache = base_path('bootstrap/cache');
    if (file_exists($bootstrapCache . '/config.php')) {
        @unlink($bootstrapCache . '/config.php');
        $cleared[] = 'bootstrap/cache/config.php';
    }
    if (file_exists($bootstrapCache . '/routes-v7.php')) {
        @unlink($bootstrapCache . '/routes-v7.php');
        $cleared[] = 'bootstrap/cache/routes-v7.php';
    }
    if (file_exists($bootstrapCache . '/services.php')) {
        @unlink($bootstrapCache . '/services.php');
        $cleared[] = 'bootstrap/cache/services.php';
    }
    if (file_exists($bootstrapCache . '/packages.php')) {
        @unlink($bootstrapCache . '/packages.php');
        $cleared[] = 'bootstrap/cache/packages.php';
    }
    
    try {
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        $cleared[] = 'Artisan cache cleared';
    } catch (\Throwable $e) {}
    
    if (function_exists('opcache_reset')) {
        @opcache_reset();
        $cleared[] = 'OPcache';
    }

    return response('<h1>Cache Cleared Successfully!</h1><p>Items cleared: ' . implode(', ', $cleared) . '</p><p>Pengaturan terbaru sudah aktif.</p>', 200)
        ->header('Content-Type', 'text/html');
});

Route::get('/debug-email', function (\Illuminate\Http\Request $request) {
    try {
        $targetEmail = $request->query('to', config('mail.from.address'));
        
        // Buat dummy booking
        $booking = \App\Models\Booking::first();
        if (!$booking) {
            return 'ERROR: Tidak ada data booking di database untuk dites.';
        }

        // Generate dummy PDF content
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['booking' => $booking])->setPaper('a4', 'portrait');
        $pdfContent = $pdf->output();

        // Tes kirim email dengan attachment (persis seperti saat checkout)
        \Illuminate\Support\Facades\Mail::to($targetEmail)->send(new \App\Mail\BookingSuccessMail($booking, $pdfContent));
        
        return 'SUCCESS: Email E-Ticket (dengan attachment PDF) berhasil dikirim via ' . config('mail.default') . ' ke ' . $targetEmail . '!<br>Cek inbox/spam Anda.';
    } catch (\Exception $e) {
        return 'ERROR: ' . $e->getMessage() . '<br><br>Trace:<br>' . nl2br($e->getTraceAsString());
    }
});

Route::get('/debug-wa-status', function (\Illuminate\Http\Request $request) {
    $provider = config('services.whatsapp.provider') ?: env('WA_PROVIDER', 'fonnte');
    $fonnteToken = config('services.fonnte.token') 
        ?: (env('FONNTE_TOKEN') 
        ?: ($_ENV['FONNTE_TOKEN'] ?? ($_SERVER['FONNTE_TOKEN'] ?? (getenv('FONNTE_TOKEN') ?: ''))));
    $senderNum = config('services.whatsapp.sender') ?: env('WA_SENDER_NUMBER', '6285692811221');
    $adminNum = config('services.whatsapp.admin') ?: env('WA_ADMIN_NUMBER', '085779012797');

    // Cek koneksi device Fonnte
    $fonnteCheck = null;
    if ($fonnteToken) {
        try {
            $res = \Illuminate\Support\Facades\Http::asForm()
                ->withHeaders(['Authorization' => $fonnteToken])
                ->post('https://api.fonnte.com/device');
            $fonnteCheck = [
                'status' => $res->status(),
                'data' => $res->json(),
            ];
        } catch (\Exception $e) {
            $fonnteCheck = 'Exception: ' . $e->getMessage();
        }
    }

    // Fitur Live Test Kirim Pesan: ?kirim_tes=08xxxx
    $testResult = null;
    $targetTest = $request->query('kirim_tes') ?? $request->query('to') ?? $request->query('test');
    if ($targetTest) {
        try {
            $testMsg = "Halo! Ini adalah pesan uji coba resmi dari Bot Landeuh Village Riverside via Fonnte Gateway.\n\nKoneksi antara server website Anda dan WhatsApp Bot telah BERHASIL 100%! 🎉";
            $success = \App\Services\WhatsAppService::sendMessage($targetTest, $testMsg);
            $testResult = [
                'target' => $targetTest,
                'sent_status' => $success ? 'BERHASIL TERKIRIM' : 'GAGAL TERKIRIM (Cek logs)',
            ];
        } catch (\Exception $e) {
            $testResult = [
                'target' => $targetTest,
                'sent_status' => 'ERROR: ' . $e->getMessage(),
            ];
        }
    }

    $logPath = storage_path('logs/laravel.log');
    $logs = [];
    if (file_exists($logPath)) {
        $all = file($logPath);
        $logs = array_slice($all, -40);
    }

    return response()->json([
        'active_provider' => $provider,
        'fonnte_status' => [
            'has_token' => !empty($fonnteToken),
            'token_preview' => $fonnteToken ? substr($fonnteToken, 0, 4) . '...' . substr($fonnteToken, -4) : null,
            'sender_number' => $senderNum,
            'admin_number' => $adminNum,
            'device_check' => $fonnteCheck,
        ],
        'live_test_send' => $testResult ?? 'Untuk tes kirim pesan instan ke WA Anda, tambahkan parameter di URL: ?kirim_tes=08xxxxxxxxx',
        'recent_logs' => $logs,
    ]);
});

Route::get('/pesanan', function () {
    $bookings = [];
    if (Auth::check()) {
        $bookings = \App\Models\Booking::where('pemesan_email', Auth::user()->email)
            ->with(['accommodation', 'corporatePackage'])
            ->orderBy('created_at', 'desc')
            ->get();
    }
    return view('pesanan.index', compact('bookings'));
})->name('pesanan.index');

Route::get('/reservasi/overview/{id}', function (Illuminate\Http\Request $request, $id) {
    $isCorporate = $request->query('is_corporate') == '1';
    
    if ($isCorporate) {
        $accommodation = \App\Models\CorporatePackage::findOrFail($id);
    } else {
        $accommodation = \App\Models\Accommodation::findOrFail($id);
    }
    
    $checkinParam = $request->query('checkin');
    $malam = intval($request->query('malam') ?? 1);
    
    try {
        $checkInDate = $checkinParam ? \Carbon\Carbon::parse($checkinParam) : \Carbon\Carbon::now();
    } catch (\Exception $e) {
        $checkInDate = \Carbon\Carbon::now();
    }
    
    $checkOutDate = $checkInDate->copy()->addDays($malam);
    
    // Calculate the maximum bookings on any single night in this range
    $maxBookedCount = 0;
    for ($d = $checkInDate->copy(); $d->lt($checkOutDate); $d->addDay()) {
        $currentDate = $d->format('Y-m-d');
        
        $query = \App\Models\Booking::whereNotIn('status', ['failed', 'refunded'])
            ->where(function($q) use ($currentDate) {
                $q->where('check_in_date', '<=', $currentDate)
                  ->where('check_out_date', '>', $currentDate);
            });
            
        if ($isCorporate) {
            $targetJenis = $accommodation->jenis_akomodasi;
            $query->whereHas('corporatePackage', function($q) use ($targetJenis) {
                if ($targetJenis) $q->where('jenis_akomodasi', $targetJenis);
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
    
    // Fetch all DateSettings from database
    $dateSettings = \App\Models\DateSetting::all();

    return view('reservasi.overview', [
        'id' => $id,
        'accommodation' => $accommodation,
        'dateSettings' => $dateSettings,
        'remainingSlots' => $remainingSlots,
        'totalSlots' => $accommodation->slot,
        'isCorporate' => $isCorporate
    ]);
})->name('reservasi.overview');

Route::post('/reservasi/store', [ReservasiController::class, 'store'])->name('reservasi.store');
Route::post('/reservasi/get-snap-token', [ReservasiController::class, 'getSnapToken'])->name('reservasi.snap-token');
Route::post('/reservasi/update-status', [ReservasiController::class, 'updateStatus'])->name('reservasi.update-status');
Route::get('/invoice/{no_pesanan}/download', [ReservasiController::class, 'downloadInvoice'])->name('invoice.download');
Route::post('/reservasi/reschedule', [ReservasiController::class, 'submitReschedule'])->name('reservasi.reschedule');
Route::get('/reservasi/booked-dates/{id}', [ReservasiController::class, 'getBookedDates'])->name('reservasi.booked-dates');

Route::get('/reservasi/metode-pembayaran/{id}', function (Illuminate\Http\Request $request, $id) {
    $booking = null;
    $bookingNo = $request->query('booking_no') ?? $request->query('order_id');
    if ($bookingNo) {
        $booking = \App\Models\Booking::where('no_pesanan', $bookingNo)->with(['accommodation', 'corporatePackage'])->first();
    }
    return response()
        ->view('reservasi.metode', ['id' => $id, 'booking' => $booking])
        ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');
})->name('reservasi.metode');

Route::get('/payment/virtual-account', function (Illuminate\Http\Request $request) {
    $booking = null;
    $bookingNo = $request->query('booking_no') ?? $request->query('order_id');
    if ($bookingNo) {
        $booking = \App\Models\Booking::where('no_pesanan', $bookingNo)->with(['accommodation', 'corporatePackage'])->first();
    }
    return view('payment.virtual-account', compact('booking'));
})->name('payment.virtual-account');

Route::get('/payment/atm', function (Illuminate\Http\Request $request) {
    $booking = null;
    $bookingNo = $request->query('booking_no') ?? $request->query('order_id');
    if ($bookingNo) {
        $booking = \App\Models\Booking::where('no_pesanan', $bookingNo)->with(['accommodation', 'corporatePackage'])->first();
    }
    return view('payment.atm', compact('booking'));
})->name('payment.atm');

Route::get('/payment/minimarket', function (Illuminate\Http\Request $request) {
    $booking = null;
    $bookingNo = $request->query('booking_no') ?? $request->query('order_id');
    if ($bookingNo) {
        $booking = \App\Models\Booking::where('no_pesanan', $bookingNo)->with(['accommodation', 'corporatePackage'])->first();
    }
    return view('payment.minimarket', compact('booking'));
})->name('payment.minimarket');

Route::get('/payment/qris', function (Illuminate\Http\Request $request) {
    $booking = null;
    $bookingNo = $request->query('booking_no') ?? $request->query('order_id');
    if ($bookingNo) {
        $booking = \App\Models\Booking::where('no_pesanan', $bookingNo)->with(['accommodation', 'corporatePackage'])->first();
    }
    return view('payment.qris', compact('booking'));
})->name('payment.qris');

Route::get('/reservasi/konfirmasi', function (Illuminate\Http\Request $request) {
    $booking = null;
    $bookingNo = $request->query('booking_no') ?? $request->query('order_id');
    if ($bookingNo) {
        $booking = \App\Models\Booking::where('no_pesanan', $bookingNo)->with(['accommodation', 'corporatePackage'])->first();
    }

    // Jika status masih pending dan metodenya adalah salah satu dari 4 metode khusus, arahkan langsung ke halaman instruksinya
    if ($booking && ($booking->status === 'pending' || $request->query('status') === 'pending')) {
        $mLower = strtolower(trim($booking->metode_pembayaran ?? $request->query('payment_method') ?? ''));
        if (str_contains($mLower, 'atm')) {
            return redirect()->to('/payment/atm?booking_no=' . $booking->no_pesanan);
        }
        if (str_contains($mLower, 'qris')) {
            return redirect()->to('/payment/qris?booking_no=' . $booking->no_pesanan);
        }
        if (str_contains($mLower, 'virtual account') || str_contains($mLower, 'va') || str_contains($mLower, 'bca') || str_contains($mLower, 'bri') || str_contains($mLower, 'bni') || str_contains($mLower, 'mandiri') || str_contains($mLower, 'bsi')) {
            return redirect()->to('/payment/virtual-account?booking_no=' . $booking->no_pesanan . '&va=' . urlencode($booking->metode_pembayaran ?? 'BRI'));
        }
        if (str_contains($mLower, 'alfamart') || str_contains($mLower, 'indomaret') || str_contains($mLower, 'minimarket')) {
            return redirect()->to('/payment/minimarket?booking_no=' . $booking->no_pesanan . '&market=' . urlencode($booking->metode_pembayaran ?? 'Alfamart'));
        }
    }

    return view('reservasi.konfirmasi', compact('booking'));
})->name('reservasi.konfirmasi');

// ══════════════════════════════════════════════════════════════
// USER AUTH
// ══════════════════════════════════════════════════════════════
use App\Http\Controllers\AuthController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::get('/reset-password/{token}', function ($token, Illuminate\Http\Request $request) {
    return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
})->name('password.reset');

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/')->with('success', 'Email berhasil diverifikasi.');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Illuminate\Http\Request $request) {
    if ($request->user()->hasVerifiedEmail()) {
        return response()->json(['message' => 'Email sudah diverifikasi.'], 200);
    }
    app()->terminating(function () use ($request) {
        try {
            $request->user()->sendEmailVerificationNotification();
        } catch (\Exception $e) {
            \Log::error('Failed to resend verification email: ' . $e->getMessage());
        }
    });
    return response()->json(['message' => 'Proses pengiriman email di latar belakang telah dimulai!'], 200);
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// ══════════════════════════════════════════════════════════════
// ADMIN — Frontend-only auth (sessionStorage)
// ══════════════════════════════════════════════════════════════
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\PelangganController;

Route::prefix('admin')->group(function () {

    Route::get('/login', function () {
        if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    })->name('admin.login');

    Route::post('/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
    Route::post('/logout', [AuthController::class, 'adminLogout'])->name('admin.logout.post');

    Route::get('/register', function () {
        if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.register');
    })->name('admin.register');

    Route::post('/register', [AuthController::class, 'adminRegister'])->name('admin.register.post');

    Route::get('/dashboard', [UnitController::class, 'index'])->name('admin.dashboard');

    Route::get('/unit', [UnitController::class, 'index'])->name('admin.unit.index');
    Route::post('/unit', [UnitController::class, 'store'])->name('admin.unit.store');
    Route::put('/unit/{id}', [UnitController::class, 'update'])->name('admin.unit.update');
    Route::delete('/unit/{id}', [UnitController::class, 'destroy'])->name('admin.unit.destroy');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('admin.pesanan.index');

    Route::get('/reschedule', function () {
        // Fetch bookings that are related to reschedule (pending, rescheduled, or rejected)
        $bookings = \App\Models\Booking::with(['accommodation', 'corporatePackage'])
            ->whereIn('status', ['reschedule_pending', 'rescheduled', 'reschedule_rejected'])
            ->orderBy('updated_at', 'desc')
            ->get();
            
        $formattedBookings = $bookings->map(function ($booking) {
            $statusMap = [
                'reschedule_pending' => 'pending',
                'rescheduled' => 'accepted',
                'reschedule_rejected' => 'rejected'
            ];

            $isCorporate = !is_null($booking->corporate_package_id);
            if ($isCorporate && $booking->corporatePackage) {
                $paxVal = !empty($booking->jumlah_pax) ? $booking->jumlah_pax : $booking->corporatePackage->max_orang;
                $akomodasiLabel = $booking->corporatePackage->judul;
                $akomodasiCap   = '(' . $paxVal . ' pax)';
            } elseif ($booking->accommodation) {
                $akomodasiLabel = $booking->accommodation->judul;
                $akomodasiCap   = '(' . $booking->accommodation->max_orang . ' pax)';
            } else {
                $akomodasiLabel = '—';
                $akomodasiCap   = '';
            }

            return [
                'id' => $booking->id,
                'noPesanan' => $booking->no_pesanan,
                'pemesanNama' => $booking->pemesan_nama,
                'pemesanTelp' => $booking->pemesan_telp,
                'pemesanEmail' => $booking->pemesan_email,
                'namaTamu' => $booking->nama_tamu,
                'akomodasi' => $akomodasiLabel,
                'akomodasiCap' => $akomodasiCap,
                'malam' => $booking->malam,
                'tanggalDipesan' => $booking->created_at->locale('id')->isoFormat('D MMM YYYY'),
                'checkin' => $booking->check_in_date->locale('id')->isoFormat('ddd, D MMM YYYY'),
                'checkout' => $booking->check_out_date->locale('id')->isoFormat('ddd, D MMM YYYY'),
                'rescheduleCheckin' => $booking->reschedule_check_in ? $booking->reschedule_check_in->locale('id')->isoFormat('ddd, D MMM YYYY') : '-',
                'rescheduleCheckout' => $booking->reschedule_check_out ? $booking->reschedule_check_out->locale('id')->isoFormat('ddd, D MMM YYYY') : '-',
                'total' => $booking->total,
                'metode' => $booking->metode_pembayaran,
                'status' => $statusMap[$booking->status] ?? 'pending',
                'tanggalAjuan' => $booking->updated_at->locale('id')->isoFormat('D MMM YYYY'),
                'isCorporate' => $isCorporate,
            ];
        });
        
        return view('admin.pesanan.reschedule', compact('formattedBookings'));
    })->name('admin.reschedule.index');

    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('admin.pelanggan.index');
    Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])->name('admin.pelanggan.update');
    Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('admin.pelanggan.destroy');

    Route::get('/corporate', [App\Http\Controllers\Admin\CorporatePackageController::class, 'index'])->name('admin.corporate.index');
    Route::post('/corporate', [App\Http\Controllers\Admin\CorporatePackageController::class, 'store'])->name('admin.corporate.store');
    Route::put('/corporate/{id}', [App\Http\Controllers\Admin\CorporatePackageController::class, 'update'])->name('admin.corporate.update');
    Route::delete('/corporate/{id}', [App\Http\Controllers\Admin\CorporatePackageController::class, 'destroy'])->name('admin.corporate.destroy');

    Route::get('/tanggal', [App\Http\Controllers\Admin\TanggalController::class, 'index'])->name('admin.tanggal.index');
    Route::post('/tanggal', [App\Http\Controllers\Admin\TanggalController::class, 'updateAll'])->name('admin.tanggal.updateAll');
    Route::post('/tanggal/check-conflicts', [App\Http\Controllers\Admin\TanggalController::class, 'checkConflicts'])->name('admin.tanggal.checkConflicts');
    Route::post('/pesanan/force-reschedule', [App\Http\Controllers\Admin\PesananController::class, 'forceReschedule'])->name('admin.pesanan.force-reschedule');
    Route::delete('/pesanan/{id}', [PesananController::class, 'destroy'])->name('admin.pesanan.destroy');
    Route::post('/pesanan/log-cetak', [PesananController::class, 'logPrintPdf'])->name('admin.pesanan.logPrintPdf');
    Route::post('/unit/blocked-dates', [App\Http\Controllers\Admin\UnitController::class, 'updateBlockedDates'])->name('admin.unit.blocked-dates');
    Route::post('/corporate/blocked-dates', [App\Http\Controllers\Admin\CorporatePackageController::class, 'updateBlockedDates'])->name('admin.corporate.blocked-dates');

    // API endpoint for notifications (AJAX Polling)
    Route::get('/api/notifications', function () {
        if (!Auth::guard('admin')->check()) {
            return response()->json([], 401);
        }

        $recentBookings = \App\Models\Booking::with('accommodation')
            ->where(function($query) {
                $query->where(function($q) {
                    $q->where('status', 'success')
                      ->where('created_at', '>=', now()->subDays(5));
                })->orWhere(function($q) {
                    $q->where('status', 'reschedule_pending')
                      ->where('updated_at', '>=', now()->subDays(5));
                });
            })
            ->get();

        $notifications = $recentBookings->map(function ($booking) {
            $type = $booking->status === 'reschedule_pending' ? 'reschedule' : 'order';
            $title = $booking->status === 'reschedule_pending' ? 'Pengajuan Reschedule' : 'Pesanan Baru Masuk';
            
            $accTitle = $booking->accommodation ? $booking->accommodation->judul : 'Akomodasi';
            $desc = $booking->status === 'reschedule_pending'
                ? "{$booking->pemesan_nama} mengajukan reschedule pesanan #{$booking->no_pesanan}."
                : "{$booking->pemesan_nama} memesan {$accTitle} untuk {$booking->malam} malam.";
                
            $timeStr = $booking->status === 'reschedule_pending'
                ? $booking->updated_at->diffForHumans()
                : $booking->created_at->diffForHumans();

            return [
                'type' => $type,
                'title' => $title,
                'desc' => $desc,
                'time' => $timeStr,
                'read' => false,
                'noPesanan' => $booking->no_pesanan,
                'active_time' => $booking->status === 'reschedule_pending' 
                    ? $booking->updated_at->toIso8601String() 
                    : $booking->created_at->toIso8601String(),
            ];
        });

        $sortedNotifications = $notifications->sortByDesc('active_time')->values()->take(10)->toArray();

        return response()->json($sortedNotifications);
    })->name('admin.api.notifications');
});

// ══════════════════════════════════════════════════════════════
// SUPERADMIN Routes
// ══════════════════════════════════════════════════════════════
Route::prefix('superadmin')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Superadmin\SuperadminController::class, 'showLogin'])->name('superadmin.login');
    Route::post('/login', [\App\Http\Controllers\Superadmin\SuperadminController::class, 'login'])->name('superadmin.login.post');
    Route::post('/logout', [\App\Http\Controllers\Superadmin\SuperadminController::class, 'logout'])->name('superadmin.logout');

    Route::middleware('superadmin')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Superadmin\SuperadminController::class, 'dashboard'])->name('superadmin.dashboard');
        Route::get('/admins/{id}/logs', [\App\Http\Controllers\Superadmin\SuperadminController::class, 'logs'])->name('superadmin.admins.logs');
        Route::post('/admins/{id}/approve', [\App\Http\Controllers\Superadmin\SuperadminController::class, 'approve'])->name('superadmin.admins.approve');
        Route::post('/admins/{id}/reject', [\App\Http\Controllers\Superadmin\SuperadminController::class, 'reject'])->name('superadmin.admins.reject');
        Route::delete('/admins/{id}', [\App\Http\Controllers\Superadmin\SuperadminController::class, 'destroy'])->name('superadmin.admins.destroy');
    });
});

// ─── [NONAKTIF] WhatsApp Webhook (Meta Cloud API) - Diarsipkan ──────
// Dinonaktifkan karena beralih ke provider Fonnte (autoreply dikelola di dashboard Fonnte)
// Route::get('/api/webhook/whatsapp', [\App\Http\Controllers\WhatsAppWebhookController::class, 'verify']);
// Route::post('/api/webhook/whatsapp', [\App\Http\Controllers\WhatsAppWebhookController::class, 'handle'])
//     ->withoutMiddleware([
//         \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
//         \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
//     ]);

