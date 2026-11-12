<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateSuperadmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:superadmin 
                            {email? : Email untuk akun Superadmin} 
                            {--password= : Password akun Superadmin} 
                            {--name= : Nama Superadmin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat atau memperbarui akun Superadmin secara aman dan terenkripsi';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== Pembuatan Akun Superadmin Landeuh ===');

        $email = $this->argument('email') ?: $this->ask('Masukkan Email Superadmin', 'superadmin1@gmail.com');
        $name = $this->option('name') ?: $this->ask('Masukkan Nama Superadmin', 'Superadmin Landeuh');

        $password = $this->option('password');
        if (!$password) {
            $password = $this->secret('Masukkan Password Superadmin');
            $confirmPassword = $this->secret('Konfirmasi Password Superadmin');

            if ($password !== $confirmPassword) {
                $this->error('Password dan konfirmasi password tidak cocok!');
                return self::FAILURE;
            }
        }

        if (strlen($password) < 8) {
            $this->error('Password minimal 8 karakter demi keamanan!');
            return self::FAILURE;
        }

        $validator = Validator::make(['email' => $email], [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first('email'));
            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => 'superadmin',
                'status' => 'approved',
                'email_verified_at' => now(),
            ]
        );

        $this->newLine();
        $this->info("✓ Akun Superadmin berhasil disimpan dan terenkripsi aman (Bcrypt)!");
        $this->table(
            ['ID', 'Nama', 'Email', 'Role', 'Status', 'Email Terverifikasi'],
            [[$user->id, $user->name, $user->email, $user->role, $user->status, 'Ya']]
        );

        return self::SUCCESS;
    }
}
