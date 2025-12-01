@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Mutasi Masuk Siswa</h5>
                <a href="{{ route('lembaga.records.mutasi-masuk.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    Tambah Mutasi Masuk
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($mutasiMasuk->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>NISN</th>
                                    <th>NIS Baru</th>
                                    <th>Sekolah Asal</th>
                                    <th>Kelas Tujuan</th>
                                    <th>Tgl Mutasi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mutasiMasuk as $index => $mutasi)
                                <tr>
                                    <td>{{ $mutasiMasuk->firstItem() + $index }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-xs me-2">
                                                <span class="avatar-initial rounded-circle bg-label-primary">
                                                    {{ substr($mutasi->nama_siswa, 0, 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <strong>{{ $mutasi->nama_siswa }}</strong>
                                                @if($mutasi->siswa)
                                                    <small class="d-block text-success">
                                                        <i class="bx bx-check-circle"></i> Sudah terdaftar
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $mutasi->nisn }}</td>
                                    <td>
                                        @if($mutasi->nis_baru)
                                            <span class="badge bg-label-info">{{ $mutasi->nis_baru }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $mutasi->sekolah_asal }}</td>
                                    <td>
                                        @if($mutasi->kelasTujuan)
                                            {{ $mutasi->kelasTujuan->nama_kelas }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->format('d/m/Y') }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($mutasi->status_mutasi) {
                                                'menunggu_verifikasi' => 'bg-label-warning',
                                                'diterima' => 'bg-label-success',
                                                'ditolak' => 'bg-label-danger',
                                                default => 'bg-label-secondary'
                                            };
                                            $statusText = match($mutasi->status_mutasi) {
                                                'menunggu_verifikasi' => 'Menunggu',
                                                'diterima' => 'Diterima',
                                                'ditolak' => 'Ditolak',
                                                default => $mutasi->status_mutasi
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('lembaga.records.mutasi-masuk.show', [$lembaga->id, $mutasi->id]) }}">
                                                    <i class="bx bx-show me-1"></i> Detail
                                                </a>
                                                <a class="dropdown-item" href="{{ route('lembaga.records.mutasi-masuk.edit', [$lembaga->id, $mutasi->id]) }}">
                                                    <i class="bx bx-edit me-1"></i> Edit
                                                </a>
                                                @if($mutasi->status_mutasi === 'menunggu_verifikasi')
                                                    <div class="dropdown-divider"></div>
                                                    <form method="POST" action="{{ route('lembaga.records.mutasi-masuk.verify', [$lembaga->id, $mutasi->id]) }}" class="d-inline">
                                                        @csrf
                                                        <input type="hidden" name="status" value="diterima">
                                                        <button type="submit" class="dropdown-item text-success" onclick="return confirm('Setujui mutasi masuk ini?')">
                                                            <i class="bx bx-check me-1"></i> Setujui
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('lembaga.records.mutasi-masuk.verify', [$lembaga->id, $mutasi->id]) }}" class="d-inline">
                                                        @csrf
                                                        <input type="hidden" name="status" value="ditolak">
                                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Tolak mutasi masuk ini?')">
                                                            <i class="bx bx-x me-1"></i> Tolak
                                                        </button>
                                                    </form>
                                                @endif
                                                <div class="dropdown-divider"></div>
                                                <form method="POST" action="{{ route('lembaga.records.mutasi-masuk.destroy', [$lembaga->id, $mutasi->id]) }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Hapus data mutasi masuk ini?')">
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

                    <div class="d-flex justify-content-center mt-3">
                        {{ $mutasiMasuk->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bx bx-user-plus bx-lg text-muted"></i>
                        </div>
                        <h6 class="mb-1">Belum Ada Data Mutasi Masuk</h6>
                        <p class="text-muted mb-4">Belum ada siswa yang pindah masuk ke lembaga ini</p>
                        
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <div class="alert alert-info">
                                    <h6><i class="bx bx-info-circle me-2"></i>Tentang Mutasi Masuk</h6>
                                    <p class="mb-0">Fitur ini untuk mengelola:</p>
                                    <ul class="text-start mt-2 mb-0">
                                        <li>Registrasi siswa pindahan dari sekolah lain</li>
                                        <li>Auto-generate NIS untuk siswa baru</li>
                                        <li>Otomatis masuk ke Buku Induk siswa</li>
                                        <li>Verifikasi dokumen mutasi</li>
                                        <li>Penempatan kelas sesuai tingkat</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <a href="{{ route('lembaga.records.mutasi-masuk.create', $lembaga->id) }}" class="btn btn-primary">
                            <i class="bx bx-plus"></i> Tambah Mutasi Masuk
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.avatar-xs {
    width: 32px;
    height: 32px;
}
</style>
@endpush
@endsection
