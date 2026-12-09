<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use Illuminate\Support\Facades\Route;

// Storefront Pelanggan Yonik Chocolate (KF-01 s.d. KF-08)
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/produk/{produk}', fn (\App\Models\Produk $produk) => redirect()->route('katalog.index', ['q' => $produk->nama_produk]))->name('produk.show');
Route::get('/produk/{produk}/quick-view', [BerandaController::class, 'quickView'])->name('produk.quick-view');
Route::post('/keranjang/tambah', [KeranjangController::class, 'store'])->name('keranjang.store');

Route::get('/keranjang', fn () => redirect()->route('beranda'))->name('keranjang.index');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/pesanan/status', fn () => redirect()->route('beranda'))->name('pesanan.status');

// Autentikasi & Portal Admin Yonik Chocolate
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Route terproteksi AdminMiddleware
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/chart', [AdminDashboardController::class, 'chartData'])->name('dashboard.chart');
        Route::get('/dashboard/export', [AdminDashboardController::class, 'exportSummary'])->name('dashboard.export');

        // Placeholder Route Menu Operasional Sidebar agar navigasi bebas error
        Route::get('/produk', fn () => view('admin.placeholder', [
            'title' => 'Manajemen Produk',
            'subtitle' => 'Kelola katalog produk cokelat artisan dan stok inventaris (KF-10 & KF-11).',
            'kodeFitur' => 'KF-10',
        ]))->name('produk.index');

        Route::get('/produk/tambah', fn () => view('admin.placeholder', [
            'title' => 'Tambah Produk Baru',
            'subtitle' => 'Formulir penambahan varian produk Yonik Chocolate (KF-10).',
            'kodeFitur' => 'KF-10',
        ]))->name('produk.create');

        // Master Kategori Produk
        Route::get('/kategori/export', [AdminKategoriController::class, 'exportCsv'])->name('kategori.export');
        Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('kategori.index');
        Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{kategori}', [AdminKategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [AdminKategoriController::class, 'destroy'])->name('kategori.destroy');

        Route::get('/pesanan', fn () => view('admin.placeholder', [
            'title' => 'Manajemen Pesanan',
            'subtitle' => 'Pantau status pembayaran otomatis & proses pengiriman pesanan (KF-12).',
            'kodeFitur' => 'KF-12',
        ]))->name('pesanan.index');

        Route::get('/promosi', fn () => view('admin.placeholder', [
            'title' => 'Manajemen Promosi',
            'subtitle' => 'Atur kampanye diskon persentase dan potongan nominal (KF-13).',
            'kodeFitur' => 'KF-13',
        ]))->name('promosi.index');

        Route::get('/promosi/buat', fn () => view('admin.placeholder', [
            'title' => 'Buat Kampanye Promosi Baru',
            'subtitle' => 'Tambahkan program diskon baru untuk produk pilihan (KF-13).',
            'kodeFitur' => 'KF-13',
        ]))->name('promosi.create');

        // Laporan Penjualan & Analitik Transaksi (KF-14)
        Route::get('/laporan-penjualan', [AdminLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan-penjualan/log-harian', [AdminLaporanController::class, 'detailLogHarian'])->name('laporan.log');
        Route::get('/laporan-penjualan/export-csv', [AdminLaporanController::class, 'exportCsv'])->name('laporan.csv');
        Route::get('/laporan-penjualan/export-pdf', [AdminLaporanController::class, 'exportPdf'])->name('laporan.pdf');
    });
});
