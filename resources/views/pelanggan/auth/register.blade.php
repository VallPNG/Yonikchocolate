<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun Pelanggan — Yonik Chocolate</title>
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
            --yc-soft: #FDF4ED;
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

        .yc-reg-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem 1rem 1.5rem;
        }

        .yc-reg-container {
            max-width: 1060px;
            width: 100%;
            margin: 0 auto;
        }

        .yc-reg-card {
            background-color: #FFFFFF;
            border: 1px solid var(--yc-border);
            border-radius: 16px;
            padding: 2rem 2.25rem;
        }

        @media (max-width: 575.98px) {
            .yc-reg-card {
                padding: 1.5rem 1.25rem;
            }
        }

        .yc-input-group .input-group-text {
            background-color: #FAF6F2;
            border-color: #E6D8CE;
            color: #8B6F5C;
            font-size: 0.85rem;
        }

        .yc-input-group .form-control {
            border-color: #E6D8CE;
            font-size: 0.86rem;
            padding-top: 0.6rem;
            padding-bottom: 0.6rem;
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

        .strength-bar-track {
            height: 5px;
            background-color: #EFE2D3;
            border-radius: 999px;
            overflow: hidden;
            flex: 1;
        }

        .strength-bar-fill {
            height: 100%;
            width: 15%;
            background-color: #DC2626;
            border-radius: 999px;
            transition: width 0.25s ease, background-color 0.25s ease;
        }

        .btn-yc-submit {
            background-color: var(--yc-espresso);
            border-color: var(--yc-espresso);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.9rem;
            border-radius: 10px;
            padding: 0.78rem 1rem;
            transition: background-color 0.2s ease;
        }

        .btn-yc-submit:hover {
            background-color: var(--yc-submit);
            border-color: var(--yc-submit);
            color: #FFFFFF;
        }

        .yc-login-prompt-box {
            background-color: var(--yc-soft);
            border: 1px solid #F1E1D3;
            border-radius: 10px;
            padding: 0.8rem 1rem;
            font-size: 0.84rem;
        }

        /* Kolom Kanan */
        .yc-visual-top-card {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            min-height: 360px;
            background-color: var(--yc-espresso);
            color: #FFFFFF;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.5rem;
        }

        .yc-visual-top-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.42;
        }

        .yc-visual-top-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(43, 21, 10, 0.45) 0%, rgba(30, 13, 5, 0.94) 100%);
        }

        .yc-visual-top-content {
            position: relative;
            z-index: 2;
        }

        .yc-cacao-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background-color: rgba(197, 131, 62, 0.28);
            border: 1px solid rgba(197, 131, 62, 0.55);
            color: #FDE6C4;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.35rem 0.8rem;
            border-radius: 999px;
        }

        .yc-cold-guarantee-card {
            background-color: var(--yc-soft);
            border: 1px solid #F1E1D3;
            border-radius: 16px;
            padding: 1.25rem 1.35rem;
        }

        .yc-snow-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background-color: #FFFFFF;
            border: 1px solid #EDE4DC;
            color: var(--yc-caramel);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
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

    <div class="yc-reg-wrapper">
        <!-- A. Header Merek Atas -->
        <header class="text-center mb-4">
            <a href="{{ route('beranda') }}" class="text-decoration-none d-inline-block">
                <div class="mb-1">
                    <x-yonik-logo height="68" />
                </div>
                <div class="fw-bold fs-4" style="color: #2B150A; font-family: 'Playfair Display', Georgia, serif;">Yonik Chocolate</div>
                <div style="font-size: 0.65rem; letter-spacing: 0.2em; color: #C5833E; font-weight: 700;">ARTISANAL CHOCOLATIER</div>
            </a>
        </header>

        <!-- B. Area Utama: Tata Letak Dua Kolom -->
        <main class="yc-reg-container">
            <div class="row g-4 align-items-stretch">
                <!-- Kolom Kiri (7 Kolom): Card Formulir Buat Akun Pelanggan Baru -->
                <div class="col-lg-7">
                    <div class="yc-reg-card shadow-sm h-100">
                        <div class="mb-3">
                            <h1 class="h4 fw-bold mb-1" style="color: #2B150A;">Buat Akun Pelanggan Baru</h1>
                            <p class="small text-muted mb-0">
                                Nikmati kemudahan pesan coklat artisan fresh dari dapur kami langsung ke pintu rumah Anda.
                            </p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3" role="alert">
                                <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Periksa kembali isian Anda:</div>
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register.submit') }}" method="POST" novalidate>
                            @csrf

                            <!-- Baris 1: Nama Lengkap -->
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label small fw-semibold mb-1">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <div class="input-group yc-input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input
                                        type="text"
                                        class="form-control @error('nama_lengkap') is-invalid @enderror"
                                        id="nama_lengkap"
                                        name="nama_lengkap"
                                        value="{{ old('nama_lengkap') }}"
                                        placeholder="Contoh: Valedhika"
                                        minlength="3"
                                        maxlength="100"
                                        required
                                        autofocus
                                    >
                                </div>
                            </div>

                            <!-- Baris 2: Alamat Email & Nomor WhatsApp / Telepon -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="email" class="form-label small fw-semibold mb-1">
                                        Alamat Email <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group yc-input-group">
                                        <span class="input-group-text"><i class="bi bi-at"></i></span>
                                        <input
                                            type="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            id="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            placeholder="nama@domain.com"
                                            maxlength="100"
                                            required
                                        >
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="no_telepon" class="form-label small fw-semibold mb-1">
                                        Nomor WhatsApp / Telepon <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group yc-input-group">
                                        <span class="input-group-text fw-bold" style="color: #8B4513;">+62</span>
                                        <input
                                            type="tel"
                                            class="form-control @error('no_telepon') is-invalid @enderror"
                                            id="no_telepon"
                                            name="no_telepon"
                                            value="{{ old('no_telepon') }}"
                                            placeholder="812-3456-7890"
                                            maxlength="20"
                                            required
                                        >
                                    </div>
                                </div>
                            </div>

                            <!-- Baris 3: Alamat Pengiriman Utama -->
                            <div class="mb-3">
                                <label for="alamat" class="form-label small fw-semibold mb-1">
                                    Alamat Pengiriman Utama <span class="text-danger">*</span>
                                </label>
                                <div class="input-group yc-input-group">
                                    <span class="input-group-text align-items-start pt-2"><i class="bi bi-geo-alt"></i></span>
                                    <textarea
                                        class="form-control @error('alamat') is-invalid @enderror"
                                        id="alamat"
                                        name="alamat"
                                        rows="2"
                                        minlength="10"
                                        maxlength="255"
                                        placeholder="Jl. Merak No. 12, RT 02/05, Kec. Serpong, Kota Tangerang Selatan, Banten (Kode Pos: 15310)"
                                        required
                                    >{{ old('alamat') }}</textarea>
                                </div>
                            </div>

                            <!-- Baris 4: Kata Sandi & Ulangi Kata Sandi -->
                            <div class="row g-3 mb-2">
                                <div class="col-md-6">
                                    <label for="password" class="form-label small fw-semibold mb-1">
                                        Kata Sandi <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group yc-input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input
                                            type="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            id="password"
                                            name="password"
                                            placeholder="Minimal 8 karakter"
                                            minlength="8"
                                            required
                                        >
                                        <button type="button" class="btn yc-eye-btn px-3 toggle-pwd-btn" data-target="password" aria-label="Tampilkan atau sembunyikan kata sandi">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>

                                    <!-- Bilah Indikator Kekuatan Sandi -->
                                    <div class="d-flex align-items-center gap-2 mt-2">
                                        <div class="strength-bar-track">
                                            <div class="strength-bar-fill" id="strengthBarFill"></div>
                                        </div>
                                        <span class="small fw-semibold text-muted" id="strengthLabel" style="font-size: 0.72rem; white-space: nowrap;">
                                            Min. 8 karakter
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label small fw-semibold mb-1">
                                        Ulangi Kata Sandi <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group yc-input-group">
                                        <span class="input-group-text"><i class="bi bi-arrow-repeat"></i></span>
                                        <input
                                            type="password"
                                            class="form-control"
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            placeholder="Ulangi kata sandi"
                                            minlength="8"
                                            required
                                        >
                                        <button type="button" class="btn yc-eye-btn px-3 toggle-pwd-btn" data-target="password_confirmation" aria-label="Tampilkan atau sembunyikan ulangi kata sandi">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Checkbox Persetujuan -->
                            <div class="form-check my-3">
                                <input
                                    class="form-check-input @error('terms') is-invalid @enderror"
                                    type="checkbox"
                                    id="terms"
                                    name="terms"
                                    value="1"
                                    {{ old('terms') ? 'checked' : '' }}
                                    required
                                >
                                <label class="form-check-label small text-muted" for="terms">
                                    Saya menyetujui
                                    <a href="#" class="fw-semibold text-decoration-none" style="color: #8B4513;" data-bs-toggle="modal" data-bs-target="#infoRegModal" data-title="Syarat & Ketentuan">Syarat &amp; Ketentuan</a>
                                    serta
                                    <a href="#" class="fw-semibold text-decoration-none" style="color: #8B4513;" data-bs-toggle="modal" data-bs-target="#infoRegModal" data-title="Kebijakan Privasi">Kebijakan Privasi</a>
                                    Yonik Chocolate.
                                </label>
                            </div>

                            <!-- Tombol Submit Utama -->
                            <button type="submit" class="btn btn-yc-submit w-100 d-flex align-items-center justify-content-center gap-2 mb-3">
                                <span>Daftar Akun Yonik Chocolate</span>
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </form>

                        <!-- Kotak Tautan Login Bawah -->
                        <div class="yc-login-prompt-box text-center text-muted">
                            Sudah memiliki akun terdaftar?
                            <a href="{{ route('login') }}" class="fw-bold text-decoration-none ms-1" style="color: #8B4513;">
                                Masuk di sini <i class="bi bi-box-arrow-in-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan (5 Kolom): Visual Produk & Garansi Pengiriman Dingin -->
                <div class="col-lg-5 d-flex flex-column gap-3">
                    <!-- Card Kanan Atas: Visual Produk & Filosofi Kualitas -->
                    <div class="yc-visual-top-card flex-grow-1">
                        <img
                            src="{{ asset('images/yonik-chocolate-artisan.jpg') }}"
                            alt="Proses Cokelat Artisan Yonik Chocolate"
                            class="yc-visual-top-bg"
                        >
                        <div class="yc-visual-top-gradient"></div>

                        <div class="yc-visual-top-content d-flex justify-content-between align-items-center">
                            <span class="yc-cacao-pill">
                                <i class="bi bi-leaf-fill text-success"></i>
                                <span>100% Cacao Bean Nusantara</span>
                            </span>
                            <span class="small fw-bold" style="color: rgba(255, 255, 255, 0.72); letter-spacing: 0.08em; font-size: 0.72rem;">
                                EST. 2021
                            </span>
                        </div>

                        <div class="yc-visual-top-content mt-5 pt-4">
                            <div class="small fw-bold text-uppercase mb-2" style="color: #C5833E; letter-spacing: 0.08em; font-size: 0.72rem;">
                                KEMURNIAN TANPA KOMPROMI
                            </div>
                            <h2 class="h4 fw-bold text-white mb-2" style="font-family: 'Playfair Display', Georgia, serif; line-height: 1.3;">
                                Dari Kebun Lokal Terbaik, Diracik dengan Presisi Belgia.
                            </h2>
                            <p class="small mb-0" style="color: #D8C7B8; line-height: 1.6;">
                                Setiap coklat dibuat dengan persentase kakao murni tanpa lemak sawit tambahan, menjamin tekstur leleh lembut saat menyentuh lidah.
                            </p>
                        </div>
                    </div>

                    <!-- Card Kanan Bawah: Garansi Dingin (Cold Safe Packaging) -->
                    <div class="yc-cold-guarantee-card">
                        <div class="d-flex align-items-start gap-3">
                            <span class="yc-snow-icon-box">
                                <i class="bi bi-snow2"></i>
                            </span>
                            <div>
                                <h3 class="h6 fw-bold mb-1" style="color: #2B150A;">Garansi Dingin (Cold Safe Packaging)</h3>
                                <p class="small text-muted mb-2" style="font-size: 0.78rem; line-height: 1.55;">
                                    Dilengkapi thermafreeze food-grade &amp; insulasi foil perak ganda. Garansi ganti baru jika cokelat meleleh akibat kendala transit pengiriman.
                                </p>
                                <div class="small fw-bold" style="color: #8B4513; font-size: 0.76rem;">
                                    <i class="bi bi-check-circle-fill text-success me-1"></i>
                                    Suhu Dijaga &lt; 18&deg;C Hingga Penerima
                                </div>
                            </div>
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
            <a href="#" data-bs-toggle="modal" data-bs-target="#infoRegModal" data-title="Privacy Policy">Privacy Policy</a>
            <span class="mx-1">&bull;</span>
            <a href="#" data-bs-toggle="modal" data-bs-target="#infoRegModal" data-title="Terms of Service">Terms of Service</a>
            <span class="mx-1">&bull;</span>
            <a href="#" data-bs-toggle="modal" data-bs-target="#infoRegModal" data-title="Help Center">Help Center</a>
        </div>
    </footer>

    <!-- Modal Informasi Syarat / Privasi / Bantuan -->
    <div class="modal fade" id="infoRegModal" tabindex="-1" aria-labelledby="infoRegModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h3 class="modal-title h5 fw-bold" id="infoRegModalLabel">Informasi</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small text-muted">
                    Yonik Chocolate berkomitmen menjaga kerahasiaan data pribadi, alamat pengiriman, serta keamanan transaksi seluruh pelanggan kami.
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
            // 1. Toggle Show / Hide Kata Sandi (untuk kedua kolom password)
            document.querySelectorAll('.toggle-pwd-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const icon = this.querySelector('i');
                    if (!input || !icon) return;

                    const isPwd = input.getAttribute('type') === 'password';
                    input.setAttribute('type', isPwd ? 'text' : 'password');
                    icon.classList.toggle('bi-eye', !isPwd);
                    icon.classList.toggle('bi-eye-slash', isPwd);
                });
            });

            // 2. Password Strength Meter Real-Time
            const pwdInput = document.getElementById('password');
            const barFill = document.getElementById('strengthBarFill');
            const labelEl = document.getElementById('strengthLabel');

            if (pwdInput && barFill && labelEl) {
                pwdInput.addEventListener('input', function () {
                    const val = this.value;
                    if (val.length === 0) {
                        barFill.style.width = '15%';
                        barFill.style.backgroundColor = '#DC2626';
                        labelEl.textContent = 'Min. 8 karakter';
                        labelEl.style.color = '#7A5C4B';
                        return;
                    }

                    let score = 0;
                    if (val.length >= 8) score++;
                    if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
                    if (/\d/.test(val)) score++;
                    if (/[^A-Za-z0-9]/.test(val)) score++;

                    if (val.length < 8 || score <= 1) {
                        barFill.style.width = '35%';
                        barFill.style.backgroundColor = '#DC2626';
                        labelEl.textContent = 'Lemah';
                        labelEl.style.color = '#DC2626';
                    } else if (score <= 2) {
                        barFill.style.width = '68%';
                        barFill.style.backgroundColor = '#D97706';
                        labelEl.textContent = 'Sedang';
                        labelEl.style.color = '#D97706';
                    } else {
                        barFill.style.width = '100%';
                        barFill.style.backgroundColor = '#2E6F40';
                        labelEl.textContent = 'Kuat';
                        labelEl.style.color = '#2E6F40';
                    }
                });
            }

            // 3. Judul Dinamis Modal Info
            const infoModal = document.getElementById('infoRegModal');
            if (infoModal) {
                infoModal.addEventListener('show.bs.modal', function (event) {
                    const title = event.relatedTarget?.getAttribute('data-title');
                    if (title) {
                        document.getElementById('infoRegModalLabel').textContent = title;
                    }
                });
            }
        });
    </script>
</body>
</html>
