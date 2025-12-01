@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Semester')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Semester - {{ $lembaga->nama }}</h5>
        <div>
            <a href="{{ route('lembaga.academic.semester.edit', ['lembaga' => $lembaga->id, 'semester' => $semester->id]) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('lembaga.academic.semester.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Tahun Ajaran:</strong></td>
                        <td>{{ $semester->tahunAjaran->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>Nama Semester:</strong></td>
                        <td>{{ $semester->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            @if($semester->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Tanggal Mulai:</strong></td>
                        <td>{{ $semester->tanggal_mulai->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Selesai:</strong></td>
                        <td>{{ $semester->tanggal_selesai->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Durasi:</strong></td>
                        <td>{{ $semester->tanggal_mulai->diffInDays($semester->tanggal_selesai) + 1 }} hari</td>
                    </tr>
                    <tr>
                        <td><strong>Dibuat:</strong></td>
                        <td>{{ $semester->created_at->format('d F Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        @if($semester->is_active)
        <div class="alert alert-info">
            <i class="bx bx-info-circle"></i>
            Semester ini sedang aktif dan digunakan untuk aktivitas akademik saat ini.
        </div>
        @endif
    </div>
</div>
@endsection
