@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Jenis Biaya')

@section('page_title', 'Detail Jenis Biaya')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('lembaga.financial.jenis-biaya.index', $lembaga->id) }}">Jenis Biaya</a></li>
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
                    <h5 class="mb-0">Detail Jenis Biaya</h5>
                    <div>
                        <a href="{{ route('lembaga.financial.jenis-biaya.edit', [$lembaga->id, $jenisBiaya->id]) }}" class="btn btn-warning">
                            <i class="bx bx-edit"></i> Edit
                        </a>
                        <a href="{{ route('lembaga.financial.jenis-biaya.index', $lembaga->id) }}" class="btn btn-secondary">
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
                                        <th width="200">Nama Jenis Biaya:</th>
                                        <td>{{ $jenisBiaya->nama }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kode:</th>
                                        <td>
                                            <span class="badge bg-secondary">{{ $jenisBiaya->kode }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Nominal:</th>
                                        <td>
                                            <span class="badge bg-success fs-6">
                                                {{ $jenisBiaya->formatted_nominal }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Keterangan:</th>
                                        <td>{{ $jenisBiaya->keterangan ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            @if($jenisBiaya->status == 'aktif')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Non-Aktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat Oleh:</th>
                                        <td>{{ $jenisBiaya->created_by }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Dibuat:</th>
                                        <td>{{ $jenisBiaya->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Terakhir Diupdate:</th>
                                        <td>{{ $jenisBiaya->updated_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bx bx-info-circle me-2"></i>
                                        Informasi Tambahan
                                    </h6>
                                    <p class="card-text small text-muted">
                                        Jenis biaya ini digunakan untuk mengkategorikan berbagai macam biaya yang berlaku di lembaga.
                                    </p>
                                    <hr>
                                    <div class="d-grid gap-2">
                                        <form action="{{ route('lembaga.financial.jenis-biaya.destroy', [$lembaga->id, $jenisBiaya->id]) }}" 
                                              method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100" 
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus jenis biaya ini?')">
                                                <i class="bx bx-trash me-1"></i>
                                                Hapus Jenis Biaya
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
