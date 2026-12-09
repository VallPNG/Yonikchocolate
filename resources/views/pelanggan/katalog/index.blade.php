@extends('layouts.app')

@section('title', 'Katalog Cokelat Artisan — Yonik Chocolate')

@push('styles')
<style>
    .yc-katalog-bg {
        background-color: #FAF5F0;
        min-height: 80vh;
    }

    .yc-batch-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background-color: #FFFFFF;
        border: 1px solid #EDE4DC;
        color: #8B4513;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        padding: 0.28rem 0.75rem;
        border-radius: 999px;
    }

    .yc-temp-badge-card {
        background-color: #FFFFFF;
        border: 1px solid #EDE4DC;
        border-radius: 12px;
        padding: 0.65rem 1rem;
    }

    .yc-sidebar-card {
        background-color: #FFFFFF;
        border: 1px solid #EDE4DC;
        border-radius: 14px;
        padding: 1.25rem;
    }

    .yc-filter-group-title {
        font-size: 0.78rem;
        font-weight: 800;
        color: #2B150A;
        margin-bottom: 0.65rem;
    }

    .yc-filter-divider {
        border-top: 1px solid #F3E9E2;
        margin: 1rem 0;
    }

    .yc-filter-check .form-check-input:checked {
        background-color: #2B150A;
        border-color: #2B150A;
    }

    .yc-filter-count {
        font-size: 0.72rem;
        font-weight: 600;
        color: #7A5C4B;
        background-color: #FAF5F0;
        border-radius: 6px;
        padding: 0.1rem 0.45rem;
    }

    .yc-active-tag {
        background-color: #F3E9E2;
        color: #3B1E10;
        border: 1px solid #E5D7C9;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
    }

    .yc-kat-product-card {
        background-color: #FFFFFF;
        border: 1px solid #EDE4DC;
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .yc-kat-product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 28px -14px rgba(43, 21, 10, 0.16);
    }

    .yc-kat-img-box {
        position: relative;
        aspect-ratio: 4 / 3;
        background-color: #FAF5F0;
        overflow: hidden;
    }

    .yc-kat-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .yc-origin-pill {
        position: absolute;
        left: 10px;
        bottom: 10px;
        background-color: rgba(255, 255, 255, 0.94);
        color: #2B150A;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.22rem 0.6rem;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    /* List View Mode */
    .list-view-mode .col {
        flex: 0 0 100%;
        max-width: 100%;
    }

    .list-view-mode .yc-kat-product-card {
        flex-direction: row;
    }

    .list-view-mode .yc-kat-img-box {
        width: 240px;
        flex-shrink: 0;
        aspect-ratio: auto;
        min-height: 185px;
    }

    @media (max-width: 575.98px) {
        .list-view-mode .yc-kat-product-card {
            flex-direction: column;
        }
        .list-view-mode .yc-kat-img-box {
            width: 100%;
            aspect-ratio: 4 / 3;
        }
    }

    /* Custom Pagination Active Dark Chocolate */
    .pagination .page-item .page-link {
        color: #3B1E10;
        border-color: #EDE4DC;
        border-radius: 8px;
        margin: 0 2px;
        font-size: 0.82rem;
        font-weight: 600;
    }

    .pagination .page-item.active .page-link {
        background-color: #1E0D05;
        border-color: #1E0D05;
        color: #FFFFFF;
    }

    .yc-service-card {
        background-color: #FFFFFF;
        border: 1px solid #EDE4DC;
        border-radius: 14px;
        padding: 1.25rem;
        height: 100%;
    }

    .yc-service-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background-color: #FAF5F0;
        border: 1px solid #EDE4DC;
        color: #C5833E;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<div class="yc-katalog-bg py-4 pb-5">
    <div class="container">
        <!-- A. Breadcrumb & Header Halaman Katalog -->
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0" style="font-size: 0.78rem;">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-decoration-none text-muted">Beranda</a></li>
                <li class="breadcrumb-item active fw-semibold" style="color: #2B150A;" aria-current="page">Katalog Produk</li>
            </ol>
        </nav>

        <div class="mb-4">
            <h1 class="h2 fw-bold font-serif mb-1" style="color: #2B150A;">Katalog Cokelat Artisan Yonik</h1>
            <p class="small text-muted mb-0" style="max-width: 650px;">
                Temukan pilihan cokelat single origin nusantara murni, praline eksklusif berestetika tinggi, hingga selai kakao autentik dengan suhu simpan terjaga.
            </p>
        </div>

        <!-- B. Toolbar Pencarian, Pengurutan & Tag Filter Aktif -->
        <form action="{{ route('katalog.index') }}" method="GET" id="katalogFilterForm">
            <div class="bg-white border rounded-4 p-3 mb-3" style="border-color: #EDE4DC !important;">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <!-- Pencarian Katalog (KF-03) -->
                    <div class="input-group input-group-sm flex-grow-1" style="max-width: 480px;">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input
                            type="text"
                            name="q"
                            id="katalogSearchInput"
                            value="{{ $keyword }}"
                            class="form-control border-start-0 bg-light"
                            placeholder="Cari nama produk, kadar kakao, catatan rasa..."
                        >
                        <button type="submit" class="btn btn-yc-dark px-3">Cari</button>
                    </div>

                    <!-- Kontrol Urutkan & Grid/List View -->
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <label for="sortSelect" class="small text-muted fw-semibold mb-0">Urutkan:</label>
                        <select name="sort" id="sortSelect" class="form-select form-select-sm w-auto" onchange="document.getElementById('katalogFilterForm').submit()">
                            <option value="terpopuler" {{ $sort === 'terpopuler' ? 'selected' : '' }}>Terpopuler</option>
                            <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="harga_terendah" {{ $sort === 'harga_terendah' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="harga_tertinggi" {{ $sort === 'harga_tertinggi' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>

                        <div class="btn-group btn-group-sm" role="group" aria-label="Pengubah Tampilan">
                            <button type="button" id="gridViewBtn" class="btn btn-yc-dark" title="Tampilan Grid">
                                <i class="bi bi-grid-3x3-gap-fill"></i>
                            </button>
                            <button type="button" id="listViewBtn" class="btn btn-yc-outline" title="Tampilan Daftar">
                                <i class="bi bi-list-ul"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Baris Tag Filter Aktif -->
                <div class="d-flex flex-wrap align-items-center gap-2 pt-3 mt-3 border-top small" style="border-color: #F3E9E2 !important;">
                    <span class="text-muted fw-semibold">Filter Aktif:</span>
                    @foreach ($activeTags as $tag)
                        <span class="yc-active-tag">{{ $tag }}</span>
                    @endforeach
                    <a href="{{ route('katalog.index') }}" class="small fw-bold text-decoration-none ms-1" style="color: #C5833E;">
                        Reset Semua
                    </a>
                </div>
            </div>

            <!-- C. Area Utama Dua Kolom -->
            <div class="row g-4">
                <!-- Kolom Kiri (3 Kolom): Sidebar Filter Pilihan -->
                <aside class="col-lg-3">
                    <div class="yc-sidebar-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h6 fw-bold mb-0"><i class="bi bi-sliders me-2"></i>Filter Pilihan</h2>
                        </div>

                        <!-- Grup 1: Kategori Produk -->
                        <div class="yc-filter-group-title">Kategori Produk</div>
                        <div class="d-flex flex-column gap-2 yc-filter-check">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small fw-semibold">Semua Kategori</span>
                                <span class="yc-filter-count">{{ $totalSemuaProduk }}</span>
                            </div>
                            @foreach ($semuaKategori as $kat)
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="form-check mb-0">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="kategori[]"
                                            value="{{ $kat->id_kategori }}"
                                            id="kat_{{ $kat->id_kategori }}"
                                            {{ in_array($kat->id_kategori, $selectedKategori, true) ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label small" for="kat_{{ $kat->id_kategori }}">
                                            {{ $kat->nama_kategori }}
                                        </label>
                                    </div>
                                    <span class="yc-filter-count">{{ $kat->produk_count }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="yc-filter-divider"></div>

                        <!-- Grup 2: Kadar Kakao (% Cacao) -->
                        <div class="yc-filter-group-title">Kadar Kakao (% Cacao)</div>
                        <div class="d-flex flex-column gap-2 yc-filter-check">
                            @foreach ($kadarOptions as $idx => $kadar)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="kadar_kakao[]"
                                        value="{{ $kadar }}"
                                        id="kadar_{{ $idx }}"
                                        {{ in_array($kadar, $selectedKadar, true) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label small" for="kadar_{{ $idx }}">{{ $kadar }}</label>
                                </div>
                            @endforeach
                        </div>

                        <div class="yc-filter-divider"></div>

                        <!-- Grup 3: Rentang Harga (IDR) -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="yc-filter-group-title mb-0">Rentang Harga</span>
                            <span class="small text-muted" style="font-size: 0.72rem;">IDR (Rp)</span>
                        </div>
                        <input
                            type="range"
                            class="form-range mb-2"
                            id="hargaMaxRange"
                            min="20000"
                            max="350000"
                            step="5000"
                            value="{{ $hargaMax }}"
                        >
                        <div class="row g-2">
                            <div class="col-6">
                                <label for="hargaMinInput" class="form-label text-muted mb-1" style="font-size: 0.68rem;">Min (Rp)</label>
                                <input
                                    type="number"
                                    id="hargaMinInput"
                                    name="harga_min"
                                    value="{{ $hargaMin }}"
                                    min="0"
                                    step="5000"
                                    class="form-control form-control-sm"
                                >
                            </div>
                            <div class="col-6">
                                <label for="hargaMaxInput" class="form-label text-muted mb-1" style="font-size: 0.68rem;">Max (Rp)</label>
                                <input
                                    type="number"
                                    id="hargaMaxInput"
                                    name="harga_max"
                                    value="{{ $hargaMax }}"
                                    min="0"
                                    step="5000"
                                    class="form-control form-control-sm"
                                >
                            </div>
                        </div>

                        <div class="yc-filter-divider"></div>

                        <!-- Grup 4: Asal Kakao (Single Origin) -->
                        <div class="yc-filter-group-title">Asal Kakao (Single Origin)</div>
                        <div class="d-flex flex-column gap-2 yc-filter-check">
                            @foreach ($asalOptions as $val => $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="asal_kakao[]"
                                        value="{{ $val }}"
                                        id="asal_{{ \Illuminate\Support\Str::slug($val) }}"
                                        {{ in_array($val, $selectedAsal, true) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label small" for="asal_{{ \Illuminate\Support\Str::slug($val) }}">
                                        {{ $label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <div class="yc-filter-divider"></div>

                        <!-- Grup 5: Ketersediaan & Penawaran -->
                        <div class="yc-filter-group-title">Ketersediaan &amp; Penawaran</div>
                        <div class="d-flex flex-column gap-2 yc-filter-check mb-4">
                            <div class="form-check mb-0">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="promo_only"
                                    value="1"
                                    id="promo_only"
                                    {{ $promoOnly ? 'checked' : '' }}
                                >
                                <label class="form-check-label small" for="promo_only">Diskon &amp; Promo Spesial</label>
                            </div>
                            <div class="form-check mb-0">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="ready_stock"
                                    value="1"
                                    id="ready_stock"
                                    {{ $readyStock ? 'checked' : '' }}
                                >
                                <label class="form-check-label small" for="ready_stock">Ready Stock (Siap Kirim)</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-yc-caramel w-100 py-2">
                            Terapkan Filter
                        </button>
                    </div>
                </aside>
        </form>

                <!-- Kolom Kanan (9 Kolom): Grid Produk & Pagination -->
                <div class="col-lg-9">
                    <div class="mb-3 small">
                        <div class="text-muted">
                            Menampilkan <strong>{{ $produk->firstItem() ?? 0 }}&ndash;{{ $produk->lastItem() ?? 0 }}</strong> dari <strong>{{ $produk->total() }}</strong> produk cokelat artisan pilihan
                        </div>
                    </div>

                    @if ($produk->count() > 0)
                        <div id="productGridContainer" class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                            @foreach ($produk as $item)
                                <div class="col">
                                    <div class="yc-kat-product-card">
                                        <div class="yc-kat-img-box">
                                            <img
                                                src="{{ asset($item->foto ?: 'images/yonik-chocolate-artisan.jpg') }}"
                                                alt="{{ $item->nama_produk }}"
                                                loading="lazy"
                                            >
                                            @if ($item->stok <= 0)
                                                <span class="badge bg-danger position-absolute top-0 start-0 m-2 px-2 py-1" style="font-size: 0.68rem;">
                                                    Stok Habis
                                                </span>
                                            @elseif ($item->persen_diskon > 0)
                                                <span class="badge position-absolute top-0 start-0 m-2 px-2 py-1" style="background-color: #C5833E; font-size: 0.68rem;">
                                                    Hemat {{ $item->persen_diskon }}%
                                                </span>
                                            @elseif ($item->label_badge)
                                                <span class="badge position-absolute top-0 start-0 m-2 px-2 py-1" style="background-color: #2B150A; font-size: 0.68rem;">
                                                    {{ $item->label_badge }}
                                                </span>
                                            @endif

                                            @if ($item->asal_kakao)
                                                <span class="yc-origin-pill">{{ $item->asal_kakao }}</span>
                                            @endif
                                        </div>

                                        <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                            <div>
                                                <h3 class="h6 fw-bold mb-1">
                                                    <a href="{{ route('produk.show', $item) }}" class="text-decoration-none" style="color: #2B150A;">
                                                        {{ $item->nama_produk }}
                                                    </a>
                                                </h3>

                                                <p class="small text-muted mb-3" style="font-size: 0.76rem; line-height: 1.45;">
                                                    {{ \Illuminate\Support\Str::limit($item->deskripsi, 75) }}
                                                </p>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center gap-2 pt-2 border-top" style="border-color: #F3E9E2 !important;">
                                                <div class="lh-sm">
                                                    @if ($item->persen_diskon > 0)
                                                        <div class="fw-extrabold fs-6" style="color: #B87A38;">
                                                            Rp {{ number_format($item->harga_diskon, 0, ',', '.') }}
                                                        </div>
                                                        <div class="small text-muted text-decoration-line-through" style="font-size: 0.72rem;">
                                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                                        </div>
                                                    @else
                                                        <div class="fw-extrabold fs-6" style="color: #2B150A;">
                                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                                        </div>
                                                    @endif
                                                </div>

                                                <form action="{{ route('keranjang.store') }}" method="POST" class="m-0">
                                                    @csrf
                                                    <input type="hidden" name="id_produk" value="{{ $item->id_produk }}">
                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-yc-dark px-3"
                                                        {{ $item->stok <= 0 ? 'disabled' : '' }}
                                                    >
                                                        @if ($item->stok <= 0)
                                                            Stok Habis
                                                        @else
                                                            <i class="bi bi-cart-plus me-1"></i>+ Keranjang
                                                        @endif
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination Bawah -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 pt-3 border-top small" style="border-color: #EDE4DC !important;">
                            <div class="text-muted">
                                Halaman <strong>{{ $produk->currentPage() }}</strong> dari <strong>{{ $produk->lastPage() }}</strong> ({{ $produk->total() }} produk tersedia)
                            </div>
                            <div>
                                {{ $produk->onEachSide(1)->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    @else
                        <!-- Empty State (Skenario U03) -->
                        <div class="bg-white border rounded-4 p-5 text-center" style="border-color: #EDE4DC !important;">
                            <div class="mb-3">
                                <span class="yc-service-icon" style="width: 56px; height: 56px; font-size: 1.5rem;">
                                    <i class="bi bi-search"></i>
                                </span>
                            </div>
                            <h3 class="h5 fw-bold mb-2" style="color: #2B150A;">Produk tidak ditemukan</h3>
                            <p class="small text-muted mx-auto mb-4" style="max-width: 420px;">
                                Maaf, tidak ada produk cokelat yang sesuai dengan kata kunci atau filter yang Anda pilih.
                            </p>
                            <a href="{{ route('katalog.index') }}" class="btn btn-yc-caramel btn-sm px-4 py-2">
                                Reset Pencarian &amp; Filter
                            </a>
                        </div>
                    @endif
                </div>
            </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Sinkronisasi Range Slider & Input Harga Max
        const rangeSlider = document.getElementById('hargaMaxRange');
        const maxInput = document.getElementById('hargaMaxInput');

        if (rangeSlider && maxInput) {
            rangeSlider.addEventListener('input', function () {
                maxInput.value = this.value;
            });
            maxInput.addEventListener('input', function () {
                if (this.value) {
                    rangeSlider.value = Math.min(350000, Math.max(20000, parseInt(this.value, 10) || 350000));
                }
            });
        }

        // 2. Pengubah Tampilan Grid View / List View
        const gridBtn = document.getElementById('gridViewBtn');
        const listBtn = document.getElementById('listViewBtn');
        const container = document.getElementById('productGridContainer');

        if (gridBtn && listBtn && container) {
            gridBtn.addEventListener('click', function () {
                container.classList.remove('list-view-mode');
                gridBtn.classList.replace('btn-yc-outline', 'btn-yc-dark');
                listBtn.classList.replace('btn-yc-dark', 'btn-yc-outline');
            });

            listBtn.addEventListener('click', function () {
                container.classList.add('list-view-mode');
                listBtn.classList.replace('btn-yc-outline', 'btn-yc-dark');
                gridBtn.classList.replace('btn-yc-dark', 'btn-yc-outline');
            });
        }
    });
</script>
@endpush
