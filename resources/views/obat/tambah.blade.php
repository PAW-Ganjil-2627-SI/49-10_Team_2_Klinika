<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Obat - KLINIKA</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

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
                <input type="text" placeholder="Cari No. RM, Pasien, Dokter, atau Obat..." disabled>
                <button type="button" disabled>⌕</button>
            </div>

            <div class="profile">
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
                    <h1>Tambah Data Obat</h1>
                    <p>Masukkan informasi obat baru ke dalam katalog farmasi poliklinik</p>
                </div>

                <div class="heading-actions">
                    <a href="{{ route('obat.daftar') }}" class="btn-export" style="text-decoration:none;">
                        ← Kembali ke Katalog
                    </a>
                </div>
            </div>

            <div class="inventory-section">
                <form action="{{ route('obat.simpan') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="nama_obat">Nama Obat & Dosis</label>
                        <input type="text" id="nama_obat" name="nama_obat"
                               placeholder="Contoh: Paracetamol 500 mg"
                               value="{{ old('nama_obat') }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kategori_obat">Golongan / Kategori</label>
                            <select id="kategori_obat" name="kategori_obat" required>
                                <option value="">Pilih kategori</option>
                                <option value="Analgesik" {{ old('kategori_obat') == 'Analgesik' ? 'selected' : '' }}>Analgesik</option>
                                <option value="Antibiotik" {{ old('kategori_obat') == 'Antibiotik' ? 'selected' : '' }}>Antibiotik</option>
                                <option value="Vitamin" {{ old('kategori_obat') == 'Vitamin' ? 'selected' : '' }}>Vitamin</option>
                                <option value="Antipiretik" {{ old('kategori_obat') == 'Antipiretik' ? 'selected' : '' }}>Antipiretik</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="sediaan">Sediaan</label>
                            <input type="text" id="sediaan" name="sediaan"
                                   placeholder="Contoh: Tablet"
                                   value="{{ old('sediaan') }}" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="pabrikan">Pabrikan</label>
                            <input type="text" id="pabrikan" name="pabrikan"
                                   placeholder="Contoh: Kimia Farma"
                                   value="{{ old('pabrikan') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="stok">Stok Sisa</label>
                            <input type="number" id="stok" name="stok" min="0"
                                   placeholder="Contoh: 150"
                                   value="{{ old('stok') }}" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="satuan">Satuan</label>
                            <input type="text" id="satuan" name="satuan"
                                   placeholder="Contoh: Strip (10 tab)"
                                   value="{{ old('satuan') }}">
                        </div>

                        <div class="form-group">
                            <label for="lokasi_rak">Lokasi Rak</label>
                            <input type="text" id="lokasi_rak" name="lokasi_rak"
                                   placeholder="Contoh: Rak A-02"
                                   value="{{ old('lokasi_rak') }}">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="batas_min">Batas Minimum Stok</label>
                            <input type="number" id="batas_min" name="batas_min" min="0"
                                   placeholder="Contoh: 50"
                                   value="{{ old('batas_min', 0) }}">
                        </div>

                        <div class="form-group">
                            <label for="kedaluwarsa">Tanggal Kedaluwarsa</label>
                            <input type="date" id="kedaluwarsa" name="kedaluwarsa"
                                   value="{{ old('kedaluwarsa') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" id="harga" name="harga" min="0"
                               placeholder="Contoh: 5000"
                               value="{{ old('harga') }}" required>
                    </div>

                    <div class="modal-actions">
                        <a href="{{ route('obat.daftar') }}" class="btn-batal" style="text-decoration:none; display:inline-flex; align-items:center;">
                            Batal
                        </a>
                        <button type="submit" class="btn-simpan">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>

        </section>
    </main>
</div>

</body>
</html>