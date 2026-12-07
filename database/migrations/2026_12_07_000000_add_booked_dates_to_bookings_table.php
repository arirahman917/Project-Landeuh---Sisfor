<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'booked_dates')) {
                $table->json('booked_dates')->nullable()->after('check_out_date');
            }
            if (!Schema::hasColumn('bookings', 'reschedule_dates')) {
                $table->json('reschedule_dates')->nullable()->after('reschedule_check_out');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $drops = array_values(array_filter(['booked_dates', 'reschedule_dates'], fn ($c) => Schema::hasColumn('bookings', $c)));
            if (!empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }
};
