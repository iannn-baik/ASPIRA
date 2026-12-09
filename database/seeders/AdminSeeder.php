<?php

namespace Database\Seeders;

use App\Models\Akun;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = Str::password(12, symbols: false);

        $admin = Akun::firstOrCreate(['email' => 'admin@aspira.test'], [
            'nama_lengkap' => 'Administrator',
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->command->info($admin->wasRecentlyCreated
            ? "Admin: admin@aspira.test / {$password}"
            : 'Akun admin@aspira.test sudah ada, tidak diubah.');
    }
}
