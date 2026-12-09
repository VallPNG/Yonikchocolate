<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminKategoriController extends Controller
{
    /**
     * Menampilkan halaman Master Kategori Produk.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', 'sku_terbanyak');

        // 1. Hitung 4 KPI Kartu Ringkasan
        $totalKategoriAktif = Kategori::count();
        $totalVarianTerkait = Produk::count();

        $kategoriTerbanyak = Kategori::withCount('produk')
            ->orderByDesc('produk_count')
            ->orderBy('id_kategori')
            ->first();

        $kontribusiPersen = ($totalVarianTerkait > 0 && $kategoriTerbanyak)
            ? round(($kategoriTerbanyak->produk_count / $totalVarianTerkait) * 100, 1)
            : 0.0;

        $rataRataSku = $totalKategoriAktif > 0
            ? round($totalVarianTerkait / $totalKategoriAktif, 1)
            : 0.0;

        $kapasitasMaks = 12;
        $kapasitasPersen = min(100, (int) round(($totalKategoriAktif / $kapasitasMaks) * 100));
        $sisaSlot = max(0, $kapasitasMaks - $totalKategoriAktif);

        // 2. Hitung Auto-PK berikutnya (KAT-XX)
        $nextId = (int) (Kategori::max('id_kategori') ?? 0) + 1;
        $nextKodeKategori = 'KAT-' . str_pad((string) $nextId, 2, '0', STR_PAD_LEFT);

        // 3. Query Daftar Kategori (Pencarian, Pengurutan, Pagination 7 per halaman)
        $query = Kategori::withCount('produk');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_kategori', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");

                if (preg_match('/^kat-(\d+)$/i', $q, $matches)) {
                    $sub->orWhere('id_kategori', (int) $matches[1]);
                }
            });
        }

        match ($sort) {
            'sku_terdikit' => $query->orderBy('produk_count', 'asc')->orderBy('id_kategori', 'asc'),
            'terbaru' => $query->orderByDesc('id_kategori'),
            'abjad_az' => $query->orderBy('nama_kategori', 'asc'),
            default => $query->orderByDesc('produk_count')->orderBy('id_kategori', 'asc'),
        };

        $daftarKategori = $query->paginate(7)->withQueryString();

        return view('admin.kategori.index', [
            'daftarKategori' => $daftarKategori,
            'totalKategoriAktif' => $totalKategoriAktif,
            'kategoriTerbanyak' => $kategoriTerbanyak,
            'kontribusiPersen' => $kontribusiPersen,
            'totalVarianTerkait' => $totalVarianTerkait,
            'rataRataSku' => $rataRataSku,
            'kapasitasMaks' => $kapasitasMaks,
            'kapasitasPersen' => $kapasitasPersen,
            'sisaSlot' => $sisaSlot,
            'nextKodeKategori' => $nextKodeKategori,
            'searchQuery' => $q,
            'sortBy' => $sort,
        ]);
    }

    /**
     * Menyimpan kategori baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori,nama_kategori'],
                'deskripsi' => ['required', 'string', 'max:250'],
            ],
            [
                'nama_kategori.required' => 'Nama kategori wajib diisi.',
                'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
                'nama_kategori.unique' => 'Nama kategori sudah terdaftar. Gunakan nama lain.',
                'deskripsi.required' => 'Deskripsi kategori wajib diisi.',
                'deskripsi.max' => 'Deskripsi kategori maksimal 250 karakter.',
            ]
        );

        $kategori = Kategori::create([
            'nama_kategori' => $validated['nama_kategori'],
            'deskripsi' => $validated['deskripsi'],
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('status', "Kategori baru \"{$kategori->nama_kategori}\" ({$kategori->kode_kategori}) berhasil ditambahkan.");
    }

    /**
     * Memperbarui data kategori yang sudah ada.
     */
    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate(
            [
                'nama_kategori' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::unique('kategori', 'nama_kategori')->ignore($kategori->id_kategori, 'id_kategori'),
                ],
                'deskripsi' => ['required', 'string', 'max:250'],
            ],
            [
                'nama_kategori.required' => 'Nama kategori wajib diisi.',
                'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
                'nama_kategori.unique' => 'Nama kategori sudah digunakan oleh kategori lain.',
                'deskripsi.required' => 'Deskripsi kategori wajib diisi.',
                'deskripsi.max' => 'Deskripsi kategori maksimal 250 karakter.',
            ]
        );

        $kategori->update([
            'nama_kategori' => $validated['nama_kategori'],
            'deskripsi' => $validated['deskripsi'],
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('status', "Kategori \"{$kategori->nama_kategori}\" ({$kategori->kode_kategori}) berhasil diperbarui.");
    }

    /**
     * Menghapus kategori dengan perlindungan Integritas Relasi Basis Data (ERD Safeguard).
     */
    public function destroy(Kategori $kategori): RedirectResponse
    {
        $jumlahProduk = $kategori->produk()->count();

        if ($jumlahProduk > 0) {
            return redirect()
                ->route('admin.kategori.index')
                ->with(
                    'error',
                    "Penghapusan ditolak (ERD Safeguard): Kategori \"{$kategori->nama_kategori}\" ({$kategori->kode_kategori}) masih memiliki {$jumlahProduk} produk aktif. Pindahkan produk terkait terlebih dahulu."
                );
        }

        $nama = $kategori->nama_kategori;
        $kode = $kategori->kode_kategori;
        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('status', "Kategori \"{$nama}\" ({$kode}) berhasil dihapus dari master data.");
    }

    /**
     * Mengekspor daftar master kategori ke format CSV.
     */
    public function exportCsv(): StreamedResponse
    {
        $fileName = 'master-kategori-yonik-' . now()->format('Y-m-d') . '.csv';
        $daftarKategori = Kategori::withCount('produk')->orderBy('id_kategori')->get();

        return response()->streamDownload(function () use ($daftarKategori) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID Kategori',
                'Nama Kategori',
                'Deskripsi',
                'Jumlah SKU Terhubung',
            ]);

            foreach ($daftarKategori as $kat) {
                fputcsv($handle, [
                    $kat->kode_kategori,
                    $kat->nama_kategori,
                    $kat->deskripsi ?? '-',
                    $kat->produk_count,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
