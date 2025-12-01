@extends('layouts.app_sneat_lembaga')

@section('title', 'Daftar Jenis Biaya')

@section('page_title', 'Daftar Jenis Biaya')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Jenis Biaya</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Total Jenis Biaya</h6>
                            <h4 class="text-white mb-0">{{ $jenisBiaya->total() }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-primary rounded">
                                <i class="bx bx-list-ul"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Biaya Aktif</h6>
                            <h4 class="text-white mb-0">{{ $jenisBiaya->where('status', 'aktif')->count() }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-success rounded">
                                <i class="bx bx-check-circle"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Total Nominal</h6>
                            <h4 class="text-white mb-0">Rp {{ number_format($jenisBiaya->sum('nominal'), 0, ',', '.') }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-info rounded">
                                <i class="bx bx-money"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Perlu Review</h6>
                            <h4 class="text-white mb-0">0</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-warning rounded">
                                <i class="bx bx-time"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-money-withdraw me-2"></i>
                        Manajemen Jenis Biaya
                    </h5>
                    <a href="{{ route('lembaga.financial.jenis-biaya.create', $lembaga->id) }}" class="btn btn-primary">
                        <i class="bx bx-plus"></i> Tambah Jenis Biaya
                    </a>
                </div>
                <div class="card-body">
                    <!-- Search Form -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            {!! Form::open(['method' => 'GET', 'route' => ['lembaga.financial.jenis-biaya.index', $lembaga->id], 'class' => 'd-flex']) !!}
                            {!! Form::text('search', request('search'), ['class' => 'form-control me-2', 'placeholder' => 'Cari jenis biaya...']) !!}
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bx bx-search"></i>
                            </button>
                            {!! Form::close() !!}
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Jenis Biaya</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                    <th>Created By</th>
                                    <th>Tanggal Dibuat</th>
                                    <th width="120px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jenisBiaya as $index => $item)
                                <tr>
                                    <td>{{ $jenisBiaya->firstItem() + $index }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $item->kode }}</span>
                                    </td>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        <span class="badge bg-success">
                                            {{ $item->formatted_nominal }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($item->status == 'aktif')
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Non-Aktif</span>
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($item->keterangan ?? '-', 30) }}</td>
                                    <td>{{ $item->created_by }}</td>
                                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('lembaga.financial.jenis-biaya.show', [$lembaga->id, $item->id]) }}" 
                                               class="btn btn-sm btn-info" title="Detail">
                                                <i class="bx bx-show"></i>
                                            </a>
                                            <a href="{{ route('lembaga.financial.jenis-biaya.edit', [$lembaga->id, $item->id]) }}" 
                                               class="btn btn-sm btn-warning" title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </a>
                                            <form action="{{ route('lembaga.financial.jenis-biaya.destroy', [$lembaga->id, $item->id]) }}" 
                                                  method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus jenis biaya ini?')" 
                                                        title="Hapus">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <div class="py-4">
                                            <i class="bx bx-info-circle fs-1 text-muted"></i>
                                            <p class="text-muted mt-2">Belum ada data jenis biaya</p>
                                            <a href="{{ route('lembaga.financial.jenis-biaya.create', $lembaga->id) }}" class="btn btn-primary">
                                                <i class="bx bx-plus me-1"></i>Tambah Jenis Biaya
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($jenisBiaya->hasPages())
                    <div class="d-flex justify-content-center">
                        {{ $jenisBiaya->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
