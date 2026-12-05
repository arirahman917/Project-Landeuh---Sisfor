<?php

use App\Support\SuperadminProvisioner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        SuperadminProvisioner::provision();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left non-destructive to avoid deleting an active superadmin account on rollback.
    }
};
