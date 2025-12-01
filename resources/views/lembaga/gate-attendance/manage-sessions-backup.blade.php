@extends('layouts.app_sneat_lembaga')

@section('title', 'Kelola Session Gate Attendance - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">
                            <i class="bx bx-time me-2"></i>Kelola Session Gate Attendance
                        </h5>
                        <small class="text-muted">{{ $lembaga->nama }} - {{ Carbon\Carbon::today()->format('d F Y') }}</small>
                    </div>
                    <div>
                        <a href="{{ route('lembaga.gate-attendance.dashboard', $lembaga) }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sessions Management -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">
                        <i class="bx bx-calendar-event me-2"></i>Session Hari Ini
                    </h6>
                    <div>
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#createSessionModal">
                            <i class="bx bx-plus me-1"></i>Tambah Session Baru
                        </button>
                        @if(!$sessions->isEmpty())
                            <form method="POST" action="{{ route('lembaga.gate-attendance.create-daily-session', $lembaga) }}" class="d-inline-block ms-2">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bx bx-refresh me-1"></i>Reset Session Harian
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if($sessions->isEmpty())
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="bx bx-calendar-x" style="font-size: 4rem; color: #ddd;"></i>
                            </div>
                            <h6 class="text-muted">Belum Ada Session</h6>
                            <p class="text-muted">Buat session harian untuk memulai absensi gate</p>
                            <form method="POST" action="{{ route('lembaga.gate-attendance.create-daily-session', $lembaga) }}" style="display: inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-plus me-1"></i>Buat Session Harian
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tipe Session</th>
                                        <th>Jam Mulai</th>
                                        <th>Jam Selesai</th>
                                        <th>Batas Terlambat</th>
                                        <th>Status</th>
                                        <th>Absensi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sessions as $session)
                                        <tr id="session-{{ $session->id }}">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @php
                                                        $icon = match($session->session_type) {
                                                            'masuk_guru' => 'bx-user-check text-success',
                                                            'masuk_siswa' => 'bx-group text-primary',
                                                            'pulang_guru' => 'bx-user-x text-warning',
                                                            'pulang_siswa' => 'bx-group text-info',
                                                            default => 'bx-calendar'
                                                        };
                                                        $label = match($session->session_type) {
                                                            'masuk_guru' => 'Masuk Guru/Staff',
                                                            'masuk_siswa' => 'Masuk Siswa',
                                                            'pulang_guru' => 'Pulang Guru/Staff',
                                                            'pulang_siswa' => 'Pulang Siswa',
                                                            default => $session->session_type
                                                        };
                                                    @endphp
                                                    <i class="bx {{ $icon }} me-2"></i>
                                                    {{ $label }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="session-time" data-field="jam_mulai">
                                                    {{ Carbon\Carbon::parse($session->jam_mulai)->format('H:i') }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="session-time" data-field="jam_selesai">
                                                    {{ Carbon\Carbon::parse($session->jam_selesai)->format('H:i') }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="session-time" data-field="batas_terlambat">
                                                    {{ $session->batas_terlambat ? Carbon\Carbon::parse($session->batas_terlambat)->format('H:i') : '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $currentTime = now()->format('H:i:s');
                                                    $isActive = $session->status == 'aktif' && 
                                                               $session->jam_mulai <= $currentTime && 
                                                               $session->jam_selesai >= $currentTime;
                                                @endphp
                                                <span class="badge bg-{{ $session->status == 'aktif' ? ($isActive ? 'success' : 'primary') : 'secondary' }}">
                                                    {{ $isActive ? 'Aktif Sekarang' : ucfirst($session->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $sessionStats[$session->id] ?? 0 }} orang
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-sm btn-outline-primary" 
                                                            onclick="editSession({{ $session->id }}, '{{ $session->session_type }}', '{{ Carbon\Carbon::parse($session->jam_mulai)->format('H:i') }}', '{{ Carbon\Carbon::parse($session->jam_selesai)->format('H:i') }}', '{{ $session->batas_terlambat ? Carbon\Carbon::parse($session->batas_terlambat)->format('H:i') : '' }}', '{{ $session->status }}')">
                                                        <i class="bx bx-edit-alt me-1"></i>Edit
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger"
                                                            onclick="deleteSession({{ $session->id }}, '{{ $label }}', {{ $sessionStats[$session->id] ?? 0 }})">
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

<!-- Edit Session Modal -->
<div class="modal fade" id="editSessionModal" tabindex="-1" aria-labelledby="editSessionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSessionModalLabel">
                    <i class="bx bx-edit-alt me-2"></i>Edit Session
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editSessionForm">
                    <input type="hidden" id="sessionId">
                    
                    <div class="mb-3">
                        <label for="sessionType" class="form-label">Tipe Session</label>
                        <input type="text" class="form-control" id="sessionType" readonly>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jamMulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jamMulai" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jamSelesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jamSelesai" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="batasTerlambat" class="form-label">Batas Terlambat</label>
                                <input type="time" class="form-control" id="batasTerlambat">
                                <small class="text-muted">Kosongkan jika tidak ada batas</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sessionStatus" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control" id="sessionStatus" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="dibatalkan">Dibatalkan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="saveSession()">
                    <i class="bx bx-save me-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Create Session Modal -->
<div class="modal fade" id="createSessionModal" tabindex="-1" aria-labelledby="createSessionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createSessionModalLabel">
                    <i class="bx bx-plus me-2"></i>Tambah Session Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createSessionForm">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="newSessionType" class="form-label">Tipe Session <span class="text-danger">*</span></label>
                        <select class="form-select" id="newSessionType" name="session_type" required>
                            <option value="">Pilih Tipe Session</option>
                            <option value="masuk_guru">Masuk Guru/Staff</option>
                            <option value="masuk_siswa">Masuk Siswa</option>
                            <option value="pulang_guru">Pulang Guru/Staff</option>
                            <option value="pulang_siswa">Pulang Siswa</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="newJamMulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="newJamMulai" name="jam_mulai" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="newJamSelesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="newJamSelesai" name="jam_selesai" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="newBatasTerlambat" class="form-label">Batas Terlambat</label>
                                <input type="time" class="form-control" id="newBatasTerlambat" name="batas_terlambat">
                                <small class="form-text text-muted">Opsional - batas waktu toleransi keterlambatan</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="newStatus" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="newStatus" name="status" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="dibatalkan">Dibatalkan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" onclick="createSession()">
                    <i class="bx bx-plus me-1"></i>Buat Session
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* Ensure edit buttons are clickable */
.edit-session-btn {
    cursor: pointer !important;
    pointer-events: auto !important;
    z-index: 999 !important;
    position: relative !important;
}

.edit-session-btn:hover {
    background-color: #0d6efd !important;
    color: white !important;
}
</style>
<script>
$(document).ready(function() {
    console.log('✅ Document ready - Session management loaded');
    console.log('✅ jQuery version:', $.fn.jquery);
    console.log('✅ CSRF token:', $('meta[name="csrf-token"]').attr('content'));
    
    // No more event delegation - using direct onclick handlers
});

// Direct function for editing session
function editSession(sessionId, sessionType, jamMulai, jamSelesai, batasTerlambat, status) {
    console.log('🔥 Edit function called');
    console.log('📝 Session data:', {
        sessionId, sessionType, jamMulai, jamSelesai, batasTerlambat, status
    });
    
    // Map session type to readable format
    const typeMap = {
        'masuk_guru': 'Masuk Guru/Staff',
        'masuk_siswa': 'Masuk Siswa',
        'pulang_guru': 'Pulang Guru/Staff',
        'pulang_siswa': 'Pulang Siswa'
    };
    
    // Fill modal form
    $('#sessionId').val(sessionId);
    $('#sessionType').val(typeMap[sessionType] || sessionType);
    $('#jamMulai').val(jamMulai);
    $('#jamSelesai').val(jamSelesai);
    $('#batasTerlambat').val(batasTerlambat || '');
    $('#sessionStatus').val(status);
    
    console.log('✅ Modal form populated, showing modal');
    
    // Show modal using Bootstrap 5 method
    var editModal = new bootstrap.Modal(document.getElementById('editSessionModal'));
    editModal.show();
}

// Delete session function
function deleteSession(sessionId, sessionType, attendanceCount) {
    console.log('🗑️ Delete session clicked:', { sessionId, sessionType, attendanceCount });
    
    let warningText = `Apakah Anda yakin ingin menghapus session "${sessionType}"?`;
    if (attendanceCount > 0) {
        warningText += ` Session ini sudah memiliki ${attendanceCount} data absensi yang akan ikut terhapus.`;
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
            console.log('🗑️ Confirmed delete, sending AJAX...');
            
            // Send delete request
            $.ajax({
                url: `{{ route('lembaga.gate-attendance.delete-session', ['lembaga' => $lembaga->id, 'session' => '__SESSION_ID__']) }}`.replace('__SESSION_ID__', sessionId),
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('✅ Delete success:', response);
                    if (response.success) {
                        Swal.fire('Terhapus!', 'Session berhasil dihapus', 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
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
}

// Save session function
function saveSession() {
    console.log('💾 Save session function called');
    
    const sessionId = $('#sessionId').val();
    const jamMulai = $('#jamMulai').val();
    const jamSelesai = $('#jamSelesai').val();
    const batasTerlambat = $('#batasTerlambat').val();
    const status = $('#sessionStatus').val();
    
    console.log('📝 Save data:', {
        sessionId, jamMulai, jamSelesai, batasTerlambat, status
    });
    
    if (!jamMulai || !jamSelesai || !status) {
        console.log('⚠️ Save validation failed');
        Swal.fire('Error', 'Mohon lengkapi semua field yang wajib diisi', 'error');
        return;
    }
    
    // Show loading state
    const saveBtn = event.target;
    const originalHtml = saveBtn.innerHTML;
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i>Menyimpan...';
    
    // Send update request
    $.ajax({
        url: `{{ route('lembaga.gate-attendance.update-session', ['lembaga' => $lembaga->id, 'session' => '__SESSION_ID__']) }}`.replace('__SESSION_ID__', sessionId),
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            jam_mulai: jamMulai,
            jam_selesai: jamSelesai,
            batas_terlambat: batasTerlambat,
            status: status
        },
        success: function(response) {
            console.log('✅ Save success:', response);
            if (response.success) {
                Swal.fire('Berhasil', response.message, 'success').then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function(xhr) {
            console.log('❌ Save error:', xhr);
            const message = xhr.responseJSON?.message || 'Gagal memperbarui session';
            Swal.fire('Error', message, 'error');
        },
        complete: function() {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalHtml;
        }
    });
}

// Create session function
function createSession() {
    console.log('➕ Create session function called');
    
    const sessionType = $('#newSessionType').val();
    const jamMulai = $('#newJamMulai').val();
    const jamSelesai = $('#newJamSelesai').val();
    const batasTerlambat = $('#newBatasTerlambat').val();
    const status = $('#newStatus').val();

    console.log('📝 Form data:', {
        sessionType, jamMulai, jamSelesai, batasTerlambat, status
    });

    if (!sessionType || !jamMulai || !jamSelesai || !status) {
        console.log('⚠️ Validation failed: missing required fields');
        Swal.fire('Peringatan', 'Mohon lengkapi semua field yang wajib diisi', 'warning');
        return;
    }

    if (jamMulai >= jamSelesai) {
        console.log('⚠️ Validation failed: invalid time range');
        Swal.fire('Peringatan', 'Jam selesai harus lebih besar dari jam mulai', 'warning');
        return;
    }

    console.log('✅ Validation passed, sending AJAX request');
    
    // Show loading state
    const createBtn = event.target;
    const originalHtml = createBtn.innerHTML;
    createBtn.disabled = true;
    createBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i>Membuat...';
    
    // Send create request
    $.ajax({
        url: `{{ route('lembaga.gate-attendance.create-session', $lembaga->id) }}`,
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            session_type: sessionType,
            jam_mulai: jamMulai,
            jam_selesai: jamSelesai,
            batas_terlambat: batasTerlambat,
            status: status
        },
        success: function(response) {
            console.log('✅ Create success:', response);
            if (response.success) {
                Swal.fire('Berhasil', 'Session baru berhasil dibuat', 'success').then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function(xhr) {
            console.log('❌ Create error:', xhr);
            const message = xhr.responseJSON?.message || 'Gagal membuat session';
            Swal.fire('Error', message, 'error');
        },
        complete: function() {
            createBtn.disabled = false;
            createBtn.innerHTML = originalHtml;
        }
    });
}

});
</script>
@endsection
