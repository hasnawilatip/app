@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Manajemen Absensi</h5>
                <a href="{{ route('lembaga.records.absensi.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    Input Absensi
                </a>
            </div>
            <div class="card-body">
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bx bx-user-check bx-lg text-muted"></i>
                    </div>
                    <h6 class="mb-1">Sistem Absensi Siswa</h6>
                    <p class="text-muted mb-4">Kelola kehadiran siswa harian dan laporan absensi</p>
                    
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="alert alert-info">
                                <h6><i class="bx bx-info-circle me-2"></i>Fitur Akan Segera Tersedia</h6>
                                <p class="mb-0">Fitur ini akan mencakup:</p>
                                <ul class="text-start mt-2 mb-0">
                                    <li>Input absensi harian per kelas</li>
                                    <li>Rekap kehadiran bulanan</li>
                                    <li>Laporan ketidakhadiran siswa</li>
                                    <li>Notifikasi ke wali murid</li>
                                    <li>Export data absensi</li>
                                    <li>Dashboard statistik kehadiran</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('lembaga.academic.kelas.index', $lembaga->id) }}" class="btn btn-outline-primary">
                            <i class="bx bx-building"></i> Kelola Kelas
                        </a>
                        <a href="{{ route('lembaga.users.siswa.index', $lembaga->id) }}" class="btn btn-outline-info">
                            <i class="bx bx-users"></i> Data Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
