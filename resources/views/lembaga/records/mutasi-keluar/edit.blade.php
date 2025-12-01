@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Mutasi Keluar - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.records.mutasi-keluar.index', $lembaga->id) }}">Mutasi Keluar</a> /
        </span>
        Edit Mutasi Keluar
    </h4>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-edit me-2"></i>
                        Edit Data Mutasi Keluar
                    </h5>
                    <a href="{{ route('lembaga.records.mutasi-keluar.show', [$lembaga->id, $mutasiKeluar->id]) }}" class="btn btn-outline-secondary">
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
                            <h6 class="alert-heading mb-1">Edit Mutasi Keluar</h6>
                            <p class="mb-0">Edit data mutasi keluar untuk siswa {{ $mutasiKeluar->siswa->nama }}.</p>
                        </div>
                    </div>

                    <form action="{{ route('lembaga.records.mutasi-keluar.update', [$lembaga->id, $mutasiKeluar->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Data Siswa (Read Only) -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bx bx-user me-2"></i>Data Siswa
                                </h6>
                            </div>
                        </div>

                        <div class="alert alert-secondary">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Nama:</strong> {{ $mutasiKeluar->siswa->nama }}</p>
                                    <p class="mb-1"><strong>NIS:</strong> {{ $mutasiKeluar->siswa->nis ?? '-' }}</p>
                                    <p class="mb-0"><strong>NISN:</strong> {{ $mutasiKeluar->siswa->nisn ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Jenis Kelamin:</strong> {{ $mutasiKeluar->siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                                    <p class="mb-1"><strong>Tempat, Tgl Lahir:</strong> {{ $mutasiKeluar->siswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($mutasiKeluar->siswa->tanggal_lahir)->format('d/m/Y') }}</p>
                                    <p class="mb-0"><strong>Agama:</strong> {{ $mutasiKeluar->siswa->agama }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Data Sekolah Tujuan -->
                        <div class="row mb-4 mt-4">
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bx bx-building me-2"></i>Data Sekolah Tujuan
                                </h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="sekolah_tujuan">Nama Sekolah Tujuan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('sekolah_tujuan') is-invalid @enderror" 
                                           id="sekolah_tujuan" name="sekolah_tujuan" 
                                           value="{{ old('sekolah_tujuan', $mutasiKeluar->sekolah_tujuan) }}" required
                                           placeholder="Contoh: SMP Negeri 1 Jakarta">
                                    @error('sekolah_tujuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="alamat_sekolah_tujuan">Alamat Sekolah Tujuan</label>
                                    <input type="text" class="form-control @error('alamat_sekolah_tujuan') is-invalid @enderror" 
                                           id="alamat_sekolah_tujuan" name="alamat_sekolah_tujuan" 
                                           value="{{ old('alamat_sekolah_tujuan', $mutasiKeluar->alamat_sekolah_tujuan) }}"
                                           placeholder="Alamat lengkap sekolah tujuan">
                                    @error('alamat_sekolah_tujuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="tanggal_mutasi">Tanggal Mutasi Keluar <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tanggal_mutasi') is-invalid @enderror" 
                                           id="tanggal_mutasi" name="tanggal_mutasi" 
                                           value="{{ old('tanggal_mutasi', $mutasiKeluar->tanggal_mutasi->format('Y-m-d')) }}" required>
                                    @error('tanggal_mutasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="kelas_tujuan">Kelas Tujuan di Sekolah Baru</label>
                                    <input type="text" class="form-control @error('kelas_tujuan') is-invalid @enderror" 
                                           id="kelas_tujuan" name="kelas_tujuan" 
                                           value="{{ old('kelas_tujuan', $mutasiKeluar->kelas_tujuan) }}"
                                           placeholder="Contoh: 8A, 9B, dll">
                                    @error('kelas_tujuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Alasan Mutasi -->
                        <div class="row mb-4 mt-4">
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bx bx-edit me-2"></i>Informasi Mutasi
                                </h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="alasan_mutasi">Alasan Mutasi Keluar <span class="text-danger">*</span></label>
                                    <select class="form-select @error('alasan_mutasi') is-invalid @enderror" 
                                            id="alasan_mutasi" name="alasan_mutasi" required>
                                        <option value="">Pilih Alasan Mutasi</option>
                                        <option value="Pindah Domisili" {{ old('alasan_mutasi', $mutasiKeluar->alasan_mutasi) == 'Pindah Domisili' ? 'selected' : '' }}>Pindah Domisili</option>
                                        <option value="Mengikuti Orang Tua" {{ old('alasan_mutasi', $mutasiKeluar->alasan_mutasi) == 'Mengikuti Orang Tua' ? 'selected' : '' }}>Mengikuti Orang Tua</option>
                                        <option value="Pindah Kerja Orang Tua" {{ old('alasan_mutasi', $mutasiKeluar->alasan_mutasi) == 'Pindah Kerja Orang Tua' ? 'selected' : '' }}>Pindah Kerja Orang Tua</option>
                                        <option value="Mencari Sekolah yang Lebih Dekat" {{ old('alasan_mutasi', $mutasiKeluar->alasan_mutasi) == 'Mencari Sekolah yang Lebih Dekat' ? 'selected' : '' }}>Mencari Sekolah yang Lebih Dekat</option>
                                        <option value="Alasan Ekonomi" {{ old('alasan_mutasi', $mutasiKeluar->alasan_mutasi) == 'Alasan Ekonomi' ? 'selected' : '' }}>Alasan Ekonomi</option>
                                        <option value="Tidak Cocok dengan Program Sekolah" {{ old('alasan_mutasi', $mutasiKeluar->alasan_mutasi) == 'Tidak Cocok dengan Program Sekolah' ? 'selected' : '' }}>Tidak Cocok dengan Program Sekolah</option>
                                        <option value="Lainnya" {{ old('alasan_mutasi', $mutasiKeluar->alasan_mutasi) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('alasan_mutasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="nomor_surat_mutasi">Nomor Surat Mutasi</label>
                                    <input type="text" class="form-control @error('nomor_surat_mutasi') is-invalid @enderror" 
                                           id="nomor_surat_mutasi" name="nomor_surat_mutasi" 
                                           value="{{ old('nomor_surat_mutasi', $mutasiKeluar->nomor_surat_mutasi) }}"
                                           placeholder="Contoh: 001/SM/{{ date('Y') }}">
                                    @error('nomor_surat_mutasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="detail_alasan">Detail Alasan Mutasi</label>
                            <textarea class="form-control @error('detail_alasan') is-invalid @enderror" 
                                      id="detail_alasan" name="detail_alasan" rows="3" 
                                      placeholder="Jelaskan detail alasan mutasi keluar...">{{ old('detail_alasan', $mutasiKeluar->detail_alasan) }}</textarea>
                            @error('detail_alasan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                                    <label class="form-label" for="surat_permohonan">Surat Permohonan Mutasi</label>
                                    @if($mutasiKeluar->surat_permohonan)
                                        <div class="alert alert-info py-2 mb-2">
                                            <small>File saat ini: 
                                                <a href="{{ Storage::url($mutasiKeluar->surat_permohonan) }}" target="_blank">
                                                    {{ basename($mutasiKeluar->surat_permohonan) }}
                                                </a>
                                            </small>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control @error('surat_permohonan') is-invalid @enderror" 
                                           id="surat_permohonan" name="surat_permohonan" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">Format: PDF, JPG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah.</small>
                                    @error('surat_permohonan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="surat_penerimaan">Surat Penerimaan dari Sekolah Tujuan</label>
                                    @if($mutasiKeluar->surat_penerimaan)
                                        <div class="alert alert-info py-2 mb-2">
                                            <small>File saat ini: 
                                                <a href="{{ Storage::url($mutasiKeluar->surat_penerimaan) }}" target="_blank">
                                                    {{ basename($mutasiKeluar->surat_penerimaan) }}
                                                </a>
                                            </small>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control @error('surat_penerimaan') is-invalid @enderror" 
                                           id="surat_penerimaan" name="surat_penerimaan" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">Format: PDF, JPG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah.</small>
                                    @error('surat_penerimaan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="catatan">Catatan Tambahan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" name="catatan" rows="3" 
                                      placeholder="Catatan tambahan mengenai mutasi keluar...">{{ old('catatan', $mutasiKeluar->catatan) }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('lembaga.records.mutasi-keluar.show', [$lembaga->id, $mutasiKeluar->id]) }}" class="btn btn-outline-secondary">
                                <i class="bx bx-x me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bx bx-save me-1"></i>Update Mutasi Keluar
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
});
</script>
@endpush
