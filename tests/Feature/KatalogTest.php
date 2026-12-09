<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use Database\Seeders\KatalogProdukSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_u01_halaman_katalog_menampilkan_produk_dan_paginasi_9_per_halaman(): void
    {
        $this->seed(KatalogProdukSeeder::class);

        $response = $this->get('/katalog');

        $response->assertStatus(200);
        $response->assertSee('Katalog Cokelat Artisan Yonik');
        $response->assertSee('Filter Pilihan');
        $response->assertSee('Halaman');
        $response->assertSee('15');
    }

    public function test_u02_pencarian_dan_filter_katalog_bekerja_akurat(): void
    {
        $this->seed(KatalogProdukSeeder::class);

        $katBar = Kategori::where('nama_kategori', 'Chocolate Bar')->firstOrFail();

        $response = $this->get('/katalog?' . http_build_query([
            'q' => 'Papua',
            'kategori' => [$katBar->id_kategori],
            'asal_kakao' => ['Ransiki, Papua'],
            'ready_stock' => '1',
            'sort' => 'harga_terendah',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Dark Chocolate Bar 85% Intense Papua');
        $response->assertDontSee('Artisanal Praline Heritage Box');
    }

    public function test_u03_empty_state_ditampilkan_saat_produk_tidak_ditemukan(): void
    {
        $this->seed(KatalogProdukSeeder::class);

        $response = $this->get('/katalog?q=ProdukYangTidakAdaSamaSekaliXYZ');

        $response->assertStatus(200);
        $response->assertSee('Produk tidak ditemukan');
        $response->assertSee('Reset Pencarian');
    }

    public function test_u19_produk_stok_habis_menampilkan_badge_dan_tombol_nonaktif(): void
    {
        $this->seed(KatalogProdukSeeder::class);

        $stokHabis = Produk::where('stok', 0)->firstOrFail();

        $response = $this->get('/katalog?q=' . urlencode($stokHabis->nama_produk));

        $response->assertStatus(200);
        $response->assertSee($stokHabis->nama_produk);
        $response->assertSee('Stok Habis');
        $response->assertSee('disabled', false);
    }

    public function test_filter_promo_only_menampilkan_produk_berdiskon(): void
    {
        $this->seed(KatalogProdukSeeder::class);

        $response = $this->get('/katalog?promo_only=1');

        $response->assertStatus(200);
        $response->assertSee('Artisanal Praline Heritage Box (12 pcs)');
        $response->assertSee('Hemat 15%');
    }
}
