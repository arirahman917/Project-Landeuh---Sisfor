<?php

namespace Tests\Feature;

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

        // Set weekend = Jum'at, Sabtu; Highseason = specific future dates
        DateSetting::create([
            'type' => 'weekday',
            'name' => 'Weekday',
            'dates' => "Minggu, Senin, Selasa, Rabu, Kamis",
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
        foreach (['LDH-QUOTA001', 'LDH-ADMIN001'] as $no) {
            $path = public_path("invoices/Invoice_{$no}.pdf");
            if (file_exists($path)) {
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

    public function test_user_reschedule_enforces_exact_category_quotas_and_allows_non_contiguous_dates_without_blocking_gaps(): void
    {
        $settings = DateSetting::all();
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

        // 3. Approve reschedule as admin
        $this->actingAs($this->admin)->postJson('/reservasi/update-status', [
            'no_pesanan' => $booking->no_pesanan,
            'status' => 'rescheduled',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $booking->refresh();
        $this->assertSame('rescheduled', $booking->status);
        $this->assertSame($goodSelection, $booking->nightDates());

        // 4. Verify selected nights are locked, while gap dates between them stay AVAILABLE!
        $bookedRes = $this->getJson("/reservasi/booked-dates/{$this->cabin->id}")->assertStatus(200)->json();
        $bookedDates = $bookedRes['booked_dates'];

        foreach ($goodSelection as $occupied) {
            $this->assertContains($occupied, $bookedDates, "Selected night {$occupied} must be blocked.");
        }

        // Find a gap date between min and max of goodSelection that was NOT selected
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

        // 5. Verify checkConflicts only triggers on actual booked nights, NOT gap dates!
        $gapCheck = $this->actingAs($this->admin)->postJson('/admin/tanggal/check-conflicts', [
            'dates' => [$gaps[0]],
            'accommodation_ids' => [$this->cabin->id],
        ])->assertStatus(200)->json();
        $this->assertCount(0, $gapCheck['conflicts']);

        $hitCheck = $this->actingAs($this->admin)->postJson('/admin/tanggal/check-conflicts', [
            'dates' => [$goodSelection[0]],
            'accommodation_ids' => [$this->cabin->id],
        ])->assertStatus(200)->json();
        $this->assertCount(1, $hitCheck['conflicts']);
        $this->assertSame(6, $hitCheck['conflicts'][0]['malam']);
        $this->assertSame(['weekday' => 2, 'weekend' => 1, 'highseason' => 3], $hitCheck['conflicts'][0]['category_counts']);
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
        $this->actingAs($this->admin)->postJson('/admin/pesanan/force-reschedule', [
            'booking_id' => $booking->id,
            'selected_dates' => $wrongMix,
        ])->assertStatus(400)->assertJson(['success' => false]);

        // Correct mix: 2 weekdays + 1 weekend -> accepted
        $newWd = $this->pickUpcomingDatesByCategory(35, 'weekday', 2);
        $newWe = $this->pickUpcomingDatesByCategory(35, 'weekend', 1);
        $goodMix = array_merge($newWd, $newWe);
        sort($goodMix);

        $this->actingAs($this->admin)->postJson('/admin/pesanan/force-reschedule', [
            'booking_id' => $booking->id,
            'selected_dates' => $goodMix,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $booking->refresh();
        $this->assertSame('rescheduled', $booking->status);
        $this->assertSame($goodMix, $booking->nightDates());
    }
}
