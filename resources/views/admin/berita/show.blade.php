@extends('layouts.app_sneat_superadmin')

@section('title', 'Preview Berita')

@section('content')
<!-- Breadcrumb & Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.berita.index') }}">Berita</a>
                    </li>
                    <li class="breadcrumb-item active">Preview Berita</li>
                </ol>
            </nav>
            
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold py-3 mb-4">
                        <i class="bx bx-show me-2"></i>Preview Berita
                    </h4>
                </div>
                <div>
                    <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-primary me-2">
                        <i class="bx bx-edit me-1"></i>Edit
                    </a>
                    @if($berita->status == 'published')
                        <a href="{{ route('berita.show', $berita->slug) }}" target="_blank" class="btn btn-outline-info me-2">
                            <i class="bx bx-link-external me-1"></i>Lihat Publik
                        </a>
                    @endif
                    <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Article Content -->
            <div class="card mb-4">
                <div class="card-body">
                    <!-- Status Badge -->
                    <div class="mb-3">
                        @switch($berita->status)
                            @case('published')
                                <span class="badge bg-success">
                                    <i class="bx bx-check-circle me-1"></i>Dipublikasi
                                </span>
                                @break
                            @case('draft')
                                <span class="badge bg-warning">
                                    <i class="bx bx-edit me-1"></i>Draft
                                </span>
                                @break
                            @case('archived')
                                <span class="badge bg-secondary">
                                    <i class="bx bx-archive me-1"></i>Diarsipkan
                                </span>
                                @break
                        @endswitch
                        
                        @if($berita->is_featured)
                            <span class="badge bg-info ms-2">
                                <i class="bx bx-star me-1"></i>Unggulan
                            </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h1 class="mb-3">{{ $berita->judul }}</h1>

                    <!-- Meta Information -->
                    <div class="mb-4 pb-3 border-bottom">
                        <div class="row text-muted small">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bx bx-user me-2"></i>
                                    <span>{{ $berita->author->name }}</span>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bx bx-calendar me-2"></i>
                                    <span>
                                        @if($berita->published_at)
                                            {{ $berita->published_at->format('d M Y H:i') }}
                                        @else
                                            {{ $berita->created_at->format('d M Y H:i') }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bx bx-category me-2"></i>
                                    <span>{{ ucfirst($berita->kategori) }}</span>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bx bx-building me-2"></i>
                                    <span>
                                        @if($berita->lembaga)
                                            {{ $berita->lembaga->nama }}
                                        @else
                                            Yayasan
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Featured Image -->
                    @if($berita->gambar)
                    <div class="mb-4">
                        <img src="{{ Storage::url($berita->gambar) }}" alt="{{ $berita->judul }}" 
                             class="img-fluid rounded shadow-sm w-100" style="max-height: 400px; object-fit: cover;">
                    </div>
                    @endif

                    <!-- Excerpt -->
                    @if($berita->excerpt)
                    <div class="mb-4">
                        <div class="bg-light p-3 rounded">
                            <h6 class="text-muted mb-2">Ringkasan:</h6>
                            <p class="mb-0 lead">{{ $berita->excerpt }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Content -->
                    <div class="content-body">
                        {!! $berita->konten !!}
                    </div>

                    <!-- Tags -->
                    @if($berita->tags && count($berita->tags) > 0)
                    <div class="mt-4 pt-3 border-top">
                        <h6 class="text-muted mb-2">Tags:</h6>
                        @foreach($berita->tags as $tag)
                            <span class="badge bg-label-primary me-1 mb-1">{{ $tag }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Article Info -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-info-circle me-2"></i>Informasi Artikel
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td class="text-muted">ID:</td>
                            <td>{{ $berita->id }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Slug:</td>
                            <td>
                                <code>{{ $berita->slug }}</code>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status:</td>
                            <td>
                                @switch($berita->status)
                                    @case('published')
                                        <span class="badge bg-success">Dipublikasi</span>
                                        @break
                                    @case('draft')
                                        <span class="badge bg-warning">Draft</span>
                                        @break
                                    @case('archived')
                                        <span class="badge bg-secondary">Diarsipkan</span>
                                        @break
                                @endswitch
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kategori:</td>
                            <td><span class="badge bg-label-primary">{{ ucfirst($berita->kategori) }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Lembaga:</td>
                            <td>
                                @if($berita->lembaga)
                                    {{ $berita->lembaga->nama }}
                                @else
                                    <em>Yayasan</em>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Unggulan:</td>
                            <td>
                                @if($berita->is_featured)
                                    <span class="badge bg-info">Ya</span>
                                @else
                                    <span class="badge bg-label-secondary">Tidak</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Statistics -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-bar-chart me-2"></i>Statistik
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="d-flex flex-column">
                                <div class="card-title mb-auto">
                                    <h4 class="mb-1 text-primary">{{ number_format($berita->views) }}</h4>
                                    <p class="mb-0 small text-muted">Views</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex flex-column">
                                <div class="card-title mb-auto">
                                    <h4 class="mb-1 text-info">{{ $berita->reading_time }}</h4>
                                    <p class="mb-0 small text-muted">Menit Baca</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="small text-muted">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Jumlah Kata:</span>
                            <span>{{ str_word_count(strip_tags($berita->konten)) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Jumlah Karakter:</span>
                            <span>{{ strlen(strip_tags($berita->konten)) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-time me-2"></i>Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-indicator bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Dibuat</h6>
                                <small class="text-muted">{{ $berita->created_at->format('d M Y H:i') }}</small>
                            </div>
                        </div>
                        @if($berita->updated_at != $berita->created_at)
                        <div class="timeline-item">
                            <div class="timeline-indicator bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Terakhir Diubah</h6>
                                <small class="text-muted">{{ $berita->updated_at->format('d M Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                        @if($berita->published_at)
                        <div class="timeline-item">
                            <div class="timeline-indicator bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Dipublikasi</h6>
                                <small class="text-muted">{{ $berita->published_at->format('d M Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-cog me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-primary btn-sm">
                            <i class="bx bx-edit me-1"></i>Edit Berita
                        </a>
                        
                        @if($berita->status == 'published')
                            <a href="{{ route('berita.show', $berita->slug) }}" target="_blank" class="btn btn-outline-info btn-sm">
                                <i class="bx bx-link-external me-1"></i>Lihat Publik
                            </a>
                        @endif
                        
                        <form method="POST" action="{{ route('admin.berita.destroy', $berita) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin menghapus berita ini?')">
                                <i class="bx bx-trash me-1"></i>Hapus Berita
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.content-body {
    line-height: 1.8;
    font-size: 16px;
}

.content-body h1, .content-body h2, .content-body h3, 
.content-body h4, .content-body h5, .content-body h6 {
    margin-top: 1.5rem;
    margin-bottom: 1rem;
}

.content-body p {
    margin-bottom: 1rem;
}

.content-body img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1rem 0;
}

.content-body blockquote {
    background-color: #f8f9fa;
    border-left: 4px solid #007bff;
    padding: 1rem;
    margin: 1rem 0;
    border-radius: 0 8px 8px 0;
}

.timeline {
    position: relative;
    padding-left: 1.5rem;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 0.5rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background-color: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 1rem;
}

.timeline-indicator {
    position: absolute;
    left: -2rem;
    top: 0.2rem;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content h6 {
    font-size: 0.875rem;
    font-weight: 600;
}

.table-borderless td {
    border: none;
    padding: 0.5rem 0;
}
</style>
@endpush

@push('scripts')
<script>
// Simple auto-hide alerts
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            if (alert.classList.contains('show')) {
                alert.classList.remove('show');
                setTimeout(function() {
                    alert.remove();
                }, 150);
            }
        }, 5000);
    });
});
</script>
@endpush
