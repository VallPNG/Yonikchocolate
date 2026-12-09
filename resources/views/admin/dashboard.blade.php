@extends('layouts.admin')

@section('title', 'Dashboard Utama Admin')
@section('page_title', 'Dashboard')

@push('styles')
<style>
    .kpi-card {
        padding: 1rem 1.05rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px -10px rgba(59, 30, 16, 0.14);
    }

    .kpi-label {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: #7A5C4B;
        text-transform: uppercase;
    }

    .kpi-icon-box {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background-color: #FAF6F2;
        border: 1px solid #EDE4DC;
        color: #8B4513;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .kpi-value {
        font-size: 1.45rem;
        font-weight: 800;
        color: #3B1E10;
        line-height: 1.2;
        word-break: break-word;
    }

    .kpi-subtext {
        font-size: 0.74rem;
        color: #7A5C4B;
    }

    .kpi-trend {
        font-size: 0.72rem;
        font-weight: 600;
        margin-top: 0.55rem;
    }

    .chart-tab-btn {
        border: 1px solid #EDE4DC;
        background-color: #FAF6F2;
        color: #7A5C4B;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.32rem 0.7rem;
        border-radius: 8px;
        transition: all 0.15s ease;
    }

    .chart-tab-btn.active,
    .chart-tab-btn:hover {
        background-color: #FFFFFF;
        color: #3B1E10;
        border-color: #C5833E;
        box-shadow: 0 2px 6px rgba(59, 30, 16, 0.08);
    }

    .stok-alert-box {
        background-color: #FEF2F2;
        border: 1px solid #FECACA;
        border-radius: 10px;
        padding: 0.75rem 0.9rem;
    }

    .stok-item-row {
        padding: 0.68rem 0.85rem;
        border: 1px solid #EDE4DC;
        border-radius: 10px;
        background-color: #FFFFFF;
    }

    .promo-subcard {
        background-color: #FAF6F2;
        border: 1px solid #EDE4DC;
        border-radius: 10px;
        padding: 0.85rem 0.95rem;
    }

    .table-yonik th {
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #7A5C4B;
        font-weight: 700;
        border-bottom-color: #EDE4DC;
        white-space: nowrap;
    }

    .table-yonik td {
        font-size: 0.82rem;
        vertical-align: middle;
        border-bottom-color: #F5EFEA;
    }
</style>
@endpush

