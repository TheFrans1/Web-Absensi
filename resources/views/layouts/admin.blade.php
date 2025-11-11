<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - SmartPresence</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }
        .main-wrapper {
            display: flex;
            flex: 1;
        }
       /* ... CSS lainnya ... */
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #ffffff;
            background-color: #495057;
        }
        
        /* GANTI DARI "svg" MENJADI "i" */
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            font-size: 1.1rem; /* Atur ukuran ikon */
            text-align: center;
        }
        /* ... CSS lainnya ... */
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #ffffff; /* Warna teks putih saat hover/active */
            background-color: #495057; /* Latar belakang sedikit lebih terang */
        }
        .sidebar .nav-link svg {
            margin-right: 10px;
            width: 20px;
            height: 20px;
        }
        .content-wrapper {
            flex: 1;
            padding: 2rem;
            background-color: #f8f9fa; /* Latar belakang konten abu-abu muda */
            min-height: 100vh;
        }
        .navbar-brand-top {
            background-color: #343a40;
            color: white !important;
            padding-left: 1rem;
            padding-right: 1rem;
            width: 250px;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: 500;
        }
        .top-navbar {
            width: 100%;
            height: 56px; /* Sesuaikan dengan tinggi navbar */
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,.08);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg p-0 top-navbar">
        <a class="navbar-brand navbar-brand-top" href="{{ route('admin.dashboard') }}">
            🏢 SmartPresence
        </a>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto pe-3">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->nama }} (Admin)
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <div class="main-wrapper">
        <nav class="sidebar">
            <div class="nav flex-column">
                
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid-fill"></i> Dashboard
                </a>
                
                <small class="text-muted px-3 pt-3 pb-1">MANAJEMEN</small>
                
                <a class="nav-link {{ request()->routeIs('admin.akun.*') ? 'active' : '' }}" href="{{ route('admin.akun.index') }}">
                    <i class="bi bi-people-fill"></i> Kelola Akun Karyawan
                </a>

                <a class="nav-link {{ request()->routeIs('admin.izin.*') ? 'active' : '' }}" href="{{ route('admin.izin.index') }}">
                    <i class="bi bi-check-circle-fill"></i> Kelola Surat
                </a>

                <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" href="{{ route('admin.laporan.index') }}">
                    <i class="bi bi-file-earmark-text-fill"></i> Rekap Laporan
                </a>
                
                <a class="nav-link {{ request()->routeIs('admin.kalender.*') ? 'active' : '' }}" href="{{ route('admin.kalender.index') }}">
                    <i class="bi bi-calendar-event-fill"></i> Kalender Kerja
                </a>
            </div>
        </nav>

        <main class="content-wrapper">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">@yield('page-title')</h1>
                <div>
                    @yield('page-actions') </div>
            </div>

            @yield('content')
        </main>
    </div>

</body>
</html> 