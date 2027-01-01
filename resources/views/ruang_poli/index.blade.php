@extends('layouts.app')
@section('title', 'Data Ruang Poliklinik')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="m-0">Modul Ruang Poliklinik</h4>
    <a href="{{ route('ruang-poli.create') }}" class="btn btn-primary">+ Tambah Ruangan</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle m-0">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Ruangan</th>
                    <th>Jenis Poli</th>
                    <th>Gedung / Lantai</th>
                    <th>Inventaris Alat Medis</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ruang as $r)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $r->kode_ruangan }}</td>
                        <td>{{ $r->nama_ruangan }}</td>
                        <td>{{ $r->jenis_poli }}</td>
                        <td>{{ $r->gedung }} / Lt. {{ $r->lantai }}</td>
                        <td>{{ $r->inventaris_alat ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $r->status == 'Aktif' ? 'success' : ($r->status == 'Perbaikan' ? 'warning' : 'secondary') }}">
                                {{ $r->status }}
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('ruang-poli.edit', $r) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('ruang-poli.destroy', $r) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection