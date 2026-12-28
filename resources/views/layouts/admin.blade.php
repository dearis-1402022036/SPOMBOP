<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Kinclong.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fc;
        }
        .navbar-kinclong {
            background-color: #f5f7fb;
            border-bottom: 1px solid #e5e9f2;
        }
        .brand-title {
            color: #1e3a8a;
            font-weight: 800;
            letter-spacing: -0.3px;
            font-size: 1.25rem;
            line-height: 1.1;
        }
        .brand-subtitle {
            color: #64748b;
            font-size: 0.85rem;
            border-left: 1px solid #cbd5e1;
            padding-left: 0.75rem;
            margin-left: 0.75rem;
        }
        .navbar-kinclong .nav-link {
            color: #334155;
            font-weight: 500;
            padding: 0.5rem 0;
            margin-left: 1.5rem;
            border-bottom: 2px solid transparent;
            transition: all 0.15s ease;
        }
        .navbar-kinclong .nav-link:hover {
            color: #1e3a8a;
        }
        .navbar-kinclong .nav-link.active {
            color: #1e3a8a;
            font-weight: 700;
            border-bottom: 2px solid #1e3a8a;
        }
        .btn-logout {
            color: #dc2626;
            font-weight: 600;
            margin-left: 1.5rem;
            border: 1px solid #fecaca;
            background-color: #fff;
            border-radius: 6px;
            padding: 0.35rem 0.9rem;
        }
        .btn-logout:hover {
            background-color: #fee2e2;
            color: #b91c1c;
        }
        .hero-kinclong {
            background: linear-gradient(120deg, #1e3a8a 0%, #2563eb 55%, #93c5fd 100%);
            border-radius: 10px;
            color: #fff;
        }
        @media (max-width: 991.98px) {
            .navbar-kinclong .nav-link,
            .btn-logout {
                margin-left: 0;
                margin-top: 0.4rem;
            }
            .brand-subtitle {
                display: none;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-kinclong sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-decoration-none" href="{{ route('admin.dashboard') }}">
                <span class="brand-title">Kinclong.id</span>
                <span class="brand-subtitle">Steam &amp; Perawatan Kendaraan</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarAdmin">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.pelanggan') ? 'active' : '' }}" href="{{ route('admin.pelanggan') }}">
                            Data Pelanggan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.antrean') ? 'active' : '' }}" href="{{ route('admin.antrean') }}">
                            Antrean
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.transaksi') ? 'active' : '' }}" href="{{ route('admin.transaksi') }}">
                            Transaksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-logout">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>