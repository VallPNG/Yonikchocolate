<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Administrator — Yonik Chocolate</title>
    <link rel="icon" type="image/png" href="{{ asset('images/yonik-chocolate-logo.png') }}">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans & Fredoka for rounded brand feel -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --yonik-dark: #3B1E10;
            --yonik-caramel: #8B4513;
            --yonik-gold: #C67D3B;
            --yonik-leaf: #2E6F40;
            --yonik-cream: #FDF8F5;
            --yonik-soft: #F3E9E2;
        }

        body {
            background-color: var(--yonik-cream);
            color: var(--yonik-dark);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .yonik-main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem 1rem 1.5rem;
        }

        /* Card Utama Dua Kolom */
        .yonik-login-card {
            max-width: 1040px;
            width: 100%;
            margin: 0 auto;
            border: 1px solid rgba(59, 30, 16, 0.08);
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 24px 60px -15px rgba(59, 30, 16, 0.14);
            background-color: #FFFFFF;
        }

        /* Kolom Kiri */
        .yonik-form-panel {
            padding: 2.75rem 2.75rem;
            background-color: #FFFFFF;
        }

        @media (max-width: 575.98px) {
            .yonik-form-panel {
                padding: 2rem 1.5rem;
            }
        }

        .yonik-portal-title {
            color: var(--yonik-dark);
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .yonik-input-group .input-group-text {
            background-color: var(--yonik-cream);
            border-color: #E6D8CE;
            color: var(--yonik-caramel);
        }

        .yonik-input-group .form-control {
            border-color: #E6D8CE;
            background-color: #FFFFFF;
            color: var(--yonik-dark);
            padding-top: 0.7rem;
            padding-bottom: 0.7rem;
        }

        .yonik-input-group .form-control:focus {
            border-color: var(--yonik-gold);
            box-shadow: 0 0 0 0.2rem rgba(198, 125, 59, 0.2);
        }

        .yonik-toggle-password {
            background-color: #FFFFFF;
            border: 1px solid #E6D8CE;
            border-left: 0;
            color: var(--yonik-caramel);
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .yonik-toggle-password:hover {
            color: var(--yonik-dark);
            background-color: var(--yonik-cream);
        }

        .form-check-input:checked {
            background-color: var(--yonik-dark);
            border-color: var(--yonik-dark);
        }

        .form-check-input:focus {
            border-color: var(--yonik-gold);
            box-shadow: 0 0 0 0.2rem rgba(198, 125, 59, 0.25);
        }

        .yonik-help-link {
            color: var(--yonik-caramel);
            font-weight: 600;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.2s ease;
        }

        .yonik-help-link:hover {
            color: var(--yonik-dark);
            text-decoration: underline;
        }

        .btn-yonik-primary {
            background-color: var(--yonik-dark);
            border-color: var(--yonik-dark);
            color: #FFFFFF;
            font-weight: 600;
            padding: 0.8rem 1.25rem;
            border-radius: 0.75rem;
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-yonik-primary:hover,
        .btn-yonik-primary:focus {
            background-color: var(--yonik-caramel);
            border-color: var(--yonik-caramel);
            color: #FFFFFF;
            box-shadow: 0 8px 20px -6px rgba(139, 69, 19, 0.45);
        }

        .btn-yonik-primary:active {
            transform: translateY(1px);
        }

        .yonik-store-nav-box {
            background-color: var(--yonik-cream);
            border: 1px solid var(--yonik-soft);
            border-radius: 0.85rem;
            padding: 0.875rem 1rem;
        }

        .yonik-store-link {
            color: var(--yonik-dark);
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: color 0.2s ease;
        }

        .yonik-store-link:hover {
            color: var(--yonik-gold);
        }

        /* Kolom Kanan */
        .yonik-visual-panel {
            background: linear-gradient(155deg, #F3E9E2 0%, #EAD7C8 100%);
            padding: 2.25rem 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1.15rem;
        }

        .yonik-security-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: rgba(255, 255, 255, 0.92);
            color: var(--yonik-dark);
            border: 1px solid rgba(46, 111, 64, 0.25);
            padding: 0.45rem 0.95rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            width: fit-content;
            box-shadow: 0 4px 12px rgba(59, 30, 16, 0.06);
        }

        .yonik-security-badge i {
            color: var(--yonik-leaf);
        }

        .yonik-photo-card {
            position: relative;
            border-radius: 1.1rem;
            overflow: hidden;
            height: 220px;
            box-shadow: 0 14px 28px -10px rgba(59, 30, 16, 0.28);
            background-color: var(--yonik-dark);
        }

        .yonik-photo-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .yonik-photo-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(59, 30, 16, 0.08) 25%, rgba(36, 17, 8, 0.88) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.25rem;
            color: #FFFFFF;
        }

        .yonik-quote-tag {
            font-size: 0.68rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #F3D5B5;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .yonik-quote-text {
            font-size: 0.95rem;
            font-weight: 600;
            line-height: 1.4;
            margin: 0;
        }

        .yonik-stat-card {
            background-color: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(59, 30, 16, 0.07);
            border-radius: 0.95rem;
            padding: 0.9rem 1rem;
            box-shadow: 0 6px 16px -8px rgba(59, 30, 16, 0.1);
        }

        .yonik-stat-label {
            font-size: 0.75rem;
            color: #6E5243;
            font-weight: 600;
        }

        .yonik-stat-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--yonik-dark);
        }

        .yonik-stat-trend {
            font-size: 0.74rem;
            color: var(--yonik-leaf);
            font-weight: 600;
        }

        /* Footer */
        .yonik-footer {
            padding: 1.25rem 1rem 1.75rem;
            font-size: 0.82rem;
            color: #7A5C4B;
        }

        .yonik-footer a {
            color: #7A5C4B;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .yonik-footer a:hover {
            color: var(--yonik-dark);
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="yonik-main-wrapper">
        <!-- 1. Header Logo Yonik Chocolate (Tengah Atas) -->
        <header class="text-center mb-4">
            <a href="{{ url('/') }}" class="d-inline-flex align-items-center justify-content-center text-decoration-none" aria-label="Beranda Yonik Chocolate">
                <x-yonik-logo height="96" />
            </a>
        </header>

        <!-- 2. Area Utama (Card Dua Kolom) -->
        <main class="yonik-login-card">
            <div class="row g-0">
                <!-- Kolom Kiri: Formulir Login Admin -->
                <div class="col-lg-6 yonik-form-panel d-flex flex-column justify-content-between">
                    <div>
                        <div class="mb-4">
                            <h1 class="h3 yonik-portal-title mb-2">Portal Administrator</h1>
                            <p class="text-muted small mb-0">
                                Kelola pesanan pelanggan, katalog cokelat artisan, stok kakao, dan laporan penjualan Yonik Chocolate dengan aman.
                            </p>
                        </div>

                        <!-- Notifikasi Status / Sukses Logout -->
                        @if (session('status'))
                            <div class="alert alert-success d-flex align-items-center gap-2 py-2 px-3 small rounded-3" role="alert">
                                <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                                <div>{{ session('status') }}</div>
                            </div>
                        @endif

                        <!-- Notifikasi Peringatan Akses / Sesi Berakhir -->
                        @if (session('error'))
                            <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 small rounded-3" role="alert">
                                <i class="bi bi-shield-exclamation flex-shrink-0"></i>
                                <div>{{ session('error') }}</div>
                            </div>
                        @endif

                        <!-- Notifikasi Kesalahan Validasi / Login Gagal / Akun Terkunci -->
                        @if ($errors->any())
                            <div class="alert alert-danger d-flex align-items-start gap-2 py-2 px-3 small rounded-3" role="alert">
                                <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1"></i>
                                <div>
                                    @foreach ($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('admin.login.submit') }}" method="POST" novalidate>
                            @csrf

                            <!-- Input Username Admin -->
                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold small">
                                    Username Admin <span class="text-danger">*</span>
                                </label>
                                <div class="input-group yonik-input-group">
                                    <span class="input-group-text" id="username-addon">
                                        <i class="bi bi-at"></i>
                                    </span>
                                    <input
                                        type="text"
                                        class="form-control @error('username') is-invalid @enderror"
                                        id="username"
                                        name="username"
                                        value="{{ old('username') }}"
                                        placeholder="Masukkan username"
                                        minlength="5"
                                        maxlength="30"
                                        pattern="[a-z0-9_]{5,30}"
                                        autocomplete="username"
                                        aria-describedby="username-addon usernameHelp"
                                        required
                                        autofocus
                                    >
                                </div>
                            </div>

                            <!-- Input Kata Sandi + Ikon Pengintip Sandi -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold small">
                                    Kata Sandi <span class="text-danger">*</span>
                                </label>
                                <div class="input-group yonik-input-group">
                                    <span class="input-group-text" id="password-addon">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input
                                        type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        id="password"
                                        name="password"
                                        placeholder="Masukkan kata sandi"
                                        autocomplete="current-password"
                                        aria-describedby="password-addon"
                                        required
                                    >
                                    <button
                                        type="button"
                                        class="btn yonik-toggle-password px-3"
                                        id="togglePasswordBtn"
                                        aria-label="Tampilkan atau sembunyikan kata sandi"
                                        title="Tampilkan / Sembunyikan Kata Sandi"
                                    >
                                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Baris Opsi: Ingat Saya & Bantuan Akses Admin -->
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="remember"
                                        name="remember"
                                        value="1"
                                        {{ old('remember') ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label small" for="remember" style="color: #5C3D2E;">
                                        Ingat Saya
                                    </label>
                                </div>
                                <a href="#" class="yonik-help-link" data-bs-toggle="modal" data-bs-target="#bantuanAksesModal">
                                    <i class="bi bi-question-circle me-1"></i>Bantuan Akses Admin
                                </a>
                            </div>

                            <!-- Tombol Submit Utama -->
                            <button type="submit" class="btn btn-yonik-primary w-100 d-flex align-items-center justify-content-center gap-2">
                                <span>Masuk sebagai Administrator</span>
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Kotak Navigasi Bawah Form -->
                    <div class="yonik-store-nav-box d-flex align-items-center justify-content-between gap-2 mt-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 p-2" style="background-color: #F3E9E2; color: #8B4513;">
                                <i class="bi bi-shop"></i>
                            </span>
                            <div class="small lh-sm">
                                <div class="fw-semibold" style="color: #3B1E10;">Bukan staf operasional?</div>
                                <div style="color: #7A5C4B; font-size: 0.76rem;">Kembali jelajahi praline &amp; cokelat artisan</div>
                            </div>
                        </div>
                        <a href="{{ url('/') }}" class="yonik-store-link small">
                            Ke Toko Cokelat <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Visual Produk & Ringkasan Operasional -->
                <div class="col-lg-6 yonik-visual-panel">
               
                    <!-- Foto Produk & Kutipan Teks -->
                    <div class="yonik-photo-card">
                        <img
                            src="{{ asset('images/yonik-chocolate-artisan.jpg') }}"
                            alt="Koleksi Cokelat Artisan Yonik Chocolate dengan Biji Kakao Alami"
                        >
                        <div class="yonik-photo-overlay">
                            <span class="yonik-quote-tag">Kakao Alami Pilihan</span>
                            <p class="yonik-quote-text">
                                &ldquo;Menjaga kemurnian rasa cokelat lumer berbahan kakao alami dengan standar kualitas artisan terbaik.&rdquo;
                            </p>
                        </div>
                    </div>

                    <!-- Ringkasan Statistik Operasional -->
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="yonik-stat-card h-100">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="yonik-stat-label">Pesanan Terkini</span>
                                    <span class="rounded-circle" style="width: 8px; height: 8px; background-color: #C67D3B;"></span>
                                </div>
                                <div class="d-flex align-items-baseline gap-1">
                                    <span class="yonik-stat-value">42</span>
                                    <span class="small text-muted">antrean</span>
                                </div>
                                <div class="yonik-stat-trend mt-1">
                                    <i class="bi bi-graph-up-arrow me-1"></i>+14% vs kemarin
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="yonik-stat-card h-100">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="yonik-stat-label">Kapasitas Produksi</span>
                                    <span class="rounded-circle" style="width: 8px; height: 8px; background-color: #2E6F40;"></span>
                                </div>
                                <div class="yonik-stat-value">96,8%</div>
                                <div class="small text-muted mt-1">
                                    <i class="bi bi-box-seam me-1"></i>1.480 Batang Siap
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Ringkasan Penjualan + Grafik Garis (SVG Line Chart) -->
                    <div class="yonik-stat-card">
                        <div class="d-flex justify-content-between align-items-center gap-3">
                            <div>
                                <div class="yonik-stat-label">Ringkasan Penjualan Mingguan</div>
                                <div class="yonik-stat-value">Rp 18.420.000</div>
                                <div class="yonik-stat-trend">
                                    <i class="bi bi-arrow-up-right-circle me-1"></i>Tren stabil • 7 hari terakhir
                                </div>
                            </div>
                            <div class="flex-shrink-0" style="width: 165px; height: 64px;">
                                <svg viewBox="0 0 165 64" width="165" height="64" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Grafik garis ringkasan penjualan mingguan">
                                    <defs>
                                        <linearGradient id="yonikChartFill" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#C67D3B" stop-opacity="0.32"/>
                                            <stop offset="100%" stop-color="#C67D3B" stop-opacity="0.02"/>
                                        </linearGradient>
                                    </defs>
                                    <!-- Garis bantu horizontal halus -->
                                    <line x1="6" y1="54" x2="159" y2="54" stroke="#EAD7C8" stroke-width="1"/>
                                    <line x1="6" y1="30" x2="159" y2="30" stroke="#F3E9E2" stroke-width="1" stroke-dasharray="3 3"/>
                                    <!-- Area bawah kurva -->
                                    <path d="M6 48 C26 44, 34 32, 52 34 C70 36, 78 20, 96 22 C114 24, 126 36, 138 24 C146 16, 152 10, 159 8 L159 54 L6 54 Z" fill="url(#yonikChartFill)"/>
                                    <!-- Garis utama grafik -->
                                    <path d="M6 48 C26 44, 34 32, 52 34 C70 36, 78 20, 96 22 C114 24, 126 36, 138 24 C146 16, 152 10, 159 8" stroke="#8B4513" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    <!-- Titik data -->
                                    <circle cx="52" cy="34" r="3" fill="#FFFFFF" stroke="#8B4513" stroke-width="2"/>
                                    <circle cx="96" cy="22" r="3" fill="#FFFFFF" stroke="#8B4513" stroke-width="2"/>
                                    <circle cx="138" cy="24" r="3" fill="#FFFFFF" stroke="#8B4513" stroke-width="2"/>
                                    <circle cx="159" cy="8" r="3.5" fill="#2E6F40" stroke="#FFFFFF" stroke-width="1.5"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- 3. Footer Sederhana -->
    <footer class="yonik-footer text-center">
        <div class="container">
            <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2 gap-sm-3">
                <span>&copy; 2026 Yonik Chocolate. Seluruh Hak Cipta Dilindungi.</span>
                <span class="d-none d-sm-inline">&bull;</span>
                <div class="d-flex gap-3">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#infoKebijakanModal" data-info-title="Kebijakan Privasi">Kebijakan Privasi</a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#infoKebijakanModal" data-info-title="Ketentuan Layanan">Ketentuan Layanan</a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#bantuanAksesModal">Pusat Bantuan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modal Bantuan Akses Admin -->
    <div class="modal fade" id="bantuanAksesModal" tabindex="-1" aria-labelledby="bantuanAksesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title h5 fw-bold" id="bantuanAksesModalLabel" style="color: #3B1E10;">
                        <i class="bi bi-shield-check me-2" style="color: #2E6F40;"></i>Bantuan Akses Admin
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small text-muted">
                    <p class="mb-2">Untuk menjaga keamanan sistem operasional <strong>Yonik Chocolate</strong>, akses administrator diatur dengan ketentuan berikut:</p>
                    <ul class="mb-3 ps-3">
                        <li>Gunakan <strong>username</strong> resmi (5–30 karakter huruf kecil, angka, atau garis bawah).</li>
                        <li>Akun akan <strong>terkunci otomatis selama 15 menit</strong> apabila terjadi 5 kali percobaan login gagal berturut-turut.</li>
                        <li>Sesi akan berakhir otomatis jika tidak ada aktivitas selama 30 menit.</li>
                    </ul>
                    <div class="p-3 rounded-3" style="background-color: #FDF8F5; border: 1px solid #F3E9E2; color: #3B1E10;">
                        Jika Anda lupa kata sandi atau akun terkunci, silakan hubungi Penanggung Jawab IT Yonik Chocolate melalui email internal <strong>admin-support@yonikchocolate.id</strong>.
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-yonik-primary btn-sm px-4" data-bs-dismiss="modal">Mengerti</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Informasi Kebijakan / Ketentuan -->
    <div class="modal fade" id="infoKebijakanModal" tabindex="-1" aria-labelledby="infoKebijakanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title h5 fw-bold" id="infoKebijakanModalLabel" style="color: #3B1E10;">Informasi Portal</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small text-muted">
                    <p class="mb-0">
                        Seluruh aktivitas pada Portal Administrator Yonik Chocolate dicatat untuk kepentingan audit keamanan, perlindungan data pelanggan, dan tata kelola operasional internal perusahaan.
                    </p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-yonik-primary btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle Show / Hide Kata Sandi
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            if (passwordInput && toggleBtn && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    toggleIcon.classList.toggle('bi-eye', !isPassword);
                    toggleIcon.classList.toggle('bi-eye-slash', isPassword);
                });
            }

            // Judul dinamis untuk modal Kebijakan Privasi / Ketentuan Layanan
            const infoModal = document.getElementById('infoKebijakanModal');
            if (infoModal) {
                infoModal.addEventListener('show.bs.modal', function (event) {
                    const trigger = event.relatedTarget;
                    const title = trigger ? trigger.getAttribute('data-info-title') : null;
                    if (title) {
                        document.getElementById('infoKebijakanModalLabel').textContent = title;
                    }
                });
            }
        });
    </script>
</body>
</html>
