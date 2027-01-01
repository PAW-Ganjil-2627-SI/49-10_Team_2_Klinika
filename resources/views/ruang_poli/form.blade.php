@extends('layouts.app')
@section('title', $ruang->exists ? 'Edit Ruangan' : 'Tambah Ruangan')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">{{ $ruang->exists ? 'Edit' : 'Tambah' }} Ruang Poliklinik</div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $ruang->exists ? route('ruang-poli.update', $ruang) : route('ruang-poli.store') }}" method="POST">
            @csrf
            @if ($ruang->exists) @method('PUT') @endif

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kode Ruangan</label>
                    <input type="text" name="kode_ruangan" class="form-control"
                           value="{{ old('kode_ruangan', $ruang->kode_ruangan) }}" placeholder="PG-01">
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Nama Ruangan</label>
                    <input type="text" name="nama_ruangan" class="form-control"
                           value="{{ old('nama_ruangan', $ruang->nama_ruangan) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jenis Poli</label>
                    <select name="jenis_poli" class="form-select">
                        @foreach (['Poli Umum', 'Poli Gigi'] as $j)
                            <option value="{{ $j }}" @selected(old('jenis_poli', $ruang->jenis_poli) == $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label">Gedung</label>
                    <input type="text" name="gedung" class="form-control"
                           value="{{ old('gedung', $ruang->gedung) }}" placeholder="Gedung A">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Lantai</label>
                    <input type="number" name="lantai" class="form-control" min="1"
                           value="{{ old('lantai', $ruang->lantai ?? 1) }}">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Inventaris Alat Medis</label>
                    <textarea name="inventaris_alat" rows="3" class="form-control"
                              placeholder="Contoh: Dental unit 1, Autoclave 1, Tensimeter 2">{{ old('inventaris_alat', $ruang->inventaris_alat) }}</textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach (['Aktif', 'Perbaikan', 'Nonaktif'] as $s)
                            <option value="{{ $s }}" @selected(old('status', $ruang->status ?? 'Aktif') == $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('ruang-poli.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection