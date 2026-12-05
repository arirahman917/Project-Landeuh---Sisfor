<?php

namespace Database\Seeders;

use App\Support\SuperadminProvisioner;
use Illuminate\Database\Seeder;

class SuperadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superadmin = SuperadminProvisioner::provision();

        if ($this->command) {
            $this->command->info("Akun Superadmin berhasil dibuat/diperbarui:");
            $this->command->line("Email    : {$superadmin->email}");
            $this->command->line("Password : " . SuperadminProvisioner::DEFAULT_PASSWORD);
            $this->command->line("Role     : {$superadmin->role}");
            $this->command->line("Status   : {$superadmin->status}");
        }
    }
}
