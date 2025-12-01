@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bx bx-user-check me-2"></i>
                    Manajemen Absensi
                </h5>
                <div class="btn-group">
                    <a href="{{ route('lembaga.academic.absensi.create', $lembaga->id) }}" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i>
                        Input Absensi
                    </a>
                    <button type="button" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="bx bx-export me-1"></i>Export Data</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bx bx-printer me-1"></i>Cetak Laporan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#"><i class="bx bx-cog me-1"></i>Pengaturan</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Section -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Filter Kelas</label>
                        <select class="form-select" id="kelasFilter">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}">{{ $kelas->nama }} - Tingkat {{ $kelas->tingkat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggalFilter" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Periode</label>
                        <select class="form-select" id="periodeFilter">
                            <option value="today">Hari Ini</option>
                            <option value="week">Minggu Ini</option>
                            <option value="month">Bulan Ini</option>
                            <option value="semester">Semester Ini</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" onclick="filterAbsensi()">
                                <i class="bx bx-search me-1"></i>Cari
                            </button>
                            <button class="btn btn-outline-secondary" onclick="resetFilter()">
                                <i class="bx bx-refresh me-1"></i>Reset
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="text-white mb-1">{{ $kelasList->count() }}</h4>
                                        <small>Total Kelas</small>
                                    </div>
                                    <div class="avatar">
                                        <span class="avatar-initial bg-white text-primary rounded">
                                            <i class="bx bx-building bx-sm"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="text-white mb-1">85%</h4>
                                        <small>Rata-rata Kehadiran</small>
                                    </div>
                                    <div class="avatar">
                                        <span class="avatar-initial bg-white text-success rounded">
                                            <i class="bx bx-check-circle bx-sm"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="text-white mb-1">12</h4>
                                        <small>Siswa Sakit Hari Ini</small>
                                    </div>
                                    <div class="avatar">
                                        <span class="avatar-initial bg-white text-warning rounded">
                                            <i class="bx bx-plus-medical bx-sm"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="text-white mb-1">5</h4>
                                        <small>Siswa Alpha Hari Ini</small>
                                    </div>
                                    <div class="avatar">
                                        <span class="avatar-initial bg-white text-danger rounded">
                                            <i class="bx bx-x-circle bx-sm"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mb-4">
                    @foreach($kelasList->take(6) as $kelas)
                    <div class="col-md-4 mb-3">
                        <div class="card border">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $kelas->nama }}</h6>
                                        <small class="text-muted">Tingkat {{ $kelas->tingkat }}</small>
                                        <div class="mt-2">
                                            <span class="badge bg-label-success">{{ $kelas->siswa_count ?? 0 }} Siswa</span>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                            Aksi
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('lembaga.academic.absensi.create', $lembaga->id) }}?kelas={{ $kelas->id }}">
                                                    <i class="bx bx-plus me-1"></i>Input Absensi
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="#">
                                                    <i class="bx bx-show me-1"></i>Lihat Rekap
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="#">
                                                    <i class="bx bx-export me-1"></i>Export Data
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($kelasList->count() == 0)
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bx bx-user-check bx-lg text-muted"></i>
                    </div>
                    <h6 class="mb-1">Belum Ada Kelas</h6>
                    <p class="text-muted mb-4">Silakan buat kelas terlebih dahulu untuk mengelola absensi siswa</p>
                    
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('lembaga.academic.kelas.index', $lembaga->id) }}" class="btn btn-primary">
                            <i class="bx bx-plus me-1"></i>Buat Kelas
                        </a>
                        <a href="{{ route('lembaga.users.siswa.index', $lembaga->id) }}" class="btn btn-outline-info">
                            <i class="bx bx-users me-1"></i>Data Siswa
                        </a>
                    </div>
                </div>
                @else
                <!-- Coming Soon Notice -->
                <div class="alert alert-info">
                    <h6><i class="bx bx-info-circle me-2"></i>Fitur Dalam Pengembangan</h6>
                    <p class="mb-2">Sistem absensi sedang dalam tahap pengembangan dan akan mencakup:</p>
                    <ul class="mb-0">
                        <li>Input absensi harian per kelas dengan scanning QR code</li>
                        <li>Rekap kehadiran bulanan dan semester</li>
                        <li>Laporan ketidakhadiran siswa dengan kategorisasi (sakit, izin, alpha)</li>
                        <li>Notifikasi otomatis ke wali murid melalui WhatsApp/SMS</li>
                        <li>Export data absensi dalam format Excel dan PDF</li>
                        <li>Dashboard analitik kehadiran dengan grafik dan statistik</li>
                        <li>Integrasi dengan sistem akademik untuk perhitungan nilai kehadiran</li>
                    </ul>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function filterAbsensi() {
    const kelas = document.getElementById('kelasFilter').value;
    const tanggal = document.getElementById('tanggalFilter').value;
    const periode = document.getElementById('periodeFilter').value;
    
    // TODO: Implement AJAX filter functionality
    console.log('Filter:', { kelas, tanggal, periode });
}

function resetFilter() {
    document.getElementById('kelasFilter').value = '';
    document.getElementById('tanggalFilter').value = '{{ date("Y-m-d") }}';
    document.getElementById('periodeFilter').value = 'today';
}
</script>
@endpush
@endsection
