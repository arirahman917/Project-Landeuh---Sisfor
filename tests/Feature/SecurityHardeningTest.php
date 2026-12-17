<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Laravel\Socialite\Facades\Socialite;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    private Accommodation $cabin;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('admin_push_subscriptions');
        Schema::dropIfExists('admin_push_keys');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('date_settings');
        Schema::dropIfExists('corporate_packages');
        Schema::dropIfExists('accommodations');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('google_id')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('role')->default('user');
            $table->string('status')->default('approved');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('activity');
            $table->timestamps();
        });

        Schema::create('accommodations', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('jenis', 100);
            $table->string('kasur');
            $table->boolean('merokok')->default(false);
            $table->json('fasilitas');
            $table->json('makanan');
            $table->integer('max_orang');
            $table->json('catatan');
            $table->integer('slot');
            $table->decimal('harga_weekday', 12, 2);
            $table->decimal('harga_weekend', 12, 2);
            $table->decimal('harga_highseason', 12, 2);
            $table->json('gambar')->nullable();
            $table->json('blocked_dates')->nullable();
            $table->timestamps();
        });

        Schema::create('corporate_packages', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('jenis', 100);
            $table->string('jenis_akomodasi')->nullable();
            $table->json('accommodation_ids')->nullable();
            $table->json('fasilitas')->nullable();
            $table->json('makanan')->nullable();
            $table->integer('max_orang')->default(0);
            $table->json('catatan')->nullable();
            $table->integer('slot')->default(1);
            $table->decimal('harga_weekday', 12, 2);
            $table->decimal('harga_weekend', 12, 2);
            $table->decimal('harga_highseason', 12, 2);
            $table->json('gambar')->nullable();
            $table->json('blocked_dates')->nullable();
            $table->timestamps();
        });

        Schema::create('date_settings', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('name')->nullable();
            $table->json('dates');
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('no_pesanan')->unique();
            $table->string('midtrans_order_id')->nullable();
            $table->string('midtrans_transaction_id')->nullable();
            $table->unsignedBigInteger('accommodation_id')->nullable();
            $table->unsignedBigInteger('corporate_package_id')->nullable();
            $table->string('pemesan_nama');
            $table->string('pemesan_telp');
            $table->string('pemesan_email');
            $table->string('nama_tamu');
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->json('booked_dates')->nullable();
            $table->date('reschedule_check_in')->nullable();
            $table->date('reschedule_check_out')->nullable();
            $table->json('reschedule_dates')->nullable();
            $table->integer('malam');
            $table->integer('jumlah_pax')->nullable();
            $table->integer('tambahan_anak')->default(0);
            $table->integer('tambahan_dewasa')->default(0);
            $table->decimal('total', 12, 2);
            $table->string('metode_pembayaran');
            $table->json('payment_payload')->nullable();
            $table->timestamp('payment_expired_at')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('admin_push_keys', function (Blueprint $table) {
            $table->id();
            $table->text('public_key');
            $table->text('private_key');
            $table->text('private_pem');
            $table->timestamps();
        });

        Schema::create('admin_push_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->text('endpoint');
            $table->string('endpoint_hash', 64)->unique();
            $table->text('p256dh');
            $table->string('auth', 255);
            $table->string('content_encoding', 32)->default('aes128gcm');
            $table->string('user_agent', 512)->nullable();
            $table->timestamp('last_notified_at')->nullable();
            $table->timestamps();
        });

        $this->cabin = Accommodation::create([
            'judul' => 'Cabin Uji Keamanan',
            'jenis' => 'Cabin',
            'kasur' => 'Queen Bed',
            'merokok' => false,
            'fasilitas' => ['AC', 'WiFi'],
            'makanan' => ['Sarapan'],
            'max_orang' => 4,
            'catatan' => ['Check-in 14.00'],
            'slot' => 2,
            'harga_weekday' => 1150000,
            'harga_weekend' => 1350000,
            'harga_highseason' => 1650000,
            'gambar' => ['images/akomodasi/cabin1/a.webp'],
        ]);

        CorporatePackage::create([
            'judul' => 'Paket Corporate Uji',
            'jenis' => 'Corporate Cabin',
            'jenis_akomodasi' => 'Cabin',
            'accommodation_ids' => [$this->cabin->id],
            'fasilitas' => ['Meeting Hall'],
            'makanan' => ['3x Makan'],
            'max_orang' => 25,
            'catatan' => ['Minimal 25 pax'],
            'slot' => 2,
            'harga_weekday' => 450000,
            'harga_weekend' => 500000,
            'harga_highseason' => 600000,
            'gambar' => ['images/akomodasi/cabin1/a.webp'],
        ]);
    }

    private function assertStrictCspHtmlResponse($response, string $path): string
    {
        $response->assertStatus(200);

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
        $this->assertNotEmpty($response->headers->get('Strict-Transport-Security'), "Missing HSTS on {$path}");
        $this->assertNull($response->headers->get('X-Powered-By'), "X-Powered-By must be stripped on {$path}");

        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl, "Missing no-store on {$path}");

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringNotContainsString("'unsafe-inline'", $csp, "CSP must not contain unsafe-inline on {$path}");
        $this->assertStringNotContainsString("'unsafe-eval'", $csp, "CSP must not contain unsafe-eval on {$path}");
        $this->assertDoesNotMatchRegularExpression('/(^|\s)(?:https|wss):\s*(;|$)/', $csp, "CSP must not contain wildcard schemes on {$path}");
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $this->assertStringContainsString("form-action 'self'", $csp);
        $this->assertStringContainsString("base-uri 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("media-src 'self'", $csp);
        $this->assertStringContainsString("manifest-src 'self'", $csp);

        $this->assertMatchesRegularExpression("/'nonce-([A-Za-z0-9+\/=]+)'/", $csp);
        preg_match("/'nonce-([A-Za-z0-9+\/=]+)'/", $csp, $m);
        $nonce = $m[1];

        $html = (string) $response->getContent();

        $this->assertDoesNotMatchRegularExpression('/<[a-z][^>]*\sstyle\s*=/i', $html, "Inline style attr leaked on {$path}");
        $this->assertDoesNotMatchRegularExpression('/<[a-z][^>]*\son[a-z]+\s*=/i', $html, "Inline on* handler leaked on {$path}");
        $this->assertDoesNotMatchRegularExpression('/\bjavascript\s*:/i', $html, "javascript: URL leaked on {$path}");

        foreach (['unpkg.com', 'code.iconify.design', 'cdn.jsdelivr.net', 'npmcdn.com', 'fonts.bunny.net', 'fonts.googleapis.com', 'placehold.co'] as $cdn) {
            $this->assertStringNotContainsString($cdn, $html, "Third-party CDN {$cdn} leaked on {$path}");
        }

        preg_match_all('/<style\b([^>]*)>/i', $html, $styleMatches);
        foreach ($styleMatches[1] as $attrs) {
            $this->assertStringContainsString('nonce="' . $nonce . '"', $attrs, "Style tag missing valid CSP nonce on {$path}");
        }

        preg_match_all('/<script\b([^>]*)>/i', $html, $scriptMatches);
        foreach ($scriptMatches[1] as $attrs) {
            if (stripos($attrs, 'application/ld+json') !== false) {
                continue;
            }
            if (stripos($attrs, 'src=') !== false) {
                continue;
            }
            $this->assertStringContainsString('nonce="' . $nonce . '"', $attrs, "Inline script missing valid CSP nonce on {$path}");
        }

        return $nonce;
    }

    public function test_public_and_auth_pages_emit_strict_csp_and_zero_unsafe_markup(): void
    {
        $paths = ['/', '/akomodasi', '/paket-corporate', '/admin/login', '/superadmin/login'];
        $seenNonces = [];

        foreach ($paths as $path) {
            $response = $this->get('https://localhost' . $path);
            $seenNonces[] = $this->assertStrictCspHtmlResponse($response, $path);
        }

        $this->assertGreaterThanOrEqual(4, count(array_unique($seenNonces)), 'CSP nonces should vary per request.');
    }

    public function test_authenticated_customer_booking_admin_and_superadmin_pages_enforce_strict_csp(): void
    {
        $customer = User::create([
            'name' => 'Pelanggan Uji',
            'email' => 'pelanggan.csp@example.test',
            'phone' => '081234567890',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'approved',
        ]);

        $admin = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin.csp@example.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $superadmin = User::create([
            'name' => 'Superadmin Uji',
            'email' => 'superadmin.csp@example.test',
            'password' => Hash::make('secret123'),
            'role' => 'superadmin',
            'status' => 'approved',
        ]);

        $checkin = now()->addDays(10)->format('Y-m-d');
        $checkout = now()->addDays(11)->format('Y-m-d');

        $booking = Booking::create([
            'no_pesanan' => 'LND-CSP-001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Pelanggan Uji',
            'pemesan_telp' => '081234567890',
            'pemesan_email' => 'pelanggan.csp@example.test',
            'nama_tamu' => 'Pelanggan Uji',
            'check_in_date' => $checkin,
            'check_out_date' => $checkout,
            'booked_dates' => [$checkin],
            'malam' => 1,
            'total' => 1150000,
            'metode_pembayaran' => 'Mandiri Virtual Account',
            'status' => 'pending',
        ]);

        $customerPaths = [
            '/pesanan',
            "/reservasi/overview/{$this->cabin->id}?malam=1&checkin={$checkin}",
            "/reservasi/metode-pembayaran/{$this->cabin->id}?booking_no={$booking->no_pesanan}",
            "/reservasi/konfirmasi?booking_no={$booking->no_pesanan}",
        ];
        foreach ($customerPaths as $path) {
            $res = $this->actingAs($customer)->get('https://localhost' . $path);
            $this->assertStrictCspHtmlResponse($res, $path);
        }

        foreach (['/admin/dashboard', '/admin/unit', '/admin/pesanan', '/admin/reschedule', '/admin/pelanggan', '/admin/corporate', '/admin/tanggal'] as $adminPath) {
            $res = $this->actingAs($admin, 'admin')->get('https://localhost' . $adminPath);
            $this->assertStrictCspHtmlResponse($res, $adminPath);
        }

        $saRes = $this->actingAs($superadmin)->get('https://localhost/superadmin/dashboard');
        $this->assertStrictCspHtmlResponse($saRes, '/superadmin/dashboard');
    }

    public function test_response_cookies_enforce_httponly_samesite_and_https_secure(): void
    {
        $response = $this->get('https://localhost/admin/login');
        $response->assertStatus(200);

        $cookies = $response->headers->getCookies();
        $this->assertNotEmpty($cookies);

        foreach ($cookies as $cookie) {
            $this->assertTrue($cookie->isHttpOnly(), "Cookie {$cookie->getName()} must set HttpOnly");
            $this->assertTrue($cookie->isSecure(), "Cookie {$cookie->getName()} must set Secure over HTTPS");
            $this->assertSame('lax', strtolower((string) $cookie->getSameSite()), "Cookie {$cookie->getName()} must set SameSite=Lax");
        }
    }

    public function test_debug_routes_removed_and_admin_routes_protected_with_empty_redirect_bodies(): void
    {
        foreach (['/debug-session-set', '/debug-session-get', '/debug-login', '/debug-check', '/clear-cache', '/debug-email', '/debug-wa-status'] as $removedPath) {
            $this->get($removedPath)->assertStatus(404);
        }

        foreach (['/admin/dashboard', '/admin/unit', '/admin/pesanan', '/admin/reschedule', '/admin/pelanggan', '/admin/corporate', '/admin/tanggal'] as $adminPath) {
            $res = $this->get($adminPath);
            $res->assertStatus(302);
            $this->assertSame('', (string) $res->getContent(), "Redirect response on {$adminPath} must have an empty body");
        }

        $this->getJson('/admin/api/notifications')->assertStatus(401);

        $customer = User::create([
            'name' => 'Pelanggan Biasa',
            'email' => 'customer@example.test',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'approved',
        ]);

        $this->actingAs($customer)->get('/admin/unit')->assertStatus(302);
    }

    public function test_non_admin_cannot_perform_admin_booking_status_transitions(): void
    {
        $customer = User::create([
            'name' => 'Tamu',
            'email' => 'tamu@example.test',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'approved',
        ]);

        $booking = Booking::create([
            'no_pesanan' => 'LND-SEC-001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Tamu',
            'pemesan_telp' => '081234567890',
            'pemesan_email' => 'tamu@example.test',
            'nama_tamu' => 'Tamu',
            'check_in_date' => now()->addDays(5)->format('Y-m-d'),
            'check_out_date' => now()->addDays(6)->format('Y-m-d'),
            'malam' => 1,
            'total' => 1150000,
            'metode_pembayaran' => 'Midtrans',
            'status' => 'pending',
        ]);

        foreach (['rescheduled', 'reschedule_rejected', 'refunded', 'refund_rejected'] as $adminOnlyStatus) {
            $res = $this->actingAs($customer)->postJson('/reservasi/update-status', [
                'no_pesanan' => $booking->no_pesanan,
                'status' => $adminOnlyStatus,
            ]);

            $res->assertStatus(403);
            $this->assertDatabaseHas('bookings', [
                'id' => $booking->id,
                'status' => 'pending',
            ]);
        }
    }

    public function test_expired_password_reset_token_is_rejected(): void
    {
        $rawToken = 'expired-test-reset-token';
        $user = User::create([
            'name' => 'Reset Tester',
            'email' => 'reset@example.test',
            'password' => Hash::make('old-password-123'),
            'role' => 'user',
            'status' => 'approved',
        ]);

        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make($rawToken),
            'created_at' => now()->subMinutes(61),
        ]);

        $response = $this->postJson('/reset-password', [
            'token' => $rawToken,
            'email' => $user->email,
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ]);

        $this->assertNotEquals(200, $response->getStatusCode());
        $user->refresh();
        $this->assertTrue(Hash::check('old-password-123', $user->password));
        $this->assertFalse(Hash::check('new-password-456', $user->password));
    }

    public function test_session_id_rotates_after_login_preventing_session_fixation(): void
    {
        User::create([
            'name' => 'Login Rotator',
            'email' => 'rotator@example.test',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'approved',
        ]);

        $this->get('/');
        $beforeLoginId = session()->getId();

        $this->postJson('/login', [
            'email' => 'rotator@example.test',
            'password' => 'secret123',
        ])->assertStatus(200);

        $this->assertNotSame($beforeLoginId, session()->getId());
    }

    public function test_google_oauth_redirect_rejects_external_open_redirect(): void
    {
        Socialite::shouldReceive('driver->redirect')
            ->times(3)
            ->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));

        $this->get('/auth/google?redirect=' . urlencode('https://evil.example/phish'));
        $this->assertSame('/', session('url.intended'));

        $this->get('/auth/google?redirect=' . urlencode('//evil.example/phish'));
        $this->assertSame('/', session('url.intended'));

        $this->get('/auth/google?redirect=' . urlencode('/akomodasi?jenis=Cabin'));
        $this->assertSame('/akomodasi?jenis=Cabin', session('url.intended'));
    }

    public function test_web_pages_emit_no_unix_timestamp_cache_busters_or_png_jpg_media_tags(): void
    {
        $customer = User::create([
            'name' => 'Pelanggan Media',
            'email' => 'media@example.test',
            'phone' => '081234567891',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'approved',
        ]);

        $checkin = now()->addDays(12)->format('Y-m-d');
        $checkout = now()->addDays(13)->format('Y-m-d');

        $booking = Booking::create([
            'no_pesanan' => 'LND-MEDIA-001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Pelanggan Media',
            'pemesan_telp' => '081234567891',
            'pemesan_email' => 'media@example.test',
            'nama_tamu' => 'Pelanggan Media',
            'check_in_date' => $checkin,
            'check_out_date' => $checkout,
            'booked_dates' => [$checkin],
            'malam' => 1,
            'total' => 1150000,
            'metode_pembayaran' => 'Mandiri Virtual Account',
            'status' => 'pending',
        ]);

        foreach (['/', '/akomodasi', '/akomodasi?jenis=Cabin', '/paket-corporate'] as $publicPath) {
            $res = $this->get('https://localhost' . $publicPath);
            $res->assertStatus(200);
            $html = (string) $res->getContent();
            $this->assertDoesNotMatchRegularExpression('/\?v=\d{10}\b/', $html, "Unix timestamp cache-buster leaked on {$publicPath}");
            $this->assertDoesNotMatchRegularExpression('/<img\b[^>]*\bsrc=["\'][^"\']*\.(?:png|jpe?g)(?:\?[^"\']*)?["\']/i', $html, "PNG/JPG <img> tag leaked on {$publicPath}");
            $this->assertDoesNotMatchRegularExpression('/<link\b[^>]*\brel=["\'][^"\']*icon[^"\']*["\'][^>]*\bhref=["\'][^"\']*\.(?:png|jpe?g)(?:\?[^"\']*)?["\']/i', $html, "PNG/JPG icon <link> leaked on {$publicPath}");
        }

        $authPaths = [
            '/pesanan',
            "/reservasi/metode-pembayaran/{$this->cabin->id}?booking_no={$booking->no_pesanan}",
            "/reservasi/konfirmasi?booking_no={$booking->no_pesanan}",
        ];
        foreach ($authPaths as $authPath) {
            $res = $this->actingAs($customer)->get('https://localhost' . $authPath);
            $res->assertStatus(200);
            $html = (string) $res->getContent();
            $this->assertDoesNotMatchRegularExpression('/\?v=\d{10}\b/', $html, "Unix timestamp cache-buster leaked on {$authPath}");
            $this->assertDoesNotMatchRegularExpression('/<img\b[^>]*\bsrc=["\'][^"\']*\.(?:png|jpe?g)(?:\?[^"\']*)?["\']/i', $html, "PNG/JPG <img> tag leaked on {$authPath}");
            $this->assertDoesNotMatchRegularExpression('/<link\b[^>]*\brel=["\'][^"\']*icon[^"\']*["\'][^>]*\bhref=["\'][^"\']*\.(?:png|jpe?g)(?:\?[^"\']*)?["\']/i', $html, "PNG/JPG icon <link> leaked on {$authPath}");
        }
    }

    public function test_akomodasi_filter_uses_opaque_attributes_and_allowlists_query_params(): void
    {
        $res = $this->get('https://localhost/akomodasi?jenis=Cabin');
        $res->assertStatus(200);

        $html = (string) $res->getContent();
        $this->assertStringNotContainsString('data-value="Cabin"', $html);
        $this->assertStringContainsString('data-jenis-key="opt-cabin"', $html);
        $this->assertStringContainsString('ALLOWED_JENIS_CANONICAL', $html);
        $this->assertStringContainsString('ALLOWED_JENIS_BY_KEY', $html);
    }

    public function test_trailing_slash_prefix_paths_and_stateless_sitemap_enforce_security_headers(): void
    {
        foreach (['/admin/', '/invoice/', '/payment/', '/superadmin/'] as $prefixSlash) {
            $res = $this->get('https://localhost' . $prefixSlash);
            $res->assertStatus(404);
            $this->assertFalse($res->isRedirection(), "{$prefixSlash} must not emit a redirect");
            $this->assertStringContainsString('no-store', (string) $res->headers->get('Cache-Control'));
            $csp = (string) $res->headers->get('Content-Security-Policy');
            $this->assertStringContainsString("frame-ancestors 'self'", $csp);
            $this->assertStringContainsString("form-action 'self'", $csp);
        }

        $sitemap = $this->get('https://localhost/sitemap.xml');
        $sitemap->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $sitemap->headers->get('Content-Type'));
        $this->assertEmpty($sitemap->headers->getCookies(), '/sitemap.xml must not emit session or CSRF cookies');
        $sitemapCsp = (string) $sitemap->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("frame-ancestors 'self'", $sitemapCsp);
        $this->assertStringContainsString("form-action 'self'", $sitemapCsp);
    }

    public function test_htaccess_and_reschedule_service_harden_redirects_robots_and_private_invoices(): void
    {
        foreach ([public_path('.htaccess'), base_path('deploy/hostinger-htaccess')] as $htaccessPath) {
            $content = (string) file_get_contents($htaccessPath);
            $this->assertStringNotContainsString('RewriteRule ^ %1 [L,R=301]', $content, "{$htaccessPath} must not strip trailing slashes with R=301");
            $this->assertStringContainsString('robots\\.txt', $content);
            $this->assertStringContainsString('no-store, no-cache, must-revalidate, private', $content);
            $this->assertStringContainsString('Content-Security-Policy', $content);
            $this->assertStringContainsString('RewriteRule ^(?:invoices|midtrans_flow_doc)(?:/|$) - [F,L,NC]', $content);
            $this->assertStringContainsString('RewriteRule (^|/)\\.(?!well-known/) - [F,L]', $content);
        }

        $rescheduleService = (string) file_get_contents(app_path('Services/BookingRescheduleService.php'));
        $this->assertStringNotContainsString("public_path('invoices')", $rescheduleService);
        $this->assertStringContainsString("storage_path('app/private/invoices')", $rescheduleService);
    }
}
