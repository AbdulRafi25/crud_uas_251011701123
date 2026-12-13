<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Medika Hospital — Sistem Informasi Data Rekam Medis Pasien." />
    <title>@yield('title', 'Medika Hospital — Sistem Informasi Rekam Medis Pasien')</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/assets/css/fontawesome-all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/app-bootstrap.css') }}" />
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar Publik -->
    <nav class="navbar navbar-expand-lg navbar-dark mr-navbar sticky-top">
        <div class="container py-1">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white" href="{{ route('home') }}">
                <span class="mr-brand-dot"></span>
                <span>Medika Hospital</span>
                <span class="small fw-normal text-white-50 d-none d-sm-inline">/ Klinik Sehat</span>
            </a>
            <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#data-pasien">Data Pasien</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mr-footer py-4 mt-5">
        <div class="container py-2">
            <div class="row g-4 align-items-start">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-2 fw-bold text-white mb-2">
                        <span class="mr-brand-dot"></span>
                        <span>Medika Hospital</span>
                    </div>
                    <p class="small text-white-50 mb-0">
                        Sistem Informasi Data Rekam Medis Pasien &mdash; UAS Rekayasa Web,
                        Program Studi Sistem Informasi S-1, Fakultas Ilmu Komputer, Universitas Pamulang.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="row g-2 small text-white-50">
                        <div class="col-sm-6"><strong class="text-white">Mahasiswa:</strong> Abdul Rafi Hidayatullah</div>
                        <div class="col-sm-6"><strong class="text-white">NIM:</strong> <span class="font-mono-code">251011701123</span></div>
                        <div class="col-sm-6"><strong class="text-white">Tercatat:</strong> {{ \App\Models\RekamMedis::count() }} rekam medis</div>
                        <div class="col-sm-6"><strong class="text-white">Stack:</strong> Laravel 12, Bootstrap 5, MySQL</div>
                    </div>
                </div>
            </div>
            <hr class="border-light border-opacity-25 my-3" />
            <div class="d-flex flex-column flex-sm-row justify-content-between small text-white-50 gap-1">
                <span>&copy; 2026 Medika Hospital &middot; Abdul Rafi Hidayatullah</span>
                <span>Universitas Pamulang</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('template/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
