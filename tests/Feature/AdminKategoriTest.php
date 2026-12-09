<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Produk;
use Database\Seeders\AdminSeeder;
use Database\Seeders\KategoriSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminKategoriTest extends TestCase
{
    use RefreshDatabase;

    private function seedAndGetAdmin(): Pengguna
    {
        $this->seed(AdminSeeder::class);
        $this->seed(KategoriSeeder::class);

        return Pengguna::where('peran', 'admin')->firstOrFail();
    }

    public function test_halaman_kategori_menolak_tamu_dan_pelanggan(): void
    {
        $this->get('/admin/kategori')->assertRedirect('/admin/login');

        $pelanggan = Pengguna::create([
            'username' => 'pelanggan_kat',
            'password_hash' => Hash::make('Rahasia123'),
            'nama_lengkap' => 'Pelanggan Uji',
            'no_telepon' => '081234567801',
            'peran' => 'pelanggan',
            'percobaan_gagal' => 0,
            'terkunci_sampai' => null,
            'dibuat_pada' => now(),
        ]);

        $this->actingAs($pelanggan)
            ->get('/admin/kategori')
            ->assertRedirect('/admin/login');
    }

    public function test_halaman_master_kategori_menampilkan_kpi_form_tabel_dan_erd_safeguard(): void
    {
        $admin = $this->seedAndGetAdmin();

        $response = $this->actingAs($admin)->get('/admin/kategori');

        $response->assertStatus(200);
        $response->assertSee('Kategori Produk');
        $response->assertSee('TOTAL KATEGORI AKTIF');
        $response->assertSee('KATEGORI TERBANYAK');
        $response->assertSee('TOTAL VARIAN TERKAIT');
        $response->assertSee('KAPASITAS TAKSONOMI');
        $response->assertSee('Artisan Chocolate Bar');
    }

    public function test_admin_dapat_menambah_dan_mengubah_kategori(): void
    {
        $admin = $this->seedAndGetAdmin();

        $storeResponse = $this->actingAs($admin)->post('/admin/kategori', [
            'nama_kategori' => 'Single Origin Dark Bars',
            'deskripsi' => 'Cokelat hitam single origin dengan kandungan kakao 80% dari kebun lokal.',
        ]);

        $storeResponse->assertRedirect('/admin/kategori');
        $storeResponse->assertSessionHas('status');

        $kategori = Kategori::where('nama_kategori', 'Single Origin Dark Bars')->firstOrFail();
        $this->assertStringStartsWith('KAT-', $kategori->kode_kategori);

        $updateResponse = $this->actingAs($admin)->put("/admin/kategori/{$kategori->id_kategori}", [
            'nama_kategori' => 'Single Origin Dark Bars Updated',
            'deskripsi' => 'Deskripsi kategori yang telah diperbarui.',
        ]);

        $updateResponse->assertRedirect('/admin/kategori');
        $kategori->refresh();
        $this->assertSame('Single Origin Dark Bars Updated', $kategori->nama_kategori);
        $this->assertSame('Deskripsi kategori yang telah diperbarui.', $kategori->deskripsi);
    }

    public function test_erd_safeguard_menolak_hapus_kategori_yang_memiliki_produk_aktif(): void
    {
        $admin = $this->seedAndGetAdmin();
        $kategori = Kategori::firstOrFail();

        Produk::create([
            'id_kategori' => $kategori->id_kategori,
            'nama_produk' => 'Cokelat Uji Relasi',
            'deskripsi' => 'Produk uji ERD safeguard.',
            'harga' => 75000,
            'stok' => 10,
            'unggulan' => false,
            'dibuat_pada' => now(),
        ]);

        $deleteBlocked = $this->actingAs($admin)->delete("/admin/kategori/{$kategori->id_kategori}");

        $deleteBlocked->assertRedirect('/admin/kategori');
        $deleteBlocked->assertSessionHas('error');
        $this->assertDatabaseHas('kategori', ['id_kategori' => $kategori->id_kategori]);

        // Kategori tanpa produk dapat dihapus
        $kategoriKosong = Kategori::create([
            'nama_kategori' => 'Kategori Kosong Uji',
            'deskripsi' => 'Boleh dihapus.',
        ]);

        $deleteAllowed = $this->actingAs($admin)->delete("/admin/kategori/{$kategoriKosong->id_kategori}");

        $deleteAllowed->assertRedirect('/admin/kategori');
        $deleteAllowed->assertSessionHas('status');
        $this->assertDatabaseMissing('kategori', ['id_kategori' => $kategoriKosong->id_kategori]);
    }

    public function test_ekspor_csv_kategori_berhasil(): void
    {
        $admin = $this->seedAndGetAdmin();

        $response = $this->actingAs($admin)->get('/admin/kategori/export');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }
}
