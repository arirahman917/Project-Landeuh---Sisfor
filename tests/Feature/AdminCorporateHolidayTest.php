<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\User;
use App\Support\BookingPaymentSchema;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminCorporateHolidayTest extends TestCase
{
    private User $admin;

    /** @var array<int, CorporatePackage> */
    private array $cabinPackages = [];

    /** @var array<int, CorporatePackage> */
    private array $glampingPackages = [];

    private Accommodation $cabinUnit;
    private Accommodation $glampingUnit;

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
            $table->decimal('harga_weekday', 12, 2)->default(0);
            $table->decimal('harga_weekend', 12, 2)->default(0);
            $table->decimal('harga_highseason', 12, 2)->default(0);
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

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-corp@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $this->cabinUnit = Accommodation::create([
            'judul' => 'Cabin 1',
            'jenis' => 'Cabin',
            'slot' => 1,
            'harga_weekday' => 800000,
            'harga_weekend' => 1000000,
            'harga_highseason' => 1200000,
            'gambar' => ['images/akomodasi/cabin1/a.webp'],
        ]);

        $this->glampingUnit = Accommodation::create([
            'judul' => 'Glamping VIP',
            'jenis' => 'Glamping',
            'slot' => 3,
            'harga_weekday' => 600000,
            'harga_weekend' => 800000,
            'harga_highseason' => 1000000,
            'gambar' => ['images/akomodasi/glamping_vip/c.webp'],
        ]);

        $cabinTitles = [
            'Paket Fullboard Cabin',
            'Paket Fullboard Cabin + Trekking Curug Leuwi Asih',
            'Paket Fullboard Cabin + Offroad Jeep',
        ];
        foreach ($cabinTitles as $title) {
            $this->cabinPackages[] = CorporatePackage::create([
                'judul' => $title,
                'jenis' => 'Corporate Cabin',
                'jenis_akomodasi' => 'Cabin',
                'accommodation_ids' => [$this->cabinUnit->id],
                'slot' => 1,
            ]);
        }

        $glampingTitles = [
            'Paket Fullboard Glamping',
            'Paket Fullboard Glamping + Trekking Curug Leuwi Asih',
            'Paket Fullboard Glamping + Offroad Jeep',
        ];
        foreach ($glampingTitles as $title) {
            $this->glampingPackages[] = CorporatePackage::create([
                'judul' => $title,
                'jenis' => 'Corporate Glamping',
                'jenis_akomodasi' => 'Glamping',
                'accommodation_ids' => [$this->glampingUnit->id],
                'slot' => 3,
            ]);
        }
    }

    public function test_admin_corporate_modal_displays_updated_label_and_two_category_options(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.corporate.index'));

        $response->assertStatus(200);
        $response->assertSee('Pilih Paket yang Akan Diliburkan');
        $response->assertDontSee('Pilih Paket Corporate (Bisa Lebih Dari Satu)');
        $response->assertSee('Paket Cabin');
        $response->assertSee('Paket Glamping (VIP & Reguler)', false);
        $response->assertSee('name="libur_pkg_categories[]"', false);
    }

    public function test_blocking_cabin_blocks_all_cabin_corporate_packages_without_affecting_glamping(): void
    {
        $targetDate = now()->addDays(10)->format('Y-m-d');

        $response = $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.corporate.blocked-dates'), [
                'action' => 'create',
                'categories' => ['Cabin'],
                'name' => 'Maintenance Cabin',
                'dates' => $targetDate,
            ]);

        $response->assertStatus(200)->assertJson(['success' => true]);

        foreach ($this->cabinPackages as $pkg) {
            $pkg->refresh();
            $this->assertNotEmpty($pkg->blocked_dates, "Expected {$pkg->judul} to have blocked_dates.");
            $this->assertTrue(CorporatePackage::isDateInBlockedList($pkg->blocked_dates, $targetDate));

            // Booked dates API should include the blocked date for every Cabin corporate package
            $bookedRes = $this->getJson(route('reservasi.booked-dates', ['id' => $pkg->id]) . '?is_corporate=1');
            $bookedRes->assertStatus(200);
            $this->assertContains($targetDate, $bookedRes->json('booked_dates'));

            // Direct booking POST on that date must be rejected for every Cabin corporate package
            $storeRes = $this->postJson(route('reservasi.store'), [
                'corporate_package_id' => $pkg->id,
                'pemesan_nama' => 'Budi Santoso',
                'pemesan_telp' => '081234567890',
                'pemesan_email' => 'budi@example.com',
                'nama_tamu' => 'PT Maju',
                'check_in_date' => $targetDate,
                'malam' => 1,
                'jumlah_pax' => 25,
                'total' => 12500000,
            ]);
            $storeRes->assertStatus(400)->assertJson(['success' => false]);
        }

        // All Glamping corporate packages remain unaffected
        foreach ($this->glampingPackages as $pkg) {
            $pkg->refresh();
            $this->assertEmpty($pkg->blocked_dates);

            $bookedRes = $this->getJson(route('reservasi.booked-dates', ['id' => $pkg->id]) . '?is_corporate=1');
            $bookedRes->assertStatus(200);
            $this->assertNotContains($targetDate, $bookedRes->json('booked_dates'));
        }
    }

    public function test_blocking_glamping_blocks_all_glamping_corporate_packages_without_affecting_cabin(): void
    {
        $targetDate = now()->addDays(12)->format('Y-m-d');

        $response = $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.corporate.blocked-dates'), [
                'action' => 'create',
                'categories' => ['Glamping'],
                'name' => 'Event Eksklusif Glamping',
                'dates' => $targetDate,
            ]);

        $response->assertStatus(200)->assertJson(['success' => true]);

        foreach ($this->glampingPackages as $pkg) {
            $pkg->refresh();
            $this->assertTrue(CorporatePackage::isDateInBlockedList($pkg->blocked_dates, $targetDate));

            $bookedRes = $this->getJson(route('reservasi.booked-dates', ['id' => $pkg->id]) . '?is_corporate=1');
            $bookedRes->assertStatus(200);
            $this->assertContains($targetDate, $bookedRes->json('booked_dates'));
        }

        foreach ($this->cabinPackages as $pkg) {
            $pkg->refresh();
            $this->assertEmpty($pkg->blocked_dates);
        }
    }

    public function test_conflict_check_and_delete_operate_across_entire_category(): void
    {
        $targetDate = now()->addDays(15)->format('Y-m-d');
        $nextDay = now()->addDays(16)->format('Y-m-d');

        // Active booking on the 3rd Cabin package (Offroad Jeep)
        Booking::create([
            'no_pesanan' => 'LDH-CORP01',
            'corporate_package_id' => $this->cabinPackages[2]->id,
            'pemesan_nama' => 'Siti Aminah',
            'pemesan_telp' => '081298765432',
            'pemesan_email' => 'siti@example.com',
            'nama_tamu' => 'Komunitas Jeep',
            'check_in_date' => $targetDate,
            'check_out_date' => $nextDay,
            'malam' => 1,
            'jumlah_pax' => 30,
            'total' => 22500000,
            'status' => 'success',
        ]);

        // Checking conflicts for category "Cabin" must detect the Offroad Jeep booking
        $conflictRes = $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.tanggal.checkConflicts'), [
                'dates' => $targetDate,
                'corporate_categories' => ['Cabin'],
            ]);
        $conflictRes->assertStatus(200);
        $this->assertCount(1, $conflictRes->json('conflicts'));
        $this->assertSame('LDH-CORP01', $conflictRes->json('conflicts.0.noPesanan'));

        // Checking conflicts for category "Glamping" should have 0 conflicts
        $glampingConflictRes = $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.tanggal.checkConflicts'), [
                'dates' => $targetDate,
                'corporate_categories' => ['Glamping'],
            ]);
        $glampingConflictRes->assertStatus(200);
        $this->assertCount(0, $glampingConflictRes->json('conflicts'));

        // Create holiday for both Cabin and Glamping, then delete Cabin from package[0]
        $blockDate = now()->addDays(20)->format('Y-m-d');
        $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.corporate.blocked-dates'), [
                'action' => 'create',
                'categories' => ['Cabin', 'Glamping'],
                'name' => 'Libur Bersama',
                'dates' => $blockDate,
            ])->assertStatus(200);

        $cabinBlockId = $this->cabinPackages[0]->fresh()->blocked_dates[0]['id'];

        $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.corporate.blocked-dates'), [
                'action' => 'delete',
                'corporate_package_id' => $this->cabinPackages[0]->id,
                'block_id' => $cabinBlockId,
            ])->assertStatus(200);

        // All 3 Cabin packages should now be unblocked, while Glamping packages remain blocked
        foreach ($this->cabinPackages as $pkg) {
            $this->assertEmpty($pkg->fresh()->blocked_dates);
        }
        foreach ($this->glampingPackages as $pkg) {
            $this->assertNotEmpty($pkg->fresh()->blocked_dates);
        }
    }

    public function test_admin_unit_page_deduplicates_category_blocked_dates(): void
    {
        $blockDate = now()->addDays(25)->format('Y-m-d');

        $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.corporate.blocked-dates'), [
                'action' => 'create',
                'categories' => ['Cabin'],
                'name' => 'Maintenance Jalur Cabin',
                'dates' => $blockDate,
            ])->assertStatus(200);

        $unitRes = $this->actingAs($this->admin, 'admin')->get(route('admin.unit.index'));
        $unitRes->assertStatus(200);
        $accommodations = $unitRes->viewData('accommodations');
        $cabin = $accommodations->firstWhere('id', $this->cabinUnit->id);

        $this->assertNotNull($cabin);
        $this->assertCount(1, $cabin->blocked_dates);
        $this->assertStringContainsString('Maintenance Jalur Cabin', $cabin->blocked_dates[0]['name']);
    }

    public function test_landing_pages_and_reschedule_enforce_category_wide_and_legacy_blocks(): void
    {
        $legacyDate = now()->addDays(18)->format('Y-m-d');

        // Simulate legacy single-package block on only the 1st Cabin package
        $this->cabinPackages[0]->update([
            'blocked_dates' => [[
                'id' => 'legacy123',
                'name' => 'Legacy Cabin Block',
                'dates' => $legacyDate,
            ]],
        ]);

        // Landing corporate page must expose the block across all 3 Cabin packages
        $corpLanding = $this->get(route('akomodasi.corporate'));
        $corpLanding->assertStatus(200);
        $viewPackages = $corpLanding->viewData('accommodations');
        foreach ($this->cabinPackages as $cabinPkg) {
            $loaded = $viewPackages->firstWhere('id', $cabinPkg->id);
            $this->assertTrue(CorporatePackage::isDateInBlockedList($loaded->blocked_dates ?? [], $legacyDate));
        }

        // Landing regular akomodasi page must also block the linked Cabin unit cleanly (deduplicated)
        $akomodasiLanding = $this->get(route('akomodasi.index'));
        $akomodasiLanding->assertStatus(200);
        $viewUnits = $akomodasiLanding->viewData('accommodations');
        $loadedCabinUnit = $viewUnits->firstWhere('id', $this->cabinUnit->id);
        $this->assertTrue(CorporatePackage::isDateInBlockedList($loadedCabinUnit->blocked_dates ?? [], $legacyDate));
        $this->assertCount(1, $loadedCabinUnit->blocked_dates ?? []);

        // Create a valid booking on Cabin + Trekking (2nd Cabin package) on an unblocked date
        $origIn = now()->addDays(28)->format('Y-m-d');
        $origOut = now()->addDays(29)->format('Y-m-d');
        $booking = Booking::create([
            'no_pesanan' => 'LDH-RESCH01',
            'corporate_package_id' => $this->cabinPackages[1]->id,
            'pemesan_nama' => 'Tamu Uji',
            'pemesan_telp' => '081234567891',
            'pemesan_email' => 'tamu@example.com',
            'nama_tamu' => 'Tamu Uji',
            'check_in_date' => $origIn,
            'check_out_date' => $origOut,
            'malam' => 1,
            'jumlah_pax' => 25,
            'total' => 13750000,
            'status' => 'success',
        ]);

        // Customer reschedule onto the legacy-blocked date must be rejected
        $userResched = $this->postJson(route('reservasi.reschedule'), [
            'no_pesanan' => $booking->no_pesanan,
            'new_check_in' => $legacyDate,
        ]);
        $userResched->assertStatus(400)->assertJson(['success' => false]);

        // Admin force-reschedule onto the legacy-blocked date must also be rejected
        $adminResched = $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.pesanan.force-reschedule'), [
                'booking_id' => $booking->id,
                'check_in_date' => $legacyDate,
                'check_out_date' => now()->addDays(19)->format('Y-m-d'),
            ]);
        $adminResched->assertStatus(400)->assertJson(['success' => false]);
    }

    public function test_admin_corporate_booked_dates_accordion_defaults_to_collapsed(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.corporate.index'));

        $response->assertStatus(200);
        $response->assertSee('const isOpen = false;', false);
        $response->assertDontSee('currentMonthKey', false);
        $response->assertDontSee('isFirstGroup', false);
    }

    public function test_admin_corporate_cards_use_unit_style_availability_and_category_badges(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.corporate.index'));

        $response->assertStatus(200);
        $response->assertSee('Tersedia Malam Ini : ${countTersediaToday}', false);
        $response->assertSee('Terisi Malam Ini : ${countBookedToday}', false);
        $response->assertSee('<div class="flex flex-wrap items-center gap-2">', false);
        $response->assertSee('const akomodasiLabel = getCorpPackageCategory(item)', false);
        $response->assertDontSee('Tersedia : <strong', false);
        $response->assertDontSee('Terisi : <strong', false);
        $response->assertDontSee('<span>${item.jenis}</span>', false);
    }

    public function test_activity_log_stays_within_mysql_varchar_limit_when_blocking_many_packages(): void
    {
        // Add extra custom package like in production ("Paket test glamping")
        CorporatePackage::create([
            'judul' => 'Paket test glamping tambahan dengan judul yang cukup panjang',
            'jenis' => 'Corporate Glamping',
            'jenis_akomodasi' => 'Glamping',
            'accommodation_ids' => [$this->glampingUnit->id],
            'slot' => 3,
        ]);

        $targetDate = now()->addDays(30)->format('Y-m-d');

        $res = $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.corporate.blocked-dates'), [
                'action' => 'create',
                'categories' => ['Cabin', 'Glamping'],
                'name' => 'test libur 2 paket',
                'dates' => $targetDate,
            ]);

        $res->assertStatus(200)->assertJson(['success' => true]);

        $latestLog = ActivityLog::latest('id')->first();
        $this->assertNotNull($latestLog);
        $this->assertLessThanOrEqual(255, mb_strlen($latestLog->activity));
        $this->assertStringContainsString('Cabin, Glamping', $latestLog->activity);

        // Also ensure ActivityLog::log() safely truncates any >255 char string
        ActivityLog::log(str_repeat('A', 400), $this->admin->id);
        $truncatedLog = ActivityLog::latest('id')->first();
        $this->assertLessThanOrEqual(255, mb_strlen($truncatedLog->activity));
    }

    public function test_realtime_availability_updates_immediately_when_corporate_category_holidays_change_even_within_same_second(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');
        $targetDate = '2026-12-18';
        $editedDate = '2026-12-19';

        // Extra Cabin and Glamping units not explicitly listed in accommodation_ids must still inherit category holidays
        $extraCabin = Accommodation::create([
            'judul' => 'Cabin 9',
            'jenis' => 'Cabin',
            'slot' => 1,
            'harga_weekday' => 800000,
            'harga_weekend' => 1000000,
            'harga_highseason' => 1200000,
        ]);
        $extraGlamping = Accommodation::create([
            'judul' => 'Glamping Reguler',
            'jenis' => 'Glamping',
            'slot' => 6,
            'harga_weekday' => 600000,
            'harga_weekend' => 800000,
            'harga_highseason' => 1000000,
        ]);

        $initialCorpRes = $this->getJson('/reservasi/realtime-availability?scope=corporate')->assertStatus(200);
        $vCorp1 = $initialCorpRes->json('version');
        $initialAkomRes = $this->getJson('/reservasi/realtime-availability?scope=akomodasi')->assertStatus(200);
        $vAkom1 = $initialAkomRes->json('version');

        // Create holiday for Paket Cabin within the exact same timestamp second
        $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.corporate.blocked-dates'), [
                'action' => 'create',
                'categories' => ['Cabin'],
                'name' => 'Event Internal Cabin',
                'dates' => " {$targetDate} , ",
            ])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        // Realtime poll with previous version must return updated payload, never unchanged:true
        $afterCreateCorp = $this->getJson('/reservasi/realtime-availability?scope=corporate&v=' . $vCorp1)->assertStatus(200);
        $afterCreateCorp->assertJsonMissing(['unchanged' => true]);
        $vCorp2 = $afterCreateCorp->json('version');
        $this->assertNotSame($vCorp1, $vCorp2);

        foreach ($this->cabinPackages as $cabinPkg) {
            $dates = $afterCreateCorp->json('corporate.pkg_' . $cabinPkg->id . '.blockedDates');
            $this->assertTrue(CorporatePackage::isDateInBlockedList($dates ?? [], $targetDate));

            $this->getJson('/reservasi/realtime-availability?scope=check&id=' . $cabinPkg->id . '&is_corporate=1&checkin=' . $targetDate . '&malam=1')
                ->assertStatus(200)
                ->assertJson(['available' => false, 'remaining_slots' => 0]);
        }
        foreach ($this->glampingPackages as $glampPkg) {
            $dates = $afterCreateCorp->json('corporate.pkg_' . $glampPkg->id . '.blockedDates');
            $this->assertFalse(CorporatePackage::isDateInBlockedList($dates ?? [], $targetDate));
        }

        // Regular Cabin units (including extraCabin) must immediately see the block in realtime scope=akomodasi & refresh
        $afterCreateAkom = $this->getJson('/reservasi/realtime-availability?scope=akomodasi&v=' . $vAkom1)->assertStatus(200);
        $this->assertNotSame($vAkom1, $afterCreateAkom->json('version'));
        $this->assertTrue(CorporatePackage::isDateInBlockedList($afterCreateAkom->json('accommodations.' . $this->cabinUnit->id . '.blocked_dates') ?? [], $targetDate));
        $this->assertTrue(CorporatePackage::isDateInBlockedList($afterCreateAkom->json('accommodations.' . $extraCabin->id . '.blocked_dates') ?? [], $targetDate));
        $this->assertFalse(CorporatePackage::isDateInBlockedList($afterCreateAkom->json('accommodations.' . $this->glampingUnit->id . '.blocked_dates') ?? [], $targetDate));

        $refreshAkom = $this->get(route('akomodasi.index'))->assertStatus(200)->viewData('accommodations');
        $this->assertTrue(CorporatePackage::isDateInBlockedList($refreshAkom->firstWhere('id', $extraCabin->id)->blocked_dates ?? [], $targetDate));

        // Edit holiday date across siblings and verify version changes even in the same second
        $blockId = $this->cabinPackages[0]->fresh()->blocked_dates[0]['id'];
        $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.corporate.blocked-dates'), [
                'action' => 'edit',
                'corporate_package_id' => $this->cabinPackages[0]->id,
                'block_id' => $blockId,
                'name' => 'Event Internal Cabin Rescheduled',
                'dates' => $editedDate,
            ])
            ->assertStatus(200);

        $afterEditCorp = $this->getJson('/reservasi/realtime-availability?scope=corporate&v=' . $vCorp2)->assertStatus(200);
        $vCorp3 = $afterEditCorp->json('version');
        $this->assertNotSame($vCorp2, $vCorp3);
        foreach ($this->cabinPackages as $cabinPkg) {
            $dates = $afterEditCorp->json('corporate.pkg_' . $cabinPkg->id . '.blockedDates');
            $this->assertFalse(CorporatePackage::isDateInBlockedList($dates ?? [], $targetDate));
            $this->assertTrue(CorporatePackage::isDateInBlockedList($dates ?? [], $editedDate));
        }

        // Delete holiday and verify immediate unblock + Glamping holiday blocks all Glamping packages & units
        $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.corporate.blocked-dates'), [
                'action' => 'delete',
                'corporate_package_id' => $this->cabinPackages[0]->id,
                'block_id' => $blockId,
            ])
            ->assertStatus(200);

        $afterDeleteCorp = $this->getJson('/reservasi/realtime-availability?scope=corporate&v=' . $vCorp3)->assertStatus(200);
        $this->assertNotSame($vCorp3, $afterDeleteCorp->json('version'));
        foreach ($this->cabinPackages as $cabinPkg) {
            $this->assertEmpty($afterDeleteCorp->json('corporate.pkg_' . $cabinPkg->id . '.blockedDates'));
        }

        $glampDate = '2026-12-22';
        $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.corporate.blocked-dates'), [
                'action' => 'create',
                'categories' => ['Glamping'],
                'name' => 'Event Glamping Exclusive',
                'dates' => $glampDate,
            ])
            ->assertStatus(200);

        $glampCorp = $this->getJson('/reservasi/realtime-availability?scope=corporate')->assertStatus(200);
        foreach ($this->glampingPackages as $glampPkg) {
            $this->assertTrue(CorporatePackage::isDateInBlockedList($glampCorp->json('corporate.pkg_' . $glampPkg->id . '.blockedDates') ?? [], $glampDate));
        }
        $glampAkom = $this->getJson('/reservasi/realtime-availability?scope=akomodasi')->assertStatus(200);
        $this->assertTrue(CorporatePackage::isDateInBlockedList($glampAkom->json('accommodations.' . $this->glampingUnit->id . '.blocked_dates') ?? [], $glampDate));
        $this->assertTrue(CorporatePackage::isDateInBlockedList($glampAkom->json('accommodations.' . $extraGlamping->id . '.blocked_dates') ?? [], $glampDate));

        Carbon::setTestNow();
    }

    public function test_conflict_check_ignores_expired_pending_drafts_on_corporate_category(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');
        $targetDate = '2026-12-27';

        $staleDraft = Booking::create([
            'no_pesanan' => 'LDH-STALE01',
            'corporate_package_id' => $this->cabinPackages[1]->id,
            'pemesan_nama' => 'Draft Lama',
            'pemesan_telp' => '081234567890',
            'pemesan_email' => 'stale@example.com',
            'nama_tamu' => 'Draft Lama',
            'check_in_date' => $targetDate,
            'check_out_date' => '2026-12-28',
            'malam' => 1,
            'jumlah_pax' => 25,
            'total' => 13750000,
            'status' => 'pending',
            'created_at' => Carbon::now()->subMinutes(45),
            'payment_expired_at' => Carbon::now()->subMinutes(15),
        ]);

        $res = $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.tanggal.checkConflicts'), [
                'dates' => $targetDate,
                'corporate_categories' => ['Cabin'],
            ]);

        $res->assertStatus(200)->assertJsonCount(0, 'conflicts');
        $this->assertSame('failed', $staleDraft->fresh()->status);

        Carbon::setTestNow();
    }
}
