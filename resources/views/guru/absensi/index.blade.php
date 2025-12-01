@extends('layouts.app_sneat_guru')

@section('title', 'Input Absensi Siswa')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Dashboard /</span> Input Absensi Siswa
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
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="jam_ke" class="form-label">Jam Ke</label>
                        <select class="form-select" id="jam_ke" name="jam_ke">
                            <option value="">Pilih Jam</option>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}">Jam {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-primary" id="loadSiswa">
                            <i class="bx bx-search"></i> Muat Data Siswa
                        </button>
                        <button type="button" class="btn btn-success" id="saveAbsensi" style="display: none;">
                            <i class="bx bx-save"></i> Simpan Absensi
                        </button>
                        <button type="button" class="btn btn-warning" id="markAllHadir" style="display: none;">
                            <i class="bx bx-check-circle"></i> Tandai Semua Hadir
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Absensi Section -->
    <div class="card" id="absensiCard" style="display: none;">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Absensi Siswa</h5>
            <div>
                <span class="badge bg-info me-2">Tanggal: <span id="displayTanggal"></span></span>
                <span class="badge bg-primary">Jam: <span id="displayJam"></span></span>
            </div>
        </div>
        <div class="card-body">
            <form id="absensiForm">
                <div class="table-responsive">
                    <table class="table table-bordered" id="absensiTable">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">NIS</th>
                                <th width="30%">Nama Siswa</th>
                                <th width="20%">Status Absensi</th>
                                <th width="30%">Keterangan</th>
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

    <!-- Statistik Section -->
    <div class="row mt-4" id="statistikCard" style="display: none;">
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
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
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-check-circle text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Hadir</span>
                    <h3 class="card-title mb-2" id="totalHadir">0</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-x-circle text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Alpha</span>
                    <h3 class="card-title mb-2" id="totalAlpha">0</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-time text-danger" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Izin/Sakit</span>
                    <h3 class="card-title mb-2" id="totalIzinSakit">0</h3>
                </div>
            </div>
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
    
    // Load Kelas
    function loadKelas() {
        // Implementation for loading kelas data
        // This would typically fetch from an API endpoint
    }
    
    // Load Mata Pelajaran
    function loadMataPelajaran() {
        // Implementation for loading mata pelajaran data
        // This would typically fetch from an API endpoint
    }
    
    // Load Siswa
    $('#loadSiswa').click(function() {
        const kelasId = $('#kelas_id').val();
        const mataPelajaranId = $('#mata_pelajaran_id').val();
        const tanggal = $('#tanggal').val();
        const jamKe = $('#jam_ke').val();
        
        if (!kelasId || !mataPelajaranId || !tanggal || !jamKe) {
            Swal.fire('Error', 'Harap lengkapi semua filter!', 'error');
            return;
        }
        
        // Update display info
        $('#displayTanggal').text(tanggal);
        $('#displayJam').text(jamKe);
        
        // AJAX call to load students and existing attendance
        $.ajax({
            url: '{{ route("guru.absensi.data") }}',
            method: 'GET',
            data: {
                kelas_id: kelasId,
                mata_pelajaran_id: mataPelajaranId,
                tanggal: tanggal,
                jam_ke: jamKe
            },
            success: function(response) {
                displaySiswa(response.data);
                updateStatistik(response.statistik);
                $('#absensiCard').show();
                $('#statistikCard').show();
                $('#saveAbsensi').show();
                $('#markAllHadir').show();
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
                        <select class="form-select status-absensi" data-siswa-id="${siswa.id}">
                            <option value="">Pilih Status</option>
                            <option value="hadir" ${siswa.status === 'hadir' ? 'selected' : ''}>Hadir</option>
                            <option value="alpha" ${siswa.status === 'alpha' ? 'selected' : ''}>Alpha</option>
                            <option value="izin" ${siswa.status === 'izin' ? 'selected' : ''}>Izin</option>
                            <option value="sakit" ${siswa.status === 'sakit' ? 'selected' : ''}>Sakit</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" class="form-control keterangan-absensi" 
                               data-siswa-id="${siswa.id}" 
                               value="${siswa.keterangan || ''}" 
                               placeholder="Keterangan (opsional)">
                    </td>
                </tr>
            `;
        });
        $('#siswaList').html(html);
        
        // Update statistik whenever status changes
        $('.status-absensi').change(updateStatistikFromForm);
    }
    
    // Update Statistik
    function updateStatistik(statistik) {
        $('#totalSiswa').text(statistik.total);
        $('#totalHadir').text(statistik.hadir);
        $('#totalAlpha').text(statistik.alpha);
        $('#totalIzinSakit').text(statistik.izin_sakit);
    }
    
    // Update Statistik from form
    function updateStatistikFromForm() {
        let total = $('.status-absensi').length;
        let hadir = $('.status-absensi[value="hadir"]:selected').length;
        let alpha = $('.status-absensi[value="alpha"]:selected').length;
        let izin = $('.status-absensi[value="izin"]:selected').length;
        let sakit = $('.status-absensi[value="sakit"]:selected').length;
        
        $('#totalSiswa').text(total);
        $('#totalHadir').text(hadir);
        $('#totalAlpha').text(alpha);
        $('#totalIzinSakit').text(izin + sakit);
    }
    
    // Mark All Hadir
    $('#markAllHadir').click(function() {
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Tandai semua siswa sebagai hadir?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tandai Semua',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $('.status-absensi').val('hadir');
                updateStatistikFromForm();
            }
        });
    });
    
    // Save Absensi
    $('#saveAbsensi').click(function() {
        const kelasId = $('#kelas_id').val();
        const mataPelajaranId = $('#mata_pelajaran_id').val();
        const tanggal = $('#tanggal').val();
        const jamKe = $('#jam_ke').val();
        
        let absensiData = [];
        $('.status-absensi').each(function() {
            const siswaId = $(this).data('siswa-id');
            const status = $(this).val();
            const keterangan = $(`.keterangan-absensi[data-siswa-id="${siswaId}"]`).val();
            
            if (status) {
                absensiData.push({
                    siswa_id: siswaId,
                    status: status,
                    keterangan: keterangan
                });
            }
        });
        
        if (absensiData.length === 0) {
            Swal.fire('Warning', 'Harap isi status absensi minimal untuk satu siswa!', 'warning');
            return;
        }
        
        // AJAX call to save attendance
        $.ajax({
            url: '{{ route("guru.absensi.store") }}',
            method: 'POST',
            data: {
                kelas_id: kelasId,
                mata_pelajaran_id: mataPelajaranId,
                tanggal: tanggal,
                jam_ke: jamKe,
                absensi_data: absensiData
            },
            success: function(response) {
                Swal.fire('Success', 'Absensi berhasil disimpan!', 'success');
                // Reload data to get updated information
                $('#loadSiswa').click();
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal menyimpan absensi', 'error');
            }
        });
    });
    
    // Auto-save on status change (optional)
    $(document).on('change', '.status-absensi', function() {
        const siswaId = $(this).data('siswa-id');
        const status = $(this).val();
        const keterangan = $(`.keterangan-absensi[data-siswa-id="${siswaId}"]`).val();
        
        // You can implement auto-save here if needed
        // For now, we'll just update the statistics
        updateStatistikFromForm();
    });
});
</script>
@endpush
