<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (Penjaga Perpustakaan)
        User::updateOrCreate(
            ['email' => 'admin@perpus.com'],
            [
                'name' => 'Penjaga Perpus',
                'nim' => 'ADMIN001',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'pin_manual' => '123456',
                'member_qr_token' => 'ADM-' . Str::upper(Str::random(10)),
            ]
        );

        // 2. Akun Mahasiswa (Contoh User untuk Testing)
        User::updateOrCreate(
            ['email' => 'mahasiswa@perpus.com'],
            [
                'name' => 'Rio Revan',
                'nim' => '25210101',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
                'pin_manual' => '654321',
                'member_qr_token' => 'MHS-' . Str::upper(Str::random(10)),
            ]
        );

        $this->call(BookSeeder::class);
    }
}
