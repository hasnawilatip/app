@extends('layouts.app_sneat_lembaga')

@section('title', 'Tambah Mutasi Keluar - ' . $lembaga->nama)

@push('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
.select2-container .select2-selection--single {
    height: 38px !important;
    border: 1px solid #d9dee3 !important;
    border-radius: 0.375rem !important;
}
.select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
    line-height: 36px !important;
    padding-left: 12px !important;
}
.select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
    right: 12px !important;
}
.select2-dropdown {
    border: 1px solid #d9dee3 !important;
    border-radius: 0.375rem !important;
}
.select2-container--bootstrap-5.select2-container--focus .select2-selection {
    border-color: #86b7fe !important;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
}
.select2-container--bootstrap-5.select2-container--open .select2-selection {
    border-color: #86b7fe !important;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
}
/* Error styling for Select2 */
.select2-selection.is-invalid {
    border-color: #dc3545 !important;
    box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25) !important;
}
/* Select2 result styling */
.select2-result-siswa {
    padding: 5px 0;
}
.select2-result-siswa .fw-bold {
    font-weight: 600;
    color: #333;
}
.select2-result-siswa .text-muted {
    color: #6c757d !important;
    font-size: 0.875em;
}
</style>
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.records.mutasi-keluar.index', $lembaga->id) }}">Mutasi Keluar</a> /
        </span>
        Tambah Mutasi Keluar
    </h4>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-user-minus me-2"></i>
                        Form Mutasi Keluar Siswa
                    </h5>
                    <a href="{{ route('lembaga.records.mutasi-keluar.index', $lembaga->id) }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-1"></i>Kembali
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Alert Info -->
                    <div class="alert alert-warning d-flex" role="alert">
                        <span class="badge badge-center rounded-pill bg-warning border-label-warning p-3 me-2">
                            <i class="bx bx-user-minus fs-6"></i>
                        </span>
                        <div>
                            <h6 class="alert-heading mb-1">Informasi Mutasi Keluar</h6>
                            <p class="mb-0">Formulir ini digunakan untuk memproses siswa yang akan pindah keluar dari {{ $lembaga->nama }} ke sekolah lain.</p>
                        </div>
                    </div>

                    <form action="{{ route('lembaga.records.mutasi-keluar.store', $lembaga->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Pilih Siswa -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bx bx-user me-2"></i>Data Siswa yang Akan Mutasi
                                </h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label" for="siswa_id">Pilih Siswa <span class="text-danger">*</span></label>
                                    <select class="form-select select2-siswa @error('siswa_id') is-invalid @enderror" 
                                            id="siswa_id" name="siswa_id" required>
                                        <option value="">Pilih Siswa yang Akan Mutasi Keluar</option>
                                        @foreach($siswaList as $siswa)
                                            <option value="{{ $siswa->id }}" 
                                                    data-nama="{{ $siswa->nama }}"
                                                    data-nis="{{ $siswa->nis }}"
                                                    data-nisn="{{ $siswa->nisn }}"
                                                    data-tempat-lahir="{{ $siswa->tempat_lahir }}"
                                                    data-tanggal-lahir="{{ $siswa->tanggal_lahir }}"
                                                    data-jenis-kelamin="{{ $siswa->jenis_kelamin }}"
                                                    data-agama="{{ $siswa->agama }}"
                                                    data-kelas="{{ $siswa->kelas ? $siswa->kelas->nama_kelas : 'Belum ada kelas' }}"
                                                    {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                                {{ $siswa->nama }} - {{ $siswa->nis }} ({{ $siswa->kelas ? $siswa->kelas->nama_kelas : 'Belum ada kelas' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('siswa_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Detail Siswa (Auto-filled) -->
                        <div id="siswa-detail" class="d-none">
                            <div class="alert alert-info">
                                <h6 class="fw-bold">Detail Siswa Terpilih:</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Nama:</strong> <span id="detail-nama">-</span></p>
                                        <p class="mb-1"><strong>NIS:</strong> <span id="detail-nis">-</span></p>
                                        <p class="mb-1"><strong>NISN:</strong> <span id="detail-nisn">-</span></p>
                                        <p class="mb-0"><strong>Kelas Saat Ini:</strong> <span id="detail-kelas">-</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Tempat, Tgl Lahir:</strong> <span id="detail-ttl">-</span></p>
                                        <p class="mb-1"><strong>Jenis Kelamin:</strong> <span id="detail-jk">-</span></p>
                                        <p class="mb-0"><strong>Agama:</strong> <span id="detail-agama">-</span></p>
                                    </div>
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
                                           id="sekolah_tujuan" name="sekolah_tujuan" value="{{ old('sekolah_tujuan') }}" required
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
                                           id="alamat_sekolah_tujuan" name="alamat_sekolah_tujuan" value="{{ old('alamat_sekolah_tujuan') }}"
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
                                           id="tanggal_mutasi" name="tanggal_mutasi" value="{{ old('tanggal_mutasi', date('Y-m-d')) }}" required>
                                    @error('tanggal_mutasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="kelas_tujuan">Kelas Tujuan di Sekolah Baru</label>
                                    <input type="text" class="form-control @error('kelas_tujuan') is-invalid @enderror" 
                                           id="kelas_tujuan" name="kelas_tujuan" value="{{ old('kelas_tujuan') }}"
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
                                        <option value="Pindah Domisili" {{ old('alasan_mutasi') == 'Pindah Domisili' ? 'selected' : '' }}>Pindah Domisili</option>
                                        <option value="Mengikuti Orang Tua" {{ old('alasan_mutasi') == 'Mengikuti Orang Tua' ? 'selected' : '' }}>Mengikuti Orang Tua</option>
                                        <option value="Pindah Kerja Orang Tua" {{ old('alasan_mutasi') == 'Pindah Kerja Orang Tua' ? 'selected' : '' }}>Pindah Kerja Orang Tua</option>
                                        <option value="Mencari Sekolah yang Lebih Dekat" {{ old('alasan_mutasi') == 'Mencari Sekolah yang Lebih Dekat' ? 'selected' : '' }}>Mencari Sekolah yang Lebih Dekat</option>
                                        <option value="Alasan Ekonomi" {{ old('alasan_mutasi') == 'Alasan Ekonomi' ? 'selected' : '' }}>Alasan Ekonomi</option>
                                        <option value="Tidak Cocok dengan Program Sekolah" {{ old('alasan_mutasi') == 'Tidak Cocok dengan Program Sekolah' ? 'selected' : '' }}>Tidak Cocok dengan Program Sekolah</option>
                                        <option value="Lainnya" {{ old('alasan_mutasi') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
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
                                           id="nomor_surat_mutasi" name="nomor_surat_mutasi" value="{{ old('nomor_surat_mutasi') }}"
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
                                      placeholder="Jelaskan detail alasan mutasi keluar...">{{ old('detail_alasan') }}</textarea>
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
                                    <input type="file" class="form-control @error('surat_permohonan') is-invalid @enderror" 
                                           id="surat_permohonan" name="surat_permohonan" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">Format: PDF, JPG, PNG. Max: 2MB</small>
                                    @error('surat_permohonan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="surat_penerimaan">Surat Penerimaan dari Sekolah Tujuan</label>
                                    <input type="file" class="form-control @error('surat_penerimaan') is-invalid @enderror" 
                                           id="surat_penerimaan" name="surat_penerimaan" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">Format: PDF, JPG, PNG. Max: 2MB</small>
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
                                      placeholder="Catatan tambahan mengenai mutasi keluar...">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Auto Process Option -->
                        <div class="col-12">
                            <div class="alert alert-danger d-flex" role="alert">
                                <span class="badge badge-center rounded-pill bg-danger border-label-danger p-3 me-2">
                                    <i class="bx bx-user-minus fs-6"></i>
                                </span>
                                <div class="flex-grow-1">
                                    <h6 class="alert-heading mb-1">Proses Mutasi Keluar</h6>
                                    <p class="mb-2">Centang opsi di bawah untuk langsung memproses mutasi keluar:</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="auto_process" id="auto_process" value="1">
                                        <label class="form-check-label fw-bold text-danger" for="auto_process">
                                            <i class="bx bx-check-circle me-1"></i>
                                            Proses dan nonaktifkan siswa otomatis 
                                            <small class="d-block text-muted mt-1">
                                                Siswa akan dinonaktifkan dan dihapus dari kelas aktif
                                            </small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('lembaga.records.mutasi-keluar.index', $lembaga->id) }}" class="btn btn-outline-secondary">
                                <i class="bx bx-x me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bx bx-save me-1"></i>Simpan Mutasi Keluar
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
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Select2 for siswa dropdown
    $('.select2-siswa').select2({
        theme: 'bootstrap-5',
        placeholder: 'Cari siswa berdasarkan nama, NIS, atau kelas...',
        allowClear: true,
        width: '100%',
        language: {
            noResults: function() {
                return "Tidak ada siswa ditemukan";
            },
            searching: function() {
                return "Mencari...";
            },
            inputTooShort: function() {
                return "Ketik minimal 1 karakter untuk mencari";
            }
        },
        templateResult: function(state) {
            if (!state.id) return state.text;
            
            // Extract data from option
            const $option = $(state.element);
            const nama = $option.data('nama') || '';
            const nis = $option.data('nis') || '';
            const kelas = $option.data('kelas') || '';
            
            const $result = $(
                '<div class="select2-result-siswa">' +
                    '<div class="fw-bold">' + nama + '</div>' +
                    '<div class="text-muted small">NIS: ' + nis + ' | Kelas: ' + kelas + '</div>' +
                '</div>'
            );
            return $result;
        },
        templateSelection: function(state) {
            if (!state.id) return state.text;
            
            const $option = $(state.element);
            const nama = $option.data('nama') || '';
            const nis = $option.data('nis') || '';
            const kelas = $option.data('kelas') || '';
            
            return nama + ' - ' + nis + ' (' + kelas + ')';
        }
    });
    
    // Show siswa detail when selected
    $('.select2-siswa').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        
        if ($(this).val()) {
            const nama = selectedOption.data('nama');
            const nis = selectedOption.data('nis');
            const nisn = selectedOption.data('nisn');
            const tempatLahir = selectedOption.data('tempat-lahir');
            const tanggalLahir = selectedOption.data('tanggal-lahir');
            const jenisKelamin = selectedOption.data('jenis-kelamin');
            const agama = selectedOption.data('agama');
            const kelas = selectedOption.data('kelas');
            
            $('#detail-nama').text(nama || '-');
            $('#detail-nis').text(nis || '-');
            $('#detail-nisn').text(nisn || '-');
            $('#detail-kelas').text(kelas || '-');
            $('#detail-ttl').text((tempatLahir || '-') + ', ' + (tanggalLahir || '-'));
            $('#detail-jk').text(jenisKelamin === 'L' ? 'Laki-laki' : jenisKelamin === 'P' ? 'Perempuan' : '-');
            $('#detail-agama').text(agama || '-');
            
            $('#siswa-detail').removeClass('d-none');
        } else {
            $('#siswa-detail').addClass('d-none');
        }
    });
    
    // Generate auto nomor surat
    $('#alasan_mutasi').on('change', function() {
        if ($(this).val() && !$('#nomor_surat_mutasi').val()) {
            const tahun = new Date().getFullYear();
            const bulan = String(new Date().getMonth() + 1).padStart(2, '0');
            const random = Math.floor(Math.random() * 999) + 1;
            const nomor = String(random).padStart(3, '0') + '/SM/' + tahun;
            $('#nomor_surat_mutasi').val(nomor);
        }
    });
    
    // Form validation
    $('form').on('submit', function(e) {
        let isValid = true;
        
        // Check required fields
        $('input[required], select[required]').each(function() {
            if (!$(this).val()) {
                isValid = false;
                // Special handling for Select2
                if ($(this).hasClass('select2-siswa')) {
                    $(this).next('.select2-container').find('.select2-selection').addClass('is-invalid');
                } else {
                    $(this).addClass('is-invalid');
                }
            } else {
                // Remove invalid styling
                if ($(this).hasClass('select2-siswa')) {
                    $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi!');
        }
        
        // Confirm if auto process is checked
        if ($('#auto_process').is(':checked')) {
            if (!confirm('Apakah Anda yakin ingin langsung memproses mutasi keluar? Siswa akan dinonaktifkan secara otomatis.')) {
                e.preventDefault();
            }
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
