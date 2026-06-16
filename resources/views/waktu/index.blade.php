@extends('layouts.app')

@section('title', 'Dimensi Waktu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0 fw-bold"><i class="bi bi-calendar3 me-1"></i> Dimensi Waktu</h3>
        <p class="text-muted mb-0">Kelola data hari untuk kebutuhan dimensi waktu (dim_waktu)</p>
    </div>
    <a href="{{ route('waktu.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Tambah Data Hari</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Tahun</th>
                    <th>Bulan</th>
                    <th>Nama Bulan</th>
                    <th>Kuartal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->id_waktu }}</td>
                        <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $item->tahun }}</td>
                        <td>{{ $item->bulan }}</td>
                        <td>{{ $item->bulan_nama }}</td>
                        <td><span class="badge bg-info text-dark">Q{{ $item->kuartal }}</span></td>
                        <td class="text-center">
                            <form action="{{ route('waktu.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data waktu ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data waktu</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection
