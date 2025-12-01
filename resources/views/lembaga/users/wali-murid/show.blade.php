@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Wali Murid')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.users.wali-murid.index', $lembaga->id) }}">Wali Murid</a> /
        </span>
        Detail Wali Murid
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Detail Wali Murid: {{ $waliMurid->nama }}</h5>
                    <div class="btn-group">
                        <a href="{{ route('lembaga.users.wali-murid.edit', [$lembaga->id, $waliMurid->id]) }}" class="btn btn-primary">
                            <i class="bx bx-edit me-1"></i> Edit
                        </a>
                        <a href="{{ route('lembaga.users.wali-murid.index', $lembaga->id) }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Nama Lengkap</strong></td>
                                    <td>: {{ $waliMurid->nama }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email</strong></td>
                                    <td>: {{ $waliMurid->email ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon</strong></td>
                                    <td>: {{ $waliMurid->phone ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jenis Kelamin</strong></td>
                                    <td>: {{ $waliMurid->jenis_kelamin == 'L' ? 'Laki-laki' : ($waliMurid->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat</strong></td>
                                    <td>: {{ $waliMurid->alamat ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Pekerjaan</strong></td>
                                    <td>: {{ $waliMurid->pekerjaan ?: '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Siswa</strong></td>
                                    <td>: {{ $waliMurid->siswa->first()->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Kelas Siswa</strong></td>
                                    <td>: {{ $waliMurid->siswa->first()->kelasRelation->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Hubungan</strong></td>
                                    <td>: {{ $waliMurid->hubungan ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status</strong></td>
                                    <td>: 
                                        <span class="badge bg-label-{{ $waliMurid->status ? 'success' : 'danger' }}">
                                            {{ $waliMurid->status ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Dibuat</strong></td>
                                    <td>: {{ $waliMurid->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Diupdate</strong></td>
                                    <td>: {{ $waliMurid->updated_at->format('d M Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
