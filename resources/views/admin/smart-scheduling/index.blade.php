@extends('layouts.app_sneat_superadmin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="fw-bold mb-2">🤖 Smart Scheduling AI</h4>
                            <p class="text-muted mb-0">Optimasi jadwal otomatis menggunakan algoritma machine learning</p>
                        </div>
                        <div>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generateScheduleModal">
                                <i class="bx bx-plus"></i> Generate Jadwal AI
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="card-info">
                            <p class="card-text">Total Guru</p>
                            <div class="d-flex align-items-end mb-2">
                                <h4 class="card-title mb-0 me-2">{{ $stats['total_teachers'] }}</h4>
                                <small class="text-success">Aktif</small>
                            </div>
                        </div>
                        <div class="card-icon">
                            <span class="badge bg-label-primary rounded p-2">
                                <i class="bx bx-user bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="card-info">
                            <p class="card-text">Total Kelas</p>
                            <div class="d-flex align-items-end mb-2">
                                <h4 class="card-title mb-0 me-2">{{ $stats['total_classes'] }}</h4>
                                <small class="text-info">Aktif</small>
                            </div>
                        </div>
                        <div class="card-icon">
                            <span class="badge bg-label-info rounded p-2">
                                <i class="bx bx-building bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="card-info">
                            <p class="card-text">Mata Pelajaran</p>
                            <div class="d-flex align-items-end mb-2">
                                <h4 class="card-title mb-0 me-2">{{ $stats['total_subjects'] }}</h4>
                                <small class="text-warning">Total</small>
                            </div>
                        </div>
                        <div class="card-icon">
                            <span class="badge bg-label-warning rounded p-2">
                                <i class="bx bx-book bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="card-info">
                            <p class="card-text">Ruangan</p>
                            <div class="d-flex align-items-end mb-2">
                                <h4 class="card-title mb-0 me-2">{{ $stats['total_rooms'] }}</h4>
                                <small class="text-success">Tersedia</small>
                            </div>
                        </div>
                        <div class="card-icon">
                            <span class="badge bg-label-success rounded p-2">
                                <i class="bx bx-door-open bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Tools Row -->
    <div class="row mb-4">
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">🧠 AI Scheduling Tools</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="flex-shrink-0 me-3">
                                    <span class="badge bg-primary rounded-circle p-2">
                                        <i class="bx bx-cog bx-sm"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Generate Optimal Schedule</h6>
                                    <small class="text-muted">Buat jadwal optimal menggunakan algoritma genetik</small>
                                </div>
                                <button class="btn btn-sm btn-outline-primary" onclick="openGenerateModal()">
                                    <i class="bx bx-play"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="flex-shrink-0 me-3">
                                    <span class="badge bg-info rounded-circle p-2">
                                        <i class="bx bx-analyse bx-sm"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Analyze Current Schedule</h6>
                                    <small class="text-muted">Analisis konflik dan optimasi jadwal saat ini</small>
                                </div>
                                <button class="btn btn-sm btn-outline-info" onclick="analyzeCurrentSchedule()">
                                    <i class="bx bx-search"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="flex-shrink-0 me-3">
                                    <span class="badge bg-warning rounded-circle p-2">
                                        <i class="bx bx-bulb bx-sm"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Optimization Suggestions</h6>
                                    <small class="text-muted">Dapatkan saran optimasi dari AI</small>
                                </div>
                                <button class="btn btn-sm btn-outline-warning" onclick="getOptimizationSuggestions()">
                                    <i class="bx bx-lightbulb"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="flex-shrink-0 me-3">
                                    <span class="badge bg-success rounded-circle p-2">
                                        <i class="bx bx-export bx-sm"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Export Schedule</h6>
                                    <small class="text-muted">Export jadwal dalam berbagai format</small>
                                </div>
                                <button class="btn btn-sm btn-outline-success" onclick="exportSchedule()">
                                    <i class="bx bx-download"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">⚡ Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" onclick="openGenerateModal()">
                            <i class="bx bx-plus me-1"></i> Generate New Schedule
                        </button>
                        <button class="btn btn-outline-secondary" onclick="viewCurrentSchedule()">
                            <i class="bx bx-calendar me-1"></i> View Current Schedule
                        </button>
                        <button class="btn btn-outline-info" onclick="teacherWorkloadAnalysis()">
                            <i class="bx bx-user-check me-1"></i> Teacher Workload
                        </button>
                        <button class="btn btn-outline-warning" onclick="roomUtilizationAnalysis()">
                            <i class="bx bx-building me-1"></i> Room Utilization
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Teacher Workload Chart -->
    <div class="row mb-4">
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">📊 Teacher Workload Analysis</h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="refreshWorkloadChart()">
                        <i class="bx bx-refresh"></i> Refresh
                    </button>
                </div>
                <div class="card-body">
                    <canvas id="teacherWorkloadChart" height="300"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">🎯 AI Insights</h5>
                </div>
                <div class="card-body">
                    <div id="aiInsights">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-success rounded-circle p-1 me-2">
                                <i class="bx bx-check bx-xs"></i>
                            </span>
                            <small>Algoritma genetik siap digunakan</small>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-info rounded-circle p-1 me-2">
                                <i class="bx bx-info-circle bx-xs"></i>
                            </span>
                            <small>{{ $stats['total_teachers'] }} guru tersedia untuk penjadwalan</small>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-warning rounded-circle p-1 me-2">
                                <i class="bx bx-time bx-xs"></i>
                            </span>
                            <small>Estimasi waktu generasi: 2-5 menit</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Schedules -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">📅 Recent Schedule Activities</h5>
                    <small class="text-muted">Last 10 entries</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th>Guru</th>
                                    <th>Kelas</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Hari</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_schedules as $schedule)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-xs me-2">
                                                <span class="avatar-initial rounded-circle bg-label-primary">
                                                    {{ substr($schedule->guru->nama ?? 'N/A', 0, 1) }}
                                                </span>
                                            </div>
                                            <span>{{ $schedule->guru->nama ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $schedule->kelas->nama ?? 'N/A' }}</td>
                                    <td>{{ $schedule->mataPelajaran->nama ?? 'N/A' }}</td>
                                    <td>{{ $schedule->hari }}</td>
                                    <td>{{ $schedule->waktu ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-label-success">Active</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada jadwal. Gunakan AI untuk generate jadwal optimal.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Generate Schedule Modal -->
<div class="modal fade" id="generateScheduleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">🤖 Generate Optimal Schedule with AI</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="generateScheduleForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Semester</label>
                            <select class="form-select" name="semester" required>
                                <option value="">Pilih Semester</option>
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Ajaran</label>
                            <input type="number" class="form-control" name="tahun_ajaran" 
                                   value="{{ date('Y') }}" min="2020" max="2030" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Algorithm</label>
                            <select class="form-select" name="algorithm" required>
                                <option value="genetic">Genetic Algorithm (Recommended)</option>
                                <option value="simulated_annealing">Simulated Annealing</option>
                                <option value="constraint_satisfaction">Constraint Satisfaction</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Optimization Level</label>
                            <select class="form-select" name="optimization_level" required>
                                <option value="medium">Medium (Recommended)</option>
                                <option value="low">Low (Fast)</option>
                                <option value="high">High (Most Accurate)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Days per Week</label>
                            <select class="form-select" name="days_per_week">
                                <option value="5">5 Days (Mon-Fri)</option>
                                <option value="6" selected>6 Days (Mon-Sat)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Periods per Day</label>
                            <select class="form-select" name="periods_per_day">
                                <option value="6">6 Periods</option>
                                <option value="7">7 Periods</option>
                                <option value="8" selected>8 Periods</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bx bx-info-circle me-2"></i>
                        <strong>Note:</strong> AI akan mengoptimalkan jadwal berdasarkan:
                        <ul class="mb-0 mt-2">
                            <li>Keseimbangan beban kerja guru</li>
                            <li>Efisiensi penggunaan ruangan</li>
                            <li>Preferensi waktu mata pelajaran</li>
                            <li>Minimisasi konflik jadwal</li>
                        </ul>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="generateAISchedule()">
                    <i class="bx bx-cog bx-spin" id="generateLoading" style="display: none;"></i>
                    <i class="bx bx-rocket" id="generateIcon"></i>
                    Generate with AI
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Results Modal -->
<div class="modal fade" id="resultsModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">🎯 AI Generation Results</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="resultsContent">
                <!-- Dynamic content will be loaded here -->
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
// Teacher Workload Chart
let workloadChart;

document.addEventListener('DOMContentLoaded', function() {
    initializeWorkloadChart();
});

function initializeWorkloadChart() {
    const ctx = document.getElementById('teacherWorkloadChart').getContext('2d');
    
    const workloadData = @json($teacher_workload);
    
    workloadChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: workloadData.map(item => item.name),
            datasets: [{
                label: 'Teaching Hours',
                data: workloadData.map(item => item.total_hours),
                backgroundColor: 'rgba(105, 108, 255, 0.8)',
                borderColor: 'rgba(105, 108, 255, 1)',
                borderWidth: 1
            }, {
                label: 'Utilization Rate (%)',
                data: workloadData.map(item => item.utilization_rate),
                backgroundColor: 'rgba(3, 195, 236, 0.8)',
                borderColor: 'rgba(3, 195, 236, 1)',
                borderWidth: 1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Teaching Hours'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Utilization Rate (%)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: 'Teacher Workload Distribution'
                },
                legend: {
                    display: true
                }
            }
        }
    });
}

