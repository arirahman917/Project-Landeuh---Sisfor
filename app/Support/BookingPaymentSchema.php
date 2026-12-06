<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class BookingPaymentSchema
{
    private static bool $checked = false;

    /**
     * Ensure Midtrans payment columns exist on bookings even on shared hosts
     * where `php artisan migrate` was not executed manually after deploy.
     */
    public static function ensureColumns(): void
    {
        if (self::$checked) {
            return;
        }
        self::$checked = true;

        try {
            if (!Schema::hasTable('bookings')) {
                return;
            }

            $missing = !Schema::hasColumn('bookings', 'midtrans_order_id')
                || !Schema::hasColumn('bookings', 'midtrans_transaction_id')
                || !Schema::hasColumn('bookings', 'payment_payload')
                || !Schema::hasColumn('bookings', 'payment_expired_at');

            if (!$missing) {
                return;
            }

            Schema::table('bookings', function (Blueprint $table) {
                if (!Schema::hasColumn('bookings', 'midtrans_order_id')) {
                    $table->string('midtrans_order_id')->nullable()->index()->after('no_pesanan');
                }
                if (!Schema::hasColumn('bookings', 'midtrans_transaction_id')) {
                    $table->string('midtrans_transaction_id')->nullable()->after('midtrans_order_id');
                }
                if (!Schema::hasColumn('bookings', 'payment_payload')) {
                    $table->longText('payment_payload')->nullable()->after('metode_pembayaran');
                }
                if (!Schema::hasColumn('bookings', 'payment_expired_at')) {
                    $table->timestamp('payment_expired_at')->nullable()->after('payment_payload');
                }
            });
        } catch (\Throwable $e) {
            Log::warning('BookingPaymentSchema::ensureColumns skipped: ' . $e->getMessage());
        }
    }

    public static function resetCheck(): void
    {
        self::$checked = false;
    }
}
