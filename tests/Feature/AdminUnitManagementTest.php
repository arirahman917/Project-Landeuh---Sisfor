<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminUnitManagementTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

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
            $table->unsignedBigInteger('accommodation_id')->nullable();
            $table->unsignedBigInteger('corporate_package_id')->nullable();
            $table->string('pemesan_nama')->nullable();
            $table->string('pemesan_telp')->nullable();
            $table->string('pemesan_email')->nullable();
            $table->string('nama_tamu')->nullable();
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->integer('malam')->default(1);
            $table->decimal('total', 12, 2)->default(0);
            $table->string('metode_pembayaran')->default('pending');
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-unit@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);
    }

    public function test_admin_unit_page_omits_smoking_field_and_includes_modern_alert_modal(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.unit.index'));

        $response->assertStatus(200);
        $response->assertSee('Tambah Kamar');
        $response->assertSee('modalAdminAlert');
        $response->assertSee('showAdminAlertModal');
        $response->assertSee('btnAddTambahUnitFasilitas');
        $response->assertSee('btnAddEditUnitFasilitas');
        $response->assertDontSee('Pisahkan setiap fasilitas dengan tanda titik koma');
        $response->assertDontSee('Boleh Merokok di Kamar');
        $response->assertDontSee('tambah_merokok');
        $response->assertDontSee('edit_merokok');

        $unitViewFiles = [
            resource_path('views/admin/unit/index.blade.php'),
            resource_path('views/admin/unit/_modal-tambah.blade.php'),
            resource_path('views/admin/unit/_modal-edit.blade.php'),
            resource_path('views/admin/unit/_dynamic-list-fields.blade.php'),
        ];

        foreach ($unitViewFiles as $filePath) {
            $contents = file_get_contents($filePath);
            $this->assertNotFalse($contents);
            $this->assertDoesNotMatchRegularExpression('/\balert\s*\(/', $contents, "Native alert() found in {$filePath}");
        }
    }

    public function test_store_accommodation_succeeds_without_smoking_or_kasur_fields(): void
    {
        $response = $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.unit.store'), [
                'judul' => 'Simulasi Cabin 1',
                'jenis' => 'Cabin',
                'fasilitas' => 'TV; AC; Balkon',
                'makanan' => 'Air Mineral; Kopi',
                'catatan' => 'Check-in pukul 14.00',
                'max_orang' => 4,
                'slot' => 2,
                'harga_weekday' => 850000,
                'harga_weekend' => 1100000,
                'harga_highseason' => 1350000,
            ]);

        $response->assertStatus(200)->assertJson(['success' => true]);

        $unit = Accommodation::where('judul', 'Simulasi Cabin 1')->first();
        $this->assertNotNull($unit);
        $this->assertSame('Cabin', $unit->jenis);
        $this->assertSame('', $unit->kasur);
        $this->assertFalse($unit->merokok);
        $this->assertSame(['TV', 'AC', 'Balkon'], $unit->fasilitas);
    }

    public function test_store_accommodation_validates_required_fields(): void
    {
        $response = $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.unit.store'), [
                'judul' => 'Simulasi Tanpa Jenis',
                'jenis' => '',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['jenis'])
            ->assertJsonFragment(['jenis' => ['Jenis Akomodasi wajib dipilih.']]);
    }

    public function test_update_accommodation_succeeds_without_smoking_field(): void
    {
        $unit = Accommodation::create([
            'judul' => 'Cabin Lama',
            'jenis' => 'Cabin',
            'kasur' => 'Queen Bed',
            'merokok' => false,
            'fasilitas' => ['AC'],
            'makanan' => ['Teh'],
            'max_orang' => 4,
            'catatan' => [],
            'slot' => 1,
            'harga_weekday' => 1000000,
            'harga_weekend' => 1200000,
            'harga_highseason' => 1500000,
            'gambar' => ['images/akomodasi/cabin1/a.webp'],
        ]);

        $response = $this->actingAs($this->admin, 'admin')
            ->putJson(route('admin.unit.update', $unit->id), [
                'judul' => 'Cabin Baru',
                'jenis' => 'Rumah Industrial',
                'kasur' => 'King Bed',
                'fasilitas' => 'AC; TV',
                'makanan' => 'Kopi',
                'catatan' => '',
                'max_orang' => 5,
                'slot' => 2,
                'harga_weekday' => 1100000,
                'harga_weekend' => 1300000,
                'harga_highseason' => 1600000,
                'existing_gambar' => ['images/akomodasi/cabin1/a.webp'],
            ]);

        $response->assertStatus(200)->assertJson(['success' => true]);

        $unit->refresh();
        $this->assertSame('Cabin Baru', $unit->judul);
        $this->assertSame('Rumah Industrial', $unit->jenis);
        $this->assertSame('King Bed', $unit->kasur);
        $this->assertFalse($unit->merokok);
    }

    public function test_admin_unit_booked_dates_accordion_defaults_to_collapsed(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.unit.index'));

        $response->assertStatus(200);
        $response->assertSee('const isOpen = false;', false);
        $response->assertDontSee('currentMonthKey', false);
        $response->assertDontSee('isFirstGroup', false);
    }

    public function test_store_and_update_accommodation_support_per_item_arrays_and_clearing(): void
    {
        $storeResponse = $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.unit.store'), [
                'judul' => 'Cabin Array Test',
                'jenis' => 'Cabin',
                'kasur' => '2 Double Bed (160x200)',
                'fasilitas' => ['2 Double Bed (160x200)', '  1 Bean Bag  ', '', 'Kamar Mandi; Private'],
                'makanan' => ['1 Teko Pemanas Listrik', 'Teh, Gula, & Kopi'],
                'catatan' => ['Anak di bawah umur 5 tahun Free'],
                'max_orang' => 4,
                'slot' => 1,
                'harga_weekday' => 900000,
                'harga_weekend' => 1200000,
                'harga_highseason' => 1500000,
            ]);

        $storeResponse->assertStatus(200)->assertJson(['success' => true]);

        $unit = Accommodation::where('judul', 'Cabin Array Test')->firstOrFail();
        $this->assertSame(['2 Double Bed (160x200)', '1 Bean Bag', 'Kamar Mandi; Private'], $unit->fasilitas);
        $this->assertSame(['1 Teko Pemanas Listrik', 'Teh, Gula, & Kopi'], $unit->makanan);
        $this->assertSame(['Anak di bawah umur 5 tahun Free'], $unit->catatan);

        // Clearing all items (empty string sent by FormData when list has 0 rows) must clear JSON arrays
        $updateResponse = $this->actingAs($this->admin, 'admin')
            ->putJson(route('admin.unit.update', $unit->id), [
                'judul' => 'Cabin Array Test',
                'jenis' => 'Cabin',
                'kasur' => '2 Double Bed (160x200)',
                'fasilitas' => ['AC', 'WiFi'],
                'makanan' => '',
                'catatan' => '',
                'max_orang' => 4,
                'slot' => 1,
                'harga_weekday' => 900000,
                'harga_weekend' => 1200000,
                'harga_highseason' => 1500000,
                'existing_gambar' => ['images/akomodasi/cabin1/a.webp'],
            ]);

        $updateResponse->assertStatus(200)->assertJson(['success' => true]);

        $unit->refresh();
        $this->assertSame(['AC', 'WiFi'], $unit->fasilitas);
        $this->assertSame([], $unit->makanan);
        $this->assertSame([], $unit->catatan);
    }
}
