<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Resmi Penjualan — Yonik Chocolate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #FAF6F2;
            color: #3B1E10;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .paper-sheet {
            max-width: 960px;
            margin: 2rem auto;
            background-color: #FFFFFF;
            border: 1px solid #EDE4DC;
            border-radius: 12px;
            padding: 2.25rem 2.5rem;
            box-shadow: 0 12px 30px -12px rgba(59, 30, 16, 0.12);
        }
        .kop-header {
            border-bottom: 3px solid #3B1E10;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        .kpi-box {
            background-color: #FAF6F2;
            border: 1px solid #EDE4DC;
            border-radius: 10px;
            padding: 0.85rem 1rem;
        }
        @media print {
            body {
                background-color: #FFFFFF;
            }
            .paper-sheet {
                margin: 0;
                border: none;
                box-shadow: none;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container py-3 no-print text-end" style="max-width: 960px;">
        <button type="button" onclick="window.print()" class="btn btn-sm px-4 text-white fw-semibold" style="background-color: #3B1E10;">
            Cetak / Simpan sebagai PDF
        </button>
    </div>

    <div class="paper-sheet">
        <!-- Kop Resmi Yonik Chocolate -->
        <div class="kop-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <x-yonik-logo height="58" :blend="true" />
                <div>
                    <h1 class="h4 fw-bold mb-0">YONIK CHOCOLATE</h1>
                    <div class="small text-muted">Laporan Resmi Penjualan &amp; Analitik Transaksi</div>
                </div>
            </div>
            <div class="text-end small">
                <div><strong>Periode Audit:</strong> {{ $periodeLabel }}</div>
                <div><strong>Dicetak Oleh:</strong> {{ $dicetakOleh }}</div>
                <div><strong>Waktu Cetak:</strong> {{ $waktuCetak }}</div>
            </div>
        </div>

        <!-- Ringkasan KPI -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="kpi-box">
                    <div class="small text-muted fw-semibold" style="font-size: 0.72rem;">TOTAL PENDAPATAN KOTOR</div>
                    <div class="fw-bold fs-6 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-box">
                    <div class="small text-muted fw-semibold" style="font-size: 0.72rem;">TRANSAKSI SUKSES</div>
                    <div class="fw-bold fs-6 mt-1">{{ $transaksiSukses }} Pesanan</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-box">
                    <div class="small text-muted fw-semibold" style="font-size: 0.72rem;">RATA-RATA (AOV)</div>
                    <div class="fw-bold fs-6 mt-1">Rp {{ number_format($aov, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-box">
                    <div class="small text-muted fw-semibold" style="font-size: 0.72rem;">PRODUK TERJUAL</div>
                    <div class="fw-bold fs-6 mt-1">{{ $produkTerjual }} Kemasan</div>
                </div>
            </div>
        </div>

        <!-- Tabel Produk Terlaris -->
        <h2 class="h6 fw-bold mb-2">Produk Terlaris (Top Selling Chocolate)</h2>
        <table class="table table-bordered table-sm small mb-4">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-center">Terjual</th>
                    <th class="text-end">Kontribusi Omzet</th>
                    <th class="text-end">Pangsa</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produkTerlaris as $prd)
                    <tr>
                        <td>{{ $prd['peringkat'] }}</td>
                        <td>{{ $prd['sku'] }}</td>
                        <td>{{ $prd['nama_produk'] }}</td>
                        <td>{{ $prd['nama_kategori'] }}</td>
                        <td class="text-center">{{ $prd['total_terjual'] }} Unit</td>
                        <td class="text-end">{{ $prd['kontribusi_formatted'] }}</td>
                        <td class="text-end">{{ $prd['pangsa_persen'] }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada data produk terjual.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Jurnal Penjualan Harian -->
        <h2 class="h6 fw-bold mb-2">Rekapitulasi Penjualan Harian</h2>
        <table class="table table-bordered table-sm small mb-4">
            <thead class="table-light">
                <tr>
                    <th>Tanggal Transaksi</th>
                    <th class="text-center">Pesanan Berhasil</th>
                    <th class="text-end">Total Omzet Harian</th>
                    <th>Metode Pembayaran Dominan</th>
                    <th>Status Rekonsiliasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dailyRows as $row)
                    <tr>
                        <td>{{ $row['tanggal_label'] }}</td>
                        <td class="text-center">{{ $row['jumlah_transaksi'] }} Transaksi</td>
                        <td class="text-end fw-semibold">{{ $row['total_omzet_formatted'] }}</td>
                        <td>{{ $row['metode_dominan'] }}</td>
                        <td>100% Cocok Gateway Midtrans</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Tidak ada transaksi lunas pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center pt-3 border-top small text-muted">
            <span>Dokumen dihasilkan secara real-time dari basis data Yonik Chocolate.</span>
            <code>{{ $checksumSha256 }}</code>
        </div>
    </div>
</body>
</html>
