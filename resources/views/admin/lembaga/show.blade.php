@extends('layouts.app_sneat_superadmin')

@section('content')
<h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Manajemen Lembaga /</span> Detail Lembaga
</h4>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0">Informasi Lembaga</h5>
                <div>
                    <a href="{{ route('admin.lembaga.edit', $lembaga->id) }}" class="btn btn-primary me-2">
                        <i class="bx bx-edit"></i> Edit
                    </a>
                    <a href="{{ route('admin.lembaga.index') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Logo Lembaga -->
                    <div class="col-md-3 text-center mb-4">
                        @if($lembaga->logo)
                            <img src="{{ asset('storage/' . $lembaga->logo) }}" alt="Logo {{ $lembaga->nama }}" class="img-fluid rounded" style="max-height: 200px;">
                        @else
                            <div class="border rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                <span class="text-muted">Tidak ada logo</span>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Detail Lembaga -->
                    <div class="col-md-9">
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <th style="width: 30%;">Nama Lembaga</th>
                                        <td>: {{ $lembaga->nama }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jenis Lembaga</th>
                                        <td>: 
                                            @if($lembaga->jenis == 'MI')
                                                MI (Madrasah Ibtidaiyah)
                                            @elseif($lembaga->jenis == 'MTs')
                                                MTs (Madrasah Tsanawiyah)
                                            @elseif($lembaga->jenis == 'MA')
                                                MA (Madrasah Aliyah)
                                            @else
                                                {{ $lembaga->jenis }}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Kode Lembaga</th>
                                        <td>: {{ $lembaga->kode_lembaga ?? 'Belum Diisi' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Yayasan</th>
                                        <td>: {{ $lembaga->yayasan->nama ?? 'Tidak Ada' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kepala Lembaga</th>
                                        <td>: {{ $lembaga->kepala_sekolah ?? 'Belum Diisi' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Alamat</th>
                                        <td>: {{ $lembaga->alamat ?? 'Belum Diisi' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Telepon</th>
                                        <td>: {{ $lembaga->phone ?? 'Belum Diisi' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>: {{ $lembaga->email ?? 'Belum Diisi' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>: 
                                            <span class="badge bg-{{ $lembaga->status ? 'success' : 'danger' }}">
                                                {{ $lembaga->status ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Dibuat</th>
                                        <td>: {{ $lembaga->created_at->format('d F Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Terakhir Diupdate</th>
                                        <td>: {{ $lembaga->updated_at->format('d F Y H:i') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistik Lembaga -->
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Statistik Lembaga</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Jumlah Guru -->
                    <div class="col-md-3 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-0">Guru</h5>
                                        <h2 class="mb-0 mt-2">{{ $lembaga->guru_count ?? 0 }}</h2>
                                    </div>
                                    <div class="card-icon">
                                        <i class="bx bx-user-voice fs-1 text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Jumlah Siswa -->
                    <div class="col-md-3 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-0">Siswa</h5>
                                        <h2 class="mb-0 mt-2">{{ $lembaga->siswa_count ?? 0 }}</h2>
                                    </div>
                                    <div class="card-icon">
                                        <i class="bx bx-user-pin fs-1 text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Jumlah Kelas -->
                    <div class="col-md-3 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-0">Kelas</h5>
                                        <h2 class="mb-0 mt-2">{{ $lembaga->kelas_count ?? 0 }}</h2>
                                    </div>
                                    <div class="card-icon">
                                        <i class="bx bx-building-house fs-1 text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Jumlah Mata Pelajaran -->
                    <div class="col-md-3 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-0">Mata Pelajaran</h5>
                                        <h2 class="mb-0 mt-2">{{ $lembaga->mata_pelajaran_count ?? 0 }}</h2>
                                    </div>
                                    <div class="card-icon">
                                        <i class="bx bx-book-open fs-1 text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Daftar Guru Terbaru -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0">Daftar Guru Terbaru (5 Teratas)</h5>
                <a href="{{ route('lembaga.users.guru.index', $lembaga->id) }}" class="btn btn-sm btn-primary">
                    <i class="bx bx-user-voice"></i> Lihat Semua Guru
                </a>
            </div>
            <div class="card-body">
                @if(isset($recentGuru) && $recentGuru->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <th>Email</th>
                                    <th>Status Kepegawaian</th>
                                    <th>Tanggal Masuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentGuru as $guru)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <span class="avatar-initial rounded-circle bg-label-primary">
                                                    {{ strtoupper(substr($guru->nama, 0, 2)) }}
                                                </span>
                                            </div>
                                            <span class="fw-semibold">{{ $guru->nama }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $guru->nip ?? '-' }}</td>
                                    <td>{{ $guru->email }}</td>
                                    <td>
                                        <span class="badge bg-label-{{ $guru->status_kepegawaian == 'PNS' ? 'success' : ($guru->status_kepegawaian == 'GTT' ? 'warning' : 'info') }}">
                                            {{ $guru->status_kepegawaian }}
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($guru->tanggal_masuk)->format('d M Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bx bx-user-voice fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada data guru</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Daftar Siswa Terbaru -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0">Daftar Siswa Terbaru (5 Teratas)</h5>
                <a href="{{ route('lembaga.users.siswa.index', $lembaga->id) }}" class="btn btn-sm btn-success">
                    <i class="bx bx-user-pin"></i> Lihat Semua Siswa
                </a>
            </div>
            <div class="card-body">
                @if(isset($recentSiswa) && $recentSiswa->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>NIS/NISN</th>
                                    <th>Kelas</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentSiswa as $siswa)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <span class="avatar-initial rounded-circle bg-label-{{ $siswa->jenis_kelamin == 'L' ? 'primary' : 'danger' }}">
                                                    {{ strtoupper(substr($siswa->nama, 0, 2)) }}
                                                </span>
                                            </div>
                                            <span class="fw-semibold">{{ $siswa->nama }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-muted">NIS:</small> {{ $siswa->nis }}<br>
                                            <small class="text-muted">NISN:</small> {{ $siswa->nisn }}
                                        </div>
                                    </td>
                                    <td>{{ $siswa->kelasRelation->nama ?? $siswa->kelas ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-label-{{ $siswa->jenis_kelamin == 'L' ? 'primary' : 'danger' }}">
                                            {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-{{ $siswa->status_aktif ? 'success' : 'secondary' }}">
                                            {{ $siswa->status_aktif ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bx bx-user-pin fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada data siswa</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
