<?php

namespace Tests\Feature;

use App\Mail\BookingSuccessMail;
use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\DateSetting;
use App\Models\User;
use App\Support\BookingPaymentSchema;
use App\Support\ReservationAvailability;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RescheduleQuotaAndConflictTest extends TestCase
{
    private User $admin;
    private Accommodation $cabin;
    private CorporatePackage $corpPackage;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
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
            $table->unsignedBigInteger('user_id')->nullable();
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
            'name' => 'Admin Test',
            'email' => 'admin@landeuh.test',
            'role' => 'admin',
            'status' => 'approved',
            'password' => Hash::make('secret123'),
        ]);

        $this->cabin = Accommodation::create([
            'judul' => 'Cabin 1',
            'jenis' => 'Cabin',
            'kasur' => 'Double Bed',
            'merokok' => false,
            'fasilitas' => ['AC'],
            'makanan' => ['Teh'],
            'max_orang' => 4,
            'catatan' => [],
            'slot' => 1,
            'harga_weekday' => 1200000,
            'harga_weekend' => 1600000,
            'harga_highseason' => 1800000,
            'gambar' => [],
            'blocked_dates' => [],
        ]);

        $this->corpPackage = CorporatePackage::create([
            'judul' => 'Paket Fullboard Cabin',
            'jenis' => 'Corporate Cabin',
            'jenis_akomodasi' => 'Cabin',
            'accommodation_ids' => [$this->cabin->id],
            'max_orang' => 50,
            'slot' => 1,
            'harga_weekday' => 400000,
            'harga_weekend' => 500000,
            'harga_highseason' => 600000,
            'gambar' => [],
            'blocked_dates' => [],
        ]);

        // Set weekend = Jum'at, Sabtu; Highseason = specific future dates
        DateSetting::create([
            'type' => 'weekday',
            'name' => 'Weekday',
            'dates' => 'Minggu, Senin, Selasa, Rabu, Kamis',
        ]);
        DateSetting::create([
            'type' => 'weekend',
            'name' => 'Weekend',
            'dates' => "Jum'at, Sabtu",
        ]);

        // Future highseason dates (+20..22 and +40..42 days)
        $base = Carbon::now()->startOfDay();
        $hsOrig = [
            $base->copy()->addDays(20)->format('Y-m-d'),
            $base->copy()->addDays(21)->format('Y-m-d'),
            $base->copy()->addDays(22)->format('Y-m-d'),
        ];
        $hsAlt = [
            $base->copy()->addDays(40)->format('Y-m-d'),
            $base->copy()->addDays(41)->format('Y-m-d'),
            $base->copy()->addDays(42)->format('Y-m-d'),
        ];
        DateSetting::create([
            'type' => 'highseason',
            'name' => 'Peak Season',
            'dates' => implode(', ', array_merge($hsOrig, $hsAlt)),
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        foreach (glob(public_path('invoices/Invoice_LDH-*.pdf')) ?: [] as $path) {
            if (preg_match('/Invoice_LDH-(QUOTA001|ADMIN001|ARI001|PARTIAL001|CORP001|CONTIG001|GUEST001)/', basename($path))) {
                @unlink($path);
            }
        }
        parent::tearDown();
    }

    private function pickUpcomingDatesByCategory(int $minOffsetDays, string $targetCategory, int $needed): array
    {
        $settings = DateSetting::all();
        $found = [];
        $d = Carbon::now()->startOfDay()->addDays($minOffsetDays);
        for ($i = 0; $i < 120 && count($found) < $needed; $i++) {
            $ymd = $d->format('Y-m-d');
            if (ReservationAvailability::classifyDateType($ymd, $settings) === $targetCategory) {
                $found[] = $ymd;
            }
            $d->addDay();
        }
        return $found;
    }

    public function test_user_reschedule_enforces_exact_category_quotas_and_splits_non_contiguous_dates_on_approval(): void
    {
        $origWd = $this->pickUpcomingDatesByCategory(5, 'weekday', 2);
        $origWe = $this->pickUpcomingDatesByCategory(5, 'weekend', 1);
        $origHs = array_values(array_filter(
            explode(', ', (string) DateSetting::where('type', 'highseason')->value('dates')),
            fn ($d) => Carbon::parse($d)->lt(Carbon::now()->addDays(30))
        ));

        $origNights = array_merge($origWd, $origWe, $origHs);
        sort($origNights);

        $booking = Booking::create([
            'no_pesanan' => 'LDH-QUOTA001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Ari Rahman',
            'pemesan_telp' => '08123456789',
            'pemesan_email' => 'ari@example.com',
            'nama_tamu' => 'Ari Rahman',
            'check_in_date' => $origNights[0],
            'check_out_date' => Carbon::parse(end($origNights))->addDay()->format('Y-m-d'),
            'booked_dates' => count(ReservationAvailability::groupContiguousRanges($origNights)) > 1 ? $origNights : null,
            'malam' => count($origNights),
            'total' => 8600000,
            'metode_pembayaran' => 'Mandiri Virtual Account',
            'status' => 'success',
        ]);

        // 1. Reject wrong category mix (3 weekday, 0 weekend, 3 highseason)
        $wrongWd = $this->pickUpcomingDatesByCategory(30, 'weekday', 3);
        $altHs = array_values(array_filter(
            explode(', ', (string) DateSetting::where('type', 'highseason')->value('dates')),
            fn ($d) => Carbon::parse($d)->gte(Carbon::now()->addDays(30))
        ));
        $badSelection = array_merge($wrongWd, $altHs);

        $this->postJson('/reservasi/reschedule', [
            'no_pesanan' => $booking->no_pesanan,
            'selected_dates' => $badSelection,
        ])->assertStatus(400)->assertJson(['success' => false]);

        // 2. Accept exact quota match (2 weekday + 1 weekend + 3 highseason non-contiguous)
        $goodWd = $this->pickUpcomingDatesByCategory(30, 'weekday', 2);
        $goodWe = $this->pickUpcomingDatesByCategory(30, 'weekend', 1);
        $goodSelection = array_merge($goodWd, $goodWe, $altHs);
        sort($goodSelection);

        $this->postJson('/reservasi/reschedule', [
            'no_pesanan' => $booking->no_pesanan,
            'selected_dates' => $goodSelection,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $booking->refresh();
        $this->assertSame('reschedule_pending', $booking->status);
        $this->assertSame($goodSelection, $booking->rescheduleNightDates());

        // 3. Approve reschedule as admin -> splits into contiguous orders matching groupContiguousRanges
        $expectedRanges = ReservationAvailability::groupContiguousRanges($goodSelection);
        $this->actingAs($this->admin, 'admin')->postJson('/reservasi/update-status', [
            'no_pesanan' => $booking->no_pesanan,
            'status' => 'rescheduled',
        ])->assertStatus(200)
            ->assertJson([
                'success' => true,
                'split_count' => count($expectedRanges),
            ]);

        $splitOrders = Booking::where('no_pesanan', 'like', 'LDH-QUOTA001%')
            ->orderBy('check_in_date')
            ->get();
        $this->assertCount(count($expectedRanges), $splitOrders);
        $this->assertSame(6, (int) $splitOrders->sum('malam'));
        $this->assertEquals(8600000.0, (float) $splitOrders->sum('total'));

        $actualOccupiedNights = $splitOrders->flatMap(fn (Booking $b) => $b->nightDates())->sort()->values()->all();
        $this->assertSame($goodSelection, $actualOccupiedNights);

        foreach ($splitOrders as $split) {
            $this->assertSame('rescheduled', $split->status);
            $this->assertTrue($split->isContiguousSchedule());
            $this->assertNull($split->booked_dates);
        }

        // 4. Verify selected nights are locked, while gap dates between them stay AVAILABLE!
        $bookedRes = $this->getJson("/reservasi/booked-dates/{$this->cabin->id}")->assertStatus(200)->json();
        $bookedDates = $bookedRes['booked_dates'];

        foreach ($goodSelection as $occupied) {
            $this->assertContains($occupied, $bookedDates, "Selected night {$occupied} must be blocked.");
        }

        $allSpan = ReservationAvailability::expandNightRange(
            Carbon::parse($goodSelection[0]),
            Carbon::parse(end($goodSelection))->addDay()
        );
        $gaps = array_values(array_diff($allSpan, $goodSelection));
        $this->assertNotEmpty($gaps, 'Test scenario should contain at least one gap date between non-contiguous nights.');

        foreach ($gaps as $gap) {
            $this->assertNotContains($gap, $bookedDates, "Gap date {$gap} must NOT be falsely blocked.");
            $this->assertTrue(ReservationAvailability::isNightAvailable($this->cabin, false, $gap));
        }

        // 5. Verify checkConflicts only triggers on the specific split booking covering that date, NOT gap dates!
        $gapCheck = $this->actingAs($this->admin, 'admin')->postJson('/admin/tanggal/check-conflicts', [
            'dates' => [$gaps[0]],
            'accommodation_ids' => [$this->cabin->id],
        ])->assertStatus(200)->json();
        $this->assertCount(0, $gapCheck['conflicts']);

        $firstSplit = $splitOrders->firstWhere('check_in_date', Carbon::parse($goodSelection[0]));
        $hitCheck = $this->actingAs($this->admin, 'admin')->postJson('/admin/tanggal/check-conflicts', [
            'dates' => [$goodSelection[0]],
            'accommodation_ids' => [$this->cabin->id],
        ])->assertStatus(200)->json();
        $this->assertCount(1, $hitCheck['conflicts']);
        $this->assertSame($firstSplit->no_pesanan, $hitCheck['conflicts'][0]['noPesanan']);
        $this->assertSame($firstSplit->malam, $hitCheck['conflicts'][0]['malam']);
    }

    public function test_admin_force_reschedule_enforces_category_quotas(): void
    {
        $origWd = $this->pickUpcomingDatesByCategory(5, 'weekday', 2);
        $origWe = $this->pickUpcomingDatesByCategory(5, 'weekend', 1);
        $origNights = array_merge($origWd, $origWe);
        sort($origNights);

        $booking = Booking::create([
            'no_pesanan' => 'LDH-ADMIN001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Budi Santoso',
            'pemesan_telp' => '081299998888',
            'pemesan_email' => 'budi@example.com',
            'nama_tamu' => 'Budi Santoso',
            'check_in_date' => $origNights[0],
            'check_out_date' => Carbon::parse(end($origNights))->addDay()->format('Y-m-d'),
            'booked_dates' => count(ReservationAvailability::groupContiguousRanges($origNights)) > 1 ? $origNights : null,
            'malam' => 3,
            'total' => 4000000,
            'metode_pembayaran' => 'BRI Virtual Account',
            'status' => 'success',
        ]);

        // Wrong mix: 3 weekdays (missing 1 weekend) -> rejected
        $wrongMix = $this->pickUpcomingDatesByCategory(35, 'weekday', 3);
        $this->actingAs($this->admin, 'admin')->postJson('/admin/pesanan/force-reschedule', [
            'booking_id' => $booking->id,
            'selected_dates' => $wrongMix,
        ])->assertStatus(400)->assertJson(['success' => false]);

        // Correct mix: 2 weekdays + 1 weekend -> accepted
        $newWd = $this->pickUpcomingDatesByCategory(35, 'weekday', 2);
        $newWe = $this->pickUpcomingDatesByCategory(35, 'weekend', 1);
        $goodMix = array_merge($newWd, $newWe);
        sort($goodMix);

        $this->actingAs($this->admin, 'admin')->postJson('/admin/pesanan/force-reschedule', [
            'booking_id' => $booking->id,
            'selected_dates' => $goodMix,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $splitBookings = Booking::where('no_pesanan', 'like', 'LDH-ADMIN001%')
            ->orderBy('check_in_date')
            ->get();
        $this->assertSame($goodMix, $splitBookings->flatMap(fn (Booking $b) => $b->nightDates())->sort()->values()->all());
        $this->assertTrue($splitBookings->every(fn (Booking $b) => $b->status === 'rescheduled'));
        $this->assertEquals(4000000.0, (float) $splitBookings->sum('total'));
    }

    public function test_ari_four_nights_non_contiguous_reschedule_becomes_four_orders_in_menu_pesanan(): void
    {
        Carbon::setTestNow('2026-12-10 10:00:00');

        // Configure explicit December/January dates:
        // 2026-12-19 = Weekend (Sabtu), 2026-12-20..22 = Highseason (3 nights)
        // New target dates: 2026-12-27 (Weekend), 2026-12-31, 2027-01-02, 2027-01-05 (Highseason), plus 2027-01-07 (Highseason)
        DateSetting::where('type', 'weekend')->update(['dates' => "Jum'at, Sabtu, 2026-12-27"]);
        DateSetting::where('type', 'highseason')->update([
            'dates' => '2026-12-20, 2026-12-21, 2026-12-22, 2026-12-31, 2027-01-02, 2027-01-05, 2027-01-07',
        ]);

        $ariUser = User::create([
            'name' => 'Ari',
            'email' => 'ari@landeuh.test',
            'phone' => '081234567890',
            'role' => 'user',
            'status' => 'approved',
            'password' => Hash::make('secret123'),
        ]);

        // Ari originally booked 4 consecutive nights: 1 Weekend (1.6jt) + 3 Highseason (3 * 1.8jt) + 1 anak (75rb * 4) = 7.300.000
        $bookingCreatedAt = Carbon::parse('2026-12-08 09:30:00');
        $ariBooking = new Booking([
            'no_pesanan' => 'LDH-ARI001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Ari',
            'pemesan_telp' => '081234567890',
            'pemesan_email' => 'ari@landeuh.test',
            'nama_tamu' => 'Ari',
            'check_in_date' => '2026-12-19',
            'check_out_date' => '2026-12-23',
            'malam' => 4,
            'tambahan_anak' => 1,
            'tambahan_dewasa' => 0,
            'total' => 7300000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'success',
        ]);
        $ariBooking->created_at = $bookingCreatedAt;
        $ariBooking->updated_at = $bookingCreatedAt;
        $ariBooking->save(['timestamps' => false]);

        // Admin checks conflict for blocking 2026-12-19..22 -> sees 1 order (4 nights)
        $conflictBefore = $this->actingAs($this->admin, 'admin')->postJson('/admin/tanggal/check-conflicts', [
            'dates' => '2026-12-19, 2026-12-20, 2026-12-21, 2026-12-22',
            'accommodation_ids' => [$this->cabin->id],
        ])->assertStatus(200)->json('conflicts');
        $this->assertCount(1, $conflictBefore);
        $this->assertSame(4, $conflictBefore[0]['malam']);

        // Admin force-reschedules Ari to 4 non-consecutive dates: 27 Des (Weekend), 31 Des, 2 Jan, 5 Jan (Highseason)
        $newDates = ['2026-12-27', '2026-12-31', '2027-01-02', '2027-01-05'];
        $res = $this->actingAs($this->admin, 'admin')->postJson('/admin/pesanan/force-reschedule', [
            'booking_id' => $ariBooking->id,
            'selected_dates' => $newDates,
        ])->assertStatus(200)
            ->assertJson([
                'success' => true,
                'split_count' => 4,
            ]);

        // Verify 4 separate orders exist in DB
        $splitOrders = Booking::where('no_pesanan', 'like', 'LDH-ARI001%')
            ->orderBy('check_in_date')
            ->get();
        $this->assertCount(4, $splitOrders);
        $this->assertSame(['LDH-ARI001', 'LDH-ARI001-2', 'LDH-ARI001-3', 'LDH-ARI001-4'], $splitOrders->pluck('no_pesanan')->all());

        $expectedStays = [
            ['ci' => '2026-12-27', 'co' => '2026-12-28', 'total' => 1675000.0, 'cat' => ['weekday' => 0, 'weekend' => 1, 'highseason' => 0]],
            ['ci' => '2026-12-31', 'co' => '2027-01-01', 'total' => 1875000.0, 'cat' => ['weekday' => 0, 'weekend' => 0, 'highseason' => 1]],
            ['ci' => '2027-01-02', 'co' => '2027-01-03', 'total' => 1875000.0, 'cat' => ['weekday' => 0, 'weekend' => 0, 'highseason' => 1]],
            ['ci' => '2027-01-05', 'co' => '2027-01-06', 'total' => 1875000.0, 'cat' => ['weekday' => 0, 'weekend' => 0, 'highseason' => 1]],
        ];

        foreach ($splitOrders as $idx => $order) {
            $this->assertSame($expectedStays[$idx]['ci'], $order->check_in_date->format('Y-m-d'));
            $this->assertSame($expectedStays[$idx]['co'], $order->check_out_date->format('Y-m-d'));
            $this->assertSame(1, (int) $order->malam);
            $this->assertNull($order->booked_dates);
            $this->assertSame('rescheduled', $order->status);
            $this->assertEquals($expectedStays[$idx]['total'], (float) $order->total);
            $this->assertSame($bookingCreatedAt->toDateTimeString(), $order->created_at->toDateTimeString());
        }
        $this->assertEquals(7300000.0, (float) $splitOrders->sum('total'));

        // Verify consolidated Email sent once with 4 PDF attachments
        Mail::assertSent(BookingSuccessMail::class, function (BookingSuccessMail $mail) {
            return $mail->hasTo('ari@landeuh.test')
                && count($mail->attachments()) === 4
                && $mail->splitBookings?->count() === 4;
        });

        // Verify Admin Data Pesanan shows 4 separate orders with accurate category counts
        $adminPesananRes = $this->actingAs($this->admin, 'admin')->get(route('admin.pesanan.index'))->assertStatus(200);
        $formatted = collect($adminPesananRes->viewData('formattedBookings'));
        $this->assertCount(4, $formatted);
        foreach ($expectedStays as $idx => $expected) {
            $this->assertSame(1, $formatted[$idx]['malam']);
            $this->assertSame($expected['ci'], $formatted[$idx]['checkInRaw']);
            $this->assertSame($expected['cat'], $formatted[$idx]['categoryCounts']);
        }

        // Verify User Pesanan Saya also shows 4 separate orders
        $userPesananRes = $this->actingAs($ariUser)->get(route('pesanan.index'))->assertStatus(200);
        $this->assertCount(4, $userPesananRes->viewData('bookings'));

        // Verify original dates have 0 conflicts now
        $conflictAfter = $this->actingAs($this->admin, 'admin')->postJson('/admin/tanggal/check-conflicts', [
            'dates' => '2026-12-19, 2026-12-20, 2026-12-21, 2026-12-22',
            'accommodation_ids' => [$this->cabin->id],
        ])->assertStatus(200)->json('conflicts');
        $this->assertCount(0, $conflictAfter);

        // Verify blocking 2027-01-02 ONLY conflicts with LDH-ARI001-3, and force-rescheduling it leaves the other 3 untouched
        $jan2Conflict = $this->actingAs($this->admin, 'admin')->postJson('/admin/tanggal/check-conflicts', [
            'dates' => '2027-01-02',
            'accommodation_ids' => [$this->cabin->id],
        ])->assertStatus(200)->json('conflicts');
        $this->assertCount(1, $jan2Conflict);
        $this->assertSame('LDH-ARI001-3', $jan2Conflict[0]['noPesanan']);

        $this->actingAs($this->admin, 'admin')->postJson('/admin/pesanan/force-reschedule', [
            'booking_id' => $splitOrders[2]->id,
            'selected_dates' => ['2027-01-07'],
        ])->assertStatus(200)->assertJson(['success' => true, 'split_count' => 1]);

        $this->assertSame('2027-01-07', $splitOrders[2]->fresh()->check_in_date->format('Y-m-d'));
        $this->assertSame('2026-12-27', $splitOrders[0]->fresh()->check_in_date->format('Y-m-d'));
    }

    public function test_partial_contiguous_and_fully_contiguous_reschedules_split_only_at_gaps(): void
    {
        Carbon::setTestNow('2026-12-10 10:00:00');
        DateSetting::where('type', 'weekend')->update(['dates' => "Jum'at, Sabtu, 2026-12-27"]);
        DateSetting::where('type', 'highseason')->update([
            'dates' => '2026-12-20, 2026-12-21, 2026-12-22, 2026-12-28, 2026-12-29, 2026-12-30, 2027-01-02, 2027-01-05',
        ]);

        // Booking 1: partial contiguous (27-28 Des = 2 nights together, 2 Jan = 1 night, 5 Jan = 1 night -> 3 orders)
        $partial = Booking::create([
            'no_pesanan' => 'LDH-PARTIAL001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Partial Guest',
            'pemesan_telp' => '081111111111',
            'pemesan_email' => 'partial@example.com',
            'nama_tamu' => 'Partial Guest',
            'check_in_date' => '2026-12-19',
            'check_out_date' => '2026-12-23',
            'malam' => 4,
            'total' => 7000000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'success',
        ]);

        $this->actingAs($this->admin, 'admin')->postJson('/admin/pesanan/force-reschedule', [
            'booking_id' => $partial->id,
            'selected_dates' => ['2026-12-27', '2026-12-28', '2027-01-02', '2027-01-05'],
        ])->assertStatus(200)->assertJson(['success' => true, 'split_count' => 3]);

        $partialOrders = Booking::where('no_pesanan', 'like', 'LDH-PARTIAL001%')->orderBy('check_in_date')->get();
        $this->assertCount(3, $partialOrders);
        $this->assertSame([2, 1, 1], $partialOrders->pluck('malam')->map(fn ($m) => (int) $m)->all());
        $this->assertSame('2026-12-27', $partialOrders[0]->check_in_date->format('Y-m-d'));
        $this->assertSame('2026-12-29', $partialOrders[0]->check_out_date->format('Y-m-d'));
        $this->assertEquals(7000000.0, (float) $partialOrders->sum('total'));

        // Booking 2: contiguous reschedule on a 2nd unit -> remains 1 order
        $cabin2 = Accommodation::create([
            'judul' => 'Cabin 2',
            'jenis' => 'Cabin',
            'kasur' => 'Double Bed',
            'merokok' => false,
            'fasilitas' => ['AC'],
            'makanan' => ['Teh'],
            'max_orang' => 4,
            'catatan' => [],
            'slot' => 1,
            'harga_weekday' => 1200000,
            'harga_weekend' => 1600000,
            'harga_highseason' => 1800000,
            'gambar' => [],
            'blocked_dates' => [],
        ]);

        $contig = Booking::create([
            'no_pesanan' => 'LDH-CONTIG001',
            'accommodation_id' => $cabin2->id,
            'pemesan_nama' => 'Contig Guest',
            'pemesan_telp' => '081222222222',
            'pemesan_email' => 'contig@example.com',
            'nama_tamu' => 'Contig Guest',
            'check_in_date' => '2026-12-19',
            'check_out_date' => '2026-12-23',
            'malam' => 4,
            'total' => 7000000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'success',
        ]);

        $this->actingAs($this->admin, 'admin')->postJson('/admin/pesanan/force-reschedule', [
            'booking_id' => $contig->id,
            'selected_dates' => ['2026-12-27', '2026-12-28', '2026-12-29', '2026-12-30'],
        ])->assertStatus(200)->assertJson(['success' => true, 'split_count' => 1]);

        $this->assertCount(1, Booking::where('no_pesanan', 'like', 'LDH-CONTIG001%')->get());
    }

    public function test_admin_menu_pesanan_defaults_to_newest_booking_date_sort_even_after_reschedule_splits(): void
    {
        Carbon::setTestNow('2026-12-11 14:00:00');
        DateSetting::where('type', 'weekend')->update(['dates' => "Jum'at, Sabtu, 2026-12-27"]);
        DateSetting::where('type', 'highseason')->update([
            'dates' => '2026-12-20, 2026-12-21, 2026-12-22, 2026-12-31, 2027-01-02, 2027-01-05',
        ]);

        $createAt = function (array $attrs, string $timestamp): Booking {
            $b = new Booking($attrs);
            $b->created_at = Carbon::parse($timestamp);
            $b->updated_at = Carbon::parse($timestamp);
            $b->save(['timestamps' => false]);
            return $b;
        };

        // 1. Ari ordered earliest (Dec 1)
        $ari = $createAt([
            'no_pesanan' => 'LDH-ARI001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Ari Pertama',
            'pemesan_telp' => '08111111111',
            'pemesan_email' => 'ari@example.com',
            'nama_tamu' => 'Ari Pertama',
            'check_in_date' => '2026-12-19',
            'check_out_date' => '2026-12-23',
            'malam' => 4,
            'total' => 7000000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'success',
        ], '2026-12-01 09:00:00');

        // 2. Budi ordered second (Dec 5)
        $createAt([
            'no_pesanan' => 'LDH-BUDI001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Budi Kedua',
            'pemesan_telp' => '08222222222',
            'pemesan_email' => 'budi@example.com',
            'nama_tamu' => 'Budi Kedua',
            'check_in_date' => '2026-12-14',
            'check_out_date' => '2026-12-15',
            'malam' => 1,
            'total' => 1200000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'success',
        ], '2026-12-05 15:00:00');

        // 3. Citra ordered newest (Dec 10)
        $createAt([
            'no_pesanan' => 'LDH-CITRA001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Citra Terbaru',
            'pemesan_telp' => '08333333333',
            'pemesan_email' => 'citra@example.com',
            'nama_tamu' => 'Citra Terbaru',
            'check_in_date' => '2026-12-16',
            'check_out_date' => '2026-12-17',
            'malam' => 1,
            'total' => 1200000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'success',
        ], '2026-12-10 11:00:00');

        // Admin reschedules Ari's old order on Dec 11 -> must NOT jump above Citra & Budi!
        $this->actingAs($this->admin, 'admin')->postJson('/admin/pesanan/force-reschedule', [
            'booking_id' => $ari->id,
            'selected_dates' => ['2026-12-27', '2026-12-31', '2027-01-02', '2027-01-05'],
        ])->assertStatus(200);

        $res = $this->actingAs($this->admin, 'admin')->get(route('admin.pesanan.index'))->assertStatus(200);
        $res->assertSee('data-display="Urutkan">Terbaru', false);
        $res->assertSee("sortMode = 'tanggal-desc'", false);

        $rows = collect($res->viewData('formattedBookings'));
        $this->assertSame([
            'LDH-CITRA001',
            'LDH-BUDI001',
            'LDH-ARI001',
            'LDH-ARI001-2',
            'LDH-ARI001-3',
            'LDH-ARI001-4',
        ], $rows->pluck('noPesanan')->all());
    }

    public function test_corporate_non_contiguous_reschedule_splits_and_allocates_pax_totals(): void
    {
        Carbon::setTestNow('2026-12-10 10:00:00');
        DateSetting::where('type', 'weekend')->update(['dates' => "Jum'at, Sabtu, 2026-12-27"]);
        DateSetting::where('type', 'highseason')->update(['dates' => '2026-12-20, 2026-12-31']);

        // 1 Weekend (500k * 25 = 12.5M) + 1 Highseason (600k * 25 = 15M) = 27.5M
        $corpBooking = Booking::create([
            'no_pesanan' => 'LDH-CORP001',
            'corporate_package_id' => $this->corpPackage->id,
            'pemesan_nama' => 'PT Maju Terus',
            'pemesan_telp' => '08199999999',
            'pemesan_email' => 'corp@example.com',
            'nama_tamu' => 'PT Maju Terus',
            'check_in_date' => '2026-12-19',
            'check_out_date' => '2026-12-21',
            'malam' => 2,
            'jumlah_pax' => 25,
            'total' => 27500000,
            'metode_pembayaran' => 'Mandiri Virtual Account',
            'status' => 'success',
        ]);

        $this->actingAs($this->admin, 'admin')->postJson('/admin/pesanan/force-reschedule', [
            'booking_id' => $corpBooking->id,
            'selected_dates' => ['2026-12-27', '2026-12-31'],
        ])->assertStatus(200)->assertJson(['success' => true, 'split_count' => 2]);

        $corpSplits = Booking::where('no_pesanan', 'like', 'LDH-CORP001%')->orderBy('check_in_date')->get();
        $this->assertCount(2, $corpSplits);
        $this->assertEquals(12500000.0, (float) $corpSplits[0]->total);
        $this->assertEquals(15000000.0, (float) $corpSplits[1]->total);
        $this->assertSame(25, (int) $corpSplits[1]->jumlah_pax);
    }

    public function test_guest_pesanan_saya_and_konfirmasi_flow_supports_non_contiguous_split_and_displays_siblings(): void
    {
        Carbon::setTestNow('2026-12-10 10:00:00');
        DateSetting::where('type', 'weekend')->update(['dates' => "Jum'at, Sabtu, 2026-12-27"]);
        DateSetting::where('type', 'highseason')->update([
            'dates' => '2026-12-20, 2026-12-21, 2026-12-22, 2026-12-31, 2027-01-02, 2027-01-05',
        ]);

        $guest = User::create([
            'name' => 'Tamu Reschedule',
            'email' => 'guest-resched@landeuh.test',
            'phone' => '081234567891',
            'role' => 'user',
            'status' => 'approved',
            'password' => Hash::make('secret123'),
        ]);

        $booking = Booking::create([
            'no_pesanan' => 'LDH-GUEST001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Tamu Reschedule',
            'pemesan_telp' => '081234567891',
            'pemesan_email' => 'guest-resched@landeuh.test',
            'nama_tamu' => 'Tamu Reschedule',
            'check_in_date' => '2026-12-19',
            'check_out_date' => '2026-12-23',
            'malam' => 4,
            'total' => 7000000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'success',
        ]);

        // 1. Both /pesanan and /reservasi/konfirmasi pages render cleanly and load shared reschedule picker
        $this->actingAs($guest)->get(route('pesanan.index'))
            ->assertStatus(200)
            ->assertSee('LandeuhReschedulePicker', false);

        $this->get('/reservasi/konfirmasi?booking_no=' . $booking->no_pesanan . '&status=success')
            ->assertStatus(200)
            ->assertSee('LandeuhReschedulePicker', false);

        // 2. Guest submits non-contiguous reschedule from Pesanan Saya / Konfirmasi
        $this->actingAs($guest)->postJson('/reservasi/reschedule', [
            'no_pesanan' => $booking->no_pesanan,
            'selected_dates' => ['2026-12-27', '2026-12-31', '2027-01-02', '2027-01-05'],
        ])->assertStatus(200)->assertJson(['success' => true]);

        $booking->refresh();
        $this->assertSame('reschedule_pending', $booking->status);

        // While pending, /reservasi/konfirmasi exposes pending reschedule dates in session bootstrap
        $this->get('/reservasi/konfirmasi?booking_no=' . $booking->no_pesanan . '&status=success')
            ->assertStatus(200)
            ->assertSee('res_pending_resched_dates', false)
            ->assertSee('2026-12-27', false);

        // 3. Admin approves in Data Ajuan Reschedule -> splits into 4 contiguous orders
        $this->actingAs($this->admin, 'admin')->postJson('/reservasi/update-status', [
            'no_pesanan' => $booking->no_pesanan,
            'status' => 'rescheduled',
        ])->assertStatus(200)->assertJson([
            'success' => true,
            'split_count' => 4,
        ]);

        // 4. Guest visits /pesanan -> sees all 4 separate orders
        $pesananRes = $this->actingAs($guest)->get(route('pesanan.index'))->assertStatus(200);
        $this->assertCount(4, $pesananRes->viewData('bookings'));

        // 5. Guest visits /reservasi/konfirmasi with original booking_no (even with stale &status=success) -> sees split siblings card
        $konfirmasiRes = $this->get('/reservasi/konfirmasi?booking_no=' . $booking->no_pesanan . '&status=success')
            ->assertStatus(200)
            ->assertSee('Jadwal Terpecah Menjadi 4 Pesanan')
            ->assertSee('LDH-GUEST001-2')
            ->assertSee('LDH-GUEST001-3')
            ->assertSee('LDH-GUEST001-4');
        $this->assertCount(4, $konfirmasiRes->viewData('splitSiblings'));
    }
}
