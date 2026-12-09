<div>
    <div class="sidebar-brand d-flex align-items-center gap-2">
        <div class="d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
            <x-yonik-logo height="38" :blend="false" :glow="true" />
        </div>
        <div class="lh-sm">
            <div class="fw-bold text-white" style="font-size: 0.95rem;">Yonik Chocolate</div>
            <div style="font-size: 0.65rem; letter-spacing: 0.12em; color: #C5833E; font-weight: 700;">ADMIN PORTAL</div>
        </div>
    </div>

    <div class="sidebar-section-label">MENU OPERASIONAL</div>

    <nav class="sidebar-nav" aria-label="Menu Operasional Admin">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="d-flex align-items-center gap-2">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </span>
        </a>

        <a href="{{ route('admin.produk.index') }}" class="sidebar-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
            <span class="d-flex align-items-center gap-2">
                <i class="bi bi-box-seam"></i>
                <span>Produk</span>
            </span>
        </a>

        <a href="{{ route('admin.kategori.index') }}" class="sidebar-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
            <span class="d-flex align-items-center gap-2">
                <i class="bi bi-diagram-3"></i>
                <span>Kategori</span>
            </span>
        </a>

        <a href="{{ route('admin.pesanan.index') }}" class="sidebar-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
            <span class="d-flex align-items-center gap-2">
                <i class="bi bi-receipt-cutoff"></i>
                <span>Pesanan</span>
            </span>
        </a>

        <a href="{{ route('admin.promosi.index') }}" class="sidebar-link {{ request()->routeIs('admin.promosi.*') ? 'active' : '' }}">
            <span class="d-flex align-items-center gap-2">
                <i class="bi bi-megaphone"></i>
                <span>Promosi</span>
            </span>
        </a>

        <a href="{{ route('admin.laporan.index') }}" class="sidebar-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <span class="d-flex align-items-center gap-2">
                <i class="bi bi-bar-chart-line"></i>
                <span>Laporan Penjualan</span>
            </span>
        </a>
    </nav>
</div>

<div class="sidebar-footer">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="avatar-circle" style="background-color: #C5833E; color: #2B150A;">
            {{ $inisialAdmin }}
        </span>
        <div class="lh-sm text-truncate">
            <div class="fw-semibold text-white small text-truncate">{{ $namaAdmin }}</div>
            <div style="font-size: 0.72rem; color: rgba(247, 236, 226, 0.65);">Administrator</div>
        </div>
    </div>

    <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
        @csrf
        <button type="submit" class="btn btn-logout-portal w-100 d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-box-arrow-left"></i>
            <span>Keluar Portal</span>
        </button>
    </form>
</div>
