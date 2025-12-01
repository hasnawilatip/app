@extends('layouts.app_sneat_lembaga')

@section('title', 'Dashboard Absensi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-3"><i class="fas fa-calendar-check text-primary"></i> Dashboard Absensi</h1>
            <p class="text-muted">Kelola sistem absensi dengan QR Code dan notifikasi otomatis</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('lembaga.absensi.sessions.create', $lembaga) }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Session Baru
            </a>
        </div>
    </div>

    <!-- Statistik Hari Ini -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistikHariIni['total_sessions'] }}</h4>
                            <small>Total Session</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-plus fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistikHariIni['sessions_aktif'] }}</h4>
                            <small>Session Aktif</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-play-circle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistikKehadiran['total_records'] }}</h4>
                            <small>Total Absensi</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-check fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistikKehadiran['hadir'] + $statistikKehadiran['terlambat'] }}</h4>
                            <small>Siswa Hadir</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Kehadiran Hari Ini -->
    @if($statistikKehadiran['total_records'] > 0)
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Statistik Kehadiran Hari Ini</h5>
                </div>
                <div class="card-body">
                    <canvas id="attendanceChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Detail Kehadiran</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center mb-3">
                            <div class="text-success">
                                <i class="fas fa-check-circle fa-2x"></i>
                                <h4 class="mt-2">{{ $statistikKehadiran['hadir'] }}</h4>
                                <small>Hadir</small>
                            </div>
                        </div>
                        <div class="col-6 text-center mb-3">
                            <div class="text-warning">
                                <i class="fas fa-clock fa-2x"></i>
                                <h4 class="mt-2">{{ $statistikKehadiran['terlambat'] }}</h4>
                                <small>Terlambat</small>
                            </div>
                        </div>
                        <div class="col-6 text-center mb-3">
                            <div class="text-info">
                                <i class="fas fa-user-injured fa-2x"></i>
                                <h4 class="mt-2">{{ $statistikKehadiran['sakit'] }}</h4>
                                <small>Sakit</small>
                            </div>
                        </div>
                        <div class="col-6 text-center mb-3">
                            <div class="text-secondary">
                                <i class="fas fa-user-times fa-2x"></i>
                                <h4 class="mt-2">{{ $statistikKehadiran['izin'] }}</h4>
                                <small>Izin</small>
                            </div>
                        </div>
                        <div class="col-12 text-center">
                            <div class="text-danger">
                                <i class="fas fa-user-slash fa-2x"></i>
                                <h4 class="mt-2">{{ $statistikKehadiran['alpha'] }}</h4>
                                <small>Alpha</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Session Aktif yang Bisa di-Scan -->
    @if($sessionsAktif->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-qrcode text-primary"></i> Session QR Code Aktif
                    </h5>
                    <span class="badge bg-success">{{ $sessionsAktif->count() }} session tersedia</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($sessionsAktif as $session)
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="card border border-primary">
                                <div class="card-body text-center">
                                    <h6 class="card-title">{{ $session->kelas->nama_kelas }}</h6>
                                    <p class="text-muted small mb-2">{{ $session->mata_pelajaran }}</p>
                                    <p class="text-primary mb-3">
                                        <i class="fas fa-clock"></i> {{ $session->jam_mulai }} - {{ $session->jam_selesai }}
                                    </p>
                                    <button class="btn btn-primary btn-sm" onclick="generateQrCode({{ $session->id }})">
                                        <i class="fas fa-qrcode"></i> Generate QR Code
                                    </button>
                                    <a href="{{ route('lembaga.absensi.sessions.show', [$lembaga, $session]) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Session Hari Ini -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-day text-primary"></i> Session Hari Ini
                    </h5>
                    <div>
                        <a href="{{ route('lembaga.absensi.sessions.index', $lembaga) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-list"></i> Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($sessionsHariIni->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Kelas</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Guru</th>
                                    <th>Jam</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sessionsHariIni as $session)
                                @php
                                    $stats = $session->getStatistik();
                                    $progress = $stats['total_siswa'] > 0 ? round(($stats['total_absen'] / $stats['total_siswa']) * 100) : 0;
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $session->kelas->nama_kelas }}</strong>
                                    </td>
                                    <td>{{ $session->mata_pelajaran }}</td>
                                    <td>{{ $session->guru->name }}</td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $session->jam_mulai }} - {{ $session->jam_selesai }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($session->status === 'aktif')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif($session->status === 'selesai')
                                            <span class="badge bg-secondary">Selesai</span>
                                        @else
                                            <span class="badge bg-danger">Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%">
                                                {{ $stats['total_absen'] }}/{{ $stats['total_siswa'] }}
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ $progress }}% absen</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('lembaga.absensi.sessions.show', [$lembaga, $session]) }}" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($session->canScan())
                                            <button class="btn btn-outline-success btn-sm" 
                                                    onclick="generateQrCode({{ $session->id }})">
                                                <i class="fas fa-qrcode"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada session hari ini</h5>
                        <p class="text-muted">Buat session absensi baru untuk memulai</p>
                        <a href="{{ route('lembaga.absensi.sessions.create', $lembaga) }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Buat Session
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">QR Code Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="qrCodeContainer">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <div id="sessionInfo" class="mt-3" style="display: none;">
                    <!-- Session info will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="printQrCode()">
                    <i class="fas fa-print"></i> Print
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@push('scripts')
<script>
// Set lembaga ID for JavaScript
const lembagaId = {{ $lembaga->id }};

