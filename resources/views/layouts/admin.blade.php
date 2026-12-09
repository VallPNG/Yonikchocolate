<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Yonik Chocolate Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/yonik-chocolate-logo.png') }}">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --yonik-sidebar: #2B150A;
            --yonik-sidebar-hover: #3B1E10;
            --yonik-gold: #C5833E;
            --yonik-dark: #3B1E10;
            --yonik-bg: #FAF6F2;
            --yonik-card: #FFFFFF;
            --yonik-border: #EDE4DC;
            --yonik-muted: #7A5C4B;
            --yonik-success-bg: #E8F5E9;
            --yonik-success-text: #2E6F40;
            --yonik-warn-bg: #FFF4E5;
            --yonik-warn-text: #B45309;
            --yonik-danger-bg: #FEE2E2;
            --yonik-danger-text: #B91C1C;
        }

        body {
            background-color: var(--yonik-bg);
            color: var(--yonik-dark);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }

        /* Layout Dua Bagian */
        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 260px;
            flex-shrink: 0;
            background-color: var(--yonik-sidebar);
            color: #F7ECE2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 1020;
        }

        .admin-sidebar-offcanvas {
            background-color: var(--yonik-sidebar);
            color: #F7ECE2;
            width: 270px !important;
        }

        .sidebar-brand {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-section-label {
            font-size: 0.68rem;
            letter-spacing: 0.1em;
            font-weight: 700;
            color: rgba(247, 236, 226, 0.52);
            padding: 1.1rem 1.25rem 0.5rem;
            text-transform: uppercase;
        }

        .sidebar-nav {
            padding: 0 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.65rem 0.9rem;
            border-radius: 0.65rem;
            color: rgba(247, 236, 226, 0.86);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background-color 0.18s ease, color 0.18s ease;
        }

        .sidebar-link:hover {
            background-color: var(--yonik-sidebar-hover);
            color: #FFFFFF;
        }

        .sidebar-link.active {
            background-color: var(--yonik-gold);
            color: #2B150A;
            font-weight: 700;
        }

        .sidebar-badge {
            font-size: 0.66rem;
            font-weight: 600;
            padding: 0.18rem 0.5rem;
            border-radius: 999px;
            background-color: rgba(255, 255, 255, 0.12);
            color: rgba(247, 236, 226, 0.85);
        }

        .sidebar-link.active .sidebar-badge {
            background-color: rgba(43, 21, 10, 0.18);
            color: #2B150A;
        }

        .sidebar-footer {
            padding: 1rem 1.1rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        .btn-logout-portal {
            background-color: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #F7ECE2;
            font-size: 0.84rem;
            font-weight: 600;
            border-radius: 0.65rem;
            padding: 0.55rem 0.75rem;
            transition: background-color 0.2s ease;
        }

        .btn-logout-portal:hover {
            background-color: rgba(197, 131, 62, 0.25);
            color: #FFFFFF;
        }

        /* Main Content Area */
        .admin-content {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            background-color: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--yonik-border);
            padding: 0.85rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1010;
        }

        .topbar-accent {
            width: 4px;
            height: 28px;
            border-radius: 999px;
            background-color: var(--yonik-gold);
            flex-shrink: 0;
        }

        .topbar-pill {
            background-color: #FFFFFF;
            border: 1px solid var(--yonik-border);
            border-radius: 999px;
            padding: 0.38rem 0.85rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--yonik-dark);
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .yonik-card {
            background-color: var(--yonik-card);
            border: 1px solid var(--yonik-border);
            border-radius: 12px;
            box-shadow: 0 4px 16px -6px rgba(59, 30, 16, 0.05);
        }

        .badge-semantik-sukses {
            background-color: var(--yonik-success-bg);
            color: var(--yonik-success-text);
            font-weight: 600;
        }

        .badge-semantik-peringatan {
            background-color: var(--yonik-warn-bg);
            color: var(--yonik-warn-text);
            font-weight: 600;
        }

        .badge-semantik-bahaya {
            background-color: var(--yonik-danger-bg);
            color: var(--yonik-danger-text);
            font-weight: 600;
        }

        .badge-semantik-cokelat {
            background-color: #F3E9E2;
            color: var(--yonik-dark);
            font-weight: 600;
        }

        .btn-yonik-dark {
            background-color: var(--yonik-dark);
            border-color: var(--yonik-dark);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 0.65rem;
        }

        .btn-yonik-dark:hover {
            background-color: #5C2E14;
            border-color: #5C2E14;
            color: #FFFFFF;
        }

        .btn-yonik-outline {
            background-color: #FFFFFF;
            border: 1px solid var(--yonik-border);
            color: var(--yonik-dark);
            font-weight: 600;
            border-radius: 0.65rem;
        }

        .btn-yonik-outline:hover {
            background-color: #F3E9E2;
            color: var(--yonik-dark);
        }
    </style>

    @stack('styles')
</head>
<body>
    @php
        $adminUser = auth()->user();
        $namaAdmin = $adminUser?->nama_lengkap ?? 'Administrator';
        $inisialAdmin = strtoupper(mb_substr($namaAdmin, 0, 1) . (str_contains($namaAdmin, ' ') ? mb_substr(explode(' ', $namaAdmin)[1], 0, 1) : mb_substr($namaAdmin, 1, 1)));
    @endphp

    <div class="admin-shell">
        <!-- Sidebar Desktop -->
        <aside class="admin-sidebar d-none d-lg-flex">
            @include('layouts.partials.admin-sidebar-content', ['inisialAdmin' => $inisialAdmin, 'namaAdmin' => $namaAdmin])
        </aside>

        <!-- Sidebar Offcanvas Mobile / Tablet -->
        <div class="offcanvas offcanvas-start admin-sidebar-offcanvas d-lg-none" tabindex="-1" id="adminSidebarOffcanvas" aria-labelledby="adminSidebarOffcanvasLabel">
            <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
                <span class="fw-bold text-white" id="adminSidebarOffcanvasLabel">Yonik Chocolate</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body p-0 d-flex flex-column justify-content-between">
                @include('layouts.partials.admin-sidebar-content', ['inisialAdmin' => $inisialAdmin, 'namaAdmin' => $namaAdmin])
            </div>
        </div>

        <!-- Area Konten Utama -->
        <div class="admin-content">
            <!-- Top Navbar -->
            <header class="admin-topbar">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-yonik-outline btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebarOffcanvas" aria-label="Buka Menu">
                            <i class="bi bi-list fs-5"></i>
                        </button>
                        <div class="topbar-accent"></div>
                        <div>
                            <h1 class="h5 fw-bold mb-0">@yield('page_title', 'Dashboard')</h1>
                            @hasSection('page_subtitle')
                                <p class="small text-muted mb-0" style="font-size: 0.78rem;">@yield('page_subtitle')</p>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="topbar-pill d-none d-md-inline-flex">
                            <i class="bi bi-calendar3 text-muted"></i>
                            <span>Hari ini: {{ $tanggalHariIni ?? now()->translatedFormat('d M Y') }}</span>
                        </span>

                        <div class="dropdown">
                            <button class="btn btn-yonik-outline btn-sm rounded-circle position-relative" style="width: 36px; height: 36px;" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi">
                                <i class="bi bi-bell"></i>
                                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle" style="margin-top: 6px; margin-left: -6px;"></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 p-2" style="min-width: 260px;">
                                <li class="dropdown-header fw-bold small text-dark">Notifikasi Operasional</li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item small rounded-2 py-2" href="{{ route('admin.produk.index') }}">
                                        <i class="bi bi-exclamation-circle text-danger me-1"></i>
                                        Pantau stok produk yang habis (stok = 0)
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item small rounded-2 py-2" href="{{ route('admin.pesanan.index') }}">
                                        <i class="bi bi-bag-check text-success me-1"></i>
                                        Webhook Midtrans sinkron otomatis
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="topbar-pill py-1 ps-1 pe-3">
                            <span class="avatar-circle text-white" style="width: 28px; height: 28px; font-size: 0.7rem; background-color: #3B1E10;">
                                {{ $inisialAdmin }}
                            </span>
                            <div class="lh-1">
                                <div class="fw-bold" style="font-size: 0.76rem;">{{ $namaAdmin }}</div>
                                <div class="text-muted" style="font-size: 0.65rem;">Admin Utama</div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Konten Halaman -->
            <main class="p-3 p-md-4 flex-grow-1">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
