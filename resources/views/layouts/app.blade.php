<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-light: #eff6ff;
            --primary-dark: #1e3a8a;
            --bg-body: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --border-radius-lg: 16px;
            --border-radius-md: 12px;
            --border-radius-sm: 8px;
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 20px -2px rgba(37, 99, 235, 0.05), 0 2px 8px -1px rgba(0, 0, 0, 0.02);
            --shadow-lg: 0 10px 30px -5px rgba(37, 99, 235, 0.08), 0 4px 12px -2px rgba(0, 0, 0, 0.03);
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
        }

        /* Sidebar styling */
        .sidebar {
            min-height: 100vh;
            background-color: #ffffff !important;
            border-right: 1px solid var(--border-color);
            padding: 1.5rem 1rem !important;
            width: 260px !important;
        }
        .sidebar .brand {
            color: var(--primary-color) !important;
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            padding-left: 0.5rem;
            margin-bottom: 2rem !important;
        }
        .sidebar .brand i {
            font-size: 1.6rem;
            color: var(--primary-color);
        }
        .sidebar .nav-link {
            color: var(--text-muted);
            font-weight: 600;
            padding: 0.8rem 1rem;
            border-radius: var(--border-radius-md);
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            font-size: 0.92rem;
            margin-bottom: 0.25rem;
        }
        .sidebar .nav-link i {
            font-size: 1.15rem;
            transition: transform 0.2s ease;
        }
        .sidebar .nav-link:hover {
            color: var(--primary-color) !important;
            background-color: var(--primary-light) !important;
        }
        .sidebar .nav-link:hover i {
            transform: translateX(3px);
        }
        .sidebar .nav-link.active {
            color: #ffffff !important;
            background-color: var(--primary-color) !important;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        }
        .sidebar .nav-link.active i {
            color: #ffffff !important;
        }

        /* Top Navbar */
        .navbar {
            background-color: #ffffff !important;
            border-bottom: 1px solid var(--border-color) !important;
            padding: 1.1rem 1.75rem !important;
        }
        .navbar .fw-semibold {
            font-weight: 700 !important;
            font-size: 1.25rem;
            color: #0f172a;
            letter-spacing: -0.4px;
        }

        /* Card Styling */
        .card {
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-md);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            overflow: hidden;
        }
        .card:hover {
            box-shadow: var(--shadow-lg);
        }
        .card-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid var(--border-color) !important;
            padding: 1.25rem 1.5rem !important;
            font-weight: 700;
            font-size: 1rem;
            color: #0f172a;
        }
        .card-body {
            padding: 1.5rem !important;
        }

        /* Stat Cards */
        .card-stat {
            border: 1px solid var(--border-color);
            background: linear-gradient(145deg, #ffffff, #f8fafc);
        }
        .card-stat .text-muted {
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted) !important;
            margin-bottom: 0.5rem;
        }
        .card-stat .fs-3, .card-stat .fs-5 {
            color: #0f172a;
            font-weight: 800 !important;
            letter-spacing: -0.5px;
        }

        /* Table Styling */
        .table {
            margin-bottom: 0;
        }
        .table th {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            background-color: #f8fafc;
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.5rem !important;
        }
        .table td {
            padding: 1.1rem 1.5rem !important;
            color: #334155;
            font-weight: 550;
            border-bottom: 1px solid #f1f5f9;
        }
        .table tr:last-child td {
            border-bottom: none;
        }
        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Button overrides */
        .btn {
            font-weight: 700;
            padding: 0.55rem 1.3rem;
            border-radius: var(--border-radius-md);
            transition: all 0.2s ease;
            font-size: 0.9rem;
            letter-spacing: -0.1px;
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2) !important;
        }
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15) !important;
        }
        .btn-success {
            background-color: #10b981;
            border-color: #10b981;
        }
        .btn-success:hover {
            background-color: #059669 !important;
            border-color: #059669 !important;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2) !important;
        }
        .btn-danger {
            background-color: #ef4444;
            border-color: #ef4444;
        }
        .btn-danger:hover {
            background-color: #dc2626 !important;
            border-color: #dc2626 !important;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2) !important;
        }
        .btn-outline-danger {
            color: #ef4444;
            border-color: #ef4444;
        }
        .btn-outline-danger:hover {
            background-color: #ef4444;
            border-color: #ef4444;
            color: #ffffff;
        }
        .btn-warning {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #ffffff;
        }
        .btn-warning:hover {
            background-color: #d97706 !important;
            border-color: #d97706 !important;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2) !important;
        }

        /* Forms styling */
        .form-label {
            font-weight: 600;
            font-size: 0.88rem;
            color: #334155;
            margin-bottom: 0.5rem;
        }
        .form-control, .form-select {
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-md);
            padding: 0.65rem 1.1rem;
            font-size: 0.95rem;
            color: #334155;
            transition: all 0.2s ease;
            background-color: #f8fafc;
        }
        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        /* Badges styling */
        .badge {
            padding: 0.45em 0.75em;
            font-weight: 700;
            font-size: 0.72rem;
            border-radius: 6px;
            letter-spacing: 0.3px;
        }
        .bg-secondary {
            background-color: var(--primary-light) !important;
            color: var(--primary-color) !important;
            border: 1px solid rgba(37, 99, 235, 0.2);
        }

        /* Alerts styling */
        .alert {
            border: none;
            border-radius: var(--border-radius-md);
            padding: 1.1rem 1.4rem;
            font-size: 0.95rem;
            font-weight: 600;
        }
        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        .alert-danger {
            background-color: #fef2f2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        .alert-warning {
            background-color: #fffbeb;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }

        /* Pagination overrides */
        .pagination {
            gap: 4px;
        }
        .page-item .page-link {
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm) !important;
            color: var(--text-muted);
            font-weight: 600;
            padding: 0.55rem 0.95rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            box-shadow: none;
        }
        .page-item.active .page-link {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.15);
        }
        .page-item:not(.active) .page-link:hover {
            background-color: var(--primary-light);
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .page-item.disabled .page-link {
            background-color: #f8fafc;
            border-color: var(--border-color);
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <nav class="sidebar p-3" style="width: 250px;">
            <div class="brand fs-5 mb-4 px-2">
                <i class="bi bi-mortarboard-fill me-2"></i>SIAKAD
            </div>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                @if (auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}" href="{{ route('dosen.index') }}">
                            <i class="bi bi-person-badge me-2"></i>Data Dosen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">
                            <i class="bi bi-people me-2"></i>Data Mahasiswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('matakuliah.*') ? 'active' : '' }}" href="{{ route('matakuliah.index') }}">
                            <i class="bi bi-journal-bookmark me-2"></i>Mata Kuliah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}" href="{{ route('jadwal.index') }}">
                            <i class="bi bi-calendar-week me-2"></i>Jadwal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('krs.all') ? 'active' : '' }}" href="{{ route('krs.all') }}">
                            <i class="bi bi-card-checklist me-2"></i>Semua KRS
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jadwal.index') ? 'active' : '' }}" href="{{ route('jadwal.index') }}">
                            <i class="bi bi-calendar-week me-2"></i>Jadwal Kuliah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('krs.index') ? 'active' : '' }}" href="{{ route('krs.index') }}">
                            <i class="bi bi-card-checklist me-2"></i>KRS Saya
                        </a>
                    </li>
                @endif
            </ul>
        </nav>

        <div class="flex-grow-1">
            <nav class="navbar navbar-expand bg-white border-bottom px-4 py-3">
                <span class="fw-semibold">@yield('header', 'Dashboard')</span>
                <div class="ms-auto d-flex align-items-center gap-3">
                    <span class="text-muted small">
                        {{ auth()->user()->name }}
                        <span class="badge bg-secondary text-uppercase">{{ auth()->user()->role }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger" type="submit">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </form>
                </div>
            </nav>

            <main class="p-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
