@extends('layouts.lembaga')

@section('title', 'Gate Scanner Live - ' . $lembaga->nama)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="h3 mb-1">🚪 Scanner Absensi Gerbang Live</h1>
                            <p class="text-muted mb-0">
                                Sistem absensi QR Code gerbang sekolah - 
                                <strong>{{ $lembaga->nama }}</strong>
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-primary" onclick="createDailySession()">
                                <i class="fas fa-plus"></i> Buat Session Hari Ini
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-primary text-white rounded-circle me-3">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Guru Hadir</h6>
                            <h3 class="mb-0" id="hadirGuru">{{ $stats['hadir_guru'] ?? 0 }}</h3>
                            <small class="text-success">dari {{ $stats['total_guru'] ?? 0 }} guru</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-success text-white rounded-circle me-3">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Siswa Hadir</h6>
                            <h3 class="mb-0" id="hadirSiswa">{{ $stats['hadir_siswa'] ?? 0 }}</h3>
                            <small class="text-success">dari {{ $stats['total_siswa'] ?? 0 }} siswa</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-warning text-white rounded-circle me-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Terlambat</h6>
                            <h3 class="mb-0" id="terlambat">{{ ($stats['terlambat_guru'] ?? 0) + ($stats['terlambat_siswa'] ?? 0) }}</h3>
                            <small class="text-warning">total hari ini</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-info text-white rounded-circle me-3">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Persentase</h6>
                            <h3 class="mb-0" id="persentase">
                                {{ round((($stats['hadir_guru'] ?? 0) + ($stats['hadir_siswa'] ?? 0)) / (($stats['total_guru'] ?? 1) + ($stats['total_siswa'] ?? 1)) * 100, 1) }}%
                            </h3>
                            <small class="text-info">kehadiran total</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Gate Scanner Live -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0">🔍 Scanner Gerbang Live</h5>
                    <p class="text-muted small mb-0">Interface scanning QR Code di gerbang sekolah</p>
                </div>
                <div class="card-body">
                    <!-- Scanner Interface -->
                    <div class="scanner-interface bg-dark text-white rounded-3 p-4 mb-4">
                        <div class="text-center">
                            <h4 class="text-success mb-3">🏫 GERBANG SEKOLAH {{ strtoupper($lembaga->nama) }}</h4>
                            
                            <div class="scanner-area bg-white text-dark rounded p-4 mb-3" style="height: 200px; position: relative; border: 2px dashed #007bff;">
                                <div class="d-flex align-items-center justify-content-center h-100">
                                    <div id="scannerContent">
                                        <i class="fas fa-qrcode fa-3x text-muted mb-2"></i>
                                        <p class="mb-0">Scan QR Code Personal Anda</p>
                                    </div>
                                </div>
                                
                                <!-- Scanner Animation -->
                                <div id="scanLine" class="scanner-line" style="display: none;"></div>
                            </div>

                            <div class="scanner-status">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="status-indicator bg-success rounded-circle mx-auto mb-2" style="width: 20px; height: 20px;"></div>
                                        <small>Siap Scan</small>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-light">
                                            <i class="fas fa-clock"></i> <span id="currentTime">{{ now()->format('H:i:s') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <small>⏰ Batas: 07:30</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sample QR Codes for Testing -->
                    <div class="sample-qr-codes">
                        <h6>Sample QR Codes (Click to Test Scan):</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card border">
                                    <div class="card-body text-center p-3">
                                        <div class="qr-sample" onclick="testScan('guru', 'Ahmad Roni')">
                                            <div class="bg-light p-3 rounded mb-2">
                                                <i class="fas fa-qrcode fa-2x"></i>
                                            </div>
                                            <small><strong>👨‍🏫 Ahmad Roni, S.Pd</strong><br>Guru Matematika</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border">
                                    <div class="card-body text-center p-3">
                                        <div class="qr-sample" onclick="testScan('siswa', 'Siti Aisyah')">
                                            <div class="bg-light p-3 rounded mb-2">
                                                <i class="fas fa-qrcode fa-2x"></i>
                                            </div>
                                            <small><strong>👩‍🎓 Siti Aisyah</strong><br>Kelas 5A</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Live Activity Feed -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0">📊 Activity Feed</h5>
                    <p class="text-muted small mb-0">Real-time attendance updates</p>
                </div>
                <div class="card-body p-0">
                    <div class="activity-feed" style="max-height: 400px; overflow-y: auto;">
                        @if(isset($recentAttendance) && $recentAttendance->count() > 0)
                            @foreach($recentAttendance as $record)
                            <div class="activity-item p-3 border-bottom">
                                <div class="d-flex align-items-start">
                                    <div class="status-icon me-3 mt-1">
                                        @if($record->status == 'tepat_waktu')
                                            <div class="bg-success rounded-circle" style="width: 12px; height: 12px;"></div>
                                        @elseif($record->status == 'terlambat')
                                            <div class="bg-warning rounded-circle" style="width: 12px; height: 12px;"></div>
                                        @else
                                            <div class="bg-info rounded-circle" style="width: 12px; height: 12px;"></div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">{{ $record->user_name }}</div>
                                        <div class="text-muted small">
                                            {{ $record->user_type_label }} • 
                                            {{ $record->scan_type_label }} • 
                                            {{ $record->status_label }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ $record->scan_time->format('H:i:s') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="p-4 text-center text-muted">
                                <i class="fas fa-info-circle fa-2x mb-3"></i>
                                <p>Belum ada aktivitas hari ini</p>
                                <button class="btn btn-sm btn-primary" onclick="createDailySession()">
                                    Mulai Session
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- System Features -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0 pb-0">
                    <h6 class="mb-0">🎯 Fitur Sistem</h6>
                </div>
                <div class="card-body">
                    <div class="feature-list">
                        <div class="feature-item mb-3">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                                <div>
                                    <div class="fw-semibold">Personal QR Code</div>
                                    <small class="text-muted">Setiap user memiliki QR unik yang refresh harian</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="feature-item mb-3">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                                <div>
                                    <div class="fw-semibold">Real-time Notification</div>
                                    <small class="text-muted">WhatsApp otomatis ke orangtua saat siswa scan</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="feature-item mb-3">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                                <div>
                                    <div class="fw-semibold">Multi-Gate Support</div>
                                    <small class="text-muted">Bisa setup di beberapa gerbang sekaligus</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="feature-item mb-3">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                                <div>
                                    <div class="fw-semibold">Offline Mode</div>
                                    <small class="text-muted">Tetap berfungsi meski internet putus</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                                <div>
                                    <div class="fw-semibold">Advanced Analytics</div>
                                    <small class="text-muted">Laporan mendalam & trend analysis</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Implementation Guide -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📋 Panduan Implementasi</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center mb-3">
                                <div class="bg-primary text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <span class="h4 mb-0">1</span>
                                </div>
                                <h6>Setup Hardware</h6>
                                <p class="text-muted small">Install tablet & scanner di gerbang utama</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center mb-3">
                                <div class="bg-success text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <span class="h4 mb-0">2</span>
                                </div>
                                <h6>Generate QR Personal</h6>
                                <p class="text-muted small">Buat QR Code untuk semua guru & siswa</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center mb-3">
                                <div class="bg-warning text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <span class="h4 mb-0">3</span>
                                </div>
                                <h6>Setup Notification</h6>
                                <p class="text-muted small">Konfigurasi WhatsApp gateway untuk orangtua</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center mb-3">
                                <div class="bg-info text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <span class="h4 mb-0">4</span>
                                </div>
                                <h6>Training & Go Live</h6>
                                <p class="text-muted small">Sosialisasi sistem & mulai operasional</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scan Result Modal -->
<div class="modal fade" id="scanResultModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="scanResultTitle">Hasil Scan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" id="scanResultBody">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.icon-shape {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.scanner-interface {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
}

.scanner-area {
    position: relative;
    overflow: hidden;
}

.scanner-line {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent 0%, #007bff 50%, transparent 100%);
    animation: scanAnimation 2s ease-in-out infinite;
}

@keyframes scanAnimation {
    0% { transform: translateY(0); }
    50% { transform: translateY(196px); }
    100% { transform: translateY(0); }
}

.qr-sample {
    cursor: pointer;
    transition: all 0.3s ease;
}

.qr-sample:hover {
    transform: scale(1.05);
}

.activity-feed {
    background: #f8f9fa;
}

.activity-item:hover {
    background: rgba(0,123,255,0.05);
}

.feature-item {
    transition: all 0.3s ease;
}

.feature-item:hover {
    transform: translateX(5px);
}

.status-indicator {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}
</style>
@endpush

@push('scripts')
<script>
const lembagaId = {{ $lembaga->id }};

// Update current time
function updateTime() {
    const now = new Date();
    const timeStr = now.toTimeString().split(' ')[0];
    document.getElementById('currentTime').textContent = timeStr;
}

setInterval(updateTime, 1000);

// Create daily session
function createDailySession() {
    if (confirm('Buat session absensi untuk hari ini?')) {
        fetch(`/lembaga/${lembagaId}/gate-attendance/create-daily-session`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`✅ ${data.message}\n${data.sessions_created} session berhasil dibuat!`);
                location.reload();
            } else {
                alert(`❌ ${data.message}`);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat membuat session');
        });
    }
}

// Test QR scan
function testScan(userType, userName) {
    // Show scanning animation
    document.getElementById('scanLine').style.display = 'block';
    document.getElementById('scannerContent').innerHTML = `
        <div class="spinner-border text-primary mb-2" role="status"></div>
        <p class="mb-0">Scanning...</p>
    `;

    // Processing scan delay
    setTimeout(() => {
        // Hide animation
        document.getElementById('scanLine').style.display = 'none';
        
        // Determine status (some may be late)
        const currentTime = new Date();
        const isLate = Math.random() < 0.3; // 30% chance of being late
        const status = isLate ? 'terlambat' : 'tepat_waktu';
        
        // Show result
        showScanResult(userType, userName, status);
        
        // Reset scanner
        setTimeout(() => {
            document.getElementById('scannerContent').innerHTML = `
                <i class="fas fa-qrcode fa-3x text-muted mb-2"></i>
                <p class="mb-0">Scan QR Code Personal Anda</p>
            `;
        }, 1000);
        
        // Update stats (live)
        updateStats(userType, status);
        
    }, 2000);
}

// Show scan result modal
function showScanResult(userType, userName, status) {
    const modal = new bootstrap.Modal(document.getElementById('scanResultModal'));
    
    const statusConfig = {
        'tepat_waktu': {
            icon: '✅',
            title: 'BERHASIL',
            color: 'success',
            message: 'Tepat waktu!'
        },
        'terlambat': {
            icon: '⚠️', 
            title: 'TERLAMBAT',
            color: 'warning',
            message: 'Jangan terlambat lagi!'
        }
    };
    
    const config = statusConfig[status];
    const currentTime = new Date().toTimeString().split(' ')[0];
    
    const userIcon = userType === 'guru' ? '👨‍🏫' : '👩‍🎓';
    const userRole = userType === 'guru' ? 'Guru' : 'Siswa';
    
    document.getElementById('scanResultTitle').textContent = `${config.icon} ${config.title}`;
    document.getElementById('scanResultBody').innerHTML = `
        <div class="text-center">
            <div class="mb-3">
                <h4 class="text-${config.color}">${userIcon} ${userName}</h4>
                <p class="text-muted">${userRole}</p>
            </div>
            
            <div class="mb-3">
                <div class="fw-bold">⏰ MASUK: ${currentTime}</div>
                <div class="text-${config.color}">📍 STATUS: ${status.toUpperCase().replace('_', ' ')}</div>
            </div>
            
            <div class="alert alert-${config.color} border-0">
                <strong>Selamat pagi, ${userName}!</strong><br>
                ${config.message}
            </div>
            
            <button type="button" class="btn btn-${config.color}" data-bs-dismiss="modal">
                <i class="fas fa-check"></i> OK
            </button>
        </div>
    `;
    
    modal.show();
}

// Update statistics
function updateStats(userType, status) {
    if (userType === 'guru') {
        const current = parseInt(document.getElementById('hadirGuru').textContent);
        document.getElementById('hadirGuru').textContent = current + 1;
    } else {
        const current = parseInt(document.getElementById('hadirSiswa').textContent);
        document.getElementById('hadirSiswa').textContent = current + 1;
    }
    
    if (status === 'terlambat') {
        const current = parseInt(document.getElementById('terlambat').textContent);
        document.getElementById('terlambat').textContent = current + 1;
    }
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    console.log('Gate Scanner Live initialized');
    updateTime();
});
</script>
@endpush
