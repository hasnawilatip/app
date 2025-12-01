@extends('layouts.app_sneat_superadmin')

@section('title', 'Error Monitoring Dashboard')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Error Monitoring Dashboard</h5>
                            <p class="mb-4">
                                Monitor dan analisis error yang terjadi dalam aplikasi.
                                Data error dalam <strong>{{ $days }} hari</strong> terakhir.
                            </p>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.errors.index', ['days' => 1]) }}" 
                                   class="btn btn-sm {{ $days == 1 ? 'btn-primary' : 'btn-outline-primary' }}">1 Hari</a>
                                <a href="{{ route('admin.errors.index', ['days' => 7]) }}" 
                                   class="btn btn-sm {{ $days == 7 ? 'btn-primary' : 'btn-outline-primary' }}">7 Hari</a>
                                <a href="{{ route('admin.errors.index', ['days' => 30]) }}" 
                                   class="btn btn-sm {{ $days == 30 ? 'btn-primary' : 'btn-outline-primary' }}">30 Hari</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}"
                                 height="140" alt="View Badge User"
                                 data-app-dark-img="illustrations/man-with-laptop-dark.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-error-circle text-danger" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Errors</span>
                    <h3 class="card-title mb-2">{{ number_format($stats['total_errors']) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-list-ul text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Unique Errors</span>
                    <h3 class="card-title mb-2">{{ number_format($stats['unique_errors']) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-error text-danger" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Critical Errors</span>
                    <h3 class="card-title mb-2">{{ number_format($stats['critical_errors']) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-trending-up text-info" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Error Rate</span>
                    <h3 class="card-title mb-2">
                        {{ $stats['total_errors'] > 0 ? number_format($stats['total_errors'] / $days, 1) : '0' }}/day
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Errors -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title m-0">Recent Errors</h5>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" 
                                data-bs-toggle="dropdown" aria-expanded="false">
                            Actions
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('admin.errors.export', ['days' => $days]) }}">
                                <i class="bx bx-download me-2"></i>Export CSV
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#cleanupModal">
                                <i class="bx bx-trash me-2"></i>Cleanup Old Logs
                            </a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    @if($recentErrors->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th>Level</th>
                                        <th>Message</th>
                                        <th>User</th>
                                        <th>Time</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentErrors as $error)
                                    <tr>
                                        <td>
                                            <span class="badge bg-label-danger">{{ ucfirst($error->level) }}</span>
                                        </td>
                                        <td>
                                            <small>{{ Str::limit($error->message, 50) }}</small><br>
                                            <small class="text-muted">{{ basename($error->file) }}:{{ $error->line }}</small>
                                        </td>
                                        <td>
                                            @if($error->user)
                                                <small>{{ $error->user->nama ?? $error->user->email }}</small>
                                            @else
                                                <small class="text-muted">Guest</small>
                                            @endif
                                        </td>
                                        <td>
                                            <small>{{ $error->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.errors.show', $error) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bx bx-show"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bx bx-check-circle text-success" style="font-size: 3rem;"></i>
                            <h6 class="mt-2">No Errors Found</h6>
                            <p class="text-muted">Tidak ada error dalam {{ $days }} hari terakhir!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Top Error Types -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title m-0">Top Error Types</h5>
                </div>
                <div class="card-body">
                    @if($topErrors->count() > 0)
                        @foreach($topErrors as $error)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="mb-0">{{ ucfirst($error->level) }}</h6>
                                <small class="text-muted">{{ ucwords(str_replace('_', ' ', $error->level)) }} Level</small>
                            </div>
                            <span class="badge bg-label-danger">{{ $error->count }}</span>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center">No error data available</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Error Trend Chart -->
    @if(count($stats['error_trend']) > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title m-0">Error Trend</h5>
                </div>
                <div class="card-body">
                    <canvas id="errorTrendChart" width="400" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Cleanup Modal -->
<div class="modal fade" id="cleanupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cleanup Old Error Logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.errors.cleanup') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="days" class="form-label">Hapus log error yang lebih dari:</label>
                        <select name="days" id="days" class="form-select" required>
                            <option value="30">30 hari</option>
                            <option value="60">60 hari</option>
                            <option value="90">90 hari</option>
                            <option value="180">180 hari</option>
                            <option value="365">1 tahun</option>
                        </select>
                    </div>
                    <div class="alert alert-warning">
                        <i class="bx bx-error-circle me-2"></i>
                        <strong>Peringatan:</strong> Data yang dihapus tidak dapat dikembalikan.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus Log</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

@push('scripts')
@if(count($stats['error_trend']) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('errorTrendChart').getContext('2d');
    const errorTrend = @json($stats['error_trend']);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: Object.keys(errorTrend),
            datasets: [{
                label: 'Errors per Day',
                data: Object.values(errorTrend),
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endif
@endpush
@endsection
