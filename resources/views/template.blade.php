    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>@yield('title', 'Dashboard') | PUSAKA IMTIAZ</title>

        <link rel="stylesheet" href="{{ asset('assets/css/template.css') }}">

        @stack('styles')
    </head>

    <body>

        <div class="app-wrapper">

            <!-- Sidebar Overlay -->
            <div class="sidebar-overlay" id="sidebarOverlay"></div>

            <!-- Sidebar -->
            <aside class="sidebar" id="sidebar">

                <div class="sidebar-header">
                    <a href="{{ url('/dashboard') }}" class="brand">
                        <div class="brand-logo">
                            <span class="material-symbols-rounded">layers</span>
                        </div>

                        <div class="brand-text">
                            <span class="brand-name">PUSAKA</span>
                            <span class="brand-subtitle">IMTIAZ</span>
                        </div>
                    </a>

                    <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Tutup sidebar">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>


                @php
                    $sidebarUser = Auth::user();
                @endphp

                <div class="sidebar-content">

                    {{-- Menu Utama --}}
                    @if (
                        $sidebarUser instanceof \App\Models\User &&
                            ($sidebarUser->hasPusakaPermission('dashboard.view') || $sidebarUser->hasPusakaPermission('applications.view')))
                        <div class="sidebar-section">
                            <div class="sidebar-section-title">
                                MENU UTAMA
                            </div>

                            <nav class="sidebar-nav">

                                @if ($sidebarUser->hasPusakaPermission('dashboard.view'))
                                    <a href="{{ route('dashboard') }}"
                                        class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}"
                                        data-tooltip="Dashboard">
                                        <span class="material-symbols-rounded sidebar-icon">dashboard</span>
                                        <span class="sidebar-label">Dashboard</span>
                                    </a>
                                @endif

                                @if ($sidebarUser->hasPusakaPermission('applications.view'))
                                    <a href="{{ route('applications.index') }}"
                                        class="sidebar-link {{ request()->is('applications*') ? 'active' : '' }}"
                                        data-tooltip="Aplikasi">
                                        <span class="material-symbols-rounded sidebar-icon">apps</span>
                                        <span class="sidebar-label">Aplikasi</span>
                                    </a>
                                @endif

                            </nav>
                        </div>
                    @endif

                    {{-- Master Data --}}
                    @if (
                        $sidebarUser instanceof \App\Models\User &&
                            ($sidebarUser->hasPusakaPermission('employees.view') ||
                                $sidebarUser->hasPusakaPermission('students.view') ||
                                $sidebarUser->hasPusakaPermission('organization.view')))
                        <div class="sidebar-section">
                            <div class="sidebar-section-title">
                                MASTER DATA
                            </div>

                            <nav class="sidebar-nav">

                                @if ($sidebarUser->hasPusakaPermission('employees.view'))
                                    <a href="{{ url('/master-data/pegawai') }}"
                                        class="sidebar-link {{ request()->is('master-data/pegawai*') ? 'active' : '' }}"
                                        data-tooltip="Data Pegawai">
                                        <span class="material-symbols-rounded sidebar-icon">groups</span>
                                        <span class="sidebar-label">Data Pegawai</span>
                                    </a>
                                @endif

                                @if ($sidebarUser->hasPusakaPermission('students.view'))
                                    <a href="{{ url('/master-data/santri') }}"
                                        class="sidebar-link {{ request()->is('master-data/santri*') ? 'active' : '' }}"
                                        data-tooltip="Data Santri">
                                        <span class="material-symbols-rounded sidebar-icon">school</span>
                                        <span class="sidebar-label">Data Santri</span>
                                    </a>
                                @endif

                                @if ($sidebarUser->hasPusakaPermission('organization.view'))
                                    <a href="{{ url('/master-data/organisasi') }}"
                                        class="sidebar-link {{ request()->is('master-data/organisasi*') ? 'active' : '' }}"
                                        data-tooltip="Organisasi">
                                        <span class="material-symbols-rounded sidebar-icon">account_tree</span>
                                        <span class="sidebar-label">Organisasi</span>
                                    </a>
                                @endif

                            </nav>
                        </div>
                    @endif

                    {{-- Pengelolaan --}}
                    @if (
                        $sidebarUser instanceof \App\Models\User &&
                            ($sidebarUser->hasPusakaPermission('users.manage') || $sidebarUser->hasPusakaPermission('access.manage')))
                        <div class="sidebar-section">
                            <div class="sidebar-section-title">
                                PENGELOLAAN
                            </div>

                            <nav class="sidebar-nav">

                                @if ($sidebarUser->hasPusakaPermission('users.manage'))
                                    <a href="{{ route('users.index') }}"
                                        class="sidebar-link {{ request()->is('users*') ? 'active' : '' }}"
                                        data-tooltip="Pengguna">
                                        <span class="material-symbols-rounded sidebar-icon">manage_accounts</span>
                                        <span class="sidebar-label">Pengguna</span>
                                    </a>
                                @endif

                                @if ($sidebarUser->hasPusakaPermission('access.manage'))
                                    <a href="{{ route('permissions.index') }}"
                                        class="sidebar-link {{ request()->is('permissions*') ? 'active' : '' }}"
                                        data-tooltip="Hak Akses">
                                        <span class="material-symbols-rounded sidebar-icon">security</span>
                                        <span class="sidebar-label">Hak Akses</span>
                                    </a>
                                @endif

                            </nav>
                        </div>
                    @endif

                    {{-- Menu Tambahan --}}
                    @hasSection('sidebar-menu')
                        <div class="sidebar-extra">
                            @yield('sidebar-menu')
                        </div>
                    @endif

                </div>


                <div class="sidebar-footer">
                    <div class="sidebar-footer-content">
                        <span class="material-symbols-rounded">hub</span>
                        <div class="sidebar-footer-text">
                            <strong>Centralized System</strong>
                            <span>Integrated Platform</span>
                        </div>
                    </div>
                </div>

            </aside>

            <!-- Main Wrapper -->
            <div class="main-wrapper" id="mainWrapper">

                <!-- Navbar -->
                <header class="top-navbar">

                    <div class="navbar-left">
                        <button type="button" class="navbar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                            <span class="material-symbols-rounded">menu</span>
                        </button>

                        <div class="navbar-page-info">
                            <h1 class="navbar-page-title">
                                @yield('page-title', 'Dashboard')
                            </h1>

                            <div class="navbar-breadcrumb">
                                <span>PUSAKA</span>
                                <span class="material-symbols-rounded">chevron_right</span>
                                <span>@yield('breadcrumb', 'Dashboard')</span>
                            </div>
                        </div>
                    </div>

                    <div class="navbar-right">

                        <button type="button" class="navbar-action" aria-label="Pencarian">
                            <span class="material-symbols-rounded">search</span>
                        </button>

                        <button type="button" class="navbar-action notification-button" aria-label="Notifikasi">
                            <span class="material-symbols-rounded">notifications</span>
                            <span class="notification-indicator"></span>
                        </button>

                        <div class="navbar-divider"></div>

                        <div class="profile-container">
                            <button type="button" class="profile-button" id="profileToggle">
                                <div class="profile-avatar">
                                    <span class="material-symbols-rounded">person</span>
                                </div>

                                <div class="profile-info">
                                    <span class="profile-name">
                                        {{ Auth::user()->name ?? 'Administrator' }}
                                    </span>
                                    <span class="profile-role">Pengelola Sistem</span>
                                </div>

                                <span class="material-symbols-rounded profile-chevron">expand_more</span>
                            </button>

                            <div class="profile-dropdown" id="profileDropdown">

                                {{-- Informasi Pengguna --}}
                                <div class="dropdown-profile-info">
                                    <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong>
                                    <span>{{ Auth::user()->email ?? 'admin@imtiazabubakar.or.id' }}</span>
                                </div>

                                <div class="dropdown-divider"></div>

                                {{-- Profil --}}
                                <a href="{{ url('/profile') }}" class="dropdown-link">
                                    <span class="material-symbols-rounded">account_circle</span>
                                    Profil Saya
                                </a>

                                {{-- Pengaturan --}}
                                <a href="{{ url('/settings') }}" class="dropdown-link">
                                    <span class="material-symbols-rounded">settings</span>
                                    Pengaturan
                                </a>

                                <div class="dropdown-divider"></div>

                                {{-- Keluar Aplikasi --}}
                                <a href="{{ route('applications.index') }}" class="dropdown-link">
                                    <span class="material-symbols-rounded">apps</span>
                                    Keluar Aplikasi
                                </a>

                                {{-- Logout --}}
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf

                                    <button type="submit" class="dropdown-link dropdown-logout">
                                        <span class="material-symbols-rounded">logout</span>
                                        Logout
                                    </button>
                                </form>

                            </div>
                        </div>

                    </div>

                </header>

                <!-- Main Content -->
                <main class="main-content">

                    @hasSection('page-header')
                        <div class="page-header">
                            @yield('page-header')
                        </div>
                    @endif

                    <div class="content-container">
                        @yield('content')
                    </div>

                </main>

                <!-- Footer -->
                <footer class="app-footer">
                    <div class="footer-left">
                        &copy; {{ date('Y') }} <strong>PUSAKA IMTIAZ</strong>
                    </div>

                    <div class="footer-right">
                        Centralized Digital Platform
                    </div>
                </footer>

            </div>

        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const sidebar = document.getElementById('sidebar');
                const sidebarToggle = document.getElementById('sidebarToggle');
                const sidebarClose = document.getElementById('sidebarClose');
                const sidebarOverlay = document.getElementById('sidebarOverlay');
                const profileToggle = document.getElementById('profileToggle');
                const profileDropdown = document.getElementById('profileDropdown');

                function openMobileSidebar() {
                    sidebar.classList.add('mobile-open');
                    sidebarOverlay.classList.add('show');
                    document.body.classList.add('sidebar-open');
                }

                function closeMobileSidebar() {
                    sidebar.classList.remove('mobile-open');
                    sidebarOverlay.classList.remove('show');
                    document.body.classList.remove('sidebar-open');
                }

                sidebarToggle.addEventListener('click', function() {
                    if (window.innerWidth <= 767) {
                        openMobileSidebar();
                    } else {
                        document.body.classList.toggle('sidebar-collapsed');
                    }
                });

                sidebarClose.addEventListener('click', closeMobileSidebar);
                sidebarOverlay.addEventListener('click', closeMobileSidebar);

                profileToggle.addEventListener('click', function(event) {
                    event.stopPropagation();
                    profileDropdown.classList.toggle('show');
                });

                document.addEventListener('click', function(event) {
                    if (!profileDropdown.contains(event.target) &&
                        !profileToggle.contains(event.target)) {
                        profileDropdown.classList.remove('show');
                    }
                });

                window.addEventListener('resize', function() {
                    if (window.innerWidth > 767) {
                        closeMobileSidebar();
                    }
                });
            });
        </script>

        @stack('scripts')

    </body>

    </html>
