@extends('layouts.homepage')

@section('title', config('app.name') . ' - Yayasan Pendidikan Islam')
@section('description', 'Profil dan informasi lengkap tentang lembaga pendidikan di bawah naungan ' . config('app.name'))

@section('content')
<!-- Modern Hero Section with Image Slider -->
<section class="modern-hero">
    @if($heroSlides->count() > 0)
    <!-- Hero Image Slider -->
    <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach($heroSlides as $index => $slide)
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" 
                    class="{{ $index === 0 ? 'active' : '' }}"></button>
            @endforeach
        </div>
        
        <div class="carousel-inner">
            @foreach($heroSlides as $index => $slide)
            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                <div class="hero-slide-bg" style="background-image: url('{{ $slide->image_url }}');">
                    <div class="hero-overlay"></div>
                </div>
                @if($slide->title || $slide->description || $slide->button_text)
                <div class="carousel-caption d-none d-md-block">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-8 text-center">
                                @if($slide->title)
                                <h2 class="slide-title mb-3">{{ $slide->title }}</h2>
                                @endif
                                @if($slide->description)
                                <p class="slide-description mb-4">{{ $slide->description }}</p>
                                @endif
                                @if($slide->button_text && $slide->button_link)
                                <a href="{{ $slide->button_link }}" class="btn btn-primary btn-lg">
                                    {{ $slide->button_text }}
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endforeach
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
    @else
    <!-- Fallback to default background if no slides -->
    <div class="hero-background">
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </div>
    @endif
    <div class="container">
        <div class="row align-items-center py-4">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                            <i class="bx bx-trophy me-2"></i>Pendidikan Berkualitas Tinggi
                        </span>
                    </div>
                    <h1 class="hero-title mb-3">
                        Membentuk 
                        <span class="text-gradient">Generasi Unggul</span>
                        <br>Berkarakter Islami
                    </h1>
                    <p class="hero-subtitle mb-4">
                        Bergabunglah dengan lebih dari <strong>{{ number_format($overallStats['total_siswa_semua']) }} siswa</strong> 
                        di {{ $overallStats['total_lembaga'] }} lembaga pendidikan terbaik yang mengintegrasikan 
                        ilmu pengetahuan modern dengan nilai-nilai Islam.
                    </p>
                    <div class="hero-actions">
                        @if($penerimaanSettings['aktif'])
                        <a href="#pendaftaran" class="btn btn-primary btn-lg me-3">
                            <i class="bx bx-rocket me-2"></i>Daftar Sekarang
                        </a>
                        @else
                        <button class="btn btn-secondary btn-lg me-3" disabled>
                            <i class="bx bx-time me-2"></i>Pendaftaran Ditutup
                        </button>
                        @endif
                        <a href="#about" class="btn btn-outline-primary btn-lg">
                            <i class="bx bx-play-circle me-2"></i>Pelajari Lebih Lanjut
                        </a>
                    </div>
                    <div class="hero-stats mt-4">
                        <div class="row g-4">
                            <div class="col-6 col-md-3">
                                <div class="stat-item">
                                    <h3 class="stat-number">{{ $overallStats['total_lembaga'] }}+</h3>
                                    <p class="stat-label">Lembaga</p>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="stat-item">
                                    <h3 class="stat-number">{{ number_format($overallStats['total_siswa_semua']) }}+</h3>
                                    <p class="stat-label">Siswa Aktif</p>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="stat-item">
                                    <h3 class="stat-number">{{ $overallStats['total_guru_semua'] }}+</h3>
                                    <p class="stat-label">Guru Profesional</p>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="stat-item">
                                    <h3 class="stat-number">{{ $overallStats['total_kelas_semua'] }}+</h3>
                                    <p class="stat-label">Kelas Tersedia</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-content news-style">
                    @if(isset($latestBerita) && $latestBerita && $latestBerita->count() > 0)
                        @php $firstBerita = $latestBerita->first(); @endphp
                        <div class="hero-badge mb-4">
                            <span class="badge bg-{{ $firstBerita->kategori == 'prestasi' ? 'success' : ($firstBerita->kategori == 'pengumuman' ? 'warning' : 'primary') }} bg-opacity-10 text-{{ $firstBerita->kategori == 'prestasi' ? 'success' : ($firstBerita->kategori == 'pengumuman' ? 'warning' : 'primary') }} px-3 py-2 rounded-pill">
                                <i class="bx bx-{{ $firstBerita->kategori == 'prestasi' ? 'trophy' : ($firstBerita->kategori == 'pengumuman' ? 'bell' : 'news') }} me-2"></i>{{ ucfirst($firstBerita->kategori) }} Terbaru
                            </span>
                        </div>
                        
                        @if($firstBerita->gambar)
                            <div class="hero-news-image mb-4">
                                <img src="{{ Storage::url($firstBerita->gambar) }}" alt="{{ $firstBerita->judul }}" class="img-fluid rounded-3 shadow-lg">
                                @if($firstBerita->is_featured)
                                    <div class="featured-overlay">
                                        <span class="badge bg-warning text-dark">
                                            <i class="bx bx-star me-1"></i>Unggulan
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endif
                        
                        <h1 class="hero-title mb-3">
                            <span class="text-gradient">{{ $firstBerita->judul }}</span>
                        </h1>
                        
                        <p class="hero-subtitle mb-3">
                            {{ Str::limit($firstBerita->excerpt, 200) }}
                        </p>
                        
                        <div class="hero-meta mb-3">
                            <div class="row g-3">
                                <div class="col-auto">
                                    <span class="meta-item">
                                        <i class="bx bx-calendar text-primary me-1"></i>
                                        {{ $firstBerita->created_at->format('d M Y') }}
                                    </span>
                                </div>
                                <div class="col-auto">
                                    <span class="meta-item">
                                        <i class="bx bx-show text-success me-1"></i>
                                        {{ number_format($firstBerita->views) }} views
                                    </span>
                                </div>
                                @if($firstBerita->lembaga)
                                    <div class="col-auto">
                                        <span class="meta-item">
                                            <i class="bx bx-building text-info me-1"></i>
                                            {{ $firstBerita->lembaga->nama }}
                                        </span>
                                    </div>
                                @else
                                    <div class="col-auto">
                                        <span class="meta-item">
                                            <i class="bx bx-home text-secondary me-1"></i>
                                            Yayasan
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="hero-actions mb-3">
                            <a href="{{ route('berita.show', $firstBerita->slug) }}" class="btn btn-primary btn-lg me-3">
                                <i class="bx bx-right-arrow-alt me-2"></i>Baca Selengkapnya
                            </a>
                            <a href="{{ route('berita.index') }}" class="btn btn-outline-primary btn-lg">
                                <i class="bx bx-news me-2"></i>Semua Berita
                            </a>
                        </div>
                        
                        <!-- Latest News Stats -->
                        <div class="hero-stats mt-3">
                            <div class="row g-4">
                                <div class="col-6 col-md-3">
                                    <div class="stat-item">
                                        <h3 class="stat-number animated">{{ $latestBerita->count() }}+</h3>
                                        <p class="stat-label">Berita Terbaru</p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="stat-item">
                                        <h3 class="stat-number animated">{{ $latestBerita->where('kategori', 'prestasi')->count() }}+</h3>
                                        <p class="stat-label">Prestasi</p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="stat-item">
                                        <h3 class="stat-number animated">{{ $latestBerita->where('kategori', 'pengumuman')->count() }}+</h3>
                                        <p class="stat-label">Pengumuman</p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="stat-item">
                                        <h3 class="stat-number animated">{{ $latestBerita->sum('views') }}+</h3>
                                        <p class="stat-label">Total Views</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Fallback jika tidak ada berita -->
                        <div class="hero-badge mb-3">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                <i class="bx bx-news me-2"></i>Berita & Informasi
                            </span>
                        </div>
                        <h1 class="hero-title mb-3">
                            Tetap <span class="text-gradient">Terupdate</span>
                            <br>dengan Berita Terbaru
                        </h1>
                        <p class="hero-subtitle mb-4">
                            Dapatkan informasi terkini seputar kegiatan pendidikan, 
                            prestasi siswa, dan pengumuman penting dari lembaga kami.
                        </p>
                        <div class="hero-actions">
                            <a href="{{ route('berita.index') }}" class="btn btn-primary btn-lg me-3">
                                <i class="bx bx-news me-2"></i>Lihat Semua Berita
                            </a>
                            <a href="#programs" class="btn btn-outline-primary btn-lg">
                                <i class="bx bx-play-circle me-2"></i>Program Kami
                            </a>
                        </div>
                        <div class="hero-stats mt-3">
                            <div class="row g-4">
                                <div class="col-6 col-md-3">
                                    <div class="stat-item">
                                        <h3 class="stat-number animated">3+</h3>
                                        <p class="stat-label">Lembaga</p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="stat-item">
                                        <h3 class="stat-number animated">0+</h3>
                                        <p class="stat-label">Siswa Aktif</p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="stat-item">
                                        <h3 class="stat-number animated">1+</h3>
                                        <p class="stat-label">Guru Profesional</p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="stat-item">
                                        <h3 class="stat-number animated">1+</h3>
                                        <p class="stat-label">Kelas Tersedia</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- News Section -->
