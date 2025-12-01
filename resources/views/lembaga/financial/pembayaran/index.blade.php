@extends('layouts.app_sneat_lembaga')

@section('title', 'Daftar Pembayaran')

@section('page_title', 'Daftar Pembayaran')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Pembayaran</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Total Pembayaran</h6>
                            <h4 class="text-white mb-0">{{ $pembayarans->total() }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-primary rounded">
                                <i class="bx bx-credit-card"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Berhasil</h6>
                            <h4 class="text-white mb-0">{{ $pembayarans->getCollection()->where('status', 'berhasil')->count() }}</h4>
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
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Menunggu</h6>
                            <h4 class="text-white mb-0">{{ $pembayarans->getCollection()->where('status', 'menunggu')->count() }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-warning rounded">
                                <i class="bx bx-time-five"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Gagal</h6>
                            <h4 class="text-white mb-0">{{ $pembayarans->getCollection()->where('status', 'gagal')->count() }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-danger rounded">
                                <i class="bx bx-x-circle"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bx bx-credit-card me-2"></i>Riwayat Pembayaran
            </h5>
            <div class="d-flex gap-2">
                <!-- Search Form -->
                <form method="GET" class="d-flex">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama siswa..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bx bx-search"></i>
                        </button>
                        @if(request('search'))
                            <a href="{{ route('lembaga.financial.pembayaran.index', $lembaga->id) }}" 
                               class="btn btn-outline-secondary">
                                <i class="bx bx-x"></i>
                            </a>
                        @endif
                    </div>
                </form>
                
                <!-- Filter Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bx bx-filter me-1"></i> 
                        @if(request('status'))
                            {{ ucfirst(request('status')) }}
                        @else
                            Filter Status
                        @endif
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item {{ !request('status') ? 'active' : '' }}" 
                               href="{{ route('lembaga.financial.pembayaran.index', $lembaga->id) }}">Semua Status</a></li>
                        <li><a class="dropdown-item {{ request('status') == 'berhasil' ? 'active' : '' }}" 
                               href="?status=berhasil">Berhasil</a></li>
                        <li><a class="dropdown-item {{ request('status') == 'menunggu' ? 'active' : '' }}" 
                               href="?status=menunggu">Menunggu</a></li>
                        <li><a class="dropdown-item {{ request('status') == 'gagal' ? 'active' : '' }}" 
                               href="?status=gagal">Gagal</a></li>
                    </ul>
                </div>
                
                <!-- Export Button -->
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bx bx-export me-1"></i> Export
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="exportExcel()">
                            <i class="bx bx-file-export me-1"></i> Export Excel
                        </a></li>
                        <li><a class="dropdown-item" href="#" onclick="exportPDF()">
                            <i class="bx bx-file-doc me-1"></i> Export PDF
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="card-body">
            @if($pembayarans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>Siswa</th>
                                <th>Tagihan</th>
                                <th>Metode</th>
                                <th class="text-end">Jumlah</th>
                                <th>Status</th>
                                <th>Petugas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembayarans as $index => $pembayaran)
                                <tr>
                                    <td>{{ $pembayarans->firstItem() + $index }}</td>
                                    <td>
                                        <div>
                                            <strong>{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y') }}</strong>
                                        </div>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($pembayaran->created_at)->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <span class="avatar-initial rounded-circle bg-label-primary">
                                                    {{ substr($pembayaran->tagihan->siswa->nama ?? 'N', 0, 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <strong>{{ $pembayaran->tagihan->siswa->nama }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $pembayaran->tagihan->siswa->kelasRelation->nama ?? 'Tanpa Kelas' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('lembaga.financial.tagihan.show', [$lembaga->id, $pembayaran->tagihan->id]) }}" 
                                           class="text-primary">
                                            #{{ $pembayaran->tagihan->id }}
                                        </a>
                                        <br>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($pembayaran->tagihan->tanggal_tagihan)->format('d M Y') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-info">
                                            {{ ucfirst(str_replace('_', ' ', $pembayaran->metode_pembayaran)) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <strong>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $pembayaran->status == 'berhasil' ? 'success' : ($pembayaran->status == 'gagal' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($pembayaran->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $pembayaran->user->name ?? 'System' }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-horizontal-rounded"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                @if($pembayaran->status == 'berhasil')
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('lembaga.financial.pembayaran.kwitansi', [$lembaga->id, $pembayaran->id]) }}" target="_blank">
                                                            <i class="bx bx-receipt me-1"></i> Kwitansi
                                                        </a>
                                                    </li>
                                                @endif
                                                @if($pembayaran->bukti_bayar)
                                                    <li>
                                                        <a class="dropdown-item" href="{{ asset('storage/' . $pembayaran->bukti_bayar) }}" target="_blank">
                                                            <i class="bx bx-file me-1"></i> Bukti Bayar
                                                        </a>
                                                    </li>
                                                @endif
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('lembaga.financial.pembayaran.show', [$lembaga->id, $pembayaran->id]) }}">
                                                        <i class="bx bx-show me-1"></i> Detail
                                                    </a>
                                                </li>
                                                @if($pembayaran->status == 'menunggu')
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <button class="dropdown-item text-success" onclick="updateStatus({{ $pembayaran->id }}, 'berhasil')">
                                                            <i class="bx bx-check me-1"></i> Konfirmasi
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button class="dropdown-item text-danger" onclick="updateStatus({{ $pembayaran->id }}, 'gagal')">
                                                            <i class="bx bx-x me-1"></i> Tolak
                                                        </button>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <small class="text-muted">
                            Menampilkan {{ $pembayarans->firstItem() }} - {{ $pembayarans->lastItem() }} 
                            dari {{ $pembayarans->total() }} pembayaran
                        </small>
                    </div>
                    {{ $pembayarans->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bx bx-credit-card" style="font-size: 72px; color: #d3d3d3;"></i>
                    </div>
                    <h6 class="text-muted">Belum Ada Pembayaran</h6>
                    <p class="text-muted">Pembayaran akan muncul di sini setelah siswa melakukan pembayaran tagihan.</p>
                    <a href="{{ route('lembaga.financial.tagihan.index', $lembaga->id) }}" class="btn btn-primary">
                        <i class="bx bx-receipt me-1"></i> Lihat Tagihan
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateStatus(pembayaranId, status) {
        const statusText = status === 'berhasil' ? 'dikonfirmasi' : 'ditolak';
        
        if (confirm(`Apakah Anda yakin ingin ${statusText} pembayaran ini?`)) {
            // TODO: Implement AJAX call to update status
            // For now, we'll use a simple form submission
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/lembaga/{{ $lembaga->id }}/financial/pembayaran/${pembayaranId}/update-status`;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'PATCH';
            
            const statusField = document.createElement('input');
            statusField.type = 'hidden';
            statusField.name = 'status';
            statusField.value = status;
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            form.appendChild(statusField);
            
            document.body.appendChild(form);
            form.submit();
        }
    }

    function exportExcel() {
        window.location.href = '{{ route("lembaga.financial.pembayaran.index", $lembaga->id) }}?export=excel';
    }

    function exportPDF() {
        window.location.href = '{{ route("lembaga.financial.pembayaran.index", $lembaga->id) }}?export=pdf';
    }

    // Auto-refresh every 30 seconds for pending payments
    @if($pembayarans->where('status', 'menunggu')->count() > 0)
        setInterval(function() {
            if (document.visibilityState === 'visible') {
                location.reload();
            }
        }, 30000);
    @endif
</script>
@endsection
