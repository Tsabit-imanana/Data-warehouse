@extends('layouts.app')

@section('title', 'Tambah Data Hari')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold"><i class="bi bi-calendar3 me-1"></i> Tambah Data Hari</h3>
    <a href="{{ route('waktu.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card p-4" style="max-width: 640px;">
    <p class="text-muted small">Pilih tanggal, kolom <strong>tahun, bulan, nama bulan,</strong> dan <strong>kuartal</strong> akan dihasilkan otomatis oleh sistem.</p>
    <form action="{{ route('waktu.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
        </div>
        <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Simpan</button>
    </form>
</div>
@endsection
