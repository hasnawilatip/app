@extends('layouts.lembaga')

@section('title', 'Dashboard Absensi QR Code')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-qrcode text-primary me-2"></i>Dashboard Absensi QR Code
                </h1>
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
                        <i class="fas fa-plus"></i> Buat Sesi Baru
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('lembaga.qr-attendance.create', ['type' => 'general']) }}">
                            <i class="fas fa-users"></i> Sesi Umum
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('lembaga.qr-attendance.create', ['type' => 'class']) }}">
                            <i class="fas fa-chalkboard-teacher"></i> Sesi Kelas
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('lembaga.qr-attendance.create', ['type' => 'meeting']) }}">
                            <i class="fas fa-handshake"></i> Sesi Rapat
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Sesi Aktif Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayActiveSessions }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Kehadiran Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayAttendance }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Persentase Kehadiran</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $attendancePercentage }}%</div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $attendancePercentage }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Terlambat Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayLateAttendance }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Sessions Today -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-qrcode"></i> Sesi Aktif Hari Ini
                    </h6>
                </div>
                <div class="card-body">
                    @if($activeSessions->count() > 0)
                        <div class="row">
                            @foreach($activeSessions as $session)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card border-left-{{ $session->status === 'aktif' ? 'success' : 'secondary' }} h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0">{{ $session->session_name }}</h6>
                                            <span class="badge badge-{{ $session->status === 'aktif' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($session->status) }}
                                            </span>
                                        </div>
                                        <p class="card-text small text-muted mb-2">
                                            <i class="fas fa-users"></i> {{ ucfirst($session->user_type) }} | 
                                            <i class="fas fa-tag"></i> {{ ucfirst($session->session_type) }}
                                        </p>
                                        <p class="card-text small">
                                            <i class="fas fa-clock"></i> 
                                            {{ \Carbon\Carbon::parse($session->jam_mulai)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($session->jam_selesai)->format('H:i') }}
                                        </p>
                                        @if($session->kelas)
                                        <p class="card-text small">
                                            <i class="fas fa-chalkboard"></i> {{ $session->kelas->nama }}
                                        </p>
                                        @endif
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                {{ $session->attendanceRecords->count() }} hadir
                                            </small>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('lembaga.qr-attendance.show', $session->id) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('lembaga.qr-attendance.qr-display', $session->id) }}" 
                                                   class="btn btn-outline-success btn-sm">
                                                    <i class="fas fa-qrcode"></i>
                                                </a>
                                                @if($session->status === 'aktif')
                                                <button class="btn btn-outline-warning btn-sm" onclick="closeSession({{ $session->id }})">
                                                    <i class="fas fa-stop"></i>
                                                </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-qrcode fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada sesi aktif hari ini</h5>
                            <p class="text-muted">Buat sesi absensi baru untuk memulai</p>
                            <a href="{{ route('lembaga.qr-attendance.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Buat Sesi Baru
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history"></i> Kehadiran Terkini
                    </h6>
                    <a href="{{ route('lembaga.qr-attendance.records') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body">
                    @if($recentAttendance->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Nama</th>
                                        <th>Tipe</th>
                                        <th>Sesi</th>
                                        <th>Status</th>
                                        <th>Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentAttendance as $record)
                                    <tr>
                                        <td class="small">{{ $record->waktu_scan->format('H:i:s') }}</td>
                                        <td>
                                            <strong>{{ $record->user->name }}</strong>
                                            @if($record->user_reference_id)
                                                <br><small class="text-muted">
                                                    @if($record->user_type === 'siswa')
                                                        NIS: {{ $record->siswa->nis ?? '-' }}
                                                    @elseif($record->user_type === 'guru') 
                                                        NIP: {{ $record->guru->nip ?? '-' }}
                                                    @else
                                                        NIP: {{ $record->staf->nip ?? '-' }}
                                                    @endif
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $record->user_type === 'siswa' ? 'info' : ($record->user_type === 'guru' ? 'success' : 'warning') }}">
                                                {{ ucfirst($record->user_type) }}
                                            </span>
                                        </td>
                                        <td>{{ $record->session->session_name }}</td>
                                        <td>
                                            <span class="badge badge-{{ $record->status === 'hadir' ? 'success' : ($record->status === 'terlambat' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($record->status) }}
                                            </span>
                                        </td>
                                        <td class="small text-muted">{{ $record->lokasi ?? '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                            <p class="text-muted">Belum ada data kehadiran terkini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Close Session Modal -->
<div class="modal fade" id="closeSessionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tutup Sesi Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menutup sesi absensi ini?</p>
                <p class="text-warning small">
                    <i class="fas fa-exclamation-triangle"></i>
                    Setelah ditutup, tidak ada lagi yang dapat melakukan absensi pada sesi ini.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning" id="confirmCloseSession">Ya, Tutup Sesi</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let sessionToClose = null;

function closeSession(sessionId) {
    sessionToClose = sessionId;
    const modal = new bootstrap.Modal(document.getElementById('closeSessionModal'));
    modal.show();
}

document.getElementById('confirmCloseSession').addEventListener('click', function() {
    if (sessionToClose) {
        // Show loading
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menutup...';
        this.disabled = true;

        // Send AJAX request to close session
        fetch(`{{ route('lembaga.qr-attendance.close', '') }}/${sessionToClose}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menutup sesi: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan: ' + error.message);
        })
        .finally(() => {
            this.innerHTML = 'Ya, Tutup Sesi';
            this.disabled = false;
            bootstrap.Modal.getInstance(document.getElementById('closeSessionModal')).hide();
        });
    }
});

// Auto refresh every 30 seconds
setInterval(() => {
    // Only refresh if no modal is open
    if (!document.querySelector('.modal.show')) {
        location.reload();
    }
}, 30000);
</script>
@endpush
