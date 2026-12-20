<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Schema helper untuk tabel kunci VAPID & subscription Web Push admin.
 * Dipanggil secara lazy agar aman meskipun belum menjalankan `php artisan migrate`.
 */
class AdminPushSchema
{
    private static bool $ensured = false;

    public static function ensureTables(): void
    {
        if (self::$ensured) {
            return;
        }

        try {
            if (!Schema::hasTable('admin_push_keys')) {
                Schema::create('admin_push_keys', function (Blueprint $table) {
                    $table->id();
                    $table->text('public_key');
                    $table->text('private_key');
                    $table->text('private_pem');
                    $table->timestamps();
                });
            }

            if (!Schema::hasTable('admin_push_subscriptions')) {
                Schema::create('admin_push_subscriptions', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->text('endpoint');
                    $table->string('endpoint_hash', 64)->unique();
                    $table->text('p256dh');
                    $table->string('auth', 255);
                    $table->string('content_encoding', 32)->default('aes128gcm');
                    $table->string('user_agent', 512)->nullable();
                    $table->timestamp('last_notified_at')->nullable();
                    $table->timestamps();
                });
            }

            self::$ensured = true;
        } catch (\Throwable $e) {
            // Biarkan caller menangani jika DB sedang tidak siap
        }
    }

    public static function resetCache(): void
    {
        self::$ensured = false;
    }
}
