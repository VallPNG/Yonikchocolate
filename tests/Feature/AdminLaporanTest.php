<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Database\Seeders\AdminSeeder;
use Database\Seeders\DashboardDummySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminLaporanTest extends TestCase
{
    use RefreshDatabase;

    private function seedAndGetAdmin(): Pengguna
    {
        $this->seed(AdminSeeder::class);
        $this->seed(DashboardDummySeeder::class);

        return Pengguna::where('peran', 'admin')->firstOrFail();
    }

    public function test_halaman_laporan_menolak_tamu_dan_pelanggan(): void
    {
        $this->get('/admin/laporan-penjualan')->assertRedirect('/admin/login');

        $pelanggan = Pengguna::create([
            'username' => 'pelanggan_lap',
            'password_hash' => Hash::make('Rahasia123'),
            'nama_lengkap' => 'Pelanggan Uji',
            'no_telepon' => '081234567802',
            'peran' => 'pelanggan',
            'percobaan_gagal' => 0,
            'terkunci_sampai' => null,
            'dibuat_pada' => now(),
        ]);

        $this->actingAs($pelanggan)
            ->get('/admin/laporan-penjualan')
            ->assertRedirect('/admin/login');
    }

    public function test_halaman_laporan_menampilkan_kpi_grafik_produk_terlaris_dan_jurnal_harian(): void
    {
        $admin = $this->seedAndGetAdmin();

        $response = $this->actingAs($admin)->get('/admin/laporan-penjualan');

        $response->assertStatus(200);
        $response->assertSee('Laporan Penjualan &amp; Analitik Transaksi', false);
        $response->assertSee('TOTAL PENDAPATAN KOTOR');
        $response->assertSee('TRANSAKSI SUKSES');
        $response->assertSee('RATA-RATA NILAI PESANAN (AOV)');
        $response->assertSee('PRODUK TERJUAL');
        $response->assertSee('Tren Omzet Harian');
        $response->assertSee('Pangsa Kategori');
        $response->assertSee('Produk Terlaris (Top Selling Chocolate)');
        $response->assertSee('Rekapitulasi Penjualan Harian');
    }

    public function test_validasi_rentang_tanggal_audit(): void
    {
        $admin = $this->seedAndGetAdmin();

        $response = $this->actingAs($admin)
            ->from('/admin/laporan-penjualan')
            ->get('/admin/laporan-penjualan?tanggal_mulai=2026-12-10&tanggal_selesai=2026-12-01');

        $response->assertRedirect('/admin/laporan-penjualan');
        $response->assertSessionHasErrors('tanggal_selesai');
    }

    public function test_endpoint_rincian_log_harian_mengembalikan_json_valid(): void
    {
        $admin = $this->seedAndGetAdmin();

        $response = $this->actingAs($admin)
            ->getJson('/admin/laporan-penjualan/log-harian?tanggal=' . now()->toDateString());

        $response->assertStatus(200)
            ->assertJsonStructure([
                'tanggal_label',
                'total_transaksi',
                'logs' => [
                    '*' => [
                        'kode_pesanan',
                        'penerima',
                        'waktu_bayar',
                        'metode_pembayaran',
                        'id_transaksi_gateway',
                        'nominal',
                    ],
                ],
            ]);
    }

    public function test_ekspor_csv_dan_cetak_pdf_berhasil(): void
    {
        $admin = $this->seedAndGetAdmin();

        $csvResponse = $this->actingAs($admin)->get('/admin/laporan-penjualan/export-csv');
        $csvResponse->assertStatus(200);
        $csvResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $pdfResponse = $this->actingAs($admin)->get('/admin/laporan-penjualan/export-pdf');
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertSee('YONIK CHOCOLATE');
        $pdfResponse->assertSee('Laporan Resmi Penjualan');
    }
}
