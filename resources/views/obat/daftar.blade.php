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
        ($o->batas_min ?? 0) > 0 && $o->stok <$o->batas_min
    );

    $sudahExp = $obat->filter(fn ($o) =>
        $o->kedaluwarsa && \Carbon\Carbon::parse($o->kedaluwarsa)->isPast()
    );

    $hampirExp = $obat->filter(fn ($o) =>
        $o->kedaluwarsa && \Carbon\Carbon::parse($o->kedaluwarsa)->isFuture() &&
        \Carbon\Carbon::parse($o->kedaluwarsa)->lte($batasHari)
    );

    $terdekat =$hampirExp
        ->map(fn ($o) => \Carbon\Carbon::parse($o->kedaluwarsa))
        ->sort()
        ->first();

    $jumlahNotif =$menipis->count() + $hampirExp->count() +$sudahExp->count();

    $grupSediaan = [
        'Tablet & Kapsul' => ['tablet', 'kapsul', 'tablet salut selaput'],
        'Sirup & Suspensi' => ['sirup', 'suspensi', 'sirup / suspensi'],
        'Injeksi & Ampul' => ['injeksi', 'ampul', 'injeksi / inhalasi'],
        'Salep & Topikal' => ['salep', 'krim', 'gel', 'topikal'],
    ];

    $cariGrup = function ($sediaan) use ($grupSediaan) {
        $s = strtolower(trim($sediaan ?? ''));

        foreach ($grupSediaan as $nama =>$daftar) {
            if (in_array($s,$daftar)) {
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
            <a href="#" class="menu-item">▦ &nbsp; Dashboard</a>
            <a href="#" class="menu-item">♙ &nbsp; Pasien</a>
            <a href="#" class="menu-item">⚕ &nbsp; Dokter & Medis</a>
            <a href="#" class="menu-item active">▣ &nbsp; Farmasi & Obat</a>
            <a href="#" class="menu-item">♧ &nbsp; Ruang Poli</a>
            <a href="#" class="menu-item menu-logout">⎋ &nbsp; Log Out</a>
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
                        @foreach ($errors->all() as$error)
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

                    @foreach ($grupSediaan as $namaGrup =>$daftar)
                        @php
                            $jml =$obat->filter(
                                fn ($o) =>$cariGrup($o->sediaan) ===$namaGrup
                            )->count();
                        @endphp

                        <button type="button" class="category-tab"
                                onclick="filterTab(@js(strtolower($namaGrup)), this)">
                            {{ $namaGrup }} <span>{{$jml }}</span>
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
                        @foreach ($obat->pluck('sediaan')->filter()->unique() as$jenis)
                            <option value="{{ $jenis }}">{{ $jenis }}</option>
                        @endforeach
                    </select>

                    <select id="filterKategori" onchange="filterTabel()">
                        <option value="">Golongan: Semua</option>
                        @foreach ($obat->pluck('kategori_obat')->filter()->unique() as$kategori)
                            <option value="{{ $kategori }}">{{ $kategori }}</option>
                        @endforeach
                    </select>

                    <select id="filterPabrikan" onchange="filterTabel()">
                        <option value="">Pabrikan: Semua</option>
                        @foreach ($obat->pluck('pabrikan')->filter()->unique() as$pabrikan)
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
                            @forelse ($obat as$item)
                                @php
                                    $rendah = ($item->batas_min ?? 0) > 0
                                        && $item->stok <$item->batas_min;

                                    $exp =$item->kedaluwarsa
                                        ? \Carbon\Carbon::parse($item->kedaluwarsa)
                                        : null;

                                    $expired =$exp && $exp->isPast();$segera = $exp &&$exp->isFuture()
                                        && $exp->lte($batasHari);

                                    $kelas = ($expired \vert{}\vert{}$segera)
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

                                    <td class="{{ ($expired \vert{}\vert{}$segera) ? 'exp-soon' : '' }}">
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
                           placeholder="