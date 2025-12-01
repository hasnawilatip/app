@extends('layouts.app_sneat_lembaga')

@section('title', 'Generate Rapor - ' . $lembaga->nama)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">
                        <i class="bx bx-file-blank text-primary"></i>
                        Generate Rapor
                    </h5>
                    <small class="text-muted">{{ $lembaga->nama }}</small>
                </div>
                <a href="{{ route('lembaga.records.rapor.index', $lembaga->id) }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back"></i>
                    Kembali
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('lembaga.records.rapor.store', $lembaga->id) }}" method="POST">
                    @csrf
                    
                    <!-- Filter Section -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="tahun_ajaran_id" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                            <select class="form-select @error('tahun_ajaran_id') is-invalid @enderror" 
                                    id="tahun_ajaran_id" name="tahun_ajaran_id" required>
                                <option value="">Pilih Tahun Ajaran</option>
                                @foreach($tahunAjaranList as $tahun)
                                    <option value="{{ $tahun->id }}" {{ old('tahun_ajaran_id') == $tahun->id ? 'selected' : '' }}>
                                        {{ $tahun->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tahun_ajaran_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="semester_id" class="form-label">Semester <span class="text-danger">*</span></label>
                            <select class="form-select @error('semester_id') is-invalid @enderror" 
                                    id="semester_id" name="semester_id" required>
                                <option value="">Pilih Semester</option>
                                @foreach($semesterList as $semester)
                                    <option value="{{ $semester->id }}" {{ old('semester_id') == $semester->id ? 'selected' : '' }}>
                                        {{ $semester->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('semester_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                            <select class="form-select @error('kelas_id') is-invalid @enderror" 
                                    id="kelas_id" name="kelas_id" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kelas_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Template Options -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="template" class="form-label">Template Rapor</label>
                            <select class="form-select @error('template') is-invalid @enderror" 
                                    id="template" name="template">
                                <option value="default" {{ old('template') == 'default' ? 'selected' : '' }}>Template Standar</option>
                                <option value="modern" {{ old('template') == 'modern' ? 'selected' : '' }}>Template Modern</option>
                                <option value="classic" {{ old('template') == 'classic' ? 'selected' : '' }}>Template Klasik</option>
                            </select>
                            @error('template')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="format" class="form-label">Format Output</label>
                            <select class="form-select @error('format') is-invalid @enderror" 
                                    id="format" name="format">
                                <option value="pdf" {{ old('format') == 'pdf' ? 'selected' : '' }}>PDF</option>
                                <option value="excel" {{ old('format') == 'excel' ? 'selected' : '' }}>Excel</option>
                                <option value="both" {{ old('format') == 'both' ? 'selected' : '' }}>PDF & Excel</option>
                            </select>
                            @error('format')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Options -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="mb-3">Opsi Rapor</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="include_attendance" name="include_attendance" value="1"
                                               {{ old('include_attendance') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="include_attendance">
                                            Sertakan Data Absensi
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="include_behavior" name="include_behavior" value="1"
                                               {{ old('include_behavior') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="include_behavior">
                                            Sertakan Penilaian Sikap
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="include_extracurricular" name="include_extracurricular" value="1"
                                               {{ old('include_extracurricular') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="include_extracurricular">
                                            Sertakan Ekstrakurikuler
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h6><i class="bx bx-info-circle me-2"></i>Preview Rapor</h6>
                                <p class="mb-2">Rapor akan dibuat berdasarkan data nilai yang sudah diinput untuk:</p>
                                <ul class="mb-0">
                                    <li>Kelas yang dipilih</li>
                                    <li>Semester dan tahun ajaran yang ditentukan</li>
                                    <li>Semua mata pelajaran aktif</li>
                                </ul>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-sm btn-outline-info" id="preview-btn">
                                        <i class="bx bx-show"></i>
                                        Preview Data
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('lembaga.records.rapor.index', $lembaga->id) }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i>
                            Batal
                        </a>
                        <div>
                            <button type="button" class="btn btn-outline-primary me-2" id="save-draft-btn">
                                <i class="bx bx-save me-1"></i>
                                Simpan Draft
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-file-blank me-1"></i>
                                Generate Rapor
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Data Rapor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="preview-content">
                    <div class="text-center py-4">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat preview data...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Preview functionality
    $('#preview-btn').on('click', function() {
        const tahunAjaran = $('#tahun_ajaran_id').val();
        const semester = $('#semester_id').val();
        const kelas = $('#kelas_id').val();
        
        if (!tahunAjaran || !semester || !kelas) {
            alert('Silakan pilih tahun ajaran, semester, dan kelas terlebih dahulu');
            return;
        }
        
        $('#previewModal').modal('show');
        
        // Simulate loading preview data
        setTimeout(function() {
            $('#preview-content').html(`
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>NISN</th>
                                <th>Status Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Data akan dimuat berdasarkan filter yang dipilih
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            `);
        }, 1500);
    });
    
    // Save draft functionality
    $('#save-draft-btn').on('click', function() {
        // Add draft saving logic here
        alert('Fitur simpan draft akan segera tersedia');
    });
    
    // Form validation enhancement
    $('form').on('submit', function(e) {
        const tahunAjaran = $('#tahun_ajaran_id').val();
        const semester = $('#semester_id').val();
        const kelas = $('#kelas_id').val();
        
        if (!tahunAjaran || !semester || !kelas) {
            e.preventDefault();
            alert('Silakan lengkapi semua field yang wajib diisi');
            return false;
        }
        
        // Show loading state
        $(this).find('button[type="submit"]').prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-1" role="status"></span>
            Generating...
        `);
    });
});
</script>
@endpush
