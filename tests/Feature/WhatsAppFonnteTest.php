<?php

namespace Tests\Feature;

use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppFonnteTest extends TestCase
{
    public function test_resolve_config_prefers_newest_disk_env_and_skips_placeholder_tokens(): void
    {
        $older = tempnam(sys_get_temp_dir(), 'wa_old_');
        $newer = tempnam(sys_get_temp_dir(), 'wa_new_');
        $this->assertNotFalse($older);
        $this->assertNotFalse($newer);

        try {
            file_put_contents($older, implode("\n", [
                'WA_PROVIDER=meta',
                'FONNTE_TOKEN=real_fonnte_token_from_hbuilds',
                'WA_ADMIN_NUMBER=085700000001',
                'WA_SENDER_NUMBER=6285600000001',
            ]));
            file_put_contents($newer, implode("\n", [
                'WA_PROVIDER=fonnte',
                'FONNTE_TOKEN=your_fonnte_token',
                'WA_ADMIN_NUMBER=085779012797',
                'WA_NOREPLY_AUTO_REPLY_ENABLED=true',
                'WA_AUTOREPLY_COOLDOWN_MINUTES=45',
            ]));

            touch($older, time() - 120);
            touch($newer, time());

            config()->set('services.whatsapp.provider', 'meta');
            config()->set('services.fonnte.token', 'stale_cached_token');

            $resolved = WhatsAppService::resolveConfig([$newer, $older]);

            $this->assertSame('fonnte', $resolved['provider']);
            $this->assertSame('real_fonnte_token_from_hbuilds', $resolved['fonnte_token']);
            $this->assertSame('085779012797', $resolved['admin']);
            $this->assertSame('6285600000001', $resolved['sender']);
            $this->assertTrue($resolved['autoreply_enabled']);
            $this->assertSame(45, $resolved['autoreply_cooldown_minutes']);
        } finally {
            @unlink($older);
            @unlink($newer);
        }
    }

    public function test_send_via_fonnte_rejects_placeholder_token_and_normalizes_target(): void
    {
        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true], 200),
        ]);

        config()->set('services.fonnte.token', 'your_fonnte_token');
        $this->assertFalse(WhatsAppService::sendViaFonnte('08123456789', 'Test'));
        Http::assertNothingSent();

        config()->set('services.fonnte.token', 'valid_token_abc123');
        $this->assertTrue(WhatsAppService::sendViaFonnte('+62 812-3456-7890', 'Halo test'));

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request->hasHeader('Authorization', 'valid_token_abc123')
                && $request['target'] === '6281234567890'
                && $request['message'] === 'Halo test';
        });
    }

    public function test_fonnte_webhook_status_and_autoreply_with_anti_spam_guards(): void
    {
        Cache::flush();
        config()->set('services.whatsapp.provider', 'fonnte');
        config()->set('services.whatsapp.sender', '6285692811221');
        config()->set('services.whatsapp.admin', '085779012797');
        config()->set('services.whatsapp.autoreply_enabled', true);
        config()->set('services.whatsapp.autoreply_cooldown_minutes', 60);
        config()->set('services.fonnte.token', 'valid_token_abc123');

        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true], 200),
        ]);

        $this->getJson('/api/webhook/fonnte')
            ->assertStatus(200)
            ->assertJson(['success' => true, 'status' => 'active', 'supported_method' => 'POST']);

        // First personal message triggers auto-reply
        $this->postJson('/api/webhook/fonnte', [
            'device' => '6285692811221',
            'sender' => '081299887766',
            'message' => 'Halo kak mau tanya',
        ])->assertStatus(200)->assertJson(['status' => 'success']);

        Http::assertSentCount(1);
        $recorded = Http::recorded();
        $this->assertCount(1, $recorded);
        $sentData = $recorded[0][0]->data();
        $this->assertSame('6281299887766', $sentData['target'] ?? null);
        $this->assertStringContainsString('https://wa.me/6285779012797', (string) ($sentData['message'] ?? ''));

        // Second message within cooldown is rate-limited
        $this->postJson('/api/webhook/fonnte', [
            'device' => '6285692811221',
            'sender' => '6281299887766',
            'message' => 'Halo?',
        ])->assertStatus(200)->assertJson(['status' => 'rate_limited']);

        Http::assertSentCount(1);

        // Group, self, and fromMe messages are ignored
        $this->postJson('/api/webhook/fonnte', [
            'sender' => '12036300000000@g.us',
            'member' => '628111111111',
            'message' => 'Pesan grup',
        ])->assertStatus(200)->assertJson(['status' => 'ignored_group_message']);

        $this->postJson('/api/webhook/fonnte', [
            'device' => '6285692811221',
            'sender' => '6285692811221',
            'message' => 'Self ping',
        ])->assertStatus(200)->assertJson(['status' => 'ignored_self_message']);

        $this->postJson('/api/webhook/fonnte', [
            'device' => '6285692811221',
            'sender' => '628199998888',
            'fromMe' => true,
            'message' => 'Outgoing echo',
        ])->assertStatus(200)->assertJson(['status' => 'ignored_self_message']);

        Http::assertSentCount(1);
    }

    public function test_fonnte_webhook_clears_cooldown_if_provider_send_fails_and_respects_disable_flag(): void
    {
        Cache::flush();
        config()->set('services.whatsapp.provider', 'fonnte');
        config()->set('services.whatsapp.autoreply_enabled', true);
        config()->set('services.fonnte.token', 'valid_token_abc123');

        Http::fake([
            'https://api.fonnte.com/send' => Http::sequence()
                ->push(['status' => false, 'reason' => 'device disconnected'], 200)
                ->push(['status' => true], 200),
        ]);

        // Raw JSON body without application/json header still parses and clears cooldown on failure
        $this->call('POST', '/api/webhook/fonnte', [], [], [], [
            'CONTENT_TYPE' => 'text/plain',
        ], json_encode([
            'device' => '6285692811221',
            'sender' => '6281333444555',
            'message' => 'Tes',
        ]))->assertStatus(200)->assertJson(['status' => 'send_failed']);

        $this->assertFalse(Cache::has('wa_autoreply_cooldown_6281333444555'));

        // Retry succeeds once device is connected
        $this->postJson('/api/webhook/fonnte', [
            'device' => '6285692811221',
            'sender' => '6281333444555',
            'message' => 'Tes lagi',
        ])->assertStatus(200)->assertJson(['status' => 'success']);

        // Disabled toggle stops replies
        config()->set('services.whatsapp.autoreply_enabled', false);
        $this->postJson('/api/webhook/fonnte', [
            'sender' => '6281444555666',
            'message' => 'Halo',
        ])->assertStatus(200)->assertJson(['status' => 'autoreply_disabled']);
    }
}
