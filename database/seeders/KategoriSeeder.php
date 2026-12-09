<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Seed 8 master kategori produk Yonik Chocolate sesuai atribut tabel kategori.
     */
    public function run(): void
    {
        $daftarKategori = [
            [
                'nama_kategori' => 'Artisan Chocolate Bar',
                'deskripsi' => 'Lini lempengan cokelat craft single-origin dengan proses koncing 48 jam untuk tekstur lumer sempurna.',
            ],
            [
                'nama_kategori' => 'Gourmet Truffles',
                'deskripsi' => 'Bola ganache krim segar berlapis bubuk kakao murni dengan isian lumer beraroma rempah Nusantara.',
            ],
            [
                'nama_kategori' => 'Handcrafted Pralines',
                'deskripsi' => 'Cokelat cetak berpola artistik dengan isian karamel asin, matcha Uji, dan kacang panggang pilihan.',
            ],
            [
                'nama_kategori' => 'Artisanal Spreads & Butters',
                'deskripsi' => 'Selai cokelat hazelnut giling halus tanpa minyak sawit tambahan, ideal untuk olesan roti artisan.',
            ],
            [
                'nama_kategori' => 'Raw Cocoa & Roasted Nibs',
                'deskripsi' => 'Biji kakao fermentasi dan panggang murni tanpa pemanis buatan, kaya antioksidan alami.',
            ],
            [
                'nama_kategori' => 'Hot Cocoa Mix & Powder',
                'deskripsi' => 'Serbuk cokelat tubruk pekat berbahan kakao murni dengan aroma vanila alami siap seduh.',
            ],
            [
                'nama_kategori' => 'Gift Box & Hampers Cokelat',
                'deskripsi' => 'Paket kurasi bingkisan eksklusif berisi kombinasi praline, truffle, dan craft bar untuk acara spesial.',
            ],
            [
                'nama_kategori' => 'Seasonal Limited Edition',
                'deskripsi' => 'Varian edisi terbatas yang dirilis khusus mengikuti musim panen kakao terbaik dan hari raya.',
            ],
        ];

        foreach ($daftarKategori as $item) {
            Kategori::updateOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                ['deskripsi' => $item['deskripsi']]
            );
        }
    }
}
