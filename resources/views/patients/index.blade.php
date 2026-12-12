
@extends('layouts.app')

@section('title', 'Manajemen Pasien')

@section('content')

<div class="card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Manajemen Pasien</h2>
            <p class="text-muted mb-0">Kelola data pasien Rawat Jalan Pratama.</p>
        </div>
        <span class="badge bg-success">
            Total Pasien: {{ $patients->count() }}
        </span>
    </div>

    {{-- FORM INPUT PASIEN --}}
    <h5 class="mb-3">Input Data Pasien Baru</h5>

    <form action="{{ route('patients.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="medical_record_number" class="form-label">
                    Nomor Rekam Medis
                </label>
                <input
                    type="text"
                    name="medical_record_number"
                    id="medical_record_number"
                    value="{{ old('medical_record_number') }}"
                    placeholder="Contoh: RM-001"
                    class="form-control @error('medical_record_number') is-invalid @enderror"
                >
                @error('medical_record_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Nama Lengkap Pasien</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap pasien"
                    class="form-control @error('name') is-invalid @enderror"
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="emergency_contact" class="form-label">
                    Kontak Darurat
                </label>
                <input
                    type="text"
                    name="emergency_contact"
                    id="emergency_contact"
                    value="{{ old('emergency_contact') }}"
                    placeholder="Contoh: 08123456789"
                    class="form-control @error('emergency_contact') is-invalid @enderror"
                >
                @error('emergency_contact')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="address" class="form-label">Alamat Pasien</label>
                <textarea
                    name="address"
                    id="address"
                    rows="2"
                    placeholder="Masukkan alamat lengkap pasien"
                    class="form-control @error('address') is-invalid @enderror"
                >{{ old('address') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-person-plus"></i>
            Simpan Data Pasien
        </button>
    </form>
</div>

{{-- DAFTAR PASIEN --}}
<div class="card mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-1">Daftar Pasien</h5>
            <small class="text-muted">Data pasien yang telah terdaftar.</small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Rekam Medis</th>
                    <th>Nama Pasien</th>
                    <th>Alamat</th>
                    <th>Kontak Darurat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($patients as $patient)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <span class="fw-semibold">
                                {{ $patient->medical_record_number }}
                            </span>
                        </td>
                        <td>{{ $patient->name }}</td>
                        <td>{{ $patient->address }}</td>
                        <td>{{ $patient->emergency_contact }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a
                                    href="{{ route('patients.edit', $patient) }}"
                                    class="btn btn-sm btn-warning"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>

                                <form
                                    action="{{ route('patients.destroy', $patient) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data pasien ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada data pasien terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- RESET DATA PASIEN --}}
<div class="mt-4 text-end">
    <form
        action="{{ route('patients.reset') }}"
        method="POST"
        onsubmit="return confirm('PERINGATAN: Semua data pasien akan dihapus permanen. Lanjutkan?')"
    >
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger">
            <i class="bi bi-exclamation-triangle"></i>
            Reset Semua Data
        </button>
    </form>
</div>

@endsection
