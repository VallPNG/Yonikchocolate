<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Yonik Chocolate — Kemurnian Kakao Nusantara')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/yonik-chocolate-logo.png') }}">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --yc-espresso: #2B150A;
            --yc-dark: #3B1E10;
            --yc-caramel: #C5833E;
            --yc-caramel-dark: #B87A38;
            --yc-cream: #FAF5F0;
            --yc-cream-soft: #F5ECE4;
            --yc-border: #EDE4DC;
            --yc-green: #2E6F40;
            --yc-muted: #7A5C4B;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: #FFFFFF;
            color: var(--yc-dark);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }

        .font-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Navbar */
        .yc-navbar {
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--yc-border);
            padding: 0.7rem 0;
        }

        .yc-nav-link {
            color: var(--yc-muted);
            font-size: 0.88rem;
            font-weight: 600;
            padding: 0.45rem 0.25rem;
            margin: 0 0.6rem;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            transition: color 0.18s ease, border-color 0.18s ease;
        }

        .yc-nav-link:hover,
        .yc-nav-link.active {
            color: var(--yc-dark);
            border-bottom-color: var(--yc-dark);
        }

        .yc-search-box {
            background-color: var(--yc-cream);
            border: 1px solid var(--yc-border);
            border-radius: 999px;
            overflow: hidden;
            max-width: 230px;
        }

        .yc-search-box input {
            background-color: transparent;
            border: 0;
            font-size: 0.82rem;
            color: var(--yc-dark);
        }

        .yc-search-box input:focus {
            box-shadow: none;
            background-color: transparent;
        }

        .yc-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: 1px solid var(--yc-border);
            background-color: #FFFFFF;
            color: var(--yc-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .yc-icon-btn:hover {
            background-color: var(--yc-cream);
            color: var(--yc-dark);
        }

        /* Buttons */
        .btn-yc-dark {
            background-color: var(--yc-dark);
            border-color: var(--yc-dark);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-yc-dark:hover {
            background-color: var(--yc-espresso);
            border-color: var(--yc-espresso);
            color: #FFFFFF;
        }

        .btn-yc-caramel {
            background-color: var(--yc-caramel);
            border-color: var(--yc-caramel);
            color: #FFFFFF;
            font-weight: 700;
            border-radius: 10px;
        }

        .btn-yc-caramel:hover {
            background-color: var(--yc-caramel-dark);
            border-color: var(--yc-caramel-dark);
            color: #FFFFFF;
        }

        .btn-yc-outline {
            background-color: #FFFFFF;
            border: 1px solid #D9C8B8;
            color: var(--yc-dark);
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-yc-outline:hover {
            background-color: var(--yc-cream);
            color: var(--yc-dark);
        }

        /* Footer */
        .yc-footer {
            background-color: var(--yc-cream);
            border-top: 1px solid var(--yc-border);
            color: var(--yc-muted);
        }

        .yc-footer-title {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: var(--yc-dark);
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .yc-footer-link {
            color: var(--yc-muted);
            text-decoration: none;
            font-size: 0.84rem;
            display: block;
            margin-bottom: 0.45rem;
            transition: color 0.15s ease;
        }

        .yc-footer-link:hover {
            color: var(--yc-dark);
        }

        .pay-badge {
            display: inline-block;
            background-color: #FFFFFF;
            border: 1px solid var(--yc-border);
            border-radius: 6px;
            padding: 0.22rem 0.55rem;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--yc-dark);
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Header & Navigasi Utama -->
    <nav class="navbar navbar-expand-lg yc-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-decoration-none" href="{{ route('beranda') }}" aria-label="Beranda Yonik Chocolate">
                <x-yonik-logo height="48" />
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#ycMainNavbar" aria-controls="ycMainNavbar" aria-expanded="false" aria-label="Toggle navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="ycMainNavbar">
                <!-- Menu Tengah -->
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item">
                        <a class="yc-nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="yc-nav-link {{ request()->routeIs('katalog.index') ? 'active' : '' }}" href="{{ route('katalog.index') }}">Katalog Produk</a>
                    </li>
                    <li class="nav-item">
                        <span class="yc-nav-link d-inline-block" aria-disabled="true" style="pointer-events: none; opacity: 0.55; cursor: not-allowed;">Kategori</span>
                    </li>
                    <li class="nav-item">
                        <span class="yc-nav-link d-inline-block" aria-disabled="true" style="pointer-events: none; opacity: 0.55; cursor: not-allowed;">Promo Spesial</span>
                    </li>
                    <li class="nav-item">
                        <span class="yc-nav-link d-inline-block" aria-disabled="true" style="pointer-events: none; opacity: 0.55; cursor: not-allowed;">Tentang Kami</span>
                    </li>
                </ul>

                <!-- Kanan: Pencarian, Profil, Keranjang -->
                <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                    <form action="{{ route('katalog.index') }}" method="GET" class="yc-search-box d-flex align-items-center px-2">
                        <i class="bi bi-search text-muted small ms-1"></i>
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            class="form-control form-control-sm"
                            placeholder="Cari varian cokelat..."
                            aria-label="Cari varian cokelat"
                        >
                    </form>

                    @auth
                        <a href="{{ auth()->user()->peran === 'admin' ? route('admin.dashboard') : route('pesanan.status') }}" class="btn btn-sm btn-yc-outline rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1" style="font-size: 0.78rem;">
                            <i class="bi bi-person-circle"></i>
                            <span>Hai, {{ explode(' ', auth()->user()->nama_lengkap)[0] }}</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="yc-icon-btn" title="Masuk ke Akun">
                            <i class="bi bi-person"></i>
                        </a>
                    @endauth

                    <a href="{{ route('keranjang.index') }}" class="yc-icon-btn position-relative" title="Keranjang Belanja">
                        <i class="bi bi-bag"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: #C5833E; font-size: 0.65rem;">
                            {{ $jumlahKeranjang ?? 0 }}
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Notifikasi Global -->
    @if (session('status') || session('error'))
        <div class="container mt-3">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show small rounded-3 mb-0" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show small rounded-3 mb-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
        </div>
    @endif

    <!-- Konten Utama -->
    <main>
        @yield('content')
    </main>

    <!-- Footer Lengkap -->
    <footer class="yc-footer pt-5 pb-4 mt-4">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom" style="border-color: #E5D7C9 !important;">
                <!-- Kolom 1: Identitas & Alamat Usaha -->
                <div class="col-lg-4">
                    <div class="mb-3">
                        <x-yonik-logo height="52" />
                    </div>
                    <p class="small mb-3" style="font-size: 0.82rem; line-height: 1.6;">
                        Menghadirkan cokelat artisan murni berbahan 100% kakao pilihan Nusantara tanpa minyak nabati tambahan, dikemas dengan standar rantai dingin terjaga.
                    </p>
                    <p class="small mb-3" style="font-size: 0.8rem;">
                        <i class="bi bi-geo-alt-fill text-warning me-1"></i>
                        <strong>Jalan Sepak Bola No. 138, Condong Catur, Depok, Kab. Sleman, DI Yogyakarta 55282</strong>
                    </p>
                    <div class="d-flex align-items-center gap-2">
                        <a href="https://instagram.com" target="_blank" rel="noopener" class="yc-icon-btn" aria-label="Instagram Yonik Chocolate"><i class="bi bi-instagram"></i></a>
                        <a href="https://tiktok.com" target="_blank" rel="noopener" class="yc-icon-btn" aria-label="TikTok Yonik Chocolate"><i class="bi bi-tiktok"></i></a>
                        <a href="https://wa.me/6281392262780" target="_blank" rel="noopener" class="btn btn-sm btn-yc-outline rounded-pill px-3" style="font-size: 0.76rem;">
                            <i class="bi bi-whatsapp text-success me-1"></i>0813-9226-2780
                        </a>
                    </div>
                </div>

                <!-- Kolom 2: Katalog Pilihan -->
                <div class="col-6 col-lg-2 offset-lg-1">
                    <div class="yc-footer-title">KATALOG PILIHAN</div>
                    @if (isset($semuaKategori) && $semuaKategori->isNotEmpty())
                        @foreach ($semuaKategori->take(5) as $kat)
                            <a href="{{ route('katalog.index', ['kategori' => $kat->id_kategori]) }}" class="yc-footer-link">
                                {{ $kat->nama_kategori }}
                            </a>
                        @endforeach
                    @else
                        <a href="{{ route('katalog.index') }}" class="yc-footer-link">Chocolate Bar</a>
                        <a href="{{ route('katalog.index') }}" class="yc-footer-link">Gourmet Truffles</a>
                        <a href="{{ route('katalog.index') }}" class="yc-footer-link">Handcrafted Pralines</a>
                        <a href="{{ route('katalog.index') }}" class="yc-footer-link">Gift &amp; Hampers</a>
                    @endif
                </div>

                <!-- Kolom 3: Layanan Pelanggan -->
                <div class="col-6 col-lg-2">
                    <div class="yc-footer-title">LAYANAN PELANGGAN</div>
                    <a href="{{ route('pesanan.status') }}" class="yc-footer-link">Lacak Pengiriman</a>
                    <a href="{{ route('beranda') }}#cold-chain" class="yc-footer-link">Garansi Cold-Chain</a>
                    <a href="{{ route('beranda') }}#cold-chain" class="yc-footer-link">Panduan Simpan Cokelat</a>
                    <a href="{{ route('pesanan.status') }}" class="yc-footer-link">Konfirmasi Pembayaran</a>
                </div>

                <!-- Kolom 4: Keamanan Pembayaran -->
                <div class="col-lg-3">
                    <div class="yc-footer-title">KEAMANAN PEMBAYARAN</div>
                    <p class="small mb-0" style="font-size: 0.8rem;">
                        Transaksi terenkripsi dan diverifikasi otomatis melalui payment gateway resmi Midtrans.
                    </p>
                </div>
            </div>

            <!-- Bar Hak Cipta Bawah -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 pt-3 small" style="font-size: 0.78rem;">
                <span>&copy; 2026 Yonik Chocolate. Seluruh Hak Cipta Dilindungi.</span>
                <div class="d-flex gap-3">
                    <a href="#" class="yc-footer-link mb-0">Kebijakan Privasi</a>
                    <a href="#" class="yc-footer-link mb-0">Syarat &amp; Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modal Tentang Kami -->
    <div class="modal fade" id="tentangKamiModal" tabindex="-1" aria-labelledby="tentangKamiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title h5 fw-bold font-serif" id="tentangKamiModalLabel">Filosofi Yonik Chocolate</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small text-muted">
                    <div class="text-center mb-3">
                        <x-yonik-logo height="72" />
                    </div>
                    <p>
                        <strong>Yonik Chocolate</strong> adalah UMKM produsen cokelat artisan dari Sleman, DI Yogyakarta yang memadukan kemurnian biji kakao single-origin Nusantara dengan teknik pengolahan cokelat ala Belgia.
                    </p>
                    <p class="mb-0">
                        Simbol huruf <strong>Y</strong> berbentuk lelehan cokelat lumer bersama biji kakao dan daun hijau melambangkan komitmen kami menghadirkan rasa cokelat murni tanpa minyak nabati tambahan.
                    </p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-yc-dark btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
