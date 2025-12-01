@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Rapor - ' . $lembaga->nama)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">
                        <i class="bx bx-file-blank text-primary"></i>
                        Detail Rapor
                    </h5>
                    <small class="text-muted">{{ $lembaga->nama }}</small>
                </div>
                <div class="btn-group">
                    <a href="{{ route('lembaga.records.rapor.edit', [$lembaga->id, 1]) }}" class="btn btn-primary">
                        <i class="bx bx-edit"></i>
                        Edit
                    </a>
                    <a href="{{ route('lembaga.records.rapor.index', $lembaga->id) }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back"></i>
                        Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Rapor Information -->
                        <div class="mb-4">
                            <h6 class="mb-3">Informasi Rapor</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-medium">Tahun Ajaran:</td>
                                            <td>2024/2025</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Semester:</td>
                                            <td>Ganjil</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Kelas:</td>
                                            <td>VII A</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-medium">Template:</td>
                                            <td>Template Standar</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Format:</td>
                                            <td>PDF</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Status:</td>
                                            <td><span class="badge bg-success">Generated</span></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Statistics -->
                        <div class="mb-4">
                            <h6 class="mb-3">Statistik Rapor</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body text-center">
                                            <h4 class="mb-1">25</h4>
                                            <small>Total Siswa</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-success text-white">
                                        <div class="card-body text-center">
                                            <h4 class="mb-1">22</h4>
                                            <small>Lulus</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-warning text-white">
                                        <div class="card-body text-center">
                                            <h4 class="mb-1">3</h4>
                                            <small>Remedial</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-info text-white">
                                        <div class="card-body text-center">
                                            <h4 class="mb-1">78.5</h4>
                                            <small>Rata-rata</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Content -->
                        <div class="mb-4">
                            <h6 class="mb-3">Preview Rapor</h6>
                            <div class="border rounded p-3" style="background-color: #f8f9fa;">
                                <div class="text-center">
                                    <h6 class="mb-3">RAPOR SISWA</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Mata Pelajaran</th>
                                                    <th>KKM</th>
                                                    <th>Nilai</th>
                                                    <th>Grade</th>
                                                    <th>Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Matematika</td>
                                                    <td>75</td>
                                                    <td>85</td>
                                                    <td>B</td>
                                                    <td>Baik</td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>Bahasa Indonesia</td>
                                                    <td>75</td>
                                                    <td>80</td>
                                                    <td>B</td>
                                                    <td>Baik</td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>IPA</td>
                                                    <td>75</td>
                                                    <td>78</td>
                                                    <td>B</td>
                                                    <td>Baik</td>
                                                </tr>
                                                <tr class="table-info">
                                                    <td colspan="3" class="text-center fw-bold">Rata-rata</td>
                                                    <td class="fw-bold">81</td>
                                                    <td class="fw-bold">B</td>
                                                    <td class="fw-bold">Baik</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Action Panel -->
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Actions</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button class="btn btn-primary">
                                        <i class="bx bx-download me-1"></i>
                                        Download PDF
                                    </button>
                                    <button class="btn btn-success">
                                        <i class="bx bx-file me-1"></i>
                                        Download Excel
                                    </button>
                                    <button class="btn btn-info">
                                        <i class="bx bx-printer me-1"></i>
                                        Print Rapor
                                    </button>
                                    <button class="btn btn-warning">
                                        <i class="bx bx-share me-1"></i>
                                        Share Rapor
                                    </button>
                                    <hr>
                                    <button class="btn btn-outline-danger">
                                        <i class="bx bx-trash me-1"></i>
                                        Hapus Rapor
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Log Activity -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h6 class="mb-0">Log Activity</h6>
                            </div>
                            <div class="card-body">
                                <div class="timeline">
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-primary"></div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Rapor Generated</h6>
                                            <p class="timeline-text">Rapor berhasil dibuat</p>
                                            <small class="text-muted">2 jam yang lalu</small>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-info"></div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Data Validated</h6>
                                            <p class="timeline-text">Data nilai divalidasi</p>
                                            <small class="text-muted">3 jam yang lalu</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline-item {
    position: relative;
    margin-bottom: 1.5rem;
}

.timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0.25rem;
    width: 0.75rem;
    height: 0.75rem;
    border-radius: 50%;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: -1.625rem;
    top: 1rem;
    width: 1px;
    height: calc(100% + 0.5rem);
    background-color: #ddd;
}

.timeline-item:last-child::before {
    display: none;
}

.timeline-title {
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.timeline-text {
    font-size: 0.75rem;
    margin-bottom: 0.25rem;
    color: #6c757d;
}
</style>
@endpush
