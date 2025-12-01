@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Rapor - ' . $lembaga->nama)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">
                        <i class="bx bx-edit text-primary"></i>
                        Edit Rapor
                    </h5>
                    <small class="text-muted">{{ $lembaga->nama }}</small>
                </div>
                <a href="{{ route('lembaga.records.rapor.index', $lembaga->id) }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back"></i>
                    Kembali
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('lembaga.records.rapor.update', [$lembaga->id, 1]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Basic Information -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="tahun_ajaran_id" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                            <select class="form-select @error('tahun_ajaran_id') is-invalid @enderror" 
                                    id="tahun_ajaran_id" name="tahun_ajaran_id" required>
                                <option value="">Pilih Tahun Ajaran</option>
                                @foreach($tahunAjaranList as $tahun)
                                    <option value="{{ $tahun->id }}" {{ old('tahun_ajaran_id', 1) == $tahun->id ? 'selected' : '' }}>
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
                                    <option value="{{ $semester->id }}" {{ old('semester_id', 1) == $semester->id ? 'selected' : '' }}>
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
                                <option value="1" selected>VII A</option>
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
                                <option value="default" selected>Template Standar</option>
                                <option value="modern">Template Modern</option>
                                <option value="classic">Template Klasik</option>
                            </select>
                            @error('template')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="format" class="form-label">Format Output</label>
                            <select class="form-select @error('format') is-invalid @enderror" 
                                    id="format" name="format">
                                <option value="pdf" selected>PDF</option>
                                <option value="excel">Excel</option>
                                <option value="both">PDF & Excel</option>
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
                                               id="include_attendance" name="include_attendance" value="1" checked>
                                        <label class="form-check-label" for="include_attendance">
                                            Sertakan Data Absensi
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="include_behavior" name="include_behavior" value="1" checked>
                                        <label class="form-check-label" for="include_behavior">
                                            Sertakan Penilaian Sikap
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="include_extracurricular" name="include_extracurricular" value="1">
                                        <label class="form-check-label" for="include_extracurricular">
                                            Sertakan Ekstrakurikuler
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Custom Settings -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="mb-3">Pengaturan Khusus</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="header_text" class="form-label">Header Rapor</label>
                                    <input type="text" class="form-control @error('header_text') is-invalid @enderror" 
                                           id="header_text" name="header_text" 
                                           value="{{ old('header_text', 'LAPORAN HASIL BELAJAR SISWA') }}">
                                    @error('header_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="footer_text" class="form-label">Footer Rapor</label>
                                    <input type="text" class="form-control @error('footer_text') is-invalid @enderror" 
                                           id="footer_text" name="footer_text" 
                                           value="{{ old('footer_text', $lembaga->nama) }}">
                                    @error('footer_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status Rapor</label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status">
                                <option value="draft">Draft</option>
                                <option value="final" selected>Final</option>
                                <option value="published">Published</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" 
                                      placeholder="Catatan tambahan untuk rapor ini...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Current Statistics -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="mb-3">Statistik Saat Ini</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5 class="card-title text-primary">25</h5>
                                            <small class="text-muted">Total Siswa</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5 class="card-title text-success">22</h5>
                                            <small class="text-muted">Lulus</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5 class="card-title text-warning">3</h5>
                                            <small class="text-muted">Remedial</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5 class="card-title text-info">78.5</h5>
                                            <small class="text-muted">Rata-rata</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('lembaga.records.rapor.show', [$lembaga->id, 1]) }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i>
                            Batal
                        </a>
                        <div>
                            <button type="button" class="btn btn-outline-primary me-2" id="preview-btn">
                                <i class="bx bx-show me-1"></i>
                                Preview
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>
                                Update Rapor
                            </button>
                        </div>
                    </div>
                </form>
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
        alert('Preview akan menampilkan rapor dengan pengaturan yang telah diubah');
    });
    
    // Form validation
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
            Updating...
        `);
    });
});
</script>
@endpush
