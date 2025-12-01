@extends('layouts.app_sneat_superadmin')

@section('title', 'Detail Hero Slide')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Pengaturan Sistem /</span> Detail Hero Slide
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detail Hero Slide</h5>
                    <div>
                        <a href="{{ route('admin.hero-slides.edit', $heroSlide) }}" class="btn btn-warning btn-sm">
                            <i class="bx bx-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.hero-slides.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bx bx-arrow-back"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Slide Info -->
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <strong>Judul:</strong>
                                </div>
                                <div class="col-sm-9">
                                    {{ $heroSlide->title ?: '-' }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <strong>Deskripsi:</strong>
                                </div>
                                <div class="col-sm-9">
                                    {{ $heroSlide->description ?: '-' }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <strong>Teks Tombol:</strong>
                                </div>
                                <div class="col-sm-9">
                                    {{ $heroSlide->button_text ?: '-' }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <strong>Link Tombol:</strong>
                                </div>
                                <div class="col-sm-9">
                                    @if($heroSlide->button_link)
                                        <a href="{{ $heroSlide->button_link }}" target="_blank" class="text-primary">
                                            {{ $heroSlide->button_link }}
                                            <i class="bx bx-link-external ms-1"></i>
                                        </a>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <strong>Urutan:</strong>
                                </div>
                                <div class="col-sm-9">
                                    {{ $heroSlide->order }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <strong>Status:</strong>
                                </div>
                                <div class="col-sm-9">
                                    @if($heroSlide->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <strong>Dibuat:</strong>
                                </div>
                                <div class="col-sm-9">
                                    {{ $heroSlide->created_at->format('d F Y H:i') }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <strong>Diperbarui:</strong>
                                </div>
                                <div class="col-sm-9">
                                    {{ $heroSlide->updated_at->format('d F Y H:i') }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <!-- Image -->
                            <div class="text-center">
                                <label class="form-label fw-bold">Gambar Hero Slide</label>
                                <div class="mt-2">
                                    @if($heroSlide->image_path)
                                        <img src="{{ $heroSlide->image_url }}" 
                                             alt="{{ $heroSlide->title }}" 
                                             class="img-fluid rounded border shadow-sm"
                                             style="max-height: 300px; object-fit: cover;">
                                        <div class="mt-2">
                                            <small class="text-muted">{{ $heroSlide->image_path }}</small>
                                        </div>
                                    @else
                                        <div class="border rounded p-4 text-muted bg-light">
                                            <i class="bx bx-image-alt display-4"></i>
                                            <p class="mt-2 mb-0">Tidak ada gambar</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    @if($heroSlide->is_active)
                    <div class="row mt-4">
                        <div class="col-12">
                            <hr>
                            <h6 class="fw-bold">Preview Hero Slide</h6>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <h4 class="fw-bold text-dark">{{ $heroSlide->title }}</h4>
                                            @if($heroSlide->description)
                                                <p class="text-muted mb-3">{{ $heroSlide->description }}</p>
                                            @endif
                                            @if($heroSlide->button_text && $heroSlide->button_link)
                                                <a href="{{ $heroSlide->button_link }}" class="btn btn-primary">
                                                    {{ $heroSlide->button_text }}
                                                </a>
                                            @endif
                                        </div>
                                        <div class="col-md-6 text-end">
                                            @if($heroSlide->image_path)
                                                <img src="{{ $heroSlide->image_url }}" 
                                                     alt="{{ $heroSlide->title }}" 
                                                     class="img-fluid rounded"
                                                     style="max-height: 200px; object-fit: cover;">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <form action="{{ route('admin.hero-slides.toggle-status', $heroSlide) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-{{ $heroSlide->is_active ? 'warning' : 'success' }}">
                                            @if($heroSlide->is_active)
                                                <i class="bx bx-hide"></i> Nonaktifkan
                                            @else
                                                <i class="bx bx-show"></i> Aktifkan
                                            @endif
                                        </button>
                                    </form>
                                </div>
                                <div>
                                    <a href="{{ route('admin.hero-slides.edit', $heroSlide) }}" class="btn btn-warning">
                                        <i class="bx bx-edit"></i> Edit Slide
                                    </a>
                                    <form action="{{ route('admin.hero-slides.destroy', $heroSlide) }}" method="POST" 
                                          style="display: inline;" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus hero slide ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="bx bx-trash"></i> Hapus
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
@endsection
