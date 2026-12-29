@extends('layouts.app')

@section('title', 'Katalog Farmasi')

@section('content')
<style>
    .farmasi .category-tabs,
    .farmasi .filter-bar,
    .farmasi .pagination {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
    }

    .farmasi .category-tab,
    .farmasi .page-btn {
        border: 0;
        border-radius: 50rem;
        padding: 6px 14px;
        font-size: .8rem;
        background: #f8f9fa;
        color: #6c757d;
    }

    .farmasi .category-tab.active,
    .farmasi .page-btn.active {
        background: #19B878;
        color: #fff;
    }

    .farmasi .integration-note {
        font-size: .75rem;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .farmasi input,
    .farmasi select,
    .farmasi textarea,
    .farmasi .btn-reset {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: .82rem;
        background: #fff;
    }

    .farmasi .filter-bar input {
        flex: 1 1 220px;
    }

    .farmasi .table-container {
        overflow-x: auto;
    }

    .farmasi table {
        width: 100%;
        font-size: .82rem;
    }

    .farmasi th {
        background: #F8FAFC;
        color: #64748B;
        font-size: .7rem;
        text-transform: uppercase;
        padding: 12px 8px;
    }

    .farmasi td {
        padding: 12px 8px;
        border-bottom: 1px solid #eef2f7;
    }

    .farmasi .row-warn td {
        background: #fefff3;
    }

    .farmasi .row-danger td {
        background: #fff9f9;
    }

    .farmasi .medicine-name,
    .farmasi .sku,
    .farmasi .stock-value {
        font-weight: 700;
    }

    .farmasi .medicine-sub {
        display: block;
        font-weight: 400;
        font-size: .73rem;
        color: #64748B;
    }

    .farmasi .medicine-tag,
    .farmasi .rak-badge,
    .farmasi .badge-k {
        display: inline-block;
        border-radius: 6px;
        padding: 3px 8px;
        font-size: .7rem;
        background: #EFF6FF;
    }

    .farmasi .badge-k,
    .farmasi .exp-soon,
    .farmasi .stock-low {
        color: #DC2626;
    }

    .farmasi .action-buttons {
        display: flex;
        gap: 4px;
    }

    .farmasi .action-buttons form {
        margin: 0;
    }

    .farmasi .btn-edit,
    .farmasi .btn-hapus {
        border: 0;
        border-radius: 6px;
        padding: 5px 10px;
        background: #f8f9fa;
        color: #0d6efd;
    }

    .farmasi .btn-hapus {
        color: #dc3545;
    }

    .farmasi .table-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 8px;
        padding-top: 12px;
        font-size: .8rem;
    }

    .farmasi .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(280px,1fr));
        gap: 16px;
    }

    .farmasi .info-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        font-size: .82rem;
    }

    .farmasi .info-card h3 {
        font-size: 1rem;
    }

    .farmasi .temperature-row {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        padding: 6px 0;
    }

    .farmasi .form-row {
        display: grid;
        grid-auto-flow: column;
        grid-auto-columns: 1fr;
        gap: 12px;
    }

    .farmasi .form-group {
        margin-bottom: 10px;
    }

    .farmasi .form-group label {
        display: block;
        font-size: .8rem;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .farmasi .form-group input,
    .farmasi .form-group select,
    .farmasi .form-group textarea {
        width: 100%;
    }
</style>
@php
    $batasHari = now()->addDays(60);

    $menipis = $obat->filter(fn ($o) =>
        ($o->batas_min ?? 0) > 0 && $o->stok < $o->batas_min
    );

    $sudahExp = $obat->filter(fn ($o) =>
        $o->kedaluwarsa &&
        \Carbon\Carbon::parse($o->kedaluwarsa)->isPast()
    );

    $hampirExp = $obat->filter(fn ($o) =>
        $o->kedaluwarsa &&
        \Carbon\Carbon::parse($o->kedaluwarsa)->isFuture() &&
        \Carbon\Carbon::parse($o->kedaluwarsa)->lte($batasHari)
    );

    $terdekat = $hampirExp
        ->map(fn ($o) => \Carbon\Carbon::parse($o->kedaluwarsa))
        ->sort()
        ->first();

    $jumlahNotif = $menipis->count() + $hampirExp->count() + $sudahExp->count();

    $grupSediaan = [
        'Tablet & Kapsul' => ['tablet', 'kapsul', 'tablet salut selaput'],
        'Sirup & Suspensi' => ['sirup', 'suspensi', 'sirup / suspensi'],
        'Injeksi & Ampul' => ['injeksi', 'ampul', 'injeksi / inhalasi'],
        'Salep & Topikal' => ['salep', 'krim', 'gel', 'topikal'],
    ];

    $cariGrup = function ($sediaan) use ($grupSediaan) {
        $s = strtolower(trim($sediaan ?? ''));

        foreach ($grupSediaan as $nama => $daftar) {
            if (in_array($s, $daftar)) {
                return $nama;
            }
        }

        return 'Lainnya';
    };
@endphp

<div class="farmasi">
    @if (session('success'))
        <div style="padding:12px 16px;margin-bottom:15px;background:#dcfce7;color:#166534;border-radius:8px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="padding:12px 16px;margin-bottom:15px;background:#fee2e2;color:#991b1b;border-radius:8px;">
            <strong>Data belum berhasil disimpan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div style="max-width:620px;">
            <h4 class="fw-bold mb-1">Katalog Farmasi & Stok Obat</h4>
            <p class="text-muted small mb-0">Manajemen Master Data Obat, Kategori, Sediaan, Pabrikan Farmasi, dan Resep Poliklinik</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-white-outline" onclick="eksporStok()"><i class="bi bi-download me-1"></i> Ekspor Laporan Stok (.csv)</button>
            <button type="button" class="btn btn-white-outline" onclick="bukaModalResep()"><i class="bi bi-receipt me-1"></i> Buat Resep Masuk</button>
            <button type="button" class="btn btn-emerald" onclick="bukaModal()"><i class="bi bi-plus-circle me-1"></i> Tambah Obat Baru</button>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small mb-1">Total Katalog Obat</div>
                        <h4 class="fw-bold mb-0">
                            {{ $obat->count() }} <span class="fs-6 fw-normal text-muted">Item</span>
                        </h4>
                    </div>
                    <div class="kpi-icon-box" style="background:#EFF6FF;color:#3B82F6;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
                <div class="d-flex justify-content-between pt-2 border-top" style="font-size:.75rem;">
                    <span class="fw-semibold">{{ $obat->pluck('kategori_obat')->filter()->unique()->count() }} Kategori Aktif</span>
                    <span class="text-muted">Data terdaftar</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small mb-1">Stok Menipis / Perlu Restock</div>
                        <h4 class="fw-bold mb-0">
                            {{ $menipis->count() }} <span class="fs-6 fw-normal text-muted">Item</span>
                        </h4>
                    </div>
                    <div class="kpi-icon-box" style="background:#ECFCCB;color:#4D7C0F;">
                        <i class="bi bi-cart"></i>
                    </div>
                </div>
                <div class="d-flex justify-content-between pt-2 border-top" style="font-size:.75rem;">
                    <span class="text-muted">Di bawah batas minimum</span>
                    <button type="button" class="btn btn-link btn-sm p-0 text-success" style="font-size:.75rem;" onclick="lihatMenipis()">Lihat Item</button>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small mb-1">Obat Mendekati Kedaluwarsa</div>
                        <h4 class="fw-bold mb-0">
                            {{ $hampirExp->count() }} <span class="fs-6 fw-normal text-muted">Item</span>
                        </h4>
                    </div>
                    <div class="kpi-icon-box" style="background:#FEE2E2;color:#DC2626;">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                </div>
                <div class="d-flex justify-content-between pt-2 border-top" style="font-size:.75rem;">
                    <span class="text-danger">≤ 60 Hari · {{ $sudahExp->count() }} lewat</span>
                    <span class="text-muted">Terdekat: {{ $terdekat ? $terdekat->format('m/Y') : '—' }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small mb-1">Resep Masuk Hari Ini</div>
                        <h4 class="fw-bold mb-0">
                            {{ \App\Models\Resep::whereDate('tanggal_resep', today())->count() }} <span class="fs-6 fw-normal text-muted">Lembar</span>
                        </h4>
                    </div>
                    <div class="kpi-icon-box" style="background:#EEF2FF;color:#6366F1;">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                </div>
                <div class="d-flex justify-content-between pt-2 border-top" style="font-size:.75rem;">
                    <span class="text-muted">Total resep tercatat hari ini</span>
                </div>
            </div>
        </div>
    </div>

    <div class="figma-card p-4 mb-4">

        <div class="category-tabs">
            <button type="button" class="category-tab active" onclick="filterTab('all', this)">
                Semua Obat <span>{{ $obat->count() }}</span>
            </button>

            @foreach ($grupSediaan as $namaGrup => $daftar)
                @php
                    $jml = $obat->filter(fn ($o) => $cariGrup($o->sediaan) === $namaGrup)->count();
                @endphp
                <button type="button" class="category-tab" onclick="filterTab(@js(strtolower($namaGrup)), this)">
                    {{ $namaGrup }} <span>{{ $jml }}</span>
                </button>
            @endforeach
        </div>

        <div class="integration-note">
            <span>✧</span>
            Integrasi Katalog SatuSehat Kemenkes
        </div>

        <div class="filter-bar">
            <input type="text" id="tableSearch" placeholder="⌕ Cari nama obat, kode SKU, atau pabrikan..." oninput="filterTabel()">

            <select id="filterSediaan" onchange="filterTabel()">
                <option value="">Sediaan: Semua</option>
                @foreach ($obat->pluck('sediaan')->filter()->unique() as $jenis)
                    <option value="{{ $jenis }}">{{ $jenis }}</option>
                @endforeach
            </select>

            <select id="filterKategori" onchange="filterTabel()">
                <option value="">Golongan: Semua</option>
                @foreach ($obat->pluck('kategori_obat')->filter()->unique() as $kategori)
                    <option value="{{ $kategori }}">{{ $kategori }}</option>
                @endforeach
            </select>

            <select id="filterPabrikan" onchange="filterTabel()">
                <option value="">Pabrikan: Semua</option>
                @foreach ($obat->pluck('pabrikan')->filter()->unique() as $pabrikan)
                    <option value="{{ $pabrikan }}">{{ $pabrikan }}</option>
                @endforeach
            </select>

            <button type="button" class="btn-reset" onclick="resetFilter()">↻</button>
        </div>

        <div class="table-container">
            <table id="obatTable">
                <thead>
                    <tr>
                        <th>SKU / Kode</th>
                        <th>Nama Obat & Golongan</th>
                        <th>Sediaan</th>
                        <th>Pabrikan / Distributor</th>
                        <th>Stok Sisa</th>
                        <th>Satuan</th>
                        <th>Lokasi Rak</th>
                        <th>Batas Min</th>
                        <th>Kedaluwarsa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obat as $item)
                        @php
                            $rendah = ($item->batas_min ?? 0) > 0 && $item->stok < $item->batas_min;
                            $exp = $item->kedaluwarsa ? \Carbon\Carbon::parse($item->kedaluwarsa) : null;
                            $expired = $exp && $exp->isPast();
                            $segera = $exp && $exp->isFuture() && $exp->lte($batasHari);
                            $kelas = ($expired || $segera) ? 'row-danger' : ($rendah ? 'row-warn' : '');
                        @endphp

                        <tr class="{{ $kelas }}"
                            data-sediaan="{{ strtolower($item->sediaan ?? '') }}"
                            data-kategori="{{ strtolower($item->kategori_obat ?? '') }}"
                            data-pabrikan="{{ strtolower($item->pabrikan ?? '') }}"
                            data-grup="{{ strtolower($cariGrup($item->sediaan)) }}"
                            data-menipis="{{ $rendah ? '1' : '0' }}">

                            <td class="sku">MED-{{ str_pad($item->id_obat, 3, '0', STR_PAD_LEFT) }}</td>

                            <td class="medicine-name">
                                {{ $item->nama_obat }}
                                @if ($item->is_keras ?? false)
                                    <span class="badge-k" title="Obat keras">K</span>
                                @endif
                                <span class="medicine-sub">{{ $item->kategori_obat }}</span>
                            </td>

                            <td><span class="medicine-tag">{{ $item->sediaan }}</span></td>
                            <td>{{ $item->pabrikan }}</td>
                            <td class="stock-value {{ $rendah ? 'stock-low' : '' }}">{{ number_format($item->stok, 0, ',', '.') }}</td>
                            <td>{{ $item->satuan ?: '—' }}</td>
                            <td>
                                @if ($item->lokasi_rak)
                                    <span class="rak-badge">{{ $item->lokasi_rak }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $item->batas_min ?? 0 }}</td>
                            <td class="{{ ($expired || $segera) ? 'exp-soon' : '' }}">
                                {{ $exp ? $exp->format('m/Y') : '—' }}
                                @if ($expired)
                                    <small>(Kedaluwarsa)</small>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" class="btn-edit"
                                            data-id="{{ $item->id_obat }}"
                                            data-nama="{{ $item->nama_obat }}"
                                            data-kategori="{{ $item->kategori_obat }}"
                                            data-sediaan="{{ $item->sediaan }}"
                                            data-pabrikan="{{ $item->pabrikan }}"
                                            data-stok="{{ $item->stok }}"
                                            data-harga="{{ $item->harga }}"
                                            data-satuan="{{ $item->satuan }}"
                                            data-rak="{{ $item->lokasi_rak }}"
                                            data-batas="{{ $item->batas_min ?? 0 }}"
                                            data-exp="{{ $exp ? $exp->format('Y-m-d') : '' }}"
                                            onclick="bukaModalEdit(this)">Edit</button>

                                    <form action="{{ route('obat.hapus', $item->id_obat) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus obat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="empty-row">Belum ada data obat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span id="tableCount">Menampilkan {{ $obat->count() }} item obat terdaftar</span>
            <div class="pagination" id="pagination"></div>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-card storage-card">
            <h3>❄ Penyimpanan & Suhu</h3>
            <div class="temperature-row">
                <span>Chiller Vaksin & Cold Chain</span>
                <strong>Batas 2°C – 8°C</strong>
            </div>
            <div class="temperature-row">
                <span>Suhu Ruang Farmasi</span>
                <strong>20°C – 25°C</strong>
            </div>
            <p class="info-caption">Rentang penyimpanan, bukan pembacaan sensor langsung.</p>
        </div>

        <div class="info-card certification-card">
            <h3>✚ Sertifikasi & Kepatuhan</h3>
            <p>Informasi sertifikasi BPOM dan GPP</p>
            <p>Data SIPA Apoteker penanggung jawab</p>
            <span class="certification-status">Informasi sertifikasi klinik</span>
        </div>
    </div>

    @php
        $kategoriList = ['Analgesik', 'Antibiotik', 'Vitamin', 'Antipiretik'];
    @endphp

    <!-- MODAL TAMBAH OBAT -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h2>Tambah Obat Baru</h2>
                    <p>Masukkan informasi obat ke dalam katalog farmasi.</p>
                </div>
                <button type="button" class="btn-close" onclick="tutupModal()"></button>
            </div>

            <form action="{{ route('obat.simpan') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama_obat">Nama Obat & Dosis</label>
                    <input type="text" id="nama_obat" name="nama_obat" placeholder="Contoh: Paracetamol 500 mg" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="kategori_obat">Golongan / Kategori</label>
                        <select id="kategori_obat" name="kategori_obat" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($kategoriList as $k)
                                <option value="{{ $k }}">{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="sediaan">Sediaan</label>
                        <input type="text" id="sediaan" name="sediaan" placeholder="Contoh: Tablet" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="pabrikan">Pabrikan</label>
                        <input type="text" id="pabrikan" name="pabrikan" placeholder="Contoh: Kimia Farma" required>
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok Sisa</label>
                        <input type="number" id="stok" name="stok" placeholder="Contoh: 150" min="0" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="satuan">Satuan</label>
                        <input type="text" id="satuan" name="satuan" placeholder="Contoh: Strip (10 tab)">
                    </div>
                    <div class="form-group">
                        <label for="lokasi_rak">Lokasi Rak</label>
                        <input type="text" id="lokasi_rak" name="lokasi_rak" placeholder="Contoh: Rak A-02">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="batas_min">Batas Minimum Stok</label>
                        <input type="number" id="batas_min" name="batas_min" placeholder="Contoh: 50" min="0" value="0" required>
                    </div>
                    <div class="form-group">
                        <label for="kedaluwarsa">Tanggal Kedaluwarsa</label>
                        <input type="date" id="kedaluwarsa" name="kedaluwarsa">
                    </div>
                </div>
                <div class="form-group">
                    <label for="harga">Harga</label>
                    <input type="number" id="harga" name="harga" placeholder="Contoh: 5000" min="0" required>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-white-outline" onclick="tutupModal()">Batal</button>
                    <button type="submit" class="btn btn-emerald">Simpan Obat</button>
                </div>
            </form>
        </div>
        </div>
    </div>

    <!-- MODAL EDIT OBAT -->
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h2>Edit Obat</h2>
                    <p>Ubah informasi obat di katalog farmasi.</p>
                </div>
                <button type="button" class="btn-close" onclick="tutupModalEdit()"></button>
            </div>

            <form id="formEdit" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="edit_nama_obat">Nama Obat & Dosis</label>
                    <input type="text" id="edit_nama_obat" name="nama_obat" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_kategori_obat">Golongan / Kategori</label>
                        <select id="edit_kategori_obat" name="kategori_obat" required>
                            @foreach ($kategoriList as $k)
                                <option value="{{ $k }}">{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_sediaan">Sediaan</label>
                        <input type="text" id="edit_sediaan" name="sediaan" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_pabrikan">Pabrikan</label>
                        <input type="text" id="edit_pabrikan" name="pabrikan" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_stok">Stok Sisa</label>
                        <input type="number" id="edit_stok" name="stok" min="0" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_satuan">Satuan</label>
                        <input type="text" id="edit_satuan" name="satuan">
                    </div>
                    <div class="form-group">
                        <label for="edit_lokasi_rak">Lokasi Rak</label>
                        <input type="text" id="edit_lokasi_rak" name="lokasi_rak">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_batas_min">Batas Minimum Stok</label>
                        <input type="number" id="edit_batas_min" name="batas_min" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_kedaluwarsa">Tanggal Kedaluwarsa</label>
                        <input type="date" id="edit_kedaluwarsa" name="kedaluwarsa">
                    </div>
                </div>
                <div class="form-group">
                    <label for="edit_harga">Harga</label>
                    <input type="number" id="edit_harga" name="harga" min="0" required>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-white-outline" onclick="tutupModalEdit()">Batal</button>
                    <button type="submit" class="btn btn-emerald">Simpan Perubahan</button>
                </div>
            </form>
        </div>
        </div>
    </div>

    <!-- MODAL RESEP -->
    <div class="modal fade" id="modalResep" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h2>Buat Resep Masuk</h2>
                    <p>Catat resep pasien yang diterima bagian farmasi.</p>
                </div>
                <button type="button" class="btn-close" onclick="tutupModalResep()"></button>
            </div>

            <form id="formResep" action="{{ route('resep.simpan') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Pasien</label>
                        <input type="text" name="nama_pasien" placeholder="Masukkan nama pasien" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor Rekam Medis</label>
                        <input type="text" name="no_rm" placeholder="Contoh: RM-001" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Dokter</label>
                        <input type="text" name="nama_dokter" placeholder="Masukkan nama dokter" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Resep</label>
                        <input type="date" name="tanggal_resep" value="{{ now()->toDateString() }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Daftar Obat</label>
                    <div id="daftarObatResep">
                        <div class="form-row resep-obat-row">
                            <div class="form-group">
                                <select name="obat_id[]" required>
                                    <option value="">Pilih obat</option>
                                    @foreach ($obat as $item)
                                        <option value="{{ $item->id_obat }}">{{ $item->nama_obat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <input type="number" name="jumlah[]" min="1" placeholder="Jumlah" required>
                            </div>
                            <div class="form-group">
                                <input type="text" name="aturan_pakai[]" placeholder="Aturan pakai" required>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-white-outline" onclick="tambahBarisObat()">+ Tambah Obat</button>
                </div>
                <div class="form-group">
                    <label>Catatan</label>
                    <textarea name="catatan" placeholder="Catatan tambahan (opsional)" rows="3"></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-white-outline" onclick="tutupModalResep()">Batal</button>
                    <button type="submit" class="btn btn-emerald">Simpan Resep</button>
                </div>
            </form>
        </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let kategoriAktif = 'all';
    let hanyaMenipis = false;
    const PER_HALAMAN = 7;
    let halaman = 1;
    const el = id => document.getElementById(id);

    const modal = id => bootstrap.Modal.getOrCreateInstance(el(id));
    function bukaModal() { modal('modalTambah').show(); }
    function tutupModal() { modal('modalTambah').hide(); }
    function tutupModalEdit() { modal('modalEdit').hide(); }
    function bukaModalResep() { modal('modalResep').show(); }
    function tutupModalResep() { modal('modalResep').hide(); }

    const urlUpdate = @js(route('obat.update', ':id'));

    function bukaModalEdit(tombol) {
        const d = tombol.dataset;
        el('formEdit').action = urlUpdate.replace(':id', d.id);
        el('edit_nama_obat').value = d.nama;
        el('edit_sediaan').value = d.sediaan;
        el('edit_pabrikan').value = d.pabrikan;
        el('edit_stok').value = d.stok;
        el('edit_harga').value = d.harga;
        el('edit_satuan').value = d.satuan;
        el('edit_lokasi_rak').value = d.rak;
        el('edit_batas_min').value = d.batas;
        el('edit_kedaluwarsa').value = d.exp;

        const pilih = el('edit_kategori_obat');
        const sudahAda = Array.from(pilih.options).some(o => o.value === d.kategori);
        if (d.kategori && !sudahAda) pilih.add(new Option(d.kategori, d.kategori));
        pilih.value = d.kategori;

        modal('modalEdit').show();
    }

    function tambahBarisObat() {
        const baris = document.createElement('div');
        baris.className = 'form-row resep-obat-row';
        baris.innerHTML = `
            <div class="form-group">
                <select name="obat_id[]" required>
                    <option value="">Pilih obat</option>
                    @foreach ($obat as $item)
                        <option value="{{ $item->id_obat }}">{{ $item->nama_obat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <input type="number" name="jumlah[]" min="1" placeholder="Jumlah" required>
            </div>
            <div class="form-group">
                <input type="text" name="aturan_pakai[]" placeholder="Aturan pakai" required>
            </div>
            <button type="button" class="btn-hapus" onclick="this.closest('.resep-obat-row').remove()">Hapus</button>
        `;
        el('daftarObatResep').appendChild(baris);
    }

    function filterTab(kategori, tombol) {
        kategoriAktif = kategori.toLowerCase();
        document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
        tombol.classList.add('active');
        filterTabel();
    }

    function lihatMenipis() {
        hanyaMenipis = true;
        filterTabel();
        el('obatTable').scrollIntoView({ behavior: 'smooth' });
    }

    function filterTabel() {
        const search = el('tableSearch').value.toLowerCase();
        const sediaan = el('filterSediaan').value.toLowerCase();
        const kategori = el('filterKategori').value.toLowerCase();
        const pabrikan = el('filterPabrikan').value.toLowerCase();

        document.querySelectorAll('#obatTable tbody tr[data-sediaan]').forEach(row => {
            const cocok =
                row.textContent.toLowerCase().includes(search) &&
                (!sediaan || row.dataset.sediaan === sediaan) &&
                (!kategori || row.dataset.kategori === kategori) &&
                (!pabrikan || row.dataset.pabrikan === pabrikan) &&
                (kategoriAktif === 'all' || row.dataset.grup === kategoriAktif) &&
                (!hanyaMenipis || row.dataset.menipis === '1');
            row.dataset.cocok = cocok ? '1' : '0';
        });

        halaman = 1;
        renderHalaman();
    }

    function renderHalaman() {
        const semua = document.querySelectorAll('#obatTable tbody tr[data-cocok]');
        const cocok = Array.from(semua).filter(r => r.dataset.cocok === '1');
        const totalHal = Math.max(1, Math.ceil(cocok.length / PER_HALAMAN));
        if (halaman > totalHal) halaman = totalHal;
        const awal = (halaman - 1) * PER_HALAMAN;

        semua.forEach(r => r.style.display = 'none');
        cocok.slice(awal, awal + PER_HALAMAN).forEach(r => r.style.display = '');

        const dari = cocok.length ? awal + 1 : 0;
        const sampai = Math.min(awal + PER_HALAMAN, cocok.length);
        el('tableCount').innerText = 'Menampilkan ' + dari + ' - ' + sampai +
            ' dari ' + cocok.length + ' item obat' + (hanyaMenipis ? ' (stok menipis)' : '');

        const pager = el('pagination');
        pager.innerHTML = '';
        const tombol = (label, hal, aktif, nonaktif) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'page-btn' + (aktif ? ' active' : '');
            b.textContent = label;
            b.disabled = nonaktif;
            b.onclick = () => { halaman = hal; renderHalaman(); };
            pager.appendChild(b);
        };

        tombol('‹', halaman - 1, false, halaman === 1);
        for (let i = 1; i <= totalHal; i++) tombol(i, i, i === halaman, false);
        tombol('›', halaman + 1, false, halaman === totalHal);
    }

    function resetFilter() {
        ['tableSearch', 'filterSediaan', 'filterKategori', 'filterPabrikan']
            .forEach(id => el(id).value = '');
        kategoriAktif = 'all';
        hanyaMenipis = false;
        document.querySelectorAll('.category-tab').forEach((t, i) => t.classList.toggle('active', i === 0));
        filterTabel();
    }

    function eksporStok() {
        const rows = [['SKU', 'Nama Obat & Golongan', 'Sediaan', 'Pabrikan', 'Stok', 'Satuan', 'Lokasi Rak', 'Batas Min', 'Kedaluwarsa']];

        document.querySelectorAll('#obatTable tbody tr').forEach(row => {
            if (row.dataset.cocok !== '1') return;
            const cells = row.querySelectorAll('td');
            if (cells.length < 10) return;
            rows.push(Array.from(cells).slice(0, 9).map(c =>
                c.textContent.trim().replace(/\s*\n\s*/g, ' - ')));
        });

        const csv = rows.map(r => r.map(v => '"' + v.replace(/"/g, '""') + '"').join(',')).join('\n');
        const url = URL.createObjectURL(new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' }));
        const link = document.createElement('a');
        link.href = url;
        link.download = 'laporan-stok-obat.csv';
        link.click();
        URL.revokeObjectURL(url);
    }

    filterTabel();
</script>
@endpush