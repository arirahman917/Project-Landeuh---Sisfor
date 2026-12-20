<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\User;
use App\Services\WebPushService;
use App\Support\AdminPushSchema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MobileRevisionAndPushTest extends TestCase
{
    private User $admin;
    private User $guest;

    protected function setUp(): void
    {
        parent::setUp();

        AdminPushSchema::resetCache();

        Schema::dropIfExists('admin_push_subscriptions');
        Schema::dropIfExists('admin_push_keys');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('date_settings');
        Schema::dropIfExists('corporate_packages');
        Schema::dropIfExists('accommodations');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('role')->default('user');
            $table->string('status')->default('approved');
            $table->string('password')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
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
            $table->decimal('harga_weekday', 12, 2)->default(0);
            $table->decimal('harga_weekend', 12, 2)->default(0);
            $table->decimal('harga_highseason', 12, 2)->default(0);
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
            $table->unsignedBigInteger('accommodation_id')->nullable();
            $table->unsignedBigInteger('corporate_package_id')->nullable();
            $table->string('pemesan_nama')->nullable();
            $table->string('pemesan_telp')->nullable();
            $table->string('pemesan_email')->nullable();
            $table->string('nama_tamu')->nullable();
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->date('reschedule_check_in')->nullable();
            $table->date('reschedule_check_out')->nullable();
            $table->json('booked_dates')->nullable();
            $table->json('reschedule_dates')->nullable();
            $table->integer('malam')->default(1);
            $table->integer('tambahan_anak')->default(0);
            $table->integer('tambahan_dewasa')->default(0);
            $table->integer('jumlah_pax')->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->string('metode_pembayaran')->default('pending');
            $table->string('status')->default('pending');
            $table->string('midtrans_order_id')->nullable();
            $table->string('snap_token')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('payment_channel')->nullable();
            $table->text('payment_code')->nullable();
            $table->string('biller_code')->nullable();
            $table->string('bill_key')->nullable();
            $table->text('qr_url')->nullable();
            $table->text('deeplink_url')->nullable();
            $table->json('payment_payload')->nullable();
            $table->timestamp('payment_expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        $this->admin = User::create([
            'name' => 'Admin Mobile Test',
            'email' => 'admin-rev@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $this->guest = User::create([
            'name' => 'Tamu Test',
            'email' => 'tamu-rev@test.local',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status' => 'approved',
        ]);
    }

    public function test_admin_pages_use_modern_dropdowns_mobile_grids_and_pwa_manifest(): void
    {
        Accommodation::create([
            'judul' => 'Rumah Industrial 1',
            'jenis' => 'Rumah Industrial',
            'kasur' => 'Queen Bed',
            'merokok' => false,
            'fasilitas' => ['AC'],
            'makanan' => ['Air Mineral'],
            'max_orang' => 2,
            'catatan' => ['Dilarang merokok'],
            'slot' => 1,
            'harga_weekday' => 800000,
            'harga_weekend' => 1000000,
            'harga_highseason' => 1200000,
        ]);

        CorporatePackage::create([
            'judul' => 'Paket Corporate Glamping',
            'jenis' => 'Corporate Glamping',
            'jenis_akomodasi' => 'Glamping',
            'accommodation_ids' => [],
            'fasilitas' => ['Aula'],
            'makanan' => ['Snack'],
            'max_orang' => 150,
            'catatan' => [],
            'slot' => 3,
            'harga_weekday' => 400000,
            'harga_weekend' => 450000,
            'harga_highseason' => 500000,
        ]);

        // 1. Data Unit
        $unitRes = $this->actingAs($this->admin, 'admin')->get(route('admin.unit.index'));
        $unitRes->assertStatus(200);
        $unitRes->assertSee('manifest-admin.json', false);
        $unitRes->assertSee('data-modern-select', false);
        $unitRes->assertSee('id="filterJenisAdmin"', false);
        $unitRes->assertSee('id="sortSelect"', false);
        $unitRes->assertSee('id="tambah_jenis"', false);
        $unitRes->assertSee('id="edit_jenis"', false);
        $unitRes->assertSee('enableAdminPush', false);
        $unitRes->assertSee('sendTestAdminPush', false);

        // 2. Paket Corporate
        $corpRes = $this->actingAs($this->admin, 'admin')->get(route('admin.corporate.index'));
        $corpRes->assertStatus(200);
        $corpRes->assertSee('id="tambah_corp_max_orang"', false);
        $corpRes->assertSee('id="edit_corp_max_orang"', false);
        $corpRes->assertSee('id="tambah_corp_jenis"', false);
        $corpRes->assertSee('id="edit_corp_jenis"', false);
        $corpRes->assertSee('id="filterJenisCorpInput"', false);
        $corpRes->assertSee('id="sortCorpSelect"', false);

        // 3. Data Pesanan + Ajuan Reschedule + Pelanggan
        $pesananRes = $this->actingAs($this->admin, 'admin')->get(route('admin.pesanan.index'));
        $pesananRes->assertStatus(200);
        $pesananRes->assertSee('grid grid-cols-2 gap-2.5 sm:flex sm:items-center mb-5', false);
        $pesananRes->assertSee('data-display="Urutkan">Terbaru', false);
        $pesananRes->assertSee('id="filterBulanPesanan"', false);
        $pesananRes->assertSee('id="filterTahunPesanan"', false);

        $rescheduleRes = $this->actingAs($this->admin, 'admin')->get('/admin/reschedule');
        $rescheduleRes->assertStatus(200);
        $rescheduleRes->assertSee('grid grid-cols-2 gap-2.5 sm:flex sm:items-center mb-5', false);
        $rescheduleRes->assertSee('grid grid-cols-4 gap-1.5', false);

        $pelangganRes = $this->actingAs($this->admin, 'admin')->get(route('admin.pelanggan.index'));
        $pelangganRes->assertStatus(200);
        $pelangganRes->assertSee('id="filterBulanPelanggan"', false);
        $pelangganRes->assertSee('id="filterTahunPelanggan"', false);

        // Ensure zero native <select> tags remain in updated admin views/modals
        $updatedViews = [
            resource_path('views/admin/unit/index.blade.php'),
            resource_path('views/admin/unit/_modal-tambah.blade.php'),
            resource_path('views/admin/unit/_modal-edit.blade.php'),
            resource_path('views/admin/corporate/index.blade.php'),
            resource_path('views/admin/corporate/_modal-tambah.blade.php'),
            resource_path('views/admin/corporate/_modal-edit.blade.php'),
            resource_path('views/admin/pesanan/index.blade.php'),
            resource_path('views/admin/pelanggan/index.blade.php'),
        ];

        foreach ($updatedViews as $path) {
            $content = file_get_contents($path);
            $this->assertNotFalse($content);
            $this->assertDoesNotMatchRegularExpression('/<select\b/i', $content, "Native <select> found in {$path}");
        }

        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('manifest-admin.json'));
    }

    public function test_guest_payment_views_fix_permata_overlap_and_show_accommodation_title(): void
    {
        $unit = Accommodation::create([
            'judul' => 'Cabin Sungai 2',
            'jenis' => 'Cabin',
            'kasur' => 'Queen Bed',
            'merokok' => false,
            'fasilitas' => ['AC', 'Wi-Fi'],
            'makanan' => ['Kopi/Teh'],
            'max_orang' => 2,
            'catatan' => [],
            'slot' => 1,
            'harga_weekday' => 700000,
            'harga_weekend' => 900000,
            'harga_highseason' => 1100000,
        ]);

        $booking = Booking::create([
            'no_pesanan' => 'LVR-TEST-001',
            'accommodation_id' => $unit->id,
            'pemesan_nama' => 'Budi Santoso',
            'pemesan_telp' => '08123456789',
            'pemesan_email' => 'budi@example.com',
            'nama_tamu' => 'Budi Santoso',
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addDays(6)->toDateString(),
            'malam' => 1,
            'total' => 700000,
            'metode_pembayaran' => 'PermataBank Virtual Account',
            'status' => 'pending',
            'payment_expires_at' => now()->addMinutes(25),
        ]);

        // Payment method selection CSS allows label wrapping (no nowrap collision)
        $metodeView = file_get_contents(resource_path('views/reservasi/metode.blade.php'));
        $this->assertNotFalse($metodeView);
        $this->assertStringContainsString('.method-label-col label{display:block;', $metodeView);
        $this->assertStringContainsString('white-space:normal;word-break:break-word', $metodeView);

        // Permata & CIMB SVGs use single <text> with <tspan>
        $permataSvg = file_get_contents(public_path('images/partner-pembayaran/permata.svg'));
        $cimbSvg = file_get_contents(public_path('images/partner-pembayaran/cimb.svg'));
        $this->assertNotFalse($permataSvg);
        $this->assertNotFalse($cimbSvg);
        $this->assertSame(1, substr_count($permataSvg, '<text '));
        $this->assertStringContainsString('<tspan', $permataSvg);
        $this->assertSame(1, substr_count($cimbSvg, '<text '));
        $this->assertStringContainsString('<tspan', $cimbSvg);

        // Payment detail page renders accommodation title directly below Rincian Reservasi
        $vaRes = $this->actingAs($this->guest)->get('/payment/virtual-account?booking_no=' . $booking->no_pesanan);
        $vaRes->assertStatus(200);
        $vaRes->assertSee('Rincian Reservasi');
        $vaRes->assertSee('class="sb-accom-title" id="dynSidebarJudul">Cabin Sungai 2</div>', false);

        // Corporate booking detail page renders corporate package title
        $corp = CorporatePackage::create([
            'judul' => 'Paket Outbound Corporate A',
            'jenis' => 'Corporate Cabin',
            'jenis_akomodasi' => 'Cabin',
            'accommodation_ids' => [$unit->id],
            'max_orang' => 60,
            'slot' => 2,
        ]);

        $corpBooking = Booking::create([
            'no_pesanan' => 'LVR-CORP-002',
            'corporate_package_id' => $corp->id,
            'pemesan_nama' => 'PT Maju Jaya',
            'pemesan_telp' => '08198765432',
            'pemesan_email' => 'corp@example.com',
            'nama_tamu' => 'Tim Maju Jaya',
            'check_in_date' => now()->addDays(10)->toDateString(),
            'check_out_date' => now()->addDays(11)->toDateString(),
            'malam' => 1,
            'jumlah_pax' => 50,
            'total' => 20000000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'pending',
            'payment_expires_at' => now()->addMinutes(25),
        ]);

        $qrisRes = $this->actingAs($this->guest)->get('/payment/qris?booking_no=' . $corpBooking->no_pesanan);
        $qrisRes->assertStatus(200);
        $qrisRes->assertSee('class="sb-accom-title" id="dynSidebarJudul">Paket Outbound Corporate A</div>', false);
    }

    public function test_web_push_crypto_subscription_api_and_delivery(): void
    {
        $publicKey = WebPushService::getPublicKey();
        $this->assertNotNull($publicKey);
        $this->assertSame(65, strlen(WebPushService::base64UrlDecode($publicKey)));

        // Generate synthetic client EC P-256 subscription keys
        $cnf = dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'openssl.cnf';
        $opensslArgs = ['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC];
        if (is_file($cnf)) {
            $opensslArgs['config'] = $cnf;
        }
        $clientEc = openssl_pkey_new($opensslArgs);
        $this->assertNotFalse($clientEc);
        $clientDetails = openssl_pkey_get_details($clientEc);
        $clientPubRaw = "\x04"
            . str_pad($clientDetails['ec']['x'], 32, "\x00", STR_PAD_LEFT)
            . str_pad($clientDetails['ec']['y'], 32, "\x00", STR_PAD_LEFT);
        $clientPubB64 = WebPushService::base64UrlEncode($clientPubRaw);
        $clientAuthB64 = WebPushService::base64UrlEncode(random_bytes(16));

        // Verify aes128gcm payload header structure
        $encrypted = WebPushService::encryptAes128Gcm('{"title":"Tes","body":"Halo"}', $clientPubB64, $clientAuthB64);
        $this->assertNotNull($encrypted);
        $this->assertGreaterThan(86 + 16, strlen($encrypted));
        $this->assertSame(65, ord($encrypted[20]));
        $this->assertSame("\x04", $encrypted[21]);

        // Guard rejects unauthenticated and regular user requests
        $this->getJson('/admin/api/push/vapid-key')->assertStatus(401);
        $this->actingAs($this->guest)->postJson('/admin/api/push/subscribe', [
            'endpoint' => 'https://fcm.googleapis.com/fcm/send/blocked',
            'keys' => ['p256dh' => $clientPubB64, 'auth' => $clientAuthB64],
        ])->assertStatus(401);

        // Admin can fetch VAPID key and register device
        $this->actingAs($this->admin, 'admin')
            ->getJson('/admin/api/push/vapid-key')
            ->assertStatus(200)
            ->assertJsonPath('publicKey', $publicKey);

        $activeEndpoint = 'https://fcm.googleapis.com/fcm/send/active-device';
        $expiredEndpoint = 'https://fcm.googleapis.com/fcm/send/expired-device';

        $this->actingAs($this->admin, 'admin')
            ->postJson('/admin/api/push/subscribe', [
                'endpoint' => $activeEndpoint,
                'keys' => ['p256dh' => $clientPubB64, 'auth' => $clientAuthB64],
                'contentEncoding' => 'aes128gcm',
            ])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        WebPushService::saveSubscription($this->admin->id, [
            'endpoint' => $expiredEndpoint,
            'keys' => ['p256dh' => $clientPubB64, 'auth' => $clientAuthB64],
        ]);

        Http::fake([
            $activeEndpoint => Http::response('', 201),
            $expiredEndpoint => Http::response('Gone', 410),
        ]);

        $testRes = $this->actingAs($this->admin, 'admin')->postJson('/admin/api/push/test');
        $testRes->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('summary.sent', 1)
            ->assertJsonPath('summary.expired', 1)
            ->assertJsonPath('summary.total', 2);

        // Expired endpoint (HTTP 410) must be pruned automatically
        $this->assertSame(1, DB::table('admin_push_subscriptions')->count());
        $this->assertSame(
            1,
            DB::table('admin_push_subscriptions')->where('endpoint_hash', hash('sha256', $activeEndpoint))->count()
        );

        // Verify /api/notifications resolves CorporatePackage title properly
        $corp = CorporatePackage::create([
            'judul' => 'Paket Rapat Hutan',
            'jenis' => 'Corporate Cabin',
            'jenis_akomodasi' => 'Cabin',
            'max_orang' => 40,
            'slot' => 2,
        ]);

        Booking::create([
            'no_pesanan' => 'LVR-NOTIF-99',
            'corporate_package_id' => $corp->id,
            'pemesan_nama' => 'Siti Aminah',
            'pemesan_telp' => '08111111111',
            'pemesan_email' => 'siti@example.com',
            'nama_tamu' => 'Siti Aminah',
            'check_in_date' => now()->addDays(2)->toDateString(),
            'check_out_date' => now()->addDays(3)->toDateString(),
            'malam' => 1,
            'total' => 5000000,
            'status' => 'success',
        ]);

        $this->actingAs($this->admin, 'admin')
            ->getJson('/admin/api/notifications')
            ->assertStatus(200)
            ->assertJsonFragment([
                'desc' => 'Siti Aminah memesan Paket Rapat Hutan untuk 1 malam.',
            ]);
    }
}
