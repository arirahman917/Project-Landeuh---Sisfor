<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\CorporatePackage;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ReservationBackNavigationTest extends TestCase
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
            'kasur' => 'Double Bed',
            'merokok' => false,
            'fasilitas' => ['AC', 'WiFi'],
            'makanan' => ['Teh & Kopi'],
            'max_orang' => 4,
            'catatan' => ['Check-in 14.00'],
            'slot' => 1,
            'harga_weekday' => 1200000,
            'harga_weekend' => 1600000,
            'harga_highseason' => 1800000,
            'gambar' => ['images/akomodasi/cabin1/a.webp'],
        ]);

        $this->corporatePackage = CorporatePackage::create([
            'judul' => 'Paket Fullboard Cabin',
            'jenis' => 'Corporate Cabin',
            'jenis_akomodasi' => 'Cabin',
            'accommodation_ids' => [$this->cabin->id],
            'fasilitas' => ['Fullboard'],
            'makanan' => ['3x Makan'],
            'max_orang' => 150,
            'catatan' => ['Minimal 25 pax'],
            'slot' => 8,
            'harga_weekday' => 500000,
            'harga_weekend' => 500000,
            'harga_highseason' => 500000,
            'gambar' => ['images/akomodasi/cabin1/a.webp'],
        ]);
    }

    public function test_metode_back_link_points_to_overview_with_booking_context_for_regular_and_corporate(): void
    {
        $regularBooking = Booking::create([
            'no_pesanan' => 'LDH-REG001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Ari Rahman',
            'pemesan_telp' => '081234567890',
            'pemesan_email' => 'ari@example.com',
            'nama_tamu' => 'Ari Rahman',
            'check_in_date' => '2026-12-08',
            'check_out_date' => '2026-12-10',
            'malam' => 2,
            'tambahan_anak' => 0,
            'tambahan_dewasa' => 0,
            'total' => 2400000,
            'metode_pembayaran' => 'pending',
            'payment_expired_at' => Carbon::now()->addMinutes(30),
            'status' => 'pending',
        ]);

        $res = $this->get('/reservasi/metode-pembayaran/' . $this->cabin->id . '?booking_no=' . $regularBooking->no_pesanan);
        $res->assertStatus(200);
        $html = $res->getContent();
        $this->assertMatchesRegularExpression(
            '/<a\s+href="[^"]*\/reservasi\/overview\/' . $this->cabin->id . '\?[^"]*malam=2[^"]*checkin=2026-12-08[^"]*booking_no=LDH-REG001[^"]*"\s+id="btnBackToOverview"/',
            $html
        );
        $this->assertStringNotContainsString('<a href="/pesanan" class="pay-back">', $html);

        $corpBooking = Booking::create([
            'no_pesanan' => 'LDH-CORP01',
            'corporate_package_id' => $this->corporatePackage->id,
            'pemesan_nama' => 'Tim HRD',
            'pemesan_telp' => '081234567891',
            'pemesan_email' => 'hrd@example.com',
            'nama_tamu' => 'Tim HRD',
            'check_in_date' => '2026-12-14',
            'check_out_date' => '2026-12-15',
            'malam' => 1,
            'jumlah_pax' => 35,
            'tambahan_anak' => 0,
            'tambahan_dewasa' => 0,
            'total' => 17500000,
            'metode_pembayaran' => 'pending',
            'payment_expired_at' => Carbon::now()->addMinutes(30),
            'status' => 'pending',
        ]);

        $corpRes = $this->get('/reservasi/metode-pembayaran/' . $this->corporatePackage->id . '?booking_no=' . $corpBooking->no_pesanan . '&is_corporate=1');
        $corpRes->assertStatus(200);
        $corpHtml = $corpRes->getContent();
        $this->assertMatchesRegularExpression(
            '/<a\s+href="[^"]*\/reservasi\/overview\/' . $this->corporatePackage->id . '\?[^"]*booking_no=LDH-CORP01[^"]*is_corporate=1[^"]*pax=35[^"]*"\s+id="btnBackToOverview"/',
            $corpHtml
        );
    }

    public function test_overview_with_pending_booking_hydrates_form_excludes_own_slot_and_renders_leave_modal(): void
    {
        $booking = Booking::create([
            'no_pesanan' => 'LDH-OVW001',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Ari Rahman',
            'pemesan_telp' => '+6285795016378',
            'pemesan_email' => 'ari@example.com',
            'nama_tamu' => 'Budi Tamu',
            'check_in_date' => '2026-12-08',
            'check_out_date' => '2026-12-09',
            'malam' => 1,
            'tambahan_anak' => 1,
            'tambahan_dewasa' => 2,
            'total' => 1475000,
            'metode_pembayaran' => 'pending',
            'payment_expired_at' => Carbon::now()->addMinutes(30),
            'status' => 'pending',
        ]);

        $res = $this->get('/reservasi/overview/' . $this->cabin->id . '?malam=1&checkin=2026-12-08&booking_no=' . $booking->no_pesanan);
        $res->assertStatus(200);

        $html = $res->getContent();
        $res->assertSee('<strong id="sisaKamar">1</strong>', false);
        $res->assertSee('id="btnOverviewBack"', false);
        $res->assertSee('id="modalKonfirmasiKembali"', false);
        $res->assertSee('Ingin pilih kamar lain?', false);
        $res->assertSee('Lihat Kamar Lain', false);
        $res->assertSee('Lanjut Pesan', false);
        $res->assertSee('LDH-OVW001', false);
        $res->assertSee('Budi Tamu', false);

        // Verify left button appears before right button in modal DOM order
        $leavePos = strpos($html, 'id="btnLeaveOverview"');
        $stayPos = strpos($html, 'id="btnStayOverview"');
        $this->assertNotFalse($leavePos);
        $this->assertNotFalse($stayPos);
        $this->assertLessThan($stayPos, $leavePos);
    }

    public function test_resubmitting_overview_updates_existing_pending_booking_without_self_blocking_or_duplicate(): void
    {
        $first = $this->postJson('/reservasi/store', [
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Ari Rahman',
            'pemesan_telp' => '085795016378',
            'pemesan_email' => 'ari@example.com',
            'nama_tamu' => 'Ari Rahman',
            'check_in_date' => 'Selasa, 8 Desember 2026',
            'malam' => 1,
            'tambahan_anak' => 0,
            'tambahan_dewasa' => 0,
            'total' => 'IDR 1.200.000',
            'metode_pembayaran' => 'pending',
        ])->assertStatus(200);

        $bookingNo = $first->json('booking.no_pesanan');
        $this->assertNotEmpty($bookingNo);

        // User1 goes back from metode to overview, edits guest name & extra adult, and submits again
        $second = $this->postJson('/reservasi/store', [
            'booking_no' => $bookingNo,
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Ari Rahman',
            'pemesan_telp' => '085795016378',
            'pemesan_email' => 'ari@example.com',
            'nama_tamu' => 'Tamu Baru',
            'check_in_date' => 'Selasa, 8 Desember 2026',
            'malam' => 1,
            'tambahan_anak' => 0,
            'tambahan_dewasa' => 1,
            'total' => 'IDR 1.300.000',
            'metode_pembayaran' => 'pending',
        ])->assertStatus(200);

        $this->assertSame($bookingNo, $second->json('booking.no_pesanan'));
        $this->assertSame(1, Booking::count());

        $updated = Booking::where('no_pesanan', $bookingNo)->firstOrFail();
        $this->assertSame('Tamu Baru', $updated->nama_tamu);
        $this->assertSame(1, (int) $updated->tambahan_dewasa);
        $this->assertSame(1300000, (int) round((float) $updated->total));

        // User2 without booking_no is still blocked for the same date
        $this->postJson('/reservasi/store', [
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'User Dua',
            'pemesan_telp' => '081299998888',
            'pemesan_email' => 'user2@example.com',
            'nama_tamu' => 'User Dua',
            'check_in_date' => 'Selasa, 8 Desember 2026',
            'malam' => 1,
            'total' => 'IDR 1.200.000',
            'metode_pembayaran' => 'pending',
        ])->assertStatus(400);
    }

    public function test_cancelling_pending_booking_from_overview_frees_date_for_another_user(): void
    {
        $user1Res = $this->postJson('/reservasi/store', [
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'User Satu',
            'pemesan_telp' => '081211112222',
            'pemesan_email' => 'user1@example.com',
            'nama_tamu' => 'User Satu',
            'check_in_date' => 'Selasa, 8 Desember 2026',
            'malam' => 1,
            'total' => 'IDR 1.200.000',
            'metode_pembayaran' => 'pending',
        ])->assertStatus(200);

        $user1BookingNo = $user1Res->json('booking.no_pesanan');

        // User2 is blocked while User1 is pending
        $this->postJson('/reservasi/store', [
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'User Dua',
            'pemesan_telp' => '081233334444',
            'pemesan_email' => 'user2@example.com',
            'nama_tamu' => 'User Dua',
            'check_in_date' => 'Selasa, 8 Desember 2026',
            'malam' => 1,
            'total' => 'IDR 1.200.000',
            'metode_pembayaran' => 'pending',
        ])->assertStatus(400);

        // User1 clicks "Lihat Kamar Lain" in overview modal -> marks pending booking as failed
        $this->postJson('/reservasi/update-status', [
            'no_pesanan' => $user1BookingNo,
            'status' => 'failed',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->assertSame('failed', Booking::where('no_pesanan', $user1BookingNo)->value('status'));

        // User2 can now immediately book December 8
        $this->postJson('/reservasi/store', [
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'User Dua',
            'pemesan_telp' => '081233334444',
            'pemesan_email' => 'user2@example.com',
            'nama_tamu' => 'User Dua',
            'check_in_date' => 'Selasa, 8 Desember 2026',
            'malam' => 1,
            'total' => 'IDR 1.200.000',
            'metode_pembayaran' => 'pending',
        ])->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_non_admin_cannot_cancel_already_paid_booking_via_update_status(): void
    {
        $paid = Booking::create([
            'no_pesanan' => 'LDH-PAID01',
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'Tamu Lunas',
            'pemesan_telp' => '081200001111',
            'pemesan_email' => 'paid@example.com',
            'nama_tamu' => 'Tamu Lunas',
            'check_in_date' => '2026-12-08',
            'check_out_date' => '2026-12-09',
            'malam' => 1,
            'total' => 1200000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'success',
        ]);

        $this->postJson('/reservasi/update-status', [
            'no_pesanan' => $paid->no_pesanan,
            'status' => 'failed',
        ])->assertStatus(400)->assertJson(['success' => false]);

        $this->assertSame('success', $paid->fresh()->status);
    }

    public function test_entering_overview_immediately_creates_pending_booking_reuses_draft_on_reload_and_cancels_cleanly(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');

        // User 1 enters overview -> booking is created immediately with status 'pending'
        $firstVisit = $this->get('/reservasi/overview/' . $this->cabin->id . '?malam=1&checkin=2026-12-08')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 1)
            ->assertViewHas('isDraftSubmitted', false);

        $pending = Booking::where('accommodation_id', $this->cabin->id)->firstOrFail();
        $this->assertSame('pending', $pending->status);
        $this->assertSame(1, Booking::count());
        $firstVisit->assertSee($pending->no_pesanan, false);

        // Reloading overview in the same session reuses the same pending booking without creating duplicates
        $this->get('/reservasi/overview/' . $this->cabin->id . '?malam=1&checkin=2026-12-08')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 1)
            ->assertViewHas('isDraftSubmitted', false);
        $this->assertSame(1, Booking::count());

        // Another user (fresh session) sees slot locked on overview and cannot store for 2026-12-08
        $this->flushSession();
        $secondVisit = $this->get('/reservasi/overview/' . $this->cabin->id . '?malam=1&checkin=2026-12-08')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 0);
        $secondVisit->assertSee('id="overviewSlotAlert"', false);
        $this->assertSame(1, Booking::count());

        $this->postJson('/reservasi/store', [
            'accommodation_id' => $this->cabin->id,
            'pemesan_nama' => 'User Dua',
            'pemesan_telp' => '081233334444',
            'pemesan_email' => 'user2@example.com',
            'nama_tamu' => 'User Dua',
            'check_in_date' => '2026-12-08',
            'malam' => 1,
            'total' => 1200000,
            'metode_pembayaran' => 'pending',
        ])->assertStatus(400);

        // User 1 clicks "Lihat Kamar Lain" (failed) -> unlocks immediately for User 2
        $this->postJson('/reservasi/update-status', [
            'no_pesanan' => $pending->no_pesanan,
            'status' => 'failed',
        ])->assertStatus(200);

        $this->get('/reservasi/overview/' . $this->cabin->id . '?malam=1&checkin=2026-12-08')
            ->assertStatus(200)
            ->assertViewHas('remainingSlots', 1);
        $this->assertSame(2, Booking::count());

        Carbon::setTestNow();
    }
}
