<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    public const PAYMENT_TIMEOUT_MINUTES = 30;

    /**
     * Resolve sanitized Midtrans credentials and mode from config/environment.
     */
    /**
     * Resolve sanitized Midtrans credentials and mode from disk .env (avoiding stale FastCGI/lshttpd env) or config.
     */
    public function resolveConfig(): array
    {
        $diskEnv = [];
        if (!app()->runningUnitTests()) {
            $hostingerEnv = dirname(base_path()) . DIRECTORY_SEPARATOR . 'hbuilds' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . '.env';
            $localEnv = base_path('.env');
            // Merge local .env first, then let Hostinger hbuilds Variabel environment override if present
            $diskEnv = array_merge(
                $this->readMidtransKeysFromDotEnv($localEnv),
                $this->readMidtransKeysFromDotEnv($hostingerEnv)
            );
        }

        $rawIsProd = $diskEnv['MIDTRANS_IS_PRODUCTION']
            ?? config('services.midtrans.is_production')
            ?? (env('MIDTRANS_IS_PRODUCTION')
            ?? ($_ENV['MIDTRANS_IS_PRODUCTION']
            ?? ($_SERVER['MIDTRANS_IS_PRODUCTION'] ?? false)));

        $isProduction = filter_var($rawIsProd, FILTER_VALIDATE_BOOLEAN);

        $rawServerKey = $diskEnv['MIDTRANS_SERVER_KEY']
            ?? (config('services.midtrans.server_key')
            ?: (env('MIDTRANS_SERVER_KEY')
            ?: ($_ENV['MIDTRANS_SERVER_KEY']
            ?? ($_SERVER['MIDTRANS_SERVER_KEY']
            ?? (getenv('MIDTRANS_SERVER_KEY') ?: '')))));

        $rawClientKey = $diskEnv['MIDTRANS_CLIENT_KEY']
            ?? (config('services.midtrans.client_key')
            ?: (env('MIDTRANS_CLIENT_KEY')
            ?: ($_ENV['MIDTRANS_CLIENT_KEY']
            ?? ($_SERVER['MIDTRANS_CLIENT_KEY']
            ?? (getenv('MIDTRANS_CLIENT_KEY') ?: '')))));

        $rawSignatureKey = $diskEnv['MIDTRANS_SIGNATURE_KEY']
            ?? (config('services.midtrans.signature_key')
            ?: (env('MIDTRANS_SIGNATURE_KEY')
            ?: ($_ENV['MIDTRANS_SIGNATURE_KEY']
            ?? ($_SERVER['MIDTRANS_SIGNATURE_KEY']
            ?? (getenv('MIDTRANS_SIGNATURE_KEY') ?: '')))));

        $serverKey = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $rawServerKey);
        $clientKey = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $rawClientKey);
        $signatureKey = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $rawSignatureKey);

        // Auto-recover if Server Key and Client Key were accidentally swapped in .env
        if (
            (str_starts_with($serverKey, 'Mid-client-') || str_starts_with($serverKey, 'SB-Mid-client-')) &&
            (str_starts_with($clientKey, 'Mid-server-') || str_starts_with($clientKey, 'SB-Mid-server-'))
        ) {
            [$serverKey, $clientKey] = [$clientKey, $serverKey];
        }

        return [
            'is_production' => $isProduction,
            'server_key' => $serverKey,
            'client_key' => $clientKey,
            'signature_key' => $signatureKey,
            'core_base_url' => $isProduction ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com',
            'snap_base_url' => $isProduction ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com',
            'snap_script_url' => $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js',
            '3ds_script_url' => 'https://api.midtrans.com/v2/assets/js/midtrans-new-3ds.min.js',
        ];
    }

    /**
     * Validate that credentials are properly configured for the active environment.
     */
    public function validateCredentials(array $config): ?string
    {
        $serverKey = $config['server_key'];
        $lower = strtolower($serverKey);

        if (
            empty($serverKey) ||
            str_contains($lower, 'your_') ||
            str_contains($lower, 'placeholder') ||
            str_contains($lower, 'example')
        ) {
            return 'MIDTRANS_SERVER_KEY belum dikonfigurasi pada file .env.';
        }

        if ($config['is_production'] && str_starts_with($serverKey, 'SB-Mid-')) {
            return 'MIDTRANS_IS_PRODUCTION=true tetapi MIDTRANS_SERVER_KEY masih menggunakan kunci Sandbox (SB-Mid-). Harap ganti dengan Server Key Production.';
        }

        return null;
    }

    /**
     * Resolve internal specification for a UI payment method label.
     */
    public function resolveMethodSpec(string $methodName): array
    {
        $clean = trim($methodName);
        $lower = strtolower($clean);

        if (str_contains($lower, 'bca')) {
            return [
                'key' => 'bca_va',
                'label' => 'BCA Virtual Account',
                'category' => 'va',
                'route' => 'payment.virtual-account',
                'query' => ['va' => 'BCA Virtual Account'],
                'core_type' => 'bank_transfer',
                'bank' => 'bca',
                'snap_enabled' => ['bca_va'],
                'min_amount' => 10000,
                'max_amount' => 20000000000,
            ];
        }
        if (str_contains($lower, 'mandiri')) {
            return [
                'key' => 'mandiri_va',
                'label' => 'Mandiri Virtual Account',
                'category' => 'va',
                'route' => 'payment.virtual-account',
                'query' => ['va' => 'Mandiri Virtual Account'],
                'core_type' => 'echannel',
                'bank' => 'mandiri',
                'snap_enabled' => ['echannel'],
                'min_amount' => 1,
                'max_amount' => 50000000000,
            ];
        }
        if (str_contains($lower, 'bri')) {
            return [
                'key' => 'bri_va',
                'label' => 'BRI Virtual Account',
                'category' => 'va',
                'route' => 'payment.virtual-account',
                'query' => ['va' => 'BRI Virtual Account'],
                'core_type' => 'bank_transfer',
                'bank' => 'bri',
                'snap_enabled' => ['bri_va'],
                'min_amount' => 1,
                'max_amount' => 20000000000,
            ];
        }
        if (str_contains($lower, 'bni')) {
            return [
                'key' => 'bni_va',
                'label' => 'BNI Virtual Account',
                'category' => 'va',
                'route' => 'payment.virtual-account',
                'query' => ['va' => 'BNI Virtual Account'],
                'core_type' => 'bank_transfer',
                'bank' => 'bni',
                'snap_enabled' => ['bni_va'],
                'min_amount' => 1,
                'max_amount' => null,
            ];
        }
        if (str_contains($lower, 'bsi')) {
            return [
                'key' => 'bsi_va',
                'label' => 'BSI Virtual Account',
                'category' => 'va',
                'route' => 'payment.virtual-account',
                'query' => ['va' => 'BSI Virtual Account'],
                'core_type' => 'bank_transfer',
                'bank' => 'bsi',
                'snap_enabled' => ['bsi_va'],
                'min_amount' => 1000,
                'max_amount' => null,
            ];
        }
        if (str_contains($lower, 'cimb')) {
            return [
                'key' => 'cimb_va',
                'label' => 'CIMB Niaga Virtual Account',
                'category' => 'va',
                'route' => 'payment.virtual-account',
                'query' => ['va' => 'CIMB Niaga Virtual Account'],
                'core_type' => 'bank_transfer',
                'bank' => 'cimb',
                'snap_enabled' => ['cimb_va'],
                'min_amount' => 1,
                'max_amount' => 250000000,
            ];
        }
        if (str_contains($lower, 'permata')) {
            return [
                'key' => 'permata_va',
                'label' => 'PermataBank Virtual Account',
                'category' => 'va',
                'route' => 'payment.virtual-account',
                'query' => ['va' => 'PermataBank Virtual Account'],
                'core_type' => 'permata',
                'bank' => 'permata',
                'snap_enabled' => ['permata_va'],
                'min_amount' => 1,
                'max_amount' => 9999999999,
            ];
        }
        if (str_contains($lower, 'virtual account') || str_contains($lower, 'va')) {
            return [
                'key' => 'bni_va',
                'label' => $clean ?: 'Virtual Account',
                'category' => 'va',
                'route' => 'payment.virtual-account',
                'query' => ['va' => $clean ?: 'BNI Virtual Account'],
                'core_type' => 'bank_transfer',
                'bank' => 'bni',
                'snap_enabled' => ['bni_va'],
                'min_amount' => 1,
                'max_amount' => null,
            ];
        }
        if (str_contains($lower, 'atm')) {
            return [
                'key' => 'atm',
                'label' => 'ATM',
                'category' => 'atm',
                'route' => 'payment.atm',
                'query' => [],
                'core_type' => 'bank_transfer',
                'bank' => 'bni',
                'fallback_bank' => 'permata',
                'snap_enabled' => ['other_va'],
                'min_amount' => 1,
                'max_amount' => 9999999999,
            ];
        }
        if (str_contains($lower, 'qris')) {
            return [
                'key' => 'qris',
                'label' => 'QRIS',
                'category' => 'qris',
                'route' => 'payment.qris',
                'query' => [],
                'core_type' => 'qris',
                'snap_enabled' => ['other_qris'],
                'min_amount' => 1,
                'max_amount' => 10000000,
            ];
        }
        if (str_contains($lower, 'indomaret')) {
            return [
                'key' => 'indomaret',
                'label' => 'Indomaret',
                'category' => 'minimarket',
                'route' => 'payment.minimarket',
                'query' => ['market' => 'Indomaret'],
                'core_type' => 'cstore',
                'store' => 'indomaret',
                'snap_enabled' => ['indomaret'],
                'min_amount' => 10000,
                'max_amount' => 5000000,
            ];
        }
        if (str_contains($lower, 'alfamart') || str_contains($lower, 'alfamidi') || str_contains($lower, 'minimarket')) {
            return [
                'key' => 'alfamart',
                'label' => 'Alfamart / Alfamidi',
                'category' => 'minimarket',
                'route' => 'payment.minimarket',
                'query' => ['market' => 'Alfamart / Alfamidi'],
                'core_type' => 'cstore',
                'store' => 'alfamart',
                'snap_enabled' => ['alfamart'],
                'min_amount' => 1,
                'max_amount' => 5000000,
            ];
        }
        if (str_contains($lower, 'gopay')) {
            return [
                'key' => 'gopay',
                'label' => 'GoPay',
                'category' => 'ewallet',
                'route' => 'payment.e-wallet',
                'query' => ['wallet' => 'GoPay'],
                'core_type' => 'gopay',
                'snap_enabled' => ['gopay'],
                'min_amount' => 1,
                'max_amount' => 20000000,
                'soft_max_note_amount' => 2000000,
            ];
        }
        if (str_contains($lower, 'shopeepay')) {
            return [
                'key' => 'shopeepay',
                'label' => 'ShopeePay',
                'category' => 'ewallet',
                'route' => 'payment.e-wallet',
                'query' => ['wallet' => 'ShopeePay'],
                'core_type' => 'shopeepay',
                'snap_enabled' => ['shopeepay'],
                'min_amount' => 1,
                'max_amount' => 20000000,
            ];
        }
        if (str_contains($lower, 'dana')) {
            return [
                'key' => 'dana',
                'label' => 'DANA',
                'category' => 'ewallet',
                'route' => 'payment.e-wallet',
                'query' => ['wallet' => 'DANA'],
                'core_type' => 'dana',
                'snap_enabled' => ['dana'],
                'min_amount' => 1,
                'max_amount' => 20000000,
            ];
        }
        if (str_contains($lower, 'ovo')) {
            return [
                'key' => 'ovo',
                'label' => 'OVO',
                'category' => 'ewallet',
                'route' => 'payment.e-wallet',
                'query' => ['wallet' => 'OVO'],
                'core_type' => 'ovo',
                'snap_enabled' => ['ovo'],
                'min_amount' => 1,
                'max_amount' => 99999999,
            ];
        }
        if (str_contains($lower, 'kartu') || str_contains($lower, 'credit') || str_contains($lower, 'debit') || str_contains($lower, 'cc')) {
            return [
                'key' => 'credit_card',
                'label' => 'Kartu Kredit / Debit',
                'category' => 'cc',
                'route' => null,
                'query' => [],
                'core_type' => 'credit_card',
                'snap_enabled' => ['credit_card'],
                'min_amount' => 10000,
                'max_amount' => 999999999,
            ];
        }

        return [
            'key' => 'other',
            'label' => $clean ?: 'Midtrans',
            'category' => 'snap',
            'route' => null,
            'query' => [],
            'core_type' => null,
            'snap_enabled' => [],
            'min_amount' => 1,
            'max_amount' => null,
        ];
    }

    /**
     * Evaluate whether a payment method satisfies Midtrans min/max transaction limits.
     */
    public function evaluateMethodEligibility(string $methodName, ?int $grossAmount): array
    {
        $spec = $this->resolveMethodSpec($methodName);
        $minAmount = $spec['min_amount'] ?? 1;
        $maxAmount = $spec['max_amount'] ?? null;
        $softMaxAmount = $spec['soft_max_note_amount'] ?? null;

        $eligible = true;
        $reason = null;

        if ($grossAmount !== null && $grossAmount > 0) {
            if ($grossAmount < $minAmount) {
                $eligible = false;
                $reason = sprintf(
                    'Minimal transaksi IDR %s',
                    number_format($minAmount, 0, ',', '.')
                );
            } elseif ($maxAmount !== null && $grossAmount > $maxAmount) {
                $eligible = false;
                $reason = sprintf(
                    'Maksimal transaksi IDR %s',
                    number_format($maxAmount, 0, ',', '.')
                );
            }
        }

        $helperNote = null;
        if ($eligible && $softMaxAmount !== null && $grossAmount !== null && $grossAmount > $softMaxAmount) {
            $helperNote = sprintf(
                'Maks. IDR %s (non-GoPay Plus)',
                number_format($softMaxAmount, 0, ',', '.')
            );
        } elseif (!$eligible) {
            $helperNote = $reason;
        }

        return [
            'key' => $spec['key'],
            'label' => $spec['label'],
            'min_amount' => $minAmount,
            'max_amount' => $maxAmount,
            'soft_max_amount' => $softMaxAmount,
            'eligible' => $eligible,
            'reason' => $reason,
            'helper_note' => $helperNote,
        ];
    }

    /**
     * Validate a booking's nominal against the payment channel's Midtrans min/max threshold.
     */
    public function validateAmountLimit(array $spec, int $grossAmount): ?string
    {
        $minAmount = $spec['min_amount'] ?? 1;
        $maxAmount = $spec['max_amount'] ?? null;

        if ($grossAmount < $minAmount) {
            return sprintf(
                'Nominal pesanan (IDR %s) di bawah batas minimal %s (min. IDR %s).',
                number_format($grossAmount, 0, ',', '.'),
                $spec['label'],
                number_format($minAmount, 0, ',', '.')
            );
        }

        if ($maxAmount !== null && $grossAmount > $maxAmount) {
            return sprintf(
                'Nominal pesanan (IDR %s) melebihi batas maksimal %s (maks. IDR %s). Silakan pilih metode Virtual Account atau metode lain yang mendukung nominal Anda.',
                number_format($grossAmount, 0, ',', '.'),
                $spec['label'],
                number_format($maxAmount, 0, ',', '.')
            );
        }

        return null;
    }

    /**
     * Initiate a payment for a pending booking in either Sandbox (Snap) or Production (Core API + Snap fallback).
     */
    public function initiatePayment(Booking $booking, string $methodName, ?string $cardTokenId = null): array
    {
        $config = $this->resolveConfig();
        if ($err = $this->validateCredentials($config)) {
            return ['success' => false, 'http_status' => 400, 'message' => $err];
        }

        $grossAmount = (int) round((float) $booking->total);
        if ($grossAmount <= 0) {
            return ['success' => false, 'http_status' => 400, 'message' => 'Nominal pesanan tidak valid.'];
        }

        $expiresAt = $this->getBookingExpiry($booking);
        $remainingSeconds = Carbon::now()->diffInSeconds($expiresAt, false);
        if ($remainingSeconds <= 15) {
            if ($booking->status === 'pending') {
                $booking->status = 'failed';
                $booking->save();
            }
            return [
                'success' => false,
                'http_status' => 400,
                'message' => 'Batas waktu pembayaran (30 menit) untuk pesanan ini telah habis.',
            ];
        }

        // Start the 30-minute payment countdown when the guest first enters payment method details
        if (empty($booking->payment_payload) && empty($booking->midtrans_order_id)) {
            $expiresAt = Carbon::now()->addMinutes(self::PAYMENT_TIMEOUT_MINUTES);
            $remainingSeconds = self::PAYMENT_TIMEOUT_MINUTES * 60;
        }

        $expiryMinutes = max(1, (int) ceil($remainingSeconds / 60));
        $spec = $this->resolveMethodSpec($methodName);
        if ($limitErr = $this->validateAmountLimit($spec, $grossAmount)) {
            return [
                'success' => false,
                'http_status' => 422,
                'message' => $limitErr,
            ];
        }

        $targetEnv = $config['is_production'] ? 'production' : 'sandbox';

        // Reuse active payment instructions if method, environment, and amount are unchanged
        if (
            $config['is_production'] &&
            $spec['category'] !== 'cc' &&
            empty($cardTokenId) &&
            $this->canReusePayload($booking, $spec['key'], $targetEnv, $grossAmount)
        ) {
            $existingPayload = $booking->payment_payload;
            $redirectUrl = $spec['route']
                ? route($spec['route'], array_merge(['booking_no' => $booking->no_pesanan], $spec['query']))
                : null;

            return [
                'success' => true,
                'mode' => $existingPayload['mode'] ?? 'core_api',
                'custom_redirect' => $redirectUrl,
                'payment_data' => $existingPayload,
                'environment' => $targetEnv,
                'client_key' => $config['client_key'],
            ];
        }

        $booking->metode_pembayaran = $spec['label'];
        $booking->status = 'pending';

        // SANDBOX MODE: Use Midtrans Snap Sandbox Simulator
        if (!$config['is_production']) {
            $orderId = $this->generateOrderId($booking);
            $snapRes = $this->createSnapTransaction($booking, $spec, $orderId, $expiryMinutes, $config);
            if (!$snapRes['success']) {
                return $snapRes;
            }

            $payload = [
                'mode' => 'snap',
                'method_key' => $spec['key'],
                'label' => $spec['label'],
                'category' => $spec['category'],
                'environment' => 'sandbox',
                'order_id' => $orderId,
                'snap_token' => $snapRes['snap_token'],
                'redirect_url' => $snapRes['redirect_url'],
                'gross_amount' => $grossAmount,
                'expiry_time' => $expiresAt->toIso8601String(),
            ];

            $this->persistPaymentAttempt($booking, $orderId, null, $payload, $expiresAt);

            return [
                'success' => true,
                'mode' => 'snap',
                'snap_token' => $snapRes['snap_token'],
                'redirect_url' => $snapRes['redirect_url'],
                'environment' => 'sandbox',
                'client_key' => $config['client_key'],
                'payment_data' => $payload,
            ];
        }

        // PRODUCTION MODE — CREDIT CARD
        if ($spec['category'] === 'cc') {
            $orderId = $this->generateOrderId($booking);
            if (!empty($cardTokenId)) {
                $ccRes = $this->chargeCreditCardCoreApi($booking, $orderId, $cardTokenId, $grossAmount, $config);
                if ($ccRes['success']) {
                    $this->persistPaymentAttempt(
                        $booking,
                        $orderId,
                        $ccRes['transaction_id'] ?? null,
                        $ccRes['payment_data'],
                        $expiresAt
                    );
                    return $ccRes;
                }

                // If auth error, fail immediately; if channel-level Core API limitation, fall back to Snap
                if (($ccRes['http_status'] ?? 400) === 401) {
                    return $ccRes;
                }
            }

            $snapRes = $this->createSnapTransaction($booking, $spec, $orderId, $expiryMinutes, $config);
            if (!$snapRes['success']) {
                return $snapRes;
            }

            $payload = [
                'mode' => 'snap',
                'method_key' => $spec['key'],
                'label' => $spec['label'],
                'category' => $spec['category'],
                'environment' => 'production',
                'order_id' => $orderId,
                'snap_token' => $snapRes['snap_token'],
                'redirect_url' => $snapRes['redirect_url'],
                'gross_amount' => $grossAmount,
                'expiry_time' => $expiresAt->toIso8601String(),
            ];

            $this->persistPaymentAttempt($booking, $orderId, null, $payload, $expiresAt);

            return [
                'success' => true,
                'mode' => 'snap',
                'snap_token' => $snapRes['snap_token'],
                'redirect_url' => $snapRes['redirect_url'],
                'environment' => 'production',
                'client_key' => $config['client_key'],
                'payment_data' => $payload,
            ];
        }

        // PRODUCTION MODE — CUSTOM UI/UX (VA, ATM, QRIS, Minimarket, E-Wallet) via Midtrans Core API
        $orderId = $this->generateOrderId($booking);
        $coreRes = $this->chargeCustomMethodCoreApi($booking, $spec, $orderId, $grossAmount, $expiryMinutes, $expiresAt, $config);

        if ($coreRes['success']) {
            $payload = $coreRes['payment_data'];
            $this->persistPaymentAttempt(
                $booking,
                $orderId,
                $coreRes['transaction_id'] ?? null,
                $payload,
                $expiresAt
            );

            $redirectUrl = $spec['route']
                ? route($spec['route'], array_merge(['booking_no' => $booking->no_pesanan], $spec['query']))
                : null;

            return [
                'success' => true,
                'mode' => 'core_api',
                'custom_redirect' => $redirectUrl,
                'payment_data' => $payload,
                'environment' => 'production',
                'client_key' => $config['client_key'],
            ];
        }

        // Never fall back on credential/auth errors (401) or network failures
        if (!empty($coreRes['allow_snap_fallback'])) {
            $fallbackOrderId = $this->generateOrderId($booking);
            $snapRes = $this->createSnapTransaction($booking, $spec, $fallbackOrderId, $expiryMinutes, $config);
            if ($snapRes['success']) {
                $payload = [
                    'mode' => 'snap',
                    'method_key' => $spec['key'],
                    'label' => $spec['label'],
                    'category' => $spec['category'],
                    'environment' => 'production',
                    'order_id' => $fallbackOrderId,
                    'snap_token' => $snapRes['snap_token'],
                    'redirect_url' => $snapRes['redirect_url'],
                    'gross_amount' => $grossAmount,
                    'expiry_time' => $expiresAt->toIso8601String(),
                ];
                $this->persistPaymentAttempt($booking, $fallbackOrderId, null, $payload, $expiresAt);

                $redirectUrl = $spec['route']
                    ? route($spec['route'], array_merge(['booking_no' => $booking->no_pesanan], $spec['query']))
                    : null;

                return [
                    'success' => true,
                    'mode' => 'snap',
                    'snap_token' => $snapRes['snap_token'],
                    'redirect_url' => $snapRes['redirect_url'],
                    'custom_redirect' => $redirectUrl,
                    'payment_data' => $payload,
                    'environment' => 'production',
                    'client_key' => $config['client_key'],
                ];
            }
        }

        return $coreRes;
    }

    /**
     * Query Midtrans transaction status via Core API /v2/{order_id}/status.
     */
    public function getTransactionStatus(string $orderId): array
    {
        $config = $this->resolveConfig();
        if ($err = $this->validateCredentials($config)) {
            return ['success' => false, 'http_status' => 400, 'message' => $err];
        }

        try {
            $response = $this->midtransHttp($config['server_key'])
                ->get($config['core_base_url'] . '/v2/' . urlencode($orderId) . '/status');

            $json = $response->json() ?? [];
            if ($response->successful() && !empty($json['transaction_status'])) {
                return [
                    'success' => true,
                    'http_status' => $response->status(),
                    'data' => $json,
                ];
            }

            return [
                'success' => false,
                'http_status' => $response->status(),
                'message' => $json['status_message'] ?? 'Status transaksi Midtrans belum tersedia.',
                'data' => $json,
            ];
        } catch (\Throwable $e) {
            Log::warning('Midtrans getTransactionStatus error: ' . $e->getMessage(), ['order_id' => $orderId]);
            return [
                'success' => false,
                'http_status' => 500,
                'message' => 'Gagal menghubungi Midtrans API: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Validate Midtrans Webhook SHA-512 signature_key (supports Server Key & separate Signature Secret Key).
     */
    public function isValidNotificationSignature(array $payload): bool
    {
        $config = $this->resolveConfig();
        $candidateKeys = array_values(array_unique(array_filter([
            $config['server_key'] ?? '',
            $config['signature_key'] ?? '',
        ])));

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if (empty($candidateKeys) || $orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        foreach ($candidateKeys as $secretKey) {
            $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $secretKey);
            if (hash_equals($expectedSignature, $signatureKey)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Map Midtrans transaction_status & fraud_status to internal booking status.
     */
    public function mapMidtransStatus(array $payload): string
    {
        $trxStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
        $fraudStatus = strtolower((string) ($payload['fraud_status'] ?? 'accept'));

        if ($trxStatus === 'settlement') {
            return 'success';
        }
        if ($trxStatus === 'capture') {
            if ($fraudStatus === 'deny') {
                return 'failed';
            }
            if ($fraudStatus === 'challenge') {
                return 'pending';
            }
            return 'success';
        }
        if (in_array($trxStatus, ['expire', 'cancel', 'deny', 'failure'], true)) {
            return 'failed';
        }
        if (in_array($trxStatus, ['refund', 'partial_refund'], true)) {
            return 'refunded';
        }

        return 'pending';
    }

    /**
     * Verify Midtrans gross_amount matches the authoritative booking total.
     */
    public function amountsMatch(Booking $booking, mixed $midtransGrossAmount): bool
    {
        if ($midtransGrossAmount === null || $midtransGrossAmount === '') {
            return false;
        }
        return (int) round((float) $midtransGrossAmount) === (int) round((float) $booking->total);
    }

    /**
     * Download QRIS PNG bytes from Midtrans qr_url cleanly via Basic Auth if needed.
     */
    public function fetchQrisImage(string $qrUrl): ?string
    {
        $config = $this->resolveConfig();
        try {
            $response = $this->midtransHttp($config['server_key'])->get($qrUrl);
            if ($response->successful()) {
                return $response->body();
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to proxy Midtrans QRIS image: ' . $e->getMessage());
        }
        return null;
    }

    private function chargeCustomMethodCoreApi(
        Booking $booking,
        array $spec,
        string $orderId,
        int $grossAmount,
        int $expiryMinutes,
        Carbon $expiresAt,
        array $config
    ): array {
        $attempts = $this->buildCoreApiPayloads($booking, $spec, $orderId, $grossAmount, $expiryMinutes);
        $lastError = null;

        foreach ($attempts as $payloadBody) {
            try {
                $response = $this->midtransHttp($config['server_key'])
                    ->post($config['core_base_url'] . '/v2/charge', $payloadBody);

                $json = $response->json() ?? [];
                $statusCode = (string) ($json['status_code'] ?? $response->status());

                if ($response->successful() && in_array($statusCode, ['200', '201'], true)) {
                    $normalized = $this->normalizeCoreResponse($json, $spec, $orderId, $grossAmount, $expiresAt, $config);
                    return [
                        'success' => true,
                        'transaction_id' => $json['transaction_id'] ?? null,
                        'payment_data' => $normalized,
                    ];
                }

                $msg = $json['status_message'] ?? $response->body() ?? 'Midtrans Core API error';
                $lastError = [
                    'success' => false,
                    'http_status' => $response->status() === 401 ? 401 : 400,
                    'message' => $msg,
                    'allow_snap_fallback' => $response->status() !== 401 && $this->isChannelUnsupportedError($json, $response->status()),
                ];

                // Do not retry alternate payloads on authentication failure
                if ($response->status() === 401 || $statusCode === '401') {
                    return $lastError;
                }
            } catch (\Throwable $e) {
                $lastError = [
                    'success' => false,
                    'http_status' => 502,
                    'message' => 'Gagal menghubungi Midtrans API: ' . $e->getMessage(),
                    'allow_snap_fallback' => false,
                ];
            }
        }

        return $lastError ?? [
            'success' => false,
            'http_status' => 400,
            'message' => 'Gagal membuat transaksi pada Midtrans Core API.',
            'allow_snap_fallback' => true,
        ];
    }

    private function chargeCreditCardCoreApi(
        Booking $booking,
        string $orderId,
        string $cardTokenId,
        int $grossAmount,
        array $config
    ): array {
        $base = $this->baseTransactionParams($booking, $orderId, $grossAmount);
        $body = array_merge($base, [
            'payment_type' => 'credit_card',
            'credit_card' => [
                'token_id' => $cardTokenId,
                'authentication' => true,
                'callback_type' => 'js_event',
            ],
        ]);

        try {
            $response = $this->midtransHttp($config['server_key'])
                ->post($config['core_base_url'] . '/v2/charge', $body);

            $json = $response->json() ?? [];
            $statusCode = (string) ($json['status_code'] ?? $response->status());

            if ($response->successful() && in_array($statusCode, ['200', '201'], true)) {
                $payload = [
                    'mode' => 'cc_3ds',
                    'method_key' => 'credit_card',
                    'label' => 'Kartu Kredit / Debit',
                    'category' => 'cc',
                    'environment' => $config['is_production'] ? 'production' : 'sandbox',
                    'order_id' => $orderId,
                    'transaction_id' => $json['transaction_id'] ?? null,
                    'payment_type' => 'credit_card',
                    'redirect_url' => $json['redirect_url'] ?? null,
                    'transaction_status' => $json['transaction_status'] ?? 'pending',
                    'gross_amount' => $grossAmount,
                ];

                return [
                    'success' => true,
                    'mode' => 'cc_3ds',
                    'redirect_url' => $json['redirect_url'] ?? null,
                    'transaction_status' => $json['transaction_status'] ?? 'pending',
                    'transaction_id' => $json['transaction_id'] ?? null,
                    'payment_data' => $payload,
                    'environment' => $payload['environment'],
                    'client_key' => $config['client_key'],
                ];
            }

            return [
                'success' => false,
                'http_status' => $response->status() === 401 ? 401 : 400,
                'message' => $json['status_message'] ?? 'Pembayaran kartu kredit ditolak oleh Midtrans.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'http_status' => 502,
                'message' => 'Gagal menghubungi server Midtrans: ' . $e->getMessage(),
            ];
        }
    }

    private function createSnapTransaction(
        Booking $booking,
        array $spec,
        string $orderId,
        int $expiryMinutes,
        array $config
    ): array {
        $params = $this->baseTransactionParams($booking, $orderId, (int) round((float) $booking->total));
        $params['callbacks'] = [
            'finish' => url('/reservasi/konfirmasi?booking_no=' . $booking->no_pesanan . '&from=midtrans'),
        ];
        $params['expiry'] = [
            'start_time' => Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s O'),
            'unit' => 'minute',
            'duration' => $expiryMinutes,
        ];

        if (!empty($spec['snap_enabled'])) {
            $params['enabled_payments'] = $spec['snap_enabled'];
        }

        try {
            $response = $this->midtransHttp($config['server_key'])
                ->post($config['snap_base_url'] . '/snap/v1/transactions', $params);

            $json = $response->json() ?? [];
            if ($response->successful() && !empty($json['token'])) {
                return [
                    'success' => true,
                    'snap_token' => $json['token'],
                    'redirect_url' => $json['redirect_url'] ?? null,
                ];
            }

            return [
                'success' => false,
                'http_status' => $response->status() ?: 400,
                'message' => $json['error_messages'][0]
                    ?? ($json['status_message'] ?? 'Midtrans menolak permintaan Snap Token (HTTP ' . $response->status() . ').'),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'http_status' => 502,
                'message' => 'Gagal menghubungi server Midtrans Snap: ' . $e->getMessage(),
            ];
        }
    }

    private function buildCoreApiPayloads(
        Booking $booking,
        array $spec,
        string $orderId,
        int $grossAmount,
        int $expiryMinutes
    ): array {
        $base = $this->baseTransactionParams($booking, $orderId, $grossAmount);
        $customExpiry = [
            'order_time' => Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s O'),
            'expiry_duration' => $expiryMinutes,
            'unit' => 'minute',
        ];

        $coreType = $spec['core_type'];

        if ($coreType === 'echannel') {
            return [
                array_merge($base, [
                    'payment_type' => 'echannel',
                    'echannel' => [
                        'bill_info1' => 'Landeuh Village',
                        'bill_info2' => $booking->no_pesanan,
                    ],
                    'custom_expiry' => $customExpiry,
                ]),
            ];
        }

        if ($coreType === 'permata') {
            return [
                array_merge($base, [
                    'payment_type' => 'permata',
                    'permata' => [
                        'recipient_name' => 'Landeuh Village',
                    ],
                    'custom_expiry' => $customExpiry,
                ]),
                array_merge($base, [
                    'payment_type' => 'bank_transfer',
                    'bank_transfer' => ['bank' => 'permata'],
                    'custom_expiry' => $customExpiry,
                ]),
            ];
        }

        if ($coreType === 'bank_transfer') {
            $primaryBank = $spec['bank'] ?? 'bca';
            $payloads = [
                array_merge($base, [
                    'payment_type' => 'bank_transfer',
                    'bank_transfer' => ['bank' => $primaryBank],
                    'custom_expiry' => $customExpiry,
                ]),
            ];

            if (!empty($spec['fallback_bank'])) {
                $payloads[] = array_merge($base, [
                    'payment_type' => 'bank_transfer',
                    'bank_transfer' => ['bank' => $spec['fallback_bank']],
                    'custom_expiry' => $customExpiry,
                ]);
            }

            return $payloads;
        }

        if ($coreType === 'qris') {
            return [
                array_merge($base, [
                    'payment_type' => 'qris',
                    'qris' => ['acquirer' => 'gopay'],
                    'custom_expiry' => $customExpiry,
                ]),
                array_merge($base, [
                    'payment_type' => 'qris',
                    'qris' => ['acquirer' => 'airpay shopee'],
                    'custom_expiry' => $customExpiry,
                ]),
                array_merge($base, [
                    'payment_type' => 'qris',
                    'custom_expiry' => $customExpiry,
                ]),
            ];
        }

        if ($coreType === 'cstore') {
            return [
                array_merge($base, [
                    'payment_type' => 'cstore',
                    'cstore' => [
                        'store' => $spec['store'] ?? 'alfamart',
                        'message' => 'Pembayaran Landeuh ' . $booking->no_pesanan,
                    ],
                    'custom_expiry' => $customExpiry,
                ]),
            ];
        }

        if ($coreType === 'gopay') {
            return [
                array_merge($base, [
                    'payment_type' => 'gopay',
                    'gopay' => [
                        'enable_callback' => true,
                        'callback_url' => url('/reservasi/konfirmasi?booking_no=' . $booking->no_pesanan . '&from=midtrans'),
                    ],
                    'custom_expiry' => $customExpiry,
                ]),
            ];
        }

        if ($coreType === 'shopeepay') {
            return [
                array_merge($base, [
                    'payment_type' => 'shopeepay',
                    'shopeepay' => [
                        'callback_url' => url('/reservasi/konfirmasi?booking_no=' . $booking->no_pesanan . '&from=midtrans'),
                    ],
                    'custom_expiry' => $customExpiry,
                ]),
            ];
        }

        if ($coreType === 'dana') {
            return [
                array_merge($base, [
                    'payment_type' => 'dana',
                    'dana' => [
                        'callback_url' => url('/reservasi/konfirmasi?booking_no=' . $booking->no_pesanan . '&from=midtrans'),
                    ],
                    'custom_expiry' => $customExpiry,
                ]),
            ];
        }

        if ($coreType === 'ovo') {
            return [
                array_merge($base, [
                    'payment_type' => 'ovo',
                    'ovo' => [
                        'phone' => $booking->pemesan_telp,
                    ],
                ]),
            ];
        }

        return [$base];
    }

    private function normalizeCoreResponse(
        array $json,
        array $spec,
        string $orderId,
        int $grossAmount,
        Carbon $expiresAt,
        array $config
    ): array {
        $vaNumber = null;
        $bank = $spec['bank'] ?? null;

        if (!empty($json['va_numbers'][0]['va_number'])) {
            $vaNumber = $json['va_numbers'][0]['va_number'];
            $bank = $json['va_numbers'][0]['bank'] ?? $bank;
        } elseif (!empty($json['permata_va_number'])) {
            $vaNumber = $json['permata_va_number'];
            $bank = 'permata';
        }

        $qrUrl = null;
        $deeplinkUrl = null;
        foreach ($json['actions'] ?? [] as $action) {
            $name = $action['name'] ?? '';
            $url = $action['url'] ?? null;
            if (!$url) {
                continue;
            }
            if ($name === 'generate-qr-code-v2') {
                $qrUrl = $url;
            } elseif ($name === 'generate-qr-code' && !$qrUrl) {
                $qrUrl = $url;
            } elseif ($name === 'deeplink-redirect' && !$deeplinkUrl) {
                $deeplinkUrl = $url;
            }
        }

        return [
            'mode' => 'core_api',
            'method_key' => $spec['key'],
            'label' => $spec['label'],
            'category' => $spec['category'],
            'environment' => $config['is_production'] ? 'production' : 'sandbox',
            'order_id' => $json['order_id'] ?? $orderId,
            'transaction_id' => $json['transaction_id'] ?? null,
            'payment_type' => $json['payment_type'] ?? $spec['core_type'],
            'bank' => $bank,
            'va_number' => $vaNumber,
            'biller_code' => $json['biller_code'] ?? null,
            'bill_key' => $json['bill_key'] ?? null,
            'payment_code' => $json['payment_code'] ?? null,
            'store' => $json['store'] ?? ($spec['store'] ?? null),
            'qr_url' => $qrUrl,
            'qr_string' => $json['qr_string'] ?? null,
            'deeplink_url' => $deeplinkUrl,
            'snap_token' => null,
            'redirect_url' => $json['redirect_url'] ?? null,
            'gross_amount' => isset($json['gross_amount']) ? (int) round((float) $json['gross_amount']) : $grossAmount,
            'expiry_time' => $json['expiry_time'] ?? $expiresAt->toIso8601String(),
        ];
    }

    private function baseTransactionParams(Booking $booking, string $orderId, int $grossAmount): array
    {
        $booking->loadMissing(['accommodation', 'corporatePackage']);
        $itemTitle = $booking->corporatePackage
            ? $booking->corporatePackage->judul
            : ($booking->accommodation ? $booking->accommodation->judul : 'Akomodasi Landeuh');

        return [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => [
                [
                    'id' => 'BOOKING-' . $booking->id,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => mb_strimwidth($itemTitle, 0, 50, '...'),
                ],
            ],
            'customer_details' => [
                'first_name' => $booking->pemesan_nama,
                'email' => $booking->pemesan_email,
                'phone' => $booking->pemesan_telp,
            ],
        ];
    }

    private function canReusePayload(Booking $booking, string $methodKey, string $environment, int $grossAmount): bool
    {
        $payload = $booking->payment_payload;
        if (!is_array($payload) || empty($booking->midtrans_order_id)) {
            return false;
        }
        if (($payload['method_key'] ?? null) !== $methodKey) {
            return false;
        }
        if (($payload['environment'] ?? null) !== $environment) {
            return false;
        }
        if ((int) ($payload['gross_amount'] ?? 0) !== $grossAmount) {
            return false;
        }
        if (!$booking->payment_expired_at || $booking->payment_expired_at->lte(Carbon::now()->addSeconds(30))) {
            return false;
        }

        return true;
    }

    private function persistPaymentAttempt(
        Booking $booking,
        string $orderId,
        ?string $transactionId,
        array $payload,
        Carbon $expiresAt
    ): void {
        $booking->midtrans_order_id = $orderId;
        if ($transactionId) {
            $booking->midtrans_transaction_id = $transactionId;
        }
        $booking->payment_payload = $payload;
        $booking->payment_expired_at = $expiresAt;
        $booking->save();
    }

    private function getBookingExpiry(Booking $booking): Carbon
    {
        return $booking->resolvePaymentExpiry(self::PAYMENT_TIMEOUT_MINUTES)
            ?? Carbon::now()->addMinutes(self::PAYMENT_TIMEOUT_MINUTES);
    }

    private function generateOrderId(Booking $booking): string
    {
        return $booking->no_pesanan . '-' . time() . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
    }

    private function isChannelUnsupportedError(array $json, int $httpStatus): bool
    {
        if (in_array($httpStatus, [400, 402, 422, 505], true)) {
            return true;
        }

        $msg = strtolower((string) ($json['status_message'] ?? ''));
        return str_contains($msg, 'channel')
            || str_contains($msg, 'payment_type')
            || str_contains($msg, 'not activated')
            || str_contains($msg, 'not supported')
            || str_contains($msg, 'cannot be used');
    }

    /**
     * Read MIDTRANS_* variables from an .env file without relying on potentially stale FastCGI process env.
     */
    private function readMidtransKeysFromDotEnv(string $path): array
    {
        if (!is_file($path) || !is_readable($path)) {
            return [];
        }

        $result = [];
        $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) {
            return [];
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }
            if (preg_match('/^(MIDTRANS_[A-Z0-9_]+)\s*=\s*(.*)$/', $trimmed, $m)) {
                $val = trim($m[2]);
                if (
                    (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                    (str_starts_with($val, "'") && str_ends_with($val, "'"))
                ) {
                    $val = substr($val, 1, -1);
                }
                if ($val !== '') {
                    $result[$m[1]] = $val;
                }
            }
        }

        return $result;
    }

    private function midtransHttp(string $serverKey)
    {
        return Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->asJson()
            ->connectTimeout(15)
            ->timeout(30)
            ->withOptions([
                'force_ip_resolve' => 'v4',
                'version' => 1.1,
                'verify' => !app()->isLocal(),
            ]);
    }
}
