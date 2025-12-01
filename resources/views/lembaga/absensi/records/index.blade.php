@extends('layouts.app_sneat_lembaga')

@section('title', 'Data Absensi Siswa')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold py-3 mb-2">
                <span class="text-muted fw-light">Absensi /</span> Data Absensi Siswa
            </h4>
        </div>
        <div>
            <a href="{{ route('lembaga.absensi.dashboard', $lembaga) }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Filter Data</h5>
            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                <i class="fas fa-filter"></i> Filter
            </button>
        </div>
        <div class="collapse" id="filterCollapse">
            <div class="card-body">
                <form method="GET" action="{{ route('lembaga.absensi.records.index', $lembaga) }}">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Dari</label>
                            <input type="date" class="form-control" name="tanggal_dari" value="{{ request('tanggal_dari') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Sampai</label>
                            <input type="date" class="form-control" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="">Semua Status</option>
                                <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                <option value="sakit" {{ request('status') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="izin" {{ request('status') === 'izin' ? 'selected' : '' }}>Izin</option>
                                <option value="alpha" {{ request('status') === 'alpha' ? 'selected' : '' }}>Alpha</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Metode</label>
                            <select class="form-select" name="metode_absen">
                                <option value="">Semua Metode</option>
                                <option value="qr_code" {{ request('metode_absen') === 'qr_code' ? 'selected' : '' }}>QR Code</option>
                                <option value="manual" {{ request('metode_absen') === 'manual' ? 'selected' : '' }}>Manual</option>
                                <option value="otomatis" {{ request('metode_absen') === 'otomatis' ? 'selected' : '' }}>Otomatis</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Cari</label>
                            <input type="text" class="form-control" name="search" placeholder="Nama siswa..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="{{ route('lembaga.absensi.records.index', $lembaga) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Absensi Siswa</h5>
            <div>
                @if($records->count() > 0)
                    <a href="{{ route('lembaga.absensi.records.export', $lembaga) }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" 
                       class="btn btn-success btn-sm">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                @endif
            </div>
        </div>
        <div class="card-body">
            @if($records->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal & Waktu</th>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Session</th>
                                <th>Status</th>
                                <th>Metode</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($records as $index => $record)
                                <tr>
                                    <td>{{ $records->firstItem() + $index }}</td>
                                    <td>
                                        <small class="text-muted">{{ $record->waktu_absen->format('d/m/Y') }}</small><br>
                                        <strong>{{ $record->waktu_absen->format('H:i') }}</strong>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <span class="avatar-initial rounded-circle bg-label-primary">
                                                    {{ strtoupper(substr($record->siswa->nama_lengkap ?? $record->siswa->nama ?? 'N', 0, 1)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <strong>{{ $record->siswa->nama_lengkap }}</strong><br>
                                                <small class="text-muted">{{ $record->siswa->nisn }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $record->session->kelas->nama_kelas }}</td>
                                    <td>
                                        <small class="text-muted">{{ $record->session->mata_pelajaran }}</small><br>
                                        <small>{{ $record->session->jam_mulai }} - {{ $record->session->jam_selesai }}</small>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = [
                                                'hadir' => 'success',
                                                'terlambat' => 'warning',
                                                'sakit' => 'info',
                                                'izin' => 'secondary',
                                                'alpha' => 'danger'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusClass[$record->status] ?? 'secondary' }}">
                                            {{ ucfirst($record->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $metodeIcons = [
                                                'qr_code' => 'fas fa-qrcode',
                                                'manual' => 'fas fa-edit',
                                                'otomatis' => 'fas fa-robot'
                                            ];
                                        @endphp
                                        <i class="{{ $metodeIcons[$record->metode_absen] ?? 'fas fa-question' }}"></i>
                                        {{ ucfirst(str_replace('_', ' ', $record->metode_absen)) }}
                                    </td>
                                    <td>
                                        @if($record->keterangan)
                                            <small>{{ Str::limit($record->keterangan, 50) }}</small>
                                        @else
                                            <small class="text-muted">-</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('lembaga.absensi.records.show', [$lembaga, $record]) }}">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                                @if($record->metode_absen === 'manual')
                                                    <a class="dropdown-item" href="{{ route('lembaga.absensi.records.edit', [$lembaga, $record]) }}">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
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
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Menampilkan {{ $records->firstItem() }} - {{ $records->lastItem() }} dari {{ $records->total() }} data
                        </small>
                    </div>
                    <div>
                        {{ $records->appends(request()->query())->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                    <h5>Belum Ada Data Absensi</h5>
                    <p class="text-muted">Data absensi siswa akan muncul di sini setelah ada aktivitas absensi.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Summary Card -->
    @if($records->count() > 0)
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="fw-bold">{{ $summary['hadir'] ?? 0 }}</h4>
                                <span>Hadir</span>
                            </div>
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="fw-bold">{{ $summary['terlambat'] ?? 0 }}</h4>
                                <span>Terlambat</span>
                            </div>
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="fw-bold">{{ $summary['sakit'] ?? 0 }}</h4>
                                <span>Sakit</span>
                            </div>
                            <i class="fas fa-thermometer-half fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="fw-bold">{{ $summary['alpha'] ?? 0 }}</h4>
                                <span>Alpha</span>
                            </div>
                            <i class="fas fa-times-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit filter when date changes
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        input.addEventListener('change', function() {
            this.form.submit();
        });
    });
    
    // Auto-submit filter when select changes
    const selectInputs = document.querySelectorAll('select[name="status"], select[name="metode_absen"]');
    selectInputs.forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });
});
</script>
@endpush
