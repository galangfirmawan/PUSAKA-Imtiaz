<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2a3956">

    <title>Login | PUSAKA IMTIAZ</title>

    <meta name="description" content="Portal Sistem Utama dan Administrasi Ma'had Imtiaz Abu Bakar Ash-Shiddiq">

    <link rel="stylesheet" href="{{ asset('assets/css/auth/login.css') }}">
</head>

<body>

    <main class="login-page">

        <div class="login-container">

            <!-- LEFT PANEL: BRAND INFORMATION -->
            <section class="brand-panel">

                <div class="brand-content">

                    <!-- Brand Identity -->
                    <div class="brand-identity">

                        <div class="brand-logo">
                            <span>P</span>
                        </div>

                        <div class="brand-identity-text">
                            <strong>PUSAKA IMTIAZ</strong>
                            <span>INTEGRATED MANAGEMENT SYSTEM</span>
                        </div>

                    </div>

                    <!-- Main Introduction -->
                    <div class="brand-heading">

                        <span class="brand-label">
                            CENTRALIZED DIGITAL PLATFORM
                        </span>

                        <h2>
                            Satu Sistem,
                            <span>Untuk Pengelolaan</span>
                            yang Terintegrasi.
                        </h2>

                        <p>
                            Pusat Sistem Utama dan Administrasi Ma'had
                            Imtiaz Abu Bakar Ash-Shiddiq. Menghubungkan
                            data, layanan, dan pengelolaan lembaga
                            dalam satu ekosistem digital.
                        </p>

                    </div>

                    <!-- Brand Decoration -->
                    <div class="brand-decoration">
                        <span class="decoration-line"></span>
                        <span>INTEGRATION · MANAGEMENT · SERVICE</span>
                    </div>

                </div>

                <!-- Brand Footer -->
                <footer class="brand-footer">
                    <span>MA'HAD IMTIAZ ABU BAKAR ASH-SHIDDIQ</span>
                    <span>MEGAMENDUNG · BOGOR</span>
                </footer>

            </section>

            <!-- RIGHT PANEL: LOGIN FORM -->
            <section class="login-panel">

                <div class="login-content">

                    <!-- Mobile Brand -->
                    <div class="mobile-brand">

                        <div class="brand-logo">
                            <span>P</span>
                        </div>

                        <div class="mobile-brand-text">
                            <strong>PUSAKA IMTIAZ</strong>
                            <span>INTEGRATED MANAGEMENT SYSTEM</span>
                        </div>

                    </div>

                    <!-- Login Heading -->
                    <div class="login-heading">
                        <span class="section-label">ACCOUNT ACCESS</span>

                        <h1>Selamat Datang</h1>

                        <p>
                            Silakan masuk menggunakan akun yang telah
                            terdaftar untuk melanjutkan.
                        </p>
                    </div>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="login-alert success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="login-alert error">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form action="{{ route('login.process') }}" method="POST" class="login-form">
                        @csrf

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Alamat Email</label>

                            <input type="email" id="email" name="email" class="form-input"
                                placeholder="nama@email.com" value="{{ old('email') }}" autocomplete="username"
                                required autofocus>

                            @error('email')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="form-group">

                            <div class="password-heading">
                                <label for="password">Kata Sandi</label>
                            </div>

                            <div class="password-wrapper">
                                <input type="password" id="password" name="password" class="form-input"
                                    placeholder="Masukkan kata sandi" autocomplete="current-password" required>

                                <button type="button" class="password-toggle" id="togglePassword"
                                    aria-label="Tampilkan kata sandi">
                                    Tampilkan
                                </button>
                            </div>

                            @error('password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror

                        </div>

                        <!-- Remember Me -->
                        <div class="login-options">
                            <label class="remember-option">
                                <input type="checkbox" name="remember" value="1">

                                <span>Ingat saya</span>
                            </label>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="login-button">
                            <span>Masuk ke PUSAKA</span>
                            <span class="button-arrow">&rarr;</span>
                        </button>

                    </form>

                    <!-- Security Information -->
                    <div class="login-security">
                        <span class="security-dot"></span>
                        <span>Sistem akses khusus pengguna terdaftar</span>
                    </div>

                </div>

                <!-- Copyright -->
                <footer class="login-footer">
                    &copy; {{ date('Y') }} PUSAKA IMTIAZ. All rights reserved.
                </footer>

            </section>

        </div>

    </main>

    <!-- Password Toggle -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            this.textContent = isPassword ? 'Sembunyikan' : 'Tampilkan';

            this.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );
        });
    </script>

</body>

</html>
