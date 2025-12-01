@extends('layouts.app_sneat_lembaga')

@section('title', 'Gate Attendance - ' . $lembaga->nama)

@section('page-style')
<style>
    .session-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.1);
    }
    .session-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .stats-overview {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
    }
    .status-badge {
        font-size: 0.75rem;
        padding: 4px 8px;
    }
    .attendance-item {
        border-left: 3px solid transparent;
        transition: all 0.2s ease;
    }
    .attendance-item:hover {
        background-color: #f8f9fa;
        border-left-color: #007bff;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Gate Attendance System</h4>
            <p class="text-muted mb-0">Kelola session absensi gerbang {{ $lembaga->nama }}</p>
        </div>
        <div>
            <a href="{{ route('lembaga.gate-attendance.dashboard', $lembaga) }}" class="btn btn-primary me-2">
                <i class="bx bx-tachometer me-1"></i> Dashboard Live
            </a>
            <a href="{{ route('lembaga.gate-attendance.demo', $lembaga) }}" class="btn btn-success">
                <i class="bx bx-play me-1"></i> Scanner Live
            </a>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="card border-0 mb-4">
        <div class="card-body stats-overview p-4">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="mb-2">
                        <i class="bx bx-calendar-check" style="font-size: 2.5rem;"></i>
                    </div>
                    <h3 class="mb-1">{{ $sessions->count() }}</h3>
                    <small class="opacity-90">Session Hari Ini</small>
                </div>
                <div class="col-md-3">
                    <div class="mb-2">
                        <i class="bx bx-user-check" style="font-size: 2.5rem;"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['total_attendance'] ?? 0 }}</h3>
                    <small class="opacity-90">Total Kehadiran</small>
                </div>
                <div class="col-md-3">
                    <div class="mb-2">
                        <i class="bx bx-user-plus" style="font-size: 2.5rem;"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['guru_attendance'] ?? 0 }}</h3>
                    <small class="opacity-90">Guru Hadir</small>
                </div>
                <div class="col-md-3">
                    <div class="mb-2">
                        <i class="bx bx-user" style="font-size: 2.5rem;"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['siswa_attendance'] ?? 0 }}</h3>
                    <small class="opacity-90">Siswa Hadir</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Sessions List -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bx bx-list-ul me-2"></i>Session Hari Ini</h5>
                        <button class="btn btn-primary btn-sm" onclick="createDailySession()">
                            <i class="bx bx-plus me-1"></i> Buat Session Harian
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($sessions && $sessions->count() > 0)
                        <div class="row">
                            @foreach($sessions as $session)
                            <div class="col-md-6 mb-3">
                                <div class="session-card p-3 rounded border">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-1">{{ ucfirst(str_replace('_', ' ', $session->session_type)) }}</h6>
                                            <small class="text-muted">
                                                {{ $session->jam_mulai->format('H:i') }} - {{ $session->jam_selesai->format('H:i') }}
                                            </small>
                                        </div>
                                        <span class="status-badge badge bg-{{ $session->status == 'aktif' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($session->status) }}
                                        </span>
                                    </div>
                                    
                                    @if($session->batas_terlambat)
                                    <div class="mb-2">
                                        <small class="text-warning">
                                            <i class="bx bx-time me-1"></i>
                                            Batas terlambat: {{ $session->batas_terlambat->format('H:i') }}
                                        </small>
                                    </div>
                                    @endif
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="badge bg-primary">{{ $session->attendanceRecords->count() }} scan</span>
                                        </div>
                                        <div>
                                            <button class="btn btn-sm btn-outline-primary" 
                                                onclick="viewSessionDetails({{ $session->id }})">
                                                <i class="bx bx-eye me-1"></i> Detail
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bx bx-calendar-x" style="font-size: 4rem;"></i>
                            <h5 class="mt-3">Belum Ada Session Hari Ini</h5>
                            <p class="mb-4">Buat session harian untuk memulai sistem absensi gerbang</p>
                            <button class="btn btn-primary" onclick="createDailySession()">
                                <i class="bx bx-plus me-2"></i> Buat Session Sekarang
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="bx bx-history me-2"></i>Aktivitas Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    <div style="max-height: 400px; overflow-y: auto;">
                        @if($recentAttendance && $recentAttendance->count() > 0)
                            @foreach($recentAttendance as $record)
                            <div class="attendance-item p-3 border-bottom">
                                <div class="d-flex align-items-start">
                                    <div class="me-3 mt-1">
                                        @if($record->status == 'tepat_waktu')
                                            <div class="bg-success rounded-circle" style="width: 10px; height: 10px;"></div>
                                        @elseif($record->status == 'terlambat')
                                            <div class="bg-warning rounded-circle" style="width: 10px; height: 10px;"></div>
                                        @else
                                            <div class="bg-info rounded-circle" style="width: 10px; height: 10px;"></div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">{{ $record->user_name }}</div>
                                        <div class="text-muted small">
                                            {{ ucfirst($record->user_type) }} • 
                                            {{ ucfirst(str_replace('_', ' ', $record->session->session_type)) }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ $record->scan_time->format('H:i:s') }} • 
                                            <span class="text-{{ $record->status == 'tepat_waktu' ? 'success' : ($record->status == 'terlambat' ? 'warning' : 'info') }}">
                                                {{ ucfirst(str_replace('_', ' ', $record->status)) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="p-4 text-center text-muted">
                                <i class="bx bx-info-circle" style="font-size: 3rem;"></i>
                                <p class="mt-2 mb-0">Belum ada aktivitas hari ini</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0"><i class="bx bx-zap me-2"></i>Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary btn-sm" onclick="generatePersonalQR()">
                            <i class="bx bx-qr me-2"></i> Generate QR Personal
                        </button>
                        <button class="btn btn-outline-success btn-sm" onclick="openScanner()">
                            <i class="bx bx-scan me-2"></i> Buka Scanner
                        </button>
                        <button class="btn btn-outline-info btn-sm" onclick="exportReport()">
                            <i class="bx bx-download me-2"></i> Export Laporan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Session Details Modal -->
<div class="modal fade" id="sessionDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Session</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="sessionDetailContent">
                <!-- Content will be loaded via AJAX -->
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
// Create daily session
function createDailySession() {
    if (confirm('Buat session harian untuk hari ini? Ini akan membuat 4 session (masuk/pulang guru dan siswa).')) {
        fetch('{{ route('lembaga.gate-attendance.create-daily-session', $lembaga) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Session harian berhasil dibuat!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat membuat session');
        });
    }
}

// View session details
function viewSessionDetails(sessionId) {
    // TODO: Load session details via AJAX
    alert('Detail session akan segera tersedia!');
}

// Generate Personal QR
function generatePersonalQR() {
    alert('Fitur Generate Personal QR akan segera tersedia!');
    // TODO: Open QR generation modal
}

// Open scanner
function openScanner() {
    window.open('{{ route('lembaga.gate-attendance.demo', $lembaga) }}', '_blank');
}

// Export report
function exportReport() {
    alert('Fitur export laporan akan segera tersedia!');
}
</script>
@endsection
