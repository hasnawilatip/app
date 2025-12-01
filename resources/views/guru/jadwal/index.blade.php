@extends('layouts.app_sneat_guru')

@section('title', 'Jadwal Mengajar')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Dashboard /</span> Jadwal Mengajar
    </h4>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label for="minggu_filter" class="form-label">Pilih Minggu</label>
                    <input type="week" class="form-control" id="minggu_filter" name="minggu_filter" value="{{ date('Y-\WW') }}">
                </div>
                <div class="col-md-4">
                    <label for="status_filter" class="form-label">Status</label>
                    <select class="form-select" id="status_filter" name="status_filter">
                        <option value="">Semua Status</option>
                        <option value="belum_mulai">Belum Mulai</option>
                        <option value="sedang_berlangsung">Sedang Berlangsung</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button type="button" class="btn btn-primary" id="loadJadwal">
                            <i class="bx bx-search"></i> Tampilkan Jadwal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jadwal Minggu Ini -->
    <div class="row mb-4" id="jadwalMingguIni">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Jadwal Minggu Ini</h5>
                    <span class="badge bg-info" id="periodeDisplay">{{ date('d M Y') }} - {{ date('d M Y', strtotime('+6 days')) }}</span>
                </div>
                <div class="card-body">
                    <div class="row" id="jadwalCards">
                        <!-- Jadwal cards akan dimuat di sini -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jadwal Detail Table -->
    <div class="card" id="jadwalDetailCard" style="display: none;">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detail Jadwal Mengajar</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="jadwalTable">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Materi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="jadwalBody">
                        <!-- Data jadwal akan dimuat di sini -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Statistik Section -->
    <div class="row mt-4" id="statistikSection" style="display: none;">
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-calendar text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Jadwal</span>
                    <h3 class="card-title mb-2" id="totalJadwal">0</h3>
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
                    <span class="fw-semibold d-block mb-1">Selesai</span>
                    <h3 class="card-title mb-2" id="jadwalSelesai">0</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-time text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Berlangsung</span>
                    <h3 class="card-title mb-2" id="jadwalBerlangsung">0</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-clock text-info" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Belum Mulai</span>
                    <h3 class="card-title mb-2" id="jadwalBelumMulai">0</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Jadwal Modal -->
