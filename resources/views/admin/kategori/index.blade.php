@extends('layouts.admin')

@section('title', 'Kategori Produk')
@section('page_title', 'Kategori Produk')

@push('styles')
<style>
    .entity-banner {
        background: linear-gradient(135deg, #FBF4ED 0%, #F4E7DA 100%);
        border: 1px solid #E6D2C0;
        border-radius: 12px;
        padding: 1rem 1.25rem;
    }

    .entity-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background-color: #3B1E10;
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .kpi-kat-card {
        padding: 1.05rem 1.15rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .kpi-kat-label {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: #7A5C4B;
        text-transform: uppercase;
    }

    .kpi-kat-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background-color: #FAF6F2;
        border: 1px solid #EDE4DC;
        color: #8B4513;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.88rem;
        flex-shrink: 0;
    }

    .progress-yonik {
        height: 7px;
        background-color: #EFE2D3;
        border-radius: 999px;
        overflow: hidden;
    }

    .progress-yonik .progress-bar {
        background: linear-gradient(90deg, #8B4513 0%, #C5833E 100%);
        border-radius: 999px;
    }

    .kat-code-pill {
        display: inline-block;
        background-color: #FAF6F2;
        border: 1px solid #EDE4DC;
        color: #8B4513;
        font-weight: 700;
        font-size: 0.72rem;
        padding: 0.25rem 0.55rem;
        border-radius: 8px;
        white-space: nowrap;
    }

    .sku-pill {
        display: inline-block;
        background-color: #F7ECE2;
        color: #8B4513;
        font-weight: 700;
        font-size: 0.73rem;
        padding: 0.25rem 0.6rem;
        border-radius: 8px;
    }

    .erd-safeguard-box {
        background-color: #FDF6EC;
        border: 1px solid #F3DEC0;
        border-radius: 12px;
        padding: 0.95rem 1.15rem;
    }

    .btn-yonik-gold {
        background-color: #8B4513;
        border-color: #8B4513;
        color: #FFFFFF;
        font-weight: 600;
        border-radius: 0.65rem;
    }

    .btn-yonik-gold:hover {
        background-color: #3B1E10;
        border-color: #3B1E10;
        color: #FFFFFF;
    }
</style>
@endpush

@section('content')
    @php
        $adminUser = auth()->user();
        $adminKode = 'ADM-' . str_pad((string) ($adminUser?->id_pengguna ?? 1), 2, '0', STR_PAD_LEFT);
        $adminNama = $adminUser?->nama_lengkap ?? 'Administrator';
    @endphp

    <!-- Notifikasi Sukses / Peringatan ERD Safeguard / Error Validasi -->
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 small mb-3" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <div>{{ session('status') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 small mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill text-warning"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 small mb-3" role="alert">
            <div class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-1"></i>Terdapat kesalahan pada input kategori:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <!-- Baris Tombol Aksi Kategori Produk -->
    <section class="d-flex justify-content-end gap-2 mb-4">
        <button type="button" id="focusSearchBtn" class="btn btn-sm btn-yonik-outline px-3 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-search"></i>
            <span>Cari Kategori</span>
        </button>
        <button type="button" id="newKategoriBtn" class="btn btn-sm btn-yonik-dark px-3 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-circle"></i>
            <span>+ Tambah Kategori Baru</span>
        </button>
    </section>

    <!-- Baris 1: 4 Kartu Ringkasan Metrik Kategori -->
    <section class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="yonik-card kpi-kat-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-kat-label">TOTAL KATEGORI AKTIF</span>
                        <span class="kpi-kat-icon"><i class="bi bi-diagram-3"></i></span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="h2 fw-extrabold mb-0">{{ $totalKategoriAktif }}</span>
                        <span class="small text-muted">Kategori Terbit</span>
                    </div>
                </div>
                <div class="small fw-semibold mt-2" style="font-size: 0.74rem; color: #2E6F40;">
                    &bull; 100% aktif di katalog online
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="yonik-card kpi-kat-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-kat-label">KATEGORI TERBANYAK</span>
                        <span class="kpi-kat-icon"><i class="bi bi-award"></i></span>
                    </div>
                    <div class="fw-bold fs-6 text-truncate" style="color: #3B1E10;">
                        {{ $kategoriTerbanyak?->nama_kategori ?? 'Belum ada data' }}
                    </div>
                    <div class="fw-bold fs-5" style="color: #B45309;">
                        {{ $kategoriTerbanyak?->produk_count ?? 0 }} Varian
                    </div>
                </div>
                <div class="small text-muted mt-2" style="font-size: 0.74rem;">
                    <span class="fw-bold" style="color: #B45309;">{{ $kontribusiPersen }}%</span> kontribusi lini produk
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="yonik-card kpi-kat-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-kat-label">TOTAL VARIAN TERKAIT</span>
                        <span class="kpi-kat-icon"><i class="bi bi-box-seam"></i></span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="h2 fw-extrabold mb-0">{{ $totalVarianTerkait }}</span>
                        <span class="small text-muted">SKU Aktif</span>
                    </div>
                </div>
                <div class="small text-muted mt-2" style="font-size: 0.74rem;">
                    Rata-rata {{ $rataRataSku }} SKU/Kategori <i class="bi bi-graph-up-arrow text-warning ms-1"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="yonik-card kpi-kat-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="kpi-kat-label">KAPASITAS TAKSONOMI</span>
                        <span class="kpi-kat-icon"><i class="bi bi-pie-chart"></i></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-baseline mb-2">
                        <span class="fw-bold fs-5">{{ $totalKategoriAktif }} dari {{ $kapasitasMaks }} Slot</span>
                        <span class="small fw-bold" style="color: #B45309;">{{ $kapasitasPersen }}%</span>
                    </div>
                    <div class="progress-yonik">
                        <div class="progress-bar" role="progressbar" style="width: {{ $kapasitasPersen }}%" aria-valuenow="{{ $kapasitasPersen }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                <div class="small text-muted mt-2" style="font-size: 0.74rem;">
                    Tersedia {{ $sisaSlot }} slot tier rekomendasi
                </div>
            </div>
        </div>
    </section>

    <!-- Baris 2: Area Utama Dua Kolom -->
    <section class="row g-3">
        <!-- Kolom Kiri: Form Tambah / Edit Kategori (Hanya id_kategori, nama_kategori, deskripsi) -->
        <div class="col-xl-4">
            <div class="yonik-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3 pb-2 border-bottom" style="border-color: #EDE4DC !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="kpi-kat-icon" style="background-color: #8B4513; color: #FFFFFF; border-color: #8B4513;">
                            <i class="bi bi-pencil-square"></i>
                        </span>
                        <div>
                            <h3 class="h6 fw-bold mb-0" id="formTitle">Tambah Kategori</h3>
                        </div>
                    </div>
                    <button type="button" id="resetFormBtn" class="btn btn-sm btn-yonik-outline p-1 px-2" title="Reset Form">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                </div>

                <form id="kategoriForm" action="{{ route('admin.kategori.store') }}" method="POST" novalidate>
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <!-- ID Kategori -->
                    <div class="mb-3">
                        <label for="kodeKategoriDisplay" class="form-label small fw-semibold">
                            ID Kategori
                        </label>
                        <div class="input-group input-group-sm">
                            <input
                                type="text"
                                id="kodeKategoriDisplay"
                                class="form-control bg-light fw-bold"
                                value="{{ $nextKodeKategori }}"
                                data-next-kode="{{ $nextKodeKategori }}"
                                readonly
                            >
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                        </div>
                        <div class="form-text" style="font-size: 0.71rem;">Dibuat otomatis oleh database</div>
                    </div>

                    <!-- Nama Kategori -->
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label small fw-semibold">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control form-control-sm @error('nama_kategori') is-invalid @enderror"
                            id="nama_kategori"
                            name="nama_kategori"
                            value="{{ old('nama_kategori') }}"
                            placeholder="Misalnya: Coklat Batang, Praline, atau Hampers"
                            maxlength="100"
                            required
                        >
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label for="deskripsi" class="form-label small fw-semibold">
                            Deskripsi <span class="text-danger">*</span>
                        </label>
                        <textarea
                            class="form-control form-control-sm @error('deskripsi') is-invalid @enderror"
                            id="deskripsi"
                            name="deskripsi"
                            rows="4"
                            maxlength="250"
                            placeholder="Penjelasan singkat kategori produk cokelat..."
                            required
                        >{{ old('deskripsi') }}</textarea>
                        <div class="d-flex justify-content-between align-items-center mt-1" style="font-size: 0.71rem;">
                            <span class="text-muted">Maksimal 250 karakter.</span>
                            <span id="charCounter" class="fw-semibold" style="color: #8B4513;">0/250 karakter</span>
                        </div>
                    </div>

                    <!-- Tombol Aksi Form -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-yonik-gold flex-grow-1 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-floppy"></i>
                            <span id="submitBtnText">Simpan Kategori</span>
                        </button>
                        <button type="button" id="cancelFormBtn" class="btn btn-sm btn-yonik-outline px-3 py-2">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Tabel Daftar Kategori & ERD Safeguard -->
        <div class="col-xl-8 d-flex flex-column gap-3">
            <div class="yonik-card p-3 p-md-4">
                <!-- Toolbar Pencarian & Pengurutan -->
                <form method="GET" action="{{ route('admin.kategori.index') }}" id="filterForm" class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="input-group input-group-sm" style="max-width: 310px;">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input
                            type="text"
                            id="searchKategoriInput"
                            name="q"
                            value="{{ $searchQuery }}"
                            class="form-control border-start-0 bg-light"
                            placeholder="Cari nama kategori, ID, atau kata kunci..."
                        >
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="small text-muted">Urutan:</span>
                        <select name="sort" id="sortSelect" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                            <option value="sku_terbanyak" {{ $sortBy === 'sku_terbanyak' ? 'selected' : '' }}>SKU Terbanyak</option>
                            <option value="sku_terdikit" {{ $sortBy === 'sku_terdikit' ? 'selected' : '' }}>SKU Terdikit</option>
                            <option value="terbaru" {{ $sortBy === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="abjad_az" {{ $sortBy === 'abjad_az' ? 'selected' : '' }}>Abjad (A-Z)</option>
                        </select>

                        <a
                            href="{{ route('admin.kategori.index', ['q' => $searchQuery, 'sort' => 'abjad_az']) }}"
                            class="btn btn-sm {{ $sortBy === 'abjad_az' ? 'btn-yonik-dark' : 'btn-yonik-outline' }}"
                        >
                            Abjad (A-Z)
                        </a>

                        <a href="{{ route('admin.kategori.export') }}" class="btn btn-sm btn-yonik-outline" title="Ekspor CSV Master Kategori">
                            <i class="bi bi-download"></i>
                        </a>
                    </div>
                </form>

                <!-- Tabel Daftar Kategori -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="kategoriTable">
                        <thead>
                            <tr style="font-size: 0.68rem; color: #7A5C4B; text-transform: uppercase; letter-spacing: 0.05em;">
                                <th>ID KAT</th>
                                <th>NAMA KATEGORI</th>
                                <th>DESKRIPSI</th>
                                <th class="text-center">RELASI SKU (1:N)</th>
                                <th class="text-end">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse ($daftarKategori as $kat)
                                <tr class="kategori-row">
                                    <td>
                                        <span class="kat-code-pill">{{ $kat->kode_kategori }}</span>
                                    </td>
                                    <td class="fw-bold" style="color: #3B1E10;">
                                        {{ $kat->nama_kategori }}
                                    </td>
                                    <td class="text-muted" style="max-width: 280px;">
                                        <div class="text-truncate" title="{{ $kat->deskripsi }}">
                                            {{ $kat->deskripsi ?: '-' }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="sku-pill">{{ $kat->produk_count }} Produk Aktif</span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-yonik-outline p-1 px-2 edit-kategori-btn"
                                            data-kode="{{ $kat->kode_kategori }}"
                                            data-nama="{{ $kat->nama_kategori }}"
                                            data-deskripsi="{{ $kat->deskripsi ?? '' }}"
                                            data-update-url="{{ route('admin.kategori.update', $kat) }}"
                                            title="Edit Kategori"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <form
                                            action="{{ route('admin.kategori.destroy', $kat) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Hapus kategori {{ addslashes($kat->nama_kategori) }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2" title="Hapus Kategori">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Tidak ada kategori yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Bawah Tabel -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-3 border-top small" style="border-color: #EDE4DC !important;">
                    <div class="text-muted">
                        Menampilkan <strong>{{ $daftarKategori->firstItem() ?? 0 }}&ndash;{{ $daftarKategori->lastItem() ?? 0 }}</strong> dari total <strong>{{ $daftarKategori->total() }}</strong> kategori terdaftar
                    </div>
                    <div>
                        {{ $daftarKategori->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('kategoriForm');
        const formMethod = document.getElementById('formMethod');
        const formTitle = document.getElementById('formTitle');
        const submitBtnText = document.getElementById('submitBtnText');
        const kodeDisplay = document.getElementById('kodeKategoriDisplay');
        const namaInput = document.getElementById('nama_kategori');
        const deskripsiInput = document.getElementById('deskripsi');
        const charCounter = document.getElementById('charCounter');
        const searchInput = document.getElementById('searchKategoriInput');

        const storeUrl = @json(route('admin.kategori.store'));

        function updateCharCounter() {
            if (!deskripsiInput || !charCounter) return;
            charCounter.textContent = `${deskripsiInput.value.length}/250 karakter`;
        }

        function resetToAddMode() {
            form.action = storeUrl;
            formMethod.value = 'POST';
            formTitle.textContent = 'Tambah Kategori';
            submitBtnText.textContent = 'Simpan Kategori';
            kodeDisplay.value = kodeDisplay.getAttribute('data-next-kode');
            namaInput.value = '';
            deskripsiInput.value = '';
            updateCharCounter();
        }

        updateCharCounter();
        if (deskripsiInput) {
            deskripsiInput.addEventListener('input', updateCharCounter);
        }

        ['resetFormBtn', 'cancelFormBtn', 'newKategoriBtn'].forEach(id => {
            const btn = document.getElementById(id);
            if (btn) {
                btn.addEventListener('click', function () {
                    resetToAddMode();
                    if (id === 'newKategoriBtn') {
                        namaInput.focus();
                    }
                });
            }
        });

        const focusSearchBtn = document.getElementById('focusSearchBtn');
        if (focusSearchBtn && searchInput) {
            focusSearchBtn.addEventListener('click', function () {
                searchInput.focus();
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                document.querySelectorAll('#kategoriTable tbody tr.kategori-row').forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(keyword) ? '' : 'none';
                });
            });
        }

        document.querySelectorAll('.edit-kategori-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                form.action = this.getAttribute('data-update-url');
                formMethod.value = 'PUT';
                formTitle.textContent = 'Edit Kategori';
                submitBtnText.textContent = 'Perbarui Kategori';

                kodeDisplay.value = this.getAttribute('data-kode');
                namaInput.value = this.getAttribute('data-nama');
                deskripsiInput.value = this.getAttribute('data-deskripsi');

                updateCharCounter();
                namaInput.focus();
                form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        });
    });
</script>
@endpush