@if($latestBerita->count() > 1)
<section id="berita" class="news-section py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <div class="section-badge">
                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                    <i class="bx bx-news me-2"></i>Berita & Informasi
                </span>
            </div>
            <h2 class="section-title mt-3">Berita Lainnya</h2>
            <p class="section-subtitle">Ikuti perkembangan terbaru dan informasi penting dari lembaga kami</p>
        </div>
        
        <div class="row g-4">
            @foreach($latestBerita->skip(1)->take(3) as $berita)
                <div class="col-lg-4 col-md-6">
                    <div class="news-card h-100">
                        @if($berita->gambar)
                            <div class="news-image">
                                <img src="{{ Storage::url($berita->gambar) }}" 
                                     alt="{{ $berita->judul }}" 
                                     class="card-img-top"
                                     style="height: 200px; object-fit: cover;">
                            </div>
                        @endif
                        <div class="card-body p-4">
                            <div class="news-meta mb-2">
                                <small class="text-muted">
                                    <i class="bx bx-calendar me-1"></i>
                                    {{ $berita->created_at->format('d M Y') }}
                                </small>
                            </div>
                            <h5 class="news-title mb-3">
                                <a href="{{ route('berita.show', $berita->slug) }}" 
                                   class="text-decoration-none text-dark">
                                    {{ $berita->judul }}
                                </a>
                            </h5>
                            <p class="news-excerpt text-muted mb-3">
                                {{ Str::limit(strip_tags($berita->content), 100) }}
                            </p>
                            <a href="{{ route('berita.show', $berita->slug) }}" 
                               class="btn btn-outline-info btn-sm">
                                <i class="bx bx-right-arrow-alt me-1"></i>
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        @if($latestBerita->count() > 4)
            <div class="text-center mt-5">
                <a href="{{ route('berita.index') }}" class="btn btn-info btn-lg">
                    <i class="bx bx-news me-2"></i>Lihat Semua Berita
                </a>
            </div>
        @endif
    </div>
