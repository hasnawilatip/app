@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Mutasi Masuk - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.records.mutasi-masuk.index', $lembaga->id) }}">Mutasi Masuk</a> /
        </span>
        Edit Mutasi Masuk
    </h4>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-edit me-2"></i>
                        Edit Mutasi Masuk Siswa
                    </h5>
                    <a href="{{ route('lembaga.records.mutasi-masuk.show', [$lembaga->id, $mutasiMasuk->id]) }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-1"></i>Kembali
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Alert Warning -->
                    <div class="alert alert-warning d-flex" role="alert">
                        <span class="badge badge-center rounded-pill bg-warning border-label-warning p-3 me-2">
                            <i class="bx bx-error-circle fs-6"></i>
                        </span>
                        <div>
                            <h6 class="alert-heading mb-1">Perhatian!</h6>
                            <p class="mb-0">Perubahan data mutasi masuk akan mempengaruhi status siswa. Pastikan data yang diubah sudah benar.</p>
                        </div>
                    </div>

                    <form action="{{ route('lembaga.records.mutasi-masuk.update', [$lembaga->id, $mutasiMasuk->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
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
                                           id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa', $mutasiMasuk->nama_siswa) }}" required>
                                    @error('nama_siswa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="nisn">NISN <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nisn') is-invalid @enderror" 
                                           id="nisn" name="nisn" value="{{ old('nisn', $mutasiMasuk->nisn) }}" required>
                                    @error('nisn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="nis_baru">NIS Baru (Auto-Generated)</label>
                                    <input type="text" class="form-control @error('nis_baru') is-invalid @enderror" 
                                           id="nis_baru" name="nis_baru" value="{{ old('nis_baru', $mutasiMasuk->nis_baru) }}" 
                                           placeholder="NIS akan di-generate otomatis" readonly>
                                    @error('nis_baru')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">NIS akan di-generate otomatis oleh sistem</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!-- Empty column for better layout -->
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="tempat_lahir">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" 
                                           id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $mutasiMasuk->tempat_lahir) }}" required>
                                    @error('tempat_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="tanggal_lahir">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                           id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $mutasiMasuk->tanggal_lahir ? $mutasiMasuk->tanggal_lahir->format('Y-m-d') : '') }}" required>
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
                                        <option value="L" {{ old('jenis_kelamin', $mutasiMasuk->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin', $mutasiMasuk->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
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
                                        <option value="Islam" {{ old('agama', $mutasiMasuk->agama) == 'Islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="Kristen" {{ old('agama', $mutasiMasuk->agama) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="Katolik" {{ old('agama', $mutasiMasuk->agama) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="Hindu" {{ old('agama', $mutasiMasuk->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="Buddha" {{ old('agama', $mutasiMasuk->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                        <option value="Konghucu" {{ old('agama', $mutasiMasuk->agama) == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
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
                                           id="sekolah_asal" name="sekolah_asal" value="{{ old('sekolah_asal', $mutasiMasuk->sekolah_asal) }}" required>
                                    @error('sekolah_asal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="alamat_sekolah_asal">Alamat Sekolah Asal</label>
                                    <input type="text" class="form-control @error('alamat_sekolah_asal') is-invalid @enderror" 
                                           id="alamat_sekolah_asal" name="alamat_sekolah_asal" value="{{ old('alamat_sekolah_asal', $mutasiMasuk->alamat_sekolah_asal) }}">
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
                                           id="tanggal_mutasi" name="tanggal_mutasi" value="{{ old('tanggal_mutasi', $mutasiMasuk->tanggal_mutasi ? $mutasiMasuk->tanggal_mutasi->format('Y-m-d') : '') }}" required>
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
                                            <option value="{{ $kelas->id }}" {{ old('kelas_tujuan_id', $mutasiMasuk->kelas_tujuan_id) == $kelas->id ? 'selected' : '' }}>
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

                        <!-- Status Mutasi -->
                        <div class="row mb-4 mt-4">
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bx bx-check-circle me-2"></i>Status Mutasi
                                </h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="status_mutasi">Status Mutasi <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status_mutasi') is-invalid @enderror" 
                                            id="status_mutasi" name="status_mutasi" required>
                                        <option value="">Pilih Status</option>
                                        <option value="pending" {{ old('status_mutasi', $mutasiMasuk->status_mutasi) == 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                        <option value="diterima" {{ old('status_mutasi', $mutasiMasuk->status_mutasi) == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                        <option value="ditolak" {{ old('status_mutasi', $mutasiMasuk->status_mutasi) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                    @error('status_mutasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="tanggal_verifikasi">Tanggal Verifikasi</label>
                                    <input type="date" class="form-control @error('tanggal_verifikasi') is-invalid @enderror" 
                                           id="tanggal_verifikasi" name="tanggal_verifikasi" value="{{ old('tanggal_verifikasi', $mutasiMasuk->tanggal_verifikasi ? $mutasiMasuk->tanggal_verifikasi->format('Y-m-d') : '') }}">
                                    @error('tanggal_verifikasi')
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
                                    <small class="form-text text-muted">Format: PDF, JPG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah.</small>
                                    @error('surat_mutasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="mt-2">
                                        @if($mutasiMasuk->surat_mutasi)
                                        <small class="text-muted">
                                            <i class="bx bx-file me-1"></i>File saat ini: {{ basename($mutasiMasuk->surat_mutasi) }}
                                            <a href="{{ asset('storage/' . $mutasiMasuk->surat_mutasi) }}" target="_blank" class="ms-2 text-primary">Lihat</a>
                                        </small>
                                        @else
                                        <small class="text-muted">
                                            <i class="bx bx-info-circle me-1"></i>Belum ada file surat mutasi
                                        </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="rapor_terakhir">Rapor Terakhir</label>
                                    <input type="file" class="form-control @error('rapor_terakhir') is-invalid @enderror" 
                                           id="rapor_terakhir" name="rapor_terakhir" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">Format: PDF, JPG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah.</small>
                                    @error('rapor_terakhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="mt-2">
                                        @if($mutasiMasuk->rapor_terakhir)
                                        <small class="text-muted">
                                            <i class="bx bx-file me-1"></i>File saat ini: {{ basename($mutasiMasuk->rapor_terakhir) }}
                                            <a href="{{ asset('storage/' . $mutasiMasuk->rapor_terakhir) }}" target="_blank" class="ms-2 text-primary">Lihat</a>
                                        </small>
                                        @else
                                        <small class="text-muted">
                                            <i class="bx bx-info-circle me-1"></i>Belum ada file rapor terakhir
                                        </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="alasan_mutasi">Alasan Mutasi</label>
                            <textarea class="form-control @error('alasan_mutasi') is-invalid @enderror" 
                                      id="alasan_mutasi" name="alasan_mutasi" rows="3" 
                                      placeholder="Tuliskan alasan mutasi masuk...">{{ old('alasan_mutasi', $mutasiMasuk->alasan_mutasi) }}</textarea>
                            @error('alasan_mutasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="catatan">Catatan Tambahan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" name="catatan" rows="3" 
                                      placeholder="Catatan tambahan jika diperlukan...">{{ old('catatan', $mutasiMasuk->catatan) }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('lembaga.records.mutasi-masuk.show', [$lembaga->id, $mutasiMasuk->id]) }}" class="btn btn-outline-secondary">
                                <i class="bx bx-x me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>Simpan Perubahan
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
    
    // Auto set verification date when status changes to approved/rejected
    $('#status_mutasi').on('change', function() {
        const status = $(this).val();
        if (status === 'diterima' || status === 'ditolak') {
            if (!$('#tanggal_verifikasi').val()) {
                $('#tanggal_verifikasi').val(new Date().toISOString().split('T')[0]);
            }
        }
    });
});
</script>
@endpush
