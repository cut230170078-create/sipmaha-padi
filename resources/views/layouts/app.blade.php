<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIPMAHA Padi</title>
    <meta name="description" content="Sistem Informasi Pelaporan dan Monitoring Serangan Hama Tanaman Padi Kabupaten Aceh Utara">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    @stack('head-styles')

    <style>
        :root {
            --primary:     #1a6b3a;
            --primary-dark:#145430;
            --primary-light:#d4edda;
            --accent:      #2e8b57;
            --accent2:     #3aaf6f;
            --sidebar-bg:  #0f3d22;
            --sidebar-text:#c8e6d0;
            --sidebar-hover:#1a6b3a;
            --topbar-bg:   #ffffff;
            --body-bg:     #f4f7f5;
            --card-border: #dce8e1;
            --text-dark:   #1a2e24;
            --text-muted:  #5a7262;
        }

        * { font-family: 'Inter', sans-serif; }
        body { background: var(--body-bg); color: var(--text-dark); }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: width .25s ease;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-brand .brand-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.1rem;
            line-height: 1.2;
        }
        .sidebar-brand .brand-subtitle {
            color: var(--sidebar-text);
            font-size: .7rem;
            opacity: .8;
        }
        .sidebar-brand .brand-icon {
            width: 42px; height: 42px;
            background: var(--accent2);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .sidebar-section {
            padding: .75rem 1rem .25rem;
            color: rgba(255,255,255,.4);
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .sidebar-nav .nav-link {
            color: var(--sidebar-text);
            padding: .55rem 1.25rem;
            border-radius: 0;
            font-size: .875rem;
            display: flex;
            align-items: center;
            gap: .65rem;
            transition: background .15s, color .15s;
            border-left: 3px solid transparent;
        }
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,.08);
            color: #ffffff;
            border-left-color: var(--accent2);
        }
        .sidebar-nav .nav-link .badge-count {
            margin-left: auto;
            background: var(--accent2);
            color: #fff;
            font-size: .65rem;
            padding: .15em .5em;
            border-radius: 10px;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            height: 60px;
            background: var(--topbar-bg);
            border-bottom: 1px solid var(--card-border);
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            gap: 1rem;
        }
        .topbar .page-title {
            font-weight: 600;
            font-size: 1rem;
            color: var(--text-dark);
        }
        .topbar .user-info {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .topbar .role-badge {
            font-size: .7rem;
            padding: .2em .6em;
            border-radius: 20px;
        }

        /* ===== MAIN CONTENT ===== */
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex: 1;
            padding: 1.5rem;
        }

        /* ===== CARDS ===== */
        .card {
            border: 1px solid var(--card-border);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid var(--card-border);
            padding: 1rem 1.25rem;
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
            font-size: .9rem;
        }

        /* ===== STAT CARDS ===== */
        .stat-card {
            border-radius: 12px;
            padding: 1.25rem;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            top: -20px; right: -20px;
            width: 90px; height: 90px;
            border-radius: 50%;
            background: rgba(255,255,255,.1);
        }
        .stat-card .stat-number { font-size: 2rem; font-weight: 700; }
        .stat-card .stat-label { font-size: .8rem; opacity: .85; margin-top: .25rem; }
        .stat-card .stat-icon { font-size: 2rem; opacity: .3; position: absolute; bottom: .75rem; right: 1rem; }
        .stat-card-green  { background: linear-gradient(135deg, #1a6b3a, #2e8b57); }
        .stat-card-teal   { background: linear-gradient(135deg, #0d6e6e, #17a2b8); }
        .stat-card-orange { background: linear-gradient(135deg, #c05200, #e07b39); }
        .stat-card-red    { background: linear-gradient(135deg, #8b1a1a, #c0392b); }

        /* ===== ALERTS ===== */
        .alert { border-radius: 10px; border: none; }

        /* ===== TABLES ===== */
        .table-hover tbody tr:hover { background: var(--primary-light); }
        .table th { font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; color: var(--text-muted); font-weight: 600; }

        /* ===== BUTTONS ===== */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-outline-primary { border-color: var(--primary); color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); color: #fff; }

        /* ===== PERINGATAN ===== */
        .peringatan-item {
            padding: .6rem 1rem;
            background: #fff9f0;
            border-left: 4px solid #e07b39;
            border-radius: 0 8px 8px 0;
            margin-bottom: .5rem;
            font-size: .83rem;
        }

        /* ===== MOBILE ===== */
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .sidebar-overlay { display: block !important; }
        }

        /* ===== FOOTER ===== */
        .main-footer {
            background: #fff;
            border-top: 1px solid var(--card-border);
            padding: .75rem 1.5rem;
            font-size: .75rem;
            color: var(--text-muted);
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay d-none position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"
     style="z-index:999;" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-icon">🌾</div>
            <div>
                <div class="brand-title">SIPMAHA Padi</div>
                <div class="brand-subtitle">Kabupaten Aceh Utara</div>
            </div>
        </div>
    </div>

    <ul class="nav flex-column sidebar-nav py-2">

        <li class="sidebar-section">Utama</li>

        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('peta.index') }}"
               class="nav-link {{ request()->routeIs('peta.*') ? 'active' : '' }}">
                <i class="bi bi-map"></i> Peta Sebaran
            </a>
        </li>

        <li class="sidebar-section">Laporan</li>

        @if(!auth()->user()->isPimpinan())
        <li class="nav-item">
            <a href="{{ route('laporan.create') }}"
               class="nav-link {{ request()->routeIs('laporan.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Buat Laporan
            </a>
        </li>
        @endif

        <li class="nav-item">
            <a href="{{ route('laporan.index') }}"
               class="nav-link {{ request()->routeIs('laporan.index') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data"></i> Daftar Laporan
                @php $menunggu = \App\Models\LaporanSerangan::where('status','menunggu')->count(); @endphp
                @if($menunggu > 0 && auth()->user()->canVerify())
                <span class="badge-count">{{ $menunggu }}</span>
                @endif
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('rekap.index') }}"
               class="nav-link {{ request()->routeIs('rekap.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> Rekap & Ekspor
            </a>
        </li>

        @if(auth()->user()->canVerify())
        <li class="sidebar-section">Master Data</li>

        <li class="nav-item">
            <a href="{{ route('master.kecamatan') }}"
               class="nav-link {{ request()->routeIs('master.kecamatan') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i> Kecamatan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('master.desa') }}"
               class="nav-link {{ request()->routeIs('master.desa*') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i> Desa / Gampong
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('master.hama') }}"
               class="nav-link {{ request()->routeIs('master.hama*') ? 'active' : '' }}">
                <i class="bi bi-bug"></i> Jenis Hama
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('master.musim-tanam') }}"
               class="nav-link {{ request()->routeIs('master.musim-tanam*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Musim Tanam
            </a>
        </li>
        @endif

        @if(auth()->user()->isAdmin())
        <li class="sidebar-section">Administrasi</li>
        <li class="nav-item">
            <a href="{{ route('users.index') }}"
               class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Pengguna
            </a>
        </li>
        @endif

    </ul>

    <!-- User info at bottom -->
    <div class="mt-auto p-3 border-top" style="border-color: rgba(255,255,255,.1) !important;">
        <a href="{{ route('profil.index') }}" class="d-flex align-items-center gap-2 text-decoration-none mb-2">
            <div style="width:36px;height:36px;background:var(--accent2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;color:#fff;flex-shrink:0;">
                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
            </div>
            <div style="overflow:hidden;">
                <div style="color:#fff;font-size:.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ auth()->user()->nama }}
                </div>
                <div style="color:var(--sidebar-text);font-size:.7rem;">{{ auth()->user()->role_label }} · Edit Profil</div>
            </div>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm w-100" style="background:rgba(255,255,255,.1);color:var(--sidebar-text);font-size:.78rem;">
                <i class="bi bi-box-arrow-right me-1"></i>Keluar
            </button>
        </form>
    </div>
