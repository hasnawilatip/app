@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Berita')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detail Berita</h4>
                    <div>
                        <a href="{{ route('lembaga.berita.edit', ['lembaga' => $lembaga->id, 'beritum' => $berita->id]) }}" 
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('lembaga.berita.index', ['lembaga' => $lembaga->id]) }}" 
                           class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <!-- Gambar Utama -->
                            @if($berita->gambar_utama)
                                <div class="mb-4">
                                    <img src="{{ Storage::url($berita->gambar_utama) }}" 
                                         alt="{{ $berita->judul }}" 
                                         class="img-fluid rounded" 
                                         style="max-height: 400px; width: 100%; object-fit: cover;">
                                </div>
                            @endif

                            <!-- Judul -->
                            <h1 class="mb-3">{{ $berita->judul }}</h1>

                            <!-- Meta Info -->
                            <div class="mb-4">
                                <small class="text-muted">
                                    <i class="fas fa-user"></i> {{ $berita->author->name ?? 'Admin' }} | 
                                    <i class="fas fa-calendar"></i> {{ $berita->created_at->format('d M Y H:i') }} |
                                    <i class="fas fa-eye"></i> {{ $berita->views_count ?? 0 }} views
                                </small>
                            </div>

                            <!-- Excerpt -->
                            <div class="alert alert-light mb-4">
                                <strong>Ringkasan:</strong> {{ $berita->excerpt }}
                            </div>

                            <!-- Konten -->
                            <div class="content">
                                {!! nl2br(e($berita->konten)) !!}
                            </div>

                            <!-- Tags -->
                            @if($berita->tags && count($berita->tags) > 0)
                                <div class="mt-4">
                                    <h6>Tags:</h6>
                                    @foreach($berita->tags as $tag)
                                        <span class="badge bg-secondary me-1">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Galeri -->
                            @if($berita->galeri && count($berita->galeri) > 0)
                                <div class="mt-4">
                                    <h6>Galeri Foto:</h6>
                                    <div class="row">
                                        @foreach($berita->galeri as $foto)
                                            <div class="col-md-4 mb-3">
                                                <img src="{{ Storage::url($foto) }}" 
                                                     alt="Galeri" 
                                                     class="img-fluid rounded" 
                                                     style="height: 200px; width: 100%; object-fit: cover; cursor: pointer;"
                                                     onclick="showImageModal('{{ Storage::url($foto) }}')">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <!-- Info Card -->
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Informasi Berita</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Status:</strong><br>
                                        @if($berita->status == 'published')
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-warning">Draft</span>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <strong>Kategori:</strong><br>
                                        <span class="badge bg-info">{{ ucfirst($berita->kategori) }}</span>
                                    </div>

                                    @if($berita->is_featured)
                                        <div class="mb-3">
                                            <strong>Featured:</strong><br>
                                            <span class="badge bg-warning">
                                                <i class="fas fa-star"></i> Berita Unggulan
                                            </span>
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <strong>Komentar:</strong><br>
                                        @if($berita->allow_comments)
                                            <span class="badge bg-success">Diizinkan</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak Diizinkan</span>
                                        @endif
                                    </div>

                                    @if($berita->published_at)
                                        <div class="mb-3">
                                            <strong>Dipublikasi:</strong><br>
                                            <small>{{ $berita->published_at->format('d M Y H:i') }}</small>
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <strong>Terakhir Update:</strong><br>
                                        <small>{{ $berita->updated_at->format('d M Y H:i') }}</small>
                                    </div>
                                </div>
                            </div>

                            <!-- SEO Info -->
                            @if($berita->meta_description || $berita->meta_keywords)
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">SEO Information</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($berita->meta_description)
                                            <div class="mb-3">
                                                <strong>Meta Description:</strong><br>
                                                <small>{{ $berita->meta_description }}</small>
                                            </div>
                                        @endif

                                        @if($berita->meta_keywords)
                                            <div class="mb-3">
                                                <strong>Meta Keywords:</strong><br>
                                                <small>{{ $berita->meta_keywords }}</small>
                                            </div>
                                        @endif

                                        <div class="mb-3">
                                            <strong>Slug:</strong><br>
                                            <small>{{ $berita->slug }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Actions -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Aksi</h6>
                                </div>
                                <div class="card-body">
                                    @if($berita->status == 'draft')
                                        <form method="POST" action="{{ route('lembaga.berita.publish', ['lembaga' => $lembaga->id, 'id' => $berita->id]) }}" 
                                              class="mb-2">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm w-100">
                                                <i class="fas fa-upload"></i> Publish
                                            </button>
                                        </form>
                                    @elseif($berita->status == 'published')
                                        <form method="POST" action="{{ route('lembaga.berita.unpublish', ['lembaga' => $lembaga->id, 'id' => $berita->id]) }}" 
                                              class="mb-2">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-sm w-100">
                                                <i class="fas fa-download"></i> Unpublish
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('lembaga.berita.toggle-featured', ['lembaga' => $lembaga->id, 'id' => $berita->id]) }}" 
                                          class="mb-2">
                                        @csrf
                                        <button type="submit" class="btn {{ $berita->is_featured ? 'btn-warning' : 'btn-outline-warning' }} btn-sm w-100">
                                            <i class="fas fa-star"></i> 
                                            {{ $berita->is_featured ? 'Remove from Featured' : 'Set as Featured' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('lembaga.berita.destroy', ['lembaga' => $lembaga->id, 'beritum' => $berita->id]) }}" 
                                          onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm w-100">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Galeri Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Galeri" class="img-fluid">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showImageModal(imageUrl) {
    document.getElementById('modalImage').src = imageUrl;
    const modal = new bootstrap.Modal(document.getElementById('imageModal'));
    modal.show();
}
</script>
@endpush
@endsection
