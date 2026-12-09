<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Promosi;
use Illuminate\Database\Seeder;

class KatalogProdukSeeder extends Seeder
{
    /**
     * Seed 15 produk cokelat artisan Yonik Chocolate lengkap dengan atribut katalog.
     */
    public function run(): void
    {
        $kategoriData = [
            'Chocolate Bar' => 'Lempengan cokelat artisan single origin dengan tekstur lumer.',
            'Praline & Truffle' => 'Kreasi praline dan truffle lembut isi ganache premium.',
            'Spread & Butter Jam' => 'Selai cokelat dan cocoa butter murni tanpa minyak sawit.',
            'Artisan Gift Box' => 'Paket hantaran eksklusif untuk momen spesial.',
            'Raw Cocoa & Nibs' => 'Biji kakao panggang murni kaya antioksidan alami.',
        ];

        $kategoriMap = [];
        foreach ($kategoriData as $nama => $deskripsi) {
            $kat = Kategori::firstOrCreate(
                ['nama_kategori' => $nama],
                ['deskripsi' => $deskripsi]
            );
            $kategoriMap[$nama] = $kat->id_kategori;
        }

        $daftarProduk = [
            [
                'nama_produk' => 'Dark Chocolate Bar 70% Single Origin Sanggau',
                'kategori' => 'Chocolate Bar',
                'kadar_kakao' => '70% - 85% Intense Dark',
                'asal_kakao' => 'Sanggau, Kalbar',
                'label_badge' => 'Terlaris',
                'harga' => 50000,
                'stok' => 28,
                'unggulan' => true,
                'deskripsi' => '75 gram • Catatan rasa karamel panggang & buah beri hutan.',
                'promo' => false,
            ],
            [
                'nama_produk' => 'Artisanal Praline Heritage Box (12 pcs)',
                'kategori' => 'Praline & Truffle',
                'kadar_kakao' => '50% - 65% Balanced Semisweet',
                'asal_kakao' => 'Assorted Origin',
                'label_badge' => 'Hemat 15%',
                'harga' => 120000,
                'stok' => 16,
                'unggulan' => true,
                'deskripsi' => '12 pcs • Ganache matcha Uji, kopi Gayo, & karamel asin.',
                'promo' => true,
            ],
            [
                'nama_produk' => 'Milk Chocolate Salted Caramel Crunch',
                'kategori' => 'Chocolate Bar',
                'kadar_kakao' => 'Milk Chocolate Collection',
                'asal_kakao' => 'Tabanan, Bali',
                'label_badge' => null,
                'harga' => 45000,
                'stok' => 34,
                'unggulan' => false,
                'deskripsi' => '80 gram • Cokelat susu lembut dengan karamel laut Bali.',
                'promo' => false,
            ],
            [
                'nama_produk' => 'Hazelnut Dark Cocoa Butter Spread',
                'kategori' => 'Spread & Butter Jam',
                'kadar_kakao' => '50% - 65% Balanced Semisweet',
                'asal_kakao' => 'Berau, Kaltim',
                'label_badge' => 'Favorit Artisan',
                'harga' => 70000,
                'stok' => 19,
                'unggulan' => false,
                'deskripsi' => '220 gram • 100% mentega kakao murni tanpa minyak sawit.',
                'promo' => false,
            ],
            [
                'nama_produk' => 'Matcha White Truffle Infusion',
                'kategori' => 'Praline & Truffle',
                'kadar_kakao' => 'White Infusion (Matcha / Berry)',
                'asal_kakao' => 'Single Estate',
                'label_badge' => null,
                'harga' => 65000,
                'stok' => 22,
                'unggulan' => false,
                'deskripsi' => '8 pcs • Perpaduan matcha premium & cocoa butter murni.',
                'promo' => false,
            ],
            [
                'nama_produk' => 'Dark Chocolate Bar 85% Intense Papua',
                'kategori' => 'Chocolate Bar',
                'kadar_kakao' => '70% - 85% Intense Dark',
                'asal_kakao' => 'Ransiki, Papua',
                'label_badge' => null,
                'harga' => 52000,
                'stok' => 15,
                'unggulan' => false,
                'deskripsi' => '75 gram • Karakter earthy, rempah hangat & aftertaste panjang.',
                'promo' => false,
            ],
            [
                'nama_produk' => 'Signature Artisan Wooden Gift Box',
                'kategori' => 'Artisan Gift Box',
                'kadar_kakao' => '70% - 85% Intense Dark',
                'asal_kakao' => 'Koleksi Nusantara',
                'label_badge' => 'Special Gift',
                'harga' => 250000,
                'stok' => 9,
                'unggulan' => true,
                'deskripsi' => 'Box kayu jati berisi 4 Single Origin Bar + kartu ucapan eksklusif.',
                'promo' => false,
            ],
            [
                'nama_produk' => 'Cocoa Nibs Fermentasi Organik',
                'kategori' => 'Raw Cocoa & Nibs',
                'kadar_kakao' => '100% Dark Pure (No Sugar)',
                'asal_kakao' => 'Sanggau, Kalbar',
                'label_badge' => null,
                'harga' => 35000,
                'stok' => 40,
                'unggulan' => false,
                'deskripsi' => '200 gram • Superfood renyah kaya antioksidan alami.',
                'promo' => false,
            ],
            [
                'nama_produk' => 'Truffle Karamel Garam Laut Tabanan',
                'kategori' => 'Praline & Truffle',
                'kadar_kakao' => '70% - 85% Intense Dark',
                'asal_kakao' => 'Tabanan, Bali',
                'label_badge' => 'Terlaris',
                'harga' => 75000,
                'stok' => 14,
                'unggulan' => true,
                'deskripsi' => '9 pcs • Ganache couverture 70% dengan garam laut Tabanan.',
                'promo' => true,
            ],
            [
                'nama_produk' => '100% Pure Unsweetened Baking Bar',
                'kategori' => 'Chocolate Bar',
                'kadar_kakao' => '100% Dark Pure (No Sugar)',
                'asal_kakao' => 'Berau, Kaltim',
                'label_badge' => null,
                'harga' => 60000,
                'stok' => 21,
                'unggulan' => false,
                'deskripsi' => '100 gram • Cokelat murni tanpa gula tambahan untuk diet keto & baking.',
                'promo' => false,
            ],
            [
                'nama_produk' => 'Raspberry White Chocolate Bark 150g',
                'kategori' => 'Chocolate Bar',
                'kadar_kakao' => 'White Infusion (Matcha / Berry)',
                'asal_kakao' => 'Tabanan, Bali',
                'label_badge' => 'Baru',
                'harga' => 82000,
                'stok' => 11,
                'unggulan' => false,
                'deskripsi' => '150 gram • Cokelat putih cocoa butter dengan potongan buah beri kering.',
                'promo' => false,
            ],
            [
                'nama_produk' => 'Almond Butter Dark Cacao Spread',
                'kategori' => 'Spread & Butter Jam',
                'kadar_kakao' => '70% - 85% Intense Dark',
                'asal_kakao' => 'Ransiki, Papua',
                'label_badge' => null,
                'harga' => 88000,
                'stok' => 0,
                'unggulan' => false,
                'deskripsi' => '200 gram • Selai almond panggang berpadu dark cacao Papua (Stok habis sementara).',
                'promo' => false,
            ],
            [
                'nama_produk' => 'Royal Nusantara Tasting Hamper',
                'kategori' => 'Artisan Gift Box',
                'kadar_kakao' => '50% - 65% Balanced Semisweet',
                'asal_kakao' => 'Koleksi Nusantara',
                'label_badge' => 'Special Gift',
                'harga' => 320000,
                'stok' => 6,
                'unggulan' => false,
                'deskripsi' => 'Paket hantaran lengkap berisi praline, truffle, bar, dan selai cokelat.',
                'promo' => true,
            ],
            [
                'nama_produk' => 'Roasted Cacao Powder Single Origin 250g',
                'kategori' => 'Raw Cocoa & Nibs',
                'kadar_kakao' => '100% Dark Pure (No Sugar)',
                'asal_kakao' => 'Berau, Kaltim',
                'label_badge' => null,
                'harga' => 58000,
                'stok' => 25,
                'unggulan' => false,
                'deskripsi' => '250 gram • Bubuk kakao murni rendah lemak untuk minuman hangat & kue.',
                'promo' => false,
            ],
            [
                'nama_produk' => 'Milk Chocolate Roasted Cashew Bar',
                'kategori' => 'Chocolate Bar',
                'kadar_kakao' => 'Milk Chocolate Collection',
                'asal_kakao' => 'Ransiki, Papua',
                'label_badge' => null,
                'harga' => 48000,
                'stok' => 30,
                'unggulan' => false,
                'deskripsi' => '80 gram • Cokelat susu creamy bertabur kacang mete panggang renyah.',
                'promo' => false,
            ],
        ];

        $promoAktif = Promosi::where('status', 'aktif')
            ->whereDate('tanggal_selesai', '>=', now()->toDateString())
            ->first();

        if (! $promoAktif) {
            $promoAktif = Promosi::create([
                'judul_promosi' => 'Diskon Spesial Koleksi Artisan 15%',
                'deskripsi' => 'Potongan harga langsung 15% untuk produk pilihan Yonik Chocolate.',
                'jenis_diskon' => 'persentase',
                'nilai_diskon' => 15,
                'tanggal_mulai' => now()->startOfMonth()->toDateString(),
                'tanggal_selesai' => now()->endOfMonth()->toDateString(),
                'status' => 'aktif',
                'dibuat_pada' => now(),
            ]);
        }

        foreach ($daftarProduk as $index => $item) {
            $produk = Produk::updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                [
                    'id_kategori' => $kategoriMap[$item['kategori']],
                    'deskripsi' => $item['deskripsi'],
                    'kadar_kakao' => $item['kadar_kakao'],
                    'asal_kakao' => $item['asal_kakao'],
                    'label_badge' => $item['label_badge'],
                    'harga' => $item['harga'],
                    'stok' => $item['stok'],
                    'foto' => 'images/yonik-chocolate-artisan.jpg',
                    'unggulan' => $item['unggulan'],
                    'dibuat_pada' => now()->subDays(15 - $index),
                    'diubah_pada' => now(),
                ]
            );

            if ($item['promo'] && $promoAktif) {
                $promoAktif->produk()->syncWithoutDetaching([$produk->id_produk]);
            }
        }
    }
}