function openGenerateModal() {
    $('#generateScheduleModal').modal('show');
}

function generateAISchedule() {
    const form = document.getElementById('generateScheduleForm');
    const formData = new FormData(form);
    
    // Show loading
    document.getElementById('generateLoading').style.display = 'inline-block';
    document.getElementById('generateIcon').style.display = 'none';
    
    // Convert FormData to object
    const data = {};
    formData.forEach((value, key) => {
        data[key] = value;
    });
    
    fetch('/admin/smart-scheduling/generate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        // Hide loading
        document.getElementById('generateLoading').style.display = 'none';
        document.getElementById('generateIcon').style.display = 'inline-block';
        
        if (result.success) {
            $('#generateScheduleModal').modal('hide');
            showResults(result.data);
            
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: result.message,
                timer: 3000
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: result.message
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        
        // Hide loading
        document.getElementById('generateLoading').style.display = 'none';
        document.getElementById('generateIcon').style.display = 'inline-block';
        
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan saat generate jadwal'
        });
    });
}

function showResults(data) {
    const content = `
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header">
                        <h6 class="card-title mb-0">Quality Metrics</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <h4 class="text-primary">${data.quality_metrics.optimization_score}%</h4>
                                <small>Optimization Score</small>
                            </div>
                            <div class="col-6">
                                <h4 class="text-success">${data.quality_metrics.completion_rate.toFixed(1)}%</h4>
                                <small>Completion Rate</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header">
                        <h6 class="card-title mb-0">Generation Info</h6>
                    </div>
                    <div class="card-body">
                        <small class="d-block">Algorithm: ${data.generation_info.algorithm_used}</small>
                        <small class="d-block">Execution Time: ${data.generation_info.execution_time}s</small>
                        <small class="d-block">Level: ${data.generation_info.optimization_level}</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="alert alert-success">
            <strong>Schedule Generated Successfully!</strong><br>
            Total assignments: ${data.quality_metrics.total_assignments}<br>
            Conflicts: ${data.quality_metrics.conflict_count}
        </div>
        
        <div class="d-flex gap-2 justify-content-end">
            <button class="btn btn-info" onclick="previewSchedule('${data.schedule_id}')">
                <i class="bx bx-show"></i> Preview
            </button>
            <button class="btn btn-success" onclick="applySchedule('${data.schedule_id}')">
                <i class="bx bx-check"></i> Apply Schedule
            </button>
        </div>
    `;
    
    document.getElementById('resultsContent').innerHTML = content;
    $('#resultsModal').modal('show');
}

