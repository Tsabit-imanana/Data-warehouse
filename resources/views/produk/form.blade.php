@extends('layouts.app')

@section('title', $item->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
@php $isEdit = $item->exists; @endphp
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold"><i class="bi bi-box-seam me-1"></i> {{ $isEdit ? 'Edit' : 'Tambah' }} Produk</h3>
    <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card p-4" style="max-width: 640px;">
    <form action="{{ $isEdit ? route('produk.update', $item) : route('produk.store') }}" method="POST">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Kode Produk</label>
            <input type="text" name="kode_produk" class="form-control" value="{{ old('kode_produk', $item->kode_produk) }}" placeholder="contoh: P006" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $item->nama_produk) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control" list="kategoriOptions" value="{{ old('kategori', $item->kategori) }}" placeholder="Elektronik / Pakaian / Aksesoris" required>
            <datalist id="kategoriOptions">
                <option value="Elektronik"></option>
                <option value="Pakaian"></option>
                <option value="Aksesoris"></option>
                <option value="Makanan"></option>
            </datalist>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" step="0.01" min="0" name="harga" class="form-control" value="{{ old('harga', $item->harga) }}" required>
            </div>
        </div>
        <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Simpan</button>
    </form>
</div>
@endsection
