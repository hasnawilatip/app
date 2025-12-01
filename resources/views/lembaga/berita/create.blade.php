@extends('layouts.app_sneat_lembaga')

@section('title', 'Tambah Berita')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Tambah Berita Baru</h4>
                    <a href="{{ route('lembaga.berita.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-secondary btn-sm float-end">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('lembaga.berita.store', ['lembaga' => $lembaga->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Judul -->
                                <div class="mb-3">
                                    <label for="judul" class="form-label">Judul Berita <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="judul" name="judul" 
                                           value="{{ old('judul') }}" required>
                                </div>

                                <!-- Excerpt -->
                                <div class="mb-3">
                                    <label for="excerpt" class="form-label">Ringkasan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="excerpt" name="excerpt" rows="3" 
                                              placeholder="Ringkasan singkat berita..." required>{{ old('excerpt') }}</textarea>
                                    <div class="form-text">Maksimal 500 karakter</div>
                                </div>

                                <!-- Konten -->
                                <div class="mb-3">
                                    <label for="konten" class="form-label">Konten Berita <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="konten" name="konten" rows="10" 
                                              placeholder="Tulis konten berita di sini..." required>{{ old('konten') }}</textarea>
                                </div>

                                <!-- Tags -->
                                <div class="mb-3">
                                    <label for="tags" class="form-label">Tags</label>
                                    <input type="text" class="form-control" id="tags" name="tags" 
                                           value="{{ old('tags') }}" placeholder="Pisahkan dengan koma (,)">
                                    <div class="form-text">Contoh: pendidikan, prestasi, kegiatan</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Status -->
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                                    </select>
                                </div>

                                <!-- Kategori -->
                                <div class="mb-3">
                                    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-control" id="kategori" name="kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach($kategoriOptions as $value => $label)
                                            <option value="{{ $value }}" {{ old('kategori') == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Gambar Utama -->
                                <div class="mb-3">
                                    <label for="gambar_utama" class="form-label">Gambar Utama</label>
                                    <input type="file" class="form-control" id="gambar_utama" name="gambar_utama" 
                                           accept="image/jpeg,image/png,image/jpg">
                                    <div class="form-text">Format: JPG, PNG. Maksimal 2MB</div>
                                </div>

                                <!-- Galeri -->
                                <div class="mb-3">
                                    <label for="galeri" class="form-label">Galeri Foto</label>
                                    <input type="file" class="form-control" id="galeri" name="galeri[]" 
                                           accept="image/jpeg,image/png,image/jpg" multiple>
                                    <div class="form-text">Pilih beberapa foto untuk galeri</div>
                                </div>

                                <!-- Featured -->
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" 
                                               value="1" {{ old('is_featured') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_featured">
                                            Berita Unggulan
                                        </label>
                                    </div>
                                </div>

                                <!-- Allow Comments -->
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="allow_comments" name="allow_comments" 
                                               value="1" {{ old('allow_comments') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="allow_comments">
                                            Izinkan Komentar
                                        </label>
                                    </div>
                                </div>

                                <!-- SEO Section -->
                                <hr>
                                <h6>SEO Settings</h6>
                                
                                <!-- Meta Description -->
                                <div class="mb-3">
                                    <label for="meta_description" class="form-label">Meta Description</label>
                                    <textarea class="form-control" id="meta_description" name="meta_description" rows="2" 
                                              placeholder="Deskripsi untuk mesin pencari...">{{ old('meta_description') }}</textarea>
                                    <div class="form-text">Maksimal 160 karakter</div>
                                </div>

                                <!-- Meta Keywords -->
                                <div class="mb-3">
                                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                    <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                                           value="{{ old('meta_keywords') }}" placeholder="keyword1, keyword2, keyword3">
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('lembaga.berita.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Berita
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate slug from title
    const judulInput = document.getElementById('judul');
    const excerptTextarea = document.getElementById('excerpt');
    const metaDescTextarea = document.getElementById('meta_description');
    
    // Character count for excerpt
    excerptTextarea.addEventListener('input', function() {
        const charCount = this.value.length;
        const maxChars = 500;
        const remaining = maxChars - charCount;
        
        let helpText = this.nextElementSibling;
        helpText.textContent = `${remaining} karakter tersisa`;
        
        if (remaining < 0) {
            helpText.classList.add('text-danger');
            this.classList.add('is-invalid');
        } else {
            helpText.classList.remove('text-danger');
            this.classList.remove('is-invalid');
        }
    });
    
    // Character count for meta description
    metaDescTextarea.addEventListener('input', function() {
        const charCount = this.value.length;
        const maxChars = 160;
        const remaining = maxChars - charCount;
        
        let helpText = this.nextElementSibling;
        helpText.textContent = `${remaining} karakter tersisa`;
        
        if (remaining < 0) {
            helpText.classList.add('text-danger');
            this.classList.add('is-invalid');
        } else {
            helpText.classList.remove('text-danger');
            this.classList.remove('is-invalid');
        }
    });
    
    // Auto-fill meta description from excerpt if empty
    excerptTextarea.addEventListener('blur', function() {
        if (metaDescTextarea.value.trim() === '') {
            metaDescTextarea.value = this.value.substring(0, 160);
            metaDescTextarea.dispatchEvent(new Event('input'));
        }
    });
});
</script>
@endpush
@endsection
