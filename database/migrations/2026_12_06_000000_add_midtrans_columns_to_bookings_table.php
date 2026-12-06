<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = ['midtrans_order_id', 'midtrans_transaction_id', 'payment_payload', 'payment_expired_at'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('bookings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
