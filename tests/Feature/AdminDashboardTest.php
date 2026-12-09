<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Database\Seeders\AdminSeeder;
use Database\Seeders\DashboardDummySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function seedAndGetAdmin(): Pengguna
    {
        $this->seed(AdminSeeder::class);
        $this->seed(DashboardDummySeeder::class);

        return Pengguna::where('peran', 'admin')->firstOrFail();
    }

    public function test_dashboard_menolak_tamu_dan_pelanggan(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');

        $pelanggan = Pengguna::create([
            'username' => 'pelanggan_test',
            'password_hash' => Hash::make('Rahasia123'),
            'nama_lengkap' => 'Pelanggan Uji',
            'no_telepon' => '081234567800',
            'peran' => 'pelanggan',
            'percobaan_gagal' => 0,
            'terkunci_sampai' => null,
            'dibuat_pada' => now(),
        ]);

        $this->actingAs($pelanggan)
            ->get('/admin/dashboard')
            ->assertRedirect('/admin/login');
    }

    public function test_dashboard_menampilkan_seluruh_komponen_utama_secara_dinamis(): void
    {
        $admin = $this->seedAndGetAdmin();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Selamat Datang kembali, Administrator Yonik Chocolate!');
        $response->assertSee('TOTAL PRODUK');
        $response->assertSee('TOTAL PESANAN');
        $response->assertSee('MENUNGGU BAYAR');
        $response->assertSee('SIAP DIKEMAS');
        $response->assertSee('TOTAL PENJUALAN');
        $response->assertSee('PROMOSI AKTIF');
        $response->assertSee('Grafik Penjualan Harian');
        $response->assertSee('Kondisi Stok Produk');
        $response->assertSee('2 Produk Stok Habis (Stok = 0)');
        $response->assertSee('Dark Chocolate Truffle 70% 150g');
        $response->assertSee('Pesanan Terbaru');
        $response->assertSee('Promosi Berjalan');
        $response->assertSee('Spesial Hari Jadi: Diskon 20%');
    }

    public function test_endpoint_filter_grafik_mengembalikan_json_valid(): void
    {
        $admin = $this->seedAndGetAdmin();

        foreach (['7hari', '30hari', 'bulanan'] as $range) {
            $response = $this->actingAs($admin)->getJson('/admin/dashboard/chart?range=' . $range);

            $response->assertStatus(200)
                ->assertJsonStructure([
                    'range',
                    'labels',
                    'shortAmounts',
                    'values',
                    'maxScaleFormatted',
                    'highestSummary',
                    'averageDailyFormatted',
                    'conversionRate',
                ]);
        }
    }

    public function test_endpoint_unduh_ringkasan_mengembalikan_csv(): void
    {
        $admin = $this->seedAndGetAdmin();

        $response = $this->actingAs($admin)->get('/admin/dashboard/export');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_seluruh_rute_menu_sidebar_dapat_diakses_tanpa_error(): void
    {
        $admin = $this->seedAndGetAdmin();

        $routes = [
            '/admin/produk',
            '/admin/produk/tambah',
            '/admin/kategori',
            '/admin/pesanan',
            '/admin/promosi',
            '/admin/promosi/buat',
            '/admin/laporan-penjualan',
        ];

        foreach ($routes as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }
    }
}
