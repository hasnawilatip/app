@extends('layouts.app_sneat_superadmin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-0">
                                <i class="bx bx-building me-2"></i>Gate Attendance per Lembaga
                            </h4>
                            <p class="text-muted mb-0">Access gate attendance system for each institution</p>
                        </div>
                        <div>
                            <div class="badge bg-info">
                                <i class="bx bx-info-circle"></i> {{ $lembagas->count() }} Institutions
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lembaga Cards -->
    <div class="row">
        @forelse($lembagas as $lembaga)
            <div class="col-lg-6 col-md-6 mb-4">
                <div class="card h-100 card-hover">
                    <div class="card-body">
                        <!-- Header with status -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title mb-1">{{ $lembaga->nama }}</h5>
                                <p class="text-muted small mb-0">{{ $lembaga->alamat ?? 'No address' }}</p>
                            </div>
                            <div>
                                @if($lembaga->gate_attendance_sessions_count > 0)
                                    <span class="badge bg-success">✅ Active Today</span>
                                @else
                                    <span class="badge bg-warning">⏸️ Inactive</span>
                                @endif
                            </div>
                        </div>

                        <!-- Statistics -->
                        <div class="row mb-3">
                            <div class="col-4 text-center">
                                <div class="d-flex flex-column">
                                    <span class="text-primary fw-bold h5 mb-0">{{ $lembaga->total_users }}</span>
                                    <small class="text-muted">Total Users</small>
                                </div>
                            </div>
                            <div class="col-4 text-center border-start">
                                <div class="d-flex flex-column">
                                    <span class="text-success fw-bold h5 mb-0">{{ $lembaga->todays_scans }}</span>
                                    <small class="text-muted">Today's Scans</small>
                                </div>
                            </div>
                            <div class="col-4 text-center border-start">
                                <div class="d-flex flex-column">
                                    <span class="text-info fw-bold h5 mb-0">{{ $lembaga->gate_attendance_sessions_count }}</span>
                                    <small class="text-muted">Active Sessions</small>
                                </div>
                            </div>
                        </div>

                        <!-- User breakdown -->
                        <div class="mb-3">
                            <small class="text-muted">User Breakdown:</small>
                            <div class="d-flex justify-content-between mt-1">
                                <span class="small">Students: {{ $lembaga->siswa_count }}</span>
                                <span class="small">Teachers: {{ $lembaga->guru_count }}</span>
                            </div>
                        </div>

                        <!-- Last Activity -->
                        @if($lembaga->last_activity)
                            <div class="mb-3">
                                <small class="text-muted">Last Activity:</small>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <span class="small">{{ $lembaga->last_activity->created_at->diffForHumans() }}</span>
                                    <span class="badge bg-light text-success">
                                        <i class="bx bx-check-circle"></i>
                                    </span>
                                </div>
                            </div>
                        @else
                            <div class="mb-3">
                                <small class="text-muted">Last Activity:</small>
                                <div class="mt-1">
                                    <span class="small text-muted">No activity recorded</span>
                                </div>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 mt-auto">
                            <a href="{{ route('lembaga.gate-attendance.index', ['lembaga' => $lembaga->id]) }}" 
                               class="btn btn-primary btn-sm flex-grow-1" target="_blank">
                                <i class="bx bx-external-link me-1"></i>Open System
                            </a>
                            
                            <a href="{{ route('lembaga.gate-attendance.demo', ['lembaga' => $lembaga->id]) }}" 
                               class="btn btn-outline-primary btn-sm flex-grow-1" target="_blank">
                                <i class="bx bx-play me-1"></i>Demo
                            </a>

                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" 
                                        data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" 
                                           href="{{ route('lembaga.gate-attendance.dashboard', ['lembaga' => $lembaga->id]) }}" 
                                           target="_blank">
                                            <i class="bx bx-bar-chart me-2"></i>View Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <button class="dropdown-item" onclick="showLembagaStats({{ $lembaga->id }}, '{{ $lembaga->nama }}')">
                                            <i class="bx bx-stats me-2"></i>Quick Stats
                                        </button>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-primary" href="{{ route('admin.lembaga.show', $lembaga->id) }}">
                                            <i class="bx bx-edit me-2"></i>Edit Lembaga
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Progress indicator for activity level -->
                    <div class="card-footer p-0">
                        <div class="progress" style="height: 4px;">
                            @php
                                $activityLevel = $lembaga->todays_scans > 0 ? min(100, ($lembaga->todays_scans / $lembaga->total_users) * 100) : 0;
                            @endphp
                            <div class="progress-bar 
                                @if($activityLevel >= 80) bg-success
                                @elseif($activityLevel >= 40) bg-warning
                                @else bg-danger @endif
                            " style="width: {{ $activityLevel }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bx bx-building display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">No Institutions Found</h5>
                        <p class="text-muted">There are no institutions registered in the system yet.</p>
                        <a href="{{ route('admin.lembaga.create') }}" class="btn btn-primary">
                            <i class="bx bx-plus me-2"></i>Add New Institution
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Summary Statistics -->
    @if($lembagas->count() > 0)
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-stats me-2"></i>Summary Statistics
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <h3 class="text-primary">{{ $lembagas->sum('total_users') }}</h3>
                                <p class="text-muted mb-0">Total Users Across All</p>
                            </div>
                            <div class="col-md-3 text-center">
                                <h3 class="text-success">{{ $lembagas->sum('todays_scans') }}</h3>
                                <p class="text-muted mb-0">Total Scans Today</p>
                            </div>
                            <div class="col-md-3 text-center">
                                <h3 class="text-info">{{ $lembagas->where('gate_attendance_sessions_count', '>', 0)->count() }}</h3>
                                <p class="text-muted mb-0">Active Institutions Today</p>
                            </div>
                            <div class="col-md-3 text-center">
                                <h3 class="text-warning">
                                    @php
                                        $totalUsers = $lembagas->sum('total_users');
                                        $totalScans = $lembagas->sum('todays_scans');
                                        $avgUsage = $totalUsers > 0 ? round(($totalScans / $totalUsers) * 100, 1) : 0;
                                    @endphp
                                    {{ $avgUsage }}%
                                </h3>
                                <p class="text-muted mb-0">Average Usage Rate</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
.card-hover {
    transition: all 0.3s ease;
}

.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.progress {
    border-radius: 0;
}
</style>

<script>
function showLembagaStats(lembagaId, lembagaName) {
    Swal.fire({
        title: `📊 Quick Stats for ${lembagaName}`,
        html: `
            <div class="text-start">
                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="bx bx-info-circle"></i>
                            Loading detailed statistics for this institution...
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <h6>Available Actions:</h6>
                    <div class="d-grid gap-2">
                        <a href="/lembaga/${lembagaId}/gate-attendance" target="_blank" class="btn btn-primary btn-sm">
                            <i class="bx bx-external-link me-1"></i>Open Gate Attendance System
                        </a>
                        <a href="/lembaga/${lembagaId}/gate-attendance/demo" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bx bx-play me-1"></i>View Interactive Demo
                        </a>
                    </div>
                </div>
            </div>
        `,
        icon: 'info',
        width: 500,
        showConfirmButton: false,
        showCloseButton: true
    });
}
</script>
@endsection
