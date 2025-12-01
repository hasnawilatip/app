@extends('layouts.app_sneat_guru')

@section('title', 'Komunikasi dengan Wali Murid')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Dashboard /</span> Komunikasi dengan Wali Murid
    </h4>

    <!-- Filter & Actions -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <label for="status_filter" class="form-label">Status</label>
                    <select class="form-select" id="status_filter" name="status_filter">
                        <option value="">Semua Status</option>
                        <option value="unread">Belum Dibaca</option>
                        <option value="read">Sudah Dibaca</option>
                        <option value="replied">Sudah Dibalas</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="kategori_filter" class="form-label">Kategori</label>
                    <select class="form-select" id="kategori_filter" name="kategori_filter">
                        <option value="">Semua Kategori</option>
                        <option value="akademik">Akademik</option>
                        <option value="perilaku">Perilaku</option>
                        <option value="kesehatan">Kesehatan</option>
                        <option value="umum">Umum</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="tanggal_filter" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" id="tanggal_filter" name="tanggal_filter">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button type="button" class="btn btn-primary" id="filterKomunikasi">
                            <i class="bx bx-search"></i> Filter
                        </button>
                        <a href="{{ route('guru.komunikasi.create') }}" class="btn btn-success">
                            <i class="bx bx-plus"></i> Pesan Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-envelope text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Pesan</span>
                    <h3 class="card-title mb-2" id="totalPesan">0</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-envelope-open text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Belum Dibaca</span>
                    <h3 class="card-title mb-2" id="belumDibaca">0</h3>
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
                    <span class="fw-semibold d-block mb-1">Sudah Dibalas</span>
                    <h3 class="card-title mb-2" id="sudahDibalas">0</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-time text-info" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Hari Ini</span>
                    <h3 class="card-title mb-2" id="pesanHariIni">0</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Komunikasi -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Komunikasi</h5>
            <div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="markAllRead">
                    <i class="bx bx-check-double"></i> Tandai Semua Dibaca
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="komunikasiTable">
                    <thead>
                        <tr>
                            <th width="5%">
                                <input type="checkbox" class="form-check-input" id="selectAll">
                            </th>
                            <th>Dari</th>
                            <th>Siswa</th>
                            <th>Subjek</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="komunikasiBody">
                        <!-- Data komunikasi akan dimuat di sini -->
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <small class="text-muted">Menampilkan <span id="showingStart">0</span> - <span id="showingEnd">0</span> dari <span id="totalItems">0</span> pesan</small>
                </div>
                <nav>
                    <ul class="pagination pagination-sm" id="pagination">
                        <!-- Pagination akan dimuat di sini -->
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Detail Komunikasi Modal -->
<div class="modal fade" id="detailKomunikasiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Komunikasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="detailKomunikasiContent">
                    <!-- Detail content akan dimuat di sini -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="replyBtn">
                    <i class="bx bx-reply"></i> Balas
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Reply Modal -->
<div class="modal fade" id="replyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Balas Pesan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="replyForm">
                <input type="hidden" id="reply_komunikasi_id" name="komunikasi_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reply_subjek" class="form-label">Subjek</label>
                        <input type="text" class="form-control" id="reply_subjek" name="subjek" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="reply_pesan" class="form-label">Balasan</label>
                        <textarea class="form-control" id="reply_pesan" name="pesan" rows="5" required placeholder="Tulis balasan Anda..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-send"></i> Kirim Balasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let currentPage = 1;
    let currentKomunikasiId = null;
    
    // Load initial data
    loadKomunikasi();
    loadStatistik();
    
    // Load Komunikasi
    function loadKomunikasi(page = 1) {
        const filters = {
            status: $('#status_filter').val(),
            kategori: $('#kategori_filter').val(),
            tanggal: $('#tanggal_filter').val(),
            page: page
        };
        
        $.ajax({
            url: '{{ route("guru.komunikasi.index") }}',
            method: 'GET',
            data: filters,
            success: function(response) {
                displayKomunikasi(response.data);
                updatePagination(response.pagination);
                currentPage = page;
            },
            error: function(xhr) {
                console.error('Gagal memuat komunikasi');
            }
        });
    }
    
    // Load Statistik
    function loadStatistik() {
        $.ajax({
            url: '{{ route("guru.komunikasi.index") }}',
            method: 'GET',
            data: { statistik: true },
            success: function(response) {
                $('#totalPesan').text(response.statistik.total);
                $('#belumDibaca').text(response.statistik.belum_dibaca);
                $('#sudahDibalas').text(response.statistik.sudah_dibalas);
                $('#pesanHariIni').text(response.statistik.hari_ini);
            },
            error: function(xhr) {
                console.error('Gagal memuat statistik');
            }
        });
    }
    
    // Display Komunikasi
    function displayKomunikasi(data) {
        let html = '';
        data.forEach(komunikasi => {
            const statusBadge = getStatusBadge(komunikasi.status);
            const kategoriBadge = getKategoriBadge(komunikasi.kategori);
            const rowClass = komunikasi.status === 'unread' ? 'table-warning' : '';
            
            html += `
                <tr class="${rowClass}">
                    <td>
                        <input type="checkbox" class="form-check-input komunikasi-checkbox" value="${komunikasi.id}">
                    </td>
                    <td>
                        <div>
                            <strong>${komunikasi.pengirim_nama}</strong>
                            <br>
                            <small class="text-muted">${komunikasi.pengirim_email || ''}</small>
                        </div>
                    </td>
                    <td>
                        <div>
                            <strong>${komunikasi.siswa_nama}</strong>
                            <br>
                            <small class="text-muted">${komunikasi.siswa_nis} - ${komunikasi.kelas}</small>
                        </div>
                    </td>
                    <td>
                        <div>
                            <strong>${komunikasi.subjek}</strong>
                            <br>
                            <small class="text-muted">${komunikasi.preview || ''}</small>
                        </div>
                    </td>
                    <td>${kategoriBadge}</td>
                    <td>${statusBadge}</td>
                    <td>
                        <small>${komunikasi.tanggal}</small>
                        <br>
                        <small class="text-muted">${komunikasi.waktu}</small>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-info detail-komunikasi" data-id="${komunikasi.id}">
                            <i class="bx bx-eye"></i>
                        </button>
                        ${komunikasi.status !== 'replied' ? 
                            `<button class="btn btn-sm btn-primary reply-komunikasi" data-id="${komunikasi.id}">
                                <i class="bx bx-reply"></i>
                            </button>` : ''
                        }
                        ${komunikasi.status === 'unread' ? 
                            `<button class="btn btn-sm btn-success mark-read" data-id="${komunikasi.id}">
                                <i class="bx bx-check"></i>
                            </button>` : ''
                        }
                    </td>
                </tr>
            `;
        });
        $('#komunikasiBody').html(html);
    }
    
    // Get Status Badge
    function getStatusBadge(status) {
        const badges = {
            'unread': '<span class="badge bg-warning">Belum Dibaca</span>',
            'read': '<span class="badge bg-info">Sudah Dibaca</span>',
            'replied': '<span class="badge bg-success">Sudah Dibalas</span>'
        };
        return badges[status] || '<span class="badge bg-secondary">Unknown</span>';
    }
    
    // Get Kategori Badge
    function getKategoriBadge(kategori) {
        const badges = {
            'akademik': '<span class="badge bg-primary">Akademik</span>',
            'perilaku': '<span class="badge bg-warning">Perilaku</span>',
            'kesehatan': '<span class="badge bg-danger">Kesehatan</span>',
            'umum': '<span class="badge bg-info">Umum</span>'
        };
        return badges[kategori] || '<span class="badge bg-secondary">Lainnya</span>';
    }
    
    // Update Pagination
    function updatePagination(pagination) {
        $('#showingStart').text(pagination.from || 0);
        $('#showingEnd').text(pagination.to || 0);
        $('#totalItems').text(pagination.total || 0);
        
        let paginationHtml = '';
        
        // Previous button
        if (pagination.current_page > 1) {
            paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${pagination.current_page - 1}">Previous</a></li>`;
        }
        
        // Page numbers
        for (let i = 1; i <= pagination.last_page; i++) {
            const activeClass = i === pagination.current_page ? 'active' : '';
            paginationHtml += `<li class="page-item ${activeClass}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
        }
        
        // Next button
        if (pagination.current_page < pagination.last_page) {
            paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${pagination.current_page + 1}">Next</a></li>`;
        }
        
        $('#pagination').html(paginationHtml);
    }
    
    // Filter Komunikasi
    $('#filterKomunikasi').click(function() {
        loadKomunikasi(1);
    });
    
    // Pagination Click
    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) {
            loadKomunikasi(page);
        }
    });
    
    // Select All Checkbox
    $('#selectAll').change(function() {
        $('.komunikasi-checkbox').prop('checked', this.checked);
    });
    
    // Detail Komunikasi
    $(document).on('click', '.detail-komunikasi', function() {
        const komunikasiId = $(this).data('id');
        currentKomunikasiId = komunikasiId;
        
        $.ajax({
            url: '{{ route("guru.komunikasi.show", ":id") }}'.replace(':id', komunikasiId),
            method: 'GET',
            success: function(response) {
                displayDetailKomunikasi(response.data);
                $('#detailKomunikasiModal').modal('show');
                
                // Mark as read if unread
                if (response.data.status === 'unread') {
                    markAsRead(komunikasiId, false);
                }
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal memuat detail komunikasi', 'error');
            }
        });
    });
    
    // Display Detail Komunikasi
    function displayDetailKomunikasi(komunikasi) {
        const statusBadge = getStatusBadge(komunikasi.status);
        const kategoriBadge = getKategoriBadge(komunikasi.kategori);
        
        let html = `
            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Dari:</strong> ${komunikasi.pengirim_nama}<br>
                    <strong>Email:</strong> ${komunikasi.pengirim_email || '-'}<br>
                    <strong>Tanggal:</strong> ${komunikasi.tanggal} ${komunikasi.waktu}
                </div>
                <div class="col-md-6">
                    <strong>Siswa:</strong> ${komunikasi.siswa_nama} (${komunikasi.siswa_nis})<br>
                    <strong>Kelas:</strong> ${komunikasi.kelas}<br>
                    <strong>Status:</strong> ${statusBadge}
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-12">
                    <strong>Subjek:</strong> ${komunikasi.subjek}<br>
                    <strong>Kategori:</strong> ${kategoriBadge}
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-12">
                    <strong>Pesan:</strong>
                    <div class="border p-3 mt-2 bg-light rounded">
                        ${komunikasi.pesan.replace(/\n/g, '<br>')}
                    </div>
                </div>
            </div>
        `;
        
        // Show replies if any
        if (komunikasi.balasan && komunikasi.balasan.length > 0) {
            html += `
                <div class="row">
                    <div class="col-12">
                        <strong>Balasan:</strong>
                        <div class="mt-2">
            `;
            
            komunikasi.balasan.forEach(balasan => {
                html += `
                    <div class="border p-3 mb-2 rounded ${balasan.dari_guru ? 'bg-primary text-white' : 'bg-light'}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <strong>${balasan.pengirim}</strong>
                            <small class="${balasan.dari_guru ? 'text-white-50' : 'text-muted'}">${balasan.tanggal}</small>
                        </div>
                        <div>${balasan.pesan.replace(/\n/g, '<br>')}</div>
                    </div>
                `;
            });
            
            html += `
                        </div>
                    </div>
                </div>
            `;
        }
        
        $('#detailKomunikasiContent').html(html);
        
        // Show/hide reply button
        if (komunikasi.status !== 'replied') {
            $('#replyBtn').show();
        } else {
            $('#replyBtn').hide();
        }
    }
    
    // Reply Button
    $('#replyBtn, .reply-komunikasi').click(function() {
        const komunikasiId = $(this).data('id') || currentKomunikasiId;
        
        // Load komunikasi data for reply
        $.ajax({
            url: '{{ route("guru.komunikasi.show", ":id") }}'.replace(':id', komunikasiId),
            method: 'GET',
            success: function(response) {
                $('#reply_komunikasi_id').val(komunikasiId);
                $('#reply_subjek').val('Re: ' + response.data.subjek);
                $('#reply_pesan').val('');
                $('#detailKomunikasiModal').modal('hide');
                $('#replyModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal memuat data untuk balasan', 'error');
            }
        });
    });
    
    // Reply Form Submit
    $('#replyForm').submit(function(e) {
        e.preventDefault();
        
        const komunikasiId = $('#reply_komunikasi_id').val();
        const pesan = $('#reply_pesan').val();
        
        $.ajax({
            url: '{{ route("guru.komunikasi.reply", ":id") }}'.replace(':id', komunikasiId),
            method: 'POST',
            data: {
                pesan: pesan
            },
            success: function(response) {
                Swal.fire('Success', 'Balasan berhasil dikirim!', 'success');
                $('#replyModal').modal('hide');
                loadKomunikasi(currentPage);
                loadStatistik();
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal mengirim balasan', 'error');
            }
        });
    });
    
    // Mark as Read
    $(document).on('click', '.mark-read', function() {
        const komunikasiId = $(this).data('id');
        markAsRead(komunikasiId, true);
    });
    
    // Mark as Read Function
    function markAsRead(komunikasiId, showMessage = true) {
        $.ajax({
            url: '{{ route("guru.komunikasi.mark-read", ":id") }}'.replace(':id', komunikasiId),
            method: 'PUT',
            success: function(response) {
                if (showMessage) {
                    Swal.fire('Success', 'Pesan ditandai sudah dibaca!', 'success');
                }
                loadKomunikasi(currentPage);
                loadStatistik();
            },
            error: function(xhr) {
                if (showMessage) {
                    Swal.fire('Error', 'Gagal menandai pesan', 'error');
                }
            }
        });
    }
    
    // Mark All Read
    $('#markAllRead').click(function() {
        const selectedIds = $('.komunikasi-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (selectedIds.length === 0) {
            Swal.fire('Warning', 'Pilih minimal satu pesan!', 'warning');
            return;
        }
        
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Tandai semua pesan yang dipilih sebagai sudah dibaca?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tandai',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Mark multiple as read
                selectedIds.forEach(id => {
                    markAsRead(id, false);
                });
                
                Swal.fire('Success', 'Pesan berhasil ditandai sudah dibaca!', 'success');
            }
        });
    });
});
</script>
@endpush
