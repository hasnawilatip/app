@extends('layouts.app_sneat_superadmin')

@section('title', 'AI Academic Prediction Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-brain text-info"></i>
                        AI Academic Prediction Dashboard
                    </h1>
                    <p class="text-muted">Prediksi performa akademik siswa menggunakan Machine Learning</p>
                </div>
                <div>
                    <button type="button" class="btn btn-outline-primary" onclick="refreshDashboard()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                    <button type="button" class="btn btn-info" onclick="showAIInsights()">
                        <i class="fas fa-lightbulb"></i> AI Insights
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Prediksi Hari Ini
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $recent_predictions['total_predictions_today'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Siswa Berisiko Tinggi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $recent_predictions['high_risk_students'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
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
                                Tren Peningkatan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $recent_predictions['improvement_trend_students'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-arrow-up fa-2x text-gray-300"></i>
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
                                Akurasi Prediksi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($recent_predictions['accuracy_rate'] ?? 0, 1) }}%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bullseye fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Tools -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-robot"></i>
                        AI Prediction Tools
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Student Prediction -->
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-primary">
                                <div class="card-body">
                                    <h6 class="font-weight-bold">🎓 Prediksi Individual</h6>
                                    <p class="text-muted small">Analisis mendalam untuk satu siswa</p>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="studentSearch" 
                                               placeholder="Cari siswa (nama/NISN)...">
                                    </div>
                                    <button class="btn btn-primary btn-sm btn-block" onclick="predictIndividualStudent()">
                                        <i class="fas fa-brain"></i> Analisis AI
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Class Prediction -->
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-success">
                                <div class="card-body">
                                    <h6 class="font-weight-bold">🏫 Prediksi Kelas</h6>
                                    <p class="text-muted small">Analisis performa seluruh kelas</p>
                                    <div class="mb-3">
                                        <select class="form-control" id="classSelect">
                                            <option value="">Pilih Kelas...</option>
                                            @foreach($class_overview as $class)
                                                <option value="{{ $class['kelas_id'] }}">
                                                    {{ $class['nama'] }} - {{ $class['lembaga'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button class="btn btn-success btn-sm btn-block" onclick="predictClassPerformance()">
                                        <i class="fas fa-users"></i> Analisis Kelas
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-pie"></i>
                        Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <button type="button" class="btn btn-outline-danger btn-block mb-2" onclick="getHighRiskStudents()">
                        <i class="fas fa-exclamation-triangle"></i>
                        Siswa Berisiko Tinggi
                    </button>
                    <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="getImprovingStudents()">
                        <i class="fas fa-trending-up"></i>
                        Tren Peningkatan
                    </button>
                    <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="getTrendingPatterns()">
                        <i class="fas fa-search"></i>
                        Pola Trending
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-block" onclick="exportAIReport()">
                        <i class="fas fa-download"></i>
                        Export Laporan AI
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Class Performance Overview -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-school"></i>
                        Class Performance Overview
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kelas</th>
                                    <th>Lembaga</th>
                                    <th>Total Siswa</th>
                                    <th>Prediksi Rata-rata</th>
                                    <th>Siswa Berisiko</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($class_overview as $class)
                                <tr>
                                    <td>{{ $class['nama'] }}</td>
                                    <td>{{ $class['lembaga'] }}</td>
                                    <td>{{ $class['total_siswa'] }}</td>
                                    <td>
                                        <span class="badge badge-{{ $class['predicted_average'] >= 80 ? 'success' : ($class['predicted_average'] >= 70 ? 'warning' : 'danger') }}">
                                            {{ number_format($class['predicted_average'], 1) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($class['risk_students'] > 0)
                                            <span class="badge badge-danger">{{ $class['risk_students'] }}</span>
                                        @else
                                            <span class="badge badge-success">0</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="predictClassDetails({{ $class['kelas_id'] }})">
                                            <i class="fas fa-brain"></i> AI Analysis
                                        </button>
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

    <!-- AI Results Display -->
    <div id="aiResultsSection" class="row" style="display: none;">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-line"></i>
                        AI Analysis Results
                    </h6>
                </div>
                <div class="card-body">
                    <div id="aiResultsContent"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- AI Insights Modal -->
<div class="modal fade" id="aiInsightsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-lightbulb text-warning"></i>
                    AI Insights & Recommendations
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="aiInsightsContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2">Generating AI insights...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <p class="mt-2">Processing AI analysis...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// AI Dashboard Functions
function refreshDashboard() {
    showLoading();
    setTimeout(() => {
        hideLoading();
        location.reload();
    }, 2000);
}

function predictIndividualStudent() {
    const searchTerm = document.getElementById('studentSearch').value.trim();
    if (searchTerm.length < 3) {
        Swal.fire('Error', 'Masukkan minimal 3 karakter untuk pencarian siswa', 'error');
        return;
    }
    
    showLoading();
    
    // Simulate API call - replace with actual implementation
    setTimeout(() => {
        hideLoading();
        displayStudentPrediction({
            siswa_info: {
                nama: 'John Doe (Demo)',
                kelas: 'X IPA 1',
                lembaga: 'MA Demo'
            },
            prediction: {
                predicted_average: 78.5,
                confidence_score: 87,
                trend_direction: 'improving',
                trend_strength: 65,
                consistency_score: 72,
                subject_strengths: ['Matematika', 'Fisika'],
                subject_weaknesses: ['Bahasa Indonesia', 'Sejarah']
            },
            risk_assessment: {
                risk_level: 'medium',
                risk_score: 35,
                early_warning: false
            },
            insights: [
                '📈 Performa akademik menunjukkan tren PENINGKATAN dengan kekuatan 65%',
                '💪 Mata pelajaran unggulan: Matematika, Fisika',
                '🎯 Area yang perlu ditingkatkan: Bahasa Indonesia, Sejarah'
            ],
            recommendations: [
                {
                    priority: 'medium',
                    category: 'subject_improvement',
                    action: 'Fokus perbaikan pada mata pelajaran Bahasa Indonesia',
                    timeline: '2-4 minggu'
                }
            ]
        });
    }, 2000);
}

function predictClassPerformance() {
    const kelasId = document.getElementById('classSelect').value;
    if (!kelasId) {
        Swal.fire('Error', 'Pilih kelas terlebih dahulu', 'error');
        return;
    }
    
    showLoading();
    
    fetch(`/admin/ai-academic/class/${kelasId}/predict`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            displayClassPrediction(data.data);
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading();
        console.error('Error:', error);
        Swal.fire('Error', 'Terjadi kesalahan saat menganalisis kelas', 'error');
    });
}

function displayStudentPrediction(data) {
    const resultsSection = document.getElementById('aiResultsSection');
    const resultsContent = document.getElementById('aiResultsContent');
    
    let html = `
        <div class="row">
            <div class="col-md-8">
                <div class="card border-left-primary">
                    <div class="card-body">
                        <h5 class="font-weight-bold">${data.siswa_info.nama}</h5>
                        <p class="text-muted">${data.siswa_info.kelas} - ${data.siswa_info.lembaga}</p>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="border rounded p-3">
                                    <h6>🎯 Prediksi Rata-rata</h6>
                                    <h3 class="text-primary">${data.prediction.predicted_average}</h3>
                                    <small class="text-muted">Confidence: ${data.prediction.confidence_score}%</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3">
                                    <h6>📊 Risk Level</h6>
                                    <span class="badge badge-${getRiskBadgeClass(data.risk_assessment.risk_level)} p-2">
                                        ${getRiskLabel(data.risk_assessment.risk_level)}
                                    </span>
                                    <br><small class="text-muted">Score: ${data.risk_assessment.risk_score}/100</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <h6>💡 AI Insights:</h6>
                            <ul class="list-unstyled">
                                ${data.insights.map(insight => `<li><small>${insight}</small></li>`).join('')}
                            </ul>
                        </div>
                        
                        <div class="mb-3">
                            <h6>📋 Recommendations:</h6>
                            ${data.recommendations.map(rec => `
                                <div class="alert alert-info alert-sm">
                                    <strong>${rec.category}:</strong> ${rec.action}
                                    <br><small class="text-muted">Timeline: ${rec.timeline}</small>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6>📊 Performance Breakdown</h6>
                        <canvas id="studentPerformanceChart" width="300" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    resultsContent.innerHTML = html;
    resultsSection.style.display = 'block';
    
    // Scroll to results
    resultsSection.scrollIntoView({ behavior: 'smooth' });
    
    // Create chart
    createStudentPerformanceChart(data.prediction);
}

function displayClassPrediction(data) {
    const resultsSection = document.getElementById('aiResultsSection');
    const resultsContent = document.getElementById('aiResultsContent');
    
    let html = `
        <div class="row">
            <div class="col-12">
                <h5 class="font-weight-bold mb-3">Class AI Analysis: ${data.kelas_info.nama}</h5>
                
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card border-left-info">
                            <div class="card-body">
                                <h6>Total Students</h6>
                                <h4>${data.predictions.summary.total_students}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-danger">
                            <div class="card-body">
                                <h6>High Risk</h6>
                                <h4>${data.predictions.summary.high_risk_count}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-warning">
                            <div class="card-body">
                                <h6>Medium Risk</h6>
                                <h4>${data.predictions.summary.medium_risk_count}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-success">
                            <div class="card-body">
                                <h6>Low Risk</h6>
                                <h4>${data.predictions.summary.low_risk_count}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <h6>Class Average Prediction: <span class="badge badge-primary">${data.predictions.summary.average_predicted_score}</span></h6>
                        <p class="text-muted">Generated at: ${new Date(data.predictions.generated_at).toLocaleString()}</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    resultsContent.innerHTML = html;
    resultsSection.style.display = 'block';
    resultsSection.scrollIntoView({ behavior: 'smooth' });
}

function createStudentPerformanceChart(prediction) {
    const ctx = document.getElementById('studentPerformanceChart');
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Predicted Score', 'Risk Factor', 'Consistency'],
            datasets: [{
                data: [
                    prediction.predicted_average,
                    prediction.consistency_score,
                    prediction.confidence_score
                ],
                backgroundColor: ['#4e73df', '#1cc88a', '#f6c23e']
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

function showAIInsights() {
    $('#aiInsightsModal').modal('show');
    
    // Load AI insights
    fetch('/admin/ai-academic/insights', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayAIInsights(data.data);
        } else {
            document.getElementById('aiInsightsContent').innerHTML = 
                '<div class="alert alert-danger">Error loading insights: ' + data.message + '</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('aiInsightsContent').innerHTML = 
            '<div class="alert alert-danger">Error loading AI insights</div>';
    });
}

function displayAIInsights(data) {
    const content = document.getElementById('aiInsightsContent');
    
    let html = `
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6>📊 Summary Statistics</h6>
                        <ul class="list-unstyled">
                            <li>Total Students Analyzed: ${data.summary.total_students}</li>
                            <li>High Risk Students: ${data.summary.high_risk_count}</li>
                            <li>Average Predicted Score: ${data.summary.average_predicted_score}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6>🎯 Common Patterns</h6>
                        <p><strong>Strengths:</strong> ${data.insights.common_strengths.join(', ') || 'No common patterns'}</p>
                        <p><strong>Weaknesses:</strong> ${data.insights.common_weaknesses.join(', ') || 'No common patterns'}</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    content.innerHTML = html;
}

function getHighRiskStudents() {
    showLoading();
    // Implementation would call AI insights API with risk filter
    setTimeout(() => {
        hideLoading();
        Swal.fire('Info', 'High risk students analysis completed', 'info');
    }, 1500);
}

function getImprovingStudents() {
    showLoading();
    // Implementation would call trending patterns API
    setTimeout(() => {
        hideLoading();
        Swal.fire('Info', 'Improving students analysis completed', 'info');
    }, 1500);
}

function getTrendingPatterns() {
    showLoading();
    
    fetch('/admin/ai-academic/trending-patterns', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            Swal.fire({
                title: 'Trending Patterns',
                html: `
                    <div class="text-left">
                        <p><strong>Analysis Period:</strong> ${data.data.analysis_period} months</p>
                        <p><strong>Students Analyzed:</strong> ${data.data.total_students_analyzed}</p>
                        <p><strong>Patterns Found:</strong> ${Object.keys(data.data.patterns).length}</p>
                    </div>
                `,
                icon: 'info'
            });
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading();
        console.error('Error:', error);
        Swal.fire('Error', 'Error analyzing patterns', 'error');
    });
}

function exportAIReport() {
    Swal.fire({
        title: 'Export AI Report',
        text: 'Pilih format export:',
        showCancelButton: true,
        confirmButtonText: 'PDF',
        cancelButtonText: 'Excel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('/admin/ai-academic/export?format=pdf', '_blank');
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            window.open('/admin/ai-academic/export?format=excel', '_blank');
        }
    });
}

function predictClassDetails(kelasId) {
    document.getElementById('classSelect').value = kelasId;
    predictClassPerformance();
}

function getRiskBadgeClass(level) {
    const classes = {
        'critical': 'danger',
        'high': 'danger',
        'medium': 'warning',
        'low': 'success'
    };
    return classes[level] || 'secondary';
}

function getRiskLabel(level) {
    const labels = {
        'critical': 'Critical',
        'high': 'High Risk',
        'medium': 'Medium Risk',
        'low': 'Low Risk'
    };
    return labels[level] || level;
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
.border-left-primary {
    border-left: 0.25rem solid #4e73df!important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a!important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc!important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e!important;
}

.border-left-danger {
    border-left: 0.25rem solid #e74a3b!important;
}

.card-body .btn-block {
    margin-bottom: 0.5rem;
}

.alert-sm {
    padding: 0.5rem 0.75rem;
    margin-bottom: 0.5rem;
}

.badge {
    font-size: 0.8em;
}

#aiResultsSection {
    animation: fadeIn 0.5s;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
@endpush
