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
                                <i class="bx bx-qr me-2"></i>Global Gate Attendance Overview
                            </h4>
                            <p class="text-muted mb-0">Real-time monitoring across all institutions</p>
                        </div>
                        <div>
                            <div class="badge bg-success">
                                <i class="bx bx-check-circle"></i> System Operational
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <div class="avatar-initial bg-primary rounded">
                                <i class="bx bx-calendar"></i>
                            </div>
                        </div>
                        <div>
                            <span class="fw-semibold d-block mb-1">Active Sessions Today</span>
                            <h3 class="card-title mb-1">{{ $stats['active_sessions'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <div class="avatar-initial bg-success rounded">
                                <i class="bx bx-scan"></i>
                            </div>
                        </div>
                        <div>
                            <span class="fw-semibold d-block mb-1">Total Scans Today</span>
                            <h3 class="card-title mb-1">{{ $stats['total_scans_today'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <div class="avatar-initial bg-info rounded">
                                <i class="bx bx-building"></i>
                            </div>
                        </div>
                        <div>
                            <span class="fw-semibold d-block mb-1">Active Institutions</span>
                            <h3 class="card-title mb-1">{{ $stats['active_lembaga'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <div class="avatar-initial bg-warning rounded">
                                <i class="bx bx-user"></i>
                            </div>
                        </div>
                        <div>
                            <span class="fw-semibold d-block mb-1">Total Registered Users</span>
                            <h3 class="card-title mb-1">{{ $stats['total_users'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Peak Time & Performance Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-time me-2"></i>Peak Time Analysis
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Today's Peak Time</h6>
                            <h4 class="mb-0">{{ $stats['peak_time'] ?? 'No data' }}</h4>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-warning rounded">
                                <i class="bx bx-trending-up"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-trophy me-2"></i>Top Performing Institution
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($lembagaStats) && $lembagaStats->count() > 0)
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">{{ Str::limit($lembagaStats->first()->lembaga_name, 25) }}</h6>
                                <h4 class="mb-0">{{ $lembagaStats->first()->attendance_rate }}% attendance</h4>
                            </div>
                            <div class="avatar">
                                <div class="avatar-initial bg-success rounded">
                                    <i class="bx bx-award"></i>
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-0">No data available</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Institution Performance Ranking -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-bar-chart me-2"></i>Institution Performance Ranking (Today)
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($lembagaStats) && $lembagaStats->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Rank</th>
                                        <th>Institution</th>
                                        <th>Total Scans</th>
                                        <th>Unique Users</th>
                                        <th>Attendance Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lembagaStats as $index => $lembaga)
                                        <tr>
                                            <td>
                                                @if($index == 0)
                                                    <span class="badge bg-warning">🥇 #1</span>
                                                @elseif($index == 1)
                                                    <span class="badge bg-secondary">🥈 #2</span>
                                                @elseif($index == 2)
                                                    <span class="badge bg-success">🥉 #3</span>
                                                @else
                                                    <span class="badge bg-light text-dark">#{{ $index + 1 }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $lembaga->lembaga_name }}</td>
                                            <td>{{ $lembaga->total_scans }}</td>
                                            <td>{{ $lembaga->unique_users }}</td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar 
                                                        @if($lembaga->attendance_rate >= 80) bg-success
                                                        @elseif($lembaga->attendance_rate >= 60) bg-warning
                                                        @else bg-danger @endif
                                                    " role="progressbar" 
                                                    style="width: {{ $lembaga->attendance_rate }}%;">
                                                        {{ $lembaga->attendance_rate }}%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bx bx-info-circle display-4 text-muted mb-3"></i>
                            <h6 class="text-muted">No performance data available today</h6>
                            <p class="text-muted small">Data will appear once institutions start using the gate attendance system.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-history me-2"></i>Recent Activity
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($recentActivity) && $recentActivity->count() > 0)
                        <div class="timeline">
                            @foreach($recentActivity as $activity)
                                <div class="timeline-item">
                                    <div class="timeline-marker"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">
                                            QR Code Scan at {{ $activity->session->lembaga->nama ?? 'Unknown' }}
                                        </h6>
                                        <p class="text-muted small mb-1">
                                            User ID: {{ $activity->personal_qr_code_id }} • 
                                            {{ $activity->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bx bx-time-five display-4 text-muted mb-3"></i>
                            <h6 class="text-muted">No recent activity</h6>
                            <p class="text-muted small">Recent gate attendance activities will appear here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline:before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e0e0e0;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -37px;
    top: 5px;
    width: 10px;
    height: 10px;
    background: #007bff;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #007bff;
}
</style>
@endsection
