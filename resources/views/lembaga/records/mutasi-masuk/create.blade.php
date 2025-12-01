@extends('layouts.app_sneat_lembaga')

@section('title', 'Tambah Mutasi Masuk - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.records.mutasi-masuk.index', $lembaga->id) }}">Mutasi Masuk</a> /
        </span>
        Tambah Mutasi Masuk
    </h4>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-user-plus me-2"></i>
                        Form Tambah Mutasi Masuk Siswa
                    </h5>
                    <a href="{{ route('lembaga.records.mutasi-masuk.index', $lembaga->id) }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-1"></i>Kembali
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Alert Info -->
                    <div class="alert alert-info d-flex" role="alert">
                        <span class="badge badge-center rounded-pill bg-info border-label-info p-3 me-2">
                            <i class="bx bx-info-circle fs-6"></i>
                        </span>
                        <div>
                            <h6 class="alert-heading mb-1">Informasi Mutasi Masuk</h6>
                            <p class="mb-0">Formulir ini digunakan untuk mendaftarkan siswa yang pindah masuk dari sekolah lain ke {{ $lembaga->nama }}.</p>
                        </div>
                    </div>

                    <form action="{{ route('lembaga.records.mutasi-masuk.store', $lembaga->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Data Siswa -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bx bx-user me-2"></i>Data Siswa
                                </h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="nama_siswa">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_siswa') is-invalid @enderror" 
                                           id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa') }}" required>
                                    @error('nama_siswa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="nisn">NISN <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nisn') is-invalid @enderror" 
                                           id="nisn" name="nisn" value="{{ old('nisn') }}" required>
                                    @error('nisn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="tempat_lahir">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" 
                                           id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required>
                                    @error('tempat_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="tanggal_lahir">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                           id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                                    @error('tanggal_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="jenis_kelamin">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select class="form-select @error('jenis_kelamin') is-invalid @enderror" 
                                            id="jenis_kelamin" name="jenis_kelamin" required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="agama">Agama <span class="text-danger">*</span></label>
                                    <select class="form-select @error('agama') is-invalid @enderror" 
                                            id="agama" name="agama" required>
                                        <option value="">Pilih Agama</option>
                                        <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                        <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                    </select>
                                    @error('agama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Data Sekolah Asal -->
                        <div class="row mb-4 mt-4">
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bx bx-building me-2"></i>Data Sekolah Asal
                                </h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="sekolah_asal">Nama Sekolah Asal <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('sekolah_asal') is-invalid @enderror" 
                                           id="sekolah_asal" name="sekolah_asal" value="{{ old('sekolah_asal') }}" required>
                                    @error('sekolah_asal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="alamat_sekolah_asal">Alamat Sekolah Asal</label>
                                    <input type="text" class="form-control @error('alamat_sekolah_asal') is-invalid @enderror" 
                                           id="alamat_sekolah_asal" name="alamat_sekolah_asal" value="{{ old('alamat_sekolah_asal') }}">
                                    @error('alamat_sekolah_asal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="tanggal_mutasi">Tanggal Mutasi <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tanggal_mutasi') is-invalid @enderror" 
                                           id="tanggal_mutasi" name="tanggal_mutasi" value="{{ old('tanggal_mutasi') }}" required>
                                    @error('tanggal_mutasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="kelas_tujuan_id">Kelas Tujuan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('kelas_tujuan_id') is-invalid @enderror" 
                                            id="kelas_tujuan_id" name="kelas_tujuan_id" required>
                                        <option value="">Pilih Kelas Tujuan</option>
                                        @foreach($kelasList as $kelas)
                                            <option value="{{ $kelas->id }}" {{ old('kelas_tujuan_id') == $kelas->id ? 'selected' : '' }}>
                                                {{ $kelas->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kelas_tujuan_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Dokumen Pendukung -->
                        <div class="row mb-4 mt-4">
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bx bx-file me-2"></i>Dokumen Pendukung
                                </h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="surat_mutasi">Surat Mutasi</label>
                                    <input type="file" class="form-control @error('surat_mutasi') is-invalid @enderror" 
                                           id="surat_mutasi" name="surat_mutasi" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">Format: PDF, JPG, PNG. Max: 2MB</small>
                                    @error('surat_mutasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="rapor_terakhir">Rapor Terakhir</label>
                                    <input type="file" class="form-control @error('rapor_terakhir') is-invalid @enderror" 
                                           id="rapor_terakhir" name="rapor_terakhir" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">Format: PDF, JPG, PNG. Max: 2MB</small>
                                    @error('rapor_terakhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="alasan_mutasi">Alasan Mutasi</label>
                            <textarea class="form-control @error('alasan_mutasi') is-invalid @enderror" 
                                      id="alasan_mutasi" name="alasan_mutasi" rows="3" 
                                      placeholder="Tuliskan alasan mutasi masuk...">{{ old('alasan_mutasi') }}</textarea>
                            @error('alasan_mutasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="catatan">Catatan Tambahan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" name="catatan" rows="3" 
                                      placeholder="Catatan tambahan jika diperlukan...">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Auto Approve Option -->
                        <div class="col-12">
                            <div class="alert alert-warning d-flex" role="alert">
                                <span class="badge badge-center rounded-pill bg-warning border-label-warning p-3 me-2">
                                    <i class="bx bx-zap fs-6"></i>
                                </span>
                                <div class="flex-grow-1">
                                    <h6 class="alert-heading mb-1">Proses Otomatis</h6>
                                    <p class="mb-2">Centang opsi di bawah untuk langsung memproses mutasi masuk:</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="auto_approve" id="auto_approve" value="1">
                                        <label class="form-check-label fw-bold text-warning" for="auto_approve">
                                            <i class="bx bx-check-circle me-1"></i>
                                            Setujui dan proses otomatis 
                                            <small class="d-block text-muted mt-1">
                                                Siswa akan langsung mendapat NIS dan masuk ke Buku Induk
                                            </small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('lembaga.records.mutasi-masuk.index', $lembaga->id) }}" class="btn btn-outline-secondary">
                                <i class="bx bx-x me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>Simpan Mutasi Masuk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-generate NIS berdasarkan tahun dan lembaga
    function generateNIS() {
        const tahun = new Date().getFullYear();
        const lembagaId = {{ $lembaga->id }};
        // This could be enhanced to actually check for existing NIS numbers
        return tahun + String(lembagaId).padStart(2, '0') + Math.floor(Math.random() * 1000).toString().padStart(3, '0');
    }
    
    // Form validation
    $('form').on('submit', function(e) {
        let isValid = true;
        
        // Check required fields
        $('input[required], select[required]').each(function() {
            if (!$(this).val()) {
                isValid = false;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi!');
        }
    });
    
    // File upload validation
    $('input[type="file"]').on('change', function() {
        const file = this.files[0];
        if (file) {
            const fileSize = file.size / 1024 / 1024; // MB
            if (fileSize > 2) {
                alert('Ukuran file maksimal 2MB!');
                $(this).val('');
            }
        }
    });
});
</script>
@endpush
