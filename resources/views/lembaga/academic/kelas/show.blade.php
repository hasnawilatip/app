@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detail Kelas: {{ $kelas->nama }}</h5>
                <div>
                    <a href="{{ route('lembaga.academic.kelas.edit', ['lembaga' => $lembaga->id, 'kela' => $kelas->id]) }}" class="btn btn-warning btn-sm">
                        <i class="bx bx-edit-alt me-1"></i>
                        Edit
                    </a>
                    <a href="{{ route('lembaga.academic.kelas.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back me-1"></i>
                        Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Nama Kelas:</strong></td>
                                <td>{{ $kelas->nama }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tingkat:</strong></td>
                                <td>
                                    <span class="badge bg-secondary">Tingkat {{ $kelas->tingkat }}</span>
                                    @if($kelas->jurusan)
                                        <br><small class="text-muted">{{ $kelas->jurusan }}</small>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tahun Ajaran:</strong></td>
                                <td>{{ $kelas->tahunAjaran->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Wali Kelas:</strong></td>
                                <td>{{ $kelas->guruWali->name ?? 'Belum ditentukan' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Kapasitas Maksimal:</strong></td>
                                <td>{{ $kelas->kapasitas ?? 0 }} siswa</td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah Siswa:</strong></td>
                                <td>
                                    <span class="badge {{ $kelas->jumlah_siswa >= $kelas->kapasitas ? 'bg-danger' : 'bg-success' }}">
                                        {{ $kelas->jumlah_siswa ?? 0 }} siswa
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Sisa Kapasitas:</strong></td>
                                <td>{{ max(0, ($kelas->kapasitas ?? 0) - ($kelas->jumlah_siswa ?? 0)) }} siswa</td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    @if($kelas->status)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
            </div>
        </div>

        @if($kelas->siswa->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">Daftar Siswa ({{ $kelas->siswa->count() }} siswa)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th>Jenis Kelamin</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kelas->siswa as $index => $siswa)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $siswa->nisn ?? '-' }}</td>
                                    <td>{{ $siswa->nama_lengkap }}</td>
                                    <td>
                                        @if($siswa->jenis_kelamin == 'L')
                                            <span class="badge bg-primary">Laki-laki</span>
                                        @else
                                            <span class="badge bg-info">Perempuan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($siswa->status_aktif)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Statistik Kelas</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Kapasitas Terisi</span>
                    <span class="fw-bold">{{ $kelas->jumlah_siswa ?? 0 }}/{{ $kelas->kapasitas ?? 0 }}</span>
                </div>
                
                <div class="progress mb-3">
                    @php
                        $percentage = $kelas->kapasitas > 0 ? 
                            (($kelas->jumlah_siswa ?? 0) / $kelas->kapasitas) * 100 : 0;
                    @endphp
                    <div class="progress-bar {{ $percentage >= 100 ? 'bg-danger' : ($percentage >= 80 ? 'bg-warning' : 'bg-success') }}" 
                         role="progressbar" 
                         style="width: {{ min(100, $percentage) }}%" 
                         aria-valuenow="{{ $percentage }}" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                        {{ number_format($percentage, 1) }}%
                    </div>
                </div>

                @if($kelas->siswa->count() > 0)
                    @php
                        $lakiLaki = $kelas->siswa->where('jenis_kelamin', 'L')->count();
                        $perempuan = $kelas->siswa->where('jenis_kelamin', 'P')->count();
                    @endphp
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Laki-laki</span>
                            <span class="badge bg-primary">{{ $lakiLaki }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Perempuan</span>
                            <span class="badge bg-info">{{ $perempuan }}</span>
                        </div>
                    </div>
                @endif

                <div class="d-grid gap-2 mt-4">
                    @if($kelas->jumlah_siswa == 0)
                        <form action="{{ route('lembaga.academic.kelas.destroy', ['lembaga' => $lembaga->id, 'kela' => $kelas->id]) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bx bx-trash me-1"></i>
                                Hapus Kelas
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