</section>
@endif

<!-- Features Section -->
<section id="programs" class="features-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <div class="section-badge">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                    Program Unggulan
                </span>
            </div>
            <h2 class="section-title mt-3">Mengapa Memilih Kami?</h2>
            <p class="section-subtitle">Komitmen kami untuk memberikan pendidikan terbaik dengan fasilitas modern</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon bg-primary">
                        <i class="bx bx-book-reader"></i>
                    </div>
                    <h4 class="feature-title">Kurikulum Terintegrasi</h4>
                    <p class="feature-description">
                        Menggabungkan kurikulum nasional dengan nilai-nilai Islam dalam pembelajaran yang komprehensif.
                    </p>
                    <div class="feature-stats">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Kurikulum Terakreditasi</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon bg-success">
                        <i class="bx bx-user-check"></i>
                    </div>
                    <h4 class="feature-title">Guru Berpengalaman</h4>
                    <p class="feature-description">
                        Tenaga pengajar profesional dengan pengalaman bertahun-tahun dalam bidang pendidikan.
                    </p>
                    <div class="feature-stats">
                        <span class="stat-number">{{ $overallStats['total_guru_semua'] }}+</span>
                        <span class="stat-label">Guru Profesional</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon bg-warning">
                        <i class="bx bx-trophy"></i>
                    </div>
                    <h4 class="feature-title">Prestasi Gemilang</h4>
                    <p class="feature-description">
                        Track record prestasi akademik dan non-akademik yang membanggakan di tingkat regional dan nasional.
                    </p>
                    <div class="feature-stats">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Penghargaan Diraih</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon bg-info">
                        <i class="bx bx-desktop"></i>
                    </div>
                    <h4 class="feature-title">Teknologi Modern</h4>
                    <p class="feature-description">
                        Fasilitas pembelajaran dengan teknologi terdepan untuk mendukung proses belajar mengajar.
                    </p>
                    <div class="feature-stats">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Akses Digital</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon bg-danger">
                        <i class="bx bx-heart"></i>
                    </div>
                    <h4 class="feature-title">Pembentukan Karakter</h4>
                    <p class="feature-description">
                        Program khusus pembentukan karakter Islami yang kuat dan kepribadian yang berakhlak mulia.
                    </p>
                    <div class="feature-stats">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Fokus Karakter</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon bg-purple">
                        <i class="bx bx-world"></i>
                    </div>
                    <h4 class="feature-title">Jaringan Alumni</h4>
                    <p class="feature-description">
                        Jaringan alumni yang kuat dan tersebar di berbagai profesi untuk mendukung masa depan siswa.
                    </p>
                    <div class="feature-stats">
                        <span class="stat-number">1000+</span>
                        <span class="stat-label">Alumni Sukses</span>
                    </div>
                </div>
            </div>
            
            <!-- Unified Gate Scanner Feature -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card gate-scanner-card">
                    <div class="feature-icon bg-orange">
                        <i class="bx bx-door-open"></i>
                    </div>
                    <h4 class="feature-title">🚪 Unified Gate Scanner</h4>
                    <p class="feature-description">
                        Sistem absensi gerbang terpadu - 1 perangkat melayani 3 lembaga dengan hemat biaya hingga 70%.
                    </p>
                    <div class="feature-stats">
                        <span class="stat-number">60-70%</span>
                        <span class="stat-label">Penghematan Biaya</span>
                    </div>
                    <div class="feature-action mt-3">
                        <a href="/unified-gate/scanner" class="btn btn-gate-scanner btn-sm">
                            <i class="bx bx-qr me-1"></i>Akses Scanner
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modern Lembaga Section -->
<section id="lembaga" class="programs-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <div class="section-badge">
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                    Lembaga Pendidikan
                </span>
            </div>
            <h2 class="section-title mt-3">Jenjang Pendidikan Kami</h2>
            <p class="section-subtitle">Dari tingkat dasar hingga menengah, kami menyediakan pendidikan terbaik</p>
        </div>
        
        @if(count($lembagaData) > 0)
        <div class="row g-4">
            @foreach($lembagaData as $data)
            <div class="col-lg-4 col-md-6">
                <div class="program-card">
                    <div class="program-header">
                        <div class="program-icon bg-{{ $data['jenjang']['color'] }}">
                            <i class="bx bx-{{ $data['jenjang']['level'] == 'TK' ? 'child' : ($data['jenjang']['level'] == 'SD' ? 'book' : ($data['jenjang']['level'] == 'SMP' ? 'book-reader' : ($data['jenjang']['level'] == 'SMA' ? 'graduation' : 'buildings'))) }}"></i>
                        </div>
                        <div class="program-level">
                            <span class="level-badge bg-{{ $data['jenjang']['color'] }}">{{ $data['jenjang']['level'] }}</span>
                        </div>
                    </div>
                    <div class="program-content">
                        <h4 class="program-title">{{ $data['lembaga']->nama }}</h4>
                        <p class="program-description">{{ $data['jenjang']['name'] }}</p>
                        
                        <div class="program-stats">
                            <div class="row g-3">
                                <div class="col-4">
                                    <div class="stat-box">
                                        <div class="stat-value">{{ $data['total_siswa'] }}</div>
                                        <div class="stat-label">Siswa</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-box">
                                        <div class="stat-value">{{ $data['total_guru'] }}</div>
                                        <div class="stat-label">Guru</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-box">
                                        <div class="stat-value">{{ $data['total_kelas'] }}</div>
                                        <div class="stat-label">Kelas</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="program-features">
                            <ul class="feature-list">
                                <li><i class="bx bx-check-circle text-success"></i> Kurikulum Terintegrasi</li>
                                <li><i class="bx bx-check-circle text-success"></i> Guru Berpengalaman</li>
                                <li><i class="bx bx-check-circle text-success"></i> Fasilitas Modern</li>
                            </ul>
                        </div>
                        
                        <div class="program-action">
                            <a href="{{ route('lembaga.profile', $data['lembaga']->id) }}" class="btn btn-outline-primary w-100">
                                <i class="bx bx-arrow-to-right me-2"></i>Pelajari Lebih Lanjut
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state text-center py-5">
            <div class="empty-icon">
                <i class="bx bx-buildings"></i>
            </div>
            <h4 class="empty-title">Belum Ada Data Lembaga</h4>
            <p class="empty-description">Data lembaga akan segera ditampilkan</p>
        </div>
        @endif
    </div>
