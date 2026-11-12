<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superadmin = User::updateOrCreate(
            ['email' => 'superadmin1@gmail.com'],
            [
                'name' => 'Superadmin Landeuh',
                'gender' => 'Laki-laki',
                'phone' => '081234567890',
                'password' => Hash::make('SuperadminLandeuh2026!'),
                'role' => 'superadmin',
                'status' => 'approved',
                'email_verified_at' => now(),
            ]
        );

        if ($this->command) {
            $this->command->info("Akun Superadmin berhasil dibuat/diperbarui:");
            $this->command->line("Email    : {$superadmin->email}");
            $this->command->line("Password : SuperadminLandeuh2026!");
            $this->command->line("Role     : {$superadmin->role}");
            $this->command->line("Status   : {$superadmin->status}");
        }
    }
}
