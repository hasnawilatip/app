@extends('layouts.homepage')

@section('title', $berita->judul)

@section('meta')
<meta name="description" content="{{ $berita->excerpt }}">
<meta name="keywords" content="{{ $berita->tags ? implode(', ', $berita->tags) : '' }}">
<meta name="author" content="{{ $berita->author->name }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="article">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="{{ $berita->judul }}">
<meta property="og:description" content="{{ $berita->excerpt }}">
@if($berita->gambar)
<meta property="og:image" content="{{ Storage::url($berita->gambar) }}">
@endif

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ url()->current() }}">
<meta property="twitter:title" content="{{ $berita->judul }}">
<meta property="twitter:description" content="{{ $berita->excerpt }}">
@if($berita->gambar)
<meta property="twitter:image" content="{{ Storage::url($berita->gambar) }}">
@endif
@endsection

@section('content')
<!-- Breadcrumb -->
<section class="py-3 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('homepage') }}" class="text-decoration-none">
                        <i class="bx bx-home me-1"></i>Beranda
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('berita.index') }}" class="text-decoration-none">Berita</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('berita.kategori', $berita->kategori) }}" class="text-decoration-none">
                        {{ ucfirst($berita->kategori) }}
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($berita->judul, 50) }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Article Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <article class="news-article">
                    <!-- Article Header -->
                    <header class="article-header mb-4">
                        <!-- Status Badges -->
                        <div class="article-badges mb-3">
                            <span class="badge bg-{{ $berita->kategori == 'prestasi' ? 'success' : ($berita->kategori == 'pengumuman' ? 'warning text-dark' : 'primary') }} me-2">
                                {{ ucfirst($berita->kategori) }}
                            </span>
                            @if($berita->lembaga)
                                <span class="badge bg-info">{{ $berita->lembaga->nama }}</span>
                            @else
                                <span class="badge bg-secondary">Yayasan</span>
                            @endif
                            @if($berita->is_featured)
                                <span class="badge bg-warning text-dark ms-2">
                                    <i class="bx bx-star me-1"></i>Unggulan
                                </span>
                            @endif
                        </div>

                        <!-- Title -->
                        <h1 class="article-title">{{ $berita->judul }}</h1>

                        <!-- Meta Information -->
                        <div class="article-meta">
                            <div class="row text-muted">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="author-avatar me-2">
                                            <span class="avatar-initial rounded-circle bg-primary text-white">
                                                {{ substr($berita->author->name ?? 'N', 0, 1) }}
                                            </span>
                                        </div>
                                        <div>
                                            <small class="d-block">Ditulis oleh</small>
                                            <strong>{{ $berita->author->name }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="article-stats">
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="bx bx-calendar me-2"></i>
                                            <span>{{ $berita->published_at->format('d M Y') }}</span>
                                        </div>
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="bx bx-time me-2"></i>
                                            <span>{{ $berita->reading_time }} menit baca</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <i class="bx bx-show me-2"></i>
                                            <span>{{ number_format($berita->views) }} kali dilihat</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </header>

                    <!-- Featured Image -->
                    @if($berita->gambar)
                    <div class="article-image mb-4">
                        <img src="{{ Storage::url($berita->gambar) }}" 
                             alt="{{ $berita->judul }}" 
                             class="img-fluid rounded shadow-sm w-100">
                    </div>
                    @endif

                    <!-- Article Excerpt -->
                    @if($berita->excerpt)
                    <div class="article-excerpt bg-light p-4 rounded mb-4">
                        <h6 class="text-muted mb-2">
                            <i class="bx bx-info-circle me-1"></i>Ringkasan
                        </h6>
                        <p class="lead mb-0">{{ $berita->excerpt }}</p>
                    </div>
                    @endif

                    <!-- Article Body -->
                    <div class="article-body">
                        {!! $berita->konten !!}
                    </div>

                    <!-- Article Footer -->
                    <footer class="article-footer mt-5 pt-4 border-top">
                        <!-- Tags -->
                        @if($berita->tags && count($berita->tags) > 0)
                        <div class="article-tags mb-4">
                            <h6 class="text-muted mb-2">
                                <i class="bx bx-tag me-1"></i>Tags:
                            </h6>
                            @foreach($berita->tags as $tag)
                                <span class="badge bg-light text-dark border me-1 mb-1">{{ $tag }}</span>
                            @endforeach
                        </div>
                        @endif

                        <!-- Share Buttons -->
                        <div class="article-share">
                            <h6 class="text-muted mb-3">
                                <i class="bx bx-share me-1"></i>Bagikan:
                            </h6>
                            <div class="share-buttons">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                                   target="_blank" class="btn btn-facebook btn-sm me-2">
                                    <i class="bx bxl-facebook me-1"></i>Facebook
                                </a>
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($berita->judul) }}&url={{ urlencode(url()->current()) }}" 
                                   target="_blank" class="btn btn-twitter btn-sm me-2">
                                    <i class="bx bxl-twitter me-1"></i>Twitter
                                </a>
                                <a href="https://wa.me/?text={{ urlencode($berita->judul . ' - ' . url()->current()) }}" 
                                   target="_blank" class="btn btn-whatsapp btn-sm me-2">
                                    <i class="bx bxl-whatsapp me-1"></i>WhatsApp
                                </a>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="copyToClipboard()">
                                    <i class="bx bx-copy me-1"></i>Copy Link
                                </button>
                            </div>
                        </div>
                    </footer>
                </article>

                <!-- Related Articles -->
                @if($relatedBerita->count() > 0)
                <section class="related-articles mt-5">
                    <h3 class="section-title mb-4">
                        <i class="bx bx-news me-2"></i>Berita Terkait
                    </h3>
                    <div class="row">
                        @foreach($relatedBerita as $related)
                        <div class="col-md-6 mb-4">
                            <div class="card news-card-small h-100 shadow-sm">
                                @if($related->gambar)
                                    <div class="card-img-wrapper">
                                        <img src="{{ Storage::url($related->gambar) }}" 
                                             class="card-img-top" alt="{{ $related->judul }}">
                                    </div>
                                @endif
                                <div class="card-body">
                                    <div class="card-meta mb-2">
                                        <span class="badge bg-{{ $related->kategori == 'prestasi' ? 'success' : ($related->kategori == 'pengumuman' ? 'warning text-dark' : 'primary') }}">
                                            {{ ucfirst($related->kategori) }}
                                        </span>
                                    </div>
                                    <h6 class="card-title">
                                        <a href="{{ route('berita.show', $related->slug) }}" class="text-decoration-none">
                                            {{ $related->judul }}
                                        </a>
                                    </h6>
                                    <p class="card-text text-muted small">{{ Str::limit($related->excerpt, 100) }}</p>
                                    <div class="card-footer-info">
                                        <small class="text-muted">
                                            <i class="bx bx-calendar me-1"></i>
                                            {{ $related->formatted_published_at }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar">
                    <!-- Latest News -->
                    <div class="widget mb-4">
                        <h5 class="widget-title">
                            <i class="bx bx-time me-2"></i>Berita Terbaru
                        </h5>
                        <div class="latest-news">
                            @php
                                $latestNews = App\Models\Berita::published()
                                    ->where('id', '!=', $berita->id)
                                    ->latest('published_at')
                                    ->take(5)
                                    ->get();
                            @endphp
                            
                            @foreach($latestNews as $latest)
                            <div class="news-item d-flex mb-3">
                                @if($latest->gambar)
                                    <div class="news-thumb me-3">
                                        <img src="{{ Storage::url($latest->gambar) }}" 
                                             alt="{{ $latest->judul }}" 
                                             class="img-fluid rounded">
                                    </div>
                                @endif
                                <div class="news-content">
                                    <h6 class="news-title mb-1">
                                        <a href="{{ route('berita.show', $latest->slug) }}" class="text-decoration-none">
                                            {{ Str::limit($latest->judul, 60) }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">
                                        <i class="bx bx-calendar me-1"></i>
                                        {{ $latest->formatted_published_at }}
                                    </small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="widget mb-4">
                        <h5 class="widget-title">
                            <i class="bx bx-category me-2"></i>Kategori
                        </h5>
                        <div class="categories">
                            @php
                                $categories = [
                                    'umum' => 'Berita Umum',
                                    'akademik' => 'Akademik',
                                    'prestasi' => 'Prestasi',
                                    'kegiatan' => 'Kegiatan',
                                    'pengumuman' => 'Pengumuman'
                                ];
                            @endphp
                            
                            @foreach($categories as $key => $name)
                                @php
                                    $count = App\Models\Berita::published()->where('kategori', $key)->count();
                                @endphp
                                @if($count > 0)
                                <a href="{{ route('berita.kategori', $key) }}" 
                                   class="category-item d-flex justify-content-between align-items-center text-decoration-none mb-2">
                                    <span>{{ $name }}</span>
                                    <span class="badge bg-light text-dark">{{ $count }}</span>
                                </a>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Back to Top -->
                    <div class="widget">
                        <button type="button" class="btn btn-primary w-100" onclick="scrollToTop()">
                            <i class="bx bx-up-arrow-alt me-1"></i>Kembali ke Atas
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.article-title {
    color: #2c3e50;
    font-weight: 700;
    line-height: 1.3;
    margin-bottom: 1.5rem;
}

.author-avatar .avatar-initial {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

.article-meta {
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 1.5rem;
    margin-bottom: 1.5rem;
}

.article-body {
    line-height: 1.8;
    font-size: 16px;
    color: #333;
}

.article-body h1, .article-body h2, .article-body h3, 
.article-body h4, .article-body h5, .article-body h6 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    color: #2c3e50;
}

.article-body p {
    margin-bottom: 1.2rem;
    text-align: justify;
}

.article-body img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1.5rem 0;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.article-body blockquote {
    background-color: #f8f9fa;
    border-left: 4px solid #007bff;
    padding: 1.5rem;
    margin: 1.5rem 0;
    border-radius: 0 8px 8px 0;
    font-style: italic;
}

.article-body ul, .article-body ol {
    margin-bottom: 1.2rem;
    padding-left: 2rem;
}

.article-body li {
    margin-bottom: 0.5rem;
}

.share-buttons .btn {
    border-radius: 25px;
    padding: 0.375rem 1rem;
}

.btn-facebook {
    background-color: #3b5998;
    border-color: #3b5998;
    color: white;
}

.btn-twitter {
    background-color: #1da1f2;
    border-color: #1da1f2;
    color: white;
}

.btn-whatsapp {
    background-color: #25d366;
    border-color: #25d366;
    color: white;
}

.btn-facebook:hover, .btn-twitter:hover, .btn-whatsapp:hover {
    opacity: 0.8;
    color: white;
}

.news-card-small .card-img-top {
    height: 120px;
    object-fit: cover;
}

.widget {
    background: #fff;
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.widget-title {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #007bff;
}

.news-thumb {
    width: 60px;
    height: 60px;
    flex-shrink: 0;
}

.news-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.news-title a {
    color: #2c3e50;
    font-size: 0.875rem;
    font-weight: 500;
}

.news-title a:hover {
    color: #007bff;
}

.category-item {
    padding: 0.5rem;
    border-radius: 5px;
    color: #333;
    transition: background-color 0.3s ease;
}

.category-item:hover {
    background-color: #f8f9fa;
    color: #007bff;
}

.section-title {
    color: #2c3e50;
    font-weight: 600;
}

/* Responsive */
@media (max-width: 768px) {
    .article-title {
        font-size: 1.5rem;
    }
    
    .article-body {
        font-size: 15px;
    }
    
    .share-buttons .btn {
        display: block;
        width: 100%;
        margin-bottom: 0.5rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Copy to clipboard function
function copyToClipboard() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(function() {
        // Success feedback
        const btn = event.target.closest('button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="bx bx-check me-1"></i>Tersalin!';
        btn.classList.add('btn-success');
        btn.classList.remove('btn-outline-secondary');
        
        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-secondary');
        }, 2000);
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
    });
}

// Scroll to top function
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Reading progress indicator
document.addEventListener('DOMContentLoaded', function() {
    // Add reading progress bar
    const progressBar = document.createElement('div');
    progressBar.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 3px;
        background: linear-gradient(to right, #007bff, #0056b3);
        z-index: 9999;
        transition: width 0.3s ease;
    `;
    document.body.appendChild(progressBar);

    // Update progress on scroll
    window.addEventListener('scroll', function() {
        const article = document.querySelector('.article-body');
        if (article) {
            const articleTop = article.offsetTop;
            const articleHeight = article.offsetHeight;
            const windowTop = window.pageYOffset;
            const windowHeight = window.innerHeight;
            
            const progress = Math.min(
                Math.max((windowTop - articleTop + windowHeight) / articleHeight, 0),
                1
            ) * 100;
            
            progressBar.style.width = progress + '%';
        }
    });
});
</script>
@endpush
