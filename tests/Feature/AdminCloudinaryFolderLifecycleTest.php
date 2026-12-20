<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\CorporatePackage;
use App\Models\User;
use App\Services\CloudinaryMediaService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class AdminCloudinaryFolderLifecycleTest extends TestCase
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
            $table->string('kasur')->default('');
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

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-cld@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);
    }

    public function test_unit_store_update_rename_and_destroy_sync_cloudinary_folders(): void
    {
        $mock = Mockery::mock(CloudinaryMediaService::class)->makePartial();
        $this->app->instance(CloudinaryMediaService::class, $mock);

        $file1 = UploadedFile::fake()->image('room1.jpg');
        $url1 = 'https://res.cloudinary.com/alt2bswp/image/upload/v100/room1.webp';
        $url2 = 'https://res.cloudinary.com/alt2bswp/image/upload/v101/room2.webp';

        $mock->shouldReceive('uploadUploadedFiles')
            ->once()
            ->with(Mockery::type('array'), CloudinaryMediaService::ROOT_ACCOMMODATION, 'Cabin Baru', 'images/akomodasi')
            ->andReturn([$url1, $url2]);

        $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.unit.store'), [
                'judul' => 'Cabin Baru',
                'jenis' => 'Cabin',
                'gambar' => [$file1],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $unit = Accommodation::firstOrFail();
        $this->assertSame([$url1, $url2], $unit->gambar);

        $mock->shouldReceive('syncFolderOnRename')
            ->once()
            ->with(CloudinaryMediaService::ROOT_ACCOMMODATION, 'Cabin Baru', 'Cabin VIP', [$url1, $url2]);

        $mock->shouldReceive('deleteRemovedAssets')
            ->once()
            ->with([$url2], null, []);

        $this->actingAs($this->admin, 'admin')
            ->putJson(route('admin.unit.update', $unit->id), [
                'judul' => 'Cabin VIP',
                'jenis' => 'Cabin',
                'existing_gambar' => [$url1],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $mock->shouldReceive('deleteRemovedAssets')
            ->once()
            ->with([$url1], 'landeuh-akomodasi/cabin-vip', []);

        $this->actingAs($this->admin, 'admin')
            ->deleteJson(route('admin.unit.destroy', $unit->id))
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_corporate_store_update_rename_and_destroy_sync_cloudinary_folders(): void
    {
        $accom = Accommodation::create([
            'judul' => 'Cabin 1',
            'jenis' => 'Cabin',
            'kasur' => 'Double',
            'merokok' => false,
            'fasilitas' => [],
            'makanan' => [],
            'max_orang' => 4,
            'catatan' => [],
            'slot' => 2,
            'harga_weekday' => 100000,
            'harga_weekend' => 120000,
            'harga_highseason' => 150000,
            'gambar' => [],
        ]);

        $mock = Mockery::mock(CloudinaryMediaService::class)->makePartial();
        $this->app->instance(CloudinaryMediaService::class, $mock);

        $file1 = UploadedFile::fake()->image('corp1.jpg');
        $url1 = 'https://res.cloudinary.com/alt2bswp/image/upload/v200/corp1.webp';

        $mock->shouldReceive('uploadUploadedFiles')
            ->once()
            ->with(Mockery::type('array'), CloudinaryMediaService::ROOT_CORPORATE, 'Paket Baru', 'images/corporate')
            ->andReturn([$url1]);

        $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.corporate.store'), [
                'judul' => 'Paket Baru',
                'jenis' => 'Corporate Cabin',
                'jenis_akomodasi' => 'Cabin',
                'accommodation_ids' => [$accom->id],
                'max_orang' => 50,
                'harga_weekday' => 400000,
                'harga_weekend' => 400000,
                'harga_highseason' => 400000,
                'gambar' => [$file1],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $pkg = CorporatePackage::firstOrFail();

        $mock->shouldReceive('syncFolderOnRename')
            ->once()
            ->with(CloudinaryMediaService::ROOT_CORPORATE, 'Paket Baru', 'Paket Eksklusif', [$url1]);

        $mock->shouldReceive('deleteRemovedAssets')
            ->once()
            ->with([$url1], 'landeuh-corporate/paket-eksklusif', []);

        $this->actingAs($this->admin, 'admin')
            ->putJson(route('admin.corporate.update', $pkg->id), [
                'judul' => 'Paket Eksklusif',
                'jenis' => 'Corporate Cabin',
                'jenis_akomodasi' => 'Cabin',
                'accommodation_ids' => [$accom->id],
                'max_orang' => 50,
                'harga_weekday' => 400000,
                'harga_weekend' => 400000,
                'harga_highseason' => 400000,
                'existing_gambar' => [],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $mock->shouldReceive('deleteRemovedAssets')
            ->once()
            ->with([], 'landeuh-corporate/paket-eksklusif', []);

        $this->actingAs($this->admin, 'admin')
            ->deleteJson(route('admin.corporate.destroy', $pkg->id))
            ->assertOk()
            ->assertJson(['success' => true]);
    }
}
