<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data Warehouse') &mdash; DW Toko Retail Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --brand: #4f46e5; --brand-dark: #3730a3; }
        body { background: #f1f5f9; }
        .navbar-brand { font-weight: 700; letter-spacing: .3px; }
        .sidebar {
            background: linear-gradient(180deg, var(--brand), var(--brand-dark));
            min-height: calc(100vh - 56px);
        }
        .sidebar .nav-link { color: rgba(255,255,255,.8); border-radius: .5rem; margin-bottom: .25rem; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.12); color: #fff; }
        .sidebar .nav-link.active { background: rgba(255,255,255,.2); color: #fff; font-weight: 600; }
        .sidebar .nav-header { color: rgba(255,255,255,.55); font-size: .72rem; text-transform: uppercase; letter-spacing: .08em; padding: .75rem .75rem .25rem; }
        .card { border: none; border-radius: 1rem; box-shadow: 0 4px 20px rgba(0,0,0,.05); }
        .stat-card .icon { width: 48px; height: 48px; border-radius: .75rem; display: grid; place-items: center; font-size: 1.4rem; }
        .table thead th { background: #f8fafc; font-size: .8rem; text-transform: uppercase; letter-spacing: .03em; color: #64748b; }
        .btn-brand { background: var(--brand); border-color: var(--brand); color: #fff; }
        .btn-brand:hover { background: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark sticky-top" style="background: var(--brand-dark);">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-database-fill-gear me-1"></i> DW Toko Retail Online
            </a>
            <span class="navbar-text text-white-50 small d-none d-md-inline">Tugas UAS Data Warehouse</span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2 sidebar p-3">
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-bar-chart-line me-2"></i> Dashboard
                    </a>
                    <div class="nav-header">CRUD Dimensi</div>
                    <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">
                        <i class="bi bi-box-seam me-2"></i> Dimensi Produk
                    </a>
                    <a class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                        <i class="bi bi-people me-2"></i> Dimensi Pelanggan
                    </a>
                    <a class="nav-link {{ request()->routeIs('waktu.*') ? 'active' : '' }}" href="{{ route('waktu.index') }}">
                        <i class="bi bi-calendar3 me-2"></i> Dimensi Waktu
                    </a>
                    <div class="nav-header">CRUD Fakta</div>
                    <a class="nav-link {{ request()->routeIs('fakta.*') ? 'active' : '' }}" href="{{ route('fakta.index') }}">
                        <i class="bi bi-receipt me-2"></i> Fakta Penjualan
                    </a>
                </nav>
            </aside>

            <main class="col-md-9 col-lg-10 py-4 px-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>
</html>
