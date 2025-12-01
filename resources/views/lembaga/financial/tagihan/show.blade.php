@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Tagihan')

@section('page_title', 'Detail Tagihan')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('lembaga.financial.tagihan.index', $lembaga->id) }}">Tagihan</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Success Message with Kwitansi Link -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-2"></i>
            {{ session('success') }}
            @if(session('kwitansi_url'))
                <div class="mt-2">
                    <a href="{{ session('kwitansi_url') }}" class="btn btn-sm btn-success" target="_blank">
                        <i class="bx bx-receipt me-1"></i> Lihat Kwitansi
                    </a>
                </div>
            @endif
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bx bx-error-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Tagihan Details -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-receipt me-2"></i>Detail Tagihan
                    </h5>
                    <div>
                        <a href="{{ route('lembaga.financial.tagihan.edit', [$lembaga->id, $tagihan->id]) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bx bx-edit-alt"></i> Edit
                        </a>
                        <a href="{{ route('lembaga.financial.tagihan.index', $lembaga->id) }}" class="btn btn-secondary btn-sm">
                            <i class="bx bx-arrow-back"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Student Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Informasi Siswa</h6>
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar avatar-lg me-3">
                                    <span class="avatar-initial rounded-circle bg-label-primary">
                                        {{ substr($tagihan->siswa->nama ?? 'N', 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $tagihan->siswa->nama }}</h6>
                                    <small class="text-muted">{{ $tagihan->siswa->kelasRelation->nama ?? 'Tanpa Kelas' }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Status Tagihan</h6>
                            @if($tagihan->status == 'lunas')
                                <span class="badge bg-success fs-6">
                                    <i class="bx bx-check-circle me-1"></i>Lunas
                                </span>
                            @elseif($tagihan->status == 'belum_lunas')
                                <span class="badge bg-warning fs-6">
                                    <i class="bx bx-time me-1"></i>Belum Lunas
                                </span>
                            @elseif($tagihan->status == 'baru')
                                <span class="badge bg-info fs-6">
                                    <i class="bx bx-plus-circle me-1"></i>Baru
                                </span>
                            @else
                                <span class="badge bg-secondary fs-6">
                                    <i class="bx bx-pie-chart me-1"></i>Angsur
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Tagihan Details -->
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="text-muted" width="150">Tanggal Tagihan:</td>
                                    <td><strong>{{ \Carbon\Carbon::parse($tagihan->tanggal_tagihan)->format('d F Y') }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Jatuh Tempo:</td>
                                    <td>
                                        @php
                                            $jatuhTempo = \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo);
                                            $today = \Carbon\Carbon::now();
                                            $isOverdue = $jatuhTempo->isPast() && $tagihan->status != 'lunas';
                                        @endphp
                                        <strong class="{{ $isOverdue ? 'text-danger' : '' }}">
                                            {{ $jatuhTempo->format('d F Y') }}
                                        </strong>
                                        @if($isOverdue)
                                            <small class="text-danger">
                                                <br>({{ $jatuhTempo->diffForHumans() }})
                                            </small>
                                        @endif
                                    </td>
                                </tr>
                                @if($tagihan->angkatan)
                                <tr>
                                    <td class="text-muted">Angkatan:</td>
                                    <td><strong>{{ $tagihan->angkatan }}</strong></td>
                                </tr>
                                @endif
                                @if($tagihan->kelas)
                                <tr>
                                    <td class="text-muted">Kelas:</td>
                                    <td><strong>{{ $tagihan->kelas }}</strong></td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            @if($tagihan->keterangan)
                                <h6 class="text-muted mb-2">Keterangan</h6>
                                <p class="mb-0">{{ $tagihan->keterangan }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Biaya -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bx bx-list-ul me-2"></i>Detail Biaya
                    </h6>
                </div>
                <div class="card-body">
                    @if($tagihan->tagihanDetails->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Biaya</th>
                                        <th class="text-end">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tagihan->tagihanDetails as $index => $detail)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $detail->nama_biaya }}</td>
                                            <td class="text-end">
                                                <strong>Rp {{ number_format($detail->jumlah, 0, ',', '.') }}</strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-dark">
                                    <tr>
                                        <th colspan="2" class="text-end">Total Biaya:</th>
                                        <th class="text-end">
                                            Rp {{ number_format($tagihan->tagihanDetails->sum('jumlah'), 0, ',', '.') }}
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bx bx-receipt bx-lg text-muted"></i>
                            <p class="text-muted mt-2">Belum ada detail biaya</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Riwayat Pembayaran -->
            @if($tagihan->pembayaran->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bx bx-history me-2"></i>Riwayat Pembayaran
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Metode</th>
                                    <th class="text-end">Jumlah</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tagihan->pembayaran->sortByDesc('tanggal_bayar') as $bayar)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($bayar->tanggal_bayar)->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge bg-label-info">
                                            {{ ucfirst(str_replace('_', ' ', $bayar->metode_pembayaran)) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <strong>Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $bayar->status == 'berhasil' ? 'success' : ($bayar->status == 'gagal' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($bayar->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($bayar->status == 'berhasil')
                                            <a href="{{ route('lembaga.financial.pembayaran.kwitansi', [$lembaga->id, $bayar->id]) }}" 
                                               class="btn btn-sm btn-outline-primary" target="_blank">
                                                <i class="bx bx-receipt"></i> Kwitansi
                                            </a>
                                        @endif
                                        @if($bayar->bukti_bayar)
                                            <a href="{{ asset('storage/' . $bayar->bukti_bayar) }}" 
                                               class="btn btn-sm btn-outline-info" target="_blank">
                                                <i class="bx bx-file"></i> Bukti
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Summary Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bx bx-pie-chart me-2"></i>Ringkasan
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $totalTagihan = $tagihan->tagihanDetails->sum('jumlah');
                        $totalPembayaran = $tagihan->pembayaran->where('status', 'berhasil')->sum('jumlah_bayar');
                        $sisaPembayaran = $totalTagihan - $totalPembayaran;
                    @endphp
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Total Tagihan</small>
                        <h5 class="mb-0">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</h5>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Total Terbayar</small>
                        <h6 class="mb-0 text-success">Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</h6>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Sisa Pembayaran</small>
                        <h6 class="mb-0 {{ $sisaPembayaran > 0 ? 'text-warning' : 'text-success' }}">
                            Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}
                        </h6>
                    </div>

                    @if($sisaPembayaran > 0)
                        <div class="progress mb-3">
                            @php $percentage = $totalTagihan > 0 ? ($totalPembayaran / $totalTagihan) * 100 : 0; @endphp
                            <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%" 
                                 aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                {{ number_format($percentage, 1) }}%
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bx bx-cog me-2"></i>Aksi Cepat
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($sisaPembayaran > 0)
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#pembayaranModal">
                                <i class="bx bx-credit-card me-1"></i> Bayar Tagihan
                            </button>
                        @endif
                        
                        <a href="{{ route('lembaga.financial.tagihan.edit', [$lembaga->id, $tagihan->id]) }}" class="btn btn-outline-primary">
                            <i class="bx bx-edit-alt me-1"></i> Edit Tagihan
                        </a>
                        
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-printer me-1"></i> Cetak & Export
                            </button>
                            <ul class="dropdown-menu w-100">
                                <li><a class="dropdown-item" href="#" onclick="printTagihan()">
                                    <i class="bx bx-printer me-1"></i> Cetak Tagihan
                                </a></li>
                                <li><a class="dropdown-item" href="#" onclick="exportPDF()">
                                    <i class="bx bx-file-doc me-1"></i> Export PDF
                                </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pembayaran -->
<div class="modal fade" id="pembayaranModal" tabindex="-1" aria-labelledby="pembayaranModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pembayaranModalLabel">
                    <i class="bx bx-credit-card me-2"></i>Bayar Tagihan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="pembayaranForm" action="{{ route('lembaga.financial.pembayaran.store', $lembaga->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="tagihan_id" value="{{ $tagihan->id }}">
                
                <div class="modal-body">
                    <!-- Ringkasan Tagihan -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="card-title">Ringkasan Tagihan</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">Siswa:</small>
                                    <p class="mb-1"><strong>{{ $tagihan->siswa->nama }}</strong></p>
                                    <small class="text-muted">Kelas:</small>
                                    <p class="mb-1">{{ $tagihan->siswa->kelasRelation->nama ?? 'Tanpa Kelas' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Total Tagihan:</small>
                                    <p class="mb-1"><strong>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong></p>
                                    <small class="text-muted">Sudah Dibayar:</small>
                                    <p class="mb-1 text-success">Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</p>
                                    <small class="text-muted">Sisa Pembayaran:</small>
                                    <p class="mb-0 text-warning"><strong>Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Pembayaran -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_bayar" class="form-label">Tanggal Pembayaran <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_bayar" name="tanggal_bayar" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="metode_pembayaran" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                                <select class="form-select no-select2" id="metode_pembayaran" name="metode_pembayaran" required>
                                    <option value="">Pilih Metode</option>
                                    <option value="tunai">Tunai</option>
                                    <option value="transfer">Transfer Bank</option>
                                    <option value="kartu_kredit">Kartu Kredit</option>
                                    <option value="kartu_debit">Kartu Debit</option>
                                    <option value="ewallet">E-Wallet</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jumlah_bayar" class="form-label">Jumlah Dibayar <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="jumlah_bayar" name="jumlah_bayar" 
                                           min="0" max="{{ $sisaPembayaran }}" value="{{ $sisaPembayaran }}" required>
                                </div>
                                <small class="text-muted">Maksimal: Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status Konfirmasi <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="menunggu">Menunggu Konfirmasi</option>
                                    <option value="berhasil" selected>Berhasil</option>
                                    <option value="gagal">Gagal</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bukti_bayar" class="form-label">Bukti Pembayaran</label>
                        <input type="file" class="form-control" id="bukti_bayar" name="bukti_bayar" accept="image/*,.pdf">
                        <small class="text-muted">Format yang didukung: JPG, PNG, PDF (Maksimal 5MB)</small>
                    </div>

                    <!-- Pembayaran Parsial Warning -->
                    <div class="alert alert-info" id="parsialWarning" style="display: none;">
                        <i class="bx bx-info-circle me-2"></i>
                        <strong>Pembayaran Parsial:</strong> Jumlah yang dibayar kurang dari total tagihan. 
                        Status tagihan akan menjadi "Angsur".
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bx bx-check me-1"></i>Simpan Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const sisaPembayaran = {{ $sisaPembayaran }};

    function printTagihan() {
        window.print();
    }

    function exportPDF() {
        alert('Fitur export PDF akan segera tersedia');
    }

    // Handle jumlah pembayaran input
    document.getElementById('jumlah_bayar').addEventListener('input', function() {
        const jumlahDibayar = parseFloat(this.value) || 0;
        const parsialWarning = document.getElementById('parsialWarning');
        
        if (jumlahDibayar > 0 && jumlahDibayar < sisaPembayaran) {
            parsialWarning.style.display = 'block';
        } else {
            parsialWarning.style.display = 'none';
        }
    });

    // Quick amount buttons
    function setBayarAmount(amount) {
        document.getElementById('jumlah_bayar').value = amount;
        document.getElementById('jumlah_bayar').dispatchEvent(new Event('input'));
    }

    // Add quick payment buttons
    document.addEventListener('DOMContentLoaded', function() {
        const jumlahInput = document.getElementById('jumlah_bayar');
        const quickButtons = document.createElement('div');
        quickButtons.className = 'mt-2';
        quickButtons.innerHTML = `
            <small class="text-muted d-block mb-1">Pembayaran Cepat:</small>
            <button type="button" class="btn btn-sm btn-outline-secondary me-1" onclick="setBayarAmount(${sisaPembayaran})">
                Lunas
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary me-1" onclick="setBayarAmount(${Math.floor(sisaPembayaran / 2)})">
                50%
            </button>
        `;
        jumlahInput.parentNode.appendChild(quickButtons);
    });

    // Form validation
    document.getElementById('pembayaranForm').addEventListener('submit', function(e) {
        const jumlahDibayar = parseFloat(document.getElementById('jumlah_bayar').value);
        
        if (jumlahDibayar <= 0) {
            e.preventDefault();
            alert('Jumlah pembayaran harus lebih dari 0');
            return false;
        }
        
        if (jumlahDibayar > sisaPembayaran) {
            e.preventDefault();
            alert('Jumlah pembayaran tidak boleh melebihi sisa tagihan');
            return false;
        }
        
        if (confirm('Apakah Anda yakin ingin menyimpan pembayaran ini?')) {
            return true;
        } else {
            e.preventDefault();
            return false;
        }
    });
</script>

<style>
@media print {
    .card-header .btn,
    .card:last-child {
        display: none !important;
    }
}
</style>
@endsection
