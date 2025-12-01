@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    @if($kelasGrouped->count() > 0)
    <div class="col-md-12 mb-4">
        <div class="row">
            @foreach($kelasGrouped as $tingkat => $kelasList)
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <div class="avatar avatar-lg bg-primary text-white rounded-circle mx-auto mb-2">
                                <span class="fw-bold">{{ $tingkat }}</span>
                            </div>
                            <h6 class="card-title mb-1">{{ $tingkatNames[$tingkat] ?? "Tingkat $tingkat" }}</h6>
                            <div class="d-flex justify-content-center gap-3">
                                <div class="text-center">
                                    <div class="fw-bold text-primary">{{ $kelasList->count() }}</div>
                                    <small class="text-muted">Kelas</small>
                                </div>
                                <div class="text-center">
                                    <div class="fw-bold text-success">{{ $kelasList->sum('jumlah_siswa') }}</div>
                                    <small class="text-muted">Siswa</small>
                                </div>
                                <div class="text-center">
                                    <div class="fw-bold text-info">{{ $kelasList->sum('kapasitas') }}</div>
                                    <small class="text-muted">Kapasitas</small>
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
                <h5 class="mb-0">Data Kelas per Tingkat</h5>
                <a href="{{ route('lembaga.academic.kelas.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    Tambah Kelas
                </a>
            </div>
            <div class="card-body">
                @if($kelasGrouped->count() > 0)
                    @foreach($kelasGrouped as $tingkat => $kelasList)
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">
                                    <span class="badge bg-primary me-2">{{ $tingkatNames[$tingkat] ?? "Tingkat $tingkat" }}</span>
                                    <span class="text-muted">
                                        ({{ $kelasList->count() }} kelas, {{ $kelasList->sum('jumlah_siswa') }} siswa)
                                    </span>
                                </h6>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Kelas</th>
                                            <th>Jurusan</th>
                                            <th>Tahun Ajaran</th>
                                            <th>Wali Kelas</th>
                                            <th>Kapasitas</th>
                                            <th>Jumlah Siswa</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($kelasList as $index => $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <strong>{{ $item->nama }}</strong>
                                                </td>
                                                <td>
                                                    @if($item->jurusan)
                                                        <span class="badge bg-info">{{ $item->jurusan }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>{{ $item->tahunAjaran->nama ?? '-' }}</td>
                                                <td>{{ $item->guruWali->name ?? '-' }}</td>
                                                <td>{{ $item->kapasitas ?? 0 }}</td>
                                                <td>
                                                    <span class="badge {{ $item->jumlah_siswa >= $item->kapasitas ? 'bg-danger' : 'bg-success' }}">
                                                        {{ $item->jumlah_siswa ?? 0 }}
                                                    </span>
                                                    @if($item->kapasitas > 0)
                                                        <div class="progress mt-1" style="height: 4px;">
                                                            @php
                                                                $percentage = ($item->jumlah_siswa / $item->kapasitas) * 100;
                                                            @endphp
                                                            <div class="progress-bar {{ $percentage >= 100 ? 'bg-danger' : ($percentage >= 80 ? 'bg-warning' : 'bg-success') }}" 
                                                                 style="width: {{ min(100, $percentage) }}%"></div>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($item->status)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                            <i class="bx bx-dots-vertical-rounded"></i>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="{{ route('lembaga.academic.kelas.show', ['lembaga' => $lembaga->id, 'kela' => $item->id]) }}">
                                                                <i class="bx bx-show me-1"></i> Detail
                                                            </a>
                                                            <a class="dropdown-item" href="{{ route('lembaga.academic.kelas.edit', ['lembaga' => $lembaga->id, 'kela' => $item->id]) }}">
                                                                <i class="bx bx-edit-alt me-1"></i> Edit
                                                            </a>
                                                            <form action="{{ route('lembaga.academic.kelas.destroy', ['lembaga' => $lembaga->id, 'kela' => $item->id]) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?{{ $item->jumlah_siswa > 0 ? ' Kelas ini memiliki ' . $item->jumlah_siswa . ' siswa!' : '' }}')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger">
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
                        
                        @if(!$loop->last)
                            <hr class="my-4">
                        @endif
                    @endforeach
                @else
                    <div class="text-center py-5">
                        <div class="d-flex flex-column align-items-center">
                            <i class="bx bx-book-content bx-lg text-muted mb-3"></i>
                            <h6 class="text-muted mb-2">Belum ada data kelas</h6>
                            <p class="text-muted mb-3">Mulai dengan membuat kelas pertama untuk lembaga ini</p>
                            <a href="{{ route('lembaga.academic.kelas.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                                <i class="bx bx-plus me-1"></i>
                                Tambah Kelas Pertama
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
