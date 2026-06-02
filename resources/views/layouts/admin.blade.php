<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin') - BloxFinder</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #08111f;
            color: #fff;
        }

        .admin-sidebar {
            background: #101a2d;
            border-right: 1px solid rgba(255, 255, 255, .08);
            min-height: 100vh;
        }

        .admin-card {
            background: #101a2d;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 8px;
        }

        .admin-stat-card {
            background:
                linear-gradient(135deg, rgba(39, 168, 255, .16), rgba(124, 77, 255, .12)),
                #101a2d;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 8px;
        }

        .admin-table {
            --bs-table-bg: transparent;
            --bs-table-color: #fff;
            --bs-table-border-color: rgba(255, 255, 255, .08);
            margin-bottom: 0;
        }

        .admin-table thead th {
            color: rgba(255, 255, 255, .62);
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .admin-link {
            color: rgba(255, 255, 255, .72);
        }

        .admin-link.active,
        .admin-link:hover {
            color: #fff;
        }

        .form-control,
        .form-select {
            background-color: #0c1627;
            border-color: rgba(255, 255, 255, .14);
            color: #fff;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #0c1627;
            border-color: #27a8ff;
            color: #fff;
            box-shadow: 0 0 0 .25rem rgba(39, 168, 255, .2);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, .42);
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: linear-gradient(135deg, #27a8ff, #7c4dff);
            display: inline-grid;
            place-items: center;
            font-weight: 800;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2 admin-sidebar p-4">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4">
                    <span class="brand-mark">B</span>
                    <strong>BloxFinder Admin</strong>
                </a>
                <nav class="nav flex-column gap-2">
                    <a class="nav-link admin-link px-0 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="nav-link admin-link px-0 {{ request()->routeIs('admin.games.*') ? 'active' : '' }}" href="{{ route('admin.games.index') }}">Games</a>
                    <a class="nav-link admin-link px-0 {{ request()->routeIs('admin.genres.*') ? 'active' : '' }}" href="{{ route('admin.genres.index') }}">Genres</a>
                    <a class="nav-link admin-link px-0 {{ request()->routeIs('admin.moods.*') ? 'active' : '' }}" href="{{ route('admin.moods.index') }}">Moods</a>
                    <a class="nav-link admin-link px-0 {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">Reviews</a>
                    <a class="nav-link admin-link px-0" href="{{ route('home') }}">Kembali ke Website</a>
                </nav>
            </aside>

            <main class="col-md-9 col-lg-10 p-4 p-lg-5">
                @include('partials.alert')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
