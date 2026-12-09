<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PelangganRegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_registrasi_tampil_lengkap(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Buat Akun Pelanggan Baru');
        $response->assertSee('Daftar Akun Yonik Chocolate');
        $response->assertSee('Garansi Dingin (Cold Safe Packaging)');
        $response->assertSee('100% Cacao Bean Nusantara');
        $response->assertSee('Masuk di sini');
    }

    public function test_u10_registrasi_valid_menormalisasi_telepon_dan_otomatis_login(): void
    {
        $response = $this->post('/register', [
            'nama_lengkap' => 'Valedhika Pratama',
            'email' => 'valedhika@example.com',
            'no_telepon' => '812-3456-7890',
            'alamat' => 'Jl. Merak No. 12, RT 02/05, Kec. Serpong, Kota Tangerang Selatan, Banten',
            'password' => 'Rahasia#2026',
            'password_confirmation' => 'Rahasia#2026',
            'terms' => '1',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('status');

        $pengguna = Pengguna::where('email', 'valedhika@example.com')->firstOrFail();
        $this->assertSame('081234567890', $pengguna->no_telepon);
        $this->assertSame('pelanggan', $pengguna->peran);
        $this->assertTrue(Hash::check('Rahasia#2026', $pengguna->password_hash));
        $this->assertMatchesRegularExpression('/^[a-z0-9_]{5,30}$/', $pengguna->username);
        $this->assertAuthenticatedAs($pengguna);
    }

    public function test_u11_registrasi_gagal_jika_data_tidak_valid_atau_email_duplikat(): void
    {
        Pengguna::create([
            'username' => 'sudah_ada',
            'email' => 'duplikat@example.com',
            'password_hash' => Hash::make('Password123'),
            'nama_lengkap' => 'Pengguna Lama',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Sudirman No. 10, Yogyakarta',
            'peran' => 'pelanggan',
            'percobaan_gagal' => 0,
            'dibuat_pada' => now(),
        ]);

        $response = $this->from('/register')->post('/register', [
            'nama_lengkap' => 'AB',
            'email' => 'duplikat@example.com',
            'no_telepon' => '12345',
            'alamat' => 'Pendek',
            'password' => '1234567',
            'password_confirmation' => 'beda',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors([
            'nama_lengkap',
            'email',
            'alamat',
            'password',
            'terms',
        ]);
        $this->assertGuest();
    }

    public function test_u11_registrasi_menolak_format_telepon_tidak_valid(): void
    {
        $response = $this->from('/register')->post('/register', [
            'nama_lengkap' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'no_telepon' => '123456',
            'alamat' => 'Jl. Kaliurang KM 6, Sleman, Yogyakarta',
            'password' => 'Rahasia#2026',
            'password_confirmation' => 'Rahasia#2026',
            'terms' => '1',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('no_telepon');
        $this->assertGuest();
    }
}
