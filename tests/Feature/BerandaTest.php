<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\Produk;
use App\Models\Promosi;
use Database\Seeders\AdminSeeder;
use Database\Seeders\DashboardDummySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

    private function seedStorefront(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seed(DashboardDummySeeder::class);
    }

    public function test_halaman_beranda_menampilkan_semua_seksi_utama(): void
    {
        $this->seedStorefront();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Kemurnian Kakao Nusantara');
        $response->assertSee('Dihadirkan dengan Cita Rasa Belgia.');
        $response->assertSee('Jelajahi Berdasarkan Kategori');
        $response->assertSee('Koleksi Terfavorit Pilihan Penikmat Cokelat');
        $response->assertSee('YONIKHEMAT15');
        $response->assertSee('Jaminan Kesegaran Rantai Dingin');
        $response->assertSee('Kesan Mereka yang Telah Merasakan Cokelat Murni Yonik');
        $response->assertSee('Jalan Sepak Bola No. 138, Condong Catur, Depok, Kab. Sleman, DI Yogyakarta 55282');
    }

    public function test_banner_promo_hilang_otomatis_jika_tidak_ada_promosi_aktif(): void
    {
        $this->seedStorefront();

        Promosi::query()->update(['status' => 'nonaktif']);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('YONIKHEMAT15');
    }

    public function test_endpoint_quick_view_dan_pencarian_katalog_berjalan(): void
    {
        $this->seedStorefront();
        $produk = Produk::firstOrFail();

        $qvResponse = $this->getJson("/produk/{$produk->id_produk}/quick-view");
        $qvResponse->assertStatus(200)
            ->assertJsonStructure([
                'id_produk',
                'nama_produk',
                'kategori',
                'deskripsi',
                'harga_formatted',
                'stok',
                'foto',
            ]);

        $katalogResponse = $this->get('/katalog?q=Truffle');
        $katalogResponse->assertStatus(200);
        $katalogResponse->assertSee('Dark Chocolate Truffle 70% 150g');
    }

    public function test_tambah_keranjang_menolak_tamu_dan_stok_habis_serta_berhasil_untuk_pelanggan(): void
    {
        $this->seedStorefront();

        $produkTersedia = Produk::where('stok', '>', 0)->firstOrFail();
        $produkHabis = Produk::where('stok', 0)->firstOrFail();

        // Tamu diarahkan ke login
        $this->post('/keranjang/tambah', ['id_produk' => $produkTersedia->id_produk])
            ->assertRedirect('/login');

        $pelanggan = Pengguna::create([
            'username' => 'pembeli_01',
            'password_hash' => Hash::make('Rahasia123'),
            'nama_lengkap' => 'Siti Aminah',
            'no_telepon' => '081234567891',
            'peran' => 'pelanggan',
            'percobaan_gagal' => 0,
            'terkunci_sampai' => null,
            'dibuat_pada' => now(),
        ]);

        // Produk stok = 0 ditolak
        $this->actingAs($pelanggan)
            ->from('/')
            ->post('/keranjang/tambah', ['id_produk' => $produkHabis->id_produk])
            ->assertRedirect('/')
            ->assertSessionHas('error');

        // Produk stok > 0 berhasil masuk ke keranjang
        $this->actingAs($pelanggan)
            ->from('/')
            ->post('/keranjang/tambah', [
                'id_produk' => $produkTersedia->id_produk,
                'jumlah' => 2,
            ])
            ->assertRedirect('/');

        $this->assertDatabaseHas('keranjang', [
            'id_pengguna' => $pelanggan->id_pengguna,
            'id_produk' => $produkTersedia->id_produk,
            'jumlah' => 2,
        ]);
    }
}