@section('content')
    <!-- Baris Sapaan & Tombol Aksi -->
    <section class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-0">Selamat Datang kembali, {{ auth()->user()->nama_lengkap }}!</h2>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="m-0">
                <select name="periode" class="form-select form-select-sm btn-yonik-outline" onchange="this.form.submit()" aria-label="Filter Periode">
                    <option value="bulan_ini" {{ $periode === 'bulan_ini' ? 'selected' : '' }}>Bulan Ini - {{ now()->translatedFormat('M Y') }}</option>
                    <option value="bulan_lalu" {{ $periode === 'bulan_lalu' ? 'selected' : '' }}>Bulan Lalu - {{ now()->subMonth()->translatedFormat('M Y') }}</option>
                    <option value="semua" {{ $periode === 'semua' ? 'selected' : '' }}>Semua Periode</option>
                </select>
            </form>

            <a href="{{ route('admin.dashboard.export') }}" class="btn btn-sm btn-yonik-outline px-3 py-2 d-inline-flex align-items-center gap-1">
                <i class="bi bi-download"></i>
                <span>Unduh Ringkasan</span>
            </a>

            <a href="{{ route('admin.produk.create') }}" class="btn btn-sm btn-yonik-dark px-3 py-2 d-inline-flex align-items-center gap-1">
                <i class="bi bi-plus-square"></i>
                <span>+ Tambah Produk</span>
            </a>
        </div>
    </section>

    <!-- Baris 1: 6 Kartu Ringkasan Metrik Toko -->
    <section class="row g-3 mb-4">
        <!-- 1. Total Produk -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="yonik-card kpi-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-label">TOTAL PRODUK</span>
                        <span class="kpi-icon-box"><i class="bi bi-box-seam"></i></span>
                    </div>
                    <div class="kpi-value">{{ $totalProduk }}</div>
                    <div class="kpi-subtext mt-1">{{ $totalKategori }} Kategori aktif</div>
                </div>
                <div class="kpi-trend" style="color: #B45309;">
                    <i class="bi bi-plus-circle me-1"></i>+{{ $produkBaruBulanIni }} produk baru bln ini
                </div>
            </div>
        </div>

        <!-- 2. Total Pesanan -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="yonik-card kpi-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-label">TOTAL PESANAN</span>
                        <span class="kpi-icon-box"><i class="bi bi-receipt"></i></span>
                    </div>
                    <div class="kpi-value">{{ $totalPesanan }}</div>
                    <div class="kpi-subtext mt-1">{{ $labelPeriode }}</div>
                </div>
                <div class="kpi-trend" style="color: #2E6F40;">
                    <i class="bi bi-graph-up-arrow me-1"></i>{{ $persentasePesanan >= 0 ? '+' : '' }}{{ $persentasePesanan }}% vs bln lalu
                </div>
            </div>
        </div>

        <!-- 3. Menunggu Bayar -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="yonik-card kpi-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-label">MENUNGGU BAYAR</span>
                        <span class="kpi-icon-box"><i class="bi bi-hourglass-split"></i></span>
                    </div>
                    <div class="kpi-value">{{ $menungguBayar }}</div>
                    <div class="kpi-subtext mt-1">Batas 24 jam</div>
                </div>
                <div class="kpi-trend" style="color: #B45309;">
                    &bull; Webhook callback
                </div>
            </div>
        </div>

        <!-- 4. Siap Dikemas -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="yonik-card kpi-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-label">SIAP DIKEMAS</span>
                        <span class="kpi-icon-box"><i class="bi bi-box2-heart"></i></span>
                    </div>
                    <div class="kpi-value">{{ $siapDikemas }}</div>
                    <div class="kpi-subtext mt-1">Pembayaran verified</div>
                </div>
                <div class="kpi-trend" style="color: #7A5C4B;">
                    <i class="bi bi-clock me-1"></i>Prioritas pengiriman
                </div>
            </div>
        </div>

        <!-- 5. Total Penjualan -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="yonik-card kpi-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-label">TOTAL PENJUALAN</span>
                        <span class="kpi-icon-box"><i class="bi bi-cash-stack"></i></span>
                    </div>
                    <div class="kpi-value" style="font-size: 1.18rem;">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
                    <div class="kpi-subtext mt-1">{{ $jumlahTransaksiSukses }} transaksi sukses</div>
                </div>
                <div class="kpi-trend" style="color: #2E6F40;">
                    <i class="bi bi-arrow-up-right me-1"></i>+18.2% vs target
                </div>
            </div>
        </div>

        <!-- 6. Promosi Aktif -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="yonik-card kpi-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-label">PROMOSI AKTIF</span>
                        <span class="kpi-icon-box"><i class="bi bi-megaphone"></i></span>
                    </div>
                    <div class="kpi-value">{{ $promosiAktif }}</div>
                    <div class="kpi-subtext mt-1">{{ $jumlahProdukTerdiskon }} produk terdiskon</div>
                </div>
                <div class="kpi-trend" style="color: #B45309;">
                    <i class="bi bi-tag me-1"></i>Rentang {{ now()->translatedFormat('M Y') }}
                </div>
            </div>
        </div>
    </section>

    <!-- Baris 2: Grafik Penjualan Harian (8 Kolom) & Kondisi Stok Produk (4 Kolom) -->
    <section class="row g-3 mb-4">
        <!-- Kolom Kiri: Grafik Penjualan Harian -->
        <div class="col-xl-8">
            <div class="yonik-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h3 class="h5 fw-bold mb-0">Grafik Penjualan Harian</h3>
                            <span class="badge rounded-pill badge-semantik-sukses px-2 py-1" style="font-size: 0.72rem;">
                                Gateway Terverifikasi
                            </span>
                        </div>
                        <div class="d-flex gap-1" role="group" aria-label="Filter Rentang Grafik">
                            <button type="button" class="chart-tab-btn active" data-range="7hari">7 Hari Terakhir</button>
                            <button type="button" class="chart-tab-btn" data-range="30hari">30 Hari</button>
                            <button type="button" class="chart-tab-btn" data-range="bulanan">Per Bulan</button>
                        </div>
                    </div>
                    <p class="small text-muted mb-3">Data dihitung dari relasi PESANAN &amp; PEMBAYARAN dengan status 'berhasil'</p>

                    <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                        <span id="chartMaxScale">{{ $chartInitial['maxScaleFormatted'] }}</span>
                        <span id="chartHighestSummary" class="fw-semibold" style="color: #3B1E10;">{{ $chartInitial['highestSummary'] }}</span>
                    </div>

                    <div style="position: relative; height: 260px;">
                        <canvas id="yonikSalesChart"></canvas>
                    </div>
                </div>

                <!-- Footer Sub-Metrik Chart -->
                <div class="row g-3 pt-3 mt-3 border-top" style="border-color: #EDE4DC !important;">
                    <div class="col-sm-6">
                        <div class="kpi-label">RATA-RATA HARIAN</div>
                        <div class="fw-bold mt-1" id="chartAverageDaily">{{ $chartInitial['averageDailyFormatted'] }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="kpi-label">KONVERSI PEMBAYARAN</div>
                        <div class="fw-bold mt-1" style="color: #B45309;" id="chartConversionRate">{{ $chartInitial['conversionRate'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Kondisi Stok Produk -->
        <div class="col-xl-4">
            <div class="yonik-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h3 class="h5 fw-bold mb-0">Kondisi Stok Produk</h3>
                            <p class="small text-muted mb-0">Monitoring inventaris langsung</p>
                        </div>
                        <a href="{{ route('admin.produk.index') }}" class="small fw-semibold text-decoration-none" style="color: #B45309;">
                            Kelola Stok &rarr;
                        </a>
                    </div>

                    @if ($stokHabisCount > 0)
                        <div class="stok-alert-box mb-3">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-exclamation-circle-fill text-danger mt-1"></i>
                                <div class="small">
                                    <div class="fw-bold text-danger">{{ $stokHabisCount }} Produk Stok Habis (Stok = 0)</div>
                                    <div class="text-danger opacity-75" style="font-size: 0.76rem;">
                                        Produk ini tidak dapat dibeli pelanggan di katalog sebelum direstok.
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="d-flex flex-column gap-2">
                        @forelse ($produkPrioritas as $item)
                            <div class="stok-item-row d-flex justify-content-between align-items-center gap-2">
                                <div class="text-truncate">
                                    <div class="fw-semibold small text-truncate">{{ $item->nama_produk }}</div>
                                    <div class="text-muted" style="font-size: 0.73rem;">
                                        {{ $item->kategori?->nama_kategori ?? 'Umum' }} &bull; Sisa {{ $item->stok }} pcs
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    @if ($item->stok === 0)
                                        <span class="badge rounded-pill badge-semantik-bahaya px-2 py-1">Habis</span>
                                        <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-yonik-outline p-1 px-2" title="Restock Cepat">
                                            <i class="bi bi-cart-plus"></i>
                                        </a>
                                    @elseif ($item->stok <= 10)
                                        <span class="badge rounded-pill badge-semantik-peringatan px-2 py-1">Sisa {{ $item->stok }}</span>
                                    @else
                                        <span class="badge rounded-pill badge-semantik-sukses px-2 py-1">Aman ({{ $item->stok }})</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted small py-3">Belum ada data produk.</div>
                        @endforelse
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top small" style="border-color: #EDE4DC !important;">
                    <span class="text-muted">Kesehatan Stok Keseluruhan</span>
                    <span class="fw-bold" style="color: #2E6F40;">{{ $kesehatanStokPersen }}% Optimal</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Baris 3: Pesanan Terbaru (8 Kolom) & Promosi Berjalan (4 Kolom) -->
    <section class="row g-3">
        <!-- Kolom Kiri: Pesanan Terbaru -->
        <div class="col-xl-8">
            <div class="yonik-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h3 class="h5 fw-bold mb-0">Pesanan Terbaru</h3>
                            <p class="small text-muted mb-0">Integrasi tabel PESANAN, PELANGGAN &amp; PEMBAYARAN</p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm" style="width: 220px;">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" id="searchOrdersInput" class="form-control border-start-0 bg-light" placeholder="Cari kode / penerima...">
                            </div>
                            <a href="{{ route('admin.pesanan.index') }}" class="small fw-semibold text-decoration-none text-nowrap" style="color: #B45309;">
                                Lihat Semua &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-yonik mb-0" id="latestOrdersTable">
                            <thead>
                                <tr>
                                    <th>KODE PESANAN</th>
                                    <th>WAKTU</th>
                                    <th>PENERIMA</th>
                                    <th>TOTAL</th>
                                    <th>PEMBAYARAN</th>
                                    <th>STATUS PESANAN</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pesananTerbaru as $pesanan)
                                    @php
                                        $statusBayar = $pesanan->pembayaran?->status_pembayaran ?? 'menunggu';
                                        $bayarBadge = match ($statusBayar) {
                                            'berhasil' => ['class' => 'badge-semantik-sukses', 'label' => '• Berhasil'],
                                            'menunggu' => ['class' => 'badge-semantik-peringatan', 'label' => '• Menunggu'],
                                            default => ['class' => 'badge-semantik-bahaya', 'label' => '• Gagal / Exp'],
                                        };

                                        $statusPesananClass = match ($pesanan->status_pesanan) {
                                            'Selesai' => 'badge-semantik-sukses',
                                            'Diproses', 'Dikirim' => 'badge-semantik-peringatan',
                                            'Dibatalkan' => 'badge-semantik-bahaya',
                                            default => 'badge-semantik-cokelat',
                                        };
                                    @endphp
                                    <tr class="order-row">
                                        <td class="fw-bold">{{ $pesanan->kode_pesanan }}</td>
                                        <td class="text-muted small">
                                            {{ $pesanan->tanggal_pesanan?->translatedFormat('d M, H:i') }}
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $pesanan->nama_penerima }}</div>
                                            <div class="text-muted text-truncate" style="max-width: 170px; font-size: 0.72rem;">
                                                {{ $pesanan->alamat_pengiriman }}
                                            </div>
                                        </td>
                                        <td class="fw-bold text-nowrap">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge rounded-pill {{ $bayarBadge['class'] }} px-2 py-1">
                                                {{ $bayarBadge['label'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill {{ $statusPesananClass }} px-2 py-1">
                                                {{ $pesanan->status_pesanan }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-yonik-outline p-1 px-2 view-order-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#orderDetailModal"
                                                data-kode="{{ $pesanan->kode_pesanan }}"
                                                data-penerima="{{ $pesanan->nama_penerima }}"
                                                data-telepon="{{ $pesanan->no_telepon }}"
                                                data-alamat="{{ $pesanan->alamat_pengiriman }}"
                                                data-total="Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}"
                                                data-metode="{{ $pesanan->pembayaran?->metode_pembayaran ?? '-' }}"
                                                data-status-bayar="{{ ucfirst($statusBayar) }}"
                                                data-status-pesanan="{{ $pesanan->status_pesanan }}"
                                                aria-label="Lihat detail pesanan {{ $pesanan->kode_pesanan }}"
                                            >
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada pesanan terbaru.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-3 border-top small text-muted" style="border-color: #EDE4DC !important;">
                    <span>Menampilkan {{ $pesananTerbaru->count() }} dari {{ $totalPesananBulanIni }} pesanan bulan ini</span>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Promosi Berjalan -->
        <div class="col-xl-4">
            <div class="yonik-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h3 class="h5 fw-bold mb-0">Promosi Berjalan</h3>
                            <p class="small text-muted mb-0">Diskon &amp; Penawaran Aktif</p>
                        </div>
                        <a href="{{ route('admin.promosi.index') }}" class="small fw-semibold text-decoration-none" style="color: #B45309;">
                            Kelola &rarr;
                        </a>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse ($promosiBerjalan as $promo)
                            @php
                                $rentangTanggal = $promo->tanggal_mulai->translatedFormat('d M') . ' - ' . $promo->tanggal_selesai->translatedFormat('d M Y');
                                $nilaiLabel = $promo->jenis_diskon === 'persentase'
                                    ? 'Tipe: Persentase (' . number_format($promo->nilai_diskon, 0) . '%)'
                                    : 'Tipe: Nominal (Rp ' . number_format($promo->nilai_diskon, 0, ',', '.') . ')';
                            @endphp
                            <div class="promo-subcard">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <div class="fw-bold small" style="color: #3B1E10;">{{ $promo->judul_promosi }}</div>
                                    <span class="badge rounded-pill px-2 py-1 text-nowrap" style="background-color: #3B1E10; color: #FFFFFF; font-size: 0.65rem;">
                                        {{ $rentangTanggal }}
                                    </span>
                                </div>
                                <div class="small text-muted mb-2" style="font-size: 0.75rem;">
                                    <i class="bi bi-calendar-event me-1"></i>{{ $rentangTanggal }}
                                </div>
                                <div class="d-flex justify-content-between align-items-center small" style="font-size: 0.74rem;">
                                    <span class="text-muted">{{ $nilaiLabel }}</span>
                                    <span class="fw-semibold" style="color: #B45309;">{{ $promo->produk_count }} Produk Terhubung</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted small py-3">Belum ada promosi aktif.</div>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('admin.promosi.create') }}" class="btn btn-yonik-dark w-100 mt-3 py-2 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-plus-circle"></i>
                    <span>+ Buat Kampanye Promosi Baru</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Modal Detail Pesanan -->
    <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-labelledby="orderDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title h5 fw-bold" id="orderDetailModalLabel">Detail Pesanan <span id="modalKodePesanan"></span></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small">
                    <dl class="row mb-0 g-2">
                        <dt class="col-5 text-muted">Penerima</dt>
                        <dd class="col-7 fw-semibold" id="modalPenerima"></dd>
                        <dt class="col-5 text-muted">No. Telepon</dt>
                        <dd class="col-7" id="modalTelepon"></dd>
                        <dt class="col-5 text-muted">Alamat Pengiriman</dt>
                        <dd class="col-7" id="modalAlamat"></dd>
                        <dt class="col-5 text-muted">Metode Pembayaran</dt>
                        <dd class="col-7" id="modalMetode"></dd>
                        <dt class="col-5 text-muted">Status Pembayaran</dt>
                        <dd class="col-7 fw-semibold" id="modalStatusBayar"></dd>
                        <dt class="col-5 text-muted">Status Pesanan</dt>
                        <dd class="col-7 fw-semibold" id="modalStatusPesanan"></dd>
                        <dt class="col-5 text-muted">Total Pembayaran</dt>
                        <dd class="col-7 fw-bold fs-6" style="color: #3B1E10;" id="modalTotal"></dd>
                    </dl>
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
        // 1. Inisialisasi Chart.js Kombinasi Bar + Line
        const initialChartData = @json($chartInitial);
        const ctx = document.getElementById('yonikSalesChart');
        let salesChart = null;

        function buildBarColors(data) {
            return data.values.map((_, idx) => {
                if (idx === data.highestIndex && data.values[idx] > 0) {
                    return '#3B1E10'; // Hari tertinggi: Cokelat tua
                }
                if (idx === data.todayIndex) {
                    return '#C5833E'; // Hari berjalan: Karamel emas
                }
                return '#EFE2D3'; // Batang reguler: Krem hangat
            });
        }

        function buildXLabels(data) {
            return data.labels.map((label, idx) => [label, data.shortAmounts[idx]]);
        }

        function renderSalesChart(data) {
            if (!ctx || typeof Chart === 'undefined') return;

            const barColors = buildBarColors(data);
            const xLabels = buildXLabels(data);

            if (salesChart) {
                salesChart.data.labels = xLabels;
                salesChart.data.datasets[0].data = data.values;
                salesChart.data.datasets[0].backgroundColor = barColors;
                salesChart.data.datasets[1].data = data.values;
                salesChart.options.scales.y.suggestedMax = data.maxScale;
                salesChart.update();
            } else {
                salesChart = new Chart(ctx, {
                    data: {
                        labels: xLabels,
                        datasets: [
                            {
                                type: 'bar',
                                label: 'Omzet Penjualan',
                                data: data.values,
                                backgroundColor: barColors,
                                borderRadius: 8,
                                barPercentage: 0.55,
                                order: 2
                            },
                            {
                                type: 'line',
                                label: 'Tren Omzet',
                                data: data.values,
                                borderColor: '#B87A38',
                                backgroundColor: '#FFFFFF',
                                borderWidth: 2.5,
                                pointRadius: 4.5,
                                pointHoverRadius: 6,
                                pointBackgroundColor: '#FFFFFF',
                                pointBorderColor: '#B87A38',
                                pointBorderWidth: 2,
                                tension: 0.25,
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
                                        const val = context.parsed.y || 0;
                                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: '#7A5C4B',
                                    font: { size: 11, weight: '600' }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                suggestedMax: data.maxScale,
                                border: { display: false },
                                grid: { color: '#F3E9E2' },
                                ticks: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            document.getElementById('chartMaxScale').textContent = data.maxScaleFormatted;
            document.getElementById('chartHighestSummary').textContent = data.highestSummary;
            document.getElementById('chartAverageDaily').textContent = data.averageDailyFormatted;
            document.getElementById('chartConversionRate').textContent = data.conversionRate;
        }

        renderSalesChart(initialChartData);

        // 2. Handler Tab Rentang Waktu Grafik (7 Hari / 30 Hari / Per Bulan)
        document.querySelectorAll('.chart-tab-btn').forEach(btn => {
            btn.addEventListener('click', async function () {
                document.querySelectorAll('.chart-tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const range = this.getAttribute('data-range');
                try {
                    const response = await fetch(`{{ route('admin.dashboard.chart') }}?range=${encodeURIComponent(range)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (response.ok) {
                        const json = await response.json();
                        renderSalesChart(json);
                    }
                } catch (e) {
                    console.error('Gagal memuat data grafik:', e);
                }
            });
        });

        // 3. Pencarian Instan Tabel Pesanan Terbaru
        const searchInput = document.getElementById('searchOrdersInput');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                document.querySelectorAll('#latestOrdersTable tbody tr.order-row').forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(keyword) ? '' : 'none';
                });
            });
        }

        // 4. Modal Detail Pesanan
        const orderModal = document.getElementById('orderDetailModal');
        if (orderModal) {
            orderModal.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                if (!btn) return;
                document.getElementById('modalKodePesanan').textContent = btn.getAttribute('data-kode');
                document.getElementById('modalPenerima').textContent = btn.getAttribute('data-penerima');
                document.getElementById('modalTelepon').textContent = btn.getAttribute('data-telepon');
                document.getElementById('modalAlamat').textContent = btn.getAttribute('data-alamat');
                document.getElementById('modalMetode').textContent = btn.getAttribute('data-metode');
                document.getElementById('modalStatusBayar').textContent = btn.getAttribute('data-status-bayar');
                document.getElementById('modalStatusPesanan').textContent = btn.getAttribute('data-status-pesanan');
                document.getElementById('modalTotal').textContent = btn.getAttribute('data-total');
            });
        }
    });
</script>
@endpush
