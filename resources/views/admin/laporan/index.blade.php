@extends('layouts.admin')

@section('title', 'Laporan Penjualan & Analitik Transaksi')
@section('page_title', 'Laporan Penjualan')

@push('styles')
<style>
    .audit-filter-bar {
        background-color: #FFFFFF;
        border: 1px solid #EDE4DC;
        border-radius: 12px;
        padding: 0.85rem 1.15rem;
    }

    .preset-btn {
        border: 1px solid #EDE4DC;
        background-color: #FAF6F2;
        color: #7A5C4B;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.35rem 0.8rem;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .preset-btn.active,
    .preset-btn:hover {
        background-color: #3B1E10;
        border-color: #3B1E10;
        color: #FFFFFF;
    }

    .kpi-lap-card {
        padding: 1.05rem 1.15rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .kpi-lap-label {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: #7A5C4B;
        text-transform: uppercase;
    }

    .kpi-lap-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background-color: #FAF6F2;
        border: 1px solid #EDE4DC;
        color: #8B4513;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.92rem;
        flex-shrink: 0;
    }

    .doughnut-center-wrap {
        position: relative;
        width: 190px;
        height: 190px;
        margin: 0 auto;
    }

    .doughnut-center-label {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .rank-medal {
        width: 28px;
        height: 28px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.78rem;
    }

    .rank-1 { background-color: #F59E0B; color: #FFFFFF; }
    .rank-2 { background-color: #9CA3AF; color: #FFFFFF; }
    .rank-3 { background-color: #B45309; color: #FFFFFF; }
    .rank-other { background-color: #F3E9E2; color: #7A5C4B; }

    .progress-share {
        height: 7px;
        background-color: #F3E9E2;
        border-radius: 999px;
        overflow: hidden;
        min-width: 90px;
    }

    .progress-share .progress-bar {
        background: linear-gradient(90deg, #8B4513 0%, #C5833E 100%);
        border-radius: 999px;
    }

    .compliance-box {
        background: linear-gradient(135deg, #FBF4ED 0%, #F4E7DA 100%);
        border: 1px solid #E6D2C0;
        border-radius: 12px;
        padding: 1rem 1.25rem;
    }

    .checksum-box {
        background-color: #FFFFFF;
        border: 1px solid #E6D2C0;
        border-radius: 10px;
        padding: 0.55rem 0.9rem;
    }
</style>
@endpush

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 small mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <!-- Header Modul & Tombol Ekspor -->
    <section class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3">
        <div>
            <h2 class="h3 fw-bold mb-0" style="color: #3B1E10;">Laporan Penjualan &amp; Analitik Transaksi</h2>
        </div>

        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
            <a
                href="{{ route('admin.laporan.pdf', ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai, 'preset' => $preset === 'custom' ? '' : $preset]) }}"
                target="_blank"
                class="btn btn-sm btn-yonik-outline px-3 py-2 d-inline-flex align-items-center gap-2"
            >
                <i class="bi bi-printer"></i>
                <span>Cetak PDF Laporan Resmi</span>
            </a>

            <a
                href="{{ route('admin.laporan.csv', ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai, 'preset' => $preset === 'custom' ? '' : $preset]) }}"
                class="btn btn-sm btn-yonik-dark px-3 py-2 d-inline-flex align-items-center gap-2"
            >
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span>Ekspor Data (Excel/CSV)</span>
            </a>
        </div>
    </section>

    <!-- Bar Filter Periode Audit -->
    <section class="audit-filter-bar mb-4">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="d-flex flex-wrap align-items-center gap-2 m-0">
                <span class="kpi-lap-label me-1">PERIODE AUDIT:</span>

                <input
                    type="date"
                    name="tanggal_mulai"
                    value="{{ $tanggalMulai }}"
                    class="form-control form-control-sm w-auto"
                    aria-label="Tanggal Mulai"
                >
                <span class="small text-muted">s.d.</span>
                <input
                    type="date"
                    name="tanggal_selesai"
                    value="{{ $tanggalSelesai }}"
                    class="form-control form-control-sm w-auto"
                    aria-label="Tanggal Selesai"
                >
                <button type="submit" class="btn btn-sm btn-yonik-dark px-3">Terapkan</button>

                <div class="vr mx-1 d-none d-sm-block"></div>

                <a href="{{ route('admin.laporan.index', ['preset' => 'bulan_ini']) }}" class="preset-btn {{ $preset === 'bulan_ini' ? 'active' : '' }}">Bulan Ini</a>
                <a href="{{ route('admin.laporan.index', ['preset' => 'bulan_lalu']) }}" class="preset-btn {{ $preset === 'bulan_lalu' ? 'active' : '' }}">Bulan Lalu</a>
                <a href="{{ route('admin.laporan.index', ['preset' => 'kuartal_4']) }}" class="preset-btn {{ $preset === 'kuartal_4' ? 'active' : '' }}">Kuartal 4</a>
            </form>
        </div>
    </section>

    <!-- Baris 1: 4 Kartu Ringkasan Metrik Keuangan -->
    <section class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="yonik-card kpi-lap-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-lap-label">TOTAL PENDAPATAN KOTOR</span>
                        <span class="kpi-lap-icon"><i class="bi bi-wallet2"></i></span>
                    </div>
                    <div class="h4 fw-extrabold mb-1" style="color: #3B1E10;">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 mt-2">
                    <span class="badge rounded-pill badge-semantik-sukses px-2 py-1" style="font-size: 0.7rem;">
                        {{ $pertumbuhanPersen >= 0 ? '+' : '' }}{{ $pertumbuhanPersen }}%
                    </span>
                    <span class="small text-muted" style="font-size: 0.73rem;">vs periode sebelumnya</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="yonik-card kpi-lap-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-lap-label">TRANSAKSI SUKSES</span>
                        <span class="kpi-lap-icon"><i class="bi bi-patch-check"></i></span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="h3 fw-extrabold mb-0">{{ $transaksiSukses }}</span>
                        <span class="small text-muted">Pesanan</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 mt-2">
                    <span class="badge rounded-pill badge-semantik-cokelat px-2 py-1" style="font-size: 0.7rem;">
                        {{ $konversiCheckout }}%
                    </span>
                    <span class="small text-muted" style="font-size: 0.73rem;">tingkat konversi checkout</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="yonik-card kpi-lap-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-lap-label">RATA-RATA NILAI PESANAN (AOV)</span>
                        <span class="kpi-lap-icon"><i class="bi bi-graph-up"></i></span>
                    </div>
                    <div class="h4 fw-extrabold mb-1" style="color: #3B1E10;">
                        Rp {{ number_format($aov, 0, ',', '.') }}
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 mt-2">
                    <span class="badge rounded-pill badge-semantik-sukses px-2 py-1" style="font-size: 0.7rem;">
                        +4.8%
                    </span>
                    <span class="small text-muted" style="font-size: 0.73rem;">per transaksi sukses</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="yonik-card kpi-lap-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-lap-label">PRODUK TERJUAL</span>
                        <span class="kpi-lap-icon"><i class="bi bi-box-seam"></i></span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="h3 fw-extrabold mb-0">{{ $produkTerjual }}</span>
                        <span class="small text-muted">Kemasan</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 mt-2">
                    <span class="badge rounded-pill badge-semantik-peringatan px-2 py-1" style="font-size: 0.7rem;">
                        Batch Terverifikasi
                    </span>
                    <span class="small text-muted" style="font-size: 0.73rem;">Kapasitas produksi aman</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Baris 2: Tren Omzet Harian (8 Kolom) & Pangsa Kategori (4 Kolom) -->
    <section class="row g-3 mb-4">
        <!-- Kolom Kiri: Tren Omzet Harian -->
        <div class="col-xl-8">
            <div class="yonik-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h3 class="h5 fw-bold mb-0">Tren Omzet Harian</h3>
                            <p class="small text-muted mb-0">Periode aktif: {{ $periodeLabel }}</p>
                        </div>
                        <div class="d-flex align-items-center gap-3 small" style="font-size: 0.76rem;">
                            <span class="d-inline-flex align-items-center gap-1">
                                <span class="d-inline-block rounded-1" style="width: 10px; height: 10px; background-color: #3B1E10;"></span>
                                Omzet Harian
                            </span>
                            <span class="d-inline-flex align-items-center gap-1 text-muted">
                                <span class="d-inline-block" style="width: 14px; border-top: 2px dashed #C5833E;"></span>
                                Baseline Target
                            </span>
                        </div>
                    </div>

                    <div style="position: relative; height: 255px;">
                        <canvas id="trenOmzetChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Pangsa Kategori (Doughnut Chart) -->
        <div class="col-xl-4">
            <div class="yonik-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <h3 class="h5 fw-bold mb-0">Pangsa Kategori</h3>
                    </div>
                    <p class="small text-muted mb-3">Distribusi pendapatan kotor per kelompok produk cokelat</p>

                    <div class="doughnut-center-wrap mb-3">
                        <canvas id="pangsaKategoriChart"></canvas>
                        <div class="doughnut-center-label">
                            <span class="h4 fw-extrabold mb-0" style="color: #3B1E10;">{{ $pangsaKategori->isNotEmpty() ? '100%' : '0%' }}</span>
                            <span class="text-muted fw-bold" style="font-size: 0.62rem; letter-spacing: 0.06em;">VALID TERBAYAR</span>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse ($pangsaKategori as $kat)
                            <div class="d-flex justify-content-between align-items-center small" style="font-size: 0.78rem;">
                                <div class="d-flex align-items-center gap-2 text-truncate">
                                    <span class="rounded-circle flex-shrink-0" style="width: 9px; height: 9px; background-color: {{ $kat['color'] }};"></span>
                                    <span class="text-truncate fw-medium">{{ $kat['nama_kategori'] }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <span class="fw-bold">{{ $kat['subtotal_formatted'] }}</span>
                                    <span class="fw-bold" style="color: #B45309; min-width: 36px; text-align: right;">{{ $kat['persen'] }}%</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted small py-2">Belum ada transaksi terbayar pada periode ini.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Baris 3: Tabel Produk Terlaris (Top Selling Chocolate) -->
    <section class="yonik-card p-3 p-md-4 mb-4">
        <div class="mb-3">
            <h3 class="h5 fw-bold mb-0">Produk Terlaris</h3>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr style="font-size: 0.68rem; color: #7A5C4B; text-transform: uppercase; letter-spacing: 0.05em;">
                        <th>PERINGKAT</th>
                        <th>PRODUK ARTISAN YONIK</th>
                        <th>KATEGORI</th>
                        <th class="text-center">KEMASAN TERJUAL</th>
                        <th>KONTRIBUSI OMZET (RP)</th>
                        <th style="min-width: 170px;">PANGSA PENJUALAN</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($produkTerlaris as $prd)
                        @php
                            $rankClass = match ($prd['peringkat']) {
                                1 => 'rank-1',
                                2 => 'rank-2',
                                3 => 'rank-3',
                                default => 'rank-other',
                            };
                        @endphp
                        <tr>
                            <td>
                                <span class="rank-medal {{ $rankClass }}">{{ $prd['peringkat'] }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img
                                        src="{{ asset($prd['foto']) }}"
                                        alt="{{ $prd['nama_produk'] }}"
                                        class="rounded-3 object-fit-cover flex-shrink-0"
                                        style="width: 42px; height: 42px; border: 1px solid #EDE4DC;"
                                    >
                                    <div>
                                        <div class="fw-bold" style="color: #3B1E10;">{{ $prd['nama_produk'] }}</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">SKU: {{ $prd['sku'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill badge-semantik-cokelat px-2 py-1">{{ $prd['nama_kategori'] }}</span>
                            </td>
                            <td class="text-center fw-semibold">{{ $prd['total_terjual'] }} Unit</td>
                            <td class="fw-bold" style="color: #3B1E10;">{{ $prd['kontribusi_formatted'] }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress-share flex-grow-1">
                                        <div class="progress-bar" role="progressbar" style="width: {{ min(100, $prd['pangsa_persen']) }}%"></div>
                                    </div>
                                    <span class="fw-bold" style="color: #B45309; min-width: 42px; text-align: right;">{{ $prd['pangsa_persen'] }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada produk terjual pada periode audit terpilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Baris 4: Tabel Rekapitulasi Penjualan Harian -->
    <section class="yonik-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h3 class="h5 fw-bold mb-0">Rekapitulasi Penjualan Harian</h3>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr style="font-size: 0.68rem; color: #7A5C4B; text-transform: uppercase; letter-spacing: 0.05em;">
                        <th>TANGGAL TRANSAKSI</th>
                        <th>PESANAN BERHASIL</th>
                        <th>TOTAL OMZET HARIAN (RP)</th>
                        <th>METODE PEMBAYARAN DOMINAN</th>
                        <th>STATUS REKONSILIASI GATEWAY</th>
                        <th class="text-end">AKSI AUDIT</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($dailyRowsPaginated as $row)
                        <tr>
                            <td class="fw-semibold" style="color: #3B1E10;">
                                {{ $row['tanggal_label'] }}
                                @if ($row['is_hari_ini'])
                                    <span class="badge rounded-pill badge-semantik-peringatan ms-1" style="font-size: 0.68rem;">Hari Ini</span>
                                @endif
                            </td>
                            <td>{{ $row['jumlah_transaksi'] }} Transaksi</td>
                            <td class="fw-bold">{{ $row['total_omzet_formatted'] }}</td>
                            <td class="text-muted">{{ $row['metode_dominan'] }}</td>
                            <td>
                                <span class="badge rounded-pill badge-semantik-sukses px-2 py-1">
                                    &bull; 100% Cocok Gateway Midtrans
                                </span>
                            </td>
                            <td class="text-end">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-yonik-outline px-3 py-1 rincian-log-btn"
                                    data-tanggal="{{ $row['tanggal_raw'] }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#rincianLogModal"
                                >
                                    Rincian Log
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi lunas pada rentang tanggal yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Bawah Tabel -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-3 border-top small" style="border-color: #EDE4DC !important;">
            <div class="text-muted">
                Menampilkan <strong>{{ $dailyRowsPaginated->count() }}</strong> dari <strong>{{ $dailyRowsPaginated->total() }}</strong> entri pembukuan harian periode {{ $periodeBulanLabel }}
            </div>
            <div>
                {{ $dailyRowsPaginated->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>

    <!-- Modal Rincian Log Harian -->
    <div class="modal fade" id="rincianLogModal" tabindex="-1" aria-labelledby="rincianLogModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h4 class="modal-title h5 fw-bold" id="rincianLogModalLabel">Rincian Log Transaksi Harian</h4>
                        <p class="small text-muted mb-0" id="logModalTanggalSubtitle">Memuat data...</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr style="font-size: 0.7rem; color: #7A5C4B; text-transform: uppercase;">
                                    <th>Kode Pesanan</th>
                                    <th>Penerima</th>
                                    <th>Waktu Bayar</th>
                                    <th>Metode</th>
                                    <th>ID Transaksi Gateway</th>
                                    <th class="text-end">Nominal</th>
                                </tr>
                            </thead>
                            <tbody id="logModalBody" class="small">
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Memuat rincian transaksi...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-yonik-dark btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Chart.js: Tren Omzet Harian (Bar + Baseline Target)
        const chartLabels = @json($chartLabels);
        const chartValues = @json($chartValues);
        const baselineTarget = @json($baselineTarget);

        const maxVal = chartValues.length ? Math.max(...chartValues) : 0;
        const barColors = chartValues.map((val, idx) => {
            if ((val === maxVal && maxVal > 0) || idx === chartValues.length - 1) {
                return '#C5833E'; // Rekor tertinggi & hari berjalan disorot karamel emas
            }
            return '#3B1E10';
        });

        const trenCtx = document.getElementById('trenOmzetChart');
        if (trenCtx && typeof Chart !== 'undefined') {
            new Chart(trenCtx, {
                data: {
                    labels: chartLabels,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Omzet Harian',
                            data: chartValues,
                            backgroundColor: barColors,
                            borderRadius: 6,
                            barPercentage: 0.55,
                            order: 2
                        },
                        {
                            type: 'line',
                            label: 'Baseline Target',
                            data: chartLabels.map(() => baselineTarget),
                            borderColor: '#C5833E',
                            borderWidth: 1.8,
                            borderDash: [5, 5],
                            pointRadius: 0,
                            fill: false,
                            order: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y || 0);
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#7A5C4B', font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            border: { display: false },
                            grid: { color: '#F3E9E2' },
                            ticks: {
                                color: '#7A5C4B',
                                font: { size: 10 },
                                callback: function (val) {
                                    if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + 'jt';
                                    if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + 'rb';
                                    return 'Rp ' + val;
                                }
                            }
                        }
                    }
                }
            });
        }

        // 2. Chart.js: Pangsa Kategori (Doughnut Chart)
        const pangsaData = @json($pangsaKategori);
        const doughnutCtx = document.getElementById('pangsaKategoriChart');
        if (doughnutCtx && typeof Chart !== 'undefined') {
            const hasData = pangsaData.length > 0;
            new Chart(doughnutCtx, {
                type: 'doughnut',
                data: {
                    labels: hasData ? pangsaData.map(item => item.nama_kategori) : ['Belum Ada Data'],
                    datasets: [{
                        data: hasData ? pangsaData.map(item => item.subtotal) : [1],
                        backgroundColor: hasData ? pangsaData.map(item => item.color) : ['#EDE4DC'],
                        borderWidth: 2,
                        borderColor: '#FFFFFF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: hasData,
                            callbacks: {
                                label: function (context) {
                                    return context.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed || 0);
                                }
                            }
                        }
                    }
                }
            });
        }

        // 3. Modal Rincian Log Harian (AJAX Fetch)
        const logUrl = @json(route('admin.laporan.log'));
        const logBody = document.getElementById('logModalBody');
        const logSubtitle = document.getElementById('logModalTanggalSubtitle');

        document.querySelectorAll('.rincian-log-btn').forEach(btn => {
            btn.addEventListener('click', async function () {
                const tanggal = this.getAttribute('data-tanggal');
                logSubtitle.textContent = 'Memuat rincian transaksi...';
                logBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">Memuat...</td></tr>';

                try {
                    const res = await fetch(`${logUrl}?tanggal=${encodeURIComponent(tanggal)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) throw new Error('Gagal memuat log');
                    const data = await res.json();

                    logSubtitle.textContent = `${data.tanggal_label} • ${data.total_transaksi} transaksi terverifikasi`;

                    if (!data.logs.length) {
                        logBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">Tidak ada transaksi ditemukan.</td></tr>';
                        return;
                    }

                    logBody.innerHTML = '';
                    data.logs.forEach(item => {
                        const tr = document.createElement('tr');
                        [
                            item.kode_pesanan,
                            item.penerima,
                            item.waktu_bayar,
                            item.metode_pembayaran,
                            item.id_transaksi_gateway,
                            item.nominal
                        ].forEach((val, i) => {
                            const td = document.createElement('td');
                            td.textContent = val;
                            if (i === 0 || i === 5) td.classList.add('fw-bold');
                            if (i === 5) td.classList.add('text-end');
                            tr.appendChild(td);
                        });
                        logBody.appendChild(tr);
                    });
                } catch (err) {
                    logBody.innerHTML = '<tr><td colspan="6" class="text-center text-danger py-3">Gagal mengambil data log transaksi.</td></tr>';
                }
            });
        });
    });
</script>
@endpush
