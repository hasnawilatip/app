@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Nilai - ' . $lembaga->nama)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">
                        <i class="bx bx-award text-primary"></i>
                        Detail Nilai
                    </h5>
                    <small class="text-muted">{{ $lembaga->nama }}</small>
                </div>
                <div class="btn-group">
                    <a href="{{ route('lembaga.records.nilai.edit', [$lembaga->id, 1]) }}" class="btn btn-primary">
                        <i class="bx bx-edit"></i>
                        Edit
                    </a>
                    <a href="{{ route('lembaga.records.nilai.index', $lembaga->id) }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back"></i>
                        Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">
                <!-- Information Section -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h6 class="mb-3">Informasi Nilai</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-medium">Kelas:</td>
                                        <td>VII A</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Mata Pelajaran:</td>
                                        <td>Matematika</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Semester:</td>
                                        <td>1 (Ganjil)</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-medium">Jenis Nilai:</td>
                                        <td>Ulangan Harian 1</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Tanggal Input:</td>
                                        <td>{{ date('d M Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Status:</td>
                                        <td><span class="badge bg-success">Final</span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Statistics -->
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Statistik Nilai</h6>
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="border-end">
                                            <h5 class="text-primary">78.5</h5>
                                            <small>Rata-rata</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border-end">
                                            <h5 class="text-success">95</h5>
                                            <small>Tertinggi</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <h5 class="text-danger">65</h5>
                                        <small>Terendah</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Students Scores Table -->
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">NIS</th>
                                <th width="30%">Nama Siswa</th>
                                <th width="10%">Nilai</th>
                                <th width="10%">Grade</th>
                                <th width="15%">Status</th>
                                <th width="15%">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>2024001</td>
                                <td>Ahmad Fauzi</td>
                                <td>
                                    <span class="fw-bold text-primary">85</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">B</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">Lulus</span>
                                </td>
                                <td>Baik</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>2024002</td>
                                <td>Siti Nurhaliza</td>
                                <td>
                                    <span class="fw-bold text-primary">92</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">A</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">Lulus</span>
                                </td>
                                <td>Sangat Baik</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>2024003</td>
                                <td>Budi Santoso</td>
                                <td>
                                    <span class="fw-bold text-warning">68</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning">D</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning">Remedial</span>
                                </td>
                                <td>Perlu Perbaikan</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>2024004</td>
                                <td>Dewi Kartika</td>
                                <td>
                                    <span class="fw-bold text-primary">78</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">C</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">Lulus</span>
                                </td>
                                <td>Cukup</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>2024005</td>
                                <td>Eko Prasetyo</td>
                                <td>
                                    <span class="fw-bold text-primary">81</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">B</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">Lulus</span>
                                </td>
                                <td>Baik</td>
                            </tr>
                        </tbody>
                        <tfoot class="table-info">
                            <tr>
                                <th colspan="3" class="text-center">Total / Rata-rata</th>
                                <th class="text-center">78.5</th>
                                <th class="text-center">B-</th>
                                <th class="text-center">
                                    <span class="badge bg-success">4 Lulus</span>
                                    <span class="badge bg-warning">1 Remedial</span>
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Analysis Section -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Distribusi Nilai</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-success me-2">A</span>
                                            <span>90-100: 1 siswa (20%)</span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-success me-2">B</span>
                                            <span>80-89: 2 siswa (40%)</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-info me-2">C</span>
                                            <span>70-79: 1 siswa (20%)</span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-warning me-2">D</span>
                                            <span>60-69: 1 siswa (20%)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Rekomendasi</h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-warning">
                                    <h6><i class="bx bx-info-circle me-1"></i>Perhatian</h6>
                                    <ul class="mb-0">
                                        <li>1 siswa perlu remedial (Budi Santoso)</li>
                                        <li>Rata-rata kelas masih di bawah target (80)</li>
                                        <li>Perlu perhatian khusus untuk materi ini</li>
                                    </ul>
                                </div>
                                <div class="alert alert-success">
                                    <h6><i class="bx bx-check-circle me-1"></i>Prestasi</h6>
                                    <ul class="mb-0">
                                        <li>Siti Nurhaliza meraih nilai tertinggi</li>
                                        <li>80% siswa mencapai nilai di atas KKM</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('lembaga.records.nilai.index', $lembaga->id) }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i>
                        Kembali ke Daftar
                    </a>
                    <div>
                        <button class="btn btn-outline-info me-2">
                            <i class="bx bx-printer me-1"></i>
                            Cetak
                        </button>
                        <button class="btn btn-outline-success me-2">
                            <i class="bx bx-download me-1"></i>
                            Export Excel
                        </button>
                        <a href="{{ route('lembaga.records.nilai.edit', [$lembaga->id, 1]) }}" class="btn btn-primary">
                            <i class="bx bx-edit me-1"></i>
                            Edit Nilai
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
