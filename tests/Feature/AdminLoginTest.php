<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_admin_dapat_ditampilkan(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertSee('Portal Administrator');
        $response->assertSee('Masuk sebagai Administrator');
        $response->assertSee('Ke Toko Cokelat');
        $response->assertSee('Ingat Saya');
        $response->assertSee('Bantuan Akses Admin');
    }

    public function test_dashboard_admin_menolak_pengguna_belum_login(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/admin/login');
        $response->assertSessionHas('error');
    }

    public function test_dashboard_admin_menolak_pengguna_dengan_peran_pelanggan(): void
    {
        $pelanggan = Pengguna::create([
            'username' => 'pelanggan_01',
            'password_hash' => Hash::make('Rahasia123'),
            'nama_lengkap' => 'Budi Santoso',
            'no_telepon' => '081234567899',
            'peran' => 'pelanggan',
            'percobaan_gagal' => 0,
            'terkunci_sampai' => null,
            'dibuat_pada' => now(),
        ]);

        $response = $this->actingAs($pelanggan)->get('/admin/dashboard');

        $response->assertRedirect('/admin/login');
        $response->assertSessionHas('error');
    }

    public function test_validasi_format_username_admin(): void
    {
        $response = $this->from('/admin/login')->post('/admin/login', [
            'username' => 'Admin!',
            'password' => 'YonikAdmin#2026',
        ]);

        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors('username');
    }

    private function createTestAdmin(): Pengguna
    {
        return Pengguna::create([
            'username' => 'admin_uji',
            'password_hash' => Hash::make('AdminUji#2026'),
            'nama_lengkap' => 'Administrator Yonik Chocolate',
            'no_telepon' => '081234567890',
            'peran' => 'admin',
            'percobaan_gagal' => 0,
            'terkunci_sampai' => null,
            'dibuat_pada' => now(),
        ]);
    }

    public function test_akun_terkunci_15_menit_setelah_5_kali_gagal_login(): void
    {
        $admin = $this->createTestAdmin();

        for ($i = 1; $i <= 5; $i++) {
            $response = $this->from('/admin/login')->post('/admin/login', [
                'username' => 'admin_uji',
                'password' => 'salah_password',
            ]);

            $response->assertRedirect('/admin/login');
            $response->assertSessionHasErrors('username');
        }

        $admin->refresh();
        $this->assertSame(5, $admin->percobaan_gagal);
        $this->assertNotNull($admin->terkunci_sampai);
        $this->assertTrue($admin->terkunci_sampai->isFuture());

        // Percobaan dengan password benar tetap ditolak selama masih terkunci.
        $lockedResponse = $this->from('/admin/login')->post('/admin/login', [
            'username' => 'admin_uji',
            'password' => 'AdminUji#2026',
        ]);

        $lockedResponse->assertRedirect('/admin/login');
        $lockedResponse->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_admin_berhasil_mereset_percobaan_gagal_dan_mengakses_dashboard(): void
    {
        $admin = $this->createTestAdmin();
        $admin->update([
            'percobaan_gagal' => 3,
            'terkunci_sampai' => now()->subMinutes(1),
        ]);

        $response = $this->post('/admin/login', [
            'username' => 'admin_uji',
            'password' => 'AdminUji#2026',
            'remember' => '1',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);

        $admin->refresh();
        $this->assertSame(0, $admin->percobaan_gagal);
        $this->assertNull($admin->terkunci_sampai);

        $dashboardResponse = $this->get('/admin/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Administrator Yonik Chocolate');
    }

    public function test_admin_logout_mengakhiri_sesi_dan_kembali_ke_login(): void
    {
        $admin = $this->createTestAdmin();

        $response = $this->actingAs($admin)
            ->withSession(['admin_last_activity' => now()->timestamp])
            ->post('/admin/logout');

        $response->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_sesi_admin_berakhir_otomatis_jika_tidak_aktif(): void
    {
        $admin = $this->createTestAdmin();

        $response = $this->actingAs($admin)
            ->withSession(['admin_last_activity' => now()->subMinutes(31)->timestamp])
            ->get('/admin/dashboard');

        $response->assertRedirect('/admin/login');
        $response->assertSessionHas('error');
        $this->assertGuest();
    }
}
