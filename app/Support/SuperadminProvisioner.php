<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class SuperadminProvisioner
{
    public const MIGRATION_NAME = '2026_12_05_000000_ensure_superadmin_account_exists';
    public const DEFAULT_EMAIL = 'superadmin1@gmail.com';
    public const DEFAULT_PASSWORD = 'superadmin';
    public const DEFAULT_NAME = 'Superadmin Landeuh';
    public const DEFAULT_PHONE = '081234567890';
    public const DEFAULT_GENDER = 'Laki-laki';

    /**
     * Run provisioning at most once per database when migrations have not been executed automatically (e.g. Hostinger).
     */
    public static function ensureProvisionedOnce(): void
    {
        try {
            if (!Schema::hasTable('users')) {
                return;
            }

            $hasMigrationsTable = Schema::hasTable('migrations');
            if ($hasMigrationsTable && DB::table('migrations')->where('migration', self::MIGRATION_NAME)->exists()) {
                return;
            }

            self::provision();

            if ($hasMigrationsTable) {
                $nextBatch = ((int) DB::table('migrations')->max('batch')) + 1;
                DB::table('migrations')->insert([
                    'migration' => self::MIGRATION_NAME,
                    'batch' => $nextBatch,
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to auto-provision superadmin account: ' . $e->getMessage());
        }
    }

    /**
     * Ensure required superadmin schema exists and provision the superadmin user account.
     */
    public static function provision(?string $password = null): User
    {
        self::ensureSchema();

        $user = User::where('email', self::DEFAULT_EMAIL)->first();
        $hashedPassword = Hash::make($password ?? self::DEFAULT_PASSWORD);

        if ($user) {
            $user->forceFill([
                'name' => $user->name ?: self::DEFAULT_NAME,
                'gender' => $user->gender ?: self::DEFAULT_GENDER,
                'phone' => $user->phone ?: self::DEFAULT_PHONE,
                'password' => $hashedPassword,
                'role' => 'superadmin',
                'status' => 'approved',
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            return $user;
        }

        return User::create([
            'name' => self::DEFAULT_NAME,
            'gender' => self::DEFAULT_GENDER,
            'phone' => self::DEFAULT_PHONE,
            'email' => self::DEFAULT_EMAIL,
            'password' => $hashedPassword,
            'role' => 'superadmin',
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);
    }

    /**
     * Ensure users table columns and activity_logs table exist on environments where older migrations did not run.
     */
    public static function ensureSchema(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $roleColumn = DB::selectOne("SHOW COLUMNS FROM users WHERE Field = 'role'");
            if ($roleColumn && !str_contains((string) $roleColumn->Type, 'superadmin')) {
                DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user', 'admin', 'superadmin') NOT NULL DEFAULT 'user'");
            }
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'gender')) {
                $table->enum('gender', ['Laki-laki', 'Perempuan'])->nullable()->after('name');
            }
            if (!Schema::hasColumn('users', 'status')) {
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved')->after('role');
            }
            if (!Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('status');
            }
        });

        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('activity');
                $table->timestamps();
            });
        }
    }
}
