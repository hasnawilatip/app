@extends('layouts.app_sneat_superadmin')

@section('title', 'Predictive Analytics Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-chart-line text-primary"></i>
                        Predictive Analytics Dashboard
                    </h1>
                    <p class="text-muted">Analisis prediktif untuk manajemen risiko siswa</p>
                </div>
                <div>
                    <button type="button" class="btn btn-outline-primary" onclick="refreshAnalytics()">
                        <i class="fas fa-sync-alt"></i> Refresh Data
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Siswa
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $analytics['total_students'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Academic Risk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Risiko Akademik Tinggi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $analytics['academic_risk']['high_risk'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Risk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Risiko Pembayaran Tinggi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $analytics['payment_risk']['high_risk'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-credit-card fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Risk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Risiko Kehadiran Tinggi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $analytics['attendance_risk']['high_risk'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Charts -->
    <div class="row mb-4">
        <!-- Academic Risk Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Distribusi Risiko Akademik</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="academicRiskChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-2">
                            <i class="fas fa-circle text-danger"></i> Tinggi
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-warning"></i> Sedang
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-success"></i> Rendah
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-info"></i> Excellent
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Risk Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Distribusi Risiko Pembayaran</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="paymentRiskChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-2">
                            <i class="fas fa-circle text-danger"></i> Tinggi
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-warning"></i> Sedang
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-success"></i> Rendah
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Risk Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Distribusi Risiko Kehadiran</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="attendanceRiskChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-2">
                            <i class="fas fa-circle text-danger"></i> Tinggi
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-warning"></i> Sedang
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-success"></i> Rendah
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Risk Analysis Tools -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-search"></i>
                        Analisis Risiko Siswa
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="studentSearch" class="form-label">Cari Siswa</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="studentSearch" 
                                       placeholder="Masukkan nama atau NISN siswa...">
                                <button class="btn btn-primary" type="button" onclick="searchStudent()">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="riskTypeFilter" class="form-label">Tipe Risiko</label>
                            <select class="form-control" id="riskTypeFilter">
                                <option value="">Semua Tipe</option>
                                <option value="academic">Akademik</option>
                                <option value="payment">Pembayaran</option>
                                <option value="attendance">Kehadiran</option>
                                <option value="overall">Keseluruhan</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="riskLevelFilter" class="form-label">Level Risiko</label>
                            <select class="form-control" id="riskLevelFilter">
                                <option value="">Semua Level</option>
                                <option value="high">Tinggi</option>
                                <option value="medium">Sedang</option>
                                <option value="low">Rendah</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div>
                                <button type="button" class="btn btn-success btn-block" onclick="generateAtRiskReport()">
                                    <i class="fas fa-file-export"></i> Laporan
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Student Risk Analysis Results -->
                    <div id="riskAnalysisResults" class="mt-4" style="display: none;">
                        <h6 class="font-weight-bold mb-3">Hasil Analisis Risiko</h6>
                        <div id="riskAnalysisContent"></div>
                    </div>

                    <!-- Students At Risk Report -->
                    <div id="atRiskReport" class="mt-4" style="display: none;">
                        <h6 class="font-weight-bold mb-3">Siswa Berisiko</h6>
                        <div id="atRiskContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt"></i>
                        Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <button type="button" class="btn btn-danger btn-block" onclick="getHighRiskStudents()">
                                <i class="fas fa-exclamation-triangle"></i>
                                <br>Siswa Risiko Tinggi
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button type="button" class="btn btn-warning btn-block" onclick="getPaymentRiskStudents()">
                                <i class="fas fa-credit-card"></i>
                                <br>Risiko Pembayaran
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button type="button" class="btn btn-info btn-block" onclick="getAttendanceRiskStudents()">
                                <i class="fas fa-calendar-times"></i>
                                <br>Risiko Kehadiran
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button type="button" class="btn btn-success btn-block" onclick="exportAnalyticsReport()">
                                <i class="fas fa-download"></i>
                                <br>Export Laporan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <p class="mt-2">Menganalisis data...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart.js configurations
const chartColors = {
    danger: '#e74a3b',
    warning: '#f6c23e',
    success: '#1cc88a',
    info: '#36b9cc',
    primary: '#4e73df'
};

// Academic Risk Chart
const academicRiskData = @json($analytics['academic_risk'] ?? []);
const academicRiskChart = new Chart(document.getElementById('academicRiskChart'), {
    type: 'doughnut',
    data: {
        labels: ['Tinggi', 'Sedang', 'Rendah', 'Excellent'],
        datasets: [{
            data: [
                academicRiskData.high_risk || 0,
                academicRiskData.medium_risk || 0,
                academicRiskData.low_risk || 0,
                academicRiskData.excellent || 0
            ],
            backgroundColor: [chartColors.danger, chartColors.warning, chartColors.success, chartColors.info]
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Payment Risk Chart
const paymentRiskData = @json($analytics['payment_risk'] ?? []);
const paymentRiskChart = new Chart(document.getElementById('paymentRiskChart'), {
    type: 'doughnut',
    data: {
        labels: ['Tinggi', 'Sedang', 'Rendah'],
        datasets: [{
            data: [
                paymentRiskData.high_risk || 0,
                paymentRiskData.medium_risk || 0,
                paymentRiskData.low_risk || 0
            ],
            backgroundColor: [chartColors.danger, chartColors.warning, chartColors.success]
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Attendance Risk Chart
const attendanceRiskData = @json($analytics['attendance_risk'] ?? []);
const attendanceRiskChart = new Chart(document.getElementById('attendanceRiskChart'), {
    type: 'doughnut',
    data: {
        labels: ['Tinggi', 'Sedang', 'Rendah'],
        datasets: [{
            data: [
                attendanceRiskData.high_risk || 0,
                attendanceRiskData.medium_risk || 0,
                attendanceRiskData.low_risk || 0
            ],
            backgroundColor: [chartColors.danger, chartColors.warning, chartColors.success]
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Functions
function refreshAnalytics() {
    showLoading();
    location.reload();
}

function searchStudent() {
    const searchTerm = document.getElementById('studentSearch').value.trim();
    if (searchTerm.length < 3) {
        Swal.fire('Error', 'Masukkan minimal 3 karakter untuk pencarian', 'error');
        return;
    }
    
    showLoading();
    
    // Here you would typically search for students and then analyze risk
    // For now, we'll simulate with a timeout
    setTimeout(() => {
        hideLoading();
        // Display mock results
        displayStudentRiskAnalysis({
            siswa: {
                nama: 'John Doe',
                nisn: '1234567890',
                kelas: 'X IPA 1',
                lembaga: 'MA Contoh'
            },
            academic_analysis: {
                prediction: 'at_risk',
                confidence: 75,
                trend: 'declining',
                current_average: 65.5,
                recommendation: ['Perlu perhatian khusus', 'Lakukan konseling akademik']
            },
            payment_analysis: {
                risk_level: 'medium',
                confidence: 80,
                late_payment_rate: 25.0,
                recommendation: ['Kirim pengingat lebih awal', 'Monitor pembayaran']
            },
            attendance_analysis: {
                risk_level: 'low',
                attendance_rate: 92.5,
                pattern: 'regular',
                recommendation: ['Pertahankan kehadiran baik']
            },
            overall_risk: {
                level: 'medium',
                score: 2.1
            }
        });
    }, 1500);
}

function generateAtRiskReport() {
    const riskType = document.getElementById('riskTypeFilter').value;
    const riskLevel = document.getElementById('riskLevelFilter').value;
    
    showLoading();
    
    fetch('/admin/analytics/students-at-risk', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            risk_type: riskType,
            risk_level: riskLevel,
            limit: 50
        })
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            displayAtRiskReport(data.data);
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading();
        console.error('Error:', error);
        Swal.fire('Error', 'Terjadi kesalahan saat mengambil data', 'error');
    });
}

function displayStudentRiskAnalysis(data) {
    const resultsDiv = document.getElementById('riskAnalysisResults');
    const contentDiv = document.getElementById('riskAnalysisContent');
    
    let html = `
        <div class="card border-left-primary">
            <div class="card-body">
                <h6 class="font-weight-bold">${data.siswa.nama} (${data.siswa.nisn})</h6>
                <p class="text-muted">${data.siswa.kelas} - ${data.siswa.lembaga}</p>
                
                <div class="row">
                    <div class="col-md-4">
                        <h6>📚 Akademik</h6>
                        <span class="badge badge-${getRiskBadgeClass(data.academic_analysis.prediction)}">${getRiskLabel(data.academic_analysis.prediction)}</span>
                        <p class="small mt-1">Rata-rata: ${data.academic_analysis.current_average}</p>
                        <p class="small">Confidence: ${data.academic_analysis.confidence}%</p>
                    </div>
                    <div class="col-md-4">
                        <h6>💰 Pembayaran</h6>
                        <span class="badge badge-${getRiskBadgeClass(data.payment_analysis.risk_level)}">${getRiskLabel(data.payment_analysis.risk_level)}</span>
                        <p class="small mt-1">Keterlambatan: ${data.payment_analysis.late_payment_rate}%</p>
                        <p class="small">Confidence: ${data.payment_analysis.confidence}%</p>
                    </div>
                    <div class="col-md-4">
                        <h6>📅 Kehadiran</h6>
                        <span class="badge badge-${getRiskBadgeClass(data.attendance_analysis.risk_level)}">${getRiskLabel(data.attendance_analysis.risk_level)}</span>
                        <p class="small mt-1">Tingkat kehadiran: ${data.attendance_analysis.attendance_rate}%</p>
                    </div>
                </div>
                
                <div class="mt-3">
                    <h6>🎯 Overall Risk: <span class="badge badge-${getRiskBadgeClass(data.overall_risk.level)}">${getRiskLabel(data.overall_risk.level)}</span></h6>
                    <p class="small">Risk Score: ${data.overall_risk.score}/3.0</p>
                </div>
            </div>
        </div>
    `;
    
    contentDiv.innerHTML = html;
    resultsDiv.style.display = 'block';
}

function displayAtRiskReport(data) {
    const reportDiv = document.getElementById('atRiskReport');
    const contentDiv = document.getElementById('atRiskContent');
    
    let html = `
        <div class="mb-3">
            <p><strong>Total siswa dianalisis:</strong> ${data.total_analyzed}</p>
            <p><strong>Siswa berisiko:</strong> ${data.at_risk_count}</p>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NISN</th>
                        <th>Kelas</th>
                        <th>Risk Score</th>
                        <th>Akademik</th>
                        <th>Pembayaran</th>
                        <th>Kehadiran</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    data.students.forEach(student => {
        html += `
            <tr>
                <td>${student.siswa.nama}</td>
                <td>${student.siswa.nisn}</td>
                <td>${student.siswa.kelas}</td>
                <td>
                    <span class="badge badge-${getRiskBadgeClass(student.risk_analysis.overall.level)}">
                        ${student.risk_analysis.overall.score}
                    </span>
                </td>
                <td><span class="badge badge-${getRiskBadgeClass(student.risk_analysis.academic.prediction)}">${getRiskLabel(student.risk_analysis.academic.prediction)}</span></td>
                <td><span class="badge badge-${getRiskBadgeClass(student.risk_analysis.payment.risk_level)}">${getRiskLabel(student.risk_analysis.payment.risk_level)}</span></td>
                <td><span class="badge badge-${getRiskBadgeClass(student.risk_analysis.attendance.risk_level)}">${getRiskLabel(student.risk_analysis.attendance.risk_level)}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="viewStudentDetail(${student.siswa.id})">
                        <i class="fas fa-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    html += `
                </tbody>
            </table>
        </div>
    `;
    
    contentDiv.innerHTML = html;
    reportDiv.style.display = 'block';
}

function getRiskBadgeClass(level) {
    const classes = {
        'high': 'danger',
        'medium': 'warning',
        'low': 'success',
        'excellent': 'info',
        'good': 'success',
        'average': 'warning',
        'at_risk': 'danger'
    };
    return classes[level] || 'secondary';
}

function getRiskLabel(level) {
    const labels = {
        'high': 'Tinggi',
        'medium': 'Sedang',
        'low': 'Rendah',
        'excellent': 'Excellent',
        'good': 'Baik',
        'average': 'Rata-rata',
        'at_risk': 'Berisiko'
    };
    return labels[level] || level;
}

function getHighRiskStudents() {
    document.getElementById('riskLevelFilter').value = 'high';
    generateAtRiskReport();
}

function getPaymentRiskStudents() {
    document.getElementById('riskTypeFilter').value = 'payment';
    document.getElementById('riskLevelFilter').value = 'high';
    generateAtRiskReport();
}

function getAttendanceRiskStudents() {
    document.getElementById('riskTypeFilter').value = 'attendance';
    document.getElementById('riskLevelFilter').value = 'high';
    generateAtRiskReport();
}

function exportAnalyticsReport() {
    Swal.fire({
        title: 'Export Laporan',
        text: 'Pilih format export:',
        showCancelButton: true,
        confirmButtonText: 'PDF',
        cancelButtonText: 'Excel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('/admin/analytics/export?format=pdf', '_blank');
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            window.open('/admin/analytics/export?format=excel', '_blank');
        }
    });
}

function viewStudentDetail(studentId) {
    window.open(`/admin/siswa/${studentId}`, '_blank');
}

function showLoading() {
    $('#loadingModal').modal('show');
}

function hideLoading() {
    $('#loadingModal').modal('hide');
}
</script>
@endpush

@push('styles')
<style>
.card-body .btn-block {
    padding: 15px;
    height: auto;
}

.chart-pie {
    position: relative;
    height: 15rem;
}

.badge {
    font-size: 0.8em;
}

.table th {
    border-top: none;
    font-weight: 600;
}

.small {
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df!important;
}

.border-left-danger {
    border-left: 0.25rem solid #e74a3b!important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e!important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc!important;
}
</style>
@endpush
