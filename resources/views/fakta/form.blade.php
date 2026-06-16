@extends('layouts.app')

@section('title', $item->exists ? 'Edit Transaksi' : 'Tambah Transaksi')

@section('content')
@php $isEdit = $item->exists; @endphp
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold"><i class="bi bi-receipt me-1"></i> {{ $isEdit ? 'Edit' : 'Tambah' }} Transaksi</h3>
    <a href="{{ route('fakta.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card p-4" style="max-width: 720px;">
    <form action="{{ $isEdit ? route('fakta.update', $item) : route('fakta.store') }}" method="POST">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Produk</label>
            <select name="id_produk" id="id_produk" class="form-select" required>
                <option value="">-- Pilih Produk --</option>
                @foreach ($produkList as $p)
                    <option value="{{ $p->id_produk }}" data-harga="{{ $p->harga }}"
                        {{ (string) old('id_produk', $item->id_produk) === (string) $p->id_produk ? 'selected' : '' }}>
                        {{ $p->nama_produk }} ({{ $p->kategori }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Pelanggan</label>
            <select name="id_pelanggan" class="form-select" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach ($pelangganList as $c)
                    <option value="{{ $c->id_pelanggan }}"
                        {{ (string) old('id_pelanggan', $item->id_pelanggan) === (string) $c->id_pelanggan ? 'selected' : '' }}>
                        {{ $c->nama_pelanggan }} - {{ $c->kota }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Waktu (Tanggal)</label>
            <select name="id_waktu" class="form-select" required>
                <option value="">-- Pilih Tanggal --</option>
                @foreach ($waktuList as $w)
                    <option value="{{ $w->id_waktu }}"
                        {{ (string) old('id_waktu', $item->id_waktu) === (string) $w->id_waktu ? 'selected' : '' }}>
                        {{ $w->tanggal->format('d-m-Y') }} ({{ $w->bulan_nama }} {{ $w->tahun }})
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Tanggal harus terdaftar di Dimensi Waktu terlebih dahulu.</small>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" min="1" name="jumlah" id="jumlah" class="form-control" value="{{ old('jumlah', $item->jumlah ?? 1) }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Harga Satuan</label>
                <input type="number" step="0.01" min="0" name="harga_satuan" id="harga_satuan" class="form-control" value="{{ old('harga_satuan', $item->harga_satuan) }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Total Harga</label>
                <input type="text" id="total_harga" class="form-control bg-light" value="{{ old('total_harga', $item->total_harga) }}" readonly>
            </div>
        </div>
        <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Simpan</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const selProduk = document.getElementById('id_produk');
    const inJumlah = document.getElementById('jumlah');
    const inHarga = document.getElementById('harga_satuan');
    const outTotal = document.getElementById('total_harga');

    function hitungTotal() {
        const total = (parseFloat(inJumlah.value) || 0) * (parseFloat(inHarga.value) || 0);
        outTotal.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }

    selProduk.addEventListener('change', function () {
        const harga = this.options[this.selectedIndex]?.dataset.harga;
        if (harga) { inHarga.value = harga; }
        hitungTotal();
    });
    inJumlah.addEventListener('input', hitungTotal);
    inHarga.addEventListener('input', hitungTotal);
    hitungTotal();
</script>
@endpush
