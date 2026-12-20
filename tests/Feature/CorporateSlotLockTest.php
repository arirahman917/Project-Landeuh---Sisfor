<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CorporateSlotLockTest extends TestCase
{
    private array $cabinUnitIds = [1, 4, 5, 6, 7, 8, 9, 10];
    private array $glampingUnitIds = [3, 12];

    protected function setUp(): void
    {
        parent::setUp();
        $this->createSchema();
        $this->seedInventory();
    }

    private function createSchema(): void
    {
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
            $table->string('midtrans_order_id')->nullable();
            $table->string('midtrans_transaction_id')->nullable();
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
            $table->integer('malam')->default(1);
            $table->integer('jumlah_pax')->nullable();
            $table->integer('tambahan_anak')->default(0);
            $table->integer('tambahan_dewasa')->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->string('metode_pembayaran')->default('pending');
            $table->longText('payment_payload')->nullable();
            $table->timestamp('payment_expired_at')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    private function seedInventory(): void
    {
        foreach ($this->cabinUnitIds as $idx => $id) {
            $unit = new Accommodation([
                'judul' => $idx === 0 ? 'Cabin 1' : "Cabin {$id}",
                'jenis' => 'Cabin',
                'kasur' => 'Queen Bed',
                'merokok' => false,
                'fasilitas' => ['WiFi'],
                'makanan' => ['Sarapan'],
                'max_orang' => 4,
                'catatan' => [],
                'slot' => 1,
                'harga_weekday' => 600000,
                'harga_weekend' => 700000,
                'harga_highseason' => 800000,
                'gambar' => 'images/akomodasi/cabin4/a.webp',
                'blocked_dates' => [],
            ]);
            $unit->id = $id;
            $unit->save();
        }

        $glampingVip = new Accommodation([
            'judul' => 'Glamping VIP',
            'jenis' => 'Glamping',
            'kasur' => 'Queen Bed',
            'merokok' => false,
            'fasilitas' => ['WiFi'],
            'makanan' => ['Sarapan'],
            'max_orang' => 4,
            'catatan' => [],
            'slot' => 7,
            'harga_weekday' => 750000,
            'harga_weekend' => 850000,
            'harga_highseason' => 950000,
            'gambar' => 'images/akomodasi/glamping_vip/a.webp',
            'blocked_dates' => [],
        ]);
        $glampingVip->id = 3;
        $glampingVip->save();

        $glampingReg = new Accommodation([
            'judul' => 'Glamping Reguler',
            'jenis' => 'Glamping',
            'kasur' => 'Queen Bed',
            'merokok' => false,
            'fasilitas' => ['WiFi'],
            'makanan' => ['Sarapan'],
            'max_orang' => 4,
            'catatan' => [],
            'slot' => 6,
            'harga_weekday' => 500000,
            'harga_weekend' => 600000,
            'harga_highseason' => 700000,
            'gambar' => 'images/akomodasi/glamping_reguler/a.webp',
            'blocked_dates' => [],
        ]);
        $glampingReg->id = 12;
        $glampingReg->save();

        // Ensure seeded 6 corporate packages align with Cabin & Glamping accommodation_ids
        $specs = [
            2 => ['judul' => 'Paket Fullboard Cabin', 'jenis' => 'Corporate Cabin', 'jenis_akomodasi' => 'Cabin', 'accommodation_ids' => $this->cabinUnitIds, 'harga' => 500000],
            4 => ['judul' => 'Paket Fullboard Cabin + Trekking Curug Leuwi Asih', 'jenis' => 'Corporate Cabin', 'jenis_akomodasi' => 'Cabin', 'accommodation_ids' => $this->cabinUnitIds, 'harga' => 550000],
            5 => ['judul' => 'Paket Fullboard Cabin + Offroad Jeep', 'jenis' => 'Corporate Cabin', 'jenis_akomodasi' => 'Cabin', 'accommodation_ids' => $this->cabinUnitIds, 'harga' => 750000],
            3 => ['judul' => 'Paket Fullboard Glamping', 'jenis' => 'Corporate Glamping', 'jenis_akomodasi' => 'Glamping', 'accommodation_ids' => $this->glampingUnitIds, 'harga' => 450000],
            6 => ['judul' => 'Paket Fullboard Glamping + Trekking Curug Leuwi Asih', 'jenis' => 'Corporate Glamping', 'jenis_akomodasi' => 'Glamping', 'accommodation_ids' => $this->glampingUnitIds, 'harga' => 500000],
            7 => ['judul' => 'Paket Fullboard Glamping + Offroad Jeep', 'jenis' => 'Corporate Glamping', 'jenis_akomodasi' => 'Glamping', 'accommodation_ids' => $this->glampingUnitIds, 'harga' => 700000],
        ];

        foreach ($specs as $id => $spec) {
            $pkg = new CorporatePackage([
                'judul' => $spec['judul'],
                'jenis' => $spec['jenis'],
                'jenis_akomodasi' => $spec['jenis_akomodasi'],
                'accommodation_ids' => $spec['accommodation_ids'],
                'fasilitas' => ['Fullboard'],
                'makanan' => ['3x Makan'],
                'max_orang' => 150,
                'catatan' => [],
                'slot' => $spec['jenis_akomodasi'] === 'Cabin' ? 8 : 13,
                'harga_weekday' => $spec['harga'],
                'harga_weekend' => $spec['harga'],
                'harga_highseason' => $spec['harga'],
                'gambar' => ['images/paket_corporate/a.webp'],
                'blocked_dates' => [],
            ]);
            $pkg->id = $id;
            $pkg->save();
        }
    }

    private function storeCorporateBooking(int $packageId, string $checkInYmd = '2026-12-08', string $email = 'user1@example.com')
    {
        return $this->postJson(route('reservasi.store'), [
            'corporate_package_id' => $packageId,
            'pemesan_nama' => 'User Pemesan',
            'pemesan_telp' => '+6281234567890',
            'pemesan_email' => $email,
            'nama_tamu' => 'Group Perusahaan',
            'check_in_date' => $checkInYmd,
            'malam' => 1,
            'jumlah_pax' => 25,
            'tambahan_anak' => 0,
            'tambahan_dewasa' => 0,
            'total' => 13750000,
            'metode_pembayaran' => 'pending',
        ]);
    }

    private function storeRegularBooking(int $accommodationId, string $checkInYmd = '2026-12-08', string $email = 'user2@example.com')
    {
        return $this->postJson(route('reservasi.store'), [
            'accommodation_id' => $accommodationId,
            'pemesan_nama' => 'Tamu Reguler',
            'pemesan_telp' => '+6281298765432',
            'pemesan_email' => $email,
            'nama_tamu' => 'Tamu Reguler',
            'check_in_date' => $checkInYmd,
            'malam' => 1,
            'tambahan_anak' => 0,
            'tambahan_dewasa' => 0,
            'total' => 600000,
            'metode_pembayaran' => 'pending',
        ]);
    }

    public function test_pending_cabin_corporate_booking_locks_sibling_packages_and_all_cabin_units(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');

        // User 1 books Paket Fullboard Cabin + Trekking Curug Leuwi Asih (ID 4) for 2026-12-08
        $res1 = $this->storeCorporateBooking(4, '2026-12-08', 'user1@example.com');
        $res1->assertStatus(200)->assertJsonPath('success', true);
        $bookingNo = $res1->json('booking.no_pesanan');
        $this->assertNotEmpty($bookingNo);
        $this->assertEquals('pending', Booking::where('no_pesanan', $bookingNo)->value('status'));

        // User 2 cannot book Paket Fullboard Cabin (ID 2), Paket Fullboard Cabin + Offroad Jeep (ID 5), or same ID 4
        $this->storeCorporateBooking(2, '2026-12-08', 'user2@example.com')->assertStatus(400);
        $this->storeCorporateBooking(5, '2026-12-08', 'user2@example.com')->assertStatus(400);
        $this->storeCorporateBooking(4, '2026-12-08', 'user2@example.com')->assertStatus(400);

        // User 2 also cannot book any individual Cabin unit on 2026-12-08
        foreach ($this->cabinUnitIds as $cabinId) {
            $this->storeRegularBooking($cabinId, '2026-12-08', 'user2@example.com')
                ->assertStatus(400);
        }

        // Overview shows remainingSlots === 0 for sibling corporate packages and individual Cabin units
        $this->get('/reservasi/overview/2?is_corporate=1&checkin=2026-12-08&malam=1&pax=25')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 0);
        $this->get('/reservasi/overview/5?is_corporate=1&checkin=2026-12-08&malam=1&pax=25')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 0);
        $this->get('/reservasi/overview/1?checkin=2026-12-08&malam=1')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 0);

        // Booked-dates API reflects 2026-12-08 lock on sibling packages and Cabin units
        $bookedPkg2 = $this->getJson('/reservasi/booked-dates/2?is_corporate=1')->assertStatus(200)->json('booked_dates');
        $this->assertContains('2026-12-08', $bookedPkg2);
        $bookedUnit1 = $this->getJson('/reservasi/booked-dates/1?is_corporate=0')->assertStatus(200)->json('booked_dates');
        $this->assertContains('2026-12-08', $bookedUnit1);

        // LandingController passes sibling corporate bookings to /paket-corporate and full occupancy to /akomodasi
        $corpPage = $this->get(route('akomodasi.corporate'))->assertStatus(200);
        $corpAccoms = $corpPage->viewData('accommodations');
        $pkg2 = $corpAccoms->firstWhere('id', 2);
        $pkg5 = $corpAccoms->firstWhere('id', 5);
        $this->assertCount(1, $pkg2->bookings);
        $this->assertCount(1, $pkg5->bookings);

        $akomodasiPage = $this->get(route('akomodasi.index'))->assertStatus(200);
        $unit1View = $akomodasiPage->viewData('accommodations')->firstWhere('id', 1);
        $this->assertGreaterThanOrEqual(1, $unit1View->bookings->count());

        // Checkout morning (2026-12-09) AND unrelated Glamping packages/units on 2026-12-08 remain available
        $this->storeCorporateBooking(2, '2026-12-09', 'user2@example.com')->assertStatus(200);
        $this->get('/reservasi/overview/3?checkin=2026-12-08&malam=1')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 7);
        $this->storeCorporateBooking(3, '2026-12-08', 'user2@example.com')->assertStatus(200);
        // Immediately after Glamping corporate booking succeeds, Glamping VIP on 2026-12-08 becomes locked
        $this->storeRegularBooking(3, '2026-12-08', 'user3@example.com')->assertStatus(400);

        Carbon::setTestNow();
    }

    public function test_pending_glamping_corporate_booking_locks_all_glamping_packages_and_units(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');

        // User 1 books Paket Fullboard Glamping + Offroad Jeep (ID 7) for 2026-12-12
        $this->storeCorporateBooking(7, '2026-12-12', 'glamping1@example.com')->assertStatus(200);

        // Sibling Glamping corporate packages and Glamping VIP / Reguler units are blocked on 2026-12-12
        $this->storeCorporateBooking(3, '2026-12-12', 'glamping2@example.com')->assertStatus(400);
        $this->storeCorporateBooking(6, '2026-12-12', 'glamping2@example.com')->assertStatus(400);
        $this->storeRegularBooking(3, '2026-12-12', 'glamping2@example.com')->assertStatus(400);
        $this->storeRegularBooking(12, '2026-12-12', 'glamping2@example.com')->assertStatus(400);

        // Cabin units & Cabin corporate packages stay available on 2026-12-12 while Glamping corporate is pending
        $this->storeRegularBooking(1, '2026-12-12', 'cabin@example.com')->assertStatus(200);

        // Entering overview on Paket Fullboard Cabin (ID 2) creates pending lock & excludes remaining 7 Cabin units
        $this->get('/reservasi/overview/2?is_corporate=1&checkin=2026-12-12&malam=1&pax=25')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 7);
        // After overview created pending on corporate ID 2, other Cabin units are also locked
        $this->storeRegularBooking(4, '2026-12-12', 'cabin2@example.com')->assertStatus(400);

        Carbon::setTestNow();
    }

    public function test_cancelling_or_expiring_pending_corporate_booking_unlocks_sibling_packages_and_units(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');

        // Step 1: Pending corporate booking locks siblings, then "Lihat Kamar Lain" sets failed -> unlocks immediately
        $res1 = $this->storeCorporateBooking(4, '2026-12-10', 'user1@example.com')->assertStatus(200);
        $no1 = $res1->json('booking.no_pesanan');

        $this->storeCorporateBooking(2, '2026-12-10', 'user2@example.com')->assertStatus(400);
        $this->storeRegularBooking(1, '2026-12-10', 'user2@example.com')->assertStatus(400);

        $this->postJson(route('reservasi.update-status'), [
            'no_pesanan' => $no1,
            'status' => 'failed',
        ])->assertStatus(200);

        $this->get('/reservasi/overview/2?is_corporate=1&checkin=2026-12-10&malam=1&pax=25')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 8);

        $res2 = $this->storeCorporateBooking(2, '2026-12-10', 'user2@example.com');
        $this->assertSame(200, $res2->status(), 'Line 365 failed: ' . $res2->getContent());
        $no2 = $res2->json('booking.no_pesanan');

        // Step 2: Advance past 30-minute expiration window and verify expiry transitions to failed and unlocks ID 5 + Cabin 1
        Carbon::setTestNow('2026-12-01 10:35:00');

        $check = $this->postJson(route('reservasi.check-payment-status'), [
            'no_pesanan' => $no2,
            'metode_pembayaran' => 'pending',
        ]);
        $this->assertSame(200, $check->status(), 'Line 374 failed: ' . $check->getContent());

        $this->assertEquals('failed', Booking::where('no_pesanan', $no2)->value('status'));

        $this->get('/reservasi/overview/5?is_corporate=1&checkin=2026-12-10&malam=1&pax=25')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 8);

        $res3 = $this->storeCorporateBooking(5, '2026-12-10', 'user3@example.com');
        $this->assertSame(200, $res3->status(), 'Line 382 failed: ' . $res3->getContent());

        Carbon::setTestNow();
    }

    public function test_full_regular_units_blocks_corporate_and_reschedule_endpoints_enforce_overlap(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');

        // Occupy all 8 Cabin unit slots on 2026-12-15 -> corporate packages on Cabin become blocked
        foreach ($this->cabinUnitIds as $cabinId) {
            Booking::create([
                'no_pesanan' => 'LDH-CABIN-' . $cabinId,
                'accommodation_id' => $cabinId,
                'corporate_package_id' => null,
                'pemesan_nama' => 'Guest ' . $cabinId,
                'pemesan_telp' => '+628111111111',
                'pemesan_email' => "guest{$cabinId}@example.com",
                'nama_tamu' => 'Guest ' . $cabinId,
                'check_in_date' => '2026-12-15',
                'check_out_date' => '2026-12-16',
                'malam' => 1,
                'jumlah_pax' => 2,
                'total' => 600000,
                'metode_pembayaran' => 'qris',
                'status' => 'success',
            ]);
        }

        $this->storeCorporateBooking(2, '2026-12-15', 'corp@example.com')->assertStatus(400);
        $this->get('/reservasi/overview/2?is_corporate=1&checkin=2026-12-15&malam=1&pax=25')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 0);

        // Corporate booking on 2026-12-18 blocks user reschedule and admin force-reschedule into 2026-12-18
        $this->storeCorporateBooking(4, '2026-12-18', 'lock18@example.com')->assertStatus(200);

        $otherCorpBooking = Booking::create([
            'no_pesanan' => 'LDH-CORP-RESCHED',
            'accommodation_id' => null,
            'corporate_package_id' => 5,
            'pemesan_nama' => 'Corporate Two',
            'pemesan_telp' => '+628122222222',
            'pemesan_email' => 'corp2@example.com',
            'nama_tamu' => 'Corporate Two',
            'check_in_date' => '2026-12-20',
            'check_out_date' => '2026-12-21',
            'malam' => 1,
            'jumlah_pax' => 25,
            'total' => 18750000,
            'metode_pembayaran' => 'qris',
            'status' => 'success',
        ]);

        $regularCabinBooking = Booking::create([
            'no_pesanan' => 'LDH-REG-RESCHED',
            'accommodation_id' => 1,
            'corporate_package_id' => null,
            'pemesan_nama' => 'Reg Resched',
            'pemesan_telp' => '+628133333333',
            'pemesan_email' => 'reg@example.com',
            'nama_tamu' => 'Reg Resched',
            'check_in_date' => '2026-12-22',
            'check_out_date' => '2026-12-23',
            'malam' => 1,
            'jumlah_pax' => 2,
            'total' => 600000,
            'metode_pembayaran' => 'qris',
            'status' => 'success',
        ]);

        // User reschedule to 2026-12-18 must fail for both sibling corporate and individual Cabin unit
        $this->postJson(route('reservasi.reschedule'), [
            'no_pesanan' => $otherCorpBooking->no_pesanan,
            'new_check_in' => '2026-12-18',
        ])->assertStatus(400)->assertJsonPath('success', false);

        $this->postJson(route('reservasi.reschedule'), [
            'no_pesanan' => $regularCabinBooking->no_pesanan,
            'new_check_in' => '2026-12-18',
        ])->assertStatus(400)->assertJsonPath('success', false);

        // Admin force-reschedule to 2026-12-18 must fail for sibling corporate and individual Cabin unit
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admintest@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $this->actingAs($admin, 'admin')
            ->postJson(route('admin.pesanan.force-reschedule'), [
                'booking_id' => $otherCorpBooking->id,
                'check_in_date' => '2026-12-18',
                'check_out_date' => '2026-12-19',
            ])->assertStatus(400)->assertJsonPath('success', false);

        $this->actingAs($admin, 'admin')
            ->postJson(route('admin.pesanan.force-reschedule'), [
                'booking_id' => $regularCabinBooking->id,
                'check_in_date' => '2026-12-18',
                'check_out_date' => '2026-12-19',
            ])->assertStatus(400)->assertJsonPath('success', false);

        Carbon::setTestNow();
    }

    public function test_entering_overview_immediately_locks_slots_for_both_corporate_and_regular(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');

        // 1. User 1 opens Overview on Paket Fullboard Cabin + Trekking Curug Leuwi Asih (ID 4) -> immediately pending!
        $corpOverview = $this->get('/reservasi/overview/4?is_corporate=1&checkin=2026-12-21&malam=1&pax=25')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 8)
            ->assertViewHas('isDraftSubmitted', false);

        $corpDraft = Booking::where('corporate_package_id', 4)->where('check_in_date', '2026-12-21')->firstOrFail();
        $this->assertSame('pending', $corpDraft->status);
        $this->assertSame(25, (int) $corpDraft->jumlah_pax);
        $corpOverview->assertSee($corpDraft->no_pesanan, false);

        // User 2 (fresh session) cannot enter Overview or store on sibling Cabin packages OR any Cabin unit
        $this->flushSession();
        $this->get('/reservasi/overview/2?is_corporate=1&checkin=2026-12-21&malam=1&pax=25')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 0)
            ->assertSee('id="overviewSlotAlert"', false);
        $this->storeCorporateBooking(2, '2026-12-21', 'user2@example.com')->assertStatus(400);
        $this->storeCorporateBooking(5, '2026-12-21', 'user2@example.com')->assertStatus(400);
        $this->storeRegularBooking(1, '2026-12-21', 'user2@example.com')->assertStatus(400);

        // Cancelling User 1's Overview draft immediately frees sibling corporate packages & Cabin units
        $this->postJson(route('reservasi.update-status'), [
            'no_pesanan' => $corpDraft->no_pesanan,
            'status' => 'failed',
        ])->assertStatus(200);

        $this->storeCorporateBooking(5, '2026-12-21', 'user2@example.com')->assertStatus(200);

        // 2. Entering Overview on Glamping corporate (ID 7) immediately locks Glamping packages & units
        $this->flushSession();
        $this->get('/reservasi/overview/7?is_corporate=1&checkin=2026-12-24&malam=1&pax=25')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 13);

        $this->flushSession();
        $this->storeCorporateBooking(3, '2026-12-24', 'glamp2@example.com')->assertStatus(400);
        $this->storeRegularBooking(3, '2026-12-24', 'glamp2@example.com')->assertStatus(400);
        $this->storeRegularBooking(12, '2026-12-24', 'glamp2@example.com')->assertStatus(400);

        // 3. Entering Overview on regular Cabin 1 immediately creates pending lock on Cabin 1 & blocks User 2
        $this->flushSession();
        $this->get('/reservasi/overview/1?checkin=2026-12-25&malam=1')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 1);

        $this->flushSession();
        $this->storeRegularBooking(1, '2026-12-25', 'user2@example.com')->assertStatus(400);

        Carbon::setTestNow();
    }

    public function test_realtime_availability_endpoint_reflects_overview_locks_and_unlocks_without_page_reload(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');

        $initialCorp = $this->getJson('/reservasi/realtime-availability?scope=corporate')->assertStatus(200);
        $initialVersion = $initialCorp->json('version');
        $this->assertEmpty($initialCorp->json('corporate.pkg_2.bookings'));

        // Passing the same version short-circuits cleanly with unchanged: true
        $this->getJson('/reservasi/realtime-availability?scope=corporate&v=' . $initialVersion)
            ->assertStatus(200)
            ->assertJson(['unchanged' => true, 'version' => $initialVersion]);

        $this->getJson('/reservasi/realtime-availability?scope=check&id=2&is_corporate=1&checkin=2026-12-28&malam=1')
            ->assertStatus(200)
            ->assertJson(['available' => true, 'remaining_slots' => 8]);

        // User 1 enters Overview on Paket Fullboard Cabin + Trekking Curug Leuwi Asih (ID 4)
        $this->get('/reservasi/overview/4?is_corporate=1&checkin=2026-12-28&malam=1&pax=25')->assertStatus(200);
        $draft = Booking::where('corporate_package_id', 4)->where('check_in_date', '2026-12-28')->firstOrFail();

        // Realtime endpoint immediately reflects lock on sibling packages & individual Cabin units
        $this->flushSession();
        $lockedCorp = $this->getJson('/reservasi/realtime-availability?scope=corporate')->assertStatus(200);
        $this->assertNotSame($initialVersion, $lockedCorp->json('version'));
        $this->assertCount(1, $lockedCorp->json('corporate.pkg_2.bookings'));
        $this->assertCount(1, $lockedCorp->json('corporate.pkg_5.bookings'));
        $this->assertEmpty($lockedCorp->json('corporate.pkg_3.bookings'));

        $lockedAkom = $this->getJson('/reservasi/realtime-availability?scope=akomodasi')->assertStatus(200);
        $this->assertNotEmpty($lockedAkom->json('accommodations.1.bookings'));
        $this->assertEmpty($lockedAkom->json('accommodations.3.bookings'));

        $this->getJson('/reservasi/realtime-availability?scope=check&id=2&is_corporate=1&checkin=2026-12-28&malam=1')
            ->assertStatus(200)
            ->assertJson(['available' => false, 'remaining_slots' => 0]);

        $this->getJson('/reservasi/realtime-availability?scope=check&id=1&is_corporate=0&checkin=2026-12-28&malam=1')
            ->assertStatus(200)
            ->assertJson(['available' => false, 'remaining_slots' => 0]);

        // Overview status poller sees active draft status = 'pending'
        $this->getJson('/reservasi/realtime-availability?scope=overview&id=4&is_corporate=1&checkin=2026-12-28&malam=1&booking_no=' . $draft->no_pesanan)
            ->assertStatus(200)
            ->assertJson(['available' => true, 'booking_status' => 'pending']);

        // Advance past 30-min timeout -> realtime endpoint auto-expires stale draft and unlocks immediately
        Carbon::setTestNow('2026-12-01 10:35:00');

        $this->getJson('/reservasi/realtime-availability?scope=check&id=2&is_corporate=1&checkin=2026-12-28&malam=1')
            ->assertStatus(200)
            ->assertJson(['available' => true, 'remaining_slots' => 8]);

        $this->assertSame('failed', $draft->fresh()->status);

        Carbon::setTestNow();
    }
}
