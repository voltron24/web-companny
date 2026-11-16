<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create {--email=} {--password=} {--name=}';
    protected $description = 'Buat akun admin baru dengan aman';

    public function handle()
    {
        $this->info('=== Buat Akun Admin Baru ===');
        $this->newLine();

        // Input data
        $name = $this->option('name') ?: $this->ask('Nama admin');
        $email = $this->option('email') ?: $this->ask('Email admin');
        $password = $this->option('password') ?: $this->secret('Password (minimal 8 karakter)');
        $passwordConfirm = $this->option('password') ? $password : $this->secret('Konfirmasi password');

        // Validasi
        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            $this->error('Validasi gagal:');
            foreach ($validator->errors()->all() as $error) {
                $this->error('- ' . $error);
            }
            return 1;
        }

        if ($password !== $passwordConfirm) {
            $this->error('Password dan konfirmasi tidak cocok!');
            return 1;
        }

        // Peringatan password lemah
        if (in_array(strtolower($password), ['password', '12345678', 'admin123', 'admin'])) {
            if (!$this->confirm('Password yang Anda pilih sangat lemah. Lanjutkan?', false)) {
                $this->info('Dibatalkan.');
                return 0;
            }
        }

        // Buat user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        $this->newLine();
        $this->info('✓ Akun admin berhasil dibuat!');
        $this->table(
            ['Field', 'Value'],
            [
                ['ID', $user->id],
                ['Nama', $user->name],
                ['Email', $user->email],
            ]
        );

        if (app()->environment('local')) {
            $this->newLine();
            $this->warn('PENTING: Jangan gunakan password ini di production!');
        }

        return 0;
    }
}
