@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Mutasi Masuk - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.records.mutasi-masuk.index', $lembaga->id) }}">Mutasi Masuk</a> /
        </span>
        Detail Mutasi Masuk
    </h4>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-user-plus me-2"></i>
                        Detail Mutasi Masuk Siswa
                    </h5>
                    <div class="btn-group">
                        <a href="{{ route('lembaga.records.mutasi-masuk.edit', [$lembaga->id, $mutasiMasuk->id]) }}" class="btn btn-primary">
                            <i class="bx bx-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('lembaga.records.mutasi-masuk.index', $lembaga->id) }}" class="btn btn-outline-secondary">
                            <i class="bx bx-arrow-back me-1"></i>Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Data Siswa -->
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bx bx-user me-2"></i>Data Siswa
                            </h6>
                            
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td style="width: 200px;"><strong>Nama Lengkap:</strong></td>
                                        <td>{{ $mutasiMasuk->nama_siswa }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>NISN:</strong></td>
                                        <td>{{ $mutasiMasuk->nisn }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>NIS Baru:</strong></td>
                                        <td>{{ $mutasiMasuk->nis_baru ?: 'Belum dibuat' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tempat, Tanggal Lahir:</strong></td>
                                        <td>{{ $mutasiMasuk->tempat_lahir }}, {{ $mutasiMasuk->tanggal_lahir ? $mutasiMasuk->tanggal_lahir->format('d F Y') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Jenis Kelamin:</strong></td>
                                        <td>{{ $mutasiMasuk->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Agama:</strong></td>
                                        <td>{{ $mutasiMasuk->agama }}</td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Data Sekolah Asal -->
                            <h6 class="fw-bold text-primary mb-3 mt-4">
                                <i class="bx bx-building me-2"></i>Data Sekolah Asal
                            </h6>
                            
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td style="width: 200px;"><strong>Sekolah Asal:</strong></td>
                                        <td>{{ $mutasiMasuk->sekolah_asal }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Alamat Sekolah:</strong></td>
                                        <td>{{ $mutasiMasuk->alamat_sekolah_asal ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal Mutasi:</strong></td>
                                        <td>{{ $mutasiMasuk->tanggal_mutasi ? $mutasiMasuk->tanggal_mutasi->format('d F Y') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kelas Tujuan:</strong></td>
                                        <td>{{ $mutasiMasuk->kelasTujuan ? $mutasiMasuk->kelasTujuan->nama_kelas : '-' }}</td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Dokumen & Keterangan -->
                            <h6 class="fw-bold text-primary mb-3 mt-4">
                                <i class="bx bx-file me-2"></i>Dokumen & Keterangan
                            </h6>
                            
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td style="width: 200px;"><strong>Surat Mutasi:</strong></td>
                                        <td>
                                            @if($mutasiMasuk->surat_mutasi)
                                                <a href="{{ asset('storage/' . $mutasiMasuk->surat_mutasi) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="bx bx-download me-1"></i>Unduh Dokumen
                                                </a>
                                            @else
                                                <span class="text-muted">Tidak ada dokumen</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Rapor Terakhir:</strong></td>
                                        <td>
                                            @if($mutasiMasuk->rapor_terakhir)
                                                <a href="{{ asset('storage/' . $mutasiMasuk->rapor_terakhir) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="bx bx-download me-1"></i>Unduh Dokumen
                                                </a>
                                            @else
                                                <span class="text-muted">Tidak ada dokumen</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Alasan Mutasi:</strong></td>
                                        <td>{{ $mutasiMasuk->alasan_mutasi ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Catatan:</strong></td>
                                        <td>{{ $mutasiMasuk->catatan ?: '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <!-- Status Card -->
                            <div class="card bg-label-{{ $mutasiMasuk->status_mutasi == 'diterima' ? 'success' : ($mutasiMasuk->status_mutasi == 'ditolak' ? 'danger' : 'warning') }}">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="badge bg-{{ $mutasiMasuk->status_mutasi == 'diterima' ? 'success' : ($mutasiMasuk->status_mutasi == 'ditolak' ? 'danger' : 'warning') }} rounded p-2 me-3">
                                            <i class="bx bx-{{ $mutasiMasuk->status_mutasi == 'diterima' ? 'check' : ($mutasiMasuk->status_mutasi == 'ditolak' ? 'x' : 'clock') }} fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="card-title mb-1">Status Mutasi</h6>
                                            <p class="mb-0">
                                                @if($mutasiMasuk->status_mutasi == 'diterima')
                                                    Diterima
                                                @elseif($mutasiMasuk->status_mutasi == 'ditolak')
                                                    Ditolak
                                                @else
                                                    Menunggu Verifikasi
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Info Timeline -->
                            <div class="card mt-3">
                                <div class="card-body">
                                    <h6 class="card-title">Timeline Mutasi</h6>
                                    <ul class="timeline timeline-advance mb-0">
                                        <li class="timeline-item timeline-item-transparent">
                                            <span class="timeline-point timeline-point-{{ $mutasiMasuk->status_mutasi == 'diterima' ? 'success' : ($mutasiMasuk->status_mutasi == 'ditolak' ? 'danger' : 'warning') }}"></span>
                                            <div class="timeline-event">
                                                <div class="timeline-header">
                                                    <h6 class="mb-0">
                                                        @if($mutasiMasuk->status_mutasi == 'diterima')
                                                            Pengajuan Diterima
                                                        @elseif($mutasiMasuk->status_mutasi == 'ditolak')
                                                            Pengajuan Ditolak
                                                        @else
                                                            Menunggu Verifikasi
                                                        @endif
                                                    </h6>
                                                    <small class="text-muted">{{ $mutasiMasuk->tanggal_verifikasi ? $mutasiMasuk->tanggal_verifikasi->format('d M Y, H:i') : $mutasiMasuk->created_at->format('d M Y, H:i') }}</small>
                                                </div>
                                                <p class="mb-0">
                                                    @if($mutasiMasuk->status_mutasi == 'diterima')
                                                        Dokumen mutasi telah diverifikasi dan diterima
                                                    @elseif($mutasiMasuk->status_mutasi == 'ditolak')
                                                        Pengajuan mutasi ditolak
                                                    @else
                                                        Dokumen sedang dalam proses verifikasi
                                                    @endif
                                                </p>
                                            </div>
                                        </li>
                                        <li class="timeline-item timeline-item-transparent">
                                            <span class="timeline-point timeline-point-info"></span>
                                            <div class="timeline-event">
                                                <div class="timeline-header">
                                                    <h6 class="mb-0">Dokumen Diunggah</h6>
                                                    <small class="text-muted">{{ $mutasiMasuk->created_at->format('d M Y, H:i') }}</small>
                                                </div>
                                                <p class="mb-0">
                                                    @if($mutasiMasuk->surat_mutasi || $mutasiMasuk->rapor_terakhir)
                                                        Dokumen pendukung telah diunggah
                                                    @else
                                                        Belum ada dokumen yang diunggah
                                                    @endif
                                                </p>
                                            </div>
                                        </li>
                                        <li class="timeline-item timeline-item-transparent">
                                            <span class="timeline-point timeline-point-primary"></span>
                                            <div class="timeline-event">
                                                <div class="timeline-header">
                                                    <h6 class="mb-0">Pengajuan Dibuat</h6>
                                                    <small class="text-muted">{{ $mutasiMasuk->created_at->format('d M Y, H:i') }}</small>
                                                </div>
                                                <p class="mb-0">Pengajuan mutasi masuk siswa dibuat</p>
                                            </div>
                                        </li>
                                    </ul>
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
