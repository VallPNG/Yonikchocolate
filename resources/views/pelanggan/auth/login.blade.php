<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Pelanggan — Yonik Chocolate</title>
    <link rel="icon" type="image/png" href="{{ asset('images/yonik-chocolate-logo.png') }}">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --yc-bg: #FAF5F0;
            --yc-espresso: #2B150A;
            --yc-submit: #1E0D05;
            --yc-caramel: #C5833E;
            --yc-caramel-dark: #B87A38;
            --yc-tab-inactive: #F8EFE8;
            --yc-google-bg: #FDF4ED;
            --yc-border: #EDE4DC;
        }

        body {
            background-color: var(--yc-bg);
            color: var(--yc-espresso);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .yc-auth-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem 1rem 1.5rem;
        }

        .yc-cards-container {
            max-width: 960px;
            width: 100%;
            margin: 0 auto;
        }

        /* Card Kiri (Gelap) */
        .yc-brand-card {
            background: linear-gradient(160deg, #2B150A 0%, #3B1E10 60%, #4E2916 100%);
            color: #FFFFFF;
            border-radius: 16px;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 20px 45px -18px rgba(43, 21, 10, 0.35);
        }

        .yc-pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background-color: rgba(255, 255, 255, 0.12);
            color: #FDE6C4;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            padding: 0.4rem 0.85rem;
            border-radius: 999px;
            width: fit-content;
        }

        .yc-showcase-photo {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            height: 235px;
            background-color: #1E0D05;
        }

        .yc-showcase-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .yc-showcase-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(30, 13, 5, 0.05) 35%, rgba(30, 13, 5, 0.9) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.15rem;
        }

        /* Card Kanan (Putih) */
        .yc-form-card {
            background-color: #FFFFFF;
            border: 1px solid var(--yc-border);
            border-radius: 16px;
            padding: 2rem 2.15rem;
        }

        @media (max-width: 575.98px) {
            .yc-form-card {
                padding: 1.5rem 1.25rem;
            }
        }

        .yc-logo-badge {
            background-color: #FAF2EA;
            border-radius: 14px;
            padding: 0.55rem 0.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .yc-role-tabs {
            background-color: var(--yc-tab-inactive);
            border-radius: 10px;
            padding: 4px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
        }

        .yc-role-tab {
            text-align: center;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            color: #7A5C4B;
            transition: all 0.15s ease;
        }

        .yc-role-tab.active {
            background-color: #FFFFFF;
            color: var(--yc-espresso);
            box-shadow: 0 2px 8px rgba(43, 21, 10, 0.08);
        }

        .yc-role-tab:hover:not(.active) {
            color: var(--yc-espresso);
        }

        .btn-google-soft {
            background-color: var(--yc-google-bg);
            border: 1px solid #F1E1D3;
            color: var(--yc-espresso);
            font-weight: 600;
            font-size: 0.86rem;
            border-radius: 10px;
            padding: 0.65rem 1rem;
            transition: background-color 0.15s ease;
        }

        .btn-google-soft:hover {
            background-color: #F8E8DA;
            color: var(--yc-espresso);
        }

        .yc-divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #9A8172;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .yc-divider::before,
        .yc-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background-color: var(--yc-border);
        }

        .yc-input-group .input-group-text {
            background-color: #FFFFFF;
            border-color: #E6D8CE;
            color: #8B6F5C;
        }

        .yc-input-group .form-control {
            border-color: #E6D8CE;
            font-size: 0.88rem;
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }

        .yc-input-group .form-control:focus {
            border-color: var(--yc-caramel);
            box-shadow: 0 0 0 0.2rem rgba(197, 131, 62, 0.18);
        }

        .yc-eye-btn {
            background-color: #FFFFFF;
            border: 1px solid #E6D8CE;
            border-left: 0;
            color: #8B6F5C;
        }

        .yc-eye-btn:hover {
            color: var(--yc-espresso);
            background-color: var(--yc-bg);
        }

        .btn-yc-submit {
            background-color: var(--yc-submit);
            border-color: var(--yc-submit);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.9rem;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: background-color 0.2s ease;
        }

        .btn-yc-submit:hover {
            background-color: #3B1E10;
            border-color: #3B1E10;
            color: #FFFFFF;
        }

        .form-check-input:checked {
            background-color: var(--yc-espresso);
            border-color: var(--yc-espresso);
        }

        .yc-footer-links a {
            color: #8B6F5C;
            text-decoration: none;
        }

        .yc-footer-links a:hover {
            color: var(--yc-espresso);
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="yc-auth-wrapper">
        <!-- A. Header Logo Atas -->
        <header class="text-center mb-4">
            <a href="{{ route('beranda') }}" class="d-inline-flex align-items-center justify-content-center text-decoration-none" aria-label="Beranda Yonik Chocolate">
                <x-yonik-logo height="88" />
            </a>
        </header>

        <!-- B. Area Utama: Dua Card Berdampingan -->
        <main class="yc-cards-container">
            <div class="row g-4 align-items-stretch">
                <!-- Card Kiri: Visual Brand & Pengantar Produk -->
                <div class="col-lg-5">
                    <div class="yc-brand-card h-100">
                        <div>
                            <h1 class="h3 fw-bold mb-3" style="font-family: 'Playfair Display', Georgia, serif; line-height: 1.25;">
                                Kelezatan Murni dari Tanah Nusantara
                            </h1>

                            <p class="small mb-4" style="color: #D8C7B8; line-height: 1.6;">
                                Rasakan keanggunan couverture cokelat asli dengan butter kakao murni tanpa substitusi minyak sawit.
                            </p>
                        </div>

                        <div class="yc-showcase-photo">
                            <img
                                src="{{ asset('images/yonik-chocolate-artisan.jpg') }}"
                                alt="Truffle Karamel Garam Laut Tabanan Yonik Chocolate"
                            >
                            <div class="yc-showcase-overlay">
                                <div class="fw-bold small text-white">Truffle Karamel Garam Laut Tabanan</div>
                                <div class="fst-italic" style="font-size: 0.75rem; color: #E8D5C4;">
                                    Single-origin Bali cacao couverture murni 70%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Kanan: Formulir Login Pelanggan -->
                <div class="col-lg-7">
                    <div class="yc-form-card shadow-sm h-100">
                        <div class="text-center mb-3">
                            <h2 class="h4 fw-bold mb-1" style="color: #2B150A;">Selamat Datang di Yonik Chocolate</h2>
                            <p class="small text-muted mb-0" style="font-size: 0.82rem;">
                                Masuk ke akun Anda untuk melanjutkan belanja artisan cokelat &amp; pantau pesanan Anda.
                            </p>
                        </div>

                        <!-- Tab Pemilih Peran -->
                        <div class="yc-role-tabs mb-3" role="tablist">
                            <a href="{{ route('login') }}" class="yc-role-tab active" role="tab" aria-selected="true">
                                <i class="bi bi-person me-1"></i>Pelanggan
                            </a>
                            <a href="{{ route('admin.login') }}" class="yc-role-tab" role="tab" aria-selected="false">
                                <i class="bi bi-shield-lock me-1"></i>Administrator
                            </a>
                        </div>

                        <!-- Tombol OAuth Google -->
                        <a href="{{ route('auth.google') }}" class="btn btn-google-soft w-100 d-flex align-items-center justify-content-center gap-2 mb-3">
                            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.5 3.8-5.5 3.8-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.8 9.1-9.2 0-.6-.1-1.1-.2-1.6H12z"/>
                                <path fill="#34A853" d="M3.6 7.5l3.2 2.3C7.7 7.9 9.7 6.5 12 6.5c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 8.3 2.5 5.1 4.6 3.6 7.5z"/>
                                <path fill="#FBBC05" d="M12 21.5c2.5 0 4.7-.8 6.3-2.3l-2.9-2.4c-.8.6-1.9 1-3.4 1-2.6 0-4.8-1.8-5.6-4.2l-3.2 2.5C4.8 19.3 8.1 21.5 12 21.5z"/>
                                <path fill="#4285F4" d="M21.1 12.3c0-.6-.1-1.1-.2-1.6H12v3.9h5.5c-.3 1.2-1 2.2-2.1 2.9l2.9 2.4c1.7-1.6 2.8-4 2.8-7.6z"/>
                            </svg>
                            <span>Masuk cepat dengan Google</span>
                        </a>

                        <div class="yc-divider mb-3">ATAU GUNAKAN EMAIL</div>

                        <!-- Notifikasi Status & Error -->
                        @if (session('status'))
                            <div class="alert alert-info py-2 px-3 small rounded-3 mb-3" role="alert">
                                <i class="bi bi-info-circle-fill me-1"></i>{{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $errors->first() }}
                            </div>
                        @endif

                        <!-- Formulir Login Pelanggan -->
                        <form action="{{ route('login.submit') }}" method="POST" novalidate>
                            @csrf

                            <!-- Alamat Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold mb-1">
                                    Alamat Email <span class="text-danger">*</span>
                                </label>
                                <div class="input-group yc-input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input
                                        type="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder="nama@email.com"
                                        autocomplete="email"
                                        required
                                        autofocus
                                    >
                                </div>
                            </div>

                            <!-- Kata Sandi + Lupa Kata Sandi -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label small fw-semibold mb-0">
                                        Kata Sandi <span class="text-danger">*</span>
                                    </label>
                                    <a href="#" class="small fw-semibold text-decoration-none" style="color: #B87A38; font-size: 0.78rem;" data-bs-toggle="modal" data-bs-target="#lupaSandiModal">
                                        Lupa Kata Sandi?
                                    </a>
                                </div>
                                <div class="input-group yc-input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input
                                        type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        id="password"
                                        name="password"
                                        placeholder="Masukkan kata sandi"
                                        autocomplete="current-password"
                                        required
                                    >
                                    <button
                                        type="button"
                                        class="btn yc-eye-btn px-3"
                                        id="toggleCustomerPassword"
                                        aria-label="Tampilkan atau sembunyikan kata sandi"
                                    >
                                        <i class="bi bi-eye" id="toggleCustomerPasswordIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Checkbox Ingat Sesi -->
                            <div class="form-check mb-3">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="remember"
                                    name="remember"
                                    value="1"
                                    {{ old('remember') ? 'checked' : '' }}
                                >
                                <label class="form-check-label small text-muted" for="remember">
                                    Ingat sesi saya di perangkat ini
                                </label>
                            </div>

                            <!-- Tombol Submit Utama -->
                            <button type="submit" class="btn btn-yc-submit w-100 d-flex align-items-center justify-content-center gap-2 mb-3">
                                <span>Masuk &amp; Mulai Belanja</span>
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </form>

                        <!-- Tautan Pendaftaran Bawah -->
                        <div class="text-center small text-muted">
                            Belum punya akun Yonik Chocolate?
                            <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: #B87A38;">
                                Daftar Sekarang (Gratis)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- C. Footer Sederhana -->
    <footer class="py-3 text-center small yc-footer-links" style="color: #8B6F5C; font-size: 0.78rem;">
        <div class="container">
            <span>&copy; 2026 Yonik Chocolate. Hak Cipta Dilindungi.</span>
            <span class="mx-1">&bull;</span>
            <a href="#" data-bs-toggle="modal" data-bs-target="#footerInfoModal" data-title="Privacy Policy">Privacy Policy</a>
            <span class="mx-1">&bull;</span>
            <a href="#" data-bs-toggle="modal" data-bs-target="#footerInfoModal" data-title="Terms of Service">Terms of Service</a>
            <span class="mx-1">&bull;</span>
            <a href="#" data-bs-toggle="modal" data-bs-target="#footerInfoModal" data-title="Help Center">Help Center</a>
        </div>
    </footer>

    <!-- Modal Lupa Kata Sandi -->
    <div class="modal fade" id="lupaSandiModal" tabindex="-1" aria-labelledby="lupaSandiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h3 class="modal-title h5 fw-bold" id="lupaSandiModalLabel">Bantuan Reset Kata Sandi</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small text-muted">
                    <p class="mb-2">Untuk mereset kata sandi akun pelanggan <strong>Yonik Chocolate</strong>, silakan hubungi Layanan Pelanggan kami melalui WhatsApp <strong>0813-9226-2780</strong> atau email <strong>cs@yonikchocolate.id</strong> dengan menyertakan alamat email terdaftar.</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-yc-submit btn-sm px-4" data-bs-dismiss="modal">Mengerti</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Informasi Footer -->
    <div class="modal fade" id="footerInfoModal" tabindex="-1" aria-labelledby="footerInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h3 class="modal-title h5 fw-bold" id="footerInfoModalLabel">Informasi</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small text-muted">
                    Yonik Chocolate melindungi seluruh data pribadi pelanggan dan transaksi pembayaran Anda dengan enkripsi standar industri.
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-yc-submit btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle Show/Hide Kata Sandi
            const pwdInput = document.getElementById('password');
            const toggleBtn = document.getElementById('toggleCustomerPassword');
            const toggleIcon = document.getElementById('toggleCustomerPasswordIcon');

            if (pwdInput && toggleBtn && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isPwd = pwdInput.getAttribute('type') === 'password';
                    pwdInput.setAttribute('type', isPwd ? 'text' : 'password');
                    toggleIcon.classList.toggle('bi-eye', !isPwd);
                    toggleIcon.classList.toggle('bi-eye-slash', isPwd);
                });
            }

            // Judul Dinamis Modal Footer
            const infoModal = document.getElementById('footerInfoModal');
            if (infoModal) {
                infoModal.addEventListener('show.bs.modal', function (event) {
                    const title = event.relatedTarget?.getAttribute('data-title');
                    if (title) {
                        document.getElementById('footerInfoModalLabel').textContent = title;
                    }
                });
            }
        });
    </script>
</body>
</html>
