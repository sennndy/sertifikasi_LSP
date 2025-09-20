<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Judul halaman akan dinamis, dengan judul default 'Aplikasi Arsip Surat' --}}
    <title>@yield('title', 'Aplikasi Arsip Surat')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- SweetAlert2 CSS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            display: flex;
            min-height: 100vh;
            flex-direction: row;
        }

        .sidebar {
            width: 280px;
            background-color: #f8f9fa;
            padding: 20px;
            border-right: 1px solid #dee2e6;
        }

        .main-content {
            flex-grow: 1;
            padding: 30px;
            background-color: #ffffff;
        }

        .sidebar .nav-link {
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 5px;
            border-radius: 0.375rem;
        }

        .sidebar .nav-link:hover {
            background-color: #e9ecef;
        }

        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: white;
        }

        .sidebar .nav-link .bi {
            margin-right: 10px;
        }
    </style>
</head>

<body>

    {{-- BAGIAN SIDEBAR --}}
    <div class="sidebar">
        <h4>Menu</h4>
        <hr>
        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                {{-- Link ke route 'arsip.index', menjadi 'active' jika URL saat ini adalah '/' atau diawali 'arsip'
                --}}
                <a class="nav-link {{ Request::is('arsip*') || Request::is('/') ? 'active' : '' }}"
                    href="{{ route('arsip.index') }}">
                    <i class="bi bi-star-fill"></i> Arsip
                </a>
            </li>
            <li class="nav-item">
                {{-- Link ke route 'kategori.index', menjadi 'active' jika URL saat ini diawali 'kategori' --}}
                <a class="nav-link {{ Request::is('kategori*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">
                    <i class="bi bi-gear-fill"></i> Kategori Surat
                </a>
            </li>
            <li class="nav-item">
                {{-- Link ke route 'about.index', menjadi 'active' jika URL saat ini adalah 'about' --}}
                <a class="nav-link {{ Request::is('about') ? 'active' : '' }}" href="{{ route('about.index') }}">
                    <i class="bi bi-info-circle-fill"></i> About
                </a>
            </li>
        </ul>
    </div>

    {{-- BAGIAN KONTEN UTAMA --}}
    <main class="main-content">
        @yield('content')
    </main>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>

</html>