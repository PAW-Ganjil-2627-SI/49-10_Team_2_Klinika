@extends('layouts.app')

@section('title', 'Dashboard - Klinik Pratama Sehat Sejahtera')

@section('content')
    <!-- Judul Halaman -->
    <div class="mb-3">
        <h4 class="fw-bold mb-1" style="letter-spacing: -0.01em;">Klinik Pratama Sehat Sejahtera</h4>
        <p class="text-muted small mb-0">Sistem Informasi Manajemen Poliklinik & Rawat Jalan</p>
    </div>

    <!-- Banner Selamat Datang + Status Operasional -->
    <div class="figma-card p-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div style="max-width: 640px;">
            <h5 class="fw-bold mb-1">Selamat Datang, {{ auth()->user()->name }}</h5>
            <p class="text-muted small mb-0">
                Sistem Informasi Manajemen Poliklinik aktif dan terintegrasi. Seluruh layanan pasien, jadwal dokter, stok farmasi, dan ketersediaan ruang beroperasi normal.
            </p>
        </div>

        <div class="d-flex align-items-center gap-3 px-3 py-2.5 rounded-3"
             style="background-color: #ECFDF5; border: 1px solid #A7F3D0; padding: 0.7rem 1rem;">
            <div class="rounded-circle bg-white text-success d-grid place-items-center shadow-sm" style="width: 34px; height: 34px;">
                <i class="bi bi-shield-check fs-6"></i>
            </div>
            <div class="lh-sm">
                <div class="fw-bold text-dark" style="font-size: 0.82rem;">Status Operasional</div>
                <div class="fw-semibold" style="font-size: 0.74rem; color: #059669;">4 Poli Buka • Antrean Terkendali</div>
            </div>
        </div>
    </div>

    <!-- 4 Kartu KPI Figma -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.04em;">PASIEN TERDAFTAR</div>
                        <h4 class="fw-bold mb-0">1,248</h4>
                    </div>
                    <div class="kpi-icon-box" style="background-color: #EFF6FF; color: #3B82F6;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="font-size: 0.75rem;">
                    <span class="fw-semibold" style="color: #10B981;"><i class="bi bi-arrow-up-short"></i>+18 Baru</span>
                    <span class="text-muted">Hari Ini</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.04em;">DOKTER AKTIF</div>
                        <h4 class="fw-bold mb-0">{{ $dokterPraktik }} Dokter</h4>
                    </div>
                    <div class="kpi-icon-box" style="background-color: #ECFDF5; color: #10B981;">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="font-size: 0.75rem;">
                    <span class="text-dark fw-medium">{{ $dokterSpesialis }} Spesialis, {{ $dokterUmum }} Umum</span>
                    <span class="fw-semibold" style="color: #10B981;">100% SIP Valid</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.04em;">KATALOG FARMASI</div>
                        <h4 class="fw-bold mb-0">342 Item</h4>
                    </div>
                    <div class="kpi-icon-box" style="background-color: #F5F3FF; color: #8B5CF6;">
                        <i class="bi bi-capsule"></i>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="font-size: 0.75rem;">
                    <span class="text-muted">Obat & Alkes</span>
                    <span class="fw-semibold" style="color: #F59E0B;">28 Perlu Restock</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.04em;">RUANG POLIKLINIK</div>
                        <h4 class="fw-bold mb-0">8 Ruangan</h4>
                    </div>
                    <div class="kpi-icon-box" style="background-color: #ECFEFF; color: #06B6D4;">
                        <i class="bi bi-hospital-fill"></i>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="font-size: 0.75rem;">
                    <span class="text-muted">Umum, Gigi, KIA, Anak</span>
                    <span class="fw-semibold" style="color: #10B981;">6/8 Siap Pakai</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Antrean & Pendaftaran Pasien Rawat Jalan Hari Ini -->
    <div class="figma-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h6 class="fw-bold mb-0">Antrean & Pendaftaran Pasien Rawat Jalan Hari Ini</h6>
                    <span class="badge rounded-pill px-2.5 py-1" style="background-color: #ECFDF5; color: #059669; font-size: 0.72rem;">
                        24 Antrean Aktif
                    </span>
                </div>
                <small class="text-muted">Integrasi Nomor Rekam Medis, Dokter Pemeriksa, dan Resep Obat</small>
            </div>
        </div>

        <!-- Toolbar Tabel -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <a href="{{ route('dokter.export') }}" class="btn btn-white-outline btn-sm">
                <i class="bi bi-download me-1"></i> Export Report
            </a>
            <a href="{{ route('dokter.index') }}" class="btn btn-emerald btn-sm">
                <i class="bi bi-person-plus-fill me-1"></i> Kelola Dokter Modul B
            </a>
            <div class="input-group input-group-sm" style="max-width: 240px;">
                <input type="text" class="form-control bg-light" placeholder="Filter No. RM / Nama...">
                <span class="input-group-text bg-light"><i class="bi bi-funnel text-muted"></i></span>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table align-middle mb-0" style="font-size: 0.83rem;">
                <thead style="background-color: #F8FAFC; color: #64748B; font-size: 0.72rem; text-transform: uppercase;">
                    <tr>
                        <th class="py-3 ps-3" style="width: 36px;"><input type="checkbox" class="form-check-input"></th>
                        <th class="py-3">No. Antrean</th>
                        <th class="py-3">No. RM</th>
                        <th class="py-3">Nama Pasien & Kontak</th>
                        <th class="py-3">Poli Tujuan</th>
                        <th class="py-3">Dokter Pemeriksa</th>
                        <th class="py-3">Keluhan / Diagnosa</th>
                        <th class="py-3">Status Pelayanan</th>
                        <th class="py-3 text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $antreanList = [
                            ['no' => 'A-001', 'rm' => 'RM-2024-0081', 'pasien' => 'Jane Cooper', 'telp' => '0812-4453-9901', 'poli' => 'Poli Umum', 'ruang' => '(R.102)', 'keluhan' => 'Demam Tinggi & Pusing', 'status' => 'Pemeriksaan', 'badge_bg' => '#ECFDF5', 'badge_color' => '#059669'],
                            ['no' => 'A-002', 'rm' => 'RM-2024-0082', 'pasien' => 'Brooklyn Simmons', 'telp' => '0857-6612-3341', 'poli' => 'Poli Gigi', 'ruang' => '(R.104)', 'keluhan' => 'Pencabutan Gigi Geraham', 'status' => 'Farmasi', 'badge_bg' => '#FFFBEB', 'badge_color' => '#D97706'],
                            ['no' => 'A-003', 'rm' => 'RM-2024-0083', 'pasien' => 'Leslie Alexander', 'telp' => '0813-8890-1122', 'poli' => 'Poli Anak', 'ruang' => '(R.103)', 'keluhan' => 'Imunisasi DPT & Flu', 'status' => 'Selesai', 'badge_bg' => '#EFF6FF', 'badge_color' => '#2563EB'],
                            ['no' => 'A-004', 'rm' => 'RM-2024-0084', 'pasien' => 'Guy Hawkins', 'telp' => '0821-5543-9871', 'poli' => 'Poli Dalam', 'ruang' => '(R.101)', 'keluhan' => 'Kontrol Hipertensi', 'status' => 'Pemeriksaan', 'badge_bg' => '#ECFDF5', 'badge_color' => '#059669'],
                            ['no' => 'A-005', 'rm' => 'RM-2024-0085', 'pasien' => 'Dianne Russell', 'telp' => '0896-1234-5678', 'poli' => 'Poli KIA', 'ruang' => '(R.105)', 'keluhan' => 'Pemeriksaan Kehamilan', 'status' => 'Menunggu', 'badge_bg' => '#F3F4F6', 'badge_color' => '#4B5563'],
                        ];
                    @endphp

                    @foreach($antreanList as $idx => $row)
                        @php
                            $dokterRow = $dokterTerbaru[$idx] ?? $dokterTerbaru->first();
                            $namaDokterRow = $dokterRow ? $dokterRow->nama_dokter : 'dr. Andi Pratama, Sp.PD';
                        @endphp
                        <tr>
                            <td class="ps-3"><input type="checkbox" class="form-check-input"></td>
                            <td class="fw-bold text-dark">{{ $row['no'] }}</td>
                            <td class="text-muted fw-medium" style="font-size: 0.76rem;">{{ $row['rm'] }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $row['pasien'] }}</div>
                                <div class="text-muted" style="font-size: 0.74rem;">{{ $row['telp'] }}</div>
                            </td>
                            <td>
                                <div class="fw-medium text-dark">{{ $row['poli'] }}</div>
                                <div class="text-muted" style="font-size: 0.74rem;">{{ $row['ruang'] }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle d-grid place-items-center fw-bold"
                                          style="width:28px;height:28px;background:#E0F2FE;color:#0284C7;font-size:0.7rem;flex-shrink:0;">
                                        {{ strtoupper(substr(preg_replace('/^(drg?\.?\s*)/i', '', $namaDokterRow), 0, 2)) }}
                                    </span>
                                    <span class="fw-medium text-dark">{{ $namaDokterRow }}</span>
                                </div>
                            </td>
                            <td class="text-secondary">{{ $row['keluhan'] }}</td>
                            <td>
                                <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                                      style="background-color: {{ $row['badge_bg'] }}; color: {{ $row['badge_color'] }}; font-size: 0.73rem;">
                                    ● {{ $row['status'] }}
                                </span>
                            </td>
                            <td class="text-end pe-3 text-muted">
                                <a href="{{ route('dokter.index') }}" class="text-muted me-2" title="Lihat Dokter"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('dokter.index') }}" class="text-muted" title="Kelola"><i class="bi bi-pencil-square"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Tabel -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-2 border-top small text-muted">
            <div>Menampilkan 1–5 dari 24 antrean pasien hari ini</div>
            <div class="d-flex align-items-center gap-1">
                <button class="btn btn-sm btn-white-outline py-1 px-2" disabled>Sebelumnya</button>
                <button class="btn btn-sm btn-emerald py-1 px-2.5">1</button>
                <button class="btn btn-sm btn-white-outline py-1 px-2.5">2</button>
                <button class="btn btn-sm btn-white-outline py-1 px-2.5">3</button>
                <button class="btn btn-sm btn-white-outline py-1 px-2">Selanjutnya</button>
            </div>
        </div>
    </div>
@endsection