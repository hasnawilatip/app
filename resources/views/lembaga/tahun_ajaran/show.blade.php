@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Tahun Ajaran')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Tahun Ajaran - {{ $lembaga->nama }}</h5>
        <div>
            <a href="{{ route('lembaga.academic.tahun-ajaran.edit', ['lembaga' => $lembaga->id, 'tahun_ajaran' => $tahunAjaran->id]) }}" 
               class="btn btn-warning btn-sm">Edit</a>
            <a href="{{ route('lembaga.academic.tahun-ajaran.index', ['lembaga' => $lembaga->id]) }}" 
               class="btn btn-secondary btn-sm">Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td width="150"><strong>Nama Tahun Ajaran</strong></td>
                        <td>: {{ $tahunAjaran->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Mulai</strong></td>
                        <td>: {{ $tahunAjaran->tanggal_mulai->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Selesai</strong></td>
                        <td>: {{ $tahunAjaran->tanggal_selesai->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Durasi</strong></td>
                        <td>: {{ $tahunAjaran->tanggal_mulai->diffInDays($tahunAjaran->tanggal_selesai) }} hari</td>
                    </tr>
                    <tr>
                        <td><strong>Status</strong></td>
                        <td>: 
                            @if($tahunAjaran->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    @if($tahunAjaran->keterangan)
                    <tr>
                        <td><strong>Keterangan</strong></td>
                        <td>: {{ $tahunAjaran->keterangan }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td><strong>Dibuat</strong></td>
                        <td>: {{ $tahunAjaran->created_at->format('d F Y H:i') }}</td>
                    </tr>
                    @if($tahunAjaran->updated_at != $tahunAjaran->created_at)
                    <tr>
                        <td><strong>Terakhir Diubah</strong></td>
                        <td>: {{ $tahunAjaran->updated_at->format('d F Y H:i') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-title">Informasi Tambahan</h6>
                        <p class="text-muted mb-2">
                            <i class="bx bx-calendar"></i>
                            Tahun ajaran ini berlangsung selama 
                            <strong>{{ $tahunAjaran->tanggal_mulai->diffInMonths($tahunAjaran->tanggal_selesai) }} bulan</strong>
                        </p>
                        
                        @if($tahunAjaran->is_active)
                            <p class="text-success mb-2">
                                <i class="bx bx-check-circle"></i>
                                Tahun ajaran ini sedang aktif
                            </p>
                        @else
                            <p class="text-secondary mb-2">
                                <i class="bx bx-x-circle"></i>
                                Tahun ajaran ini tidak aktif
                            </p>
                        @endif
                        
                        <p class="text-muted mb-0">
                            <i class="bx bx-info-circle"></i>
                            Data tahun ajaran bersifat global untuk semua lembaga
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
