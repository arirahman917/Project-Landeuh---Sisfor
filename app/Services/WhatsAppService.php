<?php

namespace App\Services;

use App\Models\Booking;
use App\Support\HostingerEnv;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Resolve WhatsApp & Fonnte configuration directly from disk .env files when available
     * to bypass stale LiteSpeed/FastCGI process environments and cached config on Hostinger.
     *
     * @param  array<int, string>|null  $candidates
     * @return array{
     *     provider: string,
     *     fonnte_token: string,
     *     sender: string,
     *     admin: string,
     *     autoreply_enabled: bool,
     *     autoreply_cooldown_minutes: int
     * }
     */
    public static function resolveConfig(?array $candidates = null): array
    {
        $useDiskEnv = $candidates !== null || (!app()->runningUnitTests() && !self::isIsolatedE2eRuntime());
        $diskWa = [];
        $diskFonnteToken = '';

        if ($useDiskEnv) {
            $diskWa = HostingerEnv::resolveFromDisk('WA_', true, $candidates);
            $orderedFiles = HostingerEnv::orderedExistingCandidates(true, $candidates);
            foreach ($orderedFiles as $file) {
                $keys = HostingerEnv::readPrefixedKeys($file, 'FONNTE_');
                $candidateToken = trim((string) ($keys['FONNTE_TOKEN'] ?? ''));
                if (self::isUsableToken($candidateToken)) {
                    $diskFonnteToken = $candidateToken;
                }
            }
        }

        $rawProvider = $diskWa['WA_PROVIDER']
            ?? (config('services.whatsapp.provider')
            ?: (env('WA_PROVIDER')
            ?: ($_ENV['WA_PROVIDER'] ?? ($_SERVER['WA_PROVIDER'] ?? (getenv('WA_PROVIDER') ?: 'fonnte')))));
        $provider = strtolower(trim((string) $rawProvider));
        if ($provider === '') {
            $provider = 'fonnte';
        }

        $token = $diskFonnteToken;
        if ($token === '') {
            $rawToken = app()->runningUnitTests()
                ? config('services.fonnte.token')
                : (config('services.fonnte.token')
                    ?: (env('FONNTE_TOKEN')
                    ?: ($_ENV['FONNTE_TOKEN'] ?? ($_SERVER['FONNTE_TOKEN'] ?? (getenv('FONNTE_TOKEN') ?: null)))));

            $trimmedToken = trim((string) $rawToken);
            if (self::isUsableToken($trimmedToken)) {
                $token = $trimmedToken;
            }
        }

        $sender = trim((string) (
            $diskWa['WA_SENDER_NUMBER']
            ?? (config('services.whatsapp.sender')
            ?: (env('WA_SENDER_NUMBER')
            ?: ($_ENV['WA_SENDER_NUMBER'] ?? ($_SERVER['WA_SENDER_NUMBER'] ?? (getenv('WA_SENDER_NUMBER') ?: '6285692811221')))))
        )) ?: '6285692811221';

        $admin = trim((string) (
            $diskWa['WA_ADMIN_NUMBER']
            ?? (config('services.whatsapp.admin')
            ?: (env('WA_ADMIN_NUMBER')
            ?: ($_ENV['WA_ADMIN_NUMBER'] ?? ($_SERVER['WA_ADMIN_NUMBER'] ?? (getenv('WA_ADMIN_NUMBER') ?: '085779012797')))))
        )) ?: '085779012797';

        $rawAutoReply = $diskWa['WA_NOREPLY_AUTO_REPLY_ENABLED']
            ?? config('services.whatsapp.autoreply_enabled')
            ?? env('WA_NOREPLY_AUTO_REPLY_ENABLED')
            ?? $_ENV['WA_NOREPLY_AUTO_REPLY_ENABLED']
            ?? $_SERVER['WA_NOREPLY_AUTO_REPLY_ENABLED']
            ?? (getenv('WA_NOREPLY_AUTO_REPLY_ENABLED') !== false ? getenv('WA_NOREPLY_AUTO_REPLY_ENABLED') : true);
        $autoreplyEnabled = filter_var($rawAutoReply, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($autoreplyEnabled === null) {
            $autoreplyEnabled = true;
        }

        $rawCooldown = $diskWa['WA_AUTOREPLY_COOLDOWN_MINUTES']
            ?? config('services.whatsapp.autoreply_cooldown_minutes')
            ?? env('WA_AUTOREPLY_COOLDOWN_MINUTES')
            ?? $_ENV['WA_AUTOREPLY_COOLDOWN_MINUTES']
            ?? $_SERVER['WA_AUTOREPLY_COOLDOWN_MINUTES']
            ?? (getenv('WA_AUTOREPLY_COOLDOWN_MINUTES') !== false ? getenv('WA_AUTOREPLY_COOLDOWN_MINUTES') : 60);
        $cooldownMinutes = max(1, (int) $rawCooldown);

        return [
            'provider' => $provider,
            'fonnte_token' => $token,
            'sender' => $sender,
            'admin' => $admin,
            'autoreply_enabled' => $autoreplyEnabled,
            'autoreply_cooldown_minutes' => $cooldownMinutes,
        ];
    }

    /**
     * Normalize phone numbers into international 628... digits format without '+'.
     */
    public static function normalizePhoneNumber(?string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if ($digits === '' || $digits === null) {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    /**
     * Ensure token is non-empty and not an unconfigured .env.example placeholder.
     */
    private static function isUsableToken(?string $token): bool
    {
        $trimmed = trim((string) $token);
        if ($trimmed === '') {
            return false;
        }

        $lower = strtolower($trimmed);

        return !str_starts_with($lower, 'your_')
            && !str_contains($lower, 'isi_dengan_token')
            && !str_contains($lower, 'placeholder')
            && $lower !== 'example';
    }

    /**
     * Keep Playwright isolated E2E server from reading local developer .env credentials.
     */
    private static function isIsolatedE2eRuntime(): bool
    {
        return config('database.default') === 'sqlite'
            && config('mail.default') === 'array'
            && config('cache.default') === 'array';
    }

    /**
     * Kirim pesan WhatsApp menggunakan provider aktif (Default: Fonnte).
     *
     * @param string $target Nomor tujuan (contoh: 0857..., 62857..., +62857...)
     * @param string $message Isi pesan yang akan dikirim
     * @return bool
     */
    public static function sendMessage(string $target, string $message): bool
    {
        $config = self::resolveConfig();

        if ($config['provider'] === 'meta') {
            return self::sendViaMeta($target, $message);
        }

        return self::sendViaFonnte($target, $message);
    }

    /**
     * Kirim WhatsApp melalui Gateway Fonnte API.
     * Endpoint: POST https://api.fonnte.com/send
     *
     * @param string $target
     * @param string $message
     * @return bool
     */
    public static function sendViaFonnte(string $target, string $message): bool
    {
        $token = self::resolveConfig()['fonnte_token'];

        if ($token === '') {
            Log::warning("[Fonnte] API Token belum diset atau masih placeholder di .env (FONNTE_TOKEN). Pesan tidak dapat dikirim ke {$target}");
            return false;
        }

        // Normalisasi format nomor tujuan
        $cleanTarget = self::normalizePhoneNumber($target);
        if ($cleanTarget === '') {
            Log::warning("[Fonnte] Nomor tujuan tidak valid atau kosong: {$target}");
            return false;
        }

        try {
            $response = Http::asForm()
                ->withHeaders([
                    'Authorization' => $token,
                ])
                ->timeout(20)
                ->post('https://api.fonnte.com/send', [
                    'target' => $cleanTarget,
                    'message' => $message,
                    'countryCode' => '62',
                    'delay' => '2-5',   // Jeda acak 2-5 detik agar natural & aman dari deteksi bot Meta
                    'typing' => true,   // Simulasi efek sedang mengetik sebelum pesan dikirim
                ]);

            Log::info("[Fonnte] Response status={$response->status()} target={$cleanTarget} body={$response->body()}");

            if ($response->successful()) {
                $body = $response->json();
                if (is_array($body) && array_key_exists('status', $body) && !$body['status']) {
                    Log::error("[Fonnte] Error response: " . ($body['reason'] ?? $response->body()));
                    return false;
                }
                return true;
            }

            Log::error("[Fonnte] HTTP Error: " . $response->body());
            return false;

        } catch (\Exception $e) {
            Log::error("[Fonnte] HTTP Request Exception ke {$cleanTarget}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Build clickable wa.me URL for Admin Customer Service from resolved config.
     */
    public static function adminWhatsAppUrl(): string
    {
        $adminNormalized = self::normalizePhoneNumber(self::resolveConfig()['admin']);
        if ($adminNormalized === '') {
            $adminNormalized = '6285779012797';
        }

        return 'https://wa.me/' . $adminNormalized;
    }

    /**
     * Kirim notifikasi WhatsApp: Konfirmasi Pemesanan Berhasil (Template: booking_confirmation)
     * Sesuai PRD Seksi 5.1
     *
     * @param Booking $booking
     * @return bool
     */
    public static function sendBookingConfirmation(Booking $booking): bool
    {
        $booking->loadMissing(['accommodation', 'corporatePackage']);

        $checkIn = Carbon::parse($booking->check_in_date)->locale('id')->isoFormat('dddd, D MMMM Y');
        $checkOut = Carbon::parse($booking->check_out_date)->locale('id')->isoFormat('dddd, D MMMM Y');
        $totalStr = number_format($booking->total, 0, ',', '.');
        $invoiceUrl = url('/invoice/' . $booking->no_pesanan . '/download');
        $akomodasiJudul = $booking->accommodation ? $booking->accommodation->judul : ($booking->corporatePackage ? $booking->corporatePackage->judul : 'Akomodasi');

        $adminWaLink = self::adminWhatsAppUrl();
        $timestampStr = Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('D MMM Y, HH:mm') . ' WIB';

        $message = "🔔 *[NOTIFIKASI OTOMATIS — NO-REPLY]*\n\n"
                 . "Halo, *{$booking->pemesan_nama}*!\n\n"
                 . "Terima kasih telah melakukan pemesanan di *Landeuh Village Riverside*.\n"
                 . "Pembayaran Anda untuk pesanan *{$booking->no_pesanan}* telah *BERHASIL* diverifikasi.\n\n"
                 . "*DETAIL PESANAN*\n"
                 . "🏠 Akomodasi: {$akomodasiJudul}\n"
                 . "📅 Check-in: {$checkIn}\n"
                 . "🌙 Durasi: {$booking->malam} malam\n"
                 . "📅 Check-out: {$checkOut}\n"
                 . "💰 Total: IDR {$totalStr}\n"
                 . "💳 Metode pembayaran: {$booking->metode_pembayaran}\n\n"
                 . "*KEBIJAKAN PEMESANAN*\n"
                 . "- Pemesanan hanya dapat dijadwalkan ulang (reschedule) dan tidak dapat dibatalkan.\n"
                 . "- Pembayaran yang telah dilakukan tidak dapat dikembalikan (non-refundable).\n\n"
                 . "Silakan unduh E-Invoice melalui tautan berikut:\n"
                 . "👉 {$invoiceUrl}\n\n"
                 . "Tunjukkan E-Invoice tersebut atau sebutkan nomor pesanan saat proses check-in.\n\n"
                 . "────────────────────────\n"
                 . "⚠️ *PENTING — HARAP TIDAK MEMBALAS PESAN INI*\n"
                 . "Nomor ini adalah sistem pengirim notifikasi otomatis satu arah (*No-Reply*) dan *tidak dipantau*.\n\n"
                 . "Apabila Anda memiliki pertanyaan, kendala, atau kebutuhan terkait reservasi, silakan langsung menghubungi *Admin Landeuh Village Riverside* melalui WhatsApp resmi kami di:\n"
                 . "👉 {$adminWaLink} (Admin Landeuh)\n"
                 . "────────────────────────\n\n"
                 . "Salam hangat,\n"
                 . "*Tim Landeuh Village Riverside*\n"
                 . "_Waktu kirim: {$timestampStr}_";

        Log::info("Mengirim konfirmasi WhatsApp pemesanan #{$booking->no_pesanan} ke {$booking->pemesan_telp}");
        return self::sendMessage($booking->pemesan_telp, $message);
    }

    /**
     * Kirim notifikasi WhatsApp: Reschedule Disetujui (Template: booking_reschedule_approved)
     * Sesuai PRD Seksi 5.2
     *
     * @param Booking $booking
     * @return bool
     */
    public static function sendRescheduleApproved(Booking $booking, ?Collection $splitBookings = null): bool
    {
        $booking->loadMissing(['accommodation', 'corporatePackage']);

        $akomodasiJudul = $booking->accommodation ? $booking->accommodation->judul : ($booking->corporatePackage ? $booking->corporatePackage->judul : 'Akomodasi');
        $adminWaLink = self::adminWhatsAppUrl();
        $timestampStr = Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('D MMM Y, HH:mm') . ' WIB';

        if ($splitBookings && $splitBookings->count() > 1) {
            $scheduleLines = '';
            $invoiceLines = '';
            foreach ($splitBookings->values() as $idx => $item) {
                $ci = Carbon::parse($item->check_in_date)->locale('id')->isoFormat('dddd, D MMMM Y');
                $co = Carbon::parse($item->check_out_date)->locale('id')->isoFormat('dddd, D MMMM Y');
                $inv = url('/invoice/' . $item->no_pesanan . '/download');
                $num = $idx + 1;
                $scheduleLines .= "{$num}. *{$item->no_pesanan}* ({$item->malam} malam)\n"
                                . "   📅 Check-in: {$ci}\n"
                                . "   📅 Check-out: {$co}\n";
                $invoiceLines .= "👉 {$item->no_pesanan}: {$inv}\n";
            }

            $message = "🔔 *[NOTIFIKASI OTOMATIS — NO-REPLY]*\n\n"
                     . "Halo, *{$booking->pemesan_nama}*!\n\n"
                     . "Perubahan jadwal (reschedule) untuk pesanan *{$booking->no_pesanan}* di *Landeuh Village Riverside* telah *DISETUJUI* dan dipecah menjadi *{$splitBookings->count()} pesanan*.\n\n"
                     . "*JADWAL PEMESANAN TERBARU*\n"
                     . "🏠 Akomodasi: {$akomodasiJudul}\n\n"
                     . $scheduleLines . "\n"
                     . "Mohon gunakan jadwal terbaru di atas sebagai acuan saat kedatangan.\n\n"
                     . "E-Invoice terbaru dapat diunduh melalui tautan berikut:\n"
                     . $invoiceLines . "\n";
        } else {
            $checkInBaru = Carbon::parse($booking->check_in_date)->locale('id')->isoFormat('dddd, D MMMM Y');
            $checkOutBaru = Carbon::parse($booking->check_out_date)->locale('id')->isoFormat('dddd, D MMMM Y');
            $invoiceUrl = url('/invoice/' . $booking->no_pesanan . '/download');
            $nightsLine = !$booking->isContiguousSchedule()
                ? "🗓️ Malam terpilih: {$booking->formattedNightsSummary()}\n"
                : '';

            $message = "🔔 *[NOTIFIKASI OTOMATIS — NO-REPLY]*\n\n"
                     . "Halo, *{$booking->pemesan_nama}*!\n\n"
                     . "Pengajuan reschedule untuk pesanan *{$booking->no_pesanan}* di *Landeuh Village Riverside* telah *DISETUJUI* dan berhasil diperbarui.\n\n"
                     . "*JADWAL PEMESANAN TERBARU*\n"
                     . "🏠 Akomodasi: {$akomodasiJudul}\n"
                     . "📅 Check-in baru: {$checkInBaru}\n"
                     . "🌙 Durasi: {$booking->malam} malam\n"
                     . $nightsLine
                     . "📅 Check-out baru: {$checkOutBaru}\n\n"
                     . "Mohon gunakan jadwal terbaru di atas sebagai acuan saat kedatangan.\n\n"
                     . "E-Invoice terbaru dapat diunduh melalui tautan berikut:\n"
                     . "👉 {$invoiceUrl}\n\n";
        }

        $message .= "────────────────────────\n"
                  . "⚠️ *PENTING — HARAP TIDAK MEMBALAS PESAN INI*\n"
                  . "Nomor ini adalah sistem pengirim notifikasi otomatis satu arah (*No-Reply*) dan *tidak dipantau*.\n\n"
                  . "Apabila Anda memiliki pertanyaan, kendala, atau kebutuhan lebih lanjut, silakan langsung menghubungi *Admin Landeuh Village Riverside* melalui WhatsApp resmi kami di:\n"
                  . "👉 {$adminWaLink} (Admin Landeuh)\n"
                  . "────────────────────────\n\n"
                  . "Salam hangat,\n"
                  . "*Tim Landeuh Village Riverside*\n"
                  . "_Waktu kirim: {$timestampStr}_";

        Log::info("Mengirim notifikasi WhatsApp reschedule disetujui #{$booking->no_pesanan} ke {$booking->pemesan_telp}");
        return self::sendMessage($booking->pemesan_telp, $message);
    }

    // =========================================================================
    // [NONAKTIF - ARSIP KODE META CLOUD API]
    // Kode di bawah ini adalah implementasi Meta Cloud API lama yang dinonaktifkan
    // sesuai instruksi migrasi ke Fonnte. Tetap disimpan sebagai arsip referensi.
    // =========================================================================

    /**
     * Send a WhatsApp message using Meta Cloud API (Graph API) - [STATUS: NONAKTIF/ARCHIVED].
     *
     * @param string $target Phone number to send to (format: 0857... or 62857...)
     * @param string $message The message body
     * @return bool
     */
    public static function sendViaMeta(string $target, string $message): bool
    {
        $token = env('WA_ACCESS_TOKEN');
        $phoneId = env('WA_BUSINESS_PHONE_NUMBER_ID');
        
        if (empty($token) || empty($phoneId)) {
            Log::warning("[Meta Inactive] WhatsApp Meta Cloud API credentials are not set. Cannot send message to {$target}");
            return false;
        }

        // Format number: Meta requires international format without '+' or leading '0'
        if (str_starts_with($target, '0')) {
            $target = '62' . substr($target, 1);
        } else if (str_starts_with($target, '+')) {
            $target = substr($target, 1);
        }

        $data = [
            'messaging_product' => 'whatsapp',
            'to' => $target,
            'type' => 'text',
            'text' => [
                'preview_url' => true,
                'body' => $message,
            ],
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->post("https://graph.facebook.com/v20.0/{$phoneId}/messages", $data);

            Log::info("WhatsApp Meta API response: status={$response->status()} body={$response->body()}");

            if ($response->successful()) {
                return true;
            }

            Log::error("WhatsApp Meta API error: " . $response->body());
            return false;

        } catch (\Exception $e) {
            Log::error("WhatsApp Meta HTTP request failed: " . $e->getMessage());
            return false;
        }
    }
}
