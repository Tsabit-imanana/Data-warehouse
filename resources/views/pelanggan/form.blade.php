@extends('layouts.app')

@section('title', $item->exists ? 'Edit Pelanggan' : 'Tambah Pelanggan')

@section('content')
@php $isEdit = $item->exists; @endphp
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold"><i class="bi bi-people me-1"></i> {{ $isEdit ? 'Edit' : 'Tambah' }} Pelanggan</h3>
    <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card p-4" style="max-width: 640px;">
    <form action="{{ $isEdit ? route('pelanggan.update', $item) : route('pelanggan.store') }}" method="POST">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Kode Pelanggan</label>
            <input type="text" name="kode_pelanggan" class="form-control" value="{{ old('kode_pelanggan', $item->kode_pelanggan) }}" placeholder="contoh: C006" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan', $item->nama_pelanggan) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="L" {{ old('jenis_kelamin', $item->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $item->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Kota</label>
            <input type="text" name="kota" class="form-control" value="{{ old('kota', $item->kota) }}" required>
        </div>
        <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Simpan</button>
    </form>
</div>
@endsection
