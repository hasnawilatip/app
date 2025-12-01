@extends('layouts.app_sneat_lembaga')

@section('title', 'Daftar Tagihan')

@section('page_title', 'Daftar Tagihan')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tagihan</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Total Tagihan</h6>
                            <h4 class="text-white mb-0">{{ $tagihan->total() }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-primary rounded">
                                <i class="bx bx-receipt"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Baru</h6>
                            <h4 class="text-white mb-0">{{ $tagihan->where('status', 'baru')->count() }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-info rounded">
                                <i class="bx bx-plus-circle"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Angsur</h6>
                            <h4 class="text-white mb-0">{{ $tagihan->where('status', 'angsur')->count() }}</h4>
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
        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Lunas</h6>
                            <h4 class="text-white mb-0">{{ $tagihan->where('status', 'lunas')->count() }}</h4>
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
    </div>

    <!-- Main Card -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bx bx-receipt me-2"></i>Daftar Tagihan
            </h5>
            <a href="{{ route('lembaga.financial.tagihan.create', $lembaga->id) }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Tambah Tagihan
            </a>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($tagihan->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Tanggal Tagihan</th>
                                <th>Jatuh Tempo</th>
                                <th>Total Biaya</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tagihan as $index => $item)
                                <tr>
                                    <td>{{ $tagihan->firstItem() + $index }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <span class="avatar-initial rounded-circle bg-label-primary">
                                                    {{ substr($item->siswa->nama, 0, 1) }}
                                                </span>
                                            </div>
                                            <span>{{ $item->siswa->nama }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $item->siswa->kelasRelation->nama ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_tagihan)->format('d/m/Y') }}</td>
                                    <td>
                                        @php
                                            $jatuhTempo = \Carbon\Carbon::parse($item->tanggal_jatuh_tempo);
                                            $today = \Carbon\Carbon::now();
                                            $isOverdue = $jatuhTempo->isPast() && $item->status != 'lunas';
                                        @endphp
                                        <span class="badge bg-label-{{ $isOverdue ? 'danger' : 'secondary' }}">
                                            {{ $jatuhTempo->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $totalBiaya = $item->tagihanDetails->sum('jumlah');
                                        @endphp
                                        <strong>Rp {{ number_format($totalBiaya, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        @if($item->status == 'lunas')
                                            <span class="badge bg-success">Lunas</span>
                                        @elseif($item->status == 'belum_lunas')
                                            <span class="badge bg-warning">Belum Lunas</span>
                                        @elseif($item->status == 'baru')
                                            <span class="badge bg-info">Baru</span>
                                        @else
                                            <span class="badge bg-secondary">Sebagian</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('lembaga.financial.tagihan.show', [$lembaga->id, $item->id]) }}">
                                                    <i class="bx bx-show me-1"></i> Lihat
                                                </a>
                                                <a class="dropdown-item" href="{{ route('lembaga.financial.tagihan.edit', [$lembaga->id, $item->id]) }}">
                                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <form action="{{ route('lembaga.financial.tagihan.destroy', [$lembaga->id, $item->id]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus tagihan ini?')">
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

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $tagihan->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="avatar avatar-xl mx-auto mb-3">
                        <span class="avatar-initial rounded-circle bg-label-secondary">
                            <i class="bx bx-receipt bx-lg"></i>
                        </span>
                    </div>
                    <h6 class="mb-2">Belum ada data tagihan</h6>
                    <p class="text-muted mb-4">Mulai dengan menambahkan tagihan pertama untuk siswa</p>
                    <a href="{{ route('lembaga.financial.tagihan.create', $lembaga->id) }}" class="btn btn-primary">
                        <i class="bx bx-plus"></i> Tambah Tagihan
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>
@endsection
