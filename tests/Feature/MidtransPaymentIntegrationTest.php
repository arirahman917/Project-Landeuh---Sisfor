<?php

namespace Tests\Feature;

use App\Mail\BookingSuccessMail;
use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Support\ReservationAvailability;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MidtransPaymentIntegrationTest extends TestCase
{
    private Accommodation $cabin;

    private CorporatePackage $corporatePackage;

    protected function setUp(): void
    {
        parent::setUp();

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
            $table->date('reschedule_check_in')->nullable();
            $table->date('reschedule_check_out')->nullable();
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

        $this->cabin = Accommodation::create([
            'judul' => 'Cabin 1',
            'jenis' => 'Cabin',
            'kasur' => 'Queen Bed',
            'merokok' => false,
            'fasilitas' => ['AC', 'WiFi'],
            'makanan' => ['Sarapan'],
            'max_orang' => 4,
            'catatan' => ['Check-in 14.00'],
            'slot' => 1,
            'harga_weekday' => 1150000,
            'harga_weekend' => 1350000,
            'harga_highseason' => 1650000,
            'gambar' => ['images/akomodasi/cabin1/a.webp'],
        ]);

        $this->corporatePackage = CorporatePackage::create([
            'judul' => 'Corporate Retreat A',
            'jenis' => 'Corporate Cabin',
            'jenis_akomodasi' => 'Cabin',
            'accommodation_ids' => [$this->cabin->id],
            'fasilitas' => ['Meeting Hall'],
            'makanan' => ['3x Makan'],
            'max_orang' => 20,
            'catatan' => ['Minimal 25 pax'],
            'slot' => 1,
            'harga_weekday' => 450000,
            'harga_weekend' => 500000,
            'harga_highseason' => 600000,
            'gambar' => ['images/akomodasi/cabin1/a.webp'],
        ]);
    }

    private function setProductionEnv(string $serverKey = 'Mid-server-PROD_TEST_KEY_123456', string $clientKey = 'Mid-client-PROD_CLIENT_123456'): void
    {
        config()->set('services.midtrans.is_production', true);
        config()->set('services.midtrans.server_key', $serverKey);
        config()->set('services.midtrans.client_key', $clientKey);
    }

    private function setSandboxEnv(string $serverKey = 'SB-Mid-server-SANDBOX_KEY_123', string $clientKey = 'SB-Mid-client-SANDBOX_CLIENT_123'): void
    {
        config()->set('services.midtrans.is_production', false);
        config()->set('services.midtrans.server_key', $serverKey);
        config()->set('services.midtrans.client_key', $clientKey);
    }

    private function createPendingBooking(float $total = 1350000): Booking
    {
        return Booking::create([
            'no_pesanan' => 'LDH-' . strtoupper(substr(md5((string) microtime(true) . rand()), 0, 8)),
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Budi Santoso',
            'pemesan_telp' => '081234567899',
            'pemesan_email' => 'budi@example.com',
            'nama_tamu' => 'Budi Santoso',
            'check_in_date' => '2026-12-18',
            'check_out_date' => '2026-12-19',
            'malam' => 1,
            'tambahan_anak' => 0,
            'tambahan_dewasa' => 0,
            'total' => $total,
            'metode_pembayaran' => 'pending',
            'payment_expired_at' => Carbon::now()->addMinutes(30),
            'status' => 'pending',
        ]);
    }

    public function test_store_computes_authoritative_total_and_ignores_tampered_client_total(): void
    {
        // 2026-12-17 (Thursday = weekday 1.150.000) + 2026-12-18 (Friday = weekend 1.350.000) = 2.500.000
        // + (1 anak * 75.000 * 2 malam = 150.000) + (1 dewasa * 100.000 * 2 malam = 200.000) = 2.850.000
        $res = $this->postJson('/reservasi/store', [
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Siti Aminah',
            'pemesan_telp' => '+62 812-3344-5566',
            'pemesan_email' => 'siti@example.com',
            'nama_tamu' => 'Siti Aminah',
            'check_in_date' => '2026-12-17',
            'malam' => 2,
            'tambahan_anak' => 1,
            'tambahan_dewasa' => 1,
            'total' => 'IDR 1.000',
            'metode_pembayaran' => 'pending',
        ]);

        $res->assertStatus(200)->assertJson(['success' => true]);

        $booking = Booking::where('pemesan_email', 'siti@example.com')->firstOrFail();
        $this->assertSame(2850000, (int) round((float) $booking->total));
        $this->assertSame('+6281233445566', $booking->pemesan_telp);
        $this->assertNotNull($booking->payment_expired_at);
    }

    public function test_production_rejects_sandbox_server_key_and_never_falls_back_to_sandbox(): void
    {
        $this->setProductionEnv('SB-Mid-server-WRONG_KEY', 'SB-Mid-client-WRONG');
        $booking = $this->createPendingBooking(1350000);

        Http::fake();

        $res = $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $booking->no_pesanan,
            'metode_pembayaran' => 'BCA Virtual Account',
        ]);

        $res->assertStatus(400)
            ->assertJson(['success' => false]);
        $this->assertStringContainsString('SB-Mid-', (string) $res->json('message'));
        Http::assertNothingSent();
    }

    public function test_production_bca_virtual_account_charges_core_api_with_real_credentials_and_nominal_and_reuses_payload(): void
    {
        $serverKey = 'Mid-server-LIVE_PROD_KEY_987';
        $this->setProductionEnv($serverKey, 'Mid-client-LIVE_CLIENT_987');
        $booking = $this->createPendingBooking(1350000);

        Http::fake([
            'https://api.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_id' => 'trx-bca-001',
                'order_id' => $booking->no_pesanan . '-1234',
                'payment_type' => 'bank_transfer',
                'transaction_status' => 'pending',
                'gross_amount' => '1350000.00',
                'va_numbers' => [
                    ['bank' => 'bca', 'va_number' => '8808123456789012'],
                ],
                'expiry_time' => Carbon::now()->addMinutes(30)->format('Y-m-d H:i:s'),
            ], 201),
        ]);

        $res = $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $booking->no_pesanan,
            'metode_pembayaran' => 'BCA Virtual Account',
        ]);

        $res->assertStatus(200)
            ->assertJson([
                'success' => true,
                'mode' => 'core_api',
                'environment' => 'production',
            ]);
        $this->assertStringContainsString('/payment/virtual-account', (string) $res->json('custom_redirect'));

        Http::assertSent(function ($request) use ($serverKey) {
            $expectedAuth = 'Basic ' . base64_encode($serverKey . ':');
            $data = $request->data();
            return $request->url() === 'https://api.midtrans.com/v2/charge'
                && $request->hasHeader('Authorization', $expectedAuth)
                && ($data['payment_type'] ?? null) === 'bank_transfer'
                && ($data['bank_transfer']['bank'] ?? null) === 'bca'
                && (int) ($data['transaction_details']['gross_amount'] ?? 0) === 1350000
                && ($data['custom_expiry']['unit'] ?? null) === 'minute'
                && (int) ($data['custom_expiry']['expiry_duration'] ?? 999) <= 30;
        });

        // Second request within active window reuses persisted Core API instructions without hitting Midtrans again
        $resReuse = $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $booking->no_pesanan,
            'metode_pembayaran' => 'BCA Virtual Account',
        ]);
        $resReuse->assertStatus(200)->assertJson(['success' => true, 'mode' => 'core_api']);
        Http::assertSentCount(1);

        // Render Virtual Account view and ensure real VA number & nominal appear without dummy Akbar data
        $viewRes = $this->get('/payment/virtual-account?booking_no=' . $booking->no_pesanan . '&va=BCA%20Virtual%20Account');
        $viewRes->assertStatus(200);
        $viewRes->assertSee('8808123456789012', false);
        $viewRes->assertSee('1.350.000', false);
        $viewRes->assertDontSee('756831007064407324', false);
        $viewRes->assertDontSee('23:59:59', false);
    }

    public function test_production_cimb_and_permata_va_and_only_active_methods_are_listed_on_ui(): void
    {
        $this->setProductionEnv('Mid-server-LIVE_KEY', 'Mid-client-LIVE_KEY');

        Http::fake([
            'https://api.midtrans.com/v2/charge' => function ($request) {
                $body = $request->data();
                if (($body['payment_type'] ?? null) === 'permata') {
                    return Http::response([
                        'status_code' => '201',
                        'transaction_id' => 'trx-permata-001',
                        'payment_type' => 'permata',
                        'transaction_status' => 'pending',
                        'permata_va_number' => '8778000111222333',
                        'expiry_time' => Carbon::now()->addMinutes(30)->format('Y-m-d H:i:s'),
                    ], 201);
                }

                return Http::response([
                    'status_code' => '201',
                    'transaction_id' => 'trx-cimb-001',
                    'payment_type' => 'bank_transfer',
                    'transaction_status' => 'pending',
                    'va_numbers' => [['bank' => 'cimb', 'va_number' => '5249000123456789']],
                    'expiry_time' => Carbon::now()->addMinutes(30)->format('Y-m-d H:i:s'),
                ], 201);
            },
        ]);

        // 1. CIMB Niaga VA
        $bCimb = $this->createPendingBooking(1350000);
        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $bCimb->no_pesanan,
            'metode_pembayaran' => 'CIMB Niaga Virtual Account',
        ])->assertStatus(200);
        $this->get('/payment/virtual-account?booking_no=' . $bCimb->no_pesanan . '&va=CIMB%20Niaga%20Virtual%20Account')
            ->assertStatus(200)
            ->assertSee('CIMB Niaga Virtual Account', false)
            ->assertSee('cimb.svg', false)
            ->assertSee('5249000123456789', false);

        // 2. PermataBank VA
        $bPermata = $this->createPendingBooking(1550000);
        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $bPermata->no_pesanan,
            'metode_pembayaran' => 'PermataBank Virtual Account',
        ])->assertStatus(200);
        $this->get('/payment/virtual-account?booking_no=' . $bPermata->no_pesanan . '&va=PermataBank%20Virtual%20Account')
            ->assertStatus(200)
            ->assertSee('PermataBank Virtual Account', false)
            ->assertSee('permata.svg', false)
            ->assertSee('8778000111222333', false)
            ->assertSee('1.550.000', false);

        // 3. Metode Pembayaran page shows ONLY the 8 active Midtrans methods
        $metodeView = $this->get('/reservasi/metode-pembayaran/' . $this->cabin->id . '?booking_no=' . $bPermata->no_pesanan);
        $metodeView->assertStatus(200);
        foreach (['Mandiri Virtual Account', 'BRI Virtual Account', 'BNI Virtual Account', 'BSI Virtual Account', 'CIMB Niaga Virtual Account', 'PermataBank Virtual Account', 'QRIS', 'GoPay'] as $active) {
            $metodeView->assertSee($active, false);
        }
        $metodeView->assertSee('Scan pakai e-Wallet / mbanking', false);
        $metodeHtml = $metodeView->getContent();
        $this->assertSame(1, preg_match('/id="logos-qris">(.*?)<\/div>/s', $metodeHtml, $qrisLogosMatch));
        $this->assertStringContainsString('qris.webp', $qrisLogosMatch[1]);
        $this->assertStringNotContainsString('gopay.webp', $qrisLogosMatch[1]);
        $this->assertStringNotContainsString('gopay.png', $qrisLogosMatch[1]);
        foreach (['BCA Virtual Account', 'Alfamart / Alfamidi', 'Indomaret', 'ShopeePay', 'Kartu Kredit / Debit', 'id="radio-atm"'] as $inactive) {
            $metodeView->assertDontSee($inactive, false);
        }

        // 4. Landing partner-pembayaran marquee shows ONLY active partners
        $marqueeHtml = view('landing.sections.partner-pembayaran')->render();
        foreach (['BSI', 'CIMB Niaga', 'QRIS', 'BNI', 'BRI', 'GoPay', 'Bank Mandiri', 'PermataBank'] as $partner) {
            $this->assertStringContainsString($partner, $marqueeHtml);
        }
        $this->assertStringNotContainsString('GoPay Dynamic QRIS', $marqueeHtml);
        foreach (['Alfamart', 'Indomaret', 'DANA', 'ShopeePay', 'OVO', 'Mastercard', 'ATM Bersama', 'LinkAja'] as $removedPartner) {
            $this->assertStringNotContainsString($removedPartner, $marqueeHtml);
        }
    }

    public function test_production_mandiri_va_renders_real_biller_code_and_bill_key(): void
    {
        $this->setProductionEnv('Mid-server-LIVE_KEY', 'Mid-client-LIVE_KEY');
        $bMandiri = $this->createPendingBooking(2150000);

        Http::fake([
            'https://api.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_id' => 'trx-mandiri-001',
                'payment_type' => 'echannel',
                'transaction_status' => 'pending',
                'biller_code' => '70012',
                'bill_key' => '998877665544',
                'expiry_time' => Carbon::now()->addMinutes(30)->format('Y-m-d H:i:s'),
            ], 201),
        ]);

        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $bMandiri->no_pesanan,
            'metode_pembayaran' => 'Mandiri Virtual Account',
        ])->assertStatus(200);

        $this->get('/payment/virtual-account?booking_no=' . $bMandiri->no_pesanan . '&va=Mandiri%20Virtual%20Account')
            ->assertStatus(200)
            ->assertSee('70012', false)
            ->assertSee('998877665544', false)
            ->assertSee('2.150.000', false);
    }

    public function test_production_atm_renders_real_va_number_and_nominal(): void
    {
        $this->setProductionEnv('Mid-server-LIVE_KEY', 'Mid-client-LIVE_KEY');
        $bAtm = $this->createPendingBooking(1150000);

        Http::fake([
            'https://api.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_id' => 'trx-atm-001',
                'payment_type' => 'bank_transfer',
                'transaction_status' => 'pending',
                'va_numbers' => [['bank' => 'bni', 'va_number' => '9881000222333444']],
                'expiry_time' => Carbon::now()->addMinutes(30)->format('Y-m-d H:i:s'),
            ], 201),
        ]);

        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $bAtm->no_pesanan,
            'metode_pembayaran' => 'ATM',
        ])->assertStatus(200);

        $this->get('/payment/atm?booking_no=' . $bAtm->no_pesanan)
            ->assertStatus(200)
            ->assertSee('9881000222333444', false)
            ->assertSee('1.150.000', false)
            ->assertDontSee('756831007064407324', false);
    }

    public function test_production_qris_renders_real_qr_and_proxies_download(): void
    {
        $this->setProductionEnv('Mid-server-LIVE_KEY', 'Mid-client-LIVE_KEY');
        $bQris = $this->createPendingBooking(1450000);

        Http::fake([
            'https://api.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_id' => 'trx-qris-001',
                'payment_type' => 'qris',
                'acquirer' => 'gopay',
                'transaction_status' => 'pending',
                'qr_string' => '000201010212REALQRISSTRING',
                'actions' => [
                    ['name' => 'generate-qr-code', 'method' => 'GET', 'url' => 'https://api.midtrans.com/v2/qris/trx-qris-001/qr-code'],
                ],
                'expiry_time' => Carbon::now()->addMinutes(30)->format('Y-m-d H:i:s'),
            ], 201),
            'https://api.midtrans.com/v2/qris/trx-qris-001/qr-code' => Http::response('PNG_BINARY_BYTES', 200, ['Content-Type' => 'image/png']),
        ]);

        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $bQris->no_pesanan,
            'metode_pembayaran' => 'QRIS',
        ])->assertStatus(200);

        $this->get('/payment/qris?booking_no=' . $bQris->no_pesanan)
            ->assertStatus(200)
            ->assertSee('https://api.midtrans.com/v2/qris/trx-qris-001/qr-code', false)
            ->assertSee('1.450.000', false)
            ->assertSee('Unduh QR Code', false)
            ->assertSee('Cara Bayar QRIS', false)
            ->assertSee('class="pay-email-caption"', false)
            ->assertDontSee('class="pay-alert-bar"', false)
            ->assertDontSee('OVY RESIYANA', false)
            ->assertDontSee('qris-code.png', false);

        $dl = $this->get(route('payment.qris.download', ['no_pesanan' => $bQris->no_pesanan]));
        $dl->assertStatus(200);
        $this->assertSame('PNG_BINARY_BYTES', $dl->getContent());
    }

    public function test_production_minimarket_renders_real_payment_code(): void
    {
        $this->setProductionEnv('Mid-server-LIVE_KEY', 'Mid-client-LIVE_KEY');
        $bMini = $this->createPendingBooking(1750000);

        Http::fake([
            'https://api.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_id' => 'trx-mini-001',
                'payment_type' => 'cstore',
                'store' => 'alfamart',
                'transaction_status' => 'pending',
                'payment_code' => '777888999000',
                'merchant_id' => 'G999111',
                'expiry_time' => Carbon::now()->addMinutes(30)->format('Y-m-d H:i:s'),
            ], 201),
        ]);

        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $bMini->no_pesanan,
            'metode_pembayaran' => 'Alfamart / Alfamidi',
        ])->assertStatus(200);

        $this->get('/payment/minimarket?booking_no=' . $bMini->no_pesanan . '&market=Alfamart%20%2F%20Alfamidi')
            ->assertStatus(200)
            ->assertSee('777888999000', false)
            ->assertSee('1.750.000', false)
            ->assertDontSee('111088294172', false);
    }

    public function test_production_gopay_uses_core_api_and_dana_uses_production_snap(): void
    {
        $this->setProductionEnv('Mid-server-LIVE_KEY', 'Mid-client-LIVE_KEY');
        $bGopay = $this->createPendingBooking(1350000);
        $bDana = $this->createPendingBooking(1350000);

        Http::fake([
            'https://api.midtrans.com/v2/charge' => function ($request) {
                $body = $request->data();
                if (($body['payment_type'] ?? null) === 'dana') {
                    return Http::response([
                        'status_code' => '400',
                        'status_message' => 'Channel DANA is Snap-only for this merchant account',
                    ], 400);
                }

                return Http::response([
                    'status_code' => '201',
                    'transaction_id' => 'trx-gopay-001',
                    'payment_type' => 'gopay',
                    'transaction_status' => 'pending',
                    'actions' => [
                        ['name' => 'generate-qr-code', 'method' => 'GET', 'url' => 'https://api.midtrans.com/v2/gopay/trx-gopay-001/qr-code'],
                        ['name' => 'deeplink-redirect', 'method' => 'GET', 'url' => 'https://simulator.example/gopay/deeplink'],
                    ],
                    'expiry_time' => Carbon::now()->addMinutes(30)->format('Y-m-d H:i:s'),
                ], 201);
            },
            'https://app.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'prod-snap-dana-token',
                'redirect_url' => 'https://app.midtrans.com/snap/v2/vtweb/prod-snap-dana-token',
            ], 201),
        ]);

        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $bGopay->no_pesanan,
            'metode_pembayaran' => 'GoPay',
        ])->assertStatus(200)->assertJson(['success' => true, 'mode' => 'core_api']);

        $this->get('/payment/e-wallet?booking_no=' . $bGopay->no_pesanan . '&wallet=GoPay')
            ->assertStatus(200)
            ->assertSee('https://api.midtrans.com/v2/gopay/trx-gopay-001/qr-code', false)
            ->assertSee('https://simulator.example/gopay/deeplink', false)
            ->assertSee('Cara Bayar GoPay', false)
            ->assertSee('1.350.000', false)
            ->assertDontSee('081234567890', false);

        $metodeMobileHtml = $this->get('/reservasi/metode-pembayaran/' . $this->cabin->id . '?booking_no=' . $bGopay->no_pesanan)
            ->assertStatus(200)
            ->getContent();
        $this->assertStringContainsString('isMobilePaymentClient()', $metodeMobileHtml);
        $this->assertStringContainsString('data.payment_data.deeplink_url', $metodeMobileHtml);
        $this->assertStringContainsString('gopayMode=deeplink', $metodeMobileHtml);

        // DANA uses Snap directly in Production
        $danaRes = $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $bDana->no_pesanan,
            'metode_pembayaran' => 'DANA',
        ]);
        $danaRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'mode' => 'snap',
                'snap_token' => 'prod-snap-dana-token',
                'environment' => 'production',
            ]);
    }

    public function test_production_credit_card_3ds_charge_and_metode_konfirmasi_views(): void
    {
        $this->setProductionEnv('Mid-server-LIVE_KEY', 'Mid-client-LIVE_KEY');
        $booking = $this->createPendingBooking(1350000);

        $metodeView = $this->get('/reservasi/metode-pembayaran/' . $this->cabin->id . '?booking_no=' . $booking->no_pesanan);
        $metodeView->assertStatus(200);
        $metodeView->assertDontSee('4811 1111 1111 1114', false);
        $metodeView->assertDontSee('23:59:59', false);
        $metodeView->assertSee('https://api.midtrans.com/v2/assets/js/midtrans-new-3ds.min.js', false);

        // Pending confirmation view includes resume payment & verify status actions
        $this->get('/reservasi/konfirmasi?booking_no=' . $booking->no_pesanan)
            ->assertStatus(200)
            ->assertSee('Lanjutkan Pembayaran', false)
            ->assertSee('Cek Status Pembayaran', false);

        Http::fake([
            'https://api.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_id' => 'trx-cc-001',
                'payment_type' => 'credit_card',
                'transaction_status' => 'pending',
                'redirect_url' => 'https://api.midtrans.com/v2/token/rba/3ds/test-redirect',
            ], 201),
        ]);

        $ccRes = $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $booking->no_pesanan,
            'metode_pembayaran' => 'Kartu Kredit / Debit',
            'card_token_id' => '481111-token-id-from-midtrans-3ds',
        ]);

        $ccRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'mode' => 'cc_3ds',
                'redirect_url' => 'https://api.midtrans.com/v2/token/rba/3ds/test-redirect',
                'environment' => 'production',
            ]);
    }

    public function test_production_corporate_booking_va_renders_corporate_details_and_nominal(): void
    {
        $this->setProductionEnv('Mid-server-LIVE_KEY', 'Mid-client-LIVE_KEY');

        // 2026-12-18 (Friday = weekend 500.000/pax) * 30 pax * 1 malam = 15.000.000
        $storeRes = $this->postJson('/reservasi/store', [
            'corporate_package_id' => $this->corporatePackage->id,
            'pemesan_nama' => 'PT Maju Bersama',
            'pemesan_telp' => '081234567800',
            'pemesan_email' => 'corp@example.com',
            'nama_tamu' => 'Tim HRD',
            'check_in_date' => '2026-12-18',
            'malam' => 1,
            'jumlah_pax' => 30,
            'total' => 'IDR 15.000.000',
            'metode_pembayaran' => 'pending',
        ]);
        $storeRes->assertStatus(200);
        $corpBooking = Booking::where('pemesan_email', 'corp@example.com')->firstOrFail();
        $this->assertSame(15000000, (int) round((float) $corpBooking->total));

        Http::fake([
            'https://api.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_id' => 'trx-corp-001',
                'payment_type' => 'bank_transfer',
                'transaction_status' => 'pending',
                'va_numbers' => [['bank' => 'bri', 'va_number' => '8888111122223333']],
                'expiry_time' => Carbon::now()->addMinutes(30)->format('Y-m-d H:i:s'),
            ], 201),
        ]);

        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $corpBooking->no_pesanan,
            'metode_pembayaran' => 'BRI Virtual Account',
        ])->assertStatus(200);

        $this->get('/payment/virtual-account?booking_no=' . $corpBooking->no_pesanan . '&va=BRI%20Virtual%20Account')
            ->assertStatus(200)
            ->assertSee('Corporate Retreat A (30 pax)', false)
            ->assertSee('8888111122223333', false)
            ->assertSee('15.000.000', false);
    }

    public function test_webhook_verifies_sha512_signature_amount_and_prevents_client_spoofing(): void
    {
        Mail::fake();
        $serverKey = 'Mid-server-WEBHOOK_TEST_KEY';
        $this->setProductionEnv($serverKey, 'Mid-client-WEBHOOK_TEST');
        $booking = $this->createPendingBooking(1350000);
        $midtransOrderId = $booking->no_pesanan . '-123456';
        $booking->update(['midtrans_order_id' => $midtransOrderId]);

        Http::fake([
            'https://api.midtrans.com/v2/' . $midtransOrderId . '/status' => Http::response([
                'status_code' => '201',
                'order_id' => $midtransOrderId,
                'transaction_status' => 'pending',
                'gross_amount' => '1350000.00',
            ], 200),
            'https://api.fonnte.com/*' => Http::response(['status' => true], 200),
        ]);

        // Browser GET check returns active 200 status instead of confusing 405 stack trace
        $this->getJson('/api/midtrans/notification')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'active',
                'supported_method' => 'POST',
            ]);

        // Midtrans Dashboard "Test notification URL" synthetic ping returns 200 OK safely without touching DB
        $testNotifId = 'payment_notif_test_M337951180_001';
        $this->postJson('/api/midtrans/notification', [
            'order_id' => $testNotifId,
            'status_code' => '200',
            'gross_amount' => '10000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'any-dashboard-test-signature',
        ])->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSame('pending', $booking->fresh()->status);

        // Separate MIDTRANS_SIGNATURE_KEY (Signature Secret Key) is accepted when configured
        config()->set('services.midtrans.signature_key', 'Mid-sig-SEPARATE_SECRET');
        $sepSig = hash('sha512', $testNotifId . '200' . '10000.00' . 'Mid-sig-SEPARATE_SECRET');
        $this->postJson('/api/midtrans/notification', [
            'order_id' => $testNotifId,
            'status_code' => '200',
            'gross_amount' => '10000.00',
            'transaction_status' => 'settlement',
            'signature_key' => $sepSig,
        ])->assertStatus(200)->assertJson(['success' => true, 'signature_valid' => true]);
        config()->set('services.midtrans.signature_key', null);

        // Unknown real-looking order_id still returns 404
        $unknownId = 'LDH-UNKNOWN-999';
        $unknownSig = hash('sha512', $unknownId . '200' . '10000.00' . $serverKey);
        $this->postJson('/api/midtrans/notification', [
            'order_id' => $unknownId,
            'status_code' => '200',
            'gross_amount' => '10000.00',
            'transaction_status' => 'settlement',
            'signature_key' => $unknownSig,
        ])->assertStatus(404);

        // Non-admin client trying to force status=success without Midtrans settlement is blocked
        $this->postJson('/reservasi/update-status', [
            'no_pesanan' => $booking->no_pesanan,
            'status' => 'success',
        ])->assertStatus(402);
        $this->assertSame('pending', $booking->fresh()->status);

        // Invalid signature webhook rejected with 403
        $this->postJson('/api/midtrans/notification', [
            'order_id' => $midtransOrderId,
            'status_code' => '200',
            'gross_amount' => '1350000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'tampered-signature',
        ])->assertStatus(403);
        $this->assertSame('pending', $booking->fresh()->status);

        // Gross amount mismatch webhook rejected with 400
        $wrongGross = '1000.00';
        $badAmountSig = hash('sha512', $midtransOrderId . '200' . $wrongGross . $serverKey);
        $this->postJson('/api/midtrans/notification', [
            'order_id' => $midtransOrderId,
            'status_code' => '200',
            'gross_amount' => $wrongGross,
            'transaction_status' => 'settlement',
            'signature_key' => $badAmountSig,
        ])->assertStatus(400);
        $this->assertSame('pending', $booking->fresh()->status);

        // Valid webhook settlement succeeds and dispatches notifications exactly once
        $validGross = '1350000.00';
        $validSig = hash('sha512', $midtransOrderId . '200' . $validGross . $serverKey);
        $this->postJson('/api/midtrans/notification', [
            'order_id' => $midtransOrderId,
            'transaction_id' => 'trx-settled-999',
            'status_code' => '200',
            'gross_amount' => $validGross,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'signature_key' => $validSig,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $booking->refresh();
        $this->assertSame('success', $booking->status);
        $this->assertSame('trx-settled-999', $booking->midtrans_transaction_id);
        Mail::assertSent(BookingSuccessMail::class, 1);

        // Duplicate notification must be idempotent and never resend email
        $this->postJson('/api/midtrans/notification', [
            'order_id' => $midtransOrderId,
            'transaction_id' => 'trx-settled-999',
            'status_code' => '200',
            'gross_amount' => $validGross,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'signature_key' => $validSig,
        ])->assertStatus(200);
        Mail::assertSent(BookingSuccessMail::class, 1);

        // Polling check-payment-status returns settled immediately
        $this->postJson('/reservasi/check-payment-status', [
            'no_pesanan' => $booking->no_pesanan,
        ])->assertStatus(200)->assertJson(['success' => true, 'status' => 'success']);
    }

    public function test_sandbox_mode_continues_using_snap_simulator(): void
    {
        $this->setSandboxEnv('SB-Mid-server-SANDBOX_KEY', 'SB-Mid-client-SANDBOX_CLIENT');
        $booking = $this->createPendingBooking(1350000);

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'sandbox-snap-token-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-snap-token-123',
            ], 201),
        ]);

        $res = $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $booking->no_pesanan,
            'metode_pembayaran' => 'BCA Virtual Account',
        ]);

        $res->assertStatus(200)
            ->assertJson([
                'success' => true,
                'mode' => 'snap',
                'snap_token' => 'sandbox-snap-token-123',
                'environment' => 'sandbox',
            ]);
        $this->assertNull($res->json('custom_redirect'));
    }

    public function test_production_snap_fallback_renders_inline_snap_embed_without_manual_buttons(): void
    {
        $this->setProductionEnv('Mid-server-LIVE_KEY', 'Mid-client-LIVE_KEY');

        Http::fake([
            'https://api.midtrans.com/v2/charge' => Http::response([
                'status_code' => '402',
                'status_message' => 'Payment channel is not activated.',
            ], 402),
            'https://app.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-inline-token-999',
                'redirect_url' => 'https://app.midtrans.com/snap/v2/vtweb/snap-inline-token-999',
            ], 201),
        ]);

        // 1. QRIS Snap Embed
        $bQris = $this->createPendingBooking(1350000);
        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $bQris->no_pesanan,
            'metode_pembayaran' => 'QRIS',
        ])->assertStatus(200)->assertJson([
            'success' => true,
            'mode' => 'snap',
            'snap_token' => 'snap-inline-token-999',
        ]);

        $this->get('/payment/qris?booking_no=' . $bQris->no_pesanan)
            ->assertStatus(200)
            ->assertSee('id="midtrans-snap-embed"', false)
            ->assertSee('window.snap.embed', false)
            ->assertSee('snap-inline-token-999', false)
            ->assertSee('class="pay-email-caption"', false)
            ->assertSee('background:#c0392b', false)
            ->assertDontSee('class="pay-alert-bar"', false)
            ->assertDontSee('Cara Bayar QRIS', false)
            ->assertDontSee('OVY RESIYANA', false)
            ->assertDontSee('Tampilkan QRIS via Midtrans', false);

        // 2. Mandiri Virtual Account Snap Embed
        $bMandiri = $this->createPendingBooking(1350000);
        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $bMandiri->no_pesanan,
            'metode_pembayaran' => 'Mandiri Virtual Account',
        ])->assertStatus(200)->assertJson([
            'success' => true,
            'mode' => 'snap',
        ]);

        $this->get('/payment/virtual-account?booking_no=' . $bMandiri->no_pesanan . '&va=Mandiri%20Virtual%20Account')
            ->assertStatus(200)
            ->assertSee('id="midtrans-snap-embed"', false)
            ->assertSee('window.snap.embed', false)
            ->assertDontSee('Bagaimana Cara Transfer', false)
            ->assertDontSee('Tampilkan Nomor', false);
    }

    public function test_midtrans_amount_limits_disable_exceeded_methods_in_ui_and_reject_backend_422(): void
    {
        $this->setProductionEnv('Mid-server-LIVE_KEY', 'Mid-client-LIVE_KEY');

        Http::fake([
            'https://api.midtrans.com/v2/charge' => Http::response([
                'status_code' => '402',
                'status_message' => 'Payment channel is not activated.',
            ], 402),
            'https://app.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-300m-bni-token',
                'redirect_url' => 'https://app.midtrans.com/snap/v2/vtweb/snap-300m-bni-token',
            ], 201),
        ]);

        // 1. Rp 15.000.000 -> exceeds QRIS (max 10M), fits GoPay (max 20M w/ unverified note) & all VAs
        $b15m = $this->createPendingBooking(15000000);
        $html15m = $this->get('/reservasi/metode-pembayaran/' . $this->cabin->id . '?booking_no=' . $b15m->no_pesanan)
            ->assertStatus(200)
            ->getContent();

        $this->assertMatchesRegularExpression('/id="radio-qris"[^>]*disabled/s', $html15m);
        $this->assertStringContainsString('Maksimal transaksi IDR 10.000.000', $html15m);
        $this->assertDoesNotMatchRegularExpression('/id="radio-gopay"[^>]*disabled/s', $html15m);
        $this->assertStringContainsString('Maks. IDR 2.000.000 (non-GoPay Plus)', $html15m);
        $this->assertDoesNotMatchRegularExpression('/id="radio-mandiri-virtual-account"[^>]*disabled/s', $html15m);

        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $b15m->no_pesanan,
            'metode_pembayaran' => 'QRIS',
        ])->assertStatus(422)->assertJson(['success' => false]);
        Http::assertNothingSent();

        // 2. Rp 25.000.000 -> exceeds QRIS (10M) & GoPay (20M), fits CIMB (250M) & other VAs
        $b25m = $this->createPendingBooking(25000000);
        $html25m = $this->get('/reservasi/metode-pembayaran/' . $this->cabin->id . '?booking_no=' . $b25m->no_pesanan)
            ->assertStatus(200)
            ->getContent();

        $this->assertMatchesRegularExpression('/id="radio-qris"[^>]*disabled/s', $html25m);
        $this->assertMatchesRegularExpression('/id="radio-gopay"[^>]*disabled/s', $html25m);
        $this->assertStringContainsString('Maksimal transaksi IDR 20.000.000', $html25m);
        $this->assertDoesNotMatchRegularExpression('/id="radio-cimb-niaga-virtual-account"[^>]*disabled/s', $html25m);

        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $b25m->no_pesanan,
            'metode_pembayaran' => 'GoPay',
        ])->assertStatus(422)->assertJson(['success' => false]);
        Http::assertNothingSent();

        // 3. Rp 300.000.000 -> exceeds QRIS, GoPay, CIMB Niaga (max 250M), while Mandiri/BRI/BNI/BSI/PermataBank stay enabled
        $b300m = $this->createPendingBooking(300000000);
        $html300m = $this->get('/reservasi/metode-pembayaran/' . $this->cabin->id . '?booking_no=' . $b300m->no_pesanan)
            ->assertStatus(200)
            ->getContent();

        $this->assertMatchesRegularExpression('/id="radio-cimb-niaga-virtual-account"[^>]*disabled/s', $html300m);
        $this->assertStringContainsString('Maksimal transaksi IDR 250.000.000', $html300m);
        foreach ([
            'radio-mandiri-virtual-account',
            'radio-bri-virtual-account',
            'radio-bni-virtual-account',
            'radio-bsi-virtual-account',
            'radio-permatabank-virtual-account',
        ] as $enabledId) {
            $this->assertDoesNotMatchRegularExpression('/id="' . $enabledId . '"[^>]*disabled/s', $html300m);
        }

        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $b300m->no_pesanan,
            'metode_pembayaran' => 'CIMB Niaga Virtual Account',
        ])->assertStatus(422)->assertJson(['success' => false]);
        Http::assertNothingSent();

        // 4. Rp 500 -> below BSI minimum (Rp 1.000)
        $b500 = $this->createPendingBooking(500);
        $html500 = $this->get('/reservasi/metode-pembayaran/' . $this->cabin->id . '?booking_no=' . $b500->no_pesanan)
            ->assertStatus(200)
            ->getContent();
        $this->assertMatchesRegularExpression('/id="radio-bsi-virtual-account"[^>]*disabled/s', $html500);
        $this->assertStringContainsString('Minimal transaksi IDR 1.000', $html500);

        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $b500->no_pesanan,
            'metode_pembayaran' => 'BSI Virtual Account',
        ])->assertStatus(422)->assertJson(['success' => false]);
        Http::assertNothingSent();

        // 5. Valid nominal within limit for BNI VA proceeds to Midtrans normally
        $this->postJson('/reservasi/get-snap-token', [
            'no_pesanan' => $b300m->no_pesanan,
            'metode_pembayaran' => 'BNI Virtual Account',
        ])->assertStatus(200)->assertJson(['success' => true, 'snap_token' => 'snap-300m-bni-token']);
    }

    public function test_method_selection_has_no_countdown_and_30_minute_timer_starts_at_payment_detail(): void
    {
        $startAt = Carbon::create(2026, 12, 10, 10, 0, 0, config('app.timezone'));
        Carbon::setTestNow($startAt);

        try {
            $this->setProductionEnv();

            Http::fake([
                'https://api.midtrans.com/v2/charge' => Http::sequence()
                    ->push([
                        'status_code' => '201',
                        'transaction_id' => 'trx-qris-start',
                        'order_id' => 'ORDER-QRIS-START',
                        'transaction_status' => 'pending',
                        'payment_type' => 'qris',
                        'gross_amount' => '1350000.00',
                        'expiry_time' => $startAt->copy()->addMinutes(35)->format('Y-m-d H:i:s'),
                        'actions' => [
                            ['name' => 'generate-qr-code', 'url' => 'https://api.midtrans.com/v2/qris/qr-start/qr-code'],
                        ],
                    ], 200)
                    ->push([
                        'status_code' => '201',
                        'transaction_id' => 'trx-bni-switch',
                        'order_id' => 'ORDER-BNI-SWITCH',
                        'transaction_status' => 'pending',
                        'payment_type' => 'bank_transfer',
                        'gross_amount' => '1350000.00',
                        'expiry_time' => $startAt->copy()->addMinutes(35)->format('Y-m-d H:i:s'),
                        'va_numbers' => [
                            ['bank' => 'bni', 'va_number' => '988123456789'],
                        ],
                    ], 200),
            ]);

            $activeBooking = $this->createPendingBooking(1350000);
            $abandonedDraft = $this->createPendingBooking(1350000);

            // Spend 5 minutes before choosing a payment method on /reservasi/metode-pembayaran
            Carbon::setTestNow($startAt->copy()->addMinutes(5));

            $metodeRes = $this->get('/reservasi/metode-pembayaran/' . $this->cabin->id . '?booking_no=' . $activeBooking->no_pesanan);
            $metodeRes->assertStatus(200);
            $metodeRes->assertDontSee('id="countdownTimer"', false);
            $metodeRes->assertDontSee('pay-timer-bar', false);
            $metodeRes->assertDontSee('timeoutModal', false);
            $metodeRes->assertDontSee('Selesaikan pembayaran dalam', false);

            // Selecting QRIS starts a fresh 30-minute window from 10:05 -> 10:35
            $this->postJson('/reservasi/get-snap-token', [
                'no_pesanan' => $activeBooking->no_pesanan,
                'metode_pembayaran' => 'QRIS',
            ])->assertStatus(200)->assertJson(['success' => true]);

            $activeBooking->refresh();
            $this->assertNotNull($activeBooking->payment_expired_at);
            $this->assertSame(
                $startAt->copy()->addMinutes(35)->toDateTimeString(),
                $activeBooking->payment_expired_at->toDateTimeString()
            );

            // Payment detail page displays the red countdown starting at 00:30:00
            $qrisRes = $this->get('/payment/qris?booking_no=' . $activeBooking->no_pesanan);
            $qrisRes->assertStatus(200);
            $qrisRes->assertSee('id="countdownTimer"', false);
            $qrisRes->assertSee('00:30:00');

            // At T+31m (10:31): created_at + 30m has passed, so abandoned draft expires,
            // while active booking still has 4 minutes remaining (until 10:35).
            Carbon::setTestNow($startAt->copy()->addMinutes(31));
            $expiredCount = ReservationAvailability::expireStalePendingBookings();
            $this->assertSame(1, $expiredCount);
            $this->assertSame('failed', $abandonedDraft->fresh()->status);
            $this->assertSame('pending', $activeBooking->fresh()->status);

            $qrisResAfter = $this->get('/payment/qris?booking_no=' . $activeBooking->no_pesanan);
            $qrisResAfter->assertStatus(200);
            $qrisResAfter->assertSee('00:04:00');

            // Switching payment methods must keep the started 10:35 deadline instead of resetting to 30 minutes
            $this->postJson('/reservasi/get-snap-token', [
                'no_pesanan' => $activeBooking->no_pesanan,
                'metode_pembayaran' => 'BNI Virtual Account',
            ])->assertStatus(200)->assertJson(['success' => true]);

            $activeBooking->refresh();
            $this->assertSame(
                $startAt->copy()->addMinutes(35)->toDateTimeString(),
                $activeBooking->payment_expired_at->toDateTimeString()
            );

            Http::assertSent(function ($request) {
                if (!str_contains($request->url(), '/v2/charge')) {
                    return false;
                }
                $data = $request->data();
                $duration = $data['custom_expiry']['expiry_duration'] ?? null;
                return ($data['payment_type'] ?? null) === 'bank_transfer' && $duration === 4;
            });

            // Once 10:35 passes, active booking expires properly
            Carbon::setTestNow($startAt->copy()->addMinutes(35)->addSeconds(5));
            $this->assertSame(1, ReservationAvailability::expireStalePendingBookings());
            $this->assertSame('failed', $activeBooking->fresh()->status);
        } finally {
            Carbon::setTestNow();
        }
    }
}
