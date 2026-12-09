<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Database\Seeders\PelangganSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PelangganLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_pelanggan_tampil_lengkap(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Kelezatan Murni dari Tanah Nusantara');
        $response->assertSee('Selamat Datang di Yonik Chocolate');
        $response->assertSee('Pelanggan');
        $response->assertSee('Administrator');
        $response->assertSee('Masuk cepat dengan Google');
        $response->assertSee('Masuk &amp; Mulai Belanja', false);
        $response->assertSee('Daftar Sekarang (Gratis)');
    }

    public function test_pelanggan_yang_sudah_login_diarahkan_ke_beranda(): void
    {
        $this->seed(PelangganSeeder::class);
        $pelanggan = Pengguna::where('email', 'budi@email.com')->firstOrFail();

        $this->actingAs($pelanggan)
            ->get('/login')
            ->assertRedirect('/');
    }

    public function test_validasi_email_dan_kata_sandi_berbahasa_indonesia(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'bukan-email',
            'password' => '',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_akun_admin_ditolak_di_form_login_pelanggan(): void
    {
        Pengguna::create([
            'username' => 'admin_test',
            'email' => 'admin@yonikchocolate.id',
            'password_hash' => Hash::make('Admin#2026'),
            'nama_lengkap' => 'Admin Test',
            'no_telepon' => '081234567899',
            'peran' => 'admin',
            'percobaan_gagal' => 0,
            'terkunci_sampai' => null,
            'dibuat_pada' => now(),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@yonikchocolate.id',
            'password' => 'Admin#2026',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_akun_pelanggan_terkunci_15_menit_setelah_5_kali_gagal_login(): void
    {
        $this->seed(PelangganSeeder::class);

        for ($i = 1; $i <= 5; $i++) {
            $response = $this->from('/login')->post('/login', [
                'email' => 'budi@email.com',
                'password' => 'sandi_salah',
            ]);

            $response->assertRedirect('/login');
            $response->assertSessionHasErrors('email');
        }

        $pelanggan = Pengguna::where('email', 'budi@email.com')->firstOrFail();
        $this->assertSame(5, $pelanggan->percobaan_gagal);
        $this->assertNotNull($pelanggan->terkunci_sampai);
        $this->assertTrue($pelanggan->terkunci_sampai->isFuture());

        // Tetap ditolak meski sandi benar saat masih terkunci.
        $this->from('/login')
            ->post('/login', [
                'email' => 'budi@email.com',
                'password' => 'password123',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_pelanggan_berhasil_mereset_percobaan_gagal_dan_redirect_beranda(): void
    {
        $this->seed(PelangganSeeder::class);

        $pelanggan = Pengguna::where('email', 'budi@email.com')->firstOrFail();
        $pelanggan->update([
            'percobaan_gagal' => 2,
            'terkunci_sampai' => now()->subMinute(),
        ]);

        $response = $this->post('/login', [
            'email' => 'budi@email.com',
            'password' => 'password123',
            'remember' => '1',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($pelanggan);

        $pelanggan->refresh();
        $this->assertSame(0, $pelanggan->percobaan_gagal);
        $this->assertNull($pelanggan->terkunci_sampai);
    }

    public function test_logout_pelanggan_dan_fallback_google_oauth(): void
    {
        $this->seed(PelangganSeeder::class);
        $pelanggan = Pengguna::where('email', 'budi@email.com')->firstOrFail();

        $this->actingAs($pelanggan)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();

        $this->get('/auth/google')
            ->assertRedirect('/login')
            ->assertSessionHas('status');
    }
}
