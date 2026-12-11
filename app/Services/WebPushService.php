<?php

namespace App\Services;

use App\Models\Booking;
use App\Support\AdminPushSchema;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Pure-PHP VAPID (RFC 8292) + aes128gcm (RFC 8291) Web Push notification service.
 * Tidak membutuhkan library Composer tambahan agar kompatibel penuh dengan alur deploy Hostinger.
 */
class WebPushService
{
    private const P256_SPKI_PREFIX_HEX = '3059301306072a8648ce3d020106082a8648ce3d030107034200';
    private const P256_OID_BYTES = "\x06\x08\x2a\x86\x48\xce\x3d\x03\x01\x07";

    public static function getPublicKey(): ?string
    {
        $pair = self::getOrCreateVapidKeys();
        return $pair['public_key'] ?? null;
    }

    /**
     * Simpan atau perbarui subscription Web Push perangkat admin.
     */
    public static function saveSubscription(?int $userId, array $subscription, ?string $userAgent = null): bool
    {
        AdminPushSchema::ensureTables();

        $endpoint = trim((string) ($subscription['endpoint'] ?? ''));
        $p256dh = trim((string) ($subscription['keys']['p256dh'] ?? ''));
        $auth = trim((string) ($subscription['keys']['auth'] ?? ''));
        $encoding = trim((string) ($subscription['contentEncoding'] ?? 'aes128gcm')) ?: 'aes128gcm';

        if ($endpoint === '' || $p256dh === '' || $auth === '') {
            return false;
        }

        $parsed = parse_url($endpoint);
        if (!$parsed || ($parsed['scheme'] ?? '') !== 'https' || empty($parsed['host'])) {
            return false;
        }

        if (strlen(self::base64UrlDecode($p256dh)) !== 65 || strlen(self::base64UrlDecode($auth)) < 16) {
            return false;
        }

        $hash = hash('sha256', $endpoint);
        $now = now();

        DB::table('admin_push_subscriptions')->updateOrInsert(
            ['endpoint_hash' => $hash],
            [
                'user_id' => $userId,
                'endpoint' => $endpoint,
                'p256dh' => $p256dh,
                'auth' => $auth,
                'content_encoding' => Str::limit($encoding, 32, ''),
                'user_agent' => $userAgent ? Str::limit($userAgent, 500, '') : null,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        return true;
    }

    /**
     * Hapus subscription berdasarkan endpoint saat admin menonaktifkan notif.
     */
    public static function removeSubscription(string $endpoint): int
    {
        AdminPushSchema::ensureTables();

        $hash = hash('sha256', trim($endpoint));
        return DB::table('admin_push_subscriptions')->where('endpoint_hash', $hash)->delete();
    }

    /**
     * Kirim notifikasi pesanan masuk sukses bayar ke semua perangkat admin.
     */
    public static function notifyBookingSuccess(Booking $booking): void
    {
        $booking->loadMissing(['accommodation', 'corporatePackage']);
        $accTitle = $booking->accommodation
            ? $booking->accommodation->judul
            : ($booking->corporatePackage ? $booking->corporatePackage->judul : 'Akomodasi');

        self::sendToAdmins(
            'Pesanan Baru Masuk',
            "{$booking->pemesan_nama} memesan {$accTitle} ({$booking->malam} malam) • #{$booking->no_pesanan}",
            '/admin/pesanan',
            'order-' . $booking->no_pesanan
        );
    }

    /**
     * Kirim notifikasi pengajuan reschedule baru ke semua perangkat admin.
     */
    public static function notifyRescheduleRequest(Booking $booking): void
    {
        self::sendToAdmins(
            'Ajuan Reschedule Baru',
            "{$booking->pemesan_nama} mengajukan reschedule #{$booking->no_pesanan}.",
            '/admin/reschedule',
            'reschedule-' . $booking->no_pesanan
        );
    }

    /**
     * Mengirim payload push terenkripsi RFC 8291 ke seluruh perangkat admin terdaftar.
     *
     * @return array{sent:int, failed:int, expired:int, total:int}
     */
    public static function sendToAdmins(string $title, string $body, string $url = '/admin/pesanan', string $tag = 'landeuh-admin'): array
    {
        $summary = ['sent' => 0, 'failed' => 0, 'expired' => 0, 'total' => 0];

        try {
            AdminPushSchema::ensureTables();
            $subs = DB::table('admin_push_subscriptions')->get();
            $summary['total'] = $subs->count();
            if ($summary['total'] === 0) {
                return $summary;
            }

            $vapid = self::getOrCreateVapidKeys();
            if (!$vapid) {
                $summary['failed'] = $summary['total'];
                return $summary;
            }

            $payloadJson = json_encode([
                'title' => $title,
                'body' => $body,
                'url' => $url,
                'tag' => $tag,
                'ts' => now()->timestamp,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            $prepared = [];
            foreach ($subs as $sub) {
                try {
                    $encrypted = self::encryptAes128Gcm($payloadJson, (string) $sub->p256dh, (string) $sub->auth);
                    $jwt = self::createVapidJwt((string) $sub->endpoint, $vapid['private_pem']);
                    if (!$encrypted || !$jwt) {
                        $summary['failed']++;
                        continue;
                    }
                    $prepared[] = [
                        'sub' => $sub,
                        'body' => $encrypted,
                        'authHeader' => "vapid t={$jwt}, k={$vapid['public_key']}",
                    ];
                } catch (\Throwable $e) {
                    $summary['failed']++;
                    Log::warning('WebPush prepare error for subscription #' . $sub->id . ': ' . $e->getMessage());
                }
            }

            if (empty($prepared)) {
                return $summary;
            }

            $responses = Http::pool(function (Pool $pool) use ($prepared) {
                $calls = [];
                foreach ($prepared as $idx => $item) {
                    $calls[] = $pool->as((string) $idx)
                        ->timeout(6)
                        ->connectTimeout(3)
                        ->withHeaders([
                            'Authorization' => $item['authHeader'],
                            'Content-Encoding' => 'aes128gcm',
                            'TTL' => '86400',
                            'Urgency' => 'high',
                        ])
                        ->withBody($item['body'], 'application/octet-stream')
                        ->post((string) $item['sub']->endpoint);
                }
                return $calls;
            });

            $expiredIds = [];
            $deliveredIds = [];

            foreach ($prepared as $idx => $item) {
                $resp = $responses[(string) $idx] ?? null;
                if ($resp instanceof \Throwable || $resp === null) {
                    $summary['failed']++;
                    continue;
                }

                $status = $resp->status();
                if ($status >= 200 && $status < 300) {
                    $summary['sent']++;
                    $deliveredIds[] = $item['sub']->id;
                } elseif (in_array($status, [404, 410], true)) {
                    $summary['expired']++;
                    $expiredIds[] = $item['sub']->id;
                } else {
                    $summary['failed']++;
                    Log::warning('WebPush HTTP ' . $status . ' for sub #' . $item['sub']->id . ': ' . Str::limit($resp->body(), 200));
                }
            }

            if (!empty($deliveredIds)) {
                DB::table('admin_push_subscriptions')
                    ->whereIn('id', $deliveredIds)
                    ->update(['last_notified_at' => now()]);
            }

            if (!empty($expiredIds)) {
                DB::table('admin_push_subscriptions')
                    ->whereIn('id', $expiredIds)
                    ->delete();
            }
        } catch (\Throwable $e) {
            Log::error('WebPush sendToAdmins error: ' . $e->getMessage());
        }

        return $summary;
    }

    /**
     * Ambil pasangan VAPID P-256 dari .env atau generate & simpan otomatis di database.
     *
     * @return array{public_key:string, private_key:string, private_pem:string}|null
     */
    public static function getOrCreateVapidKeys(): ?array
    {
        $envPub = trim((string) env('VAPID_PUBLIC_KEY', ''));
        $envPriv = trim((string) env('VAPID_PRIVATE_KEY', ''));

        if ($envPub !== '' && $envPriv !== '') {
            $pubRaw = self::base64UrlDecode($envPub);
            $privRaw = self::base64UrlDecode($envPriv);
            if (strlen($pubRaw) === 65 && strlen($privRaw) === 32) {
                $pem = self::ecPrivateKeyPemFromRaw($privRaw, $pubRaw);
                if (openssl_pkey_get_private($pem) !== false) {
                    return [
                        'public_key' => $envPub,
                        'private_key' => $envPriv,
                        'private_pem' => $pem,
                    ];
                }
            }
        }

        AdminPushSchema::ensureTables();

        try {
            $row = DB::table('admin_push_keys')->orderBy('id')->first();
            if ($row && !empty($row->public_key) && !empty($row->private_pem)) {
                return [
                    'public_key' => (string) $row->public_key,
                    'private_key' => (string) $row->private_key,
                    'private_pem' => (string) $row->private_pem,
                ];
            }

            $generated = self::generateVapidKeyPair();
            if (!$generated) {
                return null;
            }

            DB::table('admin_push_keys')->insert([
                'public_key' => $generated['public_key'],
                'private_key' => $generated['private_key'],
                'private_pem' => $generated['private_pem'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $generated;
        } catch (\Throwable $e) {
            Log::error('WebPush VAPID key initialization failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Enkripsi payload menurut RFC 8291 (aes128gcm).
     */
    public static function encryptAes128Gcm(string $plaintext, string $userAgentPublicKeyB64, string $authSecretB64): ?string
    {
        $uaPubRaw = self::base64UrlDecode($userAgentPublicKeyB64);
        $authSecret = self::base64UrlDecode($authSecretB64);

        if (strlen($uaPubRaw) !== 65 || ord($uaPubRaw[0]) !== 0x04 || strlen($authSecret) < 16) {
            return null;
        }

        $localKey = openssl_pkey_new(self::opensslArgs([
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ]));
        if ($localKey === false) {
            return null;
        }

        $details = openssl_pkey_get_details($localKey);
        if (!$details || empty($details['ec']['x']) || empty($details['ec']['y'])) {
            return null;
        }

        $asPubRaw = "\x04"
            . str_pad($details['ec']['x'], 32, "\x00", STR_PAD_LEFT)
            . str_pad($details['ec']['y'], 32, "\x00", STR_PAD_LEFT);

        $peerPubPem = self::spkiPublicKeyPemFromRaw($uaPubRaw);
        $peerKey = openssl_pkey_get_public($peerPubPem);
        if ($peerKey === false) {
            return null;
        }

        $sharedSecret = @openssl_pkey_derive($peerKey, $localKey);
        if (!is_string($sharedSecret) || $sharedSecret === '') {
            return null;
        }

        $salt = random_bytes(16);
        $keyInfo = "WebPush: info\x00" . $uaPubRaw . $asPubRaw;
        $ikm = hash_hkdf('sha256', $sharedSecret, 32, $keyInfo, $authSecret);
        $cek = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\x00", $salt);
        $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\x00", $salt);

        $padded = $plaintext . "\x02";
        $tag = '';
        $ciphertext = openssl_encrypt($padded, 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag, '', 16);
        if ($ciphertext === false || strlen($tag) !== 16) {
            return null;
        }

        $recordSize = max(4096, strlen($padded) + 64);

        return $salt
            . pack('N', $recordSize)
            . chr(strlen($asPubRaw))
            . $asPubRaw
            . $ciphertext
            . $tag;
    }

    /**
     * Buat JWT VAPID bertanda ES256 untuk target endpoint.
     */
    public static function createVapidJwt(string $endpoint, string $privatePem, ?string $subject = null): ?string
    {
        $parsed = parse_url($endpoint);
        if (!$parsed || empty($parsed['scheme']) || empty($parsed['host'])) {
            return null;
        }

        $audience = $parsed['scheme'] . '://' . $parsed['host'] . (!empty($parsed['port']) ? ':' . $parsed['port'] : '');
        $sub = $subject ?: trim((string) env('VAPID_SUBJECT', 'mailto:admin@landeuhvillage.com'));

        $header = self::base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'ES256'], JSON_UNESCAPED_SLASHES));
        $claims = self::base64UrlEncode(json_encode([
            'aud' => $audience,
            'exp' => time() + 43200,
            'sub' => $sub,
        ], JSON_UNESCAPED_SLASHES));

        $signingInput = $header . '.' . $claims;
        $privKey = openssl_pkey_get_private($privatePem);
        if ($privKey === false) {
            return null;
        }

        $derSig = '';
        if (!openssl_sign($signingInput, $derSig, $privKey, OPENSSL_ALGO_SHA256)) {
            return null;
        }

        $rawSig = self::derSignatureToRaw64($derSig);
        if (strlen($rawSig) !== 64) {
            return null;
        }

        return $signingInput . '.' . self::base64UrlEncode($rawSig);
    }

    /**
     * Generate keypair EC P-256 baru untuk VAPID.
     *
     * @return array{public_key:string, private_key:string, private_pem:string}|null
     */
    public static function generateVapidKeyPair(): ?array
    {
        $configArgs = self::opensslArgs([
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ]);

        $res = openssl_pkey_new($configArgs);
        if ($res === false) {
            return null;
        }

        $details = openssl_pkey_get_details($res);
        if (!$details || empty($details['ec']['x']) || empty($details['ec']['y']) || empty($details['ec']['d'])) {
            return null;
        }

        $x = str_pad($details['ec']['x'], 32, "\x00", STR_PAD_LEFT);
        $y = str_pad($details['ec']['y'], 32, "\x00", STR_PAD_LEFT);
        $d = str_pad($details['ec']['d'], 32, "\x00", STR_PAD_LEFT);
        $pubRaw = "\x04" . $x . $y;

        $pem = '';
        if (!openssl_pkey_export($res, $pem, null, $configArgs)) {
            $pem = self::ecPrivateKeyPemFromRaw($d, $pubRaw);
        }

        return [
            'public_key' => self::base64UrlEncode($pubRaw),
            'private_key' => self::base64UrlEncode($d),
            'private_pem' => $pem,
        ];
    }

    private static function opensslArgs(array $extra = []): array
    {
        $cnf = dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'openssl.cnf';
        if (is_file($cnf)) {
            $extra['config'] = $cnf;
        }
        return $extra;
    }

    private static function spkiPublicKeyPemFromRaw(string $uncompressed65): string
    {
        $der = hex2bin(self::P256_SPKI_PREFIX_HEX) . $uncompressed65;
        return "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode($der), 64, "\n") . "-----END PUBLIC KEY-----\n";
    }

    private static function ecPrivateKeyPemFromRaw(string $d32, string $uncompressedPub65): string
    {
        $body = "\x02\x01\x01"
            . "\x04\x20" . $d32
            . "\xa0\x0a" . self::P256_OID_BYTES
            . "\xa1\x44\x03\x42\x00" . $uncompressedPub65;
        $der = "\x30" . chr(strlen($body)) . $body;
        return "-----BEGIN EC PRIVATE KEY-----\n" . chunk_split(base64_encode($der), 64, "\n") . "-----END EC PRIVATE KEY-----\n";
    }

    /**
     * Konversi ECDSA DER signature menjadi IEEE P1363 64-byte (R || S).
     */
    private static function derSignatureToRaw64(string $der): string
    {
        $len = strlen($der);
        if ($len < 8 || ord($der[0]) !== 0x30) {
            return '';
        }

        $offset = 1;
        $seqLen = ord($der[$offset++]);
        if (($seqLen & 0x80) !== 0) {
            $lenBytes = $seqLen & 0x7f;
            $offset += $lenBytes;
        }

        if ($offset >= $len || ord($der[$offset++]) !== 0x02) {
            return '';
        }
        $rLen = ord($der[$offset++]);
        $r = substr($der, $offset, $rLen);
        $offset += $rLen;

        if ($offset >= $len || ord($der[$offset++]) !== 0x02) {
            return '';
        }
        $sLen = ord($der[$offset++]);
        $s = substr($der, $offset, $sLen);

        $r = ltrim($r, "\x00");
        $s = ltrim($s, "\x00");
        if (strlen($r) > 32) {
            $r = substr($r, -32);
        }
        if (strlen($s) > 32) {
            $s = substr($s, -32);
        }

        return str_pad($r, 32, "\x00", STR_PAD_LEFT) . str_pad($s, 32, "\x00", STR_PAD_LEFT);
    }

    public static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public static function base64UrlDecode(string $data): string
    {
        $b64 = strtr(trim($data), '-_', '+/');
        $pad = strlen($b64) % 4;
        if ($pad > 0) {
            $b64 .= str_repeat('=', 4 - $pad);
        }
        $decoded = base64_decode($b64, true);
        return $decoded === false ? '' : $decoded;
    }
}
