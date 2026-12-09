@extends('layouts.app')

@section('title', 'Yonik Chocolate — Kemurnian Kakao Nusantara')

@push('styles')
<style>
    /* Hero Section */
    .yc-hero-section {
        background: linear-gradient(180deg, #FAF5F0 0%, #F5ECE4 100%);
        padding: 3.25rem 0 3.75rem;
    }

    .yc-eyebrow-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background-color: #FFFFFF;
        border: 1px solid #EDE4DC;
        color: #8B4513;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
    }

    .yc-hero-title {
        font-size: clamp(2rem, 3.8vw, 3.05rem);
        font-weight: 700;
        line-height: 1.15;
        color: #2B150A;
    }

    .yc-hero-highlight {
        color: #C5833E;
        font-style: italic;
    }

    .yc-advantage-mini {
        background-color: rgba(255, 255, 255, 0.85);
        border: 1px solid #EDE4DC;
        border-radius: 12px;
        padding: 0.75rem 0.85rem;
        font-size: 0.76rem;
        font-weight: 600;
        color: #3B1E10;
        display: flex;
        align-items: center;
        gap: 0.55rem;
        height: 100%;
    }

    .yc-featured-card {
        background-color: #FFFFFF;
        border: 1px solid #EDE4DC;
        border-radius: 18px;
        padding: 1rem;
        box-shadow: 0 24px 50px -18px rgba(43, 21, 10, 0.16);
    }

    .yc-featured-img-wrap {
        position: relative;
        border-radius: 14px;
        overflow: hidden;
        height: 270px;
        background-color: #2B150A;
    }

    .yc-featured-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .yc-price-pill {
        position: absolute;
        right: 12px;
        bottom: 12px;
        background-color: #FFFFFF;
        color: #2B150A;
        font-weight: 800;
        font-size: 0.95rem;
        padding: 0.4rem 0.85rem;
        border-radius: 10px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.14);
    }

    .yc-flavor-tag {
        background-color: #FAF5F0;
        border: 1px solid #EDE4DC;
        color: #7A5C4B;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.22rem 0.6rem;
        border-radius: 999px;
    }

    /* Category & Product Cards */
    .yc-cat-card {
        background-color: #FAF5F0;
        border: 1px solid #EDE4DC;
        border-radius: 14px;
        padding: 0.75rem;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .yc-cat-card:hover {
        transform: translateY(-4px);
        border-color: #C5833E;
        box-shadow: 0 12px 26px -12px rgba(59, 30, 16, 0.16);
        color: inherit;
    }

    .yc-cat-img {
        height: 120px;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 0.75rem;
    }

    .yc-cat-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .yc-product-card {
        background-color: #FFFFFF;
        border: 1px solid #EDE4DC;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .yc-product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px -14px rgba(59, 30, 16, 0.15);
    }

    .yc-product-img-wrap {
        position: relative;
        height: 205px;
        background-color: #FAF5F0;
        overflow: hidden;
    }

    .yc-product-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .yc-wishlist-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 32px;
        height: 32px;
        border-radius: 999px;
        border: 0;
        background-color: rgba(255, 255, 255, 0.92);
        color: #3B1E10;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    /* Dark Promo Banner */
    .yc-promo-banner {
        background: linear-gradient(135deg, #2B150A 0%, #3B1E10 100%);
        border-radius: 20px;
        padding: 2.25rem;
        color: #FFFFFF;
    }

    .yc-coupon-btn {
        background-color: rgba(255, 255, 255, 0.14);
        border: 1px dashed #C5833E;
        color: #FDE6C4;
        font-weight: 800;
        letter-spacing: 0.06em;
        padding: 0.2rem 0.65rem;
        border-radius: 6px;
        cursor: pointer;
    }

    .yc-countdown-box {
        background-color: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 10px;
        min-width: 58px;
        padding: 0.55rem 0.65rem;
        text-align: center;
    }

    .yc-countdown-num {
        font-size: 1.25rem;
        font-weight: 800;
        line-height: 1.1;
        color: #FFFFFF;
    }

    .yc-countdown-lbl {
        font-size: 0.62rem;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.68);
        text-transform: uppercase;
    }

    /* Cold-Chain & Review Cards */
    .yc-soft-section {
        background-color: #FAF5F0;
        padding: 3.5rem 0;
    }

    .yc-cold-card {
        background-color: #FFFFFF;
        border: 1px solid #EDE4DC;
        border-radius: 14px;
        padding: 1.35rem;
        height: 100%;
    }

    .yc-cold-icon {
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
        margin-bottom: 0.9rem;
    }
</style>
@endpush

@section('content')
    <!-- B. Hero Section (Dua Kolom) -->
    <section class="yc-hero-section">
        <div class="container">
            <div class="row g-4 align-items-center">
                <!-- Kolom Kiri -->
                <div class="col-lg-6">
                    <h1 class="yc-hero-title font-serif mb-3">
                        Kemurnian Kakao Nusantara,<br>
                        <span class="yc-hero-highlight">Dihadirkan dengan Cita Rasa Belgia.</span>
                    </h1>

                    <p class="text-muted mb-4" style="font-size: 0.96rem; line-height: 1.65; max-width: 520px;">
                        Dibuat dari 100% biji kakao pilihan tanpa minyak nabati tambahan. Nikmati sensasi cokelat artisan dengan pengiriman rantai dingin terjamin hingga ke tangan Anda.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('katalog.index') }}" class="btn btn-yc-dark px-4 py-2 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-grid"></i>
                            <span>Jelajahi Katalog Pilihan</span>
                        </a>
                        <a href="#promo-spesial" class="btn btn-yc-outline px-4 py-2 d-inline-flex align-items-center gap-2">
                            <span>Lihat Promo Bulan Ini</span>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Card Produk Unggulan (unggulan = 1) -->
                <div class="col-lg-6">
                    @if ($produkUnggulan)
                        <div class="yc-featured-card">
                            <div class="yc-featured-img-wrap mb-3">
                                <img
                                    src="{{ asset($produkUnggulan->foto ?: 'images/yonik-chocolate-artisan.jpg') }}"
                                    alt="{{ $produkUnggulan->nama_produk }}"
                                >
                                <span class="yc-price-pill">
                                    Rp {{ number_format($produkUnggulan->harga, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.06em; color: #C5833E;">
                                    {{ $produkUnggulan->kategori?->nama_kategori ?? 'SIGNATURE BAR' }}
                                </span>
                            </div>

                            <h2 class="h5 fw-bold font-serif mb-2" style="color: #2B150A;">
                                {{ $produkUnggulan->nama_produk }}
                            </h2>

                            <div class="d-flex flex-wrap align-items-center gap-1 mb-3">
                                <span class="small text-muted me-1" style="font-size: 0.74rem;">Profil Rasa:</span>
                                <span class="yc-flavor-tag">Fruity Berry</span>
                                <span class="yc-flavor-tag">Earthy Cacao</span>
                                <span class="yc-flavor-tag">Velvety Smooth</span>
                            </div>

                            <form action="{{ route('keranjang.store') }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="id_produk" value="{{ $produkUnggulan->id_produk }}">
                                <button
                                    type="submit"
                                    class="btn btn-yc-caramel w-100 py-2 d-flex align-items-center justify-content-center gap-2"
                                    {{ $produkUnggulan->stok <= 0 ? 'disabled' : '' }}
                                >
                                    <i class="bi bi-cart-plus"></i>
                                    <span>{{ $produkUnggulan->stok <= 0 ? 'Stok Habis' : 'Tambahkan ke Keranjang' }}</span>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- C. Seksi 1: Jelajahi Berdasarkan Kategori (5 Kartu) -->
    <section id="kategori" class="py-5">
        <div class="container">
            <div class="row align-items-end g-3 mb-4">
                <div class="col-lg-6">
                    <div class="small fw-bold text-uppercase mb-1" style="font-size: 0.72rem; letter-spacing: 0.08em; color: #C5833E;">
                        KATALOG PRODUK
                    </div>
                    <h2 class="h2 fw-bold font-serif mb-0" style="color: #2B150A;">Jelajahi Berdasarkan Kategori</h2>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <p class="small text-muted mb-0 ms-lg-auto" style="max-width: 440px;">
                        Pilih kategori favorit untuk menelusuri ratusan kreasi cokelat artisan Yonik Chocolate.
                    </p>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-3">
                @foreach ($daftarKategori as $kat)
                    <div class="col">
                        <a href="{{ route('katalog.index', ['kategori' => $kat->id_kategori]) }}" class="yc-cat-card">
                            <div class="yc-cat-img">
                                <img
                                    src="{{ asset('images/yonik-chocolate-artisan.jpg') }}"
                                    alt="{{ $kat->nama_kategori }}"
                                    loading="lazy"
                                >
                            </div>
                            <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
                                <h3 class="h6 fw-bold mb-0" style="font-size: 0.9rem; color: #2B150A;">{{ $kat->nama_kategori }}</h3>
                                <span class="badge rounded-pill text-bg-light border flex-shrink-0" style="font-size: 0.66rem; color: #8B4513;">
                                    {{ $kat->produk_count }} Produk
                                </span>
                            </div>
                            <p class="small text-muted mb-0 mt-1" style="font-size: 0.74rem; line-height: 1.45;">
                                {{ \Illuminate\Support\Str::limit($kat->deskripsi, 62) }}
                            </p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- D. Seksi 2: Koleksi Terfavorit Pilihan Penikmat Cokelat (4 Kartu Produk) -->
    <section class="py-4 pb-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <div class="small fw-bold text-uppercase mb-1" style="font-size: 0.72rem; letter-spacing: 0.08em; color: #C5833E;">
                        &bull; KOLEKSI SPESIAL &amp; BEST SELLER
                    </div>
                    <h2 class="h2 fw-bold font-serif mb-0" style="color: #2B150A;">Koleksi Terfavorit Pilihan Penikmat Cokelat</h2>
                </div>
                <a href="{{ route('katalog.index') }}" class="small fw-bold text-decoration-none" style="color: #8B4513;">
                    Lihat Semua Produk ({{ $totalProduk }}) &rarr;
                </a>
            </div>

            <div class="row g-3">
                @foreach ($produkFavorit as $index => $prd)
                    <div class="col-lg-3 col-md-6">
                        <div class="yc-product-card">
                            <div class="yc-product-img-wrap">
                                <img
                                    src="{{ asset($prd->foto ?: 'images/yonik-chocolate-artisan.jpg') }}"
                                    alt="{{ $prd->nama_produk }}"
                                    loading="lazy"
                                >
                                <span class="badge rounded-pill position-absolute top-0 start-0 m-2 px-2 py-1" style="background-color: {{ $index === 1 ? '#C5833E' : '#2B150A' }}; font-size: 0.68rem;">
                                    {{ $prd->unggulan ? 'Best Seller' : 'Pilihan Baru' }}
                                </span>
                                <button type="button" class="yc-wishlist-btn wishlist-toggle" aria-label="Favoritkan {{ $prd->nama_produk }}">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </div>

                            <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                <div>
                                    <div class="small mb-1" style="font-size: 0.72rem;">
                                        <span class="text-muted text-truncate d-block">{{ $prd->kategori?->nama_kategori ?? 'Artisan' }}</span>
                                    </div>
                                    <h3 class="h6 fw-bold mb-1" style="color: #2B150A;">{{ $prd->nama_produk }}</h3>
                                    <p class="small text-muted mb-3" style="font-size: 0.75rem;">
                                        {{ \Illuminate\Support\Str::limit($prd->deskripsi, 58) }}
                                    </p>
                                </div>

                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-extrabold fs-6" style="color: #2B150A;">
                                            Rp {{ number_format($prd->harga, 0, ',', '.') }}
                                        </span>
                                        @if ($prd->stok > 0)
                                            <span class="badge rounded-pill bg-success-subtle text-success" style="font-size: 0.68rem;">
                                                Stok: {{ $prd->stok }} pcs
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-danger-subtle text-danger" style="font-size: 0.68rem;">
                                                Stok Habis
                                            </span>
                                        @endif
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-yc-outline px-2 quick-view-btn"
                                            data-url="{{ route('produk.quick-view', $prd) }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#quickViewModal"
                                        >
                                            <i class="bi bi-eye me-1"></i>Cepat
                                        </button>

                                        <form action="{{ route('keranjang.store') }}" method="POST" class="flex-grow-1 m-0">
                                            @csrf
                                            <input type="hidden" name="id_produk" value="{{ $prd->id_produk }}">
                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-yc-dark w-100"
                                                {{ $prd->stok <= 0 ? 'disabled' : '' }}
                                            >
                                                <i class="bi bi-cart-plus me-1"></i>+ Keranjang
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- E. Seksi 3: Banner Promosi Gelap & Penghitung Waktu Mundur (KF-13) -->
    @if ($promosiAktif->isNotEmpty())
        @php
            $promoUtama = $promosiAktif->first();
            $promoKedua = $promosiAktif->skip(1)->first();
            $deadlineIso = $promoUtama->tanggal_selesai->endOfDay()->toIso8601String();
        @endphp
        <section id="promo-spesial" class="py-4">
            <div class="container">
                <div class="yc-promo-banner">
                    <div class="row g-4 align-items-center">
                        <!-- Sisi Kiri -->
                        <div class="col-lg-7">
                            <h2 class="h2 fw-bold font-serif text-white mb-2">
                                {{ $promoUtama->judul_promosi }}
                            </h2>

                            <p class="small mb-4" style="color: rgba(255, 255, 255, 0.78); line-height: 1.6;">
                                Gunakan kode kupon
                                <button type="button" id="copyCouponBtn" class="yc-coupon-btn mx-1" data-coupon="YONIKHEMAT15" title="Klik untuk menyalin kode kupon">
                                    YONIKHEMAT15 <i class="bi bi-clipboard ms-1"></i>
                                </button>
                                saat checkout untuk menikmati penawaran spesial cokelat artisan Yonik Chocolate.
                                <span id="copyCouponToast" class="badge bg-success ms-1 d-none">Tersalin!</span>
                            </p>

                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="small fw-semibold me-2" style="color: rgba(255, 255, 255, 0.72); font-size: 0.72rem; letter-spacing: 0.06em;">
                                    BERAKHIR DALAM:
                                </span>
                                <div class="d-flex gap-2" id="promoCountdown" data-deadline="{{ $deadlineIso }}">
                                    <div class="yc-countdown-box">
                                        <div class="yc-countdown-num" id="cdDays">00</div>
                                        <div class="yc-countdown-lbl">Hari</div>
                                    </div>
                                    <div class="yc-countdown-box">
                                        <div class="yc-countdown-num" id="cdHours">00</div>
                                        <div class="yc-countdown-lbl">Jam</div>
                                    </div>
                                    <div class="yc-countdown-box">
                                        <div class="yc-countdown-num" id="cdMinutes">00</div>
                                        <div class="yc-countdown-lbl">Menit</div>
                                    </div>
                                    <div class="yc-countdown-box">
                                        <div class="yc-countdown-num" id="cdSeconds">00</div>
                                        <div class="yc-countdown-lbl">Detik</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sisi Kanan: 2 Kartu Penawaran Putih Bertumpuk -->
                        <div class="col-lg-5 d-flex flex-column gap-3">
                            <div class="bg-white text-dark rounded-4 p-3 d-flex justify-content-between align-items-center gap-3">
                                <div>
                                    <div class="small fw-bold text-uppercase" style="font-size: 0.66rem; color: #C5833E;">
                                        {{ $promoUtama->jenis_diskon === 'persentase' ? 'DISKON PERSENTASE' : 'POTONGAN LANGSUNG' }}
                                    </div>
                                    <div class="fw-bold" style="color: #2B150A;">
                                        {{ $promoUtama->jenis_diskon === 'persentase' ? 'Potongan Langsung ' . number_format($promoUtama->nilai_diskon, 0) . '%' : 'Hemat Rp ' . number_format($promoUtama->nilai_diskon, 0, ',', '.') }}
                                    </div>
                                    <div class="small text-muted" style="font-size: 0.74rem;">Min. pembelian Rp 150.000</div>
                                </div>
                                <a href="{{ route('katalog.index') }}" class="btn btn-sm btn-yc-caramel px-3">Klaim</a>
                            </div>

                            <div class="bg-white text-dark rounded-4 p-3 d-flex justify-content-between align-items-center gap-3">
                                <div>
                                    <div class="small fw-bold text-uppercase" style="font-size: 0.66rem; color: #2E6F40;">
                                        {{ $promoKedua ? 'PROMO AKTIF LAINNYA' : 'GRATIS ONGKIR DINGIN' }}
                                    </div>
                                    <div class="fw-bold" style="color: #2B150A;">
                                        {{ $promoKedua ? $promoKedua->judul_promosi : 'Gratis Cold-Packaging' }}
                                    </div>
                                    <div class="small text-muted" style="font-size: 0.74rem;">
                                        {{ $promoKedua ? 'Berlaku s.d. ' . $promoKedua->tanggal_selesai->translatedFormat('d M Y') : 'Khusus pengiriman Pulau Jawa' }}
                                    </div>
                                </div>
                                <a href="{{ route('katalog.index') }}" class="btn btn-sm btn-yc-outline px-3">Lihat</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- F. Seksi 4: Jaminan Kesegaran Rantai Dingin (Cold-Safe Guarantee) -->
    <section id="cold-chain" class="yc-soft-section mt-4">
        <div class="container">
            <div class="text-center mx-auto mb-4" style="max-width: 650px;">
                <div class="small fw-bold text-uppercase mb-1" style="font-size: 0.72rem; letter-spacing: 0.08em; color: #C5833E;">
                    STANDAR KUALITAS &amp; LOGISTIK
                </div>
                <h2 class="h2 fw-bold font-serif mb-2" style="color: #2B150A;">Jaminan Kesegaran Rantai Dingin (Cold-Safe Guarantee)</h2>
                <p class="small text-muted mb-0">
                    Setiap pengiriman cokelat artisan Yonik Chocolate dijaga ketat pada suhu di bawah 20&deg;C dari dapur produksi hingga sampai di pintu rumah Anda.
                </p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-3 col-md-6">
                    <div class="yc-cold-card">
                        <span class="yc-cold-icon"><i class="bi bi-layers-half"></i></span>
                        <h3 class="h6 fw-bold mb-1">Insulasi Foil Termal</h3>
                        <p class="small text-muted mb-0" style="font-size: 0.8rem;">Lapisan pelindung panas berlapis ganda yang memantulkan paparan suhu luar selama transit.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="yc-cold-card">
                        <span class="yc-cold-icon"><i class="bi bi-snow"></i></span>
                        <h3 class="h6 fw-bold mb-1">Ice Gel Food-Grade</h3>
                        <p class="small text-muted mb-0" style="font-size: 0.8rem;">Pendingin khusus food-grade menjaga suhu kemasan tetap stabil di bawah 16&deg;C selama perjalanan.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="yc-cold-card">
                        <span class="yc-cold-icon"><i class="bi bi-truck"></i></span>
                        <h3 class="h6 fw-bold mb-1">Pengiriman Prioritas</h3>
                        <p class="small text-muted mb-0" style="font-size: 0.8rem;">Bermitra dengan ekspedisi kilat dan penanganan khusus produk cokelat artisan.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="yc-cold-card">
                        <span class="yc-cold-icon"><i class="bi bi-shield-check"></i></span>
                        <h3 class="h6 fw-bold mb-1">Garansi Ganti Baru</h3>
                        <p class="small text-muted mb-0" style="font-size: 0.8rem;">Jaminan penggantian produk 100% apabila cokelat meleleh saat tiba di tangan Anda.</p>
                    </div>
                </div>
            </div>

            <!-- Bar Prosedur Bawah -->
            <div class="bg-white border rounded-4 p-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3" style="border-color: #EDE4DC !important;">
                <div class="d-flex align-items-center gap-3">
                    <span class="yc-cold-icon mb-0 flex-shrink-0"><i class="bi bi-thermometer-snow"></i></span>
                    <div class="small">
                        <div class="fw-bold" style="color: #2B150A;">Transparansi Suhu Pengiriman</div>
                        <div class="text-muted">Setiap paket dilengkapi indikator suhu dan panduan penyimpanan optimal.</div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-yc-outline px-3 py-2 text-nowrap" data-bs-toggle="modal" data-bs-target="#coldChainModal">
                    Pelajari Prosedur Rantai Dingin
                </button>
            </div>
        </div>
    </section>

    <!-- G. Seksi 5: Ulasan Pelanggan -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <div class="small fw-bold text-uppercase mb-1" style="font-size: 0.72rem; letter-spacing: 0.08em; color: #C5833E;">
                        APA KATA PELANGGAN
                    </div>
                    <h2 class="h2 fw-bold font-serif mb-0" style="color: #2B150A;">Kesan Mereka yang Telah Merasakan Cokelat Murni Yonik</h2>
                </div>
                <div class="small fw-bold" style="color: #2B150A;">
                    <span class="text-warning me-1">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    4.9 / 5.0 <span class="text-muted fw-normal">(1.250+ Ulasan Terverifikasi)</span>
                </div>
            </div>

            <div class="row g-3">
                @php
                    $ulasanList = [
                        [
                            'inisial' => 'AK',
                            'nama' => 'Arya Kusuma',
                            'kota' => 'Pastry Chef & Penikmat Single Origin',
                            'teks' => 'Tekstur 70% dark bar-nya sangat lembut dan lumer di mulut. Aroma kakao Nusantara terasa kuat tanpa rasa pahit yang menyengat. Pengiriman dengan ice gel-nya juga luar biasa aman.',
                        ],
                        [
                            'inisial' => 'NL',
                            'nama' => 'Nadia Lestari',
                            'kota' => 'Corporate Gift Buyer, Jakarta',
                            'teks' => 'Pesan hampers praline untuk klien kantor di Jakarta, sampai masih dalam kondisi dingin dan rapi. Kemasannya elegan dan cita rasanya setara cokelat impor premium.',
                        ],
                        [
                            'inisial' => 'DW',
                            'nama' => 'Dimas Wicaksono',
                            'kota' => 'Pelanggan Terverifikasi, Bandung',
                            'teks' => 'Hazelnut spread dan truffle-nya favorit keluarga kami karena benar-benar tanpa minyak nabati tambahan. Terasa sekali kualitas kakao aslinya.',
                        ],
                    ];
                @endphp

                @foreach ($ulasanList as $ulasan)
                    <div class="col-md-4">
                        <div class="yc-cold-card d-flex flex-column justify-content-between">
                            <div>
                                <div class="text-warning small mb-2">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                                <p class="small text-muted mb-4" style="line-height: 1.6;">&ldquo;{{ $ulasan['teks'] }}&rdquo;</p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold small" style="width: 38px; height: 38px; background-color: #F5ECE4; color: #3B1E10;">
                                    {{ $ulasan['inisial'] }}
                                </span>
                                <div class="lh-sm">
                                    <div class="fw-bold small">{{ $ulasan['nama'] }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $ulasan['kota'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Modal Quick View Produk (KF-04) -->
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow overflow-hidden">
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-md-5 bg-light">
                            <img id="qvFoto" src="{{ asset('images/yonik-chocolate-artisan.jpg') }}" alt="Preview Produk" class="w-100 h-100 object-fit-cover" style="min-height: 280px;">
                        </div>
                        <div class="col-md-7 p-4 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-start">
                                    <span id="qvKategori" class="badge rounded-pill text-bg-light border small" style="color: #8B4513;">Kategori</span>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <h3 id="qvNama" class="h4 fw-bold font-serif mt-2 mb-1">Memuat...</h3>
                                <div id="qvHarga" class="h5 fw-extrabold mb-3" style="color: #C5833E;">Rp 0</div>
                                <p id="qvDeskripsi" class="small text-muted mb-3">Memuat detail produk...</p>
                                <div id="qvStokBadge" class="small fw-semibold mb-3"></div>
                            </div>

                            <form action="{{ route('keranjang.store') }}" method="POST" class="d-flex gap-2 align-items-center">
                                @csrf
                                <input type="hidden" name="id_produk" id="qvProdukId" value="">
                                <input type="number" name="jumlah" id="qvJumlah" value="1" min="1" class="form-control form-control-sm" style="width: 78px;" aria-label="Jumlah">
                                <button type="submit" id="qvSubmitBtn" class="btn btn-yc-dark btn-sm flex-grow-1 py-2">
                                    <i class="bi bi-cart-plus me-1"></i>Tambahkan ke Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Prosedur Rantai Dingin -->
    <div class="modal fade" id="coldChainModal" tabindex="-1" aria-labelledby="coldChainModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title h5 fw-bold font-serif" id="coldChainModalLabel">SOP Penyimpanan &amp; Pengiriman Rantai Dingin</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small text-muted">
                    <ol class="ps-3 mb-3">
                        <li class="mb-2"><strong>Pengemasan Termal:</strong> Setiap cokelat dilapisi foil insulasi termal dan <em>ice gel pack food-grade</em> sebelum disegel.</li>
                        <li class="mb-2"><strong>Suhu Ideal:</strong> Disimpan dan dikirim pada kisaran suhu 14&deg;C–18&deg;C agar tekstur <em>tempering</em> tetap renyah dan mengkilap.</li>
                        <li><strong>Panduan Saat Tiba:</strong> Diamkan kemasan di suhu ruang sejuk (18&deg;C–20&deg;C) selama 15 menit sebelum dibuka agar tidak terjadi kondensasi.</li>
                    </ol>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-yc-dark btn-sm px-4" data-bs-dismiss="modal">Mengerti</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Toggle Wishlist Hati
        document.querySelectorAll('.wishlist-toggle').forEach(btn => {
            btn.addEventListener('click', function () {
                const icon = this.querySelector('i');
                icon.classList.toggle('bi-heart');
                icon.classList.toggle('bi-heart-fill');
                icon.classList.toggle('text-danger');
            });
        });

        // 2. Quick View Modal (AJAX)
        document.querySelectorAll('.quick-view-btn').forEach(btn => {
            btn.addEventListener('click', async function () {
                const url = this.getAttribute('data-url');
                document.getElementById('qvNama').textContent = 'Memuat produk...';
                try {
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();

                    document.getElementById('qvFoto').src = data.foto;
                    document.getElementById('qvKategori').textContent = data.kategori;
                    document.getElementById('qvNama').textContent = data.nama_produk;
                    document.getElementById('qvHarga').textContent = data.harga_formatted;
                    document.getElementById('qvDeskripsi').textContent = data.deskripsi;
                    document.getElementById('qvProdukId').value = data.id_produk;

                    const stokBadge = document.getElementById('qvStokBadge');
                    const submitBtn = document.getElementById('qvSubmitBtn');
                    const qtyInput = document.getElementById('qvJumlah');

                    if (data.stok > 0) {
                        stokBadge.innerHTML = `<span class="text-success">Tersedia (${data.stok} pcs siap kirim)</span>`;
                        qtyInput.max = data.stok;
                        qtyInput.disabled = false;
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="bi bi-cart-plus me-1"></i>Tambahkan ke Keranjang';
                    } else {
                        stokBadge.innerHTML = '<span class="text-danger">Stok Habis</span>';
                        qtyInput.disabled = true;
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Stok Habis';
                    }
                } catch (e) {
                    console.error('Gagal memuat quick view:', e);
                }
            });
        });

        // 3. Salin Kode Kupon
        const copyBtn = document.getElementById('copyCouponBtn');
        const copyToast = document.getElementById('copyCouponToast');
        if (copyBtn) {
            copyBtn.addEventListener('click', function () {
                const code = this.getAttribute('data-coupon');
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(code);
                }
                if (copyToast) {
                    copyToast.classList.remove('d-none');
                    setTimeout(() => copyToast.classList.add('d-none'), 2200);
                }
            });
        }

        // 4. Countdown Timer Promosi Real-Time
        const countdownEl = document.getElementById('promoCountdown');
        if (countdownEl) {
            const deadline = new Date(countdownEl.getAttribute('data-deadline')).getTime();
            function updateTimer() {
                const now = Date.now();
                const diff = Math.max(0, deadline - now);

                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                const minutes = Math.floor((diff / (1000 * 60)) % 60);
                const seconds = Math.floor((diff / 1000) % 60);

                document.getElementById('cdDays').textContent = String(days).padStart(2, '0');
                document.getElementById('cdHours').textContent = String(hours).padStart(2, '0');
                document.getElementById('cdMinutes').textContent = String(minutes).padStart(2, '0');
                document.getElementById('cdSeconds').textContent = String(seconds).padStart(2, '0');
            }
            updateTimer();
            setInterval(updateTimer, 1000);
        }
    });
</script>
@endpush
