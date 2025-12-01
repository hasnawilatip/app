@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    @if($mataPelajaranGrouped->count() > 0)
    <div class="col-md-12 mb-4">
        <div class="row">
            @foreach($mataPelajaranGrouped as $jenis => $mataPelajaranList)
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <div class="avatar avatar-lg bg-info text-white rounded-circle mx-auto mb-2">
                                <span class="fw-bold">{{ substr($jenis, 0, 1) }}</span>
                            </div>
                            <h6 class="card-title mb-1">{{ $jenis }}</h6>
                            <div class="d-flex justify-content-center gap-3">
                                <div class="text-center">
                                    <div class="fw-bold text-primary">{{ $mataPelajaranList->count() }}</div>
                                    <small class="text-muted">Mata Pelajaran</small>
                                </div>
                                <div class="text-center">
                                    <div class="fw-bold text-success">{{ $mataPelajaranList->where('status', true)->count() }}</div>
                                    <small class="text-muted">Aktif</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Mata Pelajaran per Jenis</h5>
                <a href="{{ route('lembaga.academic.mata-pelajaran.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    Tambah Mata Pelajaran
                </a>
            </div>
            <div class="card-body">
                @if($mataPelajaranGrouped->count() > 0)
                    @foreach($mataPelajaranGrouped as $jenis => $mataPelajaranList)
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">
                                    <span class="badge bg-info me-2">{{ $jenis }}</span>
                                    <span class="text-muted">
                                        ({{ $mataPelajaranList->count() }} mata pelajaran)
                                    </span>
                                </h6>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Mata Pelajaran</th>
                                            <th>Kode</th>
                                            <th>Jam/Minggu</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($mataPelajaranList as $index => $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <strong>{{ $item->nama }}</strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $item->kode }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">{{ $item->jam_per_minggu }} jam</span>
                                                </td>
                                                <td>
                                                    @if($item->status)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-danger">Tidak Aktif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                            <i class="bx bx-dots-vertical-rounded"></i>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="{{ route('lembaga.academic.mata-pelajaran.show', [$lembaga->id, $item->id]) }}">
                                                                <i class="bx bx-show me-1"></i> Detail
                                                            </a>
                                                            <a class="dropdown-item" href="{{ route('lembaga.academic.mata-pelajaran.edit', [$lembaga->id, $item->id]) }}">
                                                                <i class="bx bx-edit me-1"></i> Edit
                                                            </a>
                                                            <div class="dropdown-divider"></div>
                                                            <form action="{{ route('lembaga.academic.mata-pelajaran.destroy', [$lembaga->id, $item->id]) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus mata pelajaran {{ $item->nama }}?')">
                                                                    <i class="bx bx-trash me-1"></i> Hapus
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bx bx-book bx-lg text-muted"></i>
                        </div>
                        <h6 class="mb-1">Belum ada mata pelajaran</h6>
                        <p class="text-muted mb-4">Mulai dengan menambahkan mata pelajaran pertama untuk lembaga ini</p>
                        <a href="{{ route('lembaga.academic.mata-pelajaran.create', $lembaga->id) }}" class="btn btn-primary">
                            <i class="bx bx-plus"></i> Tambah Mata Pelajaran
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
