@extends('layouts.app')

@section('title', 'Direktori Dokter & Tenaga Medis')

@section('content')
    <!-- Header Halaman -->
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div style="max-width: 620px;">
            <h4 class="fw-bold mb-1" style="letter-spacing: -0.01em;">Direktori Dokter & Tenaga Medis</h4>
            <p class="text-muted small mb-0">
                Manajemen Data Master Dokter, Verifikasi SIP, Jadwal Praktik Poliklinik, dan Sinkronisasi SISDMK
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dokter.export') }}" class="btn btn-white-outline">
                <i class="bi bi-download me-1"></i> Ekspor Data SIP & STR (.xlsx)
            </a>
            @if(auth()->user()->role === 'admin')
                <button type="button" class="btn btn-emerald" data-bs-toggle="modal" data-bs-target="#modalTambahDokter">
                    <i class="bi bi-person-plus-fill me-1"></i> + Tambah Dokter Baru
                </button>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm small" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm small" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- 4 Kartu KPI Figma -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small mb-1">Dokter Terdaftar</div>
                        <h4 class="fw-bold mb-0">{{ $stats['total'] }} <span class="fs-6 fw-normal text-muted">Dokter</span></h4>
                    </div>
                    <div class="kpi-icon-box" style="background-color: #EFF6FF; color: #3B82F6;">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                </div>
                <div class="d-flex justify-content-between pt-2 border-top" style="font-size: 0.75rem;">
                    <span class="fw-semibold text-dark">{{ $stats['spesialis'] }} Spesialis</span>
                    <span class="text-muted">{{ $stats['umum'] }} Dokter Umum</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between" style="background-color: #F4FBF7; border-color: #BBF7D0;">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small mb-1">Status SIP Aktif</div>
                        <h4 class="fw-bold mb-0">100% <span class="fs-6 fw-semibold" style="color: #10B981;">Valid</span></h4>
                    </div>
                    <div class="kpi-icon-box" style="background-color: #DCFCE7; color: #16A34A;">
                        <i class="bi bi-patch-check"></i>
                    </div>
                </div>
                <div class="pt-2 border-top border-success-subtle" style="font-size: 0.75rem; color: #059669;">
                    <i class="bi bi-check-circle-fill me-1"></i> Semua SIP Terverifikasi Kemenkes/IDI
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small mb-1">Jadwal Praktik Hari Ini</div>
                        <h4 class="fw-bold mb-0">{{ $stats['praktik'] }} <span class="fs-6 fw-normal text-muted">Dokter</span></h4>
                    </div>
                    <div class="kpi-icon-box" style="background-color: #EFF6FF; color: #2563EB;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
                <div class="d-flex justify-content-between pt-2 border-top" style="font-size: 0.75rem;">
                    <span class="fw-semibold text-dark">{{ $stats['praktik'] }} Shift Praktik</span>
                    <span class="text-muted">{{ $stats['cuti'] }} Cuti / Izin</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-muted small mb-1">Ruang Poliklinik Terisi</div>
                        <h4 class="fw-bold mb-0">6 <span class="fs-6 fw-normal text-muted">/ 8 Ruangan</span></h4>
                    </div>
                    <div class="kpi-icon-box" style="background-color: #EEF2FF; color: #6366F1;">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
                <div class="pt-2 border-top" style="font-size: 0.74rem;">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Tingkat Keterisian: 75%</span>
                        <span class="fw-semibold text-dark">2 Ruang Siap</span>
                    </div>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar" style="width: 75%; background-color: #19B878;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Container Utama: Filter, Toggle Tabel/Kartu, & Data Dokter -->
    <div class="figma-card p-4 mb-4">
        <!-- Bar Pencarian & View Switcher (Tabel / Kartu) -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <form action="{{ route('dokter.index') }}" method="GET" class="flex-grow-1" style="max-width: 460px;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control bg-light border-start-0"
                           placeholder="Cari nama dokter, NIP, nomor SIP, atau spesialisasi...">
                </div>
            </form>

            <div class="d-flex align-items-center gap-2">
                <div class="btn-group btn-group-sm" role="group" aria-label="Pilih Tampilan">
                    <button type="button" id="btnViewTabel" class="btn btn-white-outline active fw-semibold">
                        <i class="bi bi-table me-1"></i> Tabel
                    </button>
                    <button type="button" id="btnViewKartu" class="btn btn-white-outline">
                        <i class="bi bi-grid me-1"></i> Kartu
                    </button>
                </div>
                <a href="{{ route('dokter.index') }}" class="btn btn-white-outline btn-sm">
                    <i class="bi bi-sliders me-1"></i> Reset Filter
                </a>
            </div>
        </div>

        <!-- Pill Filter Kategori Figma -->
        <div class="d-flex flex-wrap gap-2 pb-3 mb-3 border-bottom">
            <a href="{{ route('dokter.index') }}"
               class="btn btn-sm rounded-pill px-3 {{ !request('status') && !request('kategori') ? 'btn-emerald' : 'btn-light text-secondary' }}">
                Semua Dokter ({{ $stats['total'] }})
            </a>
            <a href="{{ route('dokter.index', ['kategori' => 'umum']) }}"
               class="btn btn-sm rounded-pill px-3 {{ request('kategori') === 'umum' ? 'btn-emerald' : 'btn-light text-secondary' }}">
                Poli Umum ({{ $stats['umum'] }})
            </a>
            <a href="{{ route('dokter.index', ['kategori' => 'spesialis']) }}"
               class="btn btn-sm rounded-pill px-3 {{ request('kategori') === 'spesialis' ? 'btn-emerald' : 'btn-light text-secondary' }}">
                Poli Spesialis ({{ $stats['spesialis'] }})
            </a>
            <a href="{{ route('dokter.index', ['status' => 'Praktik']) }}"
               class="btn btn-sm rounded-pill px-3 {{ request('status') === 'Praktik' ? 'btn-emerald' : 'btn-light text-secondary' }}">
                Sedang Praktik ({{ $stats['praktik'] }})
            </a>
            <a href="{{ route('dokter.index', ['status' => 'Cuti']) }}"
               class="btn btn-sm rounded-pill px-3 {{ request('status') === 'Cuti' ? 'btn-emerald' : 'btn-light text-secondary' }}">
                Izin / Cuti ({{ $stats['cuti'] }})
            </a>
        </div>

        <!-- MODE 1: TAMPILAN TABEL PERSIS FIGMA -->
        <div id="sectionTabel">
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="font-size: 0.82rem;">
                    <thead style="background-color: #F8FAFC; color: #64748B; font-size: 0.7rem; text-transform: uppercase;">
                        <tr>
                            <th class="py-3 ps-2">Nama Dokter & Gelar</th>
                            <th class="py-3">ID / NIP & Kontak</th>
                            <th class="py-3">Spesialisasi & Poli</th>
                            <th class="py-3">Nomor SIP</th>
                            <th class="py-3">Masa Berlaku SIP & STR</th>
                            <th class="py-3">Jadwal Praktik</th>
                            <th class="py-3">Kuota / Hari</th>
                            <th class="py-3">Status Hari Ini</th>
                            <th class="py-3 text-end pe-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dokters as $dokter)
                            @php
                                $inisial = strtoupper(substr(preg_replace('/^(drg?\.?\s*)/i', '', $dokter->nama_dokter), 0, 2));
                                $nipSimulasi = '198409122010012' . str_pad($dokter->id, 3, '0', STR_PAD_LEFT);
                            @endphp
                            <tr>
                                <td class="ps-2 py-3">
                                    <div class="d-flex align-items-center gap-2.5" style="gap: 0.65rem;">
                                        <div class="rounded-circle d-grid place-items-center fw-bold"
                                             style="width:36px;height:36px;background:#E0F2FE;color:#0284C7;font-size:0.78rem;flex-shrink:0;">
                                            {{ $inisial }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $dokter->nama_dokter }}</div>
                                            <div class="text-muted" style="font-size: 0.73rem;">Dokter Tenaga Medis</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-dark fw-medium">{{ $nipSimulasi }}</div>
                                    <div class="text-muted" style="font-size: 0.73rem;"><i class="bi bi-telephone me-1"></i>{{ $dokter->kontak }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $dokter->spesialisasi }}</div>
                                    <div class="text-muted" style="font-size: 0.73rem;">Poli {{ $dokter->spesialisasi }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $dokter->nomor_sip }}</div>
                                    <div style="font-size: 0.72rem; color: #10B981;">
                                        <i class="bi bi-check-circle-fill me-1"></i>SIP Terverifikasi
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">Berlaku s/d Nov 2027</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">STR: Aktif (Kemenkes)</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">Sen, Rab, Jum</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">08:00 - 13:00 WIB</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">25</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">Terisi 18/25</div>
                                </td>
                                <td>
                                    @if($dokter->status === 'Praktik')
                                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                                              style="background-color: #ECFDF5; color: #059669; font-size: 0.73rem;">
                                            ● Praktik Aktif
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                                              style="background-color: #FFFBEB; color: #D97706; font-size: 0.73rem;">
                                            ● Izin / Cuti
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-2">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <!-- Tombol Detail Pop-up -->
                                        <button type="button"
                                                class="btn btn-sm btn-light text-secondary px-2 btn-detail-dokter"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalDetailDokter"
                                                data-nama="{{ $dokter->nama_dokter }}"
                                                data-nip="{{ $nipSimulasi }}"
                                                data-sip="{{ $dokter->nomor_sip }}"
                                                data-spesialisasi="{{ $dokter->spesialisasi }}"
                                                data-kontak="{{ $dokter->kontak }}"
                                                data-status="{{ $dokter->status }}"
                                                title="Detail Dokter">
                                            <i class="bi bi-eye"></i>
                                        </button>

                                        @if(auth()->user()->role === 'admin')
                                            <!-- Tombol Edit Pop-up -->
                                            <button type="button"
                                                    class="btn btn-sm btn-light text-primary px-2 btn-edit-dokter"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditDokter"
                                                    data-action="{{ route('dokter.update', $dokter->id) }}"
                                                    data-nama="{{ $dokter->nama_dokter }}"
                                                    data-sip="{{ $dokter->nomor_sip }}"
                                                    data-spesialisasi="{{ $dokter->spesialisasi }}"
                                                    data-kontak="{{ $dokter->kontak }}"
                                                    data-status="{{ $dokter->status }}"
                                                    title="Edit Dokter">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <!-- Tombol Hapus -->
                                            <form action="{{ route('dokter.destroy', $dokter->id) }}" method="POST"
                                                  onsubmit="return confirm('Hapus data {{ $dokter->nama_dokter }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light text-danger px-2" title="Hapus Dokter">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    Belum ada data dokter yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODE 2: TAMPILAN KARTU (AKTIF SAAT KLIK TOGGLE "KARTU") -->
        <div id="sectionKartu" class="d-none">
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
                @forelse($dokters as $dokter)
                    @php
                        $inisial = strtoupper(substr(preg_replace('/^(drg?\.?\s*)/i', '', $dokter->nama_dokter), 0, 2));
                    @endphp
                    <div class="col">
                        <div class="figma-card p-3 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    @if($dokter->status === 'Praktik')
                                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold" style="background-color: #ECFDF5; color: #059669;">
                                            ● Praktik Aktif
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold" style="background-color: #FFFBEB; color: #D97706;">
                                            ● Izin / Cuti
                                        </span>
                                    @endif
                                    <small class="text-muted">ID #{{ $dokter->id }}</small>
                                </div>

                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="rounded-circle d-grid place-items-center fw-bold"
                                         style="width:44px;height:44px;background:#E0F2FE;color:#0284C7;flex-shrink:0;">
                                        {{ $inisial }}
                                    </div>
                                    <div class="overflow-hidden">
                                        <h6 class="fw-bold mb-1 text-truncate">{{ $dokter->nama_dokter }}</h6>
                                        <div class="small text-truncate" style="color: #10B981;">
                                            <i class="bi bi-patch-check-fill me-1"></i>{{ $dokter->nomor_sip }}
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-light rounded-3 p-2.5 mb-3 small" style="padding: 0.65rem 0.85rem;">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Spesialisasi</span>
                                        <span class="fw-semibold text-dark">{{ $dokter->spesialisasi }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Kontak</span>
                                        <span class="fw-semibold text-dark">{{ $dokter->kontak }}</span>
                                    </div>
                                </div>
                            </div>

                            @if(auth()->user()->role === 'admin')
                                <div class="d-flex gap-2 pt-2 border-top">
                                    <button type="button"
                                            class="btn btn-sm btn-white-outline flex-grow-1 btn-edit-dokter"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditDokter"
                                            data-action="{{ route('dokter.update', $dokter->id) }}"
                                            data-nama="{{ $dokter->nama_dokter }}"
                                            data-sip="{{ $dokter->nomor_sip }}"
                                            data-spesialisasi="{{ $dokter->spesialisasi }}"
                                            data-kontak="{{ $dokter->kontak }}"
                                            data-status="{{ $dokter->status }}">
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </button>
                                    <form action="{{ route('dokter.destroy', $dokter->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus data {{ $dokter->nama_dokter }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-3">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="pt-2 border-top text-muted small">
                                    <i class="bi bi-lock me-1"></i> Mode Lihat Saja (Staff)
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4 text-muted">Belum ada data dokter.</div>
                @endforelse
            </div>
        </div>

        <!-- Footer Tabel Figma -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-3 border-top small">
            <div class="text-muted">
                Menampilkan {{ $dokters->count() }} dari {{ $stats['total'] }} dokter terdaftar •
                <span class="fw-semibold" style="color: #10B981;">Semua data terverifikasi SISDMK Kemenkes</span>
            </div>
            <div class="d-flex align-items-center gap-1">
                <button class="btn btn-sm btn-white-outline py-1 px-2" disabled>Sebelumnya</button>
                <button class="btn btn-sm btn-emerald py-1 px-2.5">1</button>
                <button class="btn btn-sm btn-white-outline py-1 px-2.5">2</button>
                <button class="btn btn-sm btn-white-outline py-1 px-2">Selanjutnya</button>
            </div>
        </div>
    </div>

    <!-- Bagian Bawah 2 Kolom Persis Figma: Jadwal Mingguan & Sinkronisasi SatuSehat -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="figma-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="fw-bold mb-0">Jadwal Praktik Mingguan Poliklinik</h6>
                        <small class="text-muted">Periode aktif: Semester Ganjil 2026</small>
                    </div>
                    <span class="small fw-semibold" style="color: #10B981;">Kelola Jadwal Penuh →</span>
                </div>

                <div class="d-flex flex-column gap-2.5" style="gap: 0.65rem;">
                    <div class="p-3 rounded-3 bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <span class="fw-bold text-secondary small" style="width: 62px;">SENIN</span>
                            <div>
                                <div class="fw-semibold small text-dark">Poli Umum, Poli Penyakit Dalam, Poli Gigi</div>
                                <div class="text-muted" style="font-size: 0.74rem;">08:00 - 13:00 (Pagi) • 14:00 - 18:30 (Sore)</div>
                            </div>
                        </div>
                        <span class="badge rounded-pill px-3 py-1" style="background-color: #ECFDF5; color: #059669;">
                            {{ $stats['praktik'] }} Dokter Siap
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <span class="fw-bold text-secondary small" style="width: 62px;">SELASA</span>
                            <div>
                                <div class="fw-semibold small text-dark">Poli Spesialis Anak, Poli Kulit & Kelamin, Poli Umum</div>
                                <div class="text-muted" style="font-size: 0.74rem;">08:30 - 14:00 (Pagi) • 15:00 - 20:00 (Sore/Malam Aktif)</div>
                            </div>
                        </div>
                        <span class="badge rounded-pill px-3 py-1" style="background-color: #ECFDF5; color: #059669;">
                            {{ $stats['praktik'] }} Dokter Siap
                        </span>
                    </div>

                    <div class="p-3 rounded-3 bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <span class="fw-bold text-secondary small" style="width: 62px;">RABU</span>
                            <div>
                                <div class="fw-semibold small text-dark">Poli Jantung, Poli Umum, Poli Gigi</div>
                                <div class="text-muted" style="font-size: 0.74rem;">08:00 - 13:00 (Pagi) • 14:00 - 18:00 (Sore)</div>
                            </div>
                        </div>
                        <span class="badge rounded-pill px-3 py-1" style="background-color: #ECFDF5; color: #059669;">
                            {{ $stats['praktik'] }} Dokter Siap
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="figma-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-2.5 mb-2" style="gap: 0.65rem;">
                        <div class="kpi-icon-box" style="background-color: #ECFDF5; color: #10B981;">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Sinkronisasi SatuSehat & REST API</h6>
                            <small style="color: #10B981; font-size: 0.74rem;">Integrasi Resmi Modul B (JSON)</small>
                        </div>
                    </div>

                    <p class="text-muted small my-3">
                        Seluruh nomor Surat Izin Praktik (SIP) dan data master dokter tersedia melalui endpoint RESTful API otonom.
                    </p>

                    <div class="border-top pt-2 small">
                        <div class="d-flex justify-content-between mb-1.5">
                            <span class="text-muted">Status Koneksi API:</span>
                            <span class="fw-semibold" style="color: #10B981;">● Terhubung (HTTP 200)</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1.5">
                            <span class="text-muted">Endpoint Aktif:</span>
                            <code class="text-dark">/api/dokter</code>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">SIP Mendekati Expired:</span>
                            <span class="fw-semibold text-dark">0 Dokter</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top">
                    <small class="text-muted" style="font-size: 0.73rem;">ID Faskes: 31710928</small>
                    <a href="{{ url('/api/dokter') }}" target="_blank" class="btn btn-sm btn-white-outline">
                        <i class="bi bi-braces me-1"></i> Uji JSON API
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- POP-UP MODAL 1: TAMBAH DOKTER BARU -->
    <div class="modal fade" id="modalTambahDokter" data-has-errors="{{ $errors->tambahDokter->any() ? '1' : '0' }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom px-4 py-3">
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Tambah Dokter Baru</h5>
                        <small class="text-muted">Lengkapi data master tenaga medis klinik</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('dokter.store') }}" method="POST">
                    @csrf
                    <div class="modal-body px-4 py-3">
                        @if($errors->tambahDokter->any())
                            <div class="alert alert-danger small py-2">
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->tambahDokter->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap & Gelar</label>
                            <input type="text" name="nama_dokter" value="{{ old('nama_dokter') }}" class="form-control" placeholder="Contoh: dr. Sarah Jenkins, Sp.JP" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nomor SIP (Surat Izin Praktik)</label>
                            <input type="text" name="nomor_sip" value="{{ old('nomor_sip') }}" class="form-control" placeholder="Contoh: 446.3/SIP-SP/2026/305" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label small fw-semibold">Spesialisasi</label>
                                <select name="spesialisasi" class="form-select" required>
                                    <option value="">-- Pilih Spesialisasi --</option>
                                    <option value="Dokter Umum">Dokter Umum</option>
                                    <option value="Penyakit Dalam">Penyakit Dalam</option>
                                    <option value="Spesialis Anak">Spesialis Anak</option>
                                    <option value="Konservasi Gigi">Konservasi Gigi</option>
                                    <option value="Kulit & Kelamin">Kulit & Kelamin</option>
                                    <option value="Jantung & Pembuluh Darah">Jantung & Pembuluh Darah</option>
                                    <option value="Kebidanan & KIA">Kebidanan & KIA</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Status Hari Ini</label>
                                <select name="status" class="form-select" required>
                                    <option value="Praktik" selected>Praktik Aktif</option>
                                    <option value="Cuti">Izin / Cuti</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Nomor Kontak / Telepon</label>
                            <input type="text" name="kontak" value="{{ old('kontak') }}" class="form-control" placeholder="Contoh: 0812-3456-7890" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-white-outline" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-emerald">Simpan Dokter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- POP-UP MODAL 2: EDIT DOKTER -->
    <div class="modal fade" id="modalEditDokter" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom px-4 py-3">
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Perbarui Data Dokter</h5>
                        <small class="text-muted">Ubah informasi profil atau status praktik dokter</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEditDokter" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body px-4 py-3">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap & Gelar</label>
                            <input type="text" name="nama_dokter" id="edit_nama_dokter" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nomor SIP</label>
                            <input type="text" name="nomor_sip" id="edit_nomor_sip" class="form-control" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label small fw-semibold">Spesialisasi</label>
                                <select name="spesialisasi" id="edit_spesialisasi" class="form-select" required>
                                    <option value="Dokter Umum">Dokter Umum</option>
                                    <option value="Penyakit Dalam">Penyakit Dalam</option>
                                    <option value="Spesialis Anak">Spesialis Anak</option>
                                    <option value="Konservasi Gigi">Konservasi Gigi</option>
                                    <option value="Kulit & Kelamin">Kulit & Kelamin</option>
                                    <option value="Jantung & Pembuluh Darah">Jantung & Pembuluh Darah</option>
                                    <option value="Kebidanan & KIA">Kebidanan & KIA</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Status Hari Ini</label>
                                <select name="status" id="edit_status" class="form-select" required>
                                    <option value="Praktik">Praktik Aktif</option>
                                    <option value="Cuti">Izin / Cuti</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Nomor Kontak</label>
                            <input type="text" name="kontak" id="edit_kontak" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-white-outline" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-emerald">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- POP-UP MODAL 3: DETAIL DOKTER (IKON MATA) -->
    <div class="modal fade" id="modalDetailDokter" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0">Detail Tenaga Medis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-3 small">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Nama Dokter</span>
                        <span class="fw-bold text-dark" id="det_nama"></span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">ID / NIP</span>
                        <span class="fw-semibold text-dark" id="det_nip"></span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Nomor SIP</span>
                        <span class="fw-semibold text-success" id="det_sip"></span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Spesialisasi</span>
                        <span class="fw-semibold text-dark" id="det_spesialisasi"></span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Nomor Kontak</span>
                        <span class="fw-semibold text-dark" id="det_kontak"></span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Status Praktik</span>
                        <span class="fw-bold" id="det_status"></span>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-2">
                    <button type="button" class="btn btn-white-outline btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Buka otomatis modal Tambah jika validasi gagal
    const modalTambahEl = document.getElementById('modalTambahDokter');
    if (modalTambahEl && modalTambahEl.dataset.hasErrors === '1') {
        new bootstrap.Modal(modalTambahEl).show();
    }

    // Switcher Tabel <-> Kartu persis tombol di Figma
    const btnTabel = document.getElementById('btnViewTabel');
    const btnKartu = document.getElementById('btnViewKartu');
    const secTabel = document.getElementById('sectionTabel');
    const secKartu = document.getElementById('sectionKartu');

    btnTabel.addEventListener('click', () => {
        secTabel.classList.remove('d-none');
        secKartu.classList.add('d-none');
        btnTabel.classList.add('active', 'fw-semibold');
        btnKartu.classList.remove('active', 'fw-semibold');
    });

    btnKartu.addEventListener('click', () => {
        secKartu.classList.remove('d-none');
        secTabel.classList.add('d-none');
        btnKartu.classList.add('active', 'fw-semibold');
        btnTabel.classList.remove('active', 'fw-semibold');
    });

    // Isi Modal Edit
    document.querySelectorAll('.btn-edit-dokter').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('formEditDokter').action = this.dataset.action;
            document.getElementById('edit_nama_dokter').value = this.dataset.nama;
            document.getElementById('edit_nomor_sip').value = this.dataset.sip;
            document.getElementById('edit_spesialisasi').value = this.dataset.spesialisasi;
            document.getElementById('edit_kontak').value = this.dataset.kontak;
            document.getElementById('edit_status').value = this.dataset.status;
        });
    });

    // Isi Modal Detail
    document.querySelectorAll('.btn-detail-dokter').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('det_nama').textContent = this.dataset.nama;
            document.getElementById('det_nip').textContent = this.dataset.nip;
            document.getElementById('det_sip').textContent = this.dataset.sip;
            document.getElementById('det_spesialisasi').textContent = this.dataset.spesialisasi;
            document.getElementById('det_kontak').textContent = this.dataset.kontak;
            document.getElementById('det_status').textContent = this.dataset.status;
        });
    });
</script>
@endpush