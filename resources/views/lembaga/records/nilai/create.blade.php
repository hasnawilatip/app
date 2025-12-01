@extends('layouts.app_sneat_lembaga')

@section('title', 'Input Nilai - ' . $lembaga->nama)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">
                        <i class="bx bx-edit-alt text-primary"></i>
                        Input Nilai
                    </h5>
                    <small class="text-muted">{{ $lembaga->nama }}</small>
                </div>
                <a href="{{ route('lembaga.records.nilai.index', $lembaga->id) }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back"></i>
                    Kembali
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('lembaga.records.nilai.store', $lembaga->id) }}" method="POST">
                    @csrf
                    
                    <!-- Filter Section -->
                    <div class="row mb-4">
                        <div class="col-md-3">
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
                        
                        <div class="col-md-3">
                            <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select class="form-select @error('mata_pelajaran_id') is-invalid @enderror" 
                                    id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                @foreach($mataPelajaranList as $mapel)
                                    <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                                        {{ $mapel->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('mata_pelajaran_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-3">
                            <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                            <select class="form-select @error('semester') is-invalid @enderror" 
                                    id="semester" name="semester" required>
                                <option value="">Pilih Semester</option>
                                <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>Semester 1</option>
                                <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>Semester 2</option>
                            </select>
                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-3">
                            <label for="jenis_nilai" class="form-label">Jenis Nilai <span class="text-danger">*</span></label>
                            <select class="form-select @error('jenis_nilai') is-invalid @enderror" 
                                    id="jenis_nilai" name="jenis_nilai" required>
                                <option value="">Pilih Jenis</option>
                                <option value="uh1" {{ old('jenis_nilai') == 'uh1' ? 'selected' : '' }}>Ulangan Harian 1</option>
                                <option value="uh2" {{ old('jenis_nilai') == 'uh2' ? 'selected' : '' }}>Ulangan Harian 2</option>
                                <option value="uts" {{ old('jenis_nilai') == 'uts' ? 'selected' : '' }}>UTS</option>
                                <option value="uas" {{ old('jenis_nilai') == 'uas' ? 'selected' : '' }}>UAS</option>
                                <option value="tugas" {{ old('jenis_nilai') == 'tugas' ? 'selected' : '' }}>Tugas</option>
                            </select>
                            @error('jenis_nilai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Load Students Button -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <button type="button" class="btn btn-outline-primary" id="load-students">
                                <i class="bx bx-refresh me-1"></i>
                                Muat Data Siswa
                            </button>
                        </div>
                    </div>

                    <!-- Students Table -->
                    <div id="students-table" style="display: none;">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">NIS</th>
                                        <th width="30%">Nama Siswa</th>
                                        <th width="15%">Nilai <span class="text-danger">*</span></th>
                                        <th width="10%">Grade</th>
                                        <th width="25%">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody id="students-tbody">
                                    <!-- Data siswa akan dimuat via JavaScript -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Bulk Actions -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Input Nilai Massal</h6>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="bulk-nilai" 
                                           placeholder="Nilai untuk semua siswa" min="0" max="100">
                                    <button type="button" class="btn btn-outline-secondary" id="apply-bulk">
                                        Terapkan ke Semua
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6>Statistik</h6>
                                <div class="row">
                                    <div class="col-4">
                                        <small class="text-muted">Rata-rata:</small>
                                        <div class="fw-bold" id="average-score">-</div>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">Tertinggi:</small>
                                        <div class="fw-bold" id="highest-score">-</div>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">Terendah:</small>
                                        <div class="fw-bold" id="lowest-score">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('lembaga.records.nilai.index', $lembaga->id) }}" class="btn btn-secondary">
                                <i class="bx bx-arrow-back me-1"></i>
                                Batal
                            </a>
                            <div>
                                <button type="button" class="btn btn-outline-primary me-2" id="validate-nilai">
                                    <i class="bx bx-check me-1"></i>
                                    Validasi Nilai
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-save me-1"></i>
                                    Simpan Nilai
                                </button>
                            </div>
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
    // Load students data
    $('#load-students').on('click', function() {
        const kelas = $('#kelas_id').val();
        const mapel = $('#mata_pelajaran_id').val();
        const semester = $('#semester').val();
        const jenis = $('#jenis_nilai').val();
        
        if (!kelas || !mapel || !semester || !jenis) {
            alert('Silakan lengkapi semua filter terlebih dahulu');
            return;
        }
        
        // Show loading
        $(this).prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-1" role="status"></span>
            Memuat...
        `);
        
        // Simulate loading students data
        setTimeout(function() {
            const sampleStudents = [
                {nis: '2024001', nama: 'Ahmad Fauzi', id: 1},
                {nis: '2024002', nama: 'Siti Nurhaliza', id: 2},
                {nis: '2024003', nama: 'Budi Santoso', id: 3},
                {nis: '2024004', nama: 'Dewi Kartika', id: 4},
                {nis: '2024005', nama: 'Eko Prasetyo', id: 5}
            ];
            
            let tbody = '';
            sampleStudents.forEach(function(student, index) {
                tbody += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${student.nis}</td>
                        <td>
                            ${student.nama}
                            <input type="hidden" name="siswa_id[]" value="${student.id}">
                        </td>
                        <td>
                            <input type="number" class="form-control nilai-input" 
                                   name="nilai[]" min="0" max="100" 
                                   placeholder="0-100" required>
                        </td>
                        <td>
                            <span class="grade-display">-</span>
                        </td>
                        <td>
                            <input type="text" class="form-control" 
                                   name="keterangan[]" placeholder="Keterangan">
                        </td>
                    </tr>
                `;
            });
            
            $('#students-tbody').html(tbody);
            $('#students-table').show();
            $('#load-students').prop('disabled', false).html(`
                <i class="bx bx-refresh me-1"></i>
                Muat Data Siswa
            `);
            
            // Setup nilai input listeners
            setupNilaiInputs();
        }, 1500);
    });
    
    // Setup nilai input listeners
    function setupNilaiInputs() {
        $('.nilai-input').on('input', function() {
            const nilai = parseInt($(this).val()) || 0;
            const gradeSpan = $(this).closest('tr').find('.grade-display');
            
            let grade = '-';
            if (nilai >= 90) grade = 'A';
            else if (nilai >= 80) grade = 'B';
            else if (nilai >= 70) grade = 'C';
            else if (nilai >= 60) grade = 'D';
            else if (nilai > 0) grade = 'E';
            
            gradeSpan.text(grade);
            updateStatistics();
        });
    }
    
    // Apply bulk nilai
    $('#apply-bulk').on('click', function() {
        const bulkNilai = $('#bulk-nilai').val();
        if (bulkNilai) {
            $('.nilai-input').val(bulkNilai).trigger('input');
        }
    });
    
    // Update statistics
    function updateStatistics() {
        const nilaiInputs = $('.nilai-input');
        const values = [];
        
        nilaiInputs.each(function() {
            const val = parseInt($(this).val());
            if (!isNaN(val) && val > 0) {
                values.push(val);
            }
        });
        
        if (values.length > 0) {
            const avg = (values.reduce((a, b) => a + b, 0) / values.length).toFixed(1);
            const max = Math.max(...values);
            const min = Math.min(...values);
            
            $('#average-score').text(avg);
            $('#highest-score').text(max);
            $('#lowest-score').text(min);
        } else {
            $('#average-score, #highest-score, #lowest-score').text('-');
        }
    }
    
    // Validate nilai
    $('#validate-nilai').on('click', function() {
        const nilaiInputs = $('.nilai-input');
        let valid = true;
        let message = '';
        
        nilaiInputs.each(function() {
            const val = parseInt($(this).val());
            if (isNaN(val) || val < 0 || val > 100) {
                valid = false;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (valid) {
            message = 'Semua nilai valid! Siap untuk disimpan.';
            alert(message);
        } else {
            message = 'Terdapat nilai yang tidak valid. Silakan periksa kembali.';
            alert(message);
        }
    });
    
    // Form submission
    $('form').on('submit', function(e) {
        if (!$('#students-table').is(':visible')) {
            e.preventDefault();
            alert('Silakan muat data siswa terlebih dahulu');
            return false;
        }
        
        // Show loading state
        $(this).find('button[type="submit"]').prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-1" role="status"></span>
            Menyimpan...
        `);
    });
});
</script>
@endpush