<div class="modal fade" id="detailJadwalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="detailJadwalContent">
                    <!-- Detail content akan dimuat di sini -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-warning" id="updateStatusBtn" style="display: none;">
                    Update Status
                </button>
                <button type="button" class="btn btn-success" id="markSelesaiBtn" style="display: none;">
                    Tandai Selesai
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Status Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateStatusForm">
                <input type="hidden" id="jadwal_id" name="jadwal_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Pilih Status</option>
                            <option value="belum_mulai">Belum Mulai</option>
                            <option value="sedang_berlangsung">Sedang Berlangsung</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Catatan pembelajaran (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let currentJadwalId = null;
    
    // Load jadwal minggu ini on page load
    loadJadwalMingguIni();
    
    // Load Jadwal Minggu Ini
    function loadJadwalMingguIni() {
        $.ajax({
            url: '{{ route("guru.jadwal.minggu.data") }}',
            method: 'GET',
            data: {
                minggu: '{{ date("Y-\WW") }}'
            },
            success: function(response) {
                displayJadwalCards(response.data);
                displayStatistik(response.statistik);
                $('#statistikSection').show();
            },
            error: function(xhr) {
                console.error('Gagal memuat jadwal minggu ini');
            }
        });
    }
    
    // Display Jadwal Cards
    function displayJadwalCards(jadwalData) {
        let html = '';
        const days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        
        days.forEach(day => {
            const jadwalHari = jadwalData.filter(j => j.hari === day);
            let cardClass = 'border-light';
            let badgeClass = 'bg-light text-dark';
            
            if (jadwalHari.length > 0) {
                // Determine card color based on status
                const hasSelesai = jadwalHari.some(j => j.status === 'selesai');
                const hasBerlangsung = jadwalHari.some(j => j.status === 'sedang_berlangsung');
                
                if (hasSelesai && jadwalHari.every(j => j.status === 'selesai')) {
                    cardClass = 'border-success';
                    badgeClass = 'bg-success';
                } else if (hasBerlangsung) {
                    cardClass = 'border-warning';
                    badgeClass = 'bg-warning';
                } else {
                    cardClass = 'border-info';
                    badgeClass = 'bg-info';
                }
            }
            
            html += `
                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                    <div class="card ${cardClass}" style="height: 200px;">
                        <div class="card-header d-flex justify-content-between align-items-center py-2">
                            <h6 class="mb-0">${day}</h6>
                            <span class="badge ${badgeClass}">${jadwalHari.length}</span>
                        </div>
                        <div class="card-body p-2">
                            <div style="max-height: 140px; overflow-y: auto;">
            `;
            
            if (jadwalHari.length > 0) {
                jadwalHari.forEach(jadwal => {
                    const statusBadge = getStatusBadge(jadwal.status);
                    html += `
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded">
                            <div class="flex-grow-1">
                                <small class="fw-bold d-block">${jadwal.jam_mulai} - ${jadwal.jam_selesai}</small>
                                <small class="text-muted">${jadwal.kelas} - ${jadwal.mata_pelajaran}</small>
                            </div>
                            <div>
                                ${statusBadge}
                                <button class="btn btn-sm btn-outline-primary mt-1 detail-jadwal" 
                                        data-jadwal-id="${jadwal.id}">
                                    <i class="bx bx-info-circle"></i>
                                </button>
                            </div>
                        </div>
                    `;
                });
            } else {
                html += `<small class="text-muted">Tidak ada jadwal</small>`;
            }
            
            html += `
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        $('#jadwalCards').html(html);
    }
    
    // Get Status Badge
    function getStatusBadge(status) {
        const badges = {
            'belum_mulai': '<span class="badge bg-info">Belum Mulai</span>',
            'sedang_berlangsung': '<span class="badge bg-warning">Berlangsung</span>',
            'selesai': '<span class="badge bg-success">Selesai</span>'
        };
        return badges[status] || '<span class="badge bg-secondary">Unknown</span>';
    }
    
    // Display Statistik
    function displayStatistik(statistik) {
        $('#totalJadwal').text(statistik.total);
        $('#jadwalSelesai').text(statistik.selesai);
        $('#jadwalBerlangsung').text(statistik.berlangsung);
        $('#jadwalBelumMulai').text(statistik.belum_mulai);
    }
    
    // Load Jadwal Button
    $('#loadJadwal').click(function() {
        const minggu = $('#minggu_filter').val();
        const status = $('#status_filter').val();
        
        if (!minggu) {
            Swal.fire('Error', 'Harap pilih minggu!', 'error');
            return;
        }
        
        $.ajax({
            url: '{{ route("guru.jadwal.index") }}',
            method: 'GET',
            data: {
                minggu: minggu,
                status: status
            },
            success: function(response) {
                displayJadwalTable(response.data);
                $('#jadwalDetailCard').show();
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal memuat jadwal', 'error');
            }
        });
    });
    
    // Display Jadwal Table
    function displayJadwalTable(data) {
        let html = '';
        data.forEach(jadwal => {
            const statusBadge = getStatusBadge(jadwal.status);
            html += `
                <tr>
                    <td>${jadwal.hari}</td>
                    <td>${jadwal.tanggal}</td>
                    <td>${jadwal.jam_mulai} - ${jadwal.jam_selesai}</td>
                    <td>${jadwal.kelas}</td>
                    <td>${jadwal.mata_pelajaran}</td>
                    <td>${jadwal.materi || '-'}</td>
                    <td>${statusBadge}</td>
                    <td>
                        <button class="btn btn-sm btn-info detail-jadwal" data-jadwal-id="${jadwal.id}">
                            <i class="bx bx-info-circle"></i>
                        </button>
                        <button class="btn btn-sm btn-warning update-status" data-jadwal-id="${jadwal.id}">
                            <i class="bx bx-edit"></i>
                        </button>
                        ${jadwal.status !== 'selesai' ? 
                            `<button class="btn btn-sm btn-success mark-selesai" data-jadwal-id="${jadwal.id}">
                                <i class="bx bx-check"></i>
                            </button>` : ''
                        }
                    </td>
                </tr>
            `;
        });
        $('#jadwalBody').html(html);
    }
    
    // Detail Jadwal
    $(document).on('click', '.detail-jadwal', function() {
        const jadwalId = $(this).data('jadwal-id');
        currentJadwalId = jadwalId;
        
        $.ajax({
            url: '{{ route("guru.jadwal.show", ":id") }}'.replace(':id', jadwalId),
            method: 'GET',
            success: function(response) {
                displayDetailJadwal(response.data);
                $('#detailJadwalModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal memuat detail jadwal', 'error');
            }
        });
    });
    
    // Display Detail Jadwal
    function displayDetailJadwal(jadwal) {
        const statusBadge = getStatusBadge(jadwal.status);
        const html = `
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Hari/Tanggal:</strong></td>
                            <td>${jadwal.hari}, ${jadwal.tanggal}</td>
                        </tr>
                        <tr>
                            <td><strong>Jam:</strong></td>
                            <td>${jadwal.jam_mulai} - ${jadwal.jam_selesai}</td>
                        </tr>
                        <tr>
                            <td><strong>Kelas:</strong></td>
                            <td>${jadwal.kelas}</td>
                        </tr>
                        <tr>
                            <td><strong>Mata Pelajaran:</strong></td>
                            <td>${jadwal.mata_pelajaran}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>${statusBadge}</td>
                        </tr>
                        <tr>
                            <td><strong>Materi:</strong></td>
                            <td>${jadwal.materi || '-'}</td>
                        </tr>
                        <tr>
                            <td><strong>Catatan:</strong></td>
                            <td>${jadwal.catatan || '-'}</td>
                        </tr>
                        <tr>
                            <td><strong>Jumlah Siswa:</strong></td>
                            <td>${jadwal.jumlah_siswa || 0}</td>
                        </tr>
                    </table>
                </div>
            </div>
        `;
        
        $('#detailJadwalContent').html(html);
        
        // Show/hide buttons based on status
        if (jadwal.status !== 'selesai') {
            $('#updateStatusBtn').show();
            $('#markSelesaiBtn').show();
        } else {
            $('#updateStatusBtn').hide();
            $('#markSelesaiBtn').hide();
        }
    }
    
    // Update Status Button
    $('#updateStatusBtn').click(function() {
        $('#detailJadwalModal').modal('hide');
        $('#jadwal_id').val(currentJadwalId);
        $('#updateStatusModal').modal('show');
    });
    
    // Update Status From Table
    $(document).on('click', '.update-status', function() {
        currentJadwalId = $(this).data('jadwal-id');
        $('#jadwal_id').val(currentJadwalId);
        $('#updateStatusModal').modal('show');
    });
    
    // Mark Selesai
    $('#markSelesaiBtn, .mark-selesai').click(function() {
        const jadwalId = $(this).data('jadwal-id') || currentJadwalId;
        
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Tandai jadwal ini sebagai selesai?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Selesai',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("guru.jadwal.mark-completed", ":id") }}'.replace(':id', jadwalId),
                    method: 'PUT',
                    success: function(response) {
                        Swal.fire('Success', 'Jadwal berhasil ditandai selesai!', 'success');
                        loadJadwalMingguIni();
                        if ($('#jadwalDetailCard').is(':visible')) {
                            $('#loadJadwal').click();
                        }
                        $('#detailJadwalModal').modal('hide');
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Gagal update status', 'error');
                    }
                });
            }
        });
    });
    
    // Update Status Form Submit
    $('#updateStatusForm').submit(function(e) {
        e.preventDefault();
        
        const jadwalId = $('#jadwal_id').val();
        const status = $('#status').val();
        const catatan = $('#catatan').val();
        
        $.ajax({
            url: '{{ route("guru.jadwal.update-status", ":id") }}'.replace(':id', jadwalId),
            method: 'PUT',
            data: {
                status: status,
                catatan: catatan
            },
            success: function(response) {
                Swal.fire('Success', 'Status jadwal berhasil diupdate!', 'success');
                $('#updateStatusModal').modal('hide');
                loadJadwalMingguIni();
                if ($('#jadwalDetailCard').is(':visible')) {
                    $('#loadJadwal').click();
                }
                // Reset form
                $('#updateStatusForm')[0].reset();
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal update status', 'error');
            }
        });
    });
});
</script>
@endpush
