<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\SuperadminProvisioner;
use Database\Seeders\SuperadminSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SuperadminLoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('users');
        Schema::dropIfExists('migrations');

        Schema::create('migrations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('migration');
            $table->integer('batch');
        });

        // Simulate legacy users schema prior to superadmin columns
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('google_id')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('role')->default('user');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function test_superadmin_is_auto_provisioned_on_login_page_and_can_login(): void
    {
        $this->get(route('superadmin.login'))->assertStatus(200);

        $user = User::where('email', 'superadmin1@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('superadmin', $user->role);
        $this->assertSame('approved', $user->status);
        $this->assertTrue(Hash::check('superadmin', $user->password));
        $this->assertTrue(Schema::hasTable('activity_logs'));
        $this->assertTrue(
            DB::table('migrations')
                ->where('migration', SuperadminProvisioner::MIGRATION_NAME)
                ->exists()
        );

        $response = $this->postJson(route('superadmin.login.post'), [
            'email' => 'superadmin1@gmail.com',
            'password' => 'superadmin',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'redirect' => route('superadmin.dashboard'),
            ]);

        $this->get(route('superadmin.dashboard'))->assertStatus(200);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'activity' => 'Login ke Dashboard Superadmin',
        ]);
    }

    public function test_provisioning_runs_only_once_and_preserves_subsequent_password_changes(): void
    {
        $this->get(route('superadmin.login'))->assertStatus(200);

        $user = User::where('email', 'superadmin1@gmail.com')->firstOrFail();
        $user->update(['password' => Hash::make('custom-new-password')]);

        // Revisiting login page must not overwrite the updated password
        $this->get(route('superadmin.login'))->assertStatus(200);

        $this->postJson(route('superadmin.login.post'), [
            'email' => 'superadmin1@gmail.com',
            'password' => 'superadmin',
        ])->assertStatus(401);

        $this->postJson(route('superadmin.login.post'), [
            'email' => 'superadmin1@gmail.com',
            'password' => 'custom-new-password',
        ])->assertStatus(200);
    }

    public function test_non_superadmin_cannot_login_through_superadmin_portal(): void
    {
        SuperadminProvisioner::ensureSchema();

        User::create([
            'name' => 'Regular Admin',
            'email' => 'admin1@gmail.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $response = $this->postJson(route('superadmin.login.post'), [
            'email' => 'admin1@gmail.com',
            'password' => 'secret123',
        ]);

        $response->assertStatus(403)
            ->assertJson(['success' => false]);
        $this->assertGuest('admin');
    }

    public function test_superadmin_seeder_sets_requested_credentials(): void
    {
        $this->seed(SuperadminSeeder::class);

        $user = User::where('email', 'superadmin1@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('superadmin', $user->role);
        $this->assertSame('approved', $user->status);
        $this->assertTrue(Hash::check('superadmin', $user->password));
    }
}
