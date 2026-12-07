<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\User;
use App\Support\BookingPaymentSchema;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminBookingDeduplicationTest extends TestCase
{
    private User $admin;

    /** @var Accommodation[] */
    private array $cabinUnits = [];
    private Accommodation $glampingVip;
    private Accommodation $glampingReguler;
    private Accommodation $rumahIndustrial;

    /** @var CorporatePackage[] */
    private array $cabinPackages = [];

    /** @var CorporatePackage[] */
    private array $glampingPackages = [];

    protected function setUp(): void
    {
        parent::setUp();
        BookingPaymentSchema::resetCheck();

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
            $table->string('kasur')->default('');
            $table->boolean('merokok')->default(false);
            $table->json('fasilitas')->nullable();
            $table->json('makanan')->nullable();
            $table->integer('max_orang')->default(4);
            $table->json('catatan')->nullable();
            $table->integer('slot')->default(1);
            $table->decimal('harga_weekday', 12, 2)->default(500000);
            $table->decimal('harga_weekend', 12, 2)->default(600000);
            $table->decimal('harga_highseason', 12, 2)->default(700000);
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
            $table->integer('max_orang')->default(150);
            $table->json('catatan')->nullable();
            $table->integer('slot')->default(1);
            $table->decimal('harga_weekday', 12, 2)->default(500000);
            $table->decimal('harga_weekend', 12, 2)->default(500000);
            $table->decimal('harga_highseason', 12, 2)->default(500000);
            $table->json('gambar')->nullable();
            $table->json('blocked_dates')->nullable();
            $table->timestamps();
        });

        Schema::create('date_settings', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('name')->nullable();
            $table->text('dates')->nullable();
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
            $table->json('booked_dates')->nullable();
            $table->date('reschedule_check_in')->nullable();
            $table->date('reschedule_check_out')->nullable();
            $table->json('reschedule_dates')->nullable();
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

        $this->admin = User::create([
            'name' => 'Syabib Admin',
            'email' => 'admin@landeuh.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        // Seed 8 Cabin units (slot 1 each), Glamping VIP (slot 7), Glamping Reguler (slot 6), Rumah Industrial (slot 1)
        for ($i = 1; $i <= 8; $i++) {
            $this->cabinUnits[] = Accommodation::create([
                'judul' => "Cabin {$i}",
                'jenis' => 'Cabin',
                'slot' => 1,
                'gambar' => ['images/akomodasi/cabin1/a.webp'],
            ]);
        }

        $this->glampingVip = Accommodation::create([
            'judul' => 'Glamping VIP',
            'jenis' => 'Glamping',
            'slot' => 7,
            'gambar' => ['images/akomodasi/glamping_vip/c.webp'],
        ]);

        $this->glampingReguler = Accommodation::create([
            'judul' => 'Glamping Reguler',
            'jenis' => 'Glamping',
            'slot' => 6,
            'gambar' => ['images/akomodasi/glamping_reguler/a.webp'],
        ]);

        $this->rumahIndustrial = Accommodation::create([
            'judul' => 'Rumah Industrial',
            'jenis' => 'Rumah Industrial',
            'slot' => 1,
            'gambar' => ['images/akomodasi/industrial/a.webp'],
        ]);

        $cabinIds = array_map(fn ($u) => $u->id, $this->cabinUnits);
        $glampingIds = [$this->glampingVip->id, $this->glampingReguler->id];

        // 4 Cabin corporate packages (including 1 custom test package)
        foreach ([
            'Paket Fullboard Cabin',
            'Paket Fullboard Cabin + Trekking Curug Leuwi Asih',
            'Paket Fullboard Cabin + Offroad Jeep',
            'Paket test cabin',
        ] as $title) {
            $this->cabinPackages[] = CorporatePackage::create([
                'judul' => $title,
                'jenis' => 'Corporate Cabin',
                'jenis_akomodasi' => 'Cabin',
                'accommodation_ids' => $cabinIds,
                'slot' => 8,
                'gambar' => ['images/paket_corporate/a.webp'],
            ]);
        }

        // 4 Glamping corporate packages (including Paket test glamping)
        foreach ([
            'Paket Fullboard Glamping',
            'Paket Fullboard Glamping + Trekking Curug Leuwi Asih',
            'Paket Fullboard Glamping + Offroad Jeep',
            'Paket test glamping',
        ] as $title) {
            $this->glampingPackages[] = CorporatePackage::create([
                'judul' => $title,
                'jenis' => 'Corporate Glamping',
                'jenis_akomodasi' => 'Glamping',
                'accommodation_ids' => $glampingIds,
                'slot' => 13,
                'gambar' => ['images/paket_corporate/a.webp'],
            ]);
        }
    }

    public function test_single_glamping_corporate_booking_appears_once_on_each_glamping_package_without_exponential_duplication(): void
    {
        Carbon::setTestNow('2026-12-07 19:30:00');

        // Create ONLY ONE booking on the 4th Glamping package ("Paket test glamping")
        $booking = Booking::create([
            'no_pesanan' => 'LDH-C3F9BE16',
            'corporate_package_id' => $this->glampingPackages[3]->id,
            'pemesan_nama' => 'Syabib Test',
            'pemesan_telp' => '082115314179',
            'pemesan_email' => 'syabibmc@gmail.com',
            'nama_tamu' => 'Syabib Test',
            'check_in_date' => '2027-05-04',
            'check_out_date' => '2027-05-05',
            'malam' => 1,
            'jumlah_pax' => 25,
            'total' => 5000000,
            'metode_pembayaran' => 'qris',
            'status' => 'success',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.corporate.index'));
        $response->assertStatus(200);

        $packages = $response->viewData('packages');

        // Every Glamping corporate package MUST show exactly 1 booking (not 1, 2, 4, 8!)
        foreach ($this->glampingPackages as $idx => $expectedPkg) {
            $loaded = $packages->firstWhere('id', $expectedPkg->id);
            $this->assertNotNull($loaded);
            $this->assertCount(1, $loaded->bookings, "Expected 1 booking on {$expectedPkg->judul}, got {$loaded->bookings->count()}");

            $b = $loaded->bookings->first();
            $this->assertSame($booking->id, $b->id);
            $this->assertFalse((bool) $b->is_regular);

            if ($idx === 3) {
                $this->assertFalse((bool) $b->is_other_corp);
            } else {
                $this->assertTrue((bool) $b->is_other_corp);
                $this->assertSame('Paket test glamping', $b->other_corp_label);
            }
        }

        // All Cabin corporate packages must have 0 bookings
        foreach ($this->cabinPackages as $cabinPkg) {
            $loaded = $packages->firstWhere('id', $cabinPkg->id);
            $this->assertCount(0, $loaded->bookings);
        }

        // Public /paket-corporate and realtime snapshot also show 1 booking per Glamping package
        $publicCorp = $this->get(route('akomodasi.corporate'))->assertStatus(200);
        foreach ($this->glampingPackages as $expectedPkg) {
            $loaded = $publicCorp->viewData('accommodations')->firstWhere('id', $expectedPkg->id);
            $this->assertCount(1, $loaded->bookings);
        }

        $snapshot = $this->getJson('/reservasi/realtime-availability?scope=corporate')->assertStatus(200)->json('corporate');
        foreach ($this->glampingPackages as $expectedPkg) {
            $this->assertCount(1, $snapshot['pkg_' . $expectedPkg->id]['bookings']);
        }

        Carbon::setTestNow();
    }

    public function test_single_cabin_corporate_booking_appears_once_on_each_cabin_package_without_bleeding_to_glamping(): void
    {
        Carbon::setTestNow('2026-12-07 19:30:00');

        // 1 booking on Paket test cabin (4th Cabin package)
        $cabinBooking = Booking::create([
            'no_pesanan' => 'LDH-CABIN-001',
            'corporate_package_id' => $this->cabinPackages[3]->id,
            'pemesan_nama' => 'PT Cabin Jaya',
            'pemesan_telp' => '081234567890',
            'pemesan_email' => 'cabin@example.com',
            'nama_tamu' => 'PT Cabin Jaya',
            'check_in_date' => '2027-06-10',
            'check_out_date' => '2027-06-11',
            'malam' => 1,
            'jumlah_pax' => 30,
            'total' => 15000000,
            'metode_pembayaran' => 'qris',
            'status' => 'success',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.corporate.index'));
        $response->assertStatus(200);
        $packages = $response->viewData('packages');

        foreach ($this->cabinPackages as $idx => $expectedPkg) {
            $loaded = $packages->firstWhere('id', $expectedPkg->id);
            $this->assertCount(1, $loaded->bookings, "Expected 1 booking on {$expectedPkg->judul}, got {$loaded->bookings->count()}");
            $b = $loaded->bookings->first();
            $this->assertSame($cabinBooking->id, $b->id);

            if ($idx === 3) {
                $this->assertFalse((bool) $b->is_other_corp);
            } else {
                $this->assertTrue((bool) $b->is_other_corp);
                $this->assertSame('Paket test cabin', $b->other_corp_label);
            }
        }

        foreach ($this->glampingPackages as $glampingPkg) {
            $loaded = $packages->firstWhere('id', $glampingPkg->id);
            $this->assertCount(0, $loaded->bookings);
        }

        Carbon::setTestNow();
    }

    public function test_regular_accommodations_cabin_glamping_and_rumah_industrial_stay_valid_and_deduplicated(): void
    {
        Carbon::setTestNow('2026-12-07 19:30:00');

        // 1 regular booking on Cabin 1, 1 regular on Glamping VIP, 1 regular on Rumah Industrial,
        // plus 1 Glamping corporate booking tonight (2026-12-07 -> 2026-12-08) and 1 Cabin corporate booking in future
        $regCabin = Booking::create([
            'no_pesanan' => 'LDH-REG-CABIN',
            'accommodation_id' => $this->cabinUnits[0]->id,
            'pemesan_nama' => 'Tamu Cabin 1',
            'pemesan_telp' => '081111111111',
            'pemesan_email' => 'cabinguest@example.com',
            'nama_tamu' => 'Tamu Cabin 1',
            'check_in_date' => '2027-01-10',
            'check_out_date' => '2027-01-11',
            'malam' => 1,
            'total' => 500000,
            'status' => 'success',
        ]);

        $regGlamping = Booking::create([
            'no_pesanan' => 'LDH-REG-GLAMP',
            'accommodation_id' => $this->glampingVip->id,
            'pemesan_nama' => 'Tamu Glamping VIP',
            'pemesan_telp' => '082222222222',
            'pemesan_email' => 'glampguest@example.com',
            'nama_tamu' => 'Tamu Glamping VIP',
            'check_in_date' => '2027-02-14',
            'check_out_date' => '2027-02-15',
            'malam' => 1,
            'total' => 700000,
            'status' => 'success',
        ]);

        $regIndustrial = Booking::create([
            'no_pesanan' => 'LDH-REG-IND',
            'accommodation_id' => $this->rumahIndustrial->id,
            'pemesan_nama' => 'Tamu Industrial',
            'pemesan_telp' => '083333333333',
            'pemesan_email' => 'indguest@example.com',
            'nama_tamu' => 'Tamu Industrial',
            'check_in_date' => '2027-03-20',
            'check_out_date' => '2027-03-21',
            'malam' => 1,
            'total' => 900000,
            'status' => 'success',
        ]);

        $corpGlampingTonight = Booking::create([
            'no_pesanan' => 'LDH-CORP-GLAMP-TONIGHT',
            'corporate_package_id' => $this->glampingPackages[0]->id,
            'pemesan_nama' => 'PT Glamping Malam Ini',
            'pemesan_telp' => '084444444444',
            'pemesan_email' => 'corpglamp@example.com',
            'nama_tamu' => 'PT Glamping Malam Ini',
            'check_in_date' => '2026-12-07',
            'check_out_date' => '2026-12-08',
            'malam' => 1,
            'jumlah_pax' => 40,
            'total' => 16000000,
            'status' => 'success',
        ]);

        // Also add an expired pending booking (>30 min old) that must automatically expire to failed
        Booking::create([
            'no_pesanan' => 'LDH-EXPIRED-GHOST',
            'corporate_package_id' => $this->cabinPackages[0]->id,
            'pemesan_nama' => 'Ghost Draft',
            'pemesan_telp' => '085555555555',
            'pemesan_email' => 'ghost@example.com',
            'nama_tamu' => 'Ghost Draft',
            'check_in_date' => '2027-04-01',
            'check_out_date' => '2027-04-02',
            'malam' => 1,
            'jumlah_pax' => 25,
            'total' => 12500000,
            'status' => 'pending',
            'created_at' => Carbon::now()->subMinutes(45),
            'payment_expired_at' => Carbon::now()->subMinutes(15),
        ]);

        // 1. Admin Corporate Index
        $corpRes = $this->actingAs($this->admin, 'admin')->get(route('admin.corporate.index'))->assertStatus(200);
        $corpViewPkgs = $corpRes->viewData('packages');

        // Every Cabin corporate package sees ONLY the 1 regular Cabin 1 booking (expired ghost is cleaned up)
        foreach ($this->cabinPackages as $pkg) {
            $loaded = $corpViewPkgs->firstWhere('id', $pkg->id);
            $this->assertCount(1, $loaded->bookings);
            $this->assertSame($regCabin->id, $loaded->bookings->first()->id);
            $this->assertTrue((bool) $loaded->bookings->first()->is_regular);
            $this->assertSame('Cabin 1', $loaded->bookings->first()->unit_name);
        }

        // Every Glamping corporate package sees 2 distinct bookings: 1 Glamping corporate + 1 Glamping VIP regular
        foreach ($this->glampingPackages as $pkg) {
            $loaded = $corpViewPkgs->firstWhere('id', $pkg->id);
            $this->assertCount(2, $loaded->bookings);
            $ids = $loaded->bookings->pluck('id')->sort()->values()->all();
            $expectedIds = [$regGlamping->id, $corpGlampingTonight->id];
            sort($expectedIds);
            $this->assertSame($expectedIds, $ids);
        }

        // 2. Admin Unit Index
        $unitRes = $this->actingAs($this->admin, 'admin')->get(route('admin.unit.index'))->assertStatus(200);
        $unitRes->assertSee('countBookedSlotsForUnit', false);
        $units = $unitRes->viewData('accommodations');

        // Cabin 1 has 1 regular booking; Cabin 2 has 0 bookings
        $loadedCabin1 = $units->firstWhere('id', $this->cabinUnits[0]->id);
        $loadedCabin2 = $units->firstWhere('id', $this->cabinUnits[1]->id);
        $this->assertCount(1, $loadedCabin1->bookings);
        $this->assertSame($regCabin->id, $loadedCabin1->bookings->first()->id);
        $this->assertCount(0, $loadedCabin2->bookings);

        // Glamping VIP has 1 regular + 1 corporate = 2 distinct bookings; Glamping Reguler has 1 corporate only
        $loadedVip = $units->firstWhere('id', $this->glampingVip->id);
        $loadedReg = $units->firstWhere('id', $this->glampingReguler->id);
        $this->assertCount(2, $loadedVip->bookings);
        $this->assertCount(1, $loadedReg->bookings);
        $this->assertTrue((bool) $loadedReg->bookings->first()->is_corporate);

        // Rumah Industrial has ONLY its own regular booking (0 corporate bleed)
        $loadedInd = $units->firstWhere('id', $this->rumahIndustrial->id);
        $this->assertCount(1, $loadedInd->bookings);
        $this->assertSame($regIndustrial->id, $loadedInd->bookings->first()->id);
        $this->assertFalse((bool) $loadedInd->bookings->first()->is_corporate);

        // 3. Public /akomodasi page & realtime snapshot
        $publicAkom = $this->get(route('akomodasi.index'))->assertStatus(200);
        $publicUnits = $publicAkom->viewData('accommodations');
        $this->assertCount(1, $publicUnits->firstWhere('id', $this->cabinUnits[0]->id)->bookings);
        $this->assertCount(0, $publicUnits->firstWhere('id', $this->cabinUnits[1]->id)->bookings);
        $this->assertCount(1, $publicUnits->firstWhere('id', $this->rumahIndustrial->id)->bookings);
        // Glamping VIP (slot 7) gets 1 regular + 7 slots from 1 corporate booking = 8 entries
        $this->assertCount(8, $publicUnits->firstWhere('id', $this->glampingVip->id)->bookings);
        // Glamping Reguler (slot 6) gets 6 slots from 1 corporate booking
        $this->assertCount(6, $publicUnits->firstWhere('id', $this->glampingReguler->id)->bookings);

        Carbon::setTestNow();
    }
}
