@extends('layouts.app')

@section('title', 'Dimensi Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0 fw-bold"><i class="bi bi-people me-1"></i> Dimensi Pelanggan</h3>
        <p class="text-muted mb-0">Kelola data master pelanggan (dim_pelanggan)</p>
    </div>
    <a href="{{ route('pelanggan.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Tambah Pelanggan</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kode</th>
                    <th>Nama Pelanggan</th>
                    <th>Jenis Kelamin</th>
                    <th>Kota</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->id_pelanggan }}</td>
                        <td><span class="badge bg-secondary">{{ $item->kode_pelanggan }}</span></td>
                        <td>{{ $item->nama_pelanggan }}</td>
                        <td>{{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td>{{ $item->kota }}</td>
                        <td class="text-center">
                            <a href="{{ route('pelanggan.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('pelanggan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pelanggan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection
