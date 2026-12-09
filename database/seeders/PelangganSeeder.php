<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PelangganSeeder extends Seeder
{
    /**
     * Seed 1 akun uji coba pelanggan Yonik Chocolate.
     */
    public function run(): void
    {
        Pengguna::updateOrCreate(
            ['username' => 'budi_santoso'],
            [
                'email' => 'budi@email.com',
                'password_hash' => Hash::make('password123'),
                'nama_lengkap' => 'Budi Santoso',
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Kaliurang KM 7, Sleman, DI Yogyakarta',
                'peran' => 'pelanggan',
                'percobaan_gagal' => 0,
                'terkunci_sampai' => null,
                'dibuat_pada' => now(),
            ]
        );
    }
}
