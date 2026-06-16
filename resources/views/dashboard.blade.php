@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="mb-0 fw-bold">Dashboard Data Warehouse</h3>
        <p class="text-muted mb-0">Laporan analisis penjualan Toko Retail Online</p>
    </div>
    <form method="GET" action="{{ route('dashboard') }}" class="d-flex align-items-center gap-2">
        <label class="text-muted small mb-0"><i class="bi bi-funnel"></i> Slice Kategori:</label>
        <select name="kategori" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach ($kategoriList as $k)
                <option value="{{ $k }}" {{ $kategori === $k ? 'selected' : '' }}>{{ $k }}</option>
            @endforeach
        </select>
        @if ($kategori)
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </form>
</div>

@if ($kategori)
    <div class="alert alert-info py-2"><i class="bi bi-info-circle"></i> Operasi <strong>SLICE</strong> aktif: hanya menampilkan kategori <strong>{{ $kategori }}</strong>.</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="icon bg-success-subtle text-success"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="text-muted small">Total Pendapatan</div>
                    <div class="h5 mb-0 fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="icon bg-primary-subtle text-primary"><i class="bi bi-box-seam"></i></div>
                <div>
                    <div class="text-muted small">Total Unit Terjual</div>
                    <div class="h5 mb-0 fw-bold">{{ number_format($totalUnit, 0, ',', '.') }} unit</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="icon bg-warning-subtle text-warning"><i class="bi bi-receipt"></i></div>
                <div>
                    <div class="text-muted small">Jumlah Transaksi</div>
                    <div class="h5 mb-0 fw-bold">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Query 1: Total penjualan per produk --}}
    <div class="col-lg-6">
        <div class="card p-3 h-100">
            <h6 class="fw-bold"><i class="bi bi-bar-chart me-1 text-primary"></i> Total Penjualan per Produk</h6>
            <p class="text-muted small">Query 1 &mdash; perbandingan pendapatan antar produk</p>
            <canvas id="chartProduk" height="160"></canvas>
        </div>
    </div>

    {{-- Query 2: Tren penjualan per bulan --}}
    <div class="col-lg-6">
        <div class="card p-3 h-100">
            <h6 class="fw-bold"><i class="bi bi-graph-up me-1 text-success"></i> Tren Penjualan per Bulan</h6>
            <p class="text-muted small">Query 2 &mdash; tren pendapatan dari waktu ke waktu</p>
            <canvas id="chartBulan" height="160"></canvas>
        </div>
    </div>

    {{-- Query 1 detail tabel --}}
    <div class="col-lg-6">
        <div class="card p-3">
            <h6 class="fw-bold">Detail Penjualan per Produk</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>Produk</th><th class="text-end">Total Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse ($query1 as $row)
                            <tr>
                                <td>{{ $row->nama_produk }}</td>
                                <td class="text-end">{{ number_format($row->total_terjual, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($row->total_pendapatan, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">Tidak ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Query 3: Pelanggan dengan belanja tertinggi --}}
    <div class="col-lg-6">
        <div class="card p-3">
            <h6 class="fw-bold"><i class="bi bi-trophy me-1 text-warning"></i> Pelanggan dengan Belanja Tertinggi</h6>
            <p class="text-muted small">Query 3 &mdash; detail data pelanggan</p>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>#</th><th>Pelanggan</th><th class="text-end">Total Belanja</th><th class="text-end">Transaksi</th></tr></thead>
                    <tbody>
                        @forelse ($query3 as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $row->nama_pelanggan }}</td>
                                <td class="text-end">Rp {{ number_format($row->total_belanja, 0, ',', '.') }}</td>
                                <td class="text-end">{{ $row->jumlah_transaksi }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Tidak ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const dataProduk = {
        labels: @json($query1->pluck('nama_produk')),
        nilai: @json($query1->pluck('total_pendapatan')->map(fn($v) => (float) $v)),
    };
    const dataBulan = {
        labels: @json($query2->pluck('bulan_nama')),
        nilai: @json($query2->pluck('total_pendapatan')->map(fn($v) => (float) $v)),
    };

    const rupiah = (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v);

    new Chart(document.getElementById('chartProduk'), {
        type: 'bar',
        data: {
            labels: dataProduk.labels,
            datasets: [{
                label: 'Total Pendapatan',
                data: dataProduk.nilai,
                backgroundColor: '#4f46e5',
                borderRadius: 6,
            }],
        },
        options: {
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => rupiah(c.raw) } } },
            scales: { y: { ticks: { callback: (v) => rupiah(v) } } },
        },
    });

    new Chart(document.getElementById('chartBulan'), {
        type: 'line',
        data: {
            labels: dataBulan.labels,
            datasets: [{
                label: 'Total Pendapatan',
                data: dataBulan.nilai,
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22,163,74,.15)',
                fill: true,
                tension: .3,
                pointRadius: 4,
            }],
        },
        options: {
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => rupiah(c.raw) } } },
            scales: { y: { ticks: { callback: (v) => rupiah(v) } } },
        },
    });
</script>
@endpush
