@extends('layouts.app')

@section('title', 'Katalog Produk — Yonik Chocolate')

@section('content')
<section class="py-5" style="background-color: #FAF5F0; min-height: 70vh;">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="small fw-bold text-uppercase mb-1" style="font-size: 0.72rem; letter-spacing: 0.08em; color: #C5833E;">
                    KOLEKSI COKELAT ARTISAN
                </div>
                <h1 class="h2 fw-bold font-serif mb-0" style="color: #2B150A;">Katalog Produk Yonik Chocolate</h1>
                @if ($searchQuery !== '')
                    <p class="small text-muted mt-1 mb-0">Menampilkan hasil pencarian untuk: <strong>"{{ $searchQuery }}"</strong></p>
                @endif
            </div>
            <a href="{{ route('beranda') }}" class="btn btn-sm btn-yc-outline px-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
            </a>
        </div>

        <!-- Filter Kategori -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('katalog.index', ['q' => $searchQuery]) }}" class="btn btn-sm {{ empty($activeKategori) ? 'btn-yc-dark' : 'btn-yc-outline' }} rounded-pill px-3">
                Semua Kategori
            </a>
            @foreach ($semuaKategori as $kat)
                <a href="{{ route('katalog.index', ['kategori' => $kat->id_kategori, 'q' => $searchQuery]) }}" class="btn btn-sm {{ (string) $activeKategori === (string) $kat->id_kategori ? 'btn-yc-dark' : 'btn-yc-outline' }} rounded-pill px-3">
                    {{ $kat->nama_kategori }} ({{ $kat->produk_count }})
                </a>
            @endforeach
        </div>

        <div class="row g-3">
            @forelse ($produkList as $prd)
                <div class="col-lg-3 col-md-6">
                    <div class="bg-white border rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between" style="border-color: #EDE4DC !important;">
                        <div>
                            <img src="{{ asset($prd->foto ?: 'images/yonik-chocolate-artisan.jpg') }}" alt="{{ $prd->nama_produk }}" class="w-100 object-fit-cover" style="height: 195px;" loading="lazy">
                            <div class="p-3">
                                <div class="small text-muted mb-1" style="font-size: 0.72rem;">{{ $prd->kategori?->nama_kategori ?? 'Artisan' }}</div>
                                <h2 class="h6 fw-bold mb-1">{{ $prd->nama_produk }}</h2>
                                <p class="small text-muted mb-0" style="font-size: 0.76rem;">{{ \Illuminate\Support\Str::limit($prd->deskripsi, 70) }}</p>
                            </div>
                        </div>
                        <div class="p-3 pt-0">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-extrabold">Rp {{ number_format($prd->harga, 0, ',', '.') }}</span>
                                <span class="badge rounded-pill {{ $prd->stok > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}" style="font-size: 0.68rem;">
                                    {{ $prd->stok > 0 ? "Stok: {$prd->stok} pcs" : 'Stok Habis' }}
                                </span>
                            </div>
                            <form action="{{ route('keranjang.store') }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="id_produk" value="{{ $prd->id_produk }}">
                                <button type="submit" class="btn btn-sm btn-yc-dark w-100" {{ $prd->stok <= 0 ? 'disabled' : '' }}>
                                    <i class="bi bi-cart-plus me-1"></i>+ Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="bg-white border rounded-4 p-5 text-center text-muted">
                        Produk tidak ditemukan. Coba kata kunci atau kategori lain.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $produkList->links('pagination::bootstrap-5') }}
        </div>
    </div>
</section>
@endsection
