@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Nilai - ' . $lembaga->nama)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">
                        <i class="bx bx-edit text-primary"></i>
                        Edit Nilai
                    </h5>
                    <small class="text-muted">{{ $lembaga->nama }}</small>
                </div>
                <a href="{{ route('lembaga.records.nilai.show', [$lembaga->id, 1]) }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back"></i>
                    Kembali
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('lembaga.records.nilai.update', [$lembaga->id, 1]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Information Section -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="mb-3">Informasi Nilai</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-medium">Kelas:</td>
                                    <td>VII A</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Mata Pelajaran:</td>
                                    <td>Matematika</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Semester:</td>
                                    <td>1 (Ganjil)</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Jenis Nilai:</td>
                                    <td>Ulangan Harian 1</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="mb-3">Statistik Saat Ini</h6>
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="card bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="text-primary" id="current-average">78.5</h6>
                                            <small>Rata-rata</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="card bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="text-success" id="current-highest">95</h6>
                                            <small>Tertinggi</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="card bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="text-danger" id="current-lowest">65</h6>
                                            <small>Terendah</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bulk Edit Options -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Opsi Edit Massal</h6>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label class="form-label">Tambah ke Semua Nilai</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="add-value" 
                                                       placeholder="+/-" min="-50" max="50">
                                                <button type="button" class="btn btn-outline-primary" id="apply-add">
                                                    Terapkan
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Set Nilai Minimum</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="min-value" 
                                                       placeholder="Min" min="0" max="100">
                                                <button type="button" class="btn btn-outline-warning" id="apply-min">
                                                    Terapkan
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Reset ke Nilai</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="reset-value" 
                                                       placeholder="Nilai" min="0" max="100">
                                                <button type="button" class="btn btn-outline-danger" id="apply-reset">
                                                    Reset
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Actions</label>
                                            <div class="d-grid">
                                                <button type="button" class="btn btn-outline-info" id="auto-grade">
                                                    Auto Grade
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Students Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">NIS</th>
                                    <th width="25%">Nama Siswa</th>
                                    <th width="10%">Nilai Lama</th>
                                    <th width="15%">Nilai Baru <span class="text-danger">*</span></th>
                                    <th width="10%">Grade</th>
                                    <th width="20%">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>2024001</td>
                                    <td>Ahmad Fauzi</td>
                                    <td>
                                        <span class="text-muted">85</span>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control nilai-input" 
                                               name="nilai[1]" value="85" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <span class="badge bg-success grade-display">B</span>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" 
                                               name="keterangan[1]" value="Baik">
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>2024002</td>
                                    <td>Siti Nurhaliza</td>
                                    <td>
                                        <span class="text-muted">92</span>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control nilai-input" 
                                               name="nilai[2]" value="92" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <span class="badge bg-success grade-display">A</span>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" 
                                               name="keterangan[2]" value="Sangat Baik">
                                    </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>2024003</td>
                                    <td>Budi Santoso</td>
                                    <td>
                                        <span class="text-muted">68</span>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control nilai-input" 
                                               name="nilai[3]" value="68" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning grade-display">D</span>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" 
                                               name="keterangan[3]" value="Perlu Perbaikan">
                                    </td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>2024004</td>
                                    <td>Dewi Kartika</td>
                                    <td>
                                        <span class="text-muted">78</span>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control nilai-input" 
                                               name="nilai[4]" value="78" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <span class="badge bg-info grade-display">C</span>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" 
                                               name="keterangan[4]" value="Cukup">
                                    </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>2024005</td>
                                    <td>Eko Prasetyo</td>
                                    <td>
                                        <span class="text-muted">81</span>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control nilai-input" 
                                               name="nilai[5]" value="81" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <span class="badge bg-success grade-display">B</span>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" 
                                               name="keterangan[5]" value="Baik">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="alert alert-info">
                                <h6><i class="bx bx-info-circle me-1"></i>Perubahan</h6>
                                <div id="changes-summary">
                                    <p class="mb-0">Belum ada perubahan</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-warning">
                                <h6><i class="bx bx-error-circle me-1"></i>Validasi</h6>
                                <div id="validation-summary">
                                    <p class="mb-0">Semua nilai valid</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('lembaga.records.nilai.show', [$lembaga->id, 1]) }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i>
                            Batal
                        </a>
                        <div>
                            <button type="button" class="btn btn-outline-primary me-2" id="preview-changes">
                                <i class="bx bx-show me-1"></i>
                                Preview Perubahan
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>
                                Simpan Perubahan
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
    const originalValues = {};
    
    // Store original values
    $('.nilai-input').each(function() {
        originalValues[$(this).attr('name')] = $(this).val();
    });
    
    // Setup nilai input listeners
    $('.nilai-input').on('input', function() {
        updateGrade($(this));
        updateStatistics();
        updateChangesSummary();
        validateInput($(this));
    });
    
    // Update grade based on nilai
    function updateGrade(input) {
        const nilai = parseInt(input.val()) || 0;
        const gradeSpan = input.closest('tr').find('.grade-display');
        
        let grade = '-', badgeClass = 'bg-secondary';
        if (nilai >= 90) { grade = 'A'; badgeClass = 'bg-success'; }
        else if (nilai >= 80) { grade = 'B'; badgeClass = 'bg-success'; }
        else if (nilai >= 70) { grade = 'C'; badgeClass = 'bg-info'; }
        else if (nilai >= 60) { grade = 'D'; badgeClass = 'bg-warning'; }
        else if (nilai > 0) { grade = 'E'; badgeClass = 'bg-danger'; }
        
        gradeSpan.removeClass('bg-success bg-info bg-warning bg-danger bg-secondary')
                 .addClass(badgeClass)
                 .text(grade);
    }
    
    // Update statistics
    function updateStatistics() {
        const values = [];
        $('.nilai-input').each(function() {
            const val = parseInt($(this).val());
            if (!isNaN(val) && val > 0) {
                values.push(val);
            }
        });
        
        if (values.length > 0) {
            const avg = (values.reduce((a, b) => a + b, 0) / values.length).toFixed(1);
            const max = Math.max(...values);
            const min = Math.min(...values);
            
            $('#current-average').text(avg);
            $('#current-highest').text(max);
            $('#current-lowest').text(min);
        }
    }
    
    // Update changes summary
    function updateChangesSummary() {
        const changes = [];
        $('.nilai-input').each(function() {
            const name = $(this).attr('name');
            const current = $(this).val();
            const original = originalValues[name];
            
            if (current !== original) {
                const siswaName = $(this).closest('tr').find('td:nth-child(3)').text();
                changes.push(`${siswaName}: ${original} → ${current}`);
            }
        });
        
        if (changes.length > 0) {
            $('#changes-summary').html('<ul class="mb-0"><li>' + changes.join('</li><li>') + '</li></ul>');
        } else {
            $('#changes-summary').html('<p class="mb-0">Belum ada perubahan</p>');
        }
    }
    
    // Validate input
    function validateInput(input) {
        const nilai = parseInt(input.val());
        if (isNaN(nilai) || nilai < 0 || nilai > 100) {
            input.addClass('is-invalid');
        } else {
            input.removeClass('is-invalid');
        }
        
        updateValidationSummary();
    }
    
    // Update validation summary
    function updateValidationSummary() {
        const invalidInputs = $('.nilai-input.is-invalid').length;
        if (invalidInputs > 0) {
            $('#validation-summary').html(`<p class="mb-0 text-danger">${invalidInputs} nilai tidak valid</p>`);
        } else {
            $('#validation-summary').html('<p class="mb-0 text-success">Semua nilai valid</p>');
        }
    }
    
    // Bulk operations
    $('#apply-add').on('click', function() {
        const addValue = parseInt($('#add-value').val()) || 0;
        if (addValue !== 0) {
            $('.nilai-input').each(function() {
                const current = parseInt($(this).val()) || 0;
                const newValue = Math.max(0, Math.min(100, current + addValue));
                $(this).val(newValue).trigger('input');
            });
        }
    });
    
    $('#apply-min').on('click', function() {
        const minValue = parseInt($('#min-value').val());
        if (!isNaN(minValue)) {
            $('.nilai-input').each(function() {
                const current = parseInt($(this).val()) || 0;
                if (current < minValue) {
                    $(this).val(minValue).trigger('input');
                }
            });
        }
    });
    
    $('#apply-reset').on('click', function() {
        const resetValue = parseInt($('#reset-value').val());
        if (!isNaN(resetValue)) {
            if (confirm('Yakin ingin reset semua nilai ke ' + resetValue + '?')) {
                $('.nilai-input').val(resetValue).trigger('input');
            }
        }
    });
    
    $('#auto-grade').on('click', function() {
        $('.nilai-input').each(function() {
            updateGrade($(this));
        });
    });
    
    // Preview changes
    $('#preview-changes').on('click', function() {
        updateChangesSummary();
        if ($('#changes-summary ul').length > 0) {
            alert('Preview perubahan:\n' + $('#changes-summary').text());
        } else {
            alert('Tidak ada perubahan untuk di-preview');
        }
    });
    
    // Form submission validation
    $('form').on('submit', function(e) {
        const invalidInputs = $('.nilai-input.is-invalid').length;
        if (invalidInputs > 0) {
            e.preventDefault();
            alert('Terdapat ' + invalidInputs + ' nilai yang tidak valid. Silakan perbaiki terlebih dahulu.');
            return false;
        }
        
        // Show loading state
        $(this).find('button[type="submit"]').prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-1" role="status"></span>
            Menyimpan...
        `);
    });
    
    // Initialize
    updateStatistics();
});
</script>
@endpush
