<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Dashboard') &middot; Medika Hospital Admin</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/assets/css/fontawesome-all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/vendor/datatables/dataTables.dataTables.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/app-bootstrap.css') }}" />
    @stack('styles')
</head>
<body class="admin-body @yield('body_class')">

    <div class="d-flex min-vh-100">
        <!-- Sidebar Desktop -->
        <aside class="admin-sidebar d-none d-lg-flex flex-column p-3" aria-label="Menu Admin">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none px-2 py-2 mb-3 border-bottom border-secondary">
                <span class="mr-brand-dot"></span>
                <span class="fw-bold">Medika Hospital</span>
                <span class="badge ms-auto" style="background-color: var(--mr-purple); font-size: 0.65rem;">ADMIN</span>
            </a>

            <div class="d-flex align-items-center gap-2 px-2 py-2 mb-3 border-bottom border-secondary">
                <div class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div class="overflow-hidden">
                    <div class="fw-semibold text-white text-truncate small">{{ Auth::user()->name }}</div>
                    <div class="text-secondary small text-truncate font-mono-code">{{ '@' . Auth::user()->username }}</div>
                </div>
            </div>

            <div class="mb-3">
                <div class="admin-sidebar-heading px-2 mb-2">Menu Utama</div>
                <ul class="nav flex-column gap-1">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <span class="fas fa-tachometer-alt fa-fw"></span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.rekam-medis.index') }}" class="nav-link {{ request()->routeIs('admin.rekam-medis.index', 'admin.rekam-medis.show', 'admin.rekam-medis.edit') ? 'active' : '' }}">
                            <span class="fas fa-notes-medical fa-fw"></span>
                            <span>Data Rekam Medis</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.rekam-medis.create') }}" class="nav-link {{ request()->routeIs('admin.rekam-medis.create') ? 'active' : '' }}">
                            <span class="fas fa-plus-circle fa-fw"></span>
                            <span>Tambah Data</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="mb-3">
                <div class="admin-sidebar-heading px-2 mb-2">Laporan</div>
                <ul class="nav flex-column gap-1">
                    <li class="nav-item">
                        <a href="{{ route('admin.rekam-medis.pdf') }}" class="nav-link">
                            <span class="fas fa-file-pdf fa-fw"></span>
                            <span>Export PDF</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="mt-auto pt-3 border-top border-secondary">
                <ul class="nav flex-column gap-1 mb-3">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link">
                            <span class="fas fa-globe fa-fw"></span>
                            <span>Halaman Publik</span>
                        </a>
                    </li>
                </ul>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <span class="fas fa-sign-out-alt me-1"></span>Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Sidebar Mobile (Bootstrap 5 Offcanvas) -->
        <div class="offcanvas offcanvas-start text-white" style="background-color: var(--mr-black);" tabindex="-1" id="adminSidebarMobile" aria-labelledby="adminSidebarMobileLabel">
            <div class="offcanvas-header border-bottom border-secondary">
                <h5 class="offcanvas-title fw-bold d-flex align-items-center gap-2" id="adminSidebarMobileLabel">
                    <span class="mr-brand-dot"></span>
                    <span>Medika Hospital Admin</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column">
                <ul class="nav flex-column gap-1 mb-4">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'fw-bold' : '' }}">
                            <span class="fas fa-tachometer-alt fa-fw me-2"></span>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.rekam-medis.index') }}" class="nav-link text-white {{ request()->routeIs('admin.rekam-medis.index', 'admin.rekam-medis.show', 'admin.rekam-medis.edit') ? 'fw-bold' : '' }}">
                            <span class="fas fa-notes-medical fa-fw me-2"></span>Data Rekam Medis
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.rekam-medis.create') }}" class="nav-link text-white {{ request()->routeIs('admin.rekam-medis.create') ? 'fw-bold' : '' }}">
                            <span class="fas fa-plus-circle fa-fw me-2"></span>Tambah Data
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.rekam-medis.pdf') }}" class="nav-link text-white">
                            <span class="fas fa-file-pdf fa-fw me-2"></span>Export PDF
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link text-white">
                            <span class="fas fa-globe fa-fw me-2"></span>Halaman Publik
                        </a>
                    </li>
                </ul>
                <form method="POST" action="{{ route('admin.logout') }}" class="mt-auto">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100">
                        <span class="fas fa-sign-out-alt me-1"></span>Keluar ({{ Auth::user()->username }})
                    </button>
                </form>
            </div>
        </div>

        <!-- Area Konten Utama -->
        <div class="flex-grow-1 d-flex flex-column min-w-0 admin-main-area">
            <header class="admin-topbar px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-mr-black btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebarMobile" aria-controls="adminSidebarMobile" aria-label="Buka Menu">
                        <span class="fas fa-bars"></span>
                    </button>
                    <div>
                        <h1 class="h5 fw-bold text-white mb-0">@yield('heading', 'Dashboard')</h1>
                        <p class="text-white-50 small mb-0">@yield('description', 'Panel pengelolaan Data Rekam Medis Pasien.')</p>
                    </div>
                </div>
                <div class="d-none d-sm-flex align-items-center gap-2 small">
                    <span class="mr-brand-dot"></span>
                    <span class="fw-semibold text-white">{{ Auth::user()->name }}</span>
                </div>
            </header>

            <main class="container-fluid p-3 p-lg-4 flex-grow-1">
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="status">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="admin-footer-bar py-3 px-3 px-lg-4 small">
                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
                    <span>&copy; 2026 Medika Hospital &middot; Abdul Rafi Hidayatullah (251011701123)</span>
                    <span>Prodi Sistem Informasi S-1 &middot; Universitas Pamulang</span>
                </div>
            </footer>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus (Bootstrap 5 Modal) -->
    <div class="modal fade" id="modal-hapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content mr-modal rounded-1">
                <div class="modal-header border-secondary rounded-0">
                    <h5 class="modal-title fw-bold text-white" id="modalHapusLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus data rekam medis <strong id="hapus-label"></strong>? Tindakan ini tidak dapat dibatalkan.
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-mr-black btn-sm" data-bs-dismiss="modal">Batal</button>
                    <form id="form-hapus" method="POST" action="" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('template/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/vendor/datatables/dataTables.min.js') }}"></script>
    <script src="{{ asset('template/admin.js') }}"></script>
    @stack('scripts')
</body>
</html>
