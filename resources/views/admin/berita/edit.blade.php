@extends('layouts.app_sneat_superadmin')

@section('title', 'Edit Berita')

@section('content')
<!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.berita.index') }}">Berita</a>
                    </li>
                    <li class="breadcrumb-item active">Edit Berita</li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Basic Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-edit me-2"></i>Edit Informasi Berita
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Title -->
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Berita <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                                   id="judul" name="judul" value="{{ old('judul', $berita->judul) }}" 
                                   placeholder="Masukkan judul berita..." required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Slug Display -->
                        <div class="mb-3">
                            <label class="form-label">URL Slug</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ url('/berita') }}/</span>
                                <input type="text" class="form-control" value="{{ $berita->slug }}" readonly>
                            </div>
                        </div>

                        <!-- Excerpt -->
                        <div class="mb-3">
                            <label for="excerpt" class="form-label">Ringkasan <small class="text-muted">(opsional)</small></label>
                            <textarea class="form-control @error('excerpt') is-invalid @enderror" 
                                      id="excerpt" name="excerpt" rows="3" 
                                      placeholder="Ringkasan singkat berita...">{{ old('excerpt', $berita->excerpt) }}</textarea>
                            <div class="form-text">Jika kosong, akan otomatis diambil dari konten utama.</div>
                            @error('excerpt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Content -->
                        <div class="mb-3">
                            <label for="konten" class="form-label">Konten Berita <span class="text-danger">*</span></label>
                            <div id="konten-editor"></div>
                            <textarea class="form-control @error('konten') is-invalid @enderror d-none" 
                                      id="konten" name="konten" required>{{ old('konten', $berita->konten) }}</textarea>
                            @error('konten')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tags -->
                        <div class="mb-3">
                            <label for="tags" class="form-label">Tags <small class="text-muted">(opsional)</small></label>
                            <input type="text" class="form-control @error('tags') is-invalid @enderror" 
                                   id="tags" name="tags" value="{{ old('tags', $berita->tags ? implode(', ', $berita->tags) : '') }}" 
                                   placeholder="tag1, tag2, tag3" data-bs-toggle="tooltip" 
                                   title="Pisahkan tags dengan koma">
                            <div class="form-text">Pisahkan tags dengan koma (,)</div>
                            @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-image me-2"></i>Gambar Utama
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Current Image -->
                        @if($berita->gambar)
                        <div class="mb-3">
                            <label class="form-label">Gambar Saat Ini</label>
                            <div class="border rounded p-3 bg-light">
                                <img src="{{ Storage::url($berita->gambar) }}" alt="Current Image" 
                                     class="img-fluid rounded mb-2" style="max-height: 200px;">
                                <div>
                                    <small class="text-muted">{{ basename($berita->gambar) }}</small>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label for="gambar" class="form-label">
                                {{ $berita->gambar ? 'Ganti Gambar' : 'Upload Gambar' }} 
                                <small class="text-muted">(opsional)</small>
                            </label>
                            <input type="file" class="form-control @error('gambar') is-invalid @enderror" 
                                   id="gambar" name="gambar" accept="image/*" onchange="previewImage(this)">
                            <div class="form-text">Format: JPG, PNG, GIF. Maksimal: 2MB</div>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- New Image Preview -->
                        <div id="imagePreview" class="d-none">
                            <div class="border rounded p-2 bg-light">
                                <img id="preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                                <div class="mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeImage()">
                                        <i class="bx bx-trash me-1"></i>Hapus Gambar Baru
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Article Stats -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-bar-chart me-2"></i>Statistik Artikel
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center mb-3">
                            <div class="col-6">
                                <div class="d-flex flex-column">
                                    <div class="card-title mb-auto">
                                        <h4 class="mb-1">{{ number_format($berita->views) }}</h4>
                                        <p class="mb-0">Views</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex flex-column">
                                    <div class="card-title mb-auto">
                                        <h4 class="mb-1">{{ $berita->reading_time }}</h4>
                                        <p class="mb-0">Menit Baca</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <small class="text-muted">
                                Dibuat: {{ $berita->created_at->format('d M Y H:i') }}<br>
                                Terakhir diubah: {{ $berita->updated_at->format('d M Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Publish Settings -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-cog me-2"></i>Pengaturan Publikasi
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="draft" {{ old('status', $berita->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $berita->status) == 'published' ? 'selected' : '' }}>Dipublikasi</option>
                                <option value="archived" {{ old('status', $berita->status) == 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Publish Date -->
                        <div class="mb-3" id="publishDateField">
                            <label for="published_at" class="form-label">Tanggal Publikasi</label>
                            <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror" 
                                   id="published_at" name="published_at" 
                                   value="{{ old('published_at', $berita->published_at ? $berita->published_at->format('Y-m-d\TH:i') : '') }}">
                            <div class="form-text">Kosongkan untuk publikasi otomatis saat status dipublikasi</div>
                            @error('published_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Featured -->
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" 
                                       {{ old('is_featured', $berita->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    <i class="bx bx-star me-1"></i>Berita Unggulan
                                </label>
                            </div>
                            <div class="form-text">Berita unggulan akan ditampilkan di halaman utama</div>
                        </div>
                    </div>
                </div>

                <!-- Category & Lembaga -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-category me-2"></i>Kategori & Lembaga
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Category -->
                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="umum" {{ old('kategori', $berita->kategori) == 'umum' ? 'selected' : '' }}>Berita Umum</option>
                                <option value="akademik" {{ old('kategori', $berita->kategori) == 'akademik' ? 'selected' : '' }}>Akademik</option>
                                <option value="prestasi" {{ old('kategori', $berita->kategori) == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                                <option value="kegiatan" {{ old('kategori', $berita->kategori) == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                                <option value="pengumuman" {{ old('kategori', $berita->kategori) == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Lembaga -->
                        @if(count($lembagas) > 0)
                        <div class="mb-3">
                            <label for="lembaga_id" class="form-label">Lembaga</label>
                            <select class="form-select @error('lembaga_id') is-invalid @enderror" id="lembaga_id" name="lembaga_id">
                                <option value="">Yayasan (Umum)</option>
                                @foreach($lembagas as $lembaga)
                                    <option value="{{ $lembaga->id }}" {{ old('lembaga_id', $berita->lembaga_id) == $lembaga->id ? 'selected' : '' }}>
                                        {{ $lembaga->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Pilih lembaga atau biarkan kosong untuk berita yayasan</div>
                            @error('lembaga_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>Update Berita
                            </button>
                            @if($berita->status == 'published')
                                <a href="{{ route('berita.show', $berita->slug) }}" target="_blank" class="btn btn-outline-info">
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
        </div>
    </form>
@endsection

@push('styles')
<!-- Quill Editor CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
.ql-editor {
    min-height: 300px;
}
</style>
@endpush

@push('scripts')
<!-- Quill Editor JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

<script>
// Initialize Quill Editor with existing content
var quill = new Quill('#konten-editor', {
    theme: 'snow',
    modules: {
        toolbar: [
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'align': [] }],
            ['blockquote', 'code-block'],
            ['link', 'image'],
            ['clean']
        ]
    },
    placeholder: 'Tulis konten berita di sini...'
});

// Set initial content
quill.root.innerHTML = document.querySelector('textarea[name="konten"]').value;

// Sync Quill content with textarea
quill.on('text-change', function() {
    document.querySelector('textarea[name="konten"]').value = quill.root.innerHTML;
});

// Image preview function
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('d-none');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Remove image function
function removeImage() {
    document.getElementById('gambar').value = '';
    document.getElementById('imagePreview').classList.add('d-none');
}

// Toggle publish date field based on status
document.getElementById('status').addEventListener('change', function() {
    const publishDateField = document.getElementById('publishDateField');
    if (this.value === 'published') {
        publishDateField.style.display = 'block';
    } else {
        publishDateField.style.display = 'none';
    }
});

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltips = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltips.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize publish date field visibility
    const status = document.getElementById('status').value;
    const publishDateField = document.getElementById('publishDateField');
    if (status !== 'published') {
        publishDateField.style.display = 'none';
    }
});
</script>
@endpush
