@extends('layouts.admin')

@section('title', 'API Gateway Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">API Gateway & Integrations</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">API Gateway</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Total API Calls</p>
                            <h4 class="mb-0">{{ number_format($analytics['total_requests'] ?? 0) }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                <span class="avatar-title">
                                    <i class="bx bx-transfer font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Success Rate</p>
                            <h4 class="mb-0">{{ number_format($analytics['success_rate'] ?? 0, 1) }}%</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-success">
                                <span class="avatar-title">
                                    <i class="bx bx-check-circle font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Avg Response Time</p>
                            <h4 class="mb-0">{{ number_format($analytics['average_response_time'] ?? 0) }}ms</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-info">
                                <span class="avatar-title">
                                    <i class="bx bx-time font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Active Services</p>
                            <h4 class="mb-0">{{ count(array_filter($healthStatus, function($status) { return $status['status'] === 'healthy'; })) }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-warning">
                                <span class="avatar-title">
                                    <i class="bx bx-server font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Service Health Status -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Service Health Status</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-nowrap table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Service</th>
                                    <th>Status</th>
                                    <th>Response Time</th>
                                    <th>Last Check</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($healthStatus as $service => $status)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @switch($service)
                                                @case('whatsapp')
                                                    <i class="bx bxl-whatsapp text-success me-2 font-size-18"></i>
                                                    @break
                                                @case('midtrans')
                                                    <i class="bx bx-credit-card text-primary me-2 font-size-18"></i>
                                                    @break
                                                @case('sendgrid')
                                                    <i class="bx bx-envelope text-info me-2 font-size-18"></i>
                                                    @break
                                                @default
                                                    <i class="bx bx-server text-muted me-2 font-size-18"></i>
                                            @endswitch
                                            <span class="fw-medium">{{ ucfirst(str_replace('_', ' ', $service)) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($status['status'] === 'healthy')
                                            <span class="badge badge-soft-success">Healthy</span>
                                        @elseif($status['status'] === 'unhealthy')
                                            <span class="badge badge-soft-danger">Unhealthy</span>
                                        @else
                                            <span class="badge badge-soft-warning">{{ ucfirst($status['status']) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset($status['response_time']))
                                            <span class="text-muted">{{ $status['response_time'] }}ms</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset($status['last_check']))
                                            <span class="text-muted">{{ \Carbon\Carbon::parse($status['last_check'])->diffForHumans() }}</span>
                                        @else
                                            <span class="text-muted">Never</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                Actions
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="testService('{{ $service }}')">
                                                    <i class="bx bx-test-tube me-2"></i>Test Connection
                                                </a></li>
                                                <li><a class="dropdown-item" href="{{ route('admin.api-gateway.services') }}?service={{ $service }}">
                                                    <i class="bx bx-cog me-2"></i>Configure
                                                </a></li>
                                                <li><a class="dropdown-item" href="{{ route('admin.api-gateway.analytics') }}?service={{ $service }}">
                                                    <i class="bx bx-bar-chart me-2"></i>View Analytics
                                                </a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bx bx-server font-size-24 d-block mb-2"></i>
                                        No services configured yet
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Quick Actions</h4>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.api-gateway.services') }}" class="btn btn-primary">
                            <i class="bx bx-plus-circle me-2"></i>Register New Service
                        </a>
                        <a href="{{ route('admin.api-gateway.whatsapp') }}" class="btn btn-success">
                            <i class="bx bxl-whatsapp me-2"></i>WhatsApp Integration
                        </a>
                        <a href="{{ route('admin.api-gateway.payment') }}" class="btn btn-info">
                            <i class="bx bx-credit-card me-2"></i>Payment Gateways
                        </a>
                        <a href="{{ route('admin.api-gateway.email') }}" class="btn btn-warning">
                            <i class="bx bx-envelope me-2"></i>Email Services
                        </a>
                        <a href="{{ route('admin.api-gateway.webhooks') }}" class="btn btn-secondary">
                            <i class="bx bx-link-external me-2"></i>Webhook Management
                        </a>
                        <a href="{{ route('admin.api-gateway.analytics') }}" class="btn btn-dark">
                            <i class="bx bx-bar-chart me-2"></i>Analytics Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Recent API Activity</h4>
                </div>
                <div class="card-body">
                    <div class="activity-feed">
                        <!-- Activity items will be loaded via AJAX -->
                        <div class="feed-item d-flex">
                            <div class="flex-shrink-0">
                                <i class="bx bx-check-circle text-success"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">WhatsApp message sent</h6>
                                <p class="text-muted mb-0 font-size-12">2 minutes ago</p>
                            </div>
                        </div>
                        <div class="feed-item d-flex">
                            <div class="flex-shrink-0">
                                <i class="bx bx-credit-card text-info"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Payment processed</h6>
                                <p class="text-muted mb-0 font-size-12">5 minutes ago</p>
                            </div>
                        </div>
                        <div class="feed-item d-flex">
                            <div class="flex-shrink-0">
                                <i class="bx bx-envelope text-warning"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Email notification sent</h6>
                                <p class="text-muted mb-0 font-size-12">10 minutes ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- API Performance Chart -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="card-title mb-0">API Performance Overview</h4>
                        <div class="d-flex">
                            <select class="form-select me-2" id="timeRange" style="width: auto;">
                                <option value="24h">Last 24 Hours</option>
                                <option value="7d">Last 7 Days</option>
                                <option value="30d">Last 30 Days</option>
                            </select>
                            <button class="btn btn-sm btn-outline-primary" onclick="refreshChart()">
                                <i class="bx bx-refresh"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="apiPerformanceChart" width="400" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Test Service Modal -->
<div class="modal fade" id="testServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Test Service Connection</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="testResult" class="d-none"></div>
                <div id="testProgress" class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Testing...</span>
                    </div>
                    <p class="mt-2">Testing connection...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="retestService()" id="retestBtn" style="display: none;">
                    Test Again
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let performanceChart;
let currentService = null;

// Initialize page
$(document).ready(function() {
    initializeChart();
    loadRecentActivity();
    
    // Auto-refresh every 30 seconds
    setInterval(function() {
        refreshHealthStatus();
        loadRecentActivity();
    }, 30000);
});

// Initialize performance chart
function initializeChart() {
    const ctx = document.getElementById('apiPerformanceChart').getContext('2d');
    performanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'API Calls',
                data: [],
                borderColor: 'rgb(54, 162, 235)',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                tension: 0.1
            }, {
                label: 'Response Time (ms)',
                data: [],
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.1)',
                tension: 0.1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });
    
    loadChartData();
}

// Load chart data
function loadChartData() {
    const timeRange = $('#timeRange').val();
    
    $.get('/admin/api-gateway/analytics', {
        period: timeRange,
        chart: true
    })
    .done(function(data) {
        performanceChart.data.labels = data.labels || [];
        performanceChart.data.datasets[0].data = data.requests || [];
        performanceChart.data.datasets[1].data = data.response_times || [];
        performanceChart.update();
    })
    .fail(function() {
        console.error('Failed to load chart data');
    });
}

// Refresh chart
function refreshChart() {
    loadChartData();
}

// Test service connection
function testService(service) {
    currentService = service;
    $('#testServiceModal').modal('show');
    $('#testResult').addClass('d-none');
    $('#testProgress').removeClass('d-none');
    $('#retestBtn').hide();
    
    $.post('/admin/api-gateway/test-service', {
        service: service,
        _token: $('meta[name="csrf-token"]').attr('content')
    })
    .done(function(response) {
        $('#testProgress').addClass('d-none');
        $('#testResult').removeClass('d-none');
        
        if (response.success) {
            $('#testResult').html(`
                <div class="alert alert-success">
                    <h6><i class="bx bx-check-circle me-2"></i>Connection Successful</h6>
                    <p class="mb-1">Response Time: ${response.response_time}ms</p>
                    <p class="mb-0">Status: ${response.status}</p>
                </div>
            `);
        } else {
            $('#testResult').html(`
                <div class="alert alert-danger">
                    <h6><i class="bx bx-x-circle me-2"></i>Connection Failed</h6>
                    <p class="mb-0">${response.error}</p>
                </div>
            `);
        }
        
        $('#retestBtn').show();
    })
    .fail(function(xhr) {
        $('#testProgress').addClass('d-none');
        $('#testResult').removeClass('d-none').html(`
            <div class="alert alert-danger">
                <h6><i class="bx bx-x-circle me-2"></i>Test Failed</h6>
                <p class="mb-0">Network error or server unavailable</p>
            </div>
        `);
        $('#retestBtn').show();
    });
}

// Retest service
function retestService() {
    if (currentService) {
        testService(currentService);
    }
}

// Refresh health status
function refreshHealthStatus() {
    $.get('/admin/api-gateway/health')
    .done(function(data) {
        // Update health status indicators
        // Implementation depends on your needs
    });
}

// Load recent activity
function loadRecentActivity() {
    // Implementation to load recent API activity
}

// Handle time range change
$('#timeRange').change(function() {
    loadChartData();
});
</script>
@endsection

@section('styles')
<style>
.mini-stats-wid {
    border: 1px solid #e9ecef;
    border-radius: 0.5rem;
}

.activity-feed .feed-item {
    padding: 0.75rem 0;
    border-bottom: 1px solid #f6f6f6;
}

.activity-feed .feed-item:last-child {
    border-bottom: none;
}

.activity-feed .feed-item i {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #f8f9fa;
}

.table-responsive {
    border-radius: 0.5rem;
}

.badge-soft-success {
    color: #198754;
    background-color: rgba(25, 135, 84, 0.1);
}

.badge-soft-danger {
    color: #dc3545;
    background-color: rgba(220, 53, 69, 0.1);
}

.badge-soft-warning {
    color: #fd7e14;
    background-color: rgba(253, 126, 20, 0.1);
}

#apiPerformanceChart {
    max-height: 350px;
}
</style>
@endsection
