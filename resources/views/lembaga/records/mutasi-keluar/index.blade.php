@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Mutasi Keluar Siswa</h5>
                <a href="{{ route('lembaga.records.mutasi-keluar.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    Tambah Mutasi Keluar
                </a>
            </div>
            <div class="card-body">
                @if($mutasiKeluar->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>Sekolah Tujuan</th>
                                    <th>Tanggal Mutasi</th>
                                    <th>Alasan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mutasiKeluar as $index => $mutasi)
                                    <tr>
                                        <td>{{ $mutasiKeluar->firstItem() + $index }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-3">
                                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                                        {{ substr($mutasi->siswa->nama, 0, 1) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $mutasi->siswa->nama }}</h6>
                                                    <small class="text-muted">{{ $mutasi->siswa->nisn ?? '-' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $mutasi->siswa->nis ?? '-' }}</td>
                                        <td>
                                            <div>
                                                <strong>{{ $mutasi->sekolah_tujuan }}</strong>
                                                @if($mutasi->alamat_sekolah_tujuan)
                                                    <br><small class="text-muted">{{ Str::limit($mutasi->alamat_sekolah_tujuan, 30) }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge bg-label-info">{{ $mutasi->alasan_mutasi }}</span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $mutasi->getStatusBadgeClass() }}">
                                                {{ $mutasi->getStatusLabel() }}
                                            </span>
                                            @if($mutasi->auto_processed)
                                                <br><small class="text-muted">Otomatis</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('lembaga.records.mutasi-keluar.show', [$lembaga->id, $mutasi->id]) }}">
                                                        <i class="bx bx-show me-1"></i> Detail
                                                    </a>
                                                    @if($mutasi->status_mutasi == 'pending')
                                                        <a class="dropdown-item" href="{{ route('lembaga.records.mutasi-keluar.edit', [$lembaga->id, $mutasi->id]) }}">
                                                            <i class="bx bx-edit me-1"></i> Edit
                                                        </a>
                                                        <div class="dropdown-divider"></div>
                                                        <form action="{{ route('lembaga.records.mutasi-keluar.destroy', [$lembaga->id, $mutasi->id]) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus data mutasi ini?')">
                                                                <i class="bx bx-trash me-1"></i> Hapus
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $mutasiKeluar->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bx bx-user-minus bx-lg text-muted"></i>
                        </div>
                        <h6 class="mb-1">Belum Ada Data Mutasi Keluar</h6>
                        <p class="text-muted mb-4">Belum ada siswa yang melakukan mutasi keluar dari {{ $lembaga->nama }}</p>
                        
                        <a href="{{ route('lembaga.records.mutasi-keluar.create', $lembaga->id) }}" class="btn btn-primary">
                            <i class="bx bx-plus me-1"></i>Tambah Mutasi Keluar Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