</nav>

<!-- MAIN WRAPPER -->
<div class="main-wrapper">

    <!-- TOPBAR -->
    <div class="topbar">
        <button class="btn btn-sm btn-outline-secondary d-lg-none border-0" onclick="toggleSidebar()">
            <i class="bi bi-list fs-5"></i>
        </button>
        <span class="page-title">@yield('page-title', 'Dashboard')</span>

        <div class="user-info">
            @php
                $roleBadgeClass = match(auth()->user()->role) {
                    'admin'    => 'bg-danger',
                    'petugas'  => 'bg-primary',
                    'petani'   => 'bg-success',
                    'pimpinan' => 'bg-warning text-dark',
                    default    => 'bg-secondary',
                };
            @endphp
            <span class="badge role-badge {{ $roleBadgeClass }}">
                {{ auth()->user()->role_label }}
            </span>
            <span class="d-none d-sm-block text-muted" style="font-size:.82rem;">
                {{ auth()->user()->nama }}
            </span>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible mb-3">
                <strong><i class="bi bi-exclamation-triangle-fill me-1"></i>Terdapat kesalahan:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="main-footer">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
            <span>
                © {{ date('Y') }} <strong>SIPMAHA Padi</strong> — Dinas Pertanian Kabupaten Aceh Utara
            </span>
            <span>
                Universitas Malikussaleh · Cut Aqsa, Alfiaturrahmi, Azra Maryam
            </span>
        </div>
    </footer>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('show');
    overlay.classList.toggle('d-none');
}
</script>

@stack('scripts')
</body>
</html>
