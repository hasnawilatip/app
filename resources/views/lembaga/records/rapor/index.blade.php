@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Manajemen Rapor</h5>
                <a href="{{ route('lembaga.records.rapor.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    Generate Rapor
                </a>
            </div>
            <div class="card-body">
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bx bx-file-blank bx-lg text-muted"></i>
                    </div>
                    <h6 class="mb-1">Sistem Rapor Digital</h6>
                    <p class="text-muted mb-4">Generate dan kelola rapor siswa per semester</p>
                    
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="alert alert-info">
                                <h6><i class="bx bx-info-circle me-2"></i>Fitur Akan Segera Tersedia</h6>
                                <p class="mb-0">Fitur ini akan mencakup:</p>
                                <ul class="text-start mt-2 mb-0">
                                    <li>Generate rapor otomatis dari nilai</li>
                                    <li>Template rapor yang dapat disesuaikan</li>
                                    <li>Rapor digital dan cetak PDF</li>
                                    <li>Komentar guru dan catatan</li>
                                    <li>Ranking dan prestasi siswa</li>
                                    <li>Distribusi rapor ke wali murid</li>
                                    <li>Archive rapor per semester</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('lembaga.records.nilai.index', $lembaga->id) }}" class="btn btn-outline-primary">
                            <i class="bx bx-medal"></i> Kelola Nilai
                        </a>
                        <a href="{{ route('lembaga.academic.semester.index', $lembaga->id) }}" class="btn btn-outline-info">
                            <i class="bx bx-calendar"></i> Semester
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
