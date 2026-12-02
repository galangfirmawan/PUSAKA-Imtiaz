<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pilih Aplikasi | PUSAKA IMTIAZ</title>

    <link rel="stylesheet" href="{{ asset('assets/css/applications/index.css') }}">
</head>

<body>

    <main class="desktop">

        {{-- Background Decoration --}}
        <div class="background-decoration decoration-one"></div>
        <div class="background-decoration decoration-two"></div>

        {{-- Top Bar --}}
        <header class="desktop-header">

            <div class="brand">
                <div class="brand-logo">
                    <svg viewBox="0 0 40 40" fill="none">
                        <path d="M10 29V11H22C27 11 30 14 30 19C30 24 27 27 22 27H17" stroke="currentColor"
                            stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M10 29H17" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                    </svg>
                </div>

                <div class="brand-text">
                    <h1>PUSAKA <span>IMTIAZ</span></h1>
                    <p>Centralized Digital Platform</p>
                </div>
            </div>

            <div class="header-right">

                <div class="system-status">
                    <span class="status-indicator"></span>
                    Sistem Terhubung
                </div>

                <div class="header-divider"></div>

                <div class="user-profile">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div class="user-info">
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <span class="user-email">{{ Auth::user()->email }}</span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-button" title="Keluar">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M10 17L15 12L10 7M15 12H3" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12 3H19C20.1 3 21 3.9 21 5V19C21 20.1 20.1 21 19 21H12" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                        </button>
                    </form>
                </div>

            </div>

        </header>

        {{-- Main Content --}}
        <section class="launcher-content">

            <div class="welcome-section">
                <div class="welcome-label">
                    <span class="welcome-line"></span>
                    DIGITAL WORKSPACE
                </div>

                <h2>
                    Selamat datang kembali,
                    <span>{{ Auth::user()->name }}.</span>
                </h2>

                <p>
                    Semua kebutuhan pengelolaan Ma'had dalam satu tempat.
                    Pilih aplikasi untuk mulai bekerja.
                </p>
            </div>

            {{-- Applications --}}
            <section class="applications-section">

                <div class="section-header">
                    <div>
                        <h3>Aplikasi</h3>
                        <p>Ruang kerja digital Anda</p>
                    </div>

                    <div class="application-count">
                        <span class="count-dot"></span>
                        4 Aplikasi
                    </div>
                </div>

                <div class="applications-grid">

                    {{-- PUSAKA --}}
                    <a href="{{ route('dashboard') }}" class="application-item">
                        <div class="application-icon icon-pusaka">
                            <svg viewBox="0 0 48 48" fill="none">
                                <rect x="9" y="9" width="30" height="30" rx="8" stroke="currentColor"
                                    stroke-width="2.5" />
                                <path d="M17 32V16H25C29 16 31 18 31 22C31 26 29 28 25 28H21" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <span class="application-name">PUSAKA</span>
                        <span class="application-description">Master Data Management</span>
                    </a>

                    {{-- HRM --}}
                    <button type="button" class="application-item">
                        <div class="application-icon icon-hrm">
                            <svg viewBox="0 0 48 48" fill="none">
                                <circle cx="19" cy="17" r="6" stroke="currentColor" stroke-width="2.5" />
                                <path d="M7 37C7 30.9 11.9 26 18 26H20" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" />
                                <path d="M29 15H40M34.5 9.5V20.5" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" />
                                <path d="M28 28H40M28 35H40" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" />
                            </svg>
                        </div>

                        <span class="application-name">HRM</span>
                        <span class="application-description">Human Resource Management</span>
                    </button>

                    {{-- Tarbiyah --}}
                    <button type="button" class="application-item">
                        <div class="application-icon icon-tarbiyah">
                            <svg viewBox="0 0 48 48" fill="none">
                                <path d="M8 13.5C14 11 19 12 24 16V38C19 34 14 33 8 35.5V13.5Z" stroke="currentColor"
                                    stroke-width="2.5" stroke-linejoin="round" />
                                <path d="M40 13.5C34 11 29 12 24 16V38C29 34 34 33 40 35.5V13.5Z" stroke="currentColor"
                                    stroke-width="2.5" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <span class="application-name">Tarbiyah</span>
                        <span class="application-description">Academic Management</span>
                    </button>

                    {{-- Pengasuhan --}}
                    <button type="button" class="application-item">
                        <div class="application-icon icon-pengasuhan">
                            <svg viewBox="0 0 48 48" fill="none">
                                <path d="M24 7L38 13V23C38 32 32 38 24 42C16 38 10 32 10 23V13L24 7Z"
                                    stroke="currentColor" stroke-width="2.5" stroke-linejoin="round" />
                                <path d="M17 24L22 29L32 19" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <span class="application-name">Pengasuhan</span>
                        <span class="application-description">Student Management</span>
                    </button>

                </div>

            </section>

            {{-- Information Panel --}}
            <section class="information-panel">

                <div class="information-icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7" />
                        <path d="M12 11V16M12 8H12.01" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" />
                    </svg>
                </div>

                <div class="information-text">
                    <h4>Satu akun, berbagai kemudahan.</h4>
                    <p>
                        Gunakan akun PUSAKA Anda untuk mengakses berbagai
                        sistem informasi Ma'had yang telah terintegrasi.
                    </p>
                </div>

                <div class="information-decoration">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

            </section>

        </section>

        {{-- Footer --}}
        <footer class="desktop-footer">
            <span>© {{ date('Y') }} PUSAKA IMTIAZ</span>
            <span>Integrated Management System</span>
        </footer>

    </main>

</body>

</html>
