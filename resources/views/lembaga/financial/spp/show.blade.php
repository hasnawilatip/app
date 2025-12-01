@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail SPP')

@section('page_title', 'Detail SPP')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('lembaga.financial.spp.index', $lembaga->id) }}">SPP</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detail SPP</h5>
                    <div>
                        {{-- <a href="{{ route('lembaga.financial.spp.edit', [$lembaga->id, $spp->id]) }}" class="btn btn-warning"> --}}
                        <a href="{{ route('lembaga.financial.spp.edit', [$lembaga->id, 1]) }}" class="btn btn-warning">
                            <i class="bx bx-edit"></i> Edit
                        </a>
                        <a href="{{ route('lembaga.financial.spp.index', $lembaga->id) }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <th width="200">Nama SPP:</th>
                                        <td>SPP Bulan Januari</td>
                                    </tr>
                                    <tr>
                                        <th>Kelas:</th>
                                        <td>
                                            <span class="badge bg-primary">X IPA 1</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Periode:</th>
                                        <td>
                                            <span class="badge bg-info">Januari</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Tahun Ajaran:</th>
                                        <td>2024/2025</td>
                                    </tr>
                                    <tr>
                                        <th>Nominal:</th>
                                        <td>
                                            <span class="badge bg-success fs-6">
                                                Rp 500.000
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Jatuh Tempo:</th>
                                        <td>
                                            <span class="badge bg-warning">31/01/2025</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            <span class="badge bg-success">Aktif</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Keterangan:</th>
                                        <td>SPP untuk bulan Januari tahun ajaran 2024/2025</td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat Oleh:</th>
                                        <td>Admin Lembaga</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Dibuat:</th>
                                        <td>{{ now()->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Terakhir Diupdate:</th>
                                        <td>{{ now()->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bx bx-info-circle me-2"></i>
                                        Informasi SPP
                                    </h6>
                                    <p class="card-text small text-muted">
                                        SPP (Sumbangan Pembinaan Pendidikan) merupakan biaya rutin yang harus dibayar siswa setiap bulan.
                                    </p>
                                    <hr>
                                    <div class="mb-3">
                                        <small class="text-muted">Status Pembayaran</small>
                                        <div class="progress mt-1">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 75%">
                                                75% Terbayar
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="d-grid gap-2">
                                        {{-- <form action="{{ route('lembaga.financial.spp.destroy', [$lembaga->id, $spp->id]) }}" method="POST"> --}}
                                        <form action="{{ route('lembaga.financial.spp.destroy', [$lembaga->id, 1]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100" 
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus SPP ini?')">
                                                <i class="bx bx-trash me-1"></i>
                                                Hapus SPP
                                            </button>
                                        </form>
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
