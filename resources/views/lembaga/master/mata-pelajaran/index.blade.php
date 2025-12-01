@extends('layouts.app')

@section('title', 'Manajemen Mata Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title mb-0">
                                <i class="mdi mdi-book-outline"></i> Manajemen Mata Pelajaran
                            </h4>
                            <p class="text-muted mb-0">Kelola mata pelajaran untuk berbagai jenjang pendidikan</p>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('mata-pelajaran.create') }}" class="btn btn-primary">
                                <i class="mdi mdi-plus"></i> Tambah Mata Pelajaran
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="mdi mdi-check-circle-outline"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="mdi mdi-alert-circle-outline"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Filter Section -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <form method="GET" action="{{ route('mata-pelajaran.index') }}" class="row g-3">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Cari nama/kode mata pelajaran..." 
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <select name="kategori" class="form-select">
                                        <option value="">Semua Kategori</option>
                                        <option value="Umum" {{ request('kategori') == 'Umum' ? 'selected' : '' }}>Umum</option>
                                        <option value="Agama" {{ request('kategori') == 'Agama' ? 'selected' : '' }}>Agama</option>
                                        <option value="Peminatan" {{ request('kategori') == 'Peminatan' ? 'selected' : '' }}>Peminatan</option>
                                        <option value="Muatan Lokal" {{ request('kategori') == 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="kelompok" class="form-select">
                                        <option value="">Semua Kelompok</option>
                                        <option value="A" {{ request('kelompok') == 'A' ? 'selected' : '' }}>Kelompok A</option>
                                        <option value="B" {{ request('kelompok') == 'B' ? 'selected' : '' }}>Kelompok B</option>
                                        <option value="C" {{ request('kelompok') == 'C' ? 'selected' : '' }}>Kelompok C</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="jenjang_id" class="form-select">
                                        <option value="">Semua Jenjang</option>
                                        @foreach($jenjangs as $jenjang)
                                            <option value="{{ $jenjang->id }}" {{ request('jenjang_id') == $jenjang->id ? 'selected' : '' }}>
                                                {{ $jenjang->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="submit" class="btn btn-outline-primary w-100">
                                        <i class="mdi mdi-magnify"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th width="80">#</th>
                                    <th>Kode</th>
                                    <th>Nama Mata Pelajaran</th>
                                    <th>Kategori</th>
                                    <th>Kelompok</th>
                                    <th>Jenjang</th>
                                    <th>Wajib</th>
                                    <th>Status</th>
                                    <th width="200">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mataPelajaran as $item)
                                <tr>
                                    <td>{{ $loop->iteration + ($mataPelajaran->currentPage() - 1) * $mataPelajaran->perPage() }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $item->kode }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $item->nama }}</strong>
                                        @if($item->deskripsi)
                                            <br><small class="text-muted">{{ Str::limit($item->deskripsi, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $item->kategori }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">Kelompok {{ $item->kelompok }}</span>
                                    </td>
                                    <td>
                                        @foreach($item->jenjang as $jenjang)
                                            <span class="badge bg-outline-primary mb-1">
                                                {{ $jenjang->nama }}
                                                <small>({{ $jenjang->pivot->jam_per_minggu }} jam/minggu)</small>
                                            </span>
                                            @if(!$loop->last)<br>@endif
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($item->is_wajib)
                                            <span class="badge bg-warning text-dark">
                                                <i class="mdi mdi-check"></i> Wajib
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="mdi mdi-minus"></i> Pilihan
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->is_active)
                                            <span class="badge bg-success">
                                                <i class="mdi mdi-check-circle"></i> Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="mdi mdi-close-circle"></i> Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('mata-pelajaran.show', $item) }}" 
                                               class="btn btn-info btn-sm" 
                                               title="Lihat Detail">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                            <a href="{{ route('mata-pelajaran.edit', $item) }}" 
                                               class="btn btn-warning btn-sm" 
                                               title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </a>
                                            
                                            <!-- Toggle Status -->
                                            <form action="{{ route('mata-pelajaran.toggle-status', $item) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        class="btn btn-{{ $item->is_active ? 'secondary' : 'success' }} btn-sm"
                                                        title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                        onclick="return confirm('Yakin ingin {{ $item->is_active ? 'menonaktifkan' : 'mengaktifkan' }} mata pelajaran ini?')">
                                                    <i class="mdi mdi-{{ $item->is_active ? 'pause' : 'play' }}"></i>
                                                </button>
                                            </form>

                                            <!-- Delete -->
                                            <form action="{{ route('mata-pelajaran.destroy', $item) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-danger btn-sm"
                                                        title="Hapus"
                                                        onclick="return confirm('Yakin ingin menghapus mata pelajaran {{ $item->nama }}?')">
                                                    <i class="mdi mdi-delete"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="mdi mdi-book-outline display-4 text-muted"></i>
                                            <h5 class="mt-3">Belum Ada Data Mata Pelajaran</h5>
                                            <p class="text-muted">Silakan tambah mata pelajaran terlebih dahulu.</p>
                                            <a href="{{ route('mata-pelajaran.create') }}" class="btn btn-primary">
                                                <i class="mdi mdi-plus"></i> Tambah Mata Pelajaran
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($mataPelajaran->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $mataPelajaran->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.empty-state {
    padding: 2rem;
}
.badge {
    font-size: 0.75rem;
}
.btn-group .btn {
    margin-right: 2px;
}
.btn-group .btn:last-child {
    margin-right: 0;
}
.badge.bg-outline-primary {
    color: #0d6efd;
    border: 1px solid #0d6efd;
    background-color: transparent;
}
</style>
@endsection
