<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Services\WhatsAppService;

/**
 * Controller untuk menangani Webhook WhatsApp
 * - Fonnte Gateway: Menangani pesan masuk dengan Anti-Spam Rate Limiting (Maks 1x per jam per nomor).
 * - Meta Cloud API: [Arsip Nonaktif].
 */
class WhatsAppWebhookController extends Controller
{
    /**
     * Handle Webhook pesan masuk dari Fonnte API dengan Anti-Spam Rate Limit (default 60 menit per nomor).
     * Sesuai PRD Seksi 5.3.
     */
    public function handleFonnte(Request $request)
    {
        $waConfig = WhatsAppService::resolveConfig();

        if (!$waConfig['autoreply_enabled']) {
            Log::info('[Fonnte Webhook] Pesan masuk diabaikan (WA_NOREPLY_AUTO_REPLY_ENABLED=false).', [
                'sender' => $request->input('sender'),
            ]);

            return response()->json([
                'status' => 'autoreply_disabled',
                'message' => 'Auto-reply is disabled via environment configuration.',
            ], 200);
        }

        $payload = $request->all();
        if (empty($payload)) {
            $raw = json_decode((string) $request->getContent(), true);
            if (is_array($raw)) {
                $payload = $raw;
            }
        }

        $sender = trim((string) ($payload['sender'] ?? ''));
        $message = (string) ($payload['message'] ?? '');
        $member = trim((string) ($payload['member'] ?? ''));
        $device = trim((string) ($payload['device'] ?? ''));
        $fromMe = filter_var($payload['fromMe'] ?? ($payload['from_me'] ?? false), FILTER_VALIDATE_BOOLEAN);

        Log::info('[Fonnte Webhook Received]', [
            'sender' => $sender,
            'message' => $message,
        ]);

        if ($sender === '') {
            return response()->json(['status' => 'ignored_no_sender'], 200);
        }

        // Abaikan pesan dari grup, broadcast, atau channel WhatsApp agar tidak spam
        if (
            str_contains($sender, '@g.us')
            || str_contains($sender, '@broadcast')
            || str_contains($sender, '@newsletter')
            || $member !== ''
            || filter_var($payload['isGroup'] ?? false, FILTER_VALIDATE_BOOLEAN)
        ) {
            Log::info("[Fonnte Webhook] Pesan non-personal/grup diabaikan ({$sender}).");
            return response()->json(['status' => 'ignored_group_message'], 200);
        }

        $cleanSender = WhatsAppService::normalizePhoneNumber($sender);
        if ($cleanSender === '') {
            return response()->json(['status' => 'ignored_invalid_sender'], 200);
        }

        // Jangan balas jika pesan berasal dari nomor bot/device sendiri (cegah infinite loop)
        $cleanBot = WhatsAppService::normalizePhoneNumber($waConfig['sender']);
        $cleanDevice = WhatsAppService::normalizePhoneNumber($device);
        if (
            $fromMe
            || ($cleanBot !== '' && $cleanSender === $cleanBot)
            || ($cleanDevice !== '' && $cleanSender === $cleanDevice)
        ) {
            return response()->json(['status' => 'ignored_self_message'], 200);
        }

        // Anti-Spam Rate Limiting atomik per nomor pengirim
        $cooldownMinutes = $waConfig['autoreply_cooldown_minutes'];
        $cacheKey = 'wa_autoreply_cooldown_' . $cleanSender;

        if (!Cache::add($cacheKey, now()->toDateTimeString(), now()->addMinutes($cooldownMinutes))) {
            $lastSentAt = Cache::get($cacheKey);
            Log::info("[Fonnte Webhook] Pesan dari {$cleanSender} tidak dibalas karena masih cooldown ({$cooldownMinutes} menit). Terakhir dibalas: {$lastSentAt}.");

            return response()->json([
                'status' => 'rate_limited',
                'message' => 'Autoreply ignored to prevent spam/token drain',
            ], 200);
        }

        $adminWaLink = WhatsAppService::adminWhatsAppUrl();

        // Pesan Auto-Reply resmi sesuai PRD Seksi 5.3
        $replyText = "Halo, terima kasih telah menghubungi Landeuh Village Riverside.\n\n"
                   . "Nomor ini adalah sistem notifikasi otomatis (noreply) dan tidak melayani balasan chat.\n\n"
                   . "Jika Anda memiliki pertanyaan, konfirmasi, atau membutuhkan bantuan lebih lanjut, silakan langsung menghubungi Admin Customer Service kami di:\n"
                   . "👉 {$adminWaLink}\n\n"
                   . "Terima kasih.\n"
                   . "Tim Landeuh Village Riverside";

        Log::info("[Fonnte Webhook] Mengirim autoreply ke {$cleanSender} (cooldown {$cooldownMinutes} menit).");
        $sent = WhatsAppService::sendMessage($cleanSender, $replyText);

        if (!$sent) {
            Cache::forget($cacheKey);
            Log::warning("[Fonnte Webhook] Gagal mengirim autoreply ke {$cleanSender}; cooldown dibersihkan untuk percobaan berikutnya.");

            return response()->json([
                'status' => 'send_failed',
                'message' => 'Failed to deliver autoreply via WhatsApp provider.',
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Autoreply sent successfully',
        ], 200);
    }
    /**
     * Handle Webhook Verification from Meta [NONAKTIF]
     * This is called by Meta when you set up the Webhook URL in the Dashboard.
     */
    public function verify(Request $request)
    {
        // Guard: Meta Webhook dinonaktifkan demi Fonnte
        if (WhatsAppService::resolveConfig()['provider'] !== 'meta') {
            Log::info("[Meta Webhook Inactive] Verifikasi webhook diakses tetapi provider saat ini adalah Fonnte.");
            return response('Webhook Meta dinonaktifkan (aktif: Fonnte)', 200);
        }

        $mode = $request->query('hub_mode') ?? $request->query('hub.mode') ?? $request->input('hub_mode') ?? $request->input('hub.mode');
        $token = $request->query('hub_verify_token') ?? $request->query('hub.verify_token') ?? $request->input('hub_verify_token') ?? $request->input('hub.verify_token');
        $challenge = $request->query('hub_challenge') ?? $request->query('hub.challenge') ?? $request->input('hub_challenge') ?? $request->input('hub.challenge');
        
        $verifyToken = env('WA_WEBHOOK_VERIFY_TOKEN');
        if (empty($verifyToken)) {
            Log::warning("WhatsApp Webhook verification rejected: WA_WEBHOOK_VERIFY_TOKEN is not configured.");
            return response('Webhook not configured', 503);
        }

        if ($mode && $token) {
            if ($mode === 'subscribe' && hash_equals((string) $verifyToken, (string) $token)) {
                Log::info("WhatsApp Webhook verified successfully.");
                return response($challenge, 200);
            } else {
                Log::warning("WhatsApp Webhook verification failed: invalid token.");
                return response('Forbidden', 403);
            }
        }

        return response('Bad Request', 400);
    }

    /**
     * Handle incoming Webhook events from Meta [NONAKTIF]
     */
    public function handle(Request $request)
    {
        // Guard: Meta Webhook dinonaktifkan demi Fonnte
        $waConfig = WhatsAppService::resolveConfig();
        if ($waConfig['provider'] !== 'meta') {
            Log::info("[Meta Webhook Inactive] Event webhook masuk tetapi provider saat ini adalah Fonnte.");
            return response()->json([
                'status' => 'inactive',
                'message' => 'Meta webhook is deactivated. System uses Fonnte.'
            ], 200);
        }

        $payload = $request->all();
        Log::info("WhatsApp Webhook payload received: " . json_encode($payload));

        // Check if this is a WhatsApp Business Account event
        if (isset($payload['object']) && $payload['object'] === 'whatsapp_business_account') {
            
            foreach ($payload['entry'] as $entry) {
                foreach ($entry['changes'] as $change) {
                    $value = $change['value'];
                    
                    // If this is a message from a user (not a status update)
                    if (isset($value['messages']) && !empty($value['messages'])) {
                        $message = $value['messages'][0];
                        $from = $message['from']; // The user's phone number
                        $messageType = $message['type'];
                        
                        // We only auto-reply to incoming texts, images, etc.
                        if (in_array($messageType, ['text', 'image', 'document', 'audio', 'video'])) {
                            
                            $adminNumberFormatted = WhatsAppService::normalizePhoneNumber($waConfig['admin']) ?: '6285779012797';
                            
                            $replyMessage = "Terima kasih telah menghubungi Landeuh Village Riverside.\n\n"
                                          . "Nomor ini adalah sistem otomatis (Bot) yang hanya digunakan untuk mengirimkan konfirmasi pembayaran (E-Invoice).\n\n"
                                          . "Untuk semua pertanyaan, bantuan, atau informasi lebih lanjut, silakan langsung menghubungi Admin Customer Service kami di:\n\n"
                                          . "👉 wa.me/{$adminNumberFormatted}\n\n"
                                          . "Terima kasih dan sehat selalu! 🙏";
                                          
                            Log::info("Auto-replying to WhatsApp message from: {$from}");
                            WhatsAppService::sendMessage($from, $replyMessage);
                        }
                    }
                }
            }
            
            // Meta expects a 200 OK response quickly to acknowledge receipt
            return response()->json(['status' => 'ok'], 200);
        }

        return response('Not Found', 404);
    }
}
