@extends('layouts.app_sneat_lembaga')

@section('title', 'Penerimaan Siswa Baru')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Penerimaan Siswa Baru</h4>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <!-- Filter Section -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <form method="GET" action="{{ route('lembaga.penerimaan-siswa.index', ['lembaga' => $lembaga->id]) }}" id="filterForm">
                                <select name="status" class="form-control" onchange="document.getElementById('filterForm').submit();">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    <option value="menunggu_daftar_ulang" {{ request('status') == 'menunggu_daftar_ulang' ? 'selected' : '' }}>Menunggu Daftar Ulang</option>
                                </select>
                        </div>
                        <div class="col-md-3">
                                <select name="kelas_tujuan" class="form-control" onchange="document.getElementById('filterForm').submit();">
                                    <option value="">Semua Kelas</option>
                                    @foreach($kelasTujuanList as $kelas)
                                        <option value="{{ $kelas }}" {{ request('kelas_tujuan') == $kelas ? 'selected' : '' }}>
                                            {{ $kelas }}
                                        </option>
                                    @endforeach
                                </select>
                        </div>
                        <div class="col-md-4">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Cari nama atau NIK..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Cari</button>
                            </form>
                        </div>
                    </div>

                    <!-- Export Button -->
                    <div class="mb-3">
                        <a href="{{ route('lembaga.penerimaan-siswa.export', array_merge(['lembaga' => $lembaga->id], request()->query())) }}" 
                           class="btn btn-success">
                            <i class="fas fa-download"></i> Export CSV
                        </a>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5>{{ $pendaftaran->where('status_pendaftaran', 'pending')->count() }}</h5>
                                    <p class="mb-0">Pending</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>{{ $pendaftaran->where('status_pendaftaran', 'diterima')->count() }}</h5>
                                    <p class="mb-0">Diterima</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h5>{{ $pendaftaran->where('status_pendaftaran', 'ditolak')->count() }}</h5>
                                    <p class="mb-0">Ditolak</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>{{ $pendaftaran->where('status_pendaftaran', 'menunggu_daftar_ulang')->count() }}</h5>
                                    <p class="mb-0">Menunggu Daftar Ulang</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table Section -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <th>NIK</th>
                                    <th>Kelas Tujuan</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendaftaran as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->nama_lengkap }}</strong>
                                        <br><small class="text-muted">{{ $item->tempat_lahir }}, {{ $item->tanggal_lahir->format('d/m/Y') }}</small>
                                        <br><small class="text-muted">{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</small>
                                    </td>
                                    <td>{{ $item->nik }}</td>
                                    <td>{{ $item->kelas_tujuan }}</td>
                                    <td>{{ $item->tanggal_daftar->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($item->status_pendaftaran == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($item->status_pendaftaran == 'diterima')
                                            <span class="badge bg-success">Diterima</span>
                                        @elseif($item->status_pendaftaran == 'ditolak')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-info">Menunggu Daftar Ulang</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('lembaga.penerimaan-siswa.show', ['lembaga' => $lembaga->id, 'id' => $item->id]) }}" 
                                           class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada pendaftaran</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $pendaftaran->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
