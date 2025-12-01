@extends('layouts.lembaga')

@section('title', 'Kelola Session Gate Attendance')

@section('page-header')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Gate Attendance</div>
                <h2 class="page-title">Kelola Session</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSessionModal">
                    <i class="bx bx-plus me-1"></i>Tambah Session
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container-xl">
    <div class="row row-deck row-cards">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Session</h3>
                </div>
                <div class="card-body">
                    @if($sessions->isEmpty())
                        <div class="text-center py-5">
                            <div class="empty">
                                <div class="empty-img"><img src="{{ asset('assets/img/undraw_printing_invoices_5r4r.svg') }}" height="128" alt=""></div>
                                <p class="empty-title">Belum ada session</p>
                                <p class="empty-subtitle text-muted">Buat session pertama Anda untuk memulai gate attendance</p>
                                <div class="empty-action">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSessionModal">
                                        <i class="bx bx-plus me-1"></i>Buat Session
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>Session</th>
                                        <th>Waktu</th>
                                        <th>Batas Terlambat</th>
                                        <th>Status</th>
                                        <th>Peserta</th>
                                        <th class="w-1">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sessions as $session)
                                        <tr id="row-{{ $session->id }}">
                                            <td>
                                                <div class="d-flex py-1 align-items-center">
                                                    <div class="flex-fill">
                                                        <div class="font-weight-medium">{{ $sessionLabels[$session->session_type] ?? $session->session_type }}</div>
                                                        <div class="text-muted">{{ ucfirst($session->session_type) }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-blue">{{ Carbon\Carbon::parse($session->jam_mulai)->format('H:i') }}</span>
                                                <span class="mx-1">-</span>
                                                <span class="badge bg-blue">{{ Carbon\Carbon::parse($session->jam_selesai)->format('H:i') }}</span>
                                            </td>
                                            <td>
                                                @if($session->batas_terlambat)
                                                    <span class="badge bg-orange">{{ Carbon\Carbon::parse($session->batas_terlambat)->format('H:i') }}</span>
                                                @else
                                                    <span class="text-muted">Tidak ada batas</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $currentTime = now()->format('H:i:s');
                                                    $isActive = $session->status == 'aktif' && 
                                                               $session->jam_mulai <= $currentTime && 
                                                               $session->jam_selesai >= $currentTime;
                                                @endphp
                                                @if($isActive)
                                                    <span class="badge bg-success">Aktif Sekarang</span>
                                                @elseif($session->status == 'aktif')
                                                    <span class="badge bg-primary">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($session->status) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $sessionStats[$session->id] ?? 0 }} orang</span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#editSessionModal"
                                                            data-session-id="{{ $session->id }}"
                                                            data-session-type="{{ $session->session_type }}"
                                                            data-jam-mulai="{{ Carbon\Carbon::parse($session->jam_mulai)->format('H:i') }}"
                                                            data-jam-selesai="{{ Carbon\Carbon::parse($session->jam_selesai)->format('H:i') }}"
                                                            data-batas-terlambat="{{ $session->batas_terlambat ? Carbon\Carbon::parse($session->batas_terlambat)->format('H:i') : '' }}"
                                                            data-status="{{ $session->status }}">
                                                        <i class="bx bx-edit-alt me-1"></i>Edit
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete"
                                                            data-session-id="{{ $session->id }}"
                                                            data-session-type="{{ $sessionLabels[$session->session_type] ?? $session->session_type }}"
                                                            data-attendance-count="{{ $sessionStats[$session->id] ?? 0 }}">
                                                        <i class="bx bx-trash me-1"></i>Hapus
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Create Session -->
<div class="modal modal-blur fade" id="createSessionModal" tabindex="-1" aria-labelledby="createSessionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createSessionModalLabel">
                    <i class="bx bx-plus me-2"></i>Tambah Session Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createSessionForm">
                <div class="modal-body">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tipe Session <span class="text-danger">*</span></label>
                                <select name="session_type" class="form-control" required>
                                    <option value="">Pilih Tipe Session</option>
                                    <option value="masuk_pagi">Masuk Pagi</option>
                                    <option value="pulang_siang">Pulang Siang</option>
                                    <option value="masuk_sore">Masuk Sore</option>
                                    <option value="pulang_sore">Pulang Sore</option>
                                    <option value="istirahat_mulai">Istirahat Mulai</option>
                                    <option value="istirahat_selesai">Istirahat Selesai</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="dibatalkan">Dibatalkan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" name="jam_mulai" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" name="jam_selesai" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Batas Terlambat</label>
                                <input type="time" name="batas_terlambat" class="form-control">
                                <small class="form-hint">Kosongkan jika tidak ada batas terlambat</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>Simpan Session
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Session -->
<div class="modal modal-blur fade" id="editSessionModal" tabindex="-1" aria-labelledby="editSessionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSessionModalLabel">
                    <i class="bx bx-edit-alt me-2"></i>Edit Session
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editSessionForm">
                <div class="modal-body">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="session_id" id="edit_session_id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tipe Session</label>
                                <input type="text" id="edit_session_type" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="edit_status" class="form-control" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="dibatalkan">Dibatalkan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" name="jam_mulai" id="edit_jam_mulai" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" name="jam_selesai" id="edit_jam_selesai" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Batas Terlambat</label>
                                <input type="time" name="batas_terlambat" id="edit_batas_terlambat" class="form-control">
                                <small class="form-hint">Kosongkan jika tidak ada batas terlambat</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>Update Session
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    console.log('🚀 Session Management Page Loaded');
    
    // Handle Create Session Form
    $('#createSessionForm').on('submit', function(e) {
        e.preventDefault();
        console.log('📝 Create session form submitted');
        
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalBtnText = submitBtn.html();
        
        // Show loading
        submitBtn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i>Menyimpan...');
        
        // Get form data
        const formData = new FormData(this);
        
        // Validation
        const sessionType = formData.get('session_type');
        const jamMulai = formData.get('jam_mulai');
        const jamSelesai = formData.get('jam_selesai');
        const status = formData.get('status');
        
        if (!sessionType || !jamMulai || !jamSelesai || !status) {
            Swal.fire('Error', 'Mohon lengkapi semua field yang wajib diisi', 'error');
            submitBtn.prop('disabled', false).html(originalBtnText);
            return;
        }
        
        if (jamMulai >= jamSelesai) {
            Swal.fire('Error', 'Jam selesai harus lebih besar dari jam mulai', 'error');
            submitBtn.prop('disabled', false).html(originalBtnText);
            return;
        }
        
        // Submit via AJAX
        $.ajax({
            url: '{{ route("lembaga.gate-attendance.create-session", $lembaga->id) }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('✅ Create success:', response);
                if (response.success) {
                    Swal.fire('Berhasil', 'Session berhasil dibuat', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', response.message || 'Gagal membuat session', 'error');
                }
            },
            error: function(xhr) {
                console.log('❌ Create error:', xhr);
                let message = 'Gagal membuat session';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    message = Object.values(errors).flat().join(', ');
                }
                Swal.fire('Error', message, 'error');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });
    
    // Handle Edit Modal Show
    $('#editSessionModal').on('show.bs.modal', function(e) {
        const button = $(e.relatedTarget);
        console.log('📝 Edit modal triggered by:', button);
        
        const sessionId = button.data('session-id');
        const sessionType = button.data('session-type');
        const jamMulai = button.data('jam-mulai');
        const jamSelesai = button.data('jam-selesai');
        const batasTerlambat = button.data('batas-terlambat');
        const status = button.data('status');
        
        console.log('📝 Edit data:', {sessionId, sessionType, jamMulai, jamSelesai, batasTerlambat, status});
        
        // Populate form
        $('#edit_session_id').val(sessionId);
        $('#edit_session_type').val(sessionType);
        $('#edit_jam_mulai').val(jamMulai);
        $('#edit_jam_selesai').val(jamSelesai);
        $('#edit_batas_terlambat').val(batasTerlambat);
        $('#edit_status').val(status);
    });
    
    // Handle Edit Session Form
    $('#editSessionForm').on('submit', function(e) {
        e.preventDefault();
        console.log('📝 Edit session form submitted');
        
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalBtnText = submitBtn.html();
        const sessionId = $('#edit_session_id').val();
        
        // Show loading
        submitBtn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i>Mengupdate...');
        
        // Get form data
        const formData = new FormData(this);
        
        // Submit via AJAX
        $.ajax({
            url: '{{ route("lembaga.gate-attendance.update-session", ["lembaga" => $lembaga->id, "session" => "__SESSION_ID__"]) }}'.replace('__SESSION_ID__', sessionId),
            method: 'PUT',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('✅ Update success:', response);
                if (response.success) {
                    Swal.fire('Berhasil', 'Session berhasil diupdate', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', response.message || 'Gagal mengupdate session', 'error');
                }
            },
            error: function(xhr) {
                console.log('❌ Update error:', xhr);
                let message = 'Gagal mengupdate session';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                Swal.fire('Error', message, 'error');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });
    
    // Handle Delete Button
    $(document).on('click', '.btn-delete', function() {
        const sessionId = $(this).data('session-id');
        const sessionType = $(this).data('session-type');
        const attendanceCount = $(this).data('attendance-count');
        
        console.log('🗑️ Delete button clicked:', {sessionId, sessionType, attendanceCount});
        
        let warningText = `Apakah Anda yakin ingin menghapus session "${sessionType}"?`;
        if (attendanceCount > 0) {
            warningText += `\n\nSession ini sudah memiliki ${attendanceCount} data absensi yang akan ikut terhapus.`;
        }
        
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: warningText,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                console.log('🗑️ Delete confirmed, sending request...');
                
                // Send delete request
                $.ajax({
                    url: '{{ route("lembaga.gate-attendance.delete-session", ["lembaga" => $lembaga->id, "session" => "__SESSION_ID__"]) }}'.replace('__SESSION_ID__', sessionId),
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log('✅ Delete success:', response);
                        if (response.success) {
                            Swal.fire('Terhapus!', 'Session berhasil dihapus', 'success').then(() => {
                                // Remove row with animation
                                $('#row-' + sessionId).fadeOut(300, function() {
                                    $(this).remove();
                                    // Reload if no more rows
                                    if ($('tbody tr').length === 0) {
                                        location.reload();
                                    }
                                });
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Gagal menghapus session', 'error');
                        }
                    },
                    error: function(xhr) {
                        console.log('❌ Delete error:', xhr);
                        const message = xhr.responseJSON?.message || 'Gagal menghapus session';
                        Swal.fire('Error', message, 'error');
                    }
                });
            }
        });
    });
});
</script>
@endsection
