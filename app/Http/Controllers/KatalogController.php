<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KatalogController extends Controller
{
    /**
     * Pilihan filter Kadar Kakao resmi pada sidebar katalog.
     */
    private const KADAR_KAKAO_OPTIONS = [
        '100% Dark Pure (No Sugar)',
        '70% - 85% Intense Dark',
        '50% - 65% Balanced Semisweet',
        'Milk Chocolate Collection',
        'White Infusion (Matcha / Berry)',
    ];

    /**
     * Pilihan filter Asal Kakao (Single Origin) resmi pada sidebar katalog.
     */
    private const ASAL_KAKAO_OPTIONS = [
        'Tabanan, Bali' => 'Tabanan, Bali (Fruity/Citrus)',
        'Berau, Kaltim' => 'Berau, Kaltim (Nutty/Earthy)',
        'Sanggau, Kalbar' => 'Sanggau, Kalbar (Woody/Floral)',
        'Ransiki, Papua' => 'Ransiki, Papua (Creamy/Spiced)',
    ];

    /**
     * Menampilkan Halaman Katalog Produk (3.4.2.2 — KF-02, KF-03 & KP-19).
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable'],
            'kadar_kakao' => ['nullable', 'array'],
            'kadar_kakao.*' => ['string', 'max:50'],
            'asal_kakao' => ['nullable', 'array'],
            'asal_kakao.*' => ['string', 'max:100'],
            'harga_min' => ['nullable', 'numeric', 'min:0'],
            'harga_max' => ['nullable', 'numeric', 'min:0'],
            'promo_only' => ['nullable', 'boolean'],
            'ready_stock' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:terpopuler,terbaru,harga_terendah,harga_tertinggi'],
        ]);

        $keyword = trim((string) ($validated['q'] ?? ''));

        // Mendukung ?kategori=1 (dari Beranda/Navbar) maupun ?kategori[]=1 (dari Sidebar)
        $rawKategori = $request->input('kategori', []);
        $selectedKategori = collect(is_array($rawKategori) ? $rawKategori : [$rawKategori])
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $selectedKadar = $validated['kadar_kakao'] ?? [];
        $selectedAsal = $validated['asal_kakao'] ?? [];
        $hargaMin = isset($validated['harga_min']) ? (int) $validated['harga_min'] : 20000;
        $hargaMax = isset($validated['harga_max']) ? (int) $validated['harga_max'] : 350000;
        $promoOnly = $request->boolean('promo_only');
        $readyStock = $request->boolean('ready_stock');
        $sort = $validated['sort'] ?? 'terpopuler';

        $query = Produk::with(['kategori', 'promosiAktif']);

        if ($keyword !== '') {
            $query->where(function ($sub) use ($keyword) {
                $sub->where('nama_produk', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('kadar_kakao', 'like', "%{$keyword}%")
                    ->orWhere('asal_kakao', 'like', "%{$keyword}%");
            });
        }

        if ($selectedKategori !== []) {
            $query->whereIn('id_kategori', $selectedKategori);
        }

        if ($selectedKadar !== []) {
            $query->whereIn('kadar_kakao', $selectedKadar);
        }

        if ($selectedAsal !== []) {
            $query->whereIn('asal_kakao', $selectedAsal);
        }

        if ($request->filled('harga_min')) {
            $query->where('harga', '>=', $hargaMin);
        }

        if ($request->filled('harga_max')) {
            $query->where('harga', '<=', $hargaMax);
        }

        if ($promoOnly) {
            $query->whereHas('promosiAktif');
        }

        if ($readyStock) {
            $query->where('stok', '>', 0);
        }

        match ($sort) {
            'terbaru' => $query->orderByDesc('dibuat_pada')->orderByDesc('id_produk'),
            'harga_terendah' => $query->orderBy('harga', 'asc'),
            'harga_tertinggi' => $query->orderBy('harga', 'desc'),
            default => $query->orderByDesc('unggulan')->orderByDesc('stok')->orderBy('id_produk'),
        };

        $produk = $query->paginate(9)->withQueryString();

        $semuaKategori = Kategori::withCount('produk')->orderBy('nama_kategori')->get();
        $totalSemuaProduk = Produk::count();

        $jumlahKeranjang = Auth::check()
            ? (int) Keranjang::where('id_pengguna', Auth::id())->sum('jumlah')
            : 0;

        // Bangun daftar tag filter aktif untuk bar atas
        $activeTags = [];
        if ($keyword !== '') {
            $activeTags[] = "Cari: \"{$keyword}\"";
        }
        if ($selectedKategori === []) {
            $activeTags[] = 'Semua Kategori';
        } else {
            foreach ($semuaKategori->whereIn('id_kategori', $selectedKategori) as $kat) {
                $activeTags[] = $kat->nama_kategori;
            }
        }
        foreach ($selectedKadar as $kadar) {
            $activeTags[] = $kadar;
        }
        foreach ($selectedAsal as $asal) {
            $activeTags[] = $asal;
        }
        if ($promoOnly) {
            $activeTags[] = 'Diskon & Promo';
        }
        if ($readyStock) {
            $activeTags[] = 'Stok Tersedia';
        }

        return view('pelanggan.katalog.index', [
            'produk' => $produk,
            'semuaKategori' => $semuaKategori,
            'totalSemuaProduk' => $totalSemuaProduk,
            'kadarOptions' => self::KADAR_KAKAO_OPTIONS,
            'asalOptions' => self::ASAL_KAKAO_OPTIONS,
            'keyword' => $keyword,
            'selectedKategori' => $selectedKategori,
            'selectedKadar' => $selectedKadar,
            'selectedAsal' => $selectedAsal,
            'hargaMin' => $hargaMin,
            'hargaMax' => $hargaMax,
            'promoOnly' => $promoOnly,
            'readyStock' => $readyStock,
            'sort' => $sort,
            'activeTags' => $activeTags,
            'jumlahKeranjang' => $jumlahKeranjang,
        ]);
    }
}
