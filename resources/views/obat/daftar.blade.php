<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Farmasi - KLINIKA</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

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

<div class="app-layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">✚</div>
            <div>
                <h2>Klinika</h2>
                <p>Rawat Jalan Pratama</p>
            </div>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}" class="menu-item">▦ &nbsp; Dashboard</a>
            <a href="{{ Route::has('pasien.index') ? route('pasien.index') : '#' }}" class="menu-item">♙ &nbsp; Pasien</a>
            <a href="{{ Route::has('dokter.index') ? route('dokter.index') : url('/dokter') }}" class="menu-item">⚕ &nbsp; Dokter & Medis</a>
            <a href="{{ route('obat.daftar') }}" class="menu-item active">▣ &nbsp; Farmasi & Obat</a>
            <a href="{{ Route::has('poli.index') ? route('poli.index') : '#' }}" class="menu-item">♧ &nbsp; Ruang Poli</a>

            <form action="{{ route('logout') }}" method="POST" style="margin-top: auto;">
                @csrf
                <button type="submit" class="menu-item menu-logout" style="width:100%; background:none; border:none; text-align:left; cursor:pointer; font:inherit;">
                    ⎋ &nbsp; Log Out
                </button>
            </form>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div class="global-search">
                <input type="text" id="globalSearch"
                       placeholder="Cari No. RM, Pasien, Dokter, atau Obat...">
                <button type="button" onclick="terapkanPencarian()">⌕</button>
            </div>

            <div class="profile">
                <div class="notification">
                    ♧
                    @if ($jumlahNotif > 0)
                        <span class="notif-badge">{{ $jumlahNotif }}</span>
                    @endif
                </div>

                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>

                <div>
                    <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong>
                    <p>Kepala Poliklinik & Admin</p>
                </div>
            </div>
        </header>

        <section class="dashboard-content">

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

            <div class="page-heading">
                <div>
                    <h1>Katalog Farmasi & Stok Obat</h1>
                    <p>Manajemen Master Data Obat, Kategori, Sediaan, Pabrikan Farmasi, dan Resep Poliklinik</p>
                </div>

                <div class="heading-actions">
                    <button type="button" class="btn-export" onclick="eksporStok()">
                        ⇩ Ekspor Laporan Stok (.csv)
                    </button>

                    <button type="button" class="btn-resep" onclick="bukaModalResep()">
                        ＋ Buat Resep Masuk
                    </button>

                    <button type="button" class="btn-tambah" onclick="bukaModal()">
                        ⊕ Tambah Obat Baru
                    </button>
                </div>
            </div>

            <div class="summary-grid">

                <div class="summary-card">
                    <div class="summary-top">
                        <p>Total Katalog Obat</p>
                        <span class="summary-icon blue">▣</span>
                    </div>
                    <h2>{{ $obat->count() }} <small>Item</small></h2>
                    <div class="summary-foot">
                        <span class="green-text">
                            ● {{ $obat->pluck('kategori_obat')->filter()->unique()->count() }} Kategori Aktif
                        </span>
                        <span class="highlight">Data terdaftar</span>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-top">
                        <p>Stok Menipis / Perlu Restock</p>
                        <span class="summary-icon yellow">🛒</span>
                    </div>
                    <h2>{{ $menipis->count() }} <small>Item</small></h2>
                    <div class="summary-foot">
                        <span>● Di bawah batas minimum</span>
                        <button type="button" class="link-btn" onclick="lihatMenipis()">
                            Lihat Item
                        </button>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-top">
                        <p>Obat Mendekati Kedaluwarsa</p>
                        <span class="summary-icon red">▣</span>
                    </div>
                    <h2 class="{{ $hampirExp->count() > 0 ? 'red-text' : '' }}">
                        {{ $hampirExp->count() }} <small>Item</small>
                    </h2>
                    <div class="summary-foot">
                        <span class="red-text">
                            ● ≤ 60 Hari · {{ $sudahExp->count() }} sudah kedaluwarsa
                        </span>
                        <span class="highlight red">
                            Terdekat: {{ $terdekat ? $terdekat->format('m/Y') : '—' }}
                        </span>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-top">
                        <p>Resep Masuk Hari Ini</p>
                        <span class="summary-icon blue">▤</span>
                    </div>
                    <h2>
                        {{ \App\Models\Resep::whereDate('tanggal_resep', today())->count() }}
                        <small>Lembar</small>
                    </h2>
                    <div class="summary-foot">
                        <span>● Total resep tercatat hari ini</span>
                    </div>
                </div>

            </div>

            <div class="inventory-section">

                <div class="category-tabs">
                    <button type="button" class="category-tab active"
                            onclick="filterTab('all', this)">
                        Semua Obat <span>{{ $obat->count() }}</span>
                    </button>

                    @foreach ($grupSediaan as $namaGrup => $daftar)
                        @php
                            $jml = $obat->filter(
                                fn ($o) => $cariGrup($o->sediaan) === $namaGrup
                            )->count();
                        @endphp

                        <button type="button" class="category-tab"
                                onclick="filterTab(@js(strtolower($namaGrup)), this)">
                            {{ $namaGrup }} <span>{{ $jml }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="integration-note">
                    <span>✧</span>
                    Integrasi Katalog SatuSehat Kemenkes
                </div>

                <div class="filter-bar">
                    <input type="text" id="tableSearch"
                           placeholder="⌕ Cari nama obat, kode SKU, atau pabrikan..."
                           oninput="filterTabel()">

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
                                    $rendah = ($item->batas_min ?? 0) > 0
                                        && $item->stok < $item->batas_min;

                                    $exp = $item->kedaluwarsa
                                        ? \Carbon\Carbon::parse($item->kedaluwarsa)
                                        : null;

                                    $expired = $exp && $exp->isPast();
                                    $segera = $exp && $exp->isFuture()
                                        && $exp->lte($batasHari);

                                    $kelas = ($expired || $segera)
                                        ? 'row-danger'
                                        : ($rendah ? 'row-warn' : '');
                                @endphp

                                <tr class="{{ $kelas }}"
                                    data-sediaan="{{ strtolower($item->sediaan ?? '') }}"
                                    data-kategori="{{ strtolower($item->kategori_obat ?? '') }}"
                                    data-pabrikan="{{ strtolower($item->pabrikan ?? '') }}"
                                    data-grup="{{ strtolower($cariGrup($item->sediaan)) }}"
                                    data-menipis="{{ $rendah ? '1' : '0' }}">

                                    <td class="sku">
                                        MED-{{ str_pad($item->id_obat, 3, '0', STR_PAD_LEFT) }}
                                    </td>

                                    <td class="medicine-name">
                                        {{ $item->nama_obat }}
                                        @if ($item->is_keras ?? false)
                                            <span class="badge-k" title="Obat keras">K</span>
                                        @endif
                                        <span class="medicine-sub">{{ $item->kategori_obat }}</span>
                                    </td>

                                    <td><span class="medicine-tag">{{ $item->sediaan }}</span></td>
                                    <td>{{ $item->pabrikan }}</td>

                                    <td class="stock-value {{ $rendah ? 'stock-low' : '' }}">
                                        {{ number_format($item->stok, 0, ',', '.') }}
                                    </td>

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
                                                    onclick="bukaModalEdit(this)">
                                                Edit
                                            </button>

                                            <form action="{{ route('obat.hapus', $item->id_obat) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus obat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-hapus">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="empty-row">Belum ada data obat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <span id="tableCount">
                        Menampilkan {{ $obat->count() }} item obat terdaftar
                    </span>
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
                    <p class="info-caption">
                        Rentang penyimpanan, bukan pembacaan sensor langsung.
                    </p>
                </div>

                <div class="info-card certification-card">
                    <h3>✚ Sertifikasi & Kepatuhan</h3>
                    <p>Informasi sertifikasi BPOM dan GPP</p>
                    <p>Data SIPA Apoteker penanggung jawab</p>
                    <span class="certification-status">Informasi sertifikasi klinik</span>
                </div>
            </div>

        </section>
    </main>
</div>

<!-- MODAL TAMBAH OBAT -->
<div class="modal-overlay" id="modalTambah">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h2>Tambah Obat Baru</h2>
                <p>Masukkan informasi obat ke dalam katalog farmasi.</p>
            </div>
            <button type="button" class="modal-close" onclick="tutupModal()">&times;</button>
        </div>

        <form action="{{ route('obat.simpan') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama_obat">Nama Obat & Dosis</label>
                <input type="text" id="nama_obat" name="nama_obat"
                       placeholder="Contoh: Paracetamol 500 mg" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="kategori_obat">Golongan / Kategori</label>
                    <select id="kategori_obat" name="kategori_obat" required>
                        <option value="">Pilih kategori</option>
                        <option value="Analgesik">Analgesik</option>
                        <option value="Antibiotik">Antibiotik</option>
                        <option value="Vitamin">Vitamin</option>
                        <option value="Antipiretik">Antipiretik</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="sediaan">Sediaan</label>
                    <input type="text" id="sediaan" name="sediaan"
                           placeholder="Contoh: Tablet" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="pabrikan">Pabrikan</label>
                    <input type="text" id="pabrikan" name="pabrikan"
                           placeholder="Contoh: Kimia Farma" required>
                </div>
                <div class="form-group">
                    <label for="stok">Stok Sisa</label>
                    <input type="number" id="stok" name="stok"
                           placeholder="Contoh: 150" min="0" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="satuan">Satuan</label>
                    <input type="text" id="satuan" name="satuan"
                           placeholder="Contoh: Strip (10 tab)">
                </div>
                <div class="form-group">
                    <label for="lokasi_rak">Lokasi Rak</label>
                    <input type="text" id="lokasi_rak" name="lokasi_rak"
                           placeholder="Contoh: Rak A-02">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="batas_min">Batas Minimum Stok</label>
                    <input type="number" id="batas_min" name="batas_min"
                           placeholder="Contoh: 50" min="0" value="0" required>
                </div>
                <div class="form-group">
                    <label for="kedaluwarsa">Tanggal Kedaluwarsa</label>
                    <input type="date" id="kedaluwarsa" name="kedaluwarsa">
                </div>
            </div>

            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="number" id="harga" name="harga"
                       placeholder="Contoh: 5000" min="0" required>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-batal" onclick="tutupModal()">Batal</button>
                <button type="submit" class="btn-simpan">Simpan Obat</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT OBAT -->
<div class="modal-overlay" id="modalEdit">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h2>Edit Obat</h2>
                <p>Ubah informasi obat di katalog farmasi.</p>
            </div>
            <button type="button" class="modal-close" onclick="tutupModalEdit()">&times;</button>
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
                        <option value="Analgesik">Analgesik</option>
                        <option value="Antibiotik">Antibiotik</option>
                        <option value="Vitamin">Vitamin</option>
                        <option value="Antipiretik">Antipiretik</option>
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

            <div class="modal-actions">
                <button type="button" class="btn-batal" onclick="tutupModalEdit()">Batal</button>
                <button type="submit" class="btn-simpan">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL RESEP -->
<div class="modal-overlay" id="modalResep">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h2>Buat Resep Masuk</h2>
                <p>Catat resep pasien yang diterima bagian farmasi.</p>
            </div>
            <button type="button" class="modal-close" onclick="tutupModalResep()">&times;</button>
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

                <button type="button" class="btn-batal" onclick="tambahBarisObat()">
                    + Tambah Obat
                </button>
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" placeholder="Catatan tambahan (opsional)" rows="3"></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-batal" onclick="tutupModalResep()">Batal</button>
                <button type="submit" class="btn-simpan">Simpan Resep</button>
            </div>
        </form>
    </div>
</div>

<script>
    let kategoriAktif = 'all';
    let hanyaMenipis = false;

    const PER_HALAMAN = 7;
    let halaman = 1;

    function bukaModal() {
        document.getElementById('modalTambah').style.display = 'flex';
    }

    function tutupModal() {
        document.getElementById('modalTambah').style.display = 'none';
    }

    document.getElementById('modalTambah').addEventListener('click', function(event) {
        if (event.target === this) tutupModal();
    });

    const urlUpdate = @js(route('obat.update', ':id'));

    function bukaModalEdit(tombol) {
        const d = tombol.dataset;

        document.getElementById('formEdit').action =
            urlUpdate.replace(':id', d.id);

        document.getElementById('edit_nama_obat').value = d.nama;
        document.getElementById('edit_sediaan').value = d.sediaan;
        document.getElementById('edit_pabrikan').value = d.pabrikan;
        document.getElementById('edit_stok').value = d.stok;
        document.getElementById('edit_harga').value = d.harga;
        document.getElementById('edit_satuan').value = d.satuan;
        document.getElementById('edit_lokasi_rak').value = d.rak;
        document.getElementById('edit_batas_min').value = d.batas;
        document.getElementById('edit_kedaluwarsa').value = d.exp;

        const pilihKategori = document.getElementById('edit_kategori_obat');

        const sudahAda = Array.from(pilihKategori.options)
            .some(o => o.value === d.kategori);

        if (d.kategori && !sudahAda) {
            pilihKategori.add(new Option(d.kategori, d.kategori));
        }

        pilihKategori.value = d.kategori;
        document.getElementById('modalEdit').style.display = 'flex';
    }

    function tutupModalEdit() {
        document.getElementById('modalEdit').style.display = 'none';
    }

    document.getElementById('modalEdit').addEventListener('click', function(event) {
        if (event.target === this) tutupModalEdit();
    });

    function bukaModalResep() {
        document.getElementById('modalResep').style.display = 'flex';
    }

    function tutupModalResep() {
        document.getElementById('modalResep').style.display = 'none';
    }

    document.getElementById('modalResep').addEventListener('click', function(event) {
        if (event.target === this) tutupModalResep();
    });

    function tambahBarisObat() {
        const daftar = document.getElementById('daftarObatResep');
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
            <button type="button" class="btn-hapus"
                    onclick="this.closest('.resep-obat-row').remove()">
                Hapus
            </button>
        `;

        daftar.appendChild(baris);
    }

    function filterTab(kategori, tombol) {
        kategoriAktif = kategori.toLowerCase();

        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.classList.remove('active');
        });

        tombol.classList.add('active');
        filterTabel();
    }

    function lihatMenipis() {
        hanyaMenipis = true;
        filterTabel();

        document.getElementById('obatTable').scrollIntoView({
            behavior: 'smooth'
        });
    }

    function filterTabel() {
        const search = document.getElementById('tableSearch').value.toLowerCase();
        const sediaan = document.getElementById('filterSediaan').value.toLowerCase();
        const kategori = document.getElementById('filterKategori').value.toLowerCase();
        const pabrikan = document.getElementById('filterPabrikan').value.toLowerCase();

        document.querySelectorAll('#obatTable tbody tr[data-sediaan]').forEach(row => {
            const cocok =
                row.innerText.toLowerCase().includes(search) &&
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

        cocok.slice(awal, awal + PER_HALAMAN).forEach(r => {
            r.style.display = '';
        });

        const dari = cocok.length ? awal + 1 : 0;
        const sampai = Math.min(awal + PER_HALAMAN, cocok.length);

        document.getElementById('tableCount').innerText =
            'Menampilkan ' + dari + ' - ' + sampai +
            ' dari ' + cocok.length + ' item obat' +
            (hanyaMenipis ? ' (stok menipis)' : '');

        const pager = document.getElementById('pagination');
        pager.innerHTML = '';

        const tombol = (label, hal, aktif, nonaktif) => {
            const b = document.createElement('button');

            b.type = 'button';
            b.className = 'page-btn' + (aktif ? ' active' : '');
            b.textContent = label;
            b.disabled = nonaktif;

            b.onclick = () => {
                halaman = hal;
                renderHalaman();
            };

            pager.appendChild(b);
        };

        tombol('‹', halaman - 1, false, halaman === 1);

        for (let i = 1; i <= totalHal; i++) {
            tombol(i, i, i === halaman, false);
        }

        tombol('›', halaman + 1, false, halaman === totalHal);
    }

    function terapkanPencarian() {
        document.getElementById('tableSearch').value =
            document.getElementById('globalSearch').value;

        filterTabel();
    }

    document.getElementById('globalSearch').addEventListener('keydown', function(event) {
        if (event.key === 'Enter') terapkanPencarian();
    });

    function resetFilter() {
        document.getElementById('tableSearch').value = '';
        document.getElementById('globalSearch').value = '';
        document.getElementById('filterSediaan').value = '';
        document.getElementById('filterKategori').value = '';
        document.getElementById('filterPabrikan').value = '';

        kategoriAktif = 'all';
        hanyaMenipis = false;

        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.classList.remove('active');
        });

        document.querySelector('.category-tab').classList.add('active');

        filterTabel();
    }

    function eksporStok() {
        const rows = [[
            'SKU', 'Nama Obat & Golongan', 'Sediaan', 'Pabrikan',
            'Stok', 'Satuan', 'Lokasi Rak', 'Batas Min', 'Kedaluwarsa'
        ]];

        document.querySelectorAll('#obatTable tbody tr').forEach(row => {
            if (row.dataset.cocok !== '1') return;

            const cells = row.querySelectorAll('td');
            if (cells.length < 10) return;

            rows.push(
                Array.from(cells).slice(0, 9).map(cell =>
                    cell.innerText.trim().replace(/\s*\n\s*/g, ' - ')
                )
            );
        });

        const csv = rows.map(row =>
            row.map(value => '"' + value.replace(/"/g, '""') + '"').join(',')
        ).join('\n');

        const blob = new Blob(['\uFEFF' + csv], {
            type: 'text/csv;charset=utf-8;'
        });

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'laporan-stok-obat.csv';
        link.click();

        URL.revokeObjectURL(url);
    }

    filterTabel();
</script>

</body>
</html>