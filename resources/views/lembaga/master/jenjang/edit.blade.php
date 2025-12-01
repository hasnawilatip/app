@extends('layouts.app')

@section('title', 'Edit Jenjang')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title mb-0">
                                <i class="mdi mdi-pencil-outline"></i> Edit Jenjang: {{ $jenjang->nama }}
                            </h4>
                            <p class="text-muted mb-0">Edit informasi jenjang pendidikan</p>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('jenjang.index') }}" class="btn btn-secondary">
                                <i class="mdi mdi-arrow-left"></i> Kembali
                            </a>
                            <a href="{{ route('jenjang.show', $jenjang) }}" class="btn btn-info">
                                <i class="mdi mdi-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h6><i class="mdi mdi-alert-circle-outline"></i> Terdapat kesalahan:</h6>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('jenjang.update', $jenjang) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Informasi Dasar</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="kode" class="form-label required">Kode Jenjang</label>
                                                    <input type="text" class="form-control @error('kode') is-invalid @enderror" 
                                                           id="kode" name="kode" value="{{ old('kode', $jenjang->kode) }}" 
                                                           placeholder="Contoh: MI, MTS, MA" maxlength="10" required>
                                                    @error('kode')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="text-muted">Kode unik untuk jenjang (maksimal 10 karakter)</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="nama" class="form-label required">Nama Jenjang</label>
                                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                                           id="nama" name="nama" value="{{ old('nama', $jenjang->nama) }}" 
                                                           placeholder="Contoh: MI" maxlength="50" required>
                                                    @error('nama')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="nama_lengkap" class="form-label required">Nama Lengkap</label>
                                            <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" 
                                                   id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $jenjang->nama_lengkap) }}" 
                                                   placeholder="Contoh: Madrasah Ibtidaiyah" maxlength="100" required>
                                            @error('nama_lengkap')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="tingkat_awal" class="form-label required">Tingkat Awal</label>
                                                    <select class="form-select @error('tingkat_awal') is-invalid @enderror" 
                                                            id="tingkat_awal" name="tingkat_awal" required>
                                                        <option value="">Pilih Tingkat Awal</option>
                                                        @for($i = 1; $i <= 12; $i++)
                                                            <option value="{{ $i }}" {{ old('tingkat_awal', $jenjang->tingkat_awal) == $i ? 'selected' : '' }}>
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
                                                    <label for="tingkat_akhir" class="form-label required">Tingkat Akhir</label>
                                                    <select class="form-select @error('tingkat_akhir') is-invalid @enderror" 
                                                            id="tingkat_akhir" name="tingkat_akhir" required>
                                                        <option value="">Pilih Tingkat Akhir</option>
                                                        @for($i = 1; $i <= 12; $i++)
                                                            <option value="{{ $i }}" {{ old('tingkat_akhir', $jenjang->tingkat_akhir) == $i ? 'selected' : '' }}>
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
                                                      id="deskripsi" name="deskripsi" rows="3" 
                                                      placeholder="Deskripsi jenjang pendidikan">{{ old('deskripsi', $jenjang->deskripsi) }}</textarea>
                                            @error('deskripsi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Pengaturan</h5>
                                        
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" 
                                                       id="has_jurusan" name="has_jurusan" value="1"
                                                       {{ old('has_jurusan', $jenjang->has_jurusan) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="has_jurusan">
                                                    <strong>Memiliki Jurusan</strong>
                                                </label>
                                            </div>
                                            <small class="text-muted">
                                                Aktifkan jika jenjang memiliki jurusan (contoh: MA memiliki IPA, IPS, dll)
                                            </small>
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" 
                                                       id="has_ujian_nasional" name="has_ujian_nasional" value="1"
                                                       {{ old('has_ujian_nasional', $jenjang->has_ujian_nasional) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="has_ujian_nasional">
                                                    <strong>Memiliki Ujian Nasional</strong>
                                                </label>
                                            </div>
                                            <small class="text-muted">
                                                Aktifkan jika jenjang memiliki ujian nasional (UNBK/UTBK)
                                            </small>
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" 
                                                       id="is_active" name="is_active" value="1" 
                                                       {{ old('is_active', $jenjang->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    <strong>Status Aktif</strong>
                                                </label>
                                            </div>
                                            <small class="text-muted">
                                                Jenjang yang aktif akan muncul dalam pilihan
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                @if($jenjang->lembaga->count() > 0)
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Peringatan</h5>
                                        <div class="alert alert-warning">
                                            <i class="mdi mdi-alert-outline"></i>
                                            <strong>Jenjang Sedang Digunakan!</strong>
                                            <p class="mb-0 mt-2">Jenjang ini sedang digunakan oleh {{ $jenjang->lembaga->count() }} lembaga. Perubahan akan mempengaruhi:</p>
                                            <ul class="mb-0 mt-2">
                                                <li>Validasi tingkat kelas</li>
                                                <li>Sistem jurusan (jika diubah)</li>
                                                <li>Pengaturan ujian nasional</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Informasi</h5>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td>Dibuat</td>
                                                <td>:</td>
                                                <td>{{ $jenjang->created_at->format('d M Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td>Diupdate</td>
                                                <td>:</td>
                                                <td>{{ $jenjang->updated_at->format('d M Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td>Lembaga</td>
                                                <td>:</td>
                                                <td>{{ $jenjang->lembaga->count() }} lembaga</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('jenjang.index') }}" class="btn btn-secondary">
                                                <i class="mdi mdi-close"></i> Batal
                                            </a>
                                            <button type="submit" class="btn btn-warning">
                                                <i class="mdi mdi-content-save"></i> Update Jenjang
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.required::after {
    content: ' *';
    color: red;
}
.form-switch .form-check-input:checked {
    background-color: #4fc3f7;
    border-color: #4fc3f7;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-update tingkat_akhir options based on tingkat_awal
    const tingkatAwal = document.getElementById('tingkat_awal');
    const tingkatAkhir = document.getElementById('tingkat_akhir');
    const currentAkhir = tingkatAkhir.value;
    
    tingkatAwal.addEventListener('change', function() {
        const awal = parseInt(this.value);
        if (awal) {
            tingkatAkhir.innerHTML = '<option value="">Pilih Tingkat Akhir</option>';
            for (let i = awal; i <= 12; i++) {
                const option = document.createElement('option');
                option.value = i;
                option.textContent = `Kelas ${i}`;
                if (i == currentAkhir) {
                    option.selected = true;
                }
                tingkatAkhir.appendChild(option);
            }
        }
    });
});
</script>
@endsection