</section>

<!-- Registration Section -->
@if($penerimaanSettings['aktif'])
<section id="pendaftaran" class="registration-section py-5 bg-gradient-primary">
    <div class="container">
        <div class="section-header text-center mb-5">
            <div class="section-badge">
                <span class="badge bg-white text-primary px-3 py-2 rounded-pill">
                    <i class="bx bx-user-plus me-2"></i>{{ $penerimaanSettings['judul'] }}
                </span>
            </div>
            <h2 class="section-title text-white mt-3">Daftarkan Putra-Putri Anda</h2>
            <p class="section-subtitle text-white-50">{{ $penerimaanSettings['deskripsi'] }}</p>
        </div>
        
        @if(count($lembagaData) > 0)
        <div class="row g-4">
            @foreach($lembagaData as $data)
            <div class="col-lg-4 col-md-6">
                <div class="registration-card">
                    <div class="registration-header">
                        <div class="registration-icon bg-{{ $data['jenjang']['color'] }}">
                            <i class="bx bx-{{ $data['jenjang']['level'] == 'TK' ? 'child' : ($data['jenjang']['level'] == 'SD' ? 'book' : ($data['jenjang']['level'] == 'SMP' ? 'book-reader' : ($data['jenjang']['level'] == 'SMA' ? 'graduation' : 'buildings'))) }}"></i>
                        </div>
                        <div class="registration-level">
                            <span class="level-badge bg-{{ $data['jenjang']['color'] }}">{{ $data['jenjang']['level'] }}</span>
                        </div>
                    </div>
                    <div class="registration-content">
                        <h4 class="registration-title">{{ $data['lembaga']->nama }}</h4>
                        <p class="registration-description">{{ $data['jenjang']['name'] }}</p>
                        
                        <div class="registration-info">
                            <div class="info-item">
                                <i class="bx bx-calendar text-success"></i>
                                <span>Pendaftaran Dibuka</span>
                            </div>
                            <div class="info-item">
                                <i class="bx bx-users text-info"></i>
                                <span>{{ $data['total_siswa'] }} Siswa Aktif</span>
                            </div>
                            <div class="info-item">
                                <i class="bx bx-award text-warning"></i>
                                <span>Akreditasi A</span>
                            </div>
                        </div>
                        
                        <div class="registration-features">
                            <ul class="feature-list">
                                <li><i class="bx bx-check-circle text-success"></i> Formulir Online</li>
                                <li><i class="bx bx-check-circle text-success"></i> Proses Cepat</li>
                                <li><i class="bx bx-check-circle text-success"></i> Konfirmasi Real-time</li>
                            </ul>
                        </div>
                        
                        <div class="registration-action">
                            <a href="{{ route('pendaftaran.form', $data['lembaga']->id) }}" class="btn btn-primary btn-lg w-100">
                                <i class="bx bx-user-plus me-2"></i>Daftar Sekarang
                            </a>
                            <a href="{{ route('lembaga.profile', $data['lembaga']->id) }}" class="btn btn-outline-primary w-100 mt-2">
                                <i class="bx bx-info-circle me-2"></i>Info Lengkap
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Registration CTA -->
        <div class="registration-cta mt-5">
            <div class="cta-card bg-white">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="cta-content">
                            <h3 class="cta-title text-dark">Butuh Bantuan dalam Pendaftaran?</h3>
                            <p class="cta-description text-muted">
                                Tim customer service kami siap membantu Anda 24/7. Hubungi kami melalui WhatsApp, telepon, atau email.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-center">
                        <div class="cta-actions">
                            @if($yayasanInfo['telepon'])
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $yayasanInfo['telepon']) }}" class="btn btn-success btn-lg me-2 mb-2" target="_blank">
                                <i class="bx bxl-whatsapp me-2"></i>WhatsApp
                            </a>
                            @endif
                            @if($yayasanInfo['telepon'])
                            <a href="tel:{{ $yayasanInfo['telepon'] }}" class="btn btn-outline-primary btn-lg mb-2">
                                <i class="bx bx-phone me-2"></i>Telepon
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="empty-state text-center py-5">
            <div class="empty-icon">
                <i class="bx bx-user-plus text-white"></i>
            </div>
            <h4 class="empty-title text-white">Pendaftaran Akan Segera Dibuka</h4>
            <p class="empty-description text-white-50">Pantau terus website ini untuk informasi pendaftaran terbaru</p>
        </div>
        @endif
    </div>
