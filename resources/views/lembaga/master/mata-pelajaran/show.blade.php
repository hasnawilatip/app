@extends('layouts.app')

@section('title', 'Detail Mata Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title mb-0">
                                <i class="mdi mdi-book-outline"></i> Detail Mata Pelajaran
                            </h4>
                            <p class="text-muted mb-0">Informasi lengkap mata pelajaran: <strong>{{ $mataPelajaran->nama }}</strong></p>
                        </div>
                        <div class="col-auto">
                            <div class="btn-group" role="group">
                                <a href="{{ route('mata-pelajaran.edit', $mataPelajaran) }}" class="btn btn-warning">
                                    <i class="mdi mdi-pencil"></i> Edit
                                </a>
                                <a href="{{ route('mata-pelajaran.index') }}" class="btn btn-secondary">
                                    <i class="mdi mdi-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8">
                            <!-- Basic Information -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Informasi Dasar</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td width="150"><strong>Kode</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        <span class="badge bg-primary fs-6">{{ $mataPelajaran->kode }}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Nama</strong></td>
                                                    <td>:</td>
                                                    <td>{{ $mataPelajaran->nama }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Kategori</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        <span class="badge bg-info">{{ $mataPelajaran->kategori }}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Kelompok</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        <span class="badge bg-secondary">Kelompok {{ $mataPelajaran->kelompok }}</span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td width="150"><strong>Status Wajib</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        @if($mataPelajaran->is_wajib)
                                                            <span class="badge bg-warning text-dark">
                                                                <i class="mdi mdi-check"></i> Mata Pelajaran Wajib
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary">
                                                                <i class="mdi mdi-minus"></i> Mata Pelajaran Pilihan
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Status Aktif</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        @if($mataPelajaran->is_active)
                                                            <span class="badge bg-success">
                                                                <i class="mdi mdi-check-circle"></i> Aktif
                                                            </span>
                                                        @else
                                                            <span class="badge bg-danger">
                                                                <i class="mdi mdi-close-circle"></i> Nonaktif
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Dibuat</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        <small class="text-muted">
                                                            {{ $mataPelajaran->created_at->format('d M Y H:i') }}
                                                        </small>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Diperbarui</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        <small class="text-muted">
                                                            {{ $mataPelajaran->updated_at->format('d M Y H:i') }}
                                                        </small>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>

                                    @if($mataPelajaran->deskripsi)
                                        <div class="mt-3">
                                            <h6>Deskripsi</h6>
                                            <p class="text-muted">{{ $mataPelajaran->deskripsi }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Jenjang Details -->
                            <div class="card mt-3">
                                <div class="card-body">
                                    <h5 class="card-title">Detail Penugasan Jenjang</h5>
                                    
                                    @if($mataPelajaran->jenjang->count() > 0)
                                        <div class="row">
                                            @foreach($mataPelajaran->jenjang as $jenjang)
                                                <div class="col-md-6 mb-3">
                                                    <div class="card border">
                                                        <div class="card-body">
                                                            <h6 class="card-subtitle mb-2">
                                                                <span class="badge bg-primary">{{ $jenjang->kode }}</span>
                                                                {{ $jenjang->nama }} - {{ $jenjang->nama_lengkap }}
                                                            </h6>
                                                            
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <small class="text-muted d-block">Jam per Minggu</small>
                                                                    <strong>{{ $jenjang->pivot->jam_per_minggu }} jam</strong>
                                                                </div>
                                                                <div class="col-6">
                                                                    <small class="text-muted d-block">Semester</small>
                                                                    <span class="badge bg-outline-info">{{ $jenjang->pivot->semester }}</span>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="mt-2">
                                                                <small class="text-muted d-block">Tingkat Kelas</small>
                                                                <div class="d-flex flex-wrap gap-1">
                                                                    @php
                                                                        $tingkatKelas = json_decode($jenjang->pivot->tingkat_kelas, true);
                                                                    @endphp
                                                                    @if(is_array($tingkatKelas))
                                                                        @foreach($tingkatKelas as $kelas)
                                                                            <span class="badge bg-outline-secondary">Kelas {{ $kelas }}</span>
                                                                        @endforeach
                                                                    @else
                                                                        <span class="text-muted">-</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="mt-2">
                                                                <small class="text-muted d-block">Status di Jenjang</small>
                                                                @if($jenjang->pivot->is_wajib)
                                                                    <span class="badge bg-warning text-dark">Wajib</span>
                                                                @else
                                                                    <span class="badge bg-secondary">Pilihan</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <i class="mdi mdi-school-outline display-6 text-muted"></i>
                                            <h6 class="mt-2">Belum Ada Penugasan Jenjang</h6>
                                            <p class="text-muted">Mata pelajaran ini belum ditugaskan ke jenjang manapun.</p>
                                            <a href="{{ route('mata-pelajaran.edit', $mataPelajaran) }}" class="btn btn-primary btn-sm">
                                                <i class="mdi mdi-plus"></i> Tugaskan ke Jenjang
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <!-- Quick Actions -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Aksi Cepat</h5>
                                    
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('mata-pelajaran.edit', $mataPelajaran) }}" class="btn btn-warning">
                                            <i class="mdi mdi-pencil"></i> Edit Mata Pelajaran
                                        </a>
                                        
                                        <!-- Toggle Status -->
                                        <form action="{{ route('mata-pelajaran.toggle-status', $mataPelajaran) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    class="btn btn-{{ $mataPelajaran->is_active ? 'secondary' : 'success' }} w-100"
                                                    onclick="return confirm('Yakin ingin {{ $mataPelajaran->is_active ? 'menonaktifkan' : 'mengaktifkan' }} mata pelajaran ini?')">
                                                <i class="mdi mdi-{{ $mataPelajaran->is_active ? 'pause' : 'play' }}"></i>
                                                {{ $mataPelajaran->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <!-- Delete -->
                                        <form action="{{ route('mata-pelajaran.destroy', $mataPelajaran) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-danger w-100"
                                                    onclick="return confirm('Yakin ingin menghapus mata pelajaran {{ $mataPelajaran->nama }}? Data yang terkait akan ikut terhapus.')">
                                                <i class="mdi mdi-delete"></i> Hapus Mata Pelajaran
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Statistics -->
                            <div class="card mt-3">
                                <div class="card-body">
                                    <h5 class="card-title">Statistik</h5>
                                    
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <h4 class="text-primary mb-1">{{ $mataPelajaran->jenjang->count() }}</h4>
                                                <small class="text-muted">Jenjang</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="text-info mb-1">
                                                {{ $mataPelajaran->jenjang->sum('pivot.jam_per_minggu') }}
                                            </h4>
                                            <small class="text-muted">Total Jam/Minggu</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Information -->
                            <div class="card mt-3">
                                <div class="card-body">
                                    <h6 class="card-title">Informasi Kelompok</h6>
                                    <small class="text-muted">
                                        <strong>Kelompok A:</strong> Mata pelajaran wajib yang harus dipelajari semua siswa (PPKn, Bahasa Indonesia, Matematika, dll)<br><br>
                                        <strong>Kelompok B:</strong> Mata pelajaran wajib sesuai jenjang pendidikan (IPA, IPS, Bahasa Inggris, dll)<br><br>
                                        <strong>Kelompok C:</strong> Mata pelajaran peminatan dan pilihan (Fisika, Kimia, Biologi, Ekonomi, dll)
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.badge.bg-outline-info {
    color: #0dcaf0;
    border: 1px solid #0dcaf0;
    background-color: transparent;
}
.badge.bg-outline-secondary {
    color: #6c757d;
    border: 1px solid #6c757d;
    background-color: transparent;
}
.card-subtitle {
    margin-bottom: 0.5rem;
}
.display-6 {
    font-size: 3rem;
}
</style>
@endsection
