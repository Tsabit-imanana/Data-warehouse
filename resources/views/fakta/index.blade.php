@extends('layouts.app')

@section('title', 'Fakta Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0 fw-bold"><i class="bi bi-receipt me-1"></i> Fakta Penjualan</h3>
        <p class="text-muted mb-0">Kelola data transaksi penjualan (fact_penjualan)</p>
    </div>
    <a href="{{ route('fakta.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Tambah Transaksi</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produk</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Total Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->id_penjualan }}</td>
                        <td>{{ $item->produk?->nama_produk ?? '-' }}</td>
                        <td>{{ $item->pelanggan?->nama_pelanggan ?? '-' }}</td>
                        <td>{{ $item->waktu?->tanggal?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-end">{{ $item->jumlah }}</td>
                        <td class="text-end">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="{{ route('fakta.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('fakta.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection
