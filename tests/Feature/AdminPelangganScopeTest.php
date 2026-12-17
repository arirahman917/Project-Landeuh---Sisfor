<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminPelangganScopeTest extends TestCase
{
    private User $admin;
    private User $superadmin;
    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('bookings');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('role')->nullable()->default('user');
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

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        $this->admin = User::create([
            'name' => 'Admin Landeuh',
            'email' => 'admin-scope@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $this->superadmin = User::create([
            'name' => 'Superadmin',
            'email' => 'landeuhriverside.s@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'superadmin',
            'status' => 'approved',
        ]);

        $this->customer = User::create([
            'name' => 'Pelanggan Biasa',
            'email' => 'pelanggan@test.local',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status' => 'approved',
        ]);
    }

    public function test_pelanggan_index_excludes_admin_and_superadmin(): void
    {
        $otherAdmin = User::create([
            'name' => 'Admin Lain',
            'email' => 'other-admin@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->admin, 'admin')
            ->get(route('admin.pelanggan.index'));

        $response->assertOk();
        $emails = collect($response->viewData('pelanggans'))->pluck('email')->all();

        $this->assertSame([$this->customer->email], $emails);
        $this->assertNotContains($this->superadmin->email, $emails);
        $this->assertNotContains($otherAdmin->email, $emails);
        $response->assertDontSee($this->superadmin->email);
        $response->assertDontSee($otherAdmin->email);
    }

    public function test_pelanggan_update_and_destroy_cannot_target_superadmin_or_admin(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->putJson(route('admin.pelanggan.update', $this->superadmin->id), [
                'nama' => 'Hacked',
                'email' => 'hacked@test.local',
            ])
            ->assertNotFound();

        $this->actingAs($this->admin, 'admin')
            ->deleteJson(route('admin.pelanggan.destroy', $this->superadmin->id))
            ->assertNotFound();

        $this->actingAs($this->admin, 'admin')
            ->deleteJson(route('admin.pelanggan.destroy', $this->admin->id))
            ->assertNotFound();

        $this->assertDatabaseHas('users', ['id' => $this->superadmin->id, 'role' => 'superadmin']);
        $this->assertDatabaseHas('users', ['id' => $this->admin->id, 'role' => 'admin']);
    }
}
