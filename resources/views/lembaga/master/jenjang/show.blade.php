@extends('layouts.app')

@section('title', 'Detail Jenjang')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title mb-0">
                                <i class="mdi mdi-school-outline"></i> Detail Jenjang: {{ $jenjang->nama }}
                            </h4>
                            <p class="text-muted mb-0">{{ $jenjang->nama_lengkap }}</p>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('jenjang.index') }}" class="btn btn-secondary">
                                <i class="mdi mdi-arrow-left"></i> Kembali
                            </a>
                            <a href="{{ route('jenjang.edit', $jenjang) }}" class="btn btn-warning">
                                <i class="mdi mdi-pencil"></i> Edit
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Informasi Jenjang</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td width="140"><strong>Kode</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ $jenjang->kode }}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Nama Jenjang</strong></td>
                                                    <td>:</td>
                                                    <td>{{ $jenjang->nama }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Nama Lengkap</strong></td>
                                                    <td>:</td>
                                                    <td>{{ $jenjang->nama_lengkap }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Tingkat Kelas</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        <span class="badge bg-info">
                                                            Kelas {{ $jenjang->tingkat_awal }} - {{ $jenjang->tingkat_akhir }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td width="140"><strong>Memiliki Jurusan</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        @if($jenjang->has_jurusan)
                                                            <span class="badge bg-success">
                                                                <i class="mdi mdi-check"></i> Ya
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary">
                                                                <i class="mdi mdi-close"></i> Tidak
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Ujian Nasional</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        @if($jenjang->has_ujian_nasional)
                                                            <span class="badge bg-warning text-dark">
                                                                <i class="mdi mdi-check"></i> Ya
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary">
                                                                <i class="mdi mdi-close"></i> Tidak
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Status</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        @if($jenjang->is_active)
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
                                                    <td>{{ $jenjang->created_at->format('d M Y H:i') }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>

                                    @if($jenjang->deskripsi)
                                    <div class="mt-3">
                                        <strong>Deskripsi:</strong>
                                        <p class="mt-2">{{ $jenjang->deskripsi }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Daftar Kelas per Tingkat -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Tingkat Kelas</h5>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($jenjang->tingkat_kelas as $tingkat)
                                            <span class="badge bg-outline-primary">Kelas {{ $tingkat }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <!-- Statistik Lembaga -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Statistik Lembaga</h5>
                                    <div class="text-center">
                                        <div class="mb-3">
                                            <h2 class="text-primary">{{ $jenjang->lembaga->count() }}</h2>
                                            <p class="text-muted mb-0">Lembaga Menggunakan</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($jenjang->lembaga->count() > 0)
                            <!-- Daftar Lembaga -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Daftar Lembaga</h5>
                                    <div class="list-group list-group-flush">
                                        @foreach($jenjang->lembaga as $lembaga)
                                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <div>
                                                <h6 class="mb-1">{{ $lembaga->nama }}</h6>
                                                <small class="text-muted">{{ $lembaga->alamat }}</small>
                                            </div>
                                            @if($lembaga->status)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Info Karakteristik Jenjang -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Karakteristik</h5>
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="mdi mdi-school text-primary me-2"></i>
                                            <span>Tingkat {{ $jenjang->nama }}</span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="mdi mdi-view-list text-info me-2"></i>
                                            <span>{{ $jenjang->tingkat_akhir - $jenjang->tingkat_awal + 1 }} Tingkat Kelas</span>
                                        </div>
                                        @if($jenjang->has_jurusan)
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="mdi mdi-sitemap text-success me-2"></i>
                                            <span>Memiliki Sistem Jurusan</span>
                                        </div>
                                        @endif
                                        @if($jenjang->has_ujian_nasional)
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="mdi mdi-certificate text-warning me-2"></i>
                                            <span>Ada Ujian Nasional</span>
                                        </div>
                                        @endif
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
