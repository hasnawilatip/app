<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Aplikasi Manajemen Madrasah') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
            rel="stylesheet"
        />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

        <!-- Favicon -->
        @if(file_exists(public_path('storage/logo.png')))
          <link rel="icon" type="image/png" href="{{ asset('storage/logo.png') }}" />
        @else
          <link rel="icon" type="image/x-icon" href="{{ asset('sneat') }}/assets/img/favicon/favicon.ico" />
        @endif

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    </head>
    <body>
        <div class="bg-animated">
            <!-- Floating Particles -->
            <div class="particles">
                <div class="particle" style="left: 10%; width: 20px; height: 20px; animation-delay: 0s;"></div>
                <div class="particle" style="left: 20%; width: 15px; height: 15px; animation-delay: 2s;"></div>
                <div class="particle" style="left: 30%; width: 25px; height: 25px; animation-delay: 4s;"></div>
                <div class="particle" style="left: 40%; width: 18px; height: 18px; animation-delay: 6s;"></div>
                <div class="particle" style="left: 50%; width: 22px; height: 22px; animation-delay: 8s;"></div>
                <div class="particle" style="left: 60%; width: 16px; height: 16px; animation-delay: 10s;"></div>
                <div class="particle" style="left: 70%; width: 24px; height: 24px; animation-delay: 12s;"></div>
                <div class="particle" style="left: 80%; width: 19px; height: 19px; animation-delay: 14s;"></div>
                <div class="particle" style="left: 90%; width: 21px; height: 21px; animation-delay: 16s;"></div>
            </div>

            <!-- Header -->
            @if (Route::has('login'))
                <div class="header">
                    <div class="nav-links">
                        <a href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt"></i>
                            Portal Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}">
                                <i class="fas fa-user-plus"></i>
                                Register
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Main Content -->
            <div class="main-content">
                <div class="hero-section">
                    <!-- Logo -->
                    <div class="logo-container">
                        <div class="app-logo">
                            @if(file_exists(public_path('storage/logo.png')))
                                <img src="{{ asset('storage/logo.png') }}" alt="Logo {{ config('app.name') }}">
                            @else
                                <i class="fas fa-graduation-cap"></i>
                            @endif
                        </div>
                    </div>

                    <!-- Hero Text -->
                    <h1 class="hero-title">{{ config('app.name', 'Aplikasi Manajemen Madrasah') }}</h1>
                    <p class="hero-subtitle">
                        Sistem informasi manajemen terintegrasi untuk pengelolaan administrasi madrasah yang efisien dan modern
                    </p>

                    <!-- Login Button -->
                    <div class="login-buttons">
                        <a href="{{ route('login') }}" class="btn-login btn-primary" title="Portal Login - Pilih role login Anda">
                            <i class="fas fa-sign-in-alt"></i>
                            Portal Login
                            <small>Akses untuk Admin, Guru, Wali & Siswa</small>
                        </a>
                        
                        <!-- Unified Gate Scanner Quick Access -->
                        <a href="/unified-gate/scanner" class="btn-login btn-gate-scanner" title="Unified Gate Scanner - Sistem absensi gerbang terpadu">
                            <i class="fas fa-qrcode"></i>
                            🚪 Gate Scanner
                            <small>Absensi Gerbang 3 Lembaga - 1 Perangkat</small>
                        </a>
                    </div>

                    <!-- Features Grid -->
                    <div class="features-grid">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3 class="feature-title">Manajemen Siswa</h3>
                            <p class="feature-description">
                                Kelola data siswa, registrasi, dan administrasi akademik dengan mudah dan terorganisir
                            </p>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <h3 class="feature-title">Pembayaran & Tagihan</h3>
                            <p class="feature-description">
                                Sistem pembayaran terintegrasi untuk SPP, biaya sekolah, dan laporan keuangan real-time
                            </p>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3 class="feature-title">Laporan & Analisis</h3>
                            <p class="feature-description">
                                Dashboard analitik komprehensif untuk monitoring performa dan statistik sekolah
                            </p>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h3 class="feature-title">Akses Mobile</h3>
                            <p class="feature-description">
                                Interface responsif yang dapat diakses kapan saja melalui smartphone atau tablet
                            </p>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3 class="feature-title">Keamanan Data</h3>
                            <p class="feature-description">
                                Sistem keamanan berlapis dengan backup otomatis untuk melindungi data sekolah
                            </p>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <h3 class="feature-title">Kustomisasi Mudah</h3>
                            <p class="feature-description">
                                Pengaturan profil sekolah, logo, dan konfigurasi sistem yang fleksibel sesuai kebutuhan
                            </p>
                        </div>

                        <!-- New Unified Gate Scanner Feature -->
                        <div class="feature-card gate-scanner-card">
                            <div class="feature-icon">
                                <i class="fas fa-door-open"></i>
                            </div>
                            <h3 class="feature-title">🚪 Unified Gate Scanner</h3>
                            <p class="feature-description">
                                Sistem absensi gerbang terpadu - 1 perangkat melayani 3 lembaga dengan hemat biaya 60-70%
                            </p>
                            <div class="feature-action">
                                <a href="/unified-gate/scanner" class="btn-feature">
                                    <i class="fas fa-qrcode"></i>
                                    Akses Scanner
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scripts -->
        <script src="{{ asset('js/welcome.js') }}"></script>
    </body>
</html>
