<?php

namespace Database\Seeders;

use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Promosi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DashboardDummySeeder extends Seeder
{
    /**
     * Seed data dummy realistis untuk Dashboard Utama Admin Yonik Chocolate.
     */
    public function run(): void
    {
        // 1. Kategori Produk (8 Kategori)
        $daftarKategori = [
            ['nama_kategori' => 'Artisan Truffle', 'deskripsi' => 'Truffle cokelat lumer buatan tangan dengan ganache premium.'],
            ['nama_kategori' => 'Raw & Nibs', 'deskripsi' => 'Biji kakao panggang dan nibs murni tanpa pemanis.'],
            ['nama_kategori' => 'Chocolate Bar', 'deskripsi' => 'Batangan cokelat craft dari kakao pilihan Nusantara.'],
            ['nama_kategori' => 'Spread & Jam', 'deskripsi' => 'Selai cokelat oles lembut berbahan hazelnut dan kakao.'],
            ['nama_kategori' => 'Praline', 'deskripsi' => 'Koleksi praline isi karamel, matcha, dan kacang panggang.'],
            ['nama_kategori' => 'Hot Cocoa Mix', 'deskripsi' => 'Bubuk minuman cokelat panas pekat siap seduh.'],
            ['nama_kategori' => 'Gift Hampers', 'deskripsi' => 'Paket hantaran cokelat artisan untuk momen spesial.'],
            ['nama_kategori' => 'Single Origin', 'deskripsi' => 'Cokelat satu asal kebun kakao terbaik Indonesia.'],
        ];

        $kategoriMap = [];
        foreach ($daftarKategori as $kat) {
            $record = Kategori::firstOrCreate(
                ['nama_kategori' => $kat['nama_kategori']],
                ['deskripsi' => $kat['deskripsi']]
            );
            $kategoriMap[$kat['nama_kategori']] = $record->id_kategori;
        }

        // 2. Produk Cokelat Artisan Yonik Chocolate
        $daftarProduk = [
            [
                'nama_produk' => 'Dark Chocolate Truffle 70% 150g',
                'kategori' => 'Artisan Truffle',
                'harga' => 115000,
                'stok' => 0,
                'unggulan' => true,
                'deskripsi' => 'Truffle cokelat hitam 70% kakao dengan tekstur ganache lembut.',
            ],
            [
                'nama_produk' => 'Cocoa Nibs Roasted Bali 200g',
                'kategori' => 'Raw & Nibs',
                'harga' => 85000,
                'stok' => 0,
                'unggulan' => false,
                'deskripsi' => 'Potongan biji kakao panggang asal Bali kaya antioksidan.',
            ],
            [
                'nama_produk' => 'Single Origin Flores 85% Bar',
                'kategori' => 'Chocolate Bar',
                'harga' => 75000,
                'stok' => 4,
                'unggulan' => true,
                'deskripsi' => 'Cokelat batang 85% dari biji kakao fermentasi Flores.',
            ],
            [
                'nama_produk' => 'Milk Chocolate Hazelnut Spread',
                'kategori' => 'Spread & Jam',
                'harga' => 92000,
                'stok' => 7,
                'unggulan' => false,
                'deskripsi' => 'Selai cokelat susu lembut dengan kacang hazelnut panggang.',
            ],
            [
                'nama_produk' => 'Matcha White Chocolate Praline',
                'kategori' => 'Praline',
                'harga' => 125000,
                'stok' => 48,
                'unggulan' => true,
                'deskripsi' => 'Praline cokelat putih berpadu bubuk matcha Uji autentik.',
            ],
            [
                'nama_produk' => 'Salted Caramel Dark Praline Box',
                'kategori' => 'Praline',
                'harga' => 140000,
                'stok' => 25,
                'unggulan' => true,
                'deskripsi' => 'Kotak isi 12 praline karamel asin dalam balutan dark chocolate.',
            ],
            [
                'nama_produk' => 'Aceh Gayo 72% Craft Bar',
                'kategori' => 'Single Origin',
                'harga' => 78000,
                'stok' => 34,
                'unggulan' => false,
                'deskripsi' => 'Cokelat craft 72% dengan aroma buah beri dan rempah Gayo.',
            ],
            [
                'nama_produk' => 'Signature Hot Cocoa Tin 250g',
                'kategori' => 'Hot Cocoa Mix',
                'harga' => 98000,
                'stok' => 19,
                'unggulan' => false,
                'deskripsi' => 'Serbuk cokelat panas artisan dalam kemasan kaleng kedap udara.',
            ],
            [
                'nama_produk' => 'Yonik Royal Artisan Hamper',
                'kategori' => 'Gift Hampers',
                'harga' => 350000,
                'stok' => 12,
                'unggulan' => true,
                'deskripsi' => 'Paket hadiah eksklusif berisi praline, truffle, dan craft bar.',
            ],
            [
                'nama_produk' => 'Roasted Almond Dark Bark 180g',
                'kategori' => 'Chocolate Bar',
                'harga' => 89000,
                'stok' => 30,
                'unggulan' => false,
                'deskripsi' => 'Cokelat hitam renyah bertabur irisan almond panggang dan sea salt.',
            ],
        ];

        $produkList = [];
        foreach ($daftarProduk as $index => $item) {
            $produk = Produk::firstOrCreate(
                ['nama_produk' => $item['nama_produk']],
                [
                    'id_kategori' => $kategoriMap[$item['kategori']],
                    'deskripsi' => $item['deskripsi'],
                    'harga' => $item['harga'],
                    'stok' => $item['stok'],
                    'foto' => 'images/yonik-chocolate-artisan.jpg',
                    'unggulan' => $item['unggulan'],
                    'dibuat_pada' => now()->subDays(20 - $index),
                    'diubah_pada' => now()->subDays(2),
                ]
            );
            $produkList[] = $produk;
        }

        // 3. Promosi Berjalan (3 Kampanye Aktif)
        $promosiData = [
            [
                'judul_promosi' => 'Spesial Hari Jadi: Diskon 20%',
                'deskripsi' => 'Potongan harga spesial ulang tahun Yonik Chocolate untuk produk pilihan.',
                'jenis_diskon' => 'persentase',
                'nilai_diskon' => 20,
                'tanggal_mulai' => now()->startOfMonth()->toDateString(),
                'tanggal_selesai' => now()->endOfMonth()->toDateString(),
                'produk_indices' => [0, 2, 4, 5, 6, 8],
            ],
            [
                'judul_promosi' => 'Flash Sale Dark Bar: Potongan Rp 15.000',
                'deskripsi' => 'Hemat Rp 15.000 untuk pembelian varian dark chocolate bar.',
                'jenis_diskon' => 'nominal',
                'nilai_diskon' => 15000,
                'tanggal_mulai' => now()->subDays(1)->toDateString(),
                'tanggal_selesai' => now()->addDays(5)->toDateString(),
                'produk_indices' => [2, 6, 9],
            ],
            [
                'judul_promosi' => 'Bundling Artisan Praline: Diskon 10%',
                'deskripsi' => 'Diskon 10% untuk paket bundling praline dan truffle artisan.',
                'jenis_diskon' => 'persentase',
                'nilai_diskon' => 10,
                'tanggal_mulai' => now()->startOfMonth()->toDateString(),
                'tanggal_selesai' => now()->addDays(14)->toDateString(),
                'produk_indices' => [0, 4, 5],
            ],
        ];

        foreach ($promosiData as $promo) {
            $record = Promosi::firstOrCreate(
                ['judul_promosi' => $promo['judul_promosi']],
                [
                    'id_produk' => $produkList[$promo['produk_indices'][0]]->id_produk,
                    'deskripsi' => $promo['deskripsi'],
                    'jenis_diskon' => $promo['jenis_diskon'],
                    'nilai_diskon' => $promo['nilai_diskon'],
                    'tanggal_mulai' => $promo['tanggal_mulai'],
                    'tanggal_selesai' => $promo['tanggal_selesai'],
                    'status' => 'aktif',
                    'dibuat_pada' => now()->subDays(5),
                ]
            );

            $syncIds = array_map(fn ($idx) => $produkList[$idx]->id_produk, $promo['produk_indices']);
            $record->produk()->syncWithoutDetaching($syncIds);
        }

        // 4. Pelanggan Sampel
        $pelangganData = [
            ['username' => 'budi_santoso', 'nama_lengkap' => 'Budi Santoso', 'no_telepon' => '081234500001'],
            ['username' => 'dewi_sartika', 'nama_lengkap' => 'Dewi Sartika', 'no_telepon' => '081234500002'],
            ['username' => 'ahmad_fauzi', 'nama_lengkap' => 'Ahmad Fauzi', 'no_telepon' => '081234500003'],
            ['username' => 'lestari_putri', 'nama_lengkap' => 'Lestari Putri', 'no_telepon' => '081234500004'],
            ['username' => 'reza_pratama', 'nama_lengkap' => 'Reza Pratama', 'no_telepon' => '081234500005'],
        ];

        $pelangganList = [];
        foreach ($pelangganData as $cust) {
            $pelangganList[] = Pengguna::firstOrCreate(
                ['username' => $cust['username']],
                [
                    'password_hash' => Hash::make('Pelanggan#2026'),
                    'nama_lengkap' => $cust['nama_lengkap'],
                    'no_telepon' => $cust['no_telepon'],
                    'peran' => 'pelanggan',
                    'percobaan_gagal' => 0,
                    'terkunci_sampai' => null,
                    'dibuat_pada' => now()->subDays(30),
                ]
            );
        }

        // 5. Transaksi Pesanan & Pembayaran (7 Hari Terakhir + Riwayat Bulan Sebelumnya)
        $transaksiSampel = [
            // Hari ini (0 hari lalu)
            [
                'kode' => 'YC-' . now()->format('ymd') . '-0001',
                'pelanggan_idx' => 0,
                'alamat' => 'Jl. Darmo Permai No. 18, Surabaya, Jawa Timur',
                'total' => 275000,
                'status_pesanan' => 'Diproses',
                'status_pembayaran' => 'berhasil',
                'metode' => 'QRIS Midtrans',
                'days_ago' => 0,
                'hours_ago' => 1,
                'produk_idx' => 5,
                'jumlah' => 2,
            ],
            [
                'kode' => 'YC-' . now()->format('ymd') . '-0002',
                'pelanggan_idx' => 1,
                'alamat' => 'Jl. Kemang Raya No. 42, Jakarta Selatan, DKI Jakarta',
                'total' => 410000,
                'status_pesanan' => 'Menunggu Pembayaran',
                'status_pembayaran' => 'menunggu',
                'metode' => 'BCA Virtual Account',
                'days_ago' => 0,
                'hours_ago' => 2,
                'produk_idx' => 8,
                'jumlah' => 1,
            ],
            [
                'kode' => 'YC-' . now()->format('ymd') . '-0003',
                'pelanggan_idx' => 2,
                'alamat' => 'Jl. Dago Pakar No. 9, Bandung, Jawa Barat',
                'total' => 180000,
                'status_pesanan' => 'Dikirim',
                'status_pembayaran' => 'berhasil',
                'metode' => 'GoPay',
                'days_ago' => 0,
                'hours_ago' => 4,
                'produk_idx' => 4,
                'jumlah' => 1,
            ],
            // 1 hari lalu
            [
                'kode' => 'YC-' . now()->subDays(1)->format('ymd') . '-0088',
                'pelanggan_idx' => 3,
                'alamat' => 'Jl. Ijen Boulevard No. 12, Malang, Jawa Timur',
                'total' => 650000,
                'status_pesanan' => 'Selesai',
                'status_pembayaran' => 'berhasil',
                'metode' => 'Mandiri Virtual Account',
                'days_ago' => 1,
                'hours_ago' => 3,
                'produk_idx' => 8,
                'jumlah' => 2,
            ],
            [
                'kode' => 'YC-' . now()->subDays(1)->format('ymd') . '-0082',
                'pelanggan_idx' => 4,
                'alamat' => 'Jl. Pandanaran No. 55, Semarang, Jawa Tengah',
                'total' => 120000,
                'status_pesanan' => 'Dibatalkan',
                'status_pembayaran' => 'kedaluwarsa',
                'metode' => 'BNI Virtual Account',
                'days_ago' => 1,
                'hours_ago' => 7,
                'produk_idx' => 6,
                'jumlah' => 1,
            ],
            // 2-6 hari lalu (untuk grafik 7 hari terakhir)
            [
                'kode' => 'YC-' . now()->subDays(2)->format('ymd') . '-0075',
                'pelanggan_idx' => 0,
                'alamat' => 'Jl. Darmo Permai No. 18, Surabaya, Jawa Timur',
                'total' => 480000,
                'status_pesanan' => 'Selesai',
                'status_pembayaran' => 'berhasil',
                'metode' => 'QRIS Midtrans',
                'days_ago' => 2,
                'hours_ago' => 5,
                'produk_idx' => 5,
                'jumlah' => 3,
            ],
            [
                'kode' => 'YC-' . now()->subDays(3)->format('ymd') . '-0064',
                'pelanggan_idx' => 2,
                'alamat' => 'Jl. Dago Pakar No. 9, Bandung, Jawa Barat',
                'total' => 520000,
                'status_pesanan' => 'Diproses',
                'status_pembayaran' => 'berhasil',
                'metode' => 'BCA Virtual Account',
                'days_ago' => 3,
                'hours_ago' => 4,
                'produk_idx' => 8,
                'jumlah' => 1,
            ],
            [
                'kode' => 'YC-' . now()->subDays(4)->format('ymd') . '-0051',
                'pelanggan_idx' => 1,
                'alamat' => 'Jl. Kemang Raya No. 42, Jakarta Selatan, DKI Jakarta',
                'total' => 390000,
                'status_pesanan' => 'Selesai',
                'status_pembayaran' => 'berhasil',
                'metode' => 'GoPay',
                'days_ago' => 4,
                'hours_ago' => 6,
                'produk_idx' => 4,
                'jumlah' => 3,
            ],
            [
                'kode' => 'YC-' . now()->subDays(5)->format('ymd') . '-0043',
                'pelanggan_idx' => 3,
                'alamat' => 'Jl. Ijen Boulevard No. 12, Malang, Jawa Timur',
                'total' => 410000,
                'status_pesanan' => 'Selesai',
                'status_pembayaran' => 'berhasil',
                'metode' => 'QRIS Midtrans',
                'days_ago' => 5,
                'hours_ago' => 2,
                'produk_idx' => 7,
                'jumlah' => 4,
            ],
            [
                'kode' => 'YC-' . now()->subDays(6)->format('ymd') . '-0031',
                'pelanggan_idx' => 4,
                'alamat' => 'Jl. Pandanaran No. 55, Semarang, Jawa Tengah',
                'total' => 320000,
                'status_pesanan' => 'Selesai',
                'status_pembayaran' => 'berhasil',
                'metode' => 'Mandiri Virtual Account',
                'days_ago' => 6,
                'hours_ago' => 5,
                'produk_idx' => 9,
                'jumlah' => 3,
            ],
            // 12 hari lalu & bulan sebelumnya (untuk grafik 30 hari & bulanan)
            [
                'kode' => 'YC-' . now()->subDays(12)->format('ymd') . '-0019',
                'pelanggan_idx' => 0,
                'alamat' => 'Jl. Darmo Permai No. 18, Surabaya, Jawa Timur',
                'total' => 740000,
                'status_pesanan' => 'Selesai',
                'status_pembayaran' => 'berhasil',
                'metode' => 'BCA Virtual Account',
                'days_ago' => 12,
                'hours_ago' => 3,
                'produk_idx' => 8,
                'jumlah' => 2,
            ],
            [
                'kode' => 'YC-' . now()->subMonths(1)->format('ymd') . '-0011',
                'pelanggan_idx' => 1,
                'alamat' => 'Jl. Kemang Raya No. 42, Jakarta Selatan, DKI Jakarta',
                'total' => 890000,
                'status_pesanan' => 'Selesai',
                'status_pembayaran' => 'berhasil',
                'metode' => 'QRIS Midtrans',
                'days_ago' => 35,
                'hours_ago' => 2,
                'produk_idx' => 8,
                'jumlah' => 2,
            ],
        ];

        foreach ($transaksiSampel as $trx) {
            $waktuPesan = now()->subDays($trx['days_ago'])->subHours($trx['hours_ago']);
            $pelanggan = $pelangganList[$trx['pelanggan_idx']];
            $produk = $produkList[$trx['produk_idx']];

            $pesanan = Pesanan::firstOrCreate(
                ['kode_pesanan' => $trx['kode']],
                [
                    'id_pengguna' => $pelanggan->id_pengguna,
                    'nama_penerima' => $pelanggan->nama_lengkap,
                    'no_telepon' => $pelanggan->no_telepon,
                    'alamat_pengiriman' => $trx['alamat'],
                    'catatan' => 'Mohon kemas dengan ice gel pack agar cokelat tetap terjaga.',
                    'total_harga' => $trx['total'],
                    'status_pesanan' => $trx['status_pesanan'],
                    'batas_bayar' => $waktuPesan->copy()->addHours(24),
                    'tanggal_pesanan' => $waktuPesan,
                    'diubah_pada' => $waktuPesan,
                ]
            );

            if ($pesanan->detailPesanan()->count() === 0) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_produk' => $produk->id_produk,
                    'harga_satuan' => $produk->harga,
                    'jumlah' => $trx['jumlah'],
                    'subtotal' => $trx['total'],
                ]);
            }

            Pembayaran::firstOrCreate(
                ['id_pesanan' => $pesanan->id_pesanan],
                [
                    'metode_pembayaran' => $trx['metode'],
                    'jumlah_bayar' => $trx['total'],
                    'status_pembayaran' => $trx['status_pembayaran'],
                    'id_transaksi_gateway' => 'MID-' . strtoupper(substr(md5($trx['kode']), 0, 10)),
                    'waktu_bayar' => $trx['status_pembayaran'] === 'berhasil' ? $waktuPesan->copy()->addMinutes(5) : null,
                    'dibuat_pada' => $waktuPesan,
                ]
            );
        }
    }
}