</section>
@endif

<!-- About Section -->
<section id="about" class="about-section py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-content">
                    <div class="section-badge mb-4">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                            Tentang Kami
                        </span>
                    </div>
                    <h2 class="about-title mb-4">{{ $yayasanInfo['nama'] }}</h2>
                    <p class="about-description mb-4">
                        Yayasan pendidikan yang telah berdedikasi dalam mencerdaskan bangsa melalui 
                        pendidikan yang berkualitas dan berkarakter Islami. Kami berkomitmen untuk 
                        membentuk generasi yang tidak hanya cerdas secara akademik, tetapi juga 
                        memiliki akhlak mulia dan karakter yang kuat.
                    </p>
                    
                    <div class="about-highlights">
                        @if($yayasanInfo['tahun_berdiri'])
                        <div class="highlight-item">
                            <div class="highlight-icon">
                                <i class="bx bx-calendar text-primary"></i>
                            </div>
                            <div class="highlight-content">
                                <h6 class="highlight-title">Berdiri Sejak</h6>
                                <p class="highlight-value">{{ $yayasanInfo['tahun_berdiri'] }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($yayasanInfo['akreditasi'])
                        <div class="highlight-item">
                            <div class="highlight-icon">
                                <i class="bx bx-award text-warning"></i>
                            </div>
                            <div class="highlight-content">
                                <h6 class="highlight-title">Akreditasi</h6>
                                <p class="highlight-value">{{ $yayasanInfo['akreditasi'] }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($yayasanInfo['nama_kepala'])
                        <div class="highlight-item">
                            <div class="highlight-icon">
                                <i class="bx bx-user-circle text-success"></i>
                            </div>
                            <div class="highlight-content">
                                <h6 class="highlight-title">Kepala Yayasan</h6>
                                <p class="highlight-value">{{ $yayasanInfo['nama_kepala'] }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="about-visual">
                    <div class="vision-mission-card">
                        <div class="card-header">
                            <h4 class="card-title">
                                <i class="bx bx-target-lock me-2"></i>Visi & Misi
                            </h4>
                        </div>
                        <div class="card-content">
                            <div class="vision-section mb-4">
                                <h5 class="section-title">
                                    <i class="bx bx-show me-2 text-primary"></i>Visi
                                </h5>
                                <p class="section-text">
                                    Menjadi lembaga pendidikan Islam terdepan yang menghasilkan generasi 
                                    beriman, berilmu, dan berakhlak mulia untuk kemajuan bangsa dan negara.
                                </p>
                            </div>
                            <div class="mission-section">
                                <h5 class="section-title">
                                    <i class="bx bx-bullseye me-2 text-success"></i>Misi
                                </h5>
                                <ul class="mission-list">
                                    <li>Menyelenggarakan pendidikan berkualitas tinggi</li>
                                    <li>Mengintegrasikan nilai-nilai Islam dalam pembelajaran</li>
                                    <li>Membentuk karakter dan akhlak mulia siswa</li>
                                    <li>Mengembangkan potensi siswa secara optimal</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="kontak" class="contact-section py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <div class="section-badge">
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                    Hubungi Kami
                </span>
            </div>
            <h2 class="section-title mt-3">Mari Berkoneksi</h2>
            <p class="section-subtitle">Untuk informasi lebih lanjut, jangan ragu untuk menghubungi kami</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="contact-card">
                    <div class="contact-icon bg-primary">
                        <i class="bx bx-map"></i>
                    </div>
                    <div class="contact-content">
                        <h4 class="contact-title">Alamat Kami</h4>
                        <p class="contact-info">
                            {{ $yayasanInfo['alamat'] ?: 'Alamat belum diatur' }}
                        </p>
                        <div class="contact-action">
                            <a href="#" class="contact-link" onclick="openMaps()">
                                <i class="bx bx-map-pin me-1"></i>Buka Peta
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="contact-card">
                    <div class="contact-icon bg-success">
                        <i class="bx bx-phone"></i>
                    </div>
                    <div class="contact-content">
                        <h4 class="contact-title">Telepon</h4>
                        <p class="contact-info">
                            @if($yayasanInfo['telepon'])
                                {{ $yayasanInfo['telepon'] }}
                            @else
                                Telepon belum diatur
                            @endif
                        </p>
                        @if($yayasanInfo['telepon'])
                        <div class="contact-action">
                            <a href="tel:{{ $yayasanInfo['telepon'] }}" class="contact-link">
                                <i class="bx bx-phone-call me-1"></i>Hubungi Sekarang
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="contact-card">
                    <div class="contact-icon bg-info">
                        <i class="bx bx-envelope"></i>
                    </div>
                    <div class="contact-content">
                        <h4 class="contact-title">Email</h4>
                        <p class="contact-info">
                            @if($yayasanInfo['email'])
                                {{ $yayasanInfo['email'] }}
                            @else
                                Email belum diatur
                            @endif
                        </p>
                        @if($yayasanInfo['email'])
                        <div class="contact-action">
                            <a href="mailto:{{ $yayasanInfo['email'] }}" class="contact-link">
                                <i class="bx bx-send me-1"></i>Kirim Email
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Call to Action -->
        <div class="cta-section mt-5">
            <div class="cta-card">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="cta-content">
                            <h3 class="cta-title">Siap Bergabung dengan Kami?</h3>
                            <p class="cta-description">
                                Dapatkan informasi lengkap tentang pendaftaran dan program-program unggulan kami. 
                                Tim kami siap membantu Anda dalam memilih jenjang pendidikan yang tepat.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-center">
                        <div class="cta-actions">
                            <a href="#pendaftaran" class="btn btn-primary btn-lg me-2 mb-2">
                                <i class="bx bx-user-plus me-2"></i>Daftar Sekarang
                            </a>
                            <a href="{{ route('berita.index') }}" class="btn btn-outline-primary btn-lg mb-2">
                                <i class="bx bx-info-circle me-2"></i>Info Lebih Lanjut
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Modern scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);
    
    // Observe all animated elements
    document.querySelectorAll('.feature-card, .program-card, .registration-card, .news-card-modern, .news-card, .contact-card, .about-content, .vision-mission-card').forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'opacity 0.8s ease-out, transform 0.8s ease-out';
        observer.observe(element);
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Counter animation for statistics
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-number, .stat-value');
        const animateCounter = (counter) => {
            const target = parseInt(counter.textContent.replace(/[^\d]/g, ''));
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    counter.textContent = counter.textContent.replace(/\d+/, target);
                    clearInterval(timer);
                } else {
                    counter.textContent = counter.textContent.replace(/\d+/, Math.floor(current));
                }
            }, 40);
        };
        
        counters.forEach(counter => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                        entry.target.classList.add('animated');
                        animateCounter(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(counter);
        });
    }
    
    // Initialize counter animation
    animateCounters();
    
    // Utility function for opening maps
    function openMaps() {
        const address = "{{ $yayasanInfo['alamat'] ?? '' }}";
        if (address) {
            const encodedAddress = encodeURIComponent(address);
            window.open(`https://www.google.com/maps/search/?api=1&query=${encodedAddress}`, '_blank');
        } else {
            alert('Alamat belum tersedia');
        }
    }
    
    // Add loading states for buttons
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (this.href && this.href.startsWith('http')) {
                this.innerHTML = `<i class="bx bx-loader-alt bx-spin me-2"></i>Loading...`;
                setTimeout(() => {
                    this.innerHTML = this.getAttribute('data-original-text') || 'Loading...';
                }, 2000);
            }
        });
    });
    
    // Parallax effect for hero shapes
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = document.querySelectorAll('.shape');
        const speed = 0.5;
        
        parallax.forEach((element, index) => {
            const yPos = -(scrolled * speed * (index + 1) * 0.1);
            element.style.transform = `translate3d(0, ${yPos}px, 0)`;
        });
    });
    
    // Add hover effects for feature cards
    document.querySelectorAll('.feature-card, .program-card, .registration-card, .news-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
</script>
@endpush