// Chart untuk statistik kehadiran
@if($statistikKehadiran['total_records'] > 0)
const ctx = document.getElementById('attendanceChart').getContext('2d');
const attendanceChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Hadir', 'Terlambat', 'Sakit', 'Izin', 'Alpha'],
        datasets: [{
            data: [
                {{ $statistikKehadiran['hadir'] }},
                {{ $statistikKehadiran['terlambat'] }},
                {{ $statistikKehadiran['sakit'] }},
                {{ $statistikKehadiran['izin'] }},
                {{ $statistikKehadiran['alpha'] }}
            ],
            backgroundColor: [
                '#28a745',
                '#ffc107',
                '#17a2b8',
                '#6c757d',
                '#dc3545'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
@endif

// Generate QR Code
function generateQrCode(sessionId) {
    const modal = new bootstrap.Modal(document.getElementById('qrModal'));
    const qrContainer = document.getElementById('qrCodeContainer');
    const sessionInfo = document.getElementById('sessionInfo');
    
    // Reset modal content
    qrContainer.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
    sessionInfo.style.display = 'none';
    
    modal.show();
    
    // Generate QR Code
    fetch(`/lembaga/${lembagaId}/absensi/sessions/${sessionId}/qr-code`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.qr_code) {
            qrContainer.innerHTML = data.qr_code;
            
            // Show session info
            const info = data.session_info;
            sessionInfo.innerHTML = `
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">${info.kelas} - ${info.mata_pelajaran}</h6>
                        <p class="card-text">
                            <small class="text-muted">
                                ${info.tanggal} | ${info.jam}
                            </small>
                        </p>
                    </div>
                </div>
            `;
            sessionInfo.style.display = 'block';
        } else {
            qrContainer.innerHTML = '<div class="alert alert-danger">Gagal generate QR Code</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        qrContainer.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan</div>';
    });
}

// Print QR Code
function printQrCode() {
    const qrContent = document.getElementById('qrCodeContainer').innerHTML;
    const sessionContent = document.getElementById('sessionInfo').innerHTML;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>QR Code Absensi</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 20px; }
                .qr-container { margin: 20px 0; }
                .session-info { margin-top: 20px; }
            </style>
        </head>
        <body>
            <h2>QR Code Absensi</h2>
            <div class="qr-container">${qrContent}</div>
            <div class="session-info">${sessionContent}</div>
            <p><small>Scan QR Code ini untuk melakukan absensi</small></p>
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.print();
}

// Auto refresh setiap 30 detik untuk update statistik
setInterval(function() {
    location.reload();
}, 30000);
</script>
@endpush