function analyzeCurrentSchedule() {
    Swal.fire({
        title: 'Analyze Current Schedule',
        text: 'Pilih semester dan tahun ajaran untuk analisis',
        input: 'select',
        inputOptions: {
            'Ganjil_2024': 'Ganjil 2024',
            'Genap_2024': 'Genap 2024'
        },
        showCancelButton: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Implement analysis logic
            console.log('Analyzing schedule for:', result.value);
        }
    });
}

function getOptimizationSuggestions() {
    fetch('/admin/smart-scheduling/optimization-suggestions')
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            Swal.fire({
                icon: 'info',
                title: 'AI Optimization Suggestions',
                html: '<div class="text-start">' + 
                      '<p><strong>Teacher Optimization:</strong><br>' + result.data.teacher_optimization.message + '</p>' +
                      '<p><strong>Time Optimization:</strong><br>' + result.data.time_optimization.message + '</p>' +
                      '<p><strong>Workload Optimization:</strong><br>' + result.data.workload_optimization.message + '</p>' +
                      '</div>',
                width: 600
            });
        }
    });
}

function exportSchedule() {
    Swal.fire({
        title: 'Export Schedule',
        text: 'Pilih format export',
        input: 'select',
        inputOptions: {
            'pdf': 'PDF',
            'excel': 'Excel',
            'csv': 'CSV'
        },
        showCancelButton: true
    }).then((result) => {
        if (result.isConfirmed) {
            console.log('Exporting as:', result.value);
        }
    });
}

function refreshWorkloadChart() {
    // Implement chart refresh
    console.log('Refreshing workload chart...');
}

function viewCurrentSchedule() {
    window.location.href = '/admin/jadwal';
}

function teacherWorkloadAnalysis() {
    // Implement teacher workload detailed analysis
    console.log('Opening teacher workload analysis...');
}

function roomUtilizationAnalysis() {
    // Implement room utilization analysis
    console.log('Opening room utilization analysis...');
}

function previewSchedule(scheduleId) {
    console.log('Previewing schedule:', scheduleId);
}

function applySchedule(scheduleId) {
    Swal.fire({
        title: 'Apply AI Schedule?',
        text: 'Jadwal AI akan diterapkan ke database. Proses ini tidak dapat dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Terapkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Apply schedule logic
            console.log('Applying schedule:', scheduleId);
        }
    });
}
</script>
@endpush
