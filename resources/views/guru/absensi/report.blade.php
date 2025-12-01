@extends('layouts.app_sneat_guru')

@section('title', 'Laporan Absensi')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Dashboard / Absensi /</span> Laporan Absensi
    </h4>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Filter Laporan</h5>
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
                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="{{ date('Y-m-01') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" value="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-primary" id="loadLaporan">
                            <i class="bx bx-search"></i> Tampilkan Laporan
                        </button>
                        <button type="button" class="btn btn-success" id="exportExcel" style="display: none;">
                            <i class="bx bx-download"></i> Export Excel
                        </button>
                        <button type="button" class="btn btn-info" id="printLaporan" style="display: none;">
                            <i class="bx bx-printer"></i> Print
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistik Overview -->
    <div class="row mb-4" id="statistikOverview" style="display: none;">
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-user text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Siswa</span>
                    <h3 class="card-title mb-2" id="totalSiswaOverview">0</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-calendar text-info" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Hari</span>
                    <h3 class="card-title mb-2" id="totalHariOverview">0</h3>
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
                    <span class="fw-semibold d-block mb-1">Rata-rata Kehadiran</span>
                    <h3 class="card-title mb-2" id="rataKehadiran">0%</h3>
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
                    <span class="fw-semibold d-block mb-1">Rata-rata Alpha</span>
                    <h3 class="card-title mb-2" id="rataAlpha">0%</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan Table -->
    <div class="card" id="laporanCard" style="display: none;">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Laporan Absensi Siswa</h5>
            <div>
                <span class="badge bg-info me-2">Periode: <span id="displayPeriode"></span></span>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="laporanTable">
                    <thead>
                        <tr>
                            <th rowspan="2" class="align-middle">No</th>
                            <th rowspan="2" class="align-middle">NIS</th>
                            <th rowspan="2" class="align-middle">Nama Siswa</th>
                            <th colspan="4" class="text-center">Jumlah Absensi</th>
                            <th rowspan="2" class="align-middle">Persentase Kehadiran</th>
                        </tr>
                        <tr>
                            <th class="text-center">Hadir</th>
                            <th class="text-center">Alpha</th>
                            <th class="text-center">Izin</th>
                            <th class="text-center">Sakit</th>
                        </tr>
                    </thead>
                    <tbody id="laporanBody">
                        <!-- Data laporan akan dimuat di sini -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Detail Absensi Per Siswa Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Absensi - <span id="namaSewaDetail"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jam Ke</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody id="detailAbsensiBody">
                                <!-- Detail akan dimuat di sini -->
                            </tbody>
                        </table>
                    </div>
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
    }
    
    // Load Mata Pelajaran
    function loadMataPelajaran() {
        // Implementation for loading mata pelajaran data
    }
    
    // Load Laporan
    $('#loadLaporan').click(function() {
        const kelasId = $('#kelas_id').val();
        const mataPelajaranId = $('#mata_pelajaran_id').val();
        const tanggalMulai = $('#tanggal_mulai').val();
        const tanggalAkhir = $('#tanggal_akhir').val();
        
        if (!kelasId || !mataPelajaranId || !tanggalMulai || !tanggalAkhir) {
            Swal.fire('Error', 'Harap lengkapi semua filter!', 'error');
            return;
        }
        
        if (tanggalMulai > tanggalAkhir) {
            Swal.fire('Error', 'Tanggal mulai tidak boleh lebih besar dari tanggal akhir!', 'error');
            return;
        }
        
        // Update display periode
        $('#displayPeriode').text(tanggalMulai + ' s/d ' + tanggalAkhir);
        
        // AJAX call to load report
        $.ajax({
            url: '{{ route("guru.absensi.report") }}',
            method: 'GET',
            data: {
                kelas_id: kelasId,
                mata_pelajaran_id: mataPelajaranId,
                tanggal_mulai: tanggalMulai,
                tanggal_akhir: tanggalAkhir
            },
            success: function(response) {
                displayLaporan(response.data);
                displayStatistikOverview(response.statistik);
                $('#laporanCard').show();
                $('#statistikOverview').show();
                $('#exportExcel').show();
                $('#printLaporan').show();
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal memuat laporan', 'error');
            }
        });
    });
    
    // Display Laporan
    function displayLaporan(data) {
        let html = '';
        data.forEach((siswa, index) => {
            const totalAbsensi = siswa.hadir + siswa.alpha + siswa.izin + siswa.sakit;
            const persentaseKehadiran = totalAbsensi > 0 ? ((siswa.hadir / totalAbsensi) * 100).toFixed(1) : 0;
            
            html += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${siswa.nis}</td>
                    <td>
                        <a href="javascript:void(0)" class="text-primary detail-siswa" 
                           data-siswa-id="${siswa.id}" data-nama="${siswa.nama}">
                            ${siswa.nama}
                        </a>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-success">${siswa.hadir}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-danger">${siswa.alpha}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-warning">${siswa.izin}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-info">${siswa.sakit}</span>
                    </td>
                    <td class="text-center">
                        <span class="fw-bold ${persentaseKehadiran >= 80 ? 'text-success' : persentaseKehadiran >= 60 ? 'text-warning' : 'text-danger'}">
                            ${persentaseKehadiran}%
                        </span>
                    </td>
                </tr>
            `;
        });
        $('#laporanBody').html(html);
    }
    
    // Display Statistik Overview
    function displayStatistikOverview(statistik) {
        $('#totalSiswaOverview').text(statistik.total_siswa);
        $('#totalHariOverview').text(statistik.total_hari);
        $('#rataKehadiran').text(statistik.rata_kehadiran + '%');
        $('#rataAlpha').text(statistik.rata_alpha + '%');
    }
    
    // Detail Siswa Click
    $(document).on('click', '.detail-siswa', function() {
        const siswaId = $(this).data('siswa-id');
        const nama = $(this).data('nama');
        const kelasId = $('#kelas_id').val();
        const mataPelajaranId = $('#mata_pelajaran_id').val();
        const tanggalMulai = $('#tanggal_mulai').val();
        const tanggalAkhir = $('#tanggal_akhir').val();
        
        $('#namaSewaDetail').text(nama);
        
        // AJAX call to get detail
        $.ajax({
            url: '{{ route("guru.absensi.data") }}',
            method: 'GET',
            data: {
                siswa_id: siswaId,
                kelas_id: kelasId,
                mata_pelajaran_id: mataPelajaranId,
                tanggal_mulai: tanggalMulai,
                tanggal_akhir: tanggalAkhir,
                detail: true
            },
            success: function(response) {
                displayDetailAbsensi(response.detail);
                $('#detailModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal memuat detail absensi', 'error');
            }
        });
    });
    
    // Display Detail Absensi
    function displayDetailAbsensi(detail) {
        let html = '';
        detail.forEach(item => {
            const badgeClass = {
                'hadir': 'bg-success',
                'alpha': 'bg-danger',
                'izin': 'bg-warning',
                'sakit': 'bg-info'
            };
            
            html += `
                <tr>
                    <td>${item.tanggal}</td>
                    <td class="text-center">${item.jam_ke}</td>
                    <td>
                        <span class="badge ${badgeClass[item.status] || 'bg-secondary'}">
                            ${item.status.charAt(0).toUpperCase() + item.status.slice(1)}
                        </span>
                    </td>
                    <td>${item.keterangan || '-'}</td>
                </tr>
            `;
        });
        $('#detailAbsensiBody').html(html);
    }
    
    // Export Excel
    $('#exportExcel').click(function() {
        const kelasId = $('#kelas_id').val();
        const mataPelajaranId = $('#mata_pelajaran_id').val();
        const tanggalMulai = $('#tanggal_mulai').val();
        const tanggalAkhir = $('#tanggal_akhir').val();
        
        window.location.href = '{{ route("guru.absensi.export") }}?' + 
            'kelas_id=' + kelasId + 
            '&mata_pelajaran_id=' + mataPelajaranId + 
            '&tanggal_mulai=' + tanggalMulai + 
            '&tanggal_akhir=' + tanggalAkhir;
    });
    
    // Print Laporan
    $('#printLaporan').click(function() {
        window.print();
    });
});

// Print styles
@media print {
    .card-header,
    .btn,
    #filterForm,
    #statistikOverview {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    body {
        font-size: 12px;
    }
    
    table {
        font-size: 11px;
    }
}
</script>
@endpush
