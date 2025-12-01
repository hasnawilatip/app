<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Login - {{ config('app.name', 'Aplikasi Managemen Madrasah') }}</title>
    
    <!-- Favicon -->
    @if(file_exists(public_path('storage/logo.png')))
      <link rel="icon" type="image/png" href="{{ asset('storage/logo.png') }}" />
    @else
      <link rel="icon" type="image/x-icon" href="{{ asset('sneat') }}/assets/img/favicon/favicon.ico" />
    @endif

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- BoxIcons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .portal-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .portal-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            max-width: 900px;
            width: 100%;
        }
        
        .logo-section {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo-section img {
            width: 80px;
            height: 80px;
            margin-bottom: 1rem;
        }
        
        .role-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            height: 100%;
            text-decoration: none;
            color: inherit;
        }
        
        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-color: #667eea;
            text-decoration: none;
            color: inherit;
        }
        
        .role-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }
        
        .role-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .role-description {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .btn-role {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-role:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .system-info {
            background: rgba(102, 126, 234, 0.1);
            border-radius: 10px;
            padding: 1rem;
            margin-top: 2rem;
            text-align: center;
        }
        
        .system-info h6 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        
        .system-info p {
            color: #6c757d;
            margin: 0;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="portal-container">
        <!-- Success Message -->
        @if(session('message'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bx bx-check-circle me-2"></i>{{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        <div class="portal-card">
            <!-- Logo Section -->
            <div class="logo-section">
                @if(file_exists(public_path('storage/logo.png')))
                    <img src="{{ asset('storage/logo.png') }}" alt="Logo" class="mb-3">
                @else
                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bx bx-school text-white" style="font-size: 2.5rem;"></i>
                    </div>
                @endif
                <h2 class="fw-bold text-primary mb-2">Portal Login</h2>
                <p class="text-muted">{{ config('app.name', 'Aplikasi Managemen Madrasah') }}</p>
            </div>

            <!-- Role Selection -->
            <div class="row g-4">
                <!-- Super Admin -->
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('login', ['role' => 'superadmin']) }}" class="role-card d-block">
                        <i class="bx bx-crown role-icon text-danger"></i>
                        <div class="role-title">Super Admin</div>
                        <div class="role-description">Administrator sistem & yayasan</div>
                        <button class="btn btn-role">
                            <i class="bx bx-log-in me-1"></i>Login
                        </button>
                    </a>
                </div>

                <!-- Admin Yayasan -->
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('login', ['role' => 'yayasan']) }}" class="role-card d-block">
                        <i class="bx bx-buildings role-icon text-info"></i>
                        <div class="role-title">Admin Yayasan</div>
                        <div class="role-description">Pengelola yayasan dan lembaga</div>
                        <button class="btn btn-role">
                            <i class="bx bx-log-in me-1"></i>Login
                        </button>
                    </a>
                </div>

                <!-- Admin Lembaga -->
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('login', ['role' => 'lembaga']) }}" class="role-card d-block">
                        <i class="bx bx-user-circle role-icon text-primary"></i>
                        <div class="role-title">Admin Lembaga</div>
                        <div class="role-description">Pengelola institusi dan administrasi</div>
                        <button class="btn btn-role">
                            <i class="bx bx-log-in me-1"></i>Login
                        </button>
                    </a>
                </div>

                <!-- Guru -->
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('login', ['role' => 'guru']) }}" class="role-card d-block">
                        <i class="bx bx-chalkboard role-icon text-success"></i>
                        <div class="role-title">Guru</div>
                        <div class="role-description">Pengajar dan pendidik siswa</div>
                        <button class="btn btn-role">
                            <i class="bx bx-log-in me-1"></i>Login
                        </button>
                    </a>
                </div>
            </div>

            <!-- Second Row -->
            <div class="row g-4 mt-2">
                <!-- Wali Murid -->
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('login', ['role' => 'wali']) }}" class="role-card d-block">
                        <i class="bx bx-group role-icon text-warning"></i>
                        <div class="role-title">Wali Murid</div>
                        <div class="role-description">Orang tua/wali siswa</div>
                        <button class="btn btn-role">
                            <i class="bx bx-log-in me-1"></i>Login
                        </button>
                    </a>
                </div>

                <!-- Siswa -->
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('login', ['role' => 'siswa']) }}" class="role-card d-block">
                        <i class="bx bx-user-detail role-icon text-secondary"></i>
                        <div class="role-title">Siswa</div>
                        <div class="role-description">Peserta didik</div>
                        <button class="btn btn-role">
                            <i class="bx bx-log-in me-1"></i>Login
                        </button>
                    </a>
                </div>
            </div>

            <!-- System Info -->
            <div class="system-info">
                <h6><i class="bx bx-info-circle me-1"></i>Informasi Sistem</h6>
                <p>Sistem Manajemen Madrasah Terintegrasi</p>
                <p>Kelola data siswa, guru, keuangan, dan akademik dalam satu platform</p>
            </div>

            <!-- Footer Links -->
            <div class="text-center mt-3">
                <small class="text-muted">
                    <a href="#" class="text-decoration-none me-3">Bantuan</a>
                    <a href="#" class="text-decoration-none me-3">Kontak</a>
                    <a href="#" class="text-decoration-none">Tentang</a>
                </small>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Animation on load -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.role-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>
