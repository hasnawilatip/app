@extends('layouts.app')

@section('title', 'Manajemen Jenjang')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title mb-0">
                                <i class="mdi mdi-school-outline"></i> Manajemen Jenjang Pendidikan
                            </h4>
                            <p class="text-muted mb-0">Kelola jenjang pendidikan (MI, MTS, MA)</p>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('jenjang.create') }}" class="btn btn-primary">
                                <i class="mdi mdi-plus"></i> Tambah Jenjang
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

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th width="80">#</th>
                                    <th>Kode</th>
                                    <th>Nama Jenjang</th>
                                    <th>Tingkat Kelas</th>
                                    <th>Jurusan</th>
                                    <th>Ujian Nasional</th>
                                    <th>Lembaga</th>
                                    <th>Status</th>
                                    <th width="200">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jenjang as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $item->kode }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $item->nama }}</strong><br>
                                        <small class="text-muted">{{ $item->nama_lengkap }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            Kelas {{ $item->tingkat_awal }} - {{ $item->tingkat_akhir }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($item->has_jurusan)
                                            <span class="badge bg-success">
                                                <i class="mdi mdi-check"></i> Ada
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="mdi mdi-minus"></i> Tidak Ada
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->has_ujian_nasional)
                                            <span class="badge bg-warning text-dark">
                                                <i class="mdi mdi-check"></i> Ada
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="mdi mdi-minus"></i> Tidak Ada
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-outline-primary">
                                            {{ $item->lembaga->count() }} Lembaga
                                        </span>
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
                                            <a href="{{ route('jenjang.show', $item) }}" 
                                               class="btn btn-info btn-sm" 
                                               title="Lihat Detail">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                            <a href="{{ route('jenjang.edit', $item) }}" 
                                               class="btn btn-warning btn-sm" 
                                               title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </a>
                                            
                                            <!-- Toggle Status -->
                                            <form action="{{ route('jenjang.toggle-status', $item) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        class="btn btn-{{ $item->is_active ? 'secondary' : 'success' }} btn-sm"
                                                        title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                        onclick="return confirm('Yakin ingin {{ $item->is_active ? 'menonaktifkan' : 'mengaktifkan' }} jenjang ini?')">
                                                    <i class="mdi mdi-{{ $item->is_active ? 'pause' : 'play' }}"></i>
                                                </button>
                                            </form>

                                            @if($item->lembaga->count() == 0)
                                            <!-- Delete (only if not used) -->
                                            <form action="{{ route('jenjang.destroy', $item) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-danger btn-sm"
                                                        title="Hapus"
                                                        onclick="return confirm('Yakin ingin menghapus jenjang {{ $item->nama }}?')">
                                                    <i class="mdi mdi-delete"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="mdi mdi-school-outline display-4 text-muted"></i>
                                            <h5 class="mt-3">Belum Ada Data Jenjang</h5>
                                            <p class="text-muted">Silakan tambah jenjang pendidikan terlebih dahulu.</p>
                                            <a href="{{ route('jenjang.create') }}" class="btn btn-primary">
                                                <i class="mdi mdi-plus"></i> Tambah Jenjang
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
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
</style>
@endsection
