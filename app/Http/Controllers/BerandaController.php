<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\Promosi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BerandaController extends Controller
{
    /**
     * Menampilkan Halaman Beranda Utama (Storefront — KF-01).
     */
    public function index(): View
    {
        $produkUnggulan = Produk::with('kategori')
            ->where('unggulan', true)
            ->orderByDesc('stok')
            ->first()
            ?? Produk::with('kategori')->first();

        $daftarKategori = Kategori::withCount('produk')
            ->orderByDesc('produk_count')
            ->orderBy('id_kategori')
            ->take(5)
            ->get();

        $semuaKategori = Kategori::orderBy('nama_kategori')->get();

        $produkFavorit = Produk::with('kategori')
            ->orderByDesc('unggulan')
            ->orderByDesc('id_produk')
            ->take(4)
            ->get();

        $totalProduk = Produk::count();

        $promosiAktif = Promosi::where('status', 'aktif')
            ->whereDate('tanggal_selesai', '>=', now()->toDateString())
            ->orderBy('tanggal_selesai')
            ->get();

        $jumlahKeranjang = Auth::check()
            ? (int) Keranjang::where('id_pengguna', Auth::id())->sum('jumlah')
            : 0;

        return view('pelanggan.beranda', [
            'produkUnggulan' => $produkUnggulan,
            'daftarKategori' => $daftarKategori,
            'semuaKategori' => $semuaKategori,
            'produkFavorit' => $produkFavorit,
            'totalProduk' => $totalProduk,
            'promosiAktif' => $promosiAktif,
            'jumlahKeranjang' => $jumlahKeranjang,
        ]);
    }

    /**
     * Endpoint JSON untuk Modal Quick View produk (KF-04).
     */
    public function quickView(Produk $produk): JsonResponse
    {
        $produk->load('kategori');

        return response()->json([
            'id_produk' => $produk->id_produk,
            'nama_produk' => $produk->nama_produk,
            'kategori' => $produk->kategori?->nama_kategori ?? 'Artisan Chocolate',
            'deskripsi' => $produk->deskripsi ?? 'Cokelat artisan berbahan 100% kakao alami pilihan.',
            'harga' => $produk->harga,
            'harga_formatted' => 'Rp ' . number_format($produk->harga, 0, ',', '.'),
            'stok' => $produk->stok,
            'foto' => asset($produk->foto ?: 'images/yonik-chocolate-artisan.jpg'),
        ]);
    }

    /**
     * Halaman Katalog Produk dengan dukungan pencarian (KF-03) dan filter kategori.
     */
    public function katalog(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori');

        $query = Produk::with('kategori');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_produk', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        if (! empty($kategoriId)) {
            $query->where('id_kategori', (int) $kategoriId);
        }

        $produkList = $query->orderByDesc('unggulan')->orderByDesc('id_produk')->paginate(12)->withQueryString();
        $semuaKategori = Kategori::withCount('produk')->orderBy('nama_kategori')->get();

        $jumlahKeranjang = Auth::check()
            ? (int) Keranjang::where('id_pengguna', Auth::id())->sum('jumlah')
            : 0;

        return view('pelanggan.katalog', [
            'produkList' => $produkList,
            'semuaKategori' => $semuaKategori,
            'searchQuery' => $q,
            'activeKategori' => $kategoriId,
            'jumlahKeranjang' => $jumlahKeranjang,
        ]);
    }
}
