<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed akun administrator default untuk Yonik Chocolate.
     */
    public function run(): void
    {
        Pengguna::updateOrCreate(
            ['username' => 'yonik'],
            [
                'password_hash' => Hash::make('adminyonik'),
                'nama_lengkap' => 'Administrator Yonik Chocolate',
                'no_telepon' => '081234567890',
                'peran' => 'admin',
                'percobaan_gagal' => 0,
                'terkunci_sampai' => null,
                'dibuat_pada' => now(),
            ]
        );
    }
}
