@extends('layouts.app_sneat_guru')

@section('title', 'Input Nilai Siswa')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Dashboard /</span> Input Nilai Siswa
    </h4>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Filter Data</h5>
        </div>
        <div class="card-body">
            <form id="filterForm">
                <div class="row">
                    <div class="col-md-3">
                        <label for="kelas_id" class="form-label">Kelas</label>
                        <select class="form-select" id="kelas_id" name="kelas_id">
                            <option value="">Pilih Kelas</option>
                            <!-- Options will be loaded via AJAX -->
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran</label>
                        <select class="form-select" id="mata_pelajaran_id" name="mata_pelajaran_id">
                            <option value="">Pilih Mata Pelajaran</option>
                            <!-- Options will be loaded via AJAX -->
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="kategori_nilai_id" class="form-label">Kategori Nilai</label>
                        <select class="form-select" id="kategori_nilai_id" name="kategori_nilai_id">
                            <option value="">Pilih Kategori</option>
                            <!-- Options will be loaded via AJAX -->
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="semester" class="form-label">Semester</label>
                        <select class="form-select" id="semester" name="semester">
                            <option value="">Pilih Semester</option>
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-primary" id="loadSiswa">
                            <i class="bx bx-search"></i> Cari Siswa
                        </button>
                        <button type="button" class="btn btn-success" id="importBtn">
                            <i class="bx bx-upload"></i> Import Excel
                        </button>
                        <button type="button" class="btn btn-info" id="exportBtn">
                            <i class="bx bx-download"></i> Export Excel
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Input Nilai Section -->
    <div class="card" id="nilaiCard" style="display: none;">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Input Nilai Siswa</h5>
            <button type="button" class="btn btn-primary" id="saveAllNilai">
                <i class="bx bx-save"></i> Simpan Semua
            </button>
        </div>
        <div class="card-body">
            <form id="nilaiForm">
                <div class="table-responsive">
                    <table class="table table-bordered" id="nilaiTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Nilai</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="siswaList">
                            <!-- Data siswa akan dimuat di sini -->
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mt-4" id="statistikCard" style="display: none;">
        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-user text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Siswa</span>
                    <h3 class="card-title mb-2" id="totalSiswa">0</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-check-circle text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Sudah Dinilai</span>
                    <h3 class="card-title mb-2" id="sudahDinilai">0</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-x-circle text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Belum Dinilai</span>
                    <h3 class="card-title mb-2" id="belumDinilai">0</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Nilai dari Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="importForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="excel_file" class="form-label">File Excel</label>
                        <input type="file" class="form-control" id="excel_file" name="excel_file" accept=".xlsx,.xls" required>
                        <div class="form-text">Format: .xlsx atau .xls. Download template <a href="#">di sini</a></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Load initial data
    loadKelas();
    loadMataPelajaran();
    loadKategoriNilai();
    
    // Load Kelas
    function loadKelas() {
        // Implementation for loading kelas data
    }
    
    // Load Mata Pelajaran
    function loadMataPelajaran() {
        // Implementation for loading mata pelajaran data
    }
    
    // Load Kategori Nilai
    function loadKategoriNilai() {
        // Implementation for loading kategori nilai data
    }
    
    // Load Siswa
    $('#loadSiswa').click(function() {
        const kelasId = $('#kelas_id').val();
        const mataPelajaranId = $('#mata_pelajaran_id').val();
        const kategoriNilaiId = $('#kategori_nilai_id').val();
        const semester = $('#semester').val();
        
        if (!kelasId || !mataPelajaranId || !kategoriNilaiId || !semester) {
            Swal.fire('Error', 'Harap lengkapi semua filter!', 'error');
            return;
        }
        
        // AJAX call to load students
        $.ajax({
            url: '{{ route("guru.nilai.data") }}',
            method: 'GET',
            data: {
                kelas_id: kelasId,
                mata_pelajaran_id: mataPelajaranId,
                kategori_nilai_id: kategoriNilaiId,
                semester: semester
            },
            success: function(response) {
                displaySiswa(response.data);
                updateStatistik(response.statistik);
                $('#nilaiCard').show();
                $('#statistikCard').show();
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal memuat data siswa', 'error');
            }
        });
    });
    
    // Display Siswa
    function displaySiswa(data) {
        let html = '';
        data.forEach((siswa, index) => {
            html += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${siswa.nis}</td>
                    <td>${siswa.nama}</td>
                    <td>
                        <input type="number" class="form-control nilai-input" 
                               data-siswa-id="${siswa.id}" 
                               value="${siswa.nilai || ''}" 
                               min="0" max="100" step="0.01">
                    </td>
                    <td>
                        <input type="text" class="form-control keterangan-input" 
                               data-siswa-id="${siswa.id}" 
                               value="${siswa.keterangan || ''}" 
                               placeholder="Keterangan (opsional)">
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-success save-individual" 
                                data-siswa-id="${siswa.id}">
                            <i class="bx bx-save"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
        $('#siswaList').html(html);
    }
    
    // Update Statistik
    function updateStatistik(statistik) {
        $('#totalSiswa').text(statistik.total);
        $('#sudahDinilai').text(statistik.sudah_dinilai);
        $('#belumDinilai').text(statistik.belum_dinilai);
    }
    
    // Save Individual Nilai
    $(document).on('click', '.save-individual', function() {
        const siswaId = $(this).data('siswa-id');
        saveNilai(siswaId);
    });
    
    // Save All Nilai
    $('#saveAllNilai').click(function() {
        const kelasId = $('#kelas_id').val();
        const mataPelajaranId = $('#mata_pelajaran_id').val();
        const kategoriNilaiId = $('#kategori_nilai_id').val();
        const semester = $('#semester').val();
        
        let nilaiData = [];
        $('.nilai-input').each(function() {
            const siswaId = $(this).data('siswa-id');
            const nilai = $(this).val();
            const keterangan = $(`.keterangan-input[data-siswa-id="${siswaId}"]`).val();
            
            if (nilai) {
                nilaiData.push({
                    siswa_id: siswaId,
                    nilai: nilai,
                    keterangan: keterangan
                });
            }
        });
        
        if (nilaiData.length === 0) {
            Swal.fire('Warning', 'Tidak ada nilai yang diinput!', 'warning');
            return;
        }
        
        // AJAX call to save all values
        $.ajax({
            url: '{{ route("guru.nilai.store") }}',
            method: 'POST',
            data: {
                kelas_id: kelasId,
                mata_pelajaran_id: mataPelajaranId,
                kategori_nilai_id: kategoriNilaiId,
                semester: semester,
                nilai_data: nilaiData
            },
            success: function(response) {
                Swal.fire('Success', 'Nilai berhasil disimpan!', 'success');
                $('#loadSiswa').click(); // Reload data
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal menyimpan nilai', 'error');
            }
        });
    });
    
    // Save Single Nilai
    function saveNilai(siswaId) {
        const kelasId = $('#kelas_id').val();
        const mataPelajaranId = $('#mata_pelajaran_id').val();
        const kategoriNilaiId = $('#kategori_nilai_id').val();
        const semester = $('#semester').val();
        const nilai = $(`.nilai-input[data-siswa-id="${siswaId}"]`).val();
        const keterangan = $(`.keterangan-input[data-siswa-id="${siswaId}"]`).val();
        
        if (!nilai) {
            Swal.fire('Warning', 'Nilai tidak boleh kosong!', 'warning');
            return;
        }
        
        // AJAX call to save single value
        $.ajax({
            url: '{{ route("guru.nilai.store") }}',
            method: 'POST',
            data: {
                kelas_id: kelasId,
                mata_pelajaran_id: mataPelajaranId,
                kategori_nilai_id: kategoriNilaiId,
                semester: semester,
                nilai_data: [{
                    siswa_id: siswaId,
                    nilai: nilai,
                    keterangan: keterangan
                }]
            },
            success: function(response) {
                Swal.fire('Success', 'Nilai berhasil disimpan!', 'success');
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal menyimpan nilai', 'error');
            }
        });
    }
    
    // Import Modal
    $('#importBtn').click(function() {
        $('#importModal').modal('show');
    });
    
    // Import Form Submit
    $('#importForm').submit(function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('kelas_id', $('#kelas_id').val());
        formData.append('mata_pelajaran_id', $('#mata_pelajaran_id').val());
        formData.append('kategori_nilai_id', $('#kategori_nilai_id').val());
        formData.append('semester', $('#semester').val());
        
        $.ajax({
            url: '{{ route("guru.nilai.import") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire('Success', 'Data berhasil diimport!', 'success');
                $('#importModal').modal('hide');
                $('#loadSiswa').click(); // Reload data
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal import data', 'error');
            }
        });
    });
    
    // Export Button
    $('#exportBtn').click(function() {
        const kelasId = $('#kelas_id').val();
        const mataPelajaranId = $('#mata_pelajaran_id').val();
        const kategoriNilaiId = $('#kategori_nilai_id').val();
        const semester = $('#semester').val();
        
        if (!kelasId || !mataPelajaranId || !kategoriNilaiId || !semester) {
            Swal.fire('Error', 'Harap lengkapi semua filter!', 'error');
            return;
        }
        
        window.location.href = '{{ route("guru.nilai.export") }}?' + 
            'kelas_id=' + kelasId + 
            '&mata_pelajaran_id=' + mataPelajaranId + 
            '&kategori_nilai_id=' + kategoriNilaiId + 
            '&semester=' + semester;
    });
});
</script>
@endpush
