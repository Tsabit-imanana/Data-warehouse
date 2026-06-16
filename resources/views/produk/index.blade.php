@extends('layouts.app')

@section('title', 'Dimensi Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0 fw-bold"><i class="bi bi-box-seam me-1"></i> Dimensi Produk</h3>
        <p class="text-muted mb-0">Kelola data master produk (dim_produk)</p>
    </div>
    <a href="{{ route('produk.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->id_produk }}</td>
                        <td><span class="badge bg-secondary">{{ $item->kode_produk }}</span></td>
                        <td>{{ $item->nama_produk }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td class="text-end">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="{{ route('produk.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('produk.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data produk</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection
