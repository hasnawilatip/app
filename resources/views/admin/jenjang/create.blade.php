@extends('layouts.admin')

@section('title', 'Tambah Jenjang')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus me-2"></i>
                Tambah Jenjang Pendidikan
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.beranda') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.jenjang.index') }}">Jenjang</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('admin.jenjang.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Main Form -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Jenjang</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.jenjang.store') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Jenjang <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" 
                                           name="nama" 
                                           value="{{ old('nama') }}" 
                                           placeholder="contoh: MI"
                                           required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Nama singkat jenjang (contoh: MI, MTS, MA)</div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kode" class="form-label">Kode Jenjang <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('kode') is-invalid @enderror" 
                                           id="kode" 
                                           name="kode" 
                                           value="{{ old('kode') }}" 
                                           placeholder="contoh: MI"
                                           maxlength="10"
                                           required>
                                    @error('kode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Kode unik untuk jenjang (akan otomatis menjadi huruf besar)</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('nama_lengkap') is-invalid @enderror" 
                                   id="nama_lengkap" 
                                   name="nama_lengkap" 
                                   value="{{ old('nama_lengkap') }}" 
                                   placeholder="contoh: Madrasah Ibtidaiyah"
                                   required>
                            @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tingkat_awal" class="form-label">Tingkat Awal <span class="text-danger">*</span></label>
                                    <select class="form-select @error('tingkat_awal') is-invalid @enderror" 
                                            id="tingkat_awal" 
                                            name="tingkat_awal" 
                                            required>
                                        <option value="">Pilih Tingkat Awal</option>
                                        @for($i = 1; $i <= 15; $i++)
                                            <option value="{{ $i }}" {{ old('tingkat_awal') == $i ? 'selected' : '' }}>
                                                Kelas {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                    @error('tingkat_awal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tingkat_akhir" class="form-label">Tingkat Akhir <span class="text-danger">*</span></label>
                                    <select class="form-select @error('tingkat_akhir') is-invalid @enderror" 
                                            id="tingkat_akhir" 
                                            name="tingkat_akhir" 
                                            required>
                                        <option value="">Pilih Tingkat Akhir</option>
                                        @for($i = 1; $i <= 15; $i++)
                                            <option value="{{ $i }}" {{ old('tingkat_akhir') == $i ? 'selected' : '' }}>
                                                Kelas {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                    @error('tingkat_akhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" 
                                      name="deskripsi" 
                                      rows="3" 
                                      placeholder="Deskripsi tentang jenjang pendidikan ini...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="has_jurusan" 
                                               name="has_jurusan" 
                                               value="1"
                                               {{ old('has_jurusan') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="has_jurusan">
                                            <strong>Memiliki Sistem Jurusan</strong>
                                        </label>
                                    </div>
                                    <div class="form-text">Centang jika jenjang ini memiliki pembagian jurusan (seperti IPA, IPS, dll)</div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="has_ujian_nasional" 
                                               name="has_ujian_nasional" 
                                               value="1"
                                               {{ old('has_ujian_nasional') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="has_ujian_nasional">
                                            <strong>Memiliki Ujian Nasional</strong>
                                        </label>
                                    </div>
                                    <div class="form-text">Centang jika jenjang ini memiliki ujian nasional atau UNBK</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.jenjang.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Simpan Jenjang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Help Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle me-1"></i>
                        Panduan Pengisian
                    </h6>
                </div>
                <div class="card-body">
                    <h6 class="text-primary">Tips Pengisian Form:</h6>
                    <ul class="text-sm">
                        <li><strong>Nama Jenjang:</strong> Gunakan singkatan standar seperti MI, MTS, MA</li>
                        <li><strong>Kode:</strong> Harus unik, biasanya sama dengan nama jenjang</li>
                        <li><strong>Tingkat:</strong> Sesuaikan dengan standar pendidikan Indonesia</li>
                        <li><strong>Jurusan:</strong> Centang jika jenjang memiliki peminatan/jurusan</li>
                        <li><strong>Ujian Nasional:</strong> Centang jika jenjang memiliki UN/UNBK</li>
                    </ul>
                    
                    <div class="mt-3">
                        <h6 class="text-success">Contoh Konfigurasi:</h6>
                        <div class="border-start border-success ps-3">
                            <strong>MI (Madrasah Ibtidaiyah)</strong><br>
                            <small>Tingkat: 1-6, Tanpa Jurusan, Tanpa UN</small>
                        </div>
                        <div class="border-start border-info ps-3 mt-2">
                            <strong>MTS (Madrasah Tsanawiyah)</strong><br>
                            <small>Tingkat: 7-9, Tanpa Jurusan, Dengan UN</small>
                        </div>
                        <div class="border-start border-warning ps-3 mt-2">
                            <strong>MA (Madrasah Aliyah)</strong><br>
                            <small>Tingkat: 10-12, Dengan Jurusan, Dengan UN</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-secondary">
                        <i class="fas fa-bolt me-1"></i>
                        Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="fillMI()">
                            <i class="fas fa-magic me-1"></i>
                            Isi Template MI
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="fillMTS()">
                            <i class="fas fa-magic me-1"></i>
                            Isi Template MTS
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="fillMA()">
                            <i class="fas fa-magic me-1"></i>
                            Isi Template MA
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-fill templates
function fillMI() {
    document.getElementById('nama').value = 'MI';
    document.getElementById('kode').value = 'MI';
    document.getElementById('nama_lengkap').value = 'Madrasah Ibtidaiyah';
    document.getElementById('tingkat_awal').value = '1';
    document.getElementById('tingkat_akhir').value = '6';
    document.getElementById('has_jurusan').checked = false;
    document.getElementById('has_ujian_nasional').checked = false;
    document.getElementById('deskripsi').value = 'Jenjang pendidikan dasar setara Sekolah Dasar (SD) dengan kurikulum berbasis Islam.';
}

function fillMTS() {
    document.getElementById('nama').value = 'MTS';
    document.getElementById('kode').value = 'MTS';
    document.getElementById('nama_lengkap').value = 'Madrasah Tsanawiyah';
    document.getElementById('tingkat_awal').value = '7';
    document.getElementById('tingkat_akhir').value = '9';
    document.getElementById('has_jurusan').checked = false;
    document.getElementById('has_ujian_nasional').checked = true;
    document.getElementById('deskripsi').value = 'Jenjang pendidikan menengah pertama setara SMP dengan kurikulum berbasis Islam.';
}

function fillMA() {
    document.getElementById('nama').value = 'MA';
    document.getElementById('kode').value = 'MA';
    document.getElementById('nama_lengkap').value = 'Madrasah Aliyah';
    document.getElementById('tingkat_awal').value = '10';
    document.getElementById('tingkat_akhir').value = '12';
    document.getElementById('has_jurusan').checked = true;
    document.getElementById('has_ujian_nasional').checked = true;
    document.getElementById('deskripsi').value = 'Jenjang pendidikan menengah atas setara SMA dengan kurikulum berbasis Islam dan sistem peminatan.';
}

// Auto-update kode when nama changes
document.getElementById('nama').addEventListener('input', function() {
    if (document.getElementById('kode').value === '') {
        document.getElementById('kode').value = this.value.toUpperCase();
    }
});

// Validate tingkat range
document.getElementById('tingkat_awal').addEventListener('change', validateTingkatRange);
document.getElementById('tingkat_akhir').addEventListener('change', validateTingkatRange);

function validateTingkatRange() {
    const awal = parseInt(document.getElementById('tingkat_awal').value);
    const akhir = parseInt(document.getElementById('tingkat_akhir').value);
    
    if (awal && akhir && awal > akhir) {
        alert('Tingkat akhir harus lebih besar atau sama dengan tingkat awal!');
        document.getElementById('tingkat_akhir').value = '';
    }
}

// Form validation before submit
document.querySelector('form').addEventListener('submit', function(e) {
    const awal = parseInt(document.getElementById('tingkat_awal').value);
    const akhir = parseInt(document.getElementById('tingkat_akhir').value);
    
    if (awal > akhir) {
        e.preventDefault();
        alert('Silakan perbaiki rentang tingkat kelas terlebih dahulu!');
        return false;
    }
});
</script>
@endpush
