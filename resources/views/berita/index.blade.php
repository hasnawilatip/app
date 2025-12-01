@extends('layouts.homepage')

@section('title', 'Berita & Informasi')

@section('content')
<!-- Hero Section -->
<section class="hero-section bg-gradient-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Berita & Informasi</h1>
                <p class="lead mb-0">
                    Dapatkan informasi terkini seputar kegiatan, prestasi, dan pengumuman dari 
                    {{ config('app.name', 'Yayasan Pendidikan') }}
                </p>
            </div>
            <div class="col-lg-4 text-end">
                <i class="bx bx-news display-1 opacity-50"></i>
            </div>
        </div>
    </div>
</section>

<!-- Filter & Search -->
<section class="py-4 bg-light">
    <div class="container">
        <form method="GET" action="{{ route('berita.index') }}" class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bx bx-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Cari berita..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    <option value="umum" {{ request('kategori') == 'umum' ? 'selected' : '' }}>Berita Umum</option>
                    <option value="akademik" {{ request('kategori') == 'akademik' ? 'selected' : '' }}>Akademik</option>
                    <option value="prestasi" {{ request('kategori') == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                    <option value="kegiatan" {{ request('kategori') == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                    <option value="pengumuman" {{ request('kategori') == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="lembaga" class="form-select">
                    <option value="">Semua Lembaga</option>
                    <option value="yayasan" {{ request('lembaga') == 'yayasan' ? 'selected' : '' }}>Yayasan</option>
                    @foreach($lembagas as $lembaga)
                        <option value="{{ $lembaga->id }}" {{ request('lembaga') == $lembaga->id ? 'selected' : '' }}>
                            {{ $lembaga->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-filter me-1"></i>Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Featured News -->
@if(isset($featuredBerita) && $featuredBerita->count() > 0 && !request()->has('search') && !request()->has('kategori') && !request()->has('lembaga'))
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="section-title">
                    <i class="bx bx-star text-warning me-2"></i>Berita Unggulan
                </h2>
            </div>
        </div>
        <div class="row">
            @foreach((isset($featuredBerita) ? $featuredBerita : collect()) as $berita)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card news-card h-100 shadow-sm">
                    @if($berita->gambar)
                        <div class="card-img-wrapper">
                            <img src="{{ Storage::url($berita->gambar) }}" 
                                 class="card-img-top" alt="{{ $berita->judul }}">
                            <div class="featured-badge">
                                <i class="bx bx-star"></i>
                            </div>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div class="card-meta mb-2">
                            <span class="badge bg-warning text-dark me-2">{{ ucfirst($berita->kategori) }}</span>
                            @if($berita->lembaga)
                                <span class="badge bg-info">{{ $berita->lembaga->nama }}</span>
                            @else
                                <span class="badge bg-primary">Yayasan</span>
                            @endif
                        </div>
                        <h5 class="card-title">
                            <a href="{{ route('berita.show', $berita->slug) }}" class="text-decoration-none">
                                {{ $berita->judul }}
                            </a>
                        </h5>
                        <p class="card-text text-muted flex-grow-1">{{ $berita->excerpt }}</p>
                        <div class="card-footer-info">
                            <div class="d-flex justify-content-between align-items-center text-muted small">
                                <div>
                                    <i class="bx bx-calendar me-1"></i>
                                    {{ $berita->formatted_published_at }}
                                </div>
                                <div>
                                    <i class="bx bx-show me-1"></i>
                                    {{ number_format($berita->views) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- All News with Transparent Modern Design -->
<section class="py-5 {{ (isset($featuredBerita) && $featuredBerita->count() > 0 && !request()->filled('search')) ? 'bg-light' : '' }}">
    <div class="container">
        <!-- Section Header with Hero Style -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <div class="hero-badge mb-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                        <i class="bx bx-news me-2"></i>Berita & Informasi Terkini
                    </span>
                </div>
                <h2 class="hero-title mb-4">
                    @if(request()->filled('search'))
                        Hasil Pencarian: <span class="text-gradient">"{{ request('search') }}"</span>
                    @elseif(request()->filled('kategori'))
                        Kategori: <span class="text-gradient">{{ ucfirst(request('kategori')) }}</span>
                    @elseif(request()->filled('lembaga'))
                        @if(request('lembaga') == 'yayasan')
                            Berita <span class="text-gradient">Yayasan</span>
                        @else
                            Berita <span class="text-gradient">{{ $lembagas->find(request('lembaga'))->nama ?? 'Lembaga' }}</span>
                        @endif
                    @else
                        Semua <span class="text-gradient">Berita Terkini</span>
                    @endif
                </h2>
                @if($beritas->total() > 0)
                    <p class="hero-subtitle mb-4">
                        Menampilkan <strong>{{ $beritas->firstItem() }} - {{ $beritas->lastItem() }}</strong> 
                        dari <strong>{{ $beritas->total() }}</strong> berita yang tersedia
                    </p>
                @endif
                
                <!-- Hero Stats Style -->
                <div class="hero-stats mt-4">
                    <div class="row g-4 justify-content-center">
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <h3 class="stat-number animated">{{ $beritas->total() }}+</h3>
                                <p class="stat-label">Total Berita</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <h3 class="stat-number animated">{{ $lembagas->count() }}+</h3>
                                <p class="stat-label">Lembaga</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <h3 class="stat-number animated">5+</h3>
                                <p class="stat-label">Kategori</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <h3 class="stat-number animated">{{ date('Y') }}</h3>
                                <p class="stat-label">Tahun Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($beritas->count() > 0)
            <!-- News Cards with Transparent Style -->
            <div class="row">
                @foreach($beritas as $berita)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card news-card-transparent h-100 shadow-sm border-0" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);">
                        @if($berita->gambar)
                            <div class="card-img-wrapper position-relative">
                                <img src="{{ Storage::url($berita->gambar) }}" 
                                     class="card-img-top rounded-top" alt="{{ $berita->judul }}" 
                                     style="height: 200px; object-fit: cover;">
                                @if($berita->is_featured)
                                    <div class="featured-badge position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-warning text-dark">
                                            <i class="bx bx-star me-1"></i>Unggulan
                                        </span>
                                    </div>
                                @endif
                                <!-- Category Overlay -->
                                <div class="position-absolute bottom-0 start-0 m-2">
                                    <span class="badge bg-{{ $berita->kategori == 'prestasi' ? 'success' : ($berita->kategori == 'pengumuman' ? 'warning text-dark' : 'primary') }} bg-opacity-90">
                                        <i class="bx bx-tag me-1"></i>{{ ucfirst($berita->kategori) }}
                                    </span>
                                </div>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column p-4">
                            <!-- Lembaga Badge -->
                            <div class="mb-3">
                                @if($berita->lembaga)
                                    <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill">
                                        <i class="bx bx-building me-1"></i>{{ $berita->lembaga->nama }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1 rounded-pill">
                                        <i class="bx bx-home me-1"></i>Yayasan
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Title -->
                            <h5 class="card-title mb-3">
                                <a href="{{ route('berita.show', $berita->slug) }}" 
                                   class="text-decoration-none text-dark fw-bold stretched-link">
                                    {{ $berita->judul }}
                                </a>
                            </h5>
                            
                            <!-- Excerpt -->
                            <p class="card-text text-muted flex-grow-1 mb-3">{{ $berita->excerpt }}</p>
                            
                            <!-- Footer Info -->
                            <div class="card-footer-info border-top pt-3 mt-auto">
                                <div class="row g-2 text-muted small">
                                    <div class="col-6">
                                        <i class="bx bx-calendar text-primary me-1"></i>
                                        {{ $berita->formatted_published_at }}
                                    </div>
                                    <div class="col-6 text-end">
                                        <i class="bx bx-show text-success me-1"></i>
                                        {{ number_format($berita->views) }} views
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($beritas->hasPages())
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        {{ $beritas->links() }}
                    </div>
                </div>
            </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="row">
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bx bx-news display-1 text-muted mb-3"></i>
                        <h4 class="text-muted">Tidak ada berita ditemukan</h4>
                        <p class="text-muted">
                            @if(request()->filled('search'))
                                Coba gunakan kata kunci yang berbeda atau hapus filter pencarian.
                            @else
                                Belum ada berita yang dipublikasikan saat ini.
                            @endif
                        </p>
                        @if(request()->filled('search') || request()->filled('kategori') || request()->filled('lembaga'))
                            <a href="{{ route('berita.index') }}" class="btn btn-primary">
                                <i class="bx bx-refresh me-1"></i>Lihat Semua Berita
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@push('styles')
<style>
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
    overflow: hidden;
}

.news-card {
    border: none;
    transition: all 0.3s ease;
    overflow: hidden;
}

.news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.card-img-wrapper {
    position: relative;
    overflow: hidden;
}

.card-img-top {
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.news-card:hover .card-img-top {
    transform: scale(1.05);
}

.featured-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(255, 193, 7, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 50%;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-size: 16px;
}

.card-title a {
    color: #2c3e50;
    transition: color 0.3s ease;
}

.card-title a:hover {
    color: #3498db;
}

.card-meta .badge {
    font-size: 0.75rem;
}

.card-footer-info {
    border-top: 1px solid #f8f9fa;
    padding-top: 1rem;
    margin-top: auto;
}

.section-title {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 1rem;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Modern Transparent News Cards */
.news-card-transparent {
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    overflow: hidden;
    backdrop-filter: blur(15px);
    background: rgba(255, 255, 255, 0.9) !important;
}

.news-card-transparent:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
    background: rgba(255, 255, 255, 0.95) !important;
}

.news-card-transparent .card-img-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 15px 15px 0 0;
}

.news-card-transparent .card-img-top {
    transition: all 0.3s ease;
    height: 200px;
    object-fit: cover;
}

.news-card-transparent:hover .card-img-top {
    transform: scale(1.08);
}

.news-card-transparent .featured-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 5px 12px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(10px);
}

.news-card-transparent .card-body {
    padding: 1.5rem;
}

.news-card-transparent .card-title a {
    color: #2c3e50;
    font-weight: 700;
    font-size: 1.1rem;
    line-height: 1.4;
    text-decoration: none;
}

.news-card-transparent .card-title a:hover {
    color: #3498db;
}

.news-card-transparent .card-text {
    font-size: 0.95rem;
    line-height: 1.6;
    color: #6c757d;
}

.news-card-transparent .card-footer-info {
    border-top: 1px solid rgba(108, 117, 125, 0.1);
}

/* Hero Section Styles */
.hero-badge .badge {
    font-size: 0.9rem;
    font-weight: 600;
    padding: 0.6rem 1.2rem;
    border-radius: 50px;
    border: 1px solid rgba(13, 110, 253, 0.2);
}

.hero-title {
    font-size: 3rem;
    font-weight: 800;
    line-height: 1.2;
    color: #2c3e50;
    margin-bottom: 1.5rem;
}

.text-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 900;
}

.hero-subtitle {
    font-size: 1.1rem;
    color: #6c757d;
    font-weight: 500;
    line-height: 1.6;
}

.hero-stats {
    margin-top: 2rem;
    margin-bottom: 2rem;
}

.stat-item {
    text-align: center;
    padding: 1.8rem 1rem;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 249, 250, 0.8) 100%);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(20px);
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
}

.stat-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 249, 250, 0.9) 100%);
}

.stat-number {
    font-size: 2.2rem;
    font-weight: 800;
    margin-bottom: 0.5rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
}

.stat-number.animated {
    animation: countUp 2s ease-out;
}

.stat-label {
    font-size: 0.85rem;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0;
}

/* Background Patterns */
body {
    background: 
        radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(120, 199, 255, 0.05) 0%, transparent 50%);
}

.search-section {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 249, 250, 0.9) 100%);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.btn-filter {
    border-radius: 25px;
    padding: 0.6rem 1.4rem;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    backdrop-filter: blur(10px);
}

.btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.btn-primary.btn-filter {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.btn-outline-secondary.btn-filter:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
}

/* Animation */
@keyframes countUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.news-card-transparent {
    animation: fadeInUp 0.6s ease-out;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .hero-section h1 {
        font-size: 2rem;
    }
    
    .card-img-top {
        height: 150px;
    }

    .hero-title {
        font-size: 2.2rem;
    }

    .stat-number {
        font-size: 1.8rem;
    }

    .stat-item {
        padding: 1.2rem 0.8rem;
    }

    .news-card-transparent .card-img-top {
        height: 180px;
    }
}

@media (max-width: 576px) {
    .hero-title {
        font-size: 1.8rem;
    }

    .stat-number {
        font-size: 1.5rem;
    }

    .hero-badge .badge {
        font-size: 0.8rem;
        padding: 0.5rem 1rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Smooth scroll untuk internal links
document.addEventListener('DOMContentLoaded', function() {
    // Add loading animation for images
    const images = document.querySelectorAll('.card-img-top');
    images.forEach(img => {
        img.addEventListener('load', function() {
            this.style.opacity = '1';
        });
    });
});
</script>
@endpush
