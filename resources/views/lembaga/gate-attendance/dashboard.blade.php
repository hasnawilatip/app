@extends('layouts.app_sneat_lembaga')

@section('title', 'Gate Attendance Dashboard - ' . $lembaga->nama)

@section('page-style')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .dashboard-card {
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .dashboard-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
    
    .stats-icon {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }
    
    .activity-item {
        padding: 0.75rem;
        border-radius: 8px;
        border-left: 3px solid transparent;
        transition: all 0.2s ease;
    }
    
    .activity-item:hover {
        background-color: #f8f9fa;
        border-left-color: #007bff;
    }
    
    .status-indicator {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
    }
    
    .status-active { 
        background-color: #28a745; 
        animation: pulse 1.5s infinite; 
    }
    .status-inactive { background-color: #6c757d; }
    .status-closed { background-color: #dc3545; }
    
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.6; }
        100% { opacity: 1; }
    }
    
    .header-gradient {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }
    
    .quick-action-btn {
        height: 140px;
        border-radius: 16px;
        border: 2px dashed #dee2e6;
        transition: all 0.3s ease;
        text-align: center;
    }
    
    .quick-action-btn:hover {
        border-color: #007bff;
        background-color: rgba(0, 123, 255, 0.05);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 123, 255, 0.15);
    }
    
    .table-container {
        max-height: 400px;
        overflow-y: auto;
    }
    
    @media (max-width: 768px) {
        .stats-icon {
            font-size: 2rem;
        }
        
        .quick-action-btn {
            height: 120px;
            font-size: 0.875rem;
        }
        
        .quick-action-btn i {
            font-size: 2rem !important;
        }
        
        .header-gradient {
            margin-bottom: 1rem;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
    <!-- Dashboard Header -->
    <div class="header-gradient p-4 text-center mb-4">
        <h2 class="mb-2">
            <i class="bx bx-tachometer me-2"></i>Gate Attendance Dashboard
        </h2>
        <p class="mb-3 opacity-90">{{ $lembaga->nama }}</p>
        <div class="d-flex justify-content-center gap-3">
            <span class="badge bg-white bg-opacity-25">
                <i class="bx bx-calendar me-1"></i> {{ now()->format('d M Y') }}
            </span>
            <span class="badge bg-white bg-opacity-25">
                <i class="bx bx-time me-1"></i> <span id="currentTime">{{ now()->format('H:i:s') }}</span>
            </span>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
                <div class="card-body text-center p-4">
                    <i class="bx bx-user-check text-success stats-icon"></i>
                    <h3 class="text-success mb-1">{{ $stats['total_present'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total Hadir</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
                <div class="card-body text-center p-4">
                    <i class="bx bx-user-plus text-primary stats-icon"></i>
                    <h3 class="text-primary mb-1">{{ $stats['guru_present'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Guru Hadir</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
                <div class="card-body text-center p-4">
                    <i class="bx bx-user text-info stats-icon"></i>
                    <h3 class="text-info mb-1">{{ $stats['siswa_present'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Siswa Hadir</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
                <div class="card-body text-center p-4">
                    <i class="bx bx-time text-warning stats-icon"></i>
                    <h3 class="text-warning mb-1">{{ $stats['late_count'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Terlambat</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Active Sessions -->
        <div class="col-lg-6">
            <div class="card dashboard-card">
                <div class="card-header bg-transparent border-0 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bx bx-play-circle me-2 text-success"></i>Session Aktif
                        </h5>
                        <button class="btn btn-sm btn-primary" onclick="createDailySession()">
                            <i class="bx bx-plus me-1"></i> Buat Session
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($activeSessions && $activeSessions->count() > 0)
                        @foreach($activeSessions as $session)
                        <div class="activity-item mb-2 bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">
                                        <span class="status-indicator status-active"></span>
                                        {{ ucfirst($session->session_type) }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $session->jam_mulai->format('H:i') }} - {{ $session->jam_selesai->format('H:i') }}
                                    </small>
                                </div>
                                <span class="badge bg-success">
                                    {{ $session->attendanceRecords->count() ?? 0 }} scan
                                </span>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="bx bx-info-circle text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Belum ada session aktif</p>
                            <button class="btn btn-primary" onclick="createDailySession()">
                                <i class="bx bx-plus me-2"></i> Buat Session
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-6">
            <div class="card dashboard-card">
                <div class="card-header bg-transparent border-0 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bx bx-history me-2 text-info"></i>Aktivitas Terbaru
                        </h5>
                        <button class="btn btn-sm btn-outline-primary" onclick="refreshActivity()">
                            <i class="bx bx-refresh me-1"></i> Refresh
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($recentScans && $recentScans->count() > 0)
                        <div class="table-container">
                            @foreach($recentScans->take(5) as $scan)
                            <div class="activity-item mb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">{{ $scan->user_name ?? 'Unknown' }}</div>
                                        <small class="text-muted">
                                            {{ $scan->scan_time->format('H:i:s') }}
                                            | {{ ucfirst($scan->user_type ?? 'unknown') }}
                                        </small>
                                    </div>
                                    <div>
                                        @if(($scan->status ?? 'normal') == 'tepat_waktu')
                                            <span class="badge bg-success">Tepat Waktu</span>
                                        @elseif(($scan->status ?? 'normal') == 'terlambat')
                                            <span class="badge bg-warning">Terlambat</span>
                                        @else
                                            <span class="badge bg-info">Normal</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bx bx-time text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Belum ada aktivitas scan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card dashboard-card">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0">
                        <i class="bx bx-zap me-2 text-warning"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-xl-4 col-md-4 col-12">
                            <button type="button" class="btn quick-action-btn w-100 d-flex flex-column align-items-center justify-content-center"
                                    data-bs-toggle="modal" data-bs-target="#qrModal">
                                <i class="bx bx-qr mb-2 text-success" style="font-size: 2.5rem;"></i>
                                <span class="fw-semibold">Generate QR Individual</span>
                                <small class="text-muted mt-1">Buat QR code untuk pengguna tunggal</small>
                            </button>
                        </div>
                        <div class="col-xl-4 col-md-4 col-12">
                            <a href="{{ route('lembaga.gate-attendance.bulk-qr', $lembaga) }}" 
                               class="btn quick-action-btn w-100 d-flex flex-column align-items-center justify-content-center text-decoration-none">
                                <i class="bx bx-qr-scan mb-2 text-primary" style="font-size: 2.5rem;"></i>
                                <span class="fw-semibold">Generate QR Massal</span>
                                <small class="text-muted mt-1">Buat QR code untuk banyak pengguna</small>
                            </a>
                        </div>
                        <div class="col-xl-4 col-md-4 col-12">
                            <a href="{{ route('lembaga.gate-attendance.manage-sessions', $lembaga) }}" 
                               class="btn quick-action-btn w-100 d-flex flex-column align-items-center justify-content-center text-decoration-none">
                                <i class="bx bx-time mb-2 text-info" style="font-size: 2.5rem;"></i>
                                <span class="fw-semibold">Kelola Session</span>
                                <small class="text-muted mt-1">Atur waktu dan jadwal absensi</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- QR Generation Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bx bx-qr me-2"></i>Generate QR Code
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Tipe User</label>
                    <select class="form-select select2" id="userType">
                        <option value="">Pilih Tipe User</option>
                        <option value="guru">Guru</option>
                        <option value="siswa">Siswa</option>
                        <option value="staf">Staf</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">User</label>
                    <select class="form-select select2" id="userId" disabled>
                        <option value="">Pilih tipe user dahulu</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success" id="generateQrBtn" onclick="generateQR()">
                    <i class="bx bx-qr me-1"></i>Generate QR
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
    // Update time every second
    setInterval(function() {
        document.getElementById('currentTime').textContent = new Date().toLocaleTimeString('id-ID');
    }, 1000);

    // Functions for actions
    function createDailySession() {
        alert('Fitur Create Daily Session akan dikembangkan');
    }

    function refreshActivity() {
        location.reload();
    }

    function generateQR() {
        const userType = document.getElementById('userType').value;
        const userId = document.getElementById('userId').value;
        
        if (!userType || !userId) {
            Swal.fire({
                title: 'Peringatan',
                text: 'Harap pilih tipe user dan user terlebih dahulu',
                icon: 'warning'
            });
            return;
        }
        
        // Show loading
        Swal.fire({
            title: 'Generating QR Code...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading()
            }
        });
        
        // Send request to generate QR
        fetch(`{{ route('lembaga.gate-attendance.qr-codes.generate', $lembaga) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                user_type: userType,
                user_id: userId,
                format: 'single'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Close loading and show success
                Swal.fire({
                    title: 'QR Code Berhasil Dibuat!',
                    html: `
                        <div class="text-center mb-3">
                            <div class="qr-preview mb-3" style="border: 2px dashed #dee2e6; padding: 20px; border-radius: 8px;">
                                ${data.qr_code}
                            </div>
                            <p class="mb-2"><strong>User:</strong> ${data.user_name}</p>
                            <p class="mb-3"><strong>Tipe:</strong> ${userType.charAt(0).toUpperCase() + userType.slice(1)}</p>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: '<i class="bx bx-download me-1"></i>Download',
                    cancelButtonText: 'Tutup',
                    confirmButtonColor: '#28a745'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Download QR Code
                        window.open(data.download_url, '_blank');
                    }
                });
                
                // Close modal
                bootstrap.Modal.getInstance(document.getElementById('qrModal')).hide();
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Gagal membuat QR Code',
                    icon: 'error'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                title: 'Error',
                text: 'Terjadi kesalahan saat membuat QR Code',
                icon: 'error'
            });
        });
    }

    // User type change handler
    document.getElementById('userType').addEventListener('change', function() {
        const userType = this.value;
        const userSelect = document.getElementById('userId');
        
        if (!userType) {
            userSelect.innerHTML = '<option value="">Pilih tipe user dahulu</option>';
            userSelect.disabled = true;
            return;
        }
        
        // Show loading
        userSelect.innerHTML = '<option value="">Loading...</option>';
        userSelect.disabled = true;
        
        // Fetch users from server
        fetch(`{{ route('lembaga.gate-attendance.users-by-type', $lembaga) }}?type=${userType}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let options = '<option value="">Pilih ' + userType.charAt(0).toUpperCase() + userType.slice(1) + '</option>';
                data.users.forEach(user => {
                    if (userType === 'guru') {
                        options += `<option value="${user.id}">${user.name} - ${user.nip || 'No NIP'}</option>`;
                    } else if (userType === 'siswa') {
                        options += `<option value="${user.id}">${user.name} - ${user.nis} (${user.kelas || 'No Kelas'})</option>`;
                    } else if (userType === 'staf') {
                        options += `<option value="${user.id}">${user.name} - ${user.nip || 'Staf'}</option>`;
                    }
                });
                userSelect.innerHTML = options;
                userSelect.disabled = false;
            } else {
                userSelect.innerHTML = '<option value="">Tidak ada data</option>';
                userSelect.disabled = true;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            userSelect.innerHTML = '<option value="">Error loading data</option>';
            userSelect.disabled = true;
        });
    });
</script>
@endsection
