@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Mutasi Keluar - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.records.mutasi-keluar.index', $lembaga->id) }}">Mutasi Keluar</a> /
        </span>
        Detail Mutasi Keluar
    </h4>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-user-minus me-2"></i>
                        Detail Mutasi Keluar Siswa
                    </h5>
                    <div class="d-flex gap-2">
                        @if($mutasiKeluar->status_mutasi == 'pending')
                            <a href="{{ route('lembaga.records.mutasi-keluar.edit', [$lembaga->id, $mutasiKeluar->id]) }}" class="btn btn-warning btn-sm">
                                <i class="bx bx-edit me-1"></i>Edit
                            </a>
                        @endif
                        <a href="{{ route('lembaga.records.mutasi-keluar.index', $lembaga->id) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bx bx-arrow-back me-1"></i>Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Status Alert -->
                    <div class="alert alert-{{ $mutasiKeluar->status_mutasi == 'approved' ? 'success' : ($mutasiKeluar->status_mutasi == 'rejected' ? 'danger' : 'warning') }} d-flex" role="alert">
                        <span class="badge badge-center rounded-pill bg-{{ $mutasiKeluar->status_mutasi == 'approved' ? 'success' : ($mutasiKeluar->status_mutasi == 'rejected' ? 'danger' : 'warning') }} border-label-{{ $mutasiKeluar->status_mutasi == 'approved' ? 'success' : ($mutasiKeluar->status_mutasi == 'rejected' ? 'danger' : 'warning') }} p-3 me-2">
                            <i class="bx bx-{{ $mutasiKeluar->status_mutasi == 'approved' ? 'check' : ($mutasiKeluar->status_mutasi == 'rejected' ? 'x' : 'time') }} fs-6"></i>
                        </span>
                        <div>
                            <h6 class="alert-heading mb-1">Status: {{ $mutasiKeluar->getStatusLabel() }}</h6>
                            <p class="mb-0">
                                @if($mutasiKeluar->status_mutasi == 'approved')
                                    Mutasi keluar telah disetujui dan diproses.
                                @elseif($mutasiKeluar->status_mutasi == 'rejected')
                                    Mutasi keluar ditolak.
                                @else
                                    Mutasi keluar sedang menunggu verifikasi.
                                @endif
                                @if($mutasiKeluar->auto_processed)
                                    <small class="d-block text-muted">Diproses secara otomatis</small>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Data Siswa -->
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-header">
                                    <h6 class="fw-bold text-primary mb-0">
                                        <i class="bx bx-user me-2"></i>Data Siswa
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-bold">Nama:</td>
                                            <td>{{ $mutasiKeluar->siswa->nama }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">NIS:</td>
                                            <td>{{ $mutasiKeluar->siswa->nis ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">NISN:</td>
                                            <td>{{ $mutasiKeluar->siswa->nisn ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Jenis Kelamin:</td>
                                            <td>{{ $mutasiKeluar->siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Tempat, Tanggal Lahir:</td>
                                            <td>{{ $mutasiKeluar->siswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($mutasiKeluar->siswa->tanggal_lahir)->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Agama:</td>
                                            <td>{{ $mutasiKeluar->siswa->agama }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Status Saat Ini:</td>
                                            <td>
                                                <span class="badge bg-{{ $mutasiKeluar->siswa->status_aktif ? 'success' : 'danger' }}">
                                                    {{ $mutasiKeluar->siswa->status_aktif ? 'Aktif' : 'Non-Aktif' }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Data Mutasi -->
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-header">
                                    <h6 class="fw-bold text-primary mb-0">
                                        <i class="bx bx-building me-2"></i>Data Mutasi Keluar
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-bold">Sekolah Tujuan:</td>
                                            <td>{{ $mutasiKeluar->sekolah_tujuan }}</td>
                                        </tr>
                                        @if($mutasiKeluar->alamat_sekolah_tujuan)
                                        <tr>
                                            <td class="fw-bold">Alamat Sekolah:</td>
                                            <td>{{ $mutasiKeluar->alamat_sekolah_tujuan }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td class="fw-bold">Tanggal Mutasi:</td>
                                            <td>{{ \Carbon\Carbon::parse($mutasiKeluar->tanggal_mutasi)->format('d/m/Y') }}</td>
                                        </tr>
                                        @if($mutasiKeluar->kelas_tujuan)
                                        <tr>
                                            <td class="fw-bold">Kelas Tujuan:</td>
                                            <td>{{ $mutasiKeluar->kelas_tujuan }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td class="fw-bold">Alasan Mutasi:</td>
                                            <td>
                                                <span class="badge bg-label-info">{{ $mutasiKeluar->alasan_mutasi }}</span>
                                            </td>
                                        </tr>
                                        @if($mutasiKeluar->nomor_surat_mutasi)
                                        <tr>
                                            <td class="fw-bold">No. Surat:</td>
                                            <td>{{ $mutasiKeluar->nomor_surat_mutasi }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Information -->
                    @if($mutasiKeluar->detail_alasan || $mutasiKeluar->catatan)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border">
                                <div class="card-header">
                                    <h6 class="fw-bold text-primary mb-0">
                                        <i class="bx bx-edit me-2"></i>Informasi Tambahan
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if($mutasiKeluar->detail_alasan)
                                    <div class="mb-3">
                                        <strong>Detail Alasan Mutasi:</strong>
                                        <p class="mt-1 mb-0">{{ $mutasiKeluar->detail_alasan }}</p>
                                    </div>
                                    @endif
                                    
                                    @if($mutasiKeluar->catatan)
                                    <div class="mb-0">
                                        <strong>Catatan Tambahan:</strong>
                                        <p class="mt-1 mb-0">{{ $mutasiKeluar->catatan }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Dokumen -->
                    @if($mutasiKeluar->surat_permohonan || $mutasiKeluar->surat_penerimaan)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border">
                                <div class="card-header">
                                    <h6 class="fw-bold text-primary mb-0">
                                        <i class="bx bx-file me-2"></i>Dokumen Pendukung
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @if($mutasiKeluar->surat_permohonan)
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="bx bx-file-blank me-2 text-primary"></i>
                                                <strong>Surat Permohonan Mutasi</strong>
                                            </div>
                                            <a href="{{ Storage::url($mutasiKeluar->surat_permohonan) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                                <i class="bx bx-download me-1"></i>Download
                                            </a>
                                        </div>
                                        @endif
                                        
                                        @if($mutasiKeluar->surat_penerimaan)
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="bx bx-file-blank me-2 text-success"></i>
                                                <strong>Surat Penerimaan</strong>
                                            </div>
                                            <a href="{{ Storage::url($mutasiKeluar->surat_penerimaan) }}" target="_blank" class="btn btn-outline-success btn-sm">
                                                <i class="bx bx-download me-1"></i>Download
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Verification Info -->
                    @if($mutasiKeluar->tanggal_verifikasi)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border">
                                <div class="card-header">
                                    <h6 class="fw-bold text-primary mb-0">
                                        <i class="bx bx-check-circle me-2"></i>Informasi Verifikasi
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-bold">Tanggal Verifikasi:</td>
                                            <td>{{ \Carbon\Carbon::parse($mutasiKeluar->tanggal_verifikasi)->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        @if($mutasiKeluar->verifiedBy)
                                        <tr>
                                            <td class="fw-bold">Diverifikasi oleh:</td>
                                            <td>{{ $mutasiKeluar->verifiedBy->name }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td class="fw-bold">Proses:</td>
                                            <td>
                                                @if($mutasiKeluar->auto_processed)
                                                    <span class="badge bg-label-info">Otomatis</span>
                                                @else
                                                    <span class="badge bg-label-primary">Manual</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    @if($mutasiKeluar->status_mutasi == 'pending')
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-warning">
                                <div class="card-header bg-label-warning">
                                    <h6 class="fw-bold text-warning mb-0">
                                        <i class="bx bx-time me-2"></i>Aksi Verifikasi
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('lembaga.records.mutasi-keluar.approve', [$lembaga->id, $mutasiKeluar->id]) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success" onclick="return confirm('Apakah Anda yakin ingin menyetujui mutasi keluar ini? Siswa akan dinonaktifkan.')">
                                                <i class="bx bx-check me-1"></i>Setujui Mutasi
                                            </button>
                                        </form>
                                        
                                        <form action="{{ route('lembaga.records.mutasi-keluar.reject', [$lembaga->id, $mutasiKeluar->id]) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menolak mutasi keluar ini?')">
                                                <i class="bx bx-x me-1"></i>Tolak Mutasi
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
