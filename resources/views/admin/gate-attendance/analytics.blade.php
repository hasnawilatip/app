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
                                <i class="bx bx-bar-chart me-2"></i>Global Gate Attendance Analytics
                            </h4>
                            <p class="text-muted mb-0">Comprehensive analytics across all institutions</p>
                        </div>
                        <div>
                            <button class="btn btn-outline-primary btn-sm me-2" onclick="refreshAnalytics()">
                                <i class="bx bx-refresh"></i> Refresh
                            </button>
                            <div class="badge bg-primary">
                                <i class="bx bx-time"></i> Last updated: {{ now()->format('H:i:s') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Trends Chart -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-line-chart me-2"></i>Daily Trends (Last 30 Days)
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($dailyTrends) && $dailyTrends->count() > 0)
                        <canvas id="dailyTrendsChart" height="100"></canvas>
                    @else
                        <div class="text-center py-5">
                            <i class="bx bx-line-chart display-4 text-muted mb-3"></i>
                            <h6 class="text-muted">No daily trend data available</h6>
                            <p class="text-muted small">Data will appear once gate attendance activities are recorded.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Hourly Usage and Institution Comparison -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-time-five me-2"></i>Hourly Usage Pattern (Today)
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($hourlyUsage) && $hourlyUsage->count() > 0)
                        <canvas id="hourlyUsageChart" height="200"></canvas>
                    @else
                        <div class="text-center py-4">
                            <i class="bx bx-time display-4 text-muted mb-3"></i>
                            <h6 class="text-muted">No hourly data today</h6>
                            <p class="text-muted small">Usage patterns will appear throughout the day.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-trophy me-2"></i>Institution Comparison (30 Days)
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($lembagaComparison) && $lembagaComparison->count() > 0)
                        <canvas id="lembagaComparisonChart" height="200"></canvas>
                    @else
                        <div class="text-center py-4">
                            <i class="bx bx-building display-4 text-muted mb-3"></i>
                            <h6 class="text-muted">No comparison data</h6>
                            <p class="text-muted small">Institution performance will be compared here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Statistics Table -->
    @if(isset($lembagaComparison) && $lembagaComparison->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-table me-2"></i>Detailed Institution Performance
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Institution</th>
                                        <th>Total Scans (30 days)</th>
                                        <th>Active Days</th>
                                        <th>Daily Average</th>
                                        <th>Activity Level</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lembagaComparison as $lembaga)
                                        @php
                                            $dailyAverage = $lembaga->active_days > 0 ? round($lembaga->total_scans / $lembaga->active_days, 1) : 0;
                                            $activityLevel = $lembaga->active_days >= 20 ? 'High' : ($lembaga->active_days >= 10 ? 'Medium' : 'Low');
                                            $statusClass = $activityLevel == 'High' ? 'success' : ($activityLevel == 'Medium' ? 'warning' : 'danger');
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-xs me-3">
                                                        <div class="avatar-initial bg-{{ $statusClass }} rounded">
                                                            <i class="bx bx-building"></i>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ Str::limit($lembaga->lembaga_name, 30) }}</h6>
                                                        <small class="text-muted">Institution</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-semibold">{{ $lembaga->total_scans }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $lembaga->active_days }}/30 days</span>
                                            </td>
                                            <td>
                                                <span class="text-primary fw-semibold">{{ $dailyAverage }} scans/day</span>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-{{ $statusClass }}" 
                                                         style="width: {{ ($lembaga->active_days / 30) * 100 }}%;">
                                                        {{ $activityLevel }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($lembaga->active_days >= 20)
                                                    <span class="badge bg-success">🟢 Excellent</span>
                                                @elseif($lembaga->active_days >= 10)
                                                    <span class="badge bg-warning">🟡 Good</span>
                                                @else
                                                    <span class="badge bg-danger">🔴 Needs Attention</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Daily Trends Chart
    @if(isset($dailyTrends) && $dailyTrends->count() > 0)
        const dailyTrendsCtx = document.getElementById('dailyTrendsChart').getContext('2d');
        const dailyTrendsChart = new Chart(dailyTrendsCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($dailyTrends->pluck('date')->map(function($date) { return date('M d', strtotime($date)); })) !!},
                datasets: [{
                    label: 'Total Scans',
                    data: {!! json_encode($dailyTrends->pluck('total_scans')) !!},
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Unique Users',
                    data: {!! json_encode($dailyTrends->pluck('unique_users')) !!},
                    borderColor: 'rgb(255, 99, 132)',
                    backgroundColor: 'rgba(255, 99, 132, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Daily Attendance Trends'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    @endif

    // Hourly Usage Chart
    @if(isset($hourlyUsage) && $hourlyUsage->count() > 0)
        const hourlyUsageCtx = document.getElementById('hourlyUsageChart').getContext('2d');
        const hourlyUsageChart = new Chart(hourlyUsageCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($hourlyUsage->pluck('hour')->map(function($hour) { return $hour . ':00'; })) !!},
                datasets: [{
                    label: 'Scans',
                    data: {!! json_encode($hourlyUsage->pluck('scans')) !!},
                    backgroundColor: 'rgba(54, 162, 235, 0.8)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    @endif

    // Institution Comparison Chart
    @if(isset($lembagaComparison) && $lembagaComparison->count() > 0)
        const lembagaComparisonCtx = document.getElementById('lembagaComparisonChart').getContext('2d');
        const lembagaComparisonChart = new Chart(lembagaComparisonCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($lembagaComparison->pluck('lembaga_name')->map(function($name) { return Str::limit($name, 20); })) !!},
                datasets: [{
                    data: {!! json_encode($lembagaComparison->pluck('total_scans')) !!},
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 205, 86, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(153, 102, 255, 0.8)',
                        'rgba(255, 159, 64, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    @endif

    function refreshAnalytics() {
        Swal.fire({
            title: 'Refreshing Analytics...',
            text: 'Updating charts with latest data',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
                setTimeout(() => {
                    location.reload();
                }, 1500);
            }
        });
    }
</script>
@endsection
