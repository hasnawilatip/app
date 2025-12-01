@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Pembayaran')

@section('page_title', 'Detail Pembayaran')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('lembaga.financial.pembayaran.index', $lembaga->id) }}">Pembayaran</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail #{{ $pembayaran->id }}</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- Payment Information -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-credit-card me-2"></i>Informasi Pembayaran
                    </h5>
                    <div class="d-flex gap-2">
                        @if($pembayaran->status == 'berhasil')
                            <a href="{{ route('lembaga.financial.pembayaran.kwitansi', [$lembaga->id, $pembayaran->id]) }}" 
                               target="_blank" class="btn btn-sm btn-primary">
                                <i class="bx bx-receipt me-1"></i> Cetak Kwitansi
                            </a>
                        @endif
                        @if($pembayaran->status == 'menunggu')
                            <button class="btn btn-sm btn-success" onclick="updateStatus('berhasil')">
                                <i class="bx bx-check me-1"></i> Konfirmasi
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="updateStatus('gagal')">
                                <i class="bx bx-x me-1"></i> Tolak
                            </button>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold">ID Pembayaran:</td>
                                    <td>#{{ $pembayaran->id }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Bayar:</td>
                                    <td>{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Metode Pembayaran:</td>
                                    <td>
                                        <span class="badge bg-label-info">
                                            {{ ucfirst(str_replace('_', ' ', $pembayaran->metode_pembayaran)) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Jumlah Dibayar:</td>
                                    <td>
                                        <h6 class="text-success mb-0">
                                            Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                        </h6>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status:</td>
                                    <td>
                                        <span class="badge bg-{{ $pembayaran->status == 'berhasil' ? 'success' : ($pembayaran->status == 'gagal' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($pembayaran->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold">Dibuat Tanggal:</td>
                                    <td>{{ $pembayaran->created_at->format('d F Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Dibuat Oleh:</td>
                                    <td>{{ $pembayaran->user->name ?? 'System' }}</td>
                                </tr>
                                @if($pembayaran->confirmed_at)
                                    <tr>
                                        <td class="fw-bold">Dikonfirmasi:</td>
                                        <td>{{ \Carbon\Carbon::parse($pembayaran->confirmed_at)->format('d F Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Dikonfirmasi Oleh:</td>
                                        <td>{{ $pembayaran->confirmedBy->name ?? 'System' }}</td>
                                    </tr>
                                @endif
                                @if($pembayaran->bukti_bayar)
                                    <tr>
                                        <td class="fw-bold">Bukti Bayar:</td>
                                        <td>
                                            <a href="{{ asset('storage/' . $pembayaran->bukti_bayar) }}" 
                                               target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bx bx-file me-1"></i> Lihat File
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tagihan Information -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bx bx-receipt me-2"></i>Informasi Tagihan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-1">
                                <a href="{{ route('lembaga.financial.tagihan.show', [$lembaga->id, $pembayaran->tagihan->id]) }}" 
                                   class="text-primary">
                                    Tagihan #{{ $pembayaran->tagihan->id }}
                                </a>
                            </h6>
                            <small class="text-muted">
                                Tanggal: {{ \Carbon\Carbon::parse($pembayaran->tagihan->tanggal_tagihan)->format('d F Y') }}
                            </small>
                        </div>
                        <span class="badge bg-{{ $pembayaran->tagihan->status == 'lunas' ? 'success' : ($pembayaran->tagihan->status == 'angsur' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($pembayaran->tagihan->status) }}
                        </span>
                    </div>

                    <!-- Tagihan Details -->
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Jenis Biaya</th>
                                    <th class="text-end">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pembayaran->tagihan->tagihanDetails as $detail)
                                    <tr>
                                        <td>{{ $detail->nama_biaya }}</td>
                                        <td class="text-end">
                                            Rp {{ number_format($detail->jumlah, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th>Total Tagihan</th>
                                    <th class="text-end">
                                        Rp {{ number_format($pembayaran->tagihan->tagihanDetails->sum('jumlah'), 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Payment Progress -->
                    @php
                        $totalTagihan = $pembayaran->tagihan->tagihanDetails->sum('jumlah');
                        $totalDibayar = $pembayaran->tagihan->pembayaran()
                            ->where('status', 'berhasil')
                            ->sum('jumlah_bayar');
                        $sisa = $totalTagihan - $totalDibayar;
                        $persentase = $totalTagihan > 0 ? ($totalDibayar / $totalTagihan) * 100 : 0;
                    @endphp
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Progress Pembayaran</span>
                            <span class="fw-bold">{{ number_format($persentase, 1) }}%</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-{{ $persentase == 100 ? 'success' : 'primary' }}" 
                                 style="width: {{ $persentase }}%"></div>
                        </div>
                        <div class="row text-center">
                            <div class="col-4">
                                <small class="text-muted">Total Tagihan</small>
                                <div class="fw-bold">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Sudah Dibayar</small>
                                <div class="fw-bold text-success">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Sisa</small>
                                <div class="fw-bold text-{{ $sisa > 0 ? 'danger' : 'success' }}">
                                    Rp {{ number_format($sisa, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Information -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bx bx-user me-2"></i>Informasi Siswa
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="avatar avatar-xl mx-auto mb-3">
                        <span class="avatar-initial rounded-circle bg-label-primary" style="font-size: 2rem;">
                            {{ substr($pembayaran->tagihan->siswa->nama ?? 'N', 0, 1) }}
                        </span>
                    </div>
                    <h6 class="mb-1">{{ $pembayaran->tagihan->siswa->nama }}</h6>
                    <p class="text-muted mb-3">{{ $pembayaran->tagihan->siswa->kelasRelation->nama ?? 'Tanpa Kelas' }}</p>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h6 class="mb-0">{{ $pembayaran->tagihan->siswa->nisn ?? '-' }}</h6>
                                <small class="text-muted">NISN</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h6 class="mb-0">{{ $pembayaran->tagihan->siswa->nis ?? '-' }}</h6>
                            <small class="text-muted">NIS</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment History for this Tagihan -->
            @if($pembayaran->tagihan->pembayaran->count() > 1)
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bx bx-history me-2"></i>Riwayat Pembayaran Tagihan Ini
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @foreach($pembayaran->tagihan->pembayaran()->latest()->get() as $payment)
                                <div class="list-group-item {{ $payment->id == $pembayaran->id ? 'bg-light' : '' }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">
                                                @if($payment->id == $pembayaran->id)
                                                    <i class="bx bx-arrow-back me-1 text-primary"></i>
                                                @endif
                                                Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}
                                            </h6>
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d M Y') }} - 
                                                {{ ucfirst(str_replace('_', ' ', $payment->metode_pembayaran)) }}
                                            </small>
                                        </div>
                                        <span class="badge bg-{{ $payment->status == 'berhasil' ? 'success' : ($payment->status == 'gagal' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateStatus(status) {
        const statusText = status === 'berhasil' ? 'dikonfirmasi' : 'ditolak';
        
        if (confirm(`Apakah Anda yakin ingin ${statusText} pembayaran ini?`)) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/lembaga/{{ $lembaga->id }}/financial/pembayaran/{{ $pembayaran->id }}/update-status`;
            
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
</script>
@endsection
