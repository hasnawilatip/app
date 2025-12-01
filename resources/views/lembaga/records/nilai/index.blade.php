@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Manajemen Nilai Siswa</h5>
                <a href="{{ route('lembaga.records.nilai.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    Input Nilai
                </a>
            </div>
            <div class="card-body">
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bx bx-medal bx-lg text-muted"></i>
                    </div>
                    <h6 class="mb-1">Sistem Penilaian Akademik</h6>
                    <p class="text-muted mb-4">Kelola nilai ujian, tugas, dan penilaian harian siswa</p>
                    
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="alert alert-info">
                                <h6><i class="bx bx-info-circle me-2"></i>Fitur Akan Segera Tersedia</h6>
                                <p class="mb-0">Fitur ini akan mencakup:</p>
                                <ul class="text-start mt-2 mb-0">
                                    <li>Input nilai per mata pelajaran</li>
                                    <li>Penilaian harian, UTS, dan UAS</li>
                                    <li>Kalkulasi otomatis rata-rata</li>
                                    <li>Ranking siswa per kelas</li>
                                    <li>Laporan nilai per semester</li>
                                    <li>Export nilai untuk rapor</li>
                                    <li>Notifikasi nilai ke wali murid</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('lembaga.academic.mata-pelajaran.index', $lembaga->id) }}" class="btn btn-outline-primary">
                            <i class="bx bx-book"></i> Mata Pelajaran
                        </a>
                        <a href="{{ route('lembaga.academic.kelas.index', $lembaga->id) }}" class="btn btn-outline-info">
                            <i class="bx bx-building"></i> Kelola Kelas
                        </a>
                        <a href="{{ route('lembaga.users.siswa.index', $lembaga->id) }}" class="btn btn-outline-success">
                            <i class="bx bx-users"></i> Data Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
