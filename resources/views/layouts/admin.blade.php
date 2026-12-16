<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Grand Layli Hotel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    {{-- Topbar --}}
    <header class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary px-3 py-2 sticky-top">
        <div class="container-fluid">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-light btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarHotel" aria-controls="sidebarHotel">
                    Menu
                </button>
                <a class="navbar-brand fw-bold text-white mb-0" href="{{ route('dashboard.index') }}">
                    GRAND LAYLI HOTEL <span class="text-warning fw-normal small">| Admin</span>
                </a>
            </div>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <a href="{{ route('beranda') }}" class="btn btn-outline-light btn-sm">
                    Lihat Website
                </a>

                <div class="dropdown">
                    <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="px-2 py-1">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm w-100">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid flex-grow-1 d-flex flex-column">
        <div class="row flex-grow-1">
            {{-- Sidebar Kiri (Desktop) --}}
            <aside class="col-lg-2 bg-dark text-white p-3 d-none d-lg-flex flex-column border-end border-secondary">
                <div class="text-uppercase small fw-bold text-secondary mb-2">Manajemen Kamar</div>
                <ul class="nav flex-column gap-1">
                    <li class="nav-item">
                        <a class="nav-link text-white rounded px-3 py-2 {{ request()->routeIs('dashboard.index') ? 'bg-primary fw-semibold' : '' }}" href="{{ route('dashboard.index') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white rounded px-3 py-2 {{ request()->routeIs('kamar.index') ? 'bg-primary fw-semibold' : '' }}" href="{{ route('kamar.index') }}">
                            Daftar Kamar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white rounded px-3 py-2 {{ request()->routeIs('kamar.create') ? 'bg-primary fw-semibold' : '' }}" href="{{ route('kamar.create') }}">
                            Input Kamar Baru
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white rounded px-3 py-2" href="{{ route('kamar.exportPdf') }}">
                            Laporan Kamar (PDF)
                        </a>
                    </li>
                </ul>
            </aside>

            {{-- Sidebar Offcanvas (Mobile) --}}
            <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="sidebarHotel" aria-labelledby="sidebarHotelLabel">
                <div class="offcanvas-header border-bottom border-secondary">
                    <h6 class="offcanvas-title fw-bold" id="sidebarHotelLabel">Menu Grand Layli Hotel</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <div class="text-uppercase small fw-bold text-secondary mb-2">Manajemen Kamar</div>
                    <ul class="nav flex-column gap-1">
                        <li class="nav-item">
                            <a class="nav-link text-white rounded px-3 py-2 {{ request()->routeIs('dashboard.index') ? 'bg-primary fw-semibold' : '' }}" href="{{ route('dashboard.index') }}">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white rounded px-3 py-2 {{ request()->routeIs('kamar.index') ? 'bg-primary fw-semibold' : '' }}" href="{{ route('kamar.index') }}">
                                Daftar Kamar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white rounded px-3 py-2 {{ request()->routeIs('kamar.create') ? 'bg-primary fw-semibold' : '' }}" href="{{ route('kamar.create') }}">
                                Input Kamar Baru
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white rounded px-3 py-2" href="{{ route('kamar.exportPdf') }}">
                                Laporan Kamar (PDF)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Area Konten Utama --}}
            <main class="col-lg-10 p-4">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Footer Admin --}}
    <footer class="bg-white border-top py-3 text-center small text-secondary">
        &copy; {{ date('Y') }} Grand Layli Hotel - Sistem Pengelolaan Data Kamar Hotel.
    </footer>

    @stack('scripts')
</body>
</html>