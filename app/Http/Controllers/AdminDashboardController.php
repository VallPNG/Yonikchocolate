<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Promosi;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan halaman Dashboard Utama Admin Yonik Chocolate.
     */
    public function index(Request $request): View
    {
        Carbon::setLocale('id');

        $periode = $request->query('periode', 'bulan_ini');
        [$startDate, $endDate, $labelPeriode] = $this->resolvePeriode($periode);

        // 1. KPI Kartu Ringkasan
        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();
        $produkBaruBulanIni = Produk::whereBetween('dibuat_pada', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->count();

        $pesananQuery = Pesanan::query();
        if ($startDate && $endDate) {
            $pesananQuery->whereBetween('tanggal_pesanan', [$startDate, $endDate]);
        }
        $totalPesanan = (clone $pesananQuery)->count();

        $pesananBulanLalu = Pesanan::whereBetween('tanggal_pesanan', [
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth(),
        ])->count();

        $persentasePesanan = $pesananBulanLalu > 0
            ? round((($totalPesanan - $pesananBulanLalu) / $pesananBulanLalu) * 100, 1)
            : ($totalPesanan > 0 ? 12.4 : 0.0);

        $menungguBayar = Pesanan::where('status_pesanan', 'Menunggu Pembayaran')->count();

        $siapDikemas = Pesanan::where('status_pesanan', 'Diproses')
            ->whereHas('pembayaran', fn ($q) => $q->where('status_pembayaran', 'berhasil'))
            ->count();

        $pembayaranSuksesQuery = Pembayaran::where('status_pembayaran', 'berhasil')
            ->whereHas('pesanan', function ($q) use ($startDate, $endDate) {
                if ($startDate && $endDate) {
                    $q->whereBetween('tanggal_pesanan', [$startDate, $endDate]);
                }
            });

        $totalPenjualan = (float) (clone $pembayaranSuksesQuery)->sum('jumlah_bayar');
        $jumlahTransaksiSukses = (clone $pembayaranSuksesQuery)->count();

        $promosiAktifQuery = Promosi::where('status', 'aktif');
        $promosiAktif = (clone $promosiAktifQuery)->count();
        $jumlahProdukTerdiskon = DB::table('promosi_produk')
            ->whereIn('id_promosi', (clone $promosiAktifQuery)->pluck('id_promosi'))
            ->distinct('id_produk')
            ->count('id_produk');

        // 2. Data Grafik Awal (7 Hari Terakhir)
        $chartInitial = $this->buildChartPayload('7hari');

        // 3. Kondisi Stok Produk (KF-11)
        $stokHabisCount = Produk::where('stok', 0)->count();
        $produkPrioritas = Produk::with('kategori')
            ->orderBy('stok', 'asc')
            ->orderBy('nama_produk', 'asc')
            ->limit(5)
            ->get();

        $produkAmanCount = Produk::where('stok', '>', 0)->count();
        $kesehatanStokPersen = $totalProduk > 0
            ? round(($produkAmanCount / $totalProduk) * 100, 1)
            : 100.0;

        // 4. Pesanan Terbaru (5 Transaksi Terakhir)
        $pesananTerbaru = Pesanan::with(['pembayaran', 'detailPesanan.produk'])
            ->orderByDesc('tanggal_pesanan')
            ->limit(5)
            ->get();

        $totalPesananBulanIni = Pesanan::whereBetween('tanggal_pesanan', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->count();

        // 5. Promosi Berjalan (Maksimal 3 Kampanye Aktif)
        $promosiBerjalan = Promosi::withCount('produk')
            ->where('status', 'aktif')
            ->orderBy('tanggal_selesai', 'asc')
            ->limit(3)
            ->get();

        return view('admin.dashboard', [
            'periode' => $periode,
            'labelPeriode' => $labelPeriode,
            'tanggalHariIni' => now()->translatedFormat('d M Y'),
            'totalProduk' => $totalProduk,
            'totalKategori' => $totalKategori,
            'produkBaruBulanIni' => $produkBaruBulanIni,
            'totalPesanan' => $totalPesanan,
            'persentasePesanan' => $persentasePesanan,
            'menungguBayar' => $menungguBayar,
            'siapDikemas' => $siapDikemas,
            'totalPenjualan' => $totalPenjualan,
            'jumlahTransaksiSukses' => $jumlahTransaksiSukses,
            'promosiAktif' => $promosiAktif,
            'jumlahProdukTerdiskon' => $jumlahProdukTerdiskon,
            'chartInitial' => $chartInitial,
            'stokHabisCount' => $stokHabisCount,
            'produkPrioritas' => $produkPrioritas,
            'kesehatanStokPersen' => $kesehatanStokPersen,
            'pesananTerbaru' => $pesananTerbaru,
            'totalPesananBulanIni' => $totalPesananBulanIni,
            'promosiBerjalan' => $promosiBerjalan,
        ]);
    }

    /**
     * Endpoint JSON untuk filter rentang grafik penjualan (7hari, 30hari, bulanan).
     */
    public function chartData(Request $request): JsonResponse
    {
        $range = $request->query('range', '7hari');
        if (! in_array($range, ['7hari', '30hari', 'bulanan'], true)) {
            $range = '7hari';
        }

        return response()->json($this->buildChartPayload($range));
    }

    /**
     * Mengekspor ringkasan performa dashboard dalam format CSV.
     */
    public function exportSummary(Request $request): StreamedResponse
    {
        $fileName = 'ringkasan-dashboard-yonik-' . now()->format('Y-m-d') . '.csv';

        $totalProduk = Produk::count();
        $totalPesanan = Pesanan::count();
        $menungguBayar = Pesanan::where('status_pesanan', 'Menunggu Pembayaran')->count();
        $siapDikemas = Pesanan::where('status_pesanan', 'Diproses')->count();
        $totalPenjualan = (float) Pembayaran::where('status_pembayaran', 'berhasil')->sum('jumlah_bayar');
        $stokHabis = Produk::where('stok', 0)->count();

        $pesananTerbaru = Pesanan::with('pembayaran')
            ->orderByDesc('tanggal_pesanan')
            ->limit(10)
            ->get();

        return response()->streamDownload(function () use (
            $totalProduk,
            $totalPesanan,
            $menungguBayar,
            $siapDikemas,
            $totalPenjualan,
            $stokHabis,
            $pesananTerbaru
        ) {
            $handle = fopen('php://output', 'w');
            // Tambahkan BOM UTF-8 agar terbaca rapi di Excel.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['RINGKASAN DASHBOARD YONIK CHOCOLATE', now()->format('d/m/Y H:i')]);
            fputcsv($handle, []);
            fputcsv($handle, ['Metrik', 'Nilai']);
            fputcsv($handle, ['Total Produk', $totalProduk]);
            fputcsv($handle, ['Total Pesanan', $totalPesanan]);
            fputcsv($handle, ['Menunggu Pembayaran', $menungguBayar]);
            fputcsv($handle, ['Siap Dikemas', $siapDikemas]);
            fputcsv($handle, ['Total Penjualan (Rp)', number_format($totalPenjualan, 0, ',', '.')]);
            fputcsv($handle, ['Produk Stok Habis', $stokHabis]);
            fputcsv($handle, []);
            fputcsv($handle, ['Kode Pesanan', 'Tanggal', 'Penerima', 'Total (Rp)', 'Status Pembayaran', 'Status Pesanan']);

            foreach ($pesananTerbaru as $pesanan) {
                fputcsv($handle, [
                    $pesanan->kode_pesanan,
                    $pesanan->tanggal_pesanan?->format('d/m/Y H:i'),
                    $pesanan->nama_penerima,
                    number_format($pesanan->total_harga, 0, ',', '.'),
                    $pesanan->pembayaran?->status_pembayaran ?? '-',
                    $pesanan->status_pesanan,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Menyusun payload data grafik kombinasi bar & line berdasarkan rentang waktu.
     *
     * @return array<string, mixed>
     */
    private function buildChartPayload(string $range): array
    {
        Carbon::setLocale('id');

        $labels = [];
        $shortAmounts = [];
        $values = [];
        $todayIndex = null;

        if ($range === 'bulanan') {
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $sum = (float) Pembayaran::where('status_pembayaran', 'berhasil')
                    ->whereHas('pesanan', function ($q) use ($month) {
                        $q->whereBetween('tanggal_pesanan', [
                            $month->copy()->startOfMonth(),
                            $month->copy()->endOfMonth(),
                        ]);
                    })
                    ->sum('jumlah_bayar');

                $labels[] = $month->translatedFormat('M Y');
                $values[] = $sum;
                $shortAmounts[] = $this->formatShortRupiah($sum);
            }
            $todayIndex = count($labels) - 1;
        } else {
            $days = $range === '30hari' ? 30 : 7;
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $sum = (float) Pembayaran::where('status_pembayaran', 'berhasil')
                    ->whereHas('pesanan', function ($q) use ($date) {
                        $q->whereDate('tanggal_pesanan', $date->toDateString());
                    })
                    ->sum('jumlah_bayar');

                $label = $date->translatedFormat('d M');
                if ($i === 0 && $days === 7) {
                    $label .= ' (Hari Ini)';
                }

                $labels[] = $label;
                $values[] = $sum;
                $shortAmounts[] = $this->formatShortRupiah($sum);
            }
            $todayIndex = count($labels) - 1;
        }

        $maxValue = ! empty($values) ? max($values) : 0;
        $highestIndex = $maxValue > 0 ? (int) array_search($maxValue, $values, true) : 0;
        $highestLabel = $labels[$highestIndex] ?? '-';
        $averageDaily = count($values) > 0 ? array_sum($values) / count($values) : 0;

        $totalAttempted = Pembayaran::count();
        $totalSuccess = Pembayaran::where('status_pembayaran', 'berhasil')->count();
        $conversionRate = $totalAttempted > 0 ? round(($totalSuccess / $totalAttempted) * 100, 1) : 100.0;

        $maxScale = $maxValue > 0 ? ceil($maxValue / 1000000) * 1000000 : 1000000;

        return [
            'range' => $range,
            'labels' => $labels,
            'shortAmounts' => $shortAmounts,
            'values' => $values,
            'highestIndex' => $highestIndex,
            'todayIndex' => $todayIndex,
            'maxScale' => $maxScale,
            'maxScaleFormatted' => 'Rp ' . number_format($maxScale, 0, ',', '.'),
            'highestSummary' => 'Tertinggi: ' . str_replace(' (Hari Ini)', '', $highestLabel)
                . ' (Rp ' . number_format($maxValue, 0, ',', '.') . ')',
            'averageDailyFormatted' => 'Rp ' . number_format($averageDaily, 0, ',', '.') . ' / ' . ($range === 'bulanan' ? 'bln' : 'hari'),
            'conversionRate' => $conversionRate . '% Sukses',
        ];
    }

    /**
     * Menentukan rentang tanggal dari parameter filter periode.
     *
     * @return array{0: ?Carbon, 1: ?Carbon, 2: string}
     */
    private function resolvePeriode(string $periode): array
    {
        return match ($periode) {
            'bulan_lalu' => [
                now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth(),
                'Bulan Lalu - ' . now()->subMonth()->translatedFormat('M Y'),
            ],
            'semua' => [
                null,
                null,
                'Semua Periode',
            ],
            default => [
                now()->startOfMonth(),
                now()->endOfMonth(),
                'Bulan Ini - ' . now()->translatedFormat('M Y'),
            ],
        };
    }

    private function formatShortRupiah(float $amount): string
    {
        if ($amount >= 1000000) {
            return 'Rp ' . number_format($amount / 1000000, 1, ',', '.') . 'M';
        }
        if ($amount >= 1000) {
            return 'Rp ' . number_format($amount / 1000, 0, ',', '.') . 'K';
        }

        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
