<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockIn Monitor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { background: #f5f5f5; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .sidebar { width: 220px; min-height: 100vh; background: #1a1a2e; position: fixed; top: 0; left: 0; z-index: 100; }
        .sidebar .brand { padding: 20px; color: #fff; font-size: 16px; font-weight: 600; border-bottom: 1px solid #ffffff20; display: flex; align-items: center; gap: 8px; }
        .sidebar .nav-link { color: #ffffffaa; padding: 10px 20px; display: flex; align-items: center; gap: 10px; text-decoration: none; border-left: 3px solid transparent; transition: all 0.2s; }
        .sidebar .nav-link:hover { color: #fff; background: #ffffff15; }
        .sidebar .nav-link.active { color: #fff; background: #378ADD30; border-left: 3px solid #378ADD; }
        .main-content { margin-left: 220px; padding: 24px; min-height: 100vh; }
        .topbar { background: #fff; padding: 12px 24px; border-bottom: 1px solid #eee; margin: -24px -24px 24px -24px; display: flex; justify-content: space-between; align-items: center; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .btn-primary { background: #378ADD; border: none; }
        .btn-primary:hover { background: #185FA5; }
        .table th { font-size: 13px; color: #888; font-weight: 500; }
        .badge-success { background: #e1f5ee; color: #0F6E56; padding: 4px 10px; border-radius: 99px; font-size: 12px; }
        .badge-warning { background: #faeeda; color: #854F0B; padding: 4px 10px; border-radius: 99px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand"><i class="bi bi-box-seam"></i> StockIn Monitor</div>
        <nav class="mt-2">
            <a href="{{ route('penerimaan.index') }}" class="nav-link {{ request()->routeIs('penerimaan.index') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> Penerimaan
            </a>
            <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                <i class="bi bi-box"></i> Data Barang
            </a>
            <a href="{{ route('penerimaan.create') }}" class="nav-link {{ request()->routeIs('penerimaan.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Tambah Penerimaan
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar">
            <span style="font-weight:500">@yield('title')</span>
            <div style="display:flex; align-items:center; gap:12px">
                <span style="font-size:13px; color:#888">
                    <i class="bi bi-circle-fill text-success" style="font-size:8px"></i>
                    {{ Auth::user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>