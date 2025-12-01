@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Profile Lembaga')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Edit Profile Lembaga</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('lembaga.dashboard', ['lembaga' => $lembaga->id]) }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Edit Profile</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-building me-2"></i>
                        Informasi Lembaga
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('lembaga.profile.update', ['lembaga' => $lembaga->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label">Nama Lembaga *</label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama" name="nama" value="{{ old('nama', $lembaga->nama) }}" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="jenis" class="form-label">Jenjang</label>
                                <input type="text" class="form-control" id="jenis" 
                                       value="{{ $lembaga->jenis }}" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="npsn" class="form-label">NPSN (Nomor Pokok Sekolah Nasional)</label>
                                <input type="text" class="form-control @error('npsn') is-invalid @enderror" 
                                       id="npsn" name="npsn" value="{{ old('npsn', $lembaga->npsn) }}" maxlength="8" pattern="[0-9]{8}">
                                <div class="form-text">8 digit angka</div>
                                @error('npsn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="nsm" class="form-label">NSM (Nomor Statistik Madrasah)</label>
                                <input type="text" class="form-control @error('nsm') is-invalid @enderror" 
                                       id="nsm" name="nsm" value="{{ old('nsm', $lembaga->nsm) }}" maxlength="12" pattern="[0-9]{12}">
                                <div class="form-text">12 digit angka</div>
                                @error('nsm')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat *</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                      id="alamat" name="alamat" rows="3" required>{{ old('alamat', $lembaga->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Telepon</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone', $lembaga->phone) }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $lembaga->email) }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="kepala_sekolah" class="form-label">Kepala Sekolah</label>
                            <input type="text" class="form-control @error('kepala_sekolah') is-invalid @enderror" 
                                   id="kepala_sekolah" name="kepala_sekolah" value="{{ old('kepala_sekolah', $lembaga->kepala_sekolah) }}">
                            @error('kepala_sekolah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="logo" class="form-label">Logo Lembaga</label>
                            <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                                   id="logo" name="logo" accept="image/*">
                            <div class="form-text">
                                Format yang didukung: JPEG, PNG, JPG, GIF. Maksimal 2MB.
                            </div>
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('lembaga.dashboard', ['lembaga' => $lembaga->id]) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-image me-2"></i>
                        Logo Saat Ini
                    </h5>
                </div>
                <div class="card-body text-center">
                    @if($lembaga->logo)
                        <img src="{{ asset('storage/' . $lembaga->logo) }}" alt="Logo {{ $lembaga->nama }}" 
                             class="img-fluid rounded" style="max-height: 200px;">
                    @else
                        <div class="text-muted py-5">
                            <i class="bi bi-image fs-1"></i>
                            <p class="mt-2">Belum ada logo</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Informasi Yayasan
                    </h5>
                </div>
                <div class="card-body">
                    <p><strong>Nama Yayasan:</strong><br>{{ $lembaga->yayasan->nama ?? '-' }}</p>
                    <p><strong>Alamat:</strong><br>{{ $lembaga->yayasan->alamat ?? '-' }}</p>
                    @if($lembaga->yayasan->phone)
                        <p><strong>Telepon:</strong><br>{{ $lembaga->yayasan->phone }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}

.form-label {
    font-weight: 600;
    color: #495057;
}

.btn-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.btn-primary:hover {
    background-color: #0b5ed7;
    border-color: #0a58ca;
}
</style>
@endpush
