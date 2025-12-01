@extends('layouts.app_sneat_lembaga')

@section('title', 'Kwitansi Pembayaran')

@section('page_title', 'Kwitansi Pembayaran')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Print Button -->
    <div class="row mb-3 no-print">
        <div class="col-12">
            <div class="d-flex justify-content-between">
                <a href="{{ route('lembaga.financial.tagihan.show', [$lembaga->id, $pembayaran->tagihan->id]) }}" 
                   class="btn btn-secondary">
                    <i class="bx bx-arrow-back"></i> Kembali
                </a>
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bx bx-printer"></i> Cetak Kwitansi
                </button>
            </div>
        </div>
    </div>

    <!-- Kwitansi -->
    <div class="card">
        <div class="card-body">
            <!-- Header -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        @if($lembaga->logo)
                            <img src="{{ asset('storage/' . $lembaga->logo) }}" alt="Logo" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                <i class="bx bx-building bx-lg"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="mb-1">{{ $lembaga->nama }}</h4>
                            <p class="mb-0 text-muted">
                                {{ $lembaga->alamat }}
                                @if($lembaga->telepon), Telp: {{ $lembaga->telepon }}@endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <h3 class="text-primary mb-2">KWITANSI</h3>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <tr>
                                <td class="border-0 text-muted">No. Kwitansi:</td>
                                <td class="border-0"><strong>KWT-{{ str_pad($pembayaran->id, 6, '0', STR_PAD_LEFT) }}</strong></td>
                            </tr>
                            <tr>
                                <td class="border-0 text-muted">Tanggal:</td>
                                <td class="border-0"><strong>{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d F Y') }}</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Detail Pembayaran -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-muted mb-3">Diterima dari:</h6>
                    <div class="border p-3 rounded">
                        <h5 class="mb-1">{{ $pembayaran->tagihan->siswa->nama }}</h5>
                        <p class="mb-1 text-muted">{{ $pembayaran->tagihan->siswa->kelasRelation->nama ?? 'Tanpa Kelas' }}</p>
                        <p class="mb-0 text-muted">NIS: {{ $pembayaran->tagihan->siswa->nis ?? '-' }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="text-muted mb-3">Detail Pembayaran:</h6>
                    <div class="border p-3 rounded">
                        <div class="row mb-2">
                            <div class="col-6 text-muted">Metode:</div>
                            <div class="col-6"><strong>{{ ucfirst(str_replace('_', ' ', $pembayaran->metode_pembayaran)) }}</strong></div>
                        </div>
                        <div class="row">
                            <div class="col-6 text-muted">Status:</div>
                            <div class="col-6">
                                <span class="badge bg-{{ $pembayaran->status == 'berhasil' ? 'success' : ($pembayaran->status == 'gagal' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($pembayaran->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Untuk Pembayaran -->
            <div class="mb-4">
                <h6 class="text-muted mb-3">Untuk pembayaran:</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Jenis Biaya</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembayaran->tagihan->tagihanDetails as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $detail->nama_biaya }}</td>
                                <td class="text-end">Rp {{ number_format($detail->jumlah_biaya, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background-color: #f8f9fa; border-top: 2px solid #dee2e6;">
                            <tr>
                                <th colspan="2" class="text-end" style="color: #495057; font-weight: bold;">Total Tagihan:</th>
                                <th class="text-end" style="color: #495057; font-weight: bold; font-size: 1.1em;">
                                    Rp {{ number_format($pembayaran->tagihan->tagihanDetails->sum('jumlah_biaya'), 0, ',', '.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Jumlah Pembayaran -->
            <div class="row mb-4">
                <div class="col-md-8"></div>
                <div class="col-md-4">
                    <div class="border p-3 rounded bg-light">
                        <div class="row mb-2">
                            <div class="col-6 text-muted">Jumlah Dibayar:</div>
                            <div class="col-6 text-end"><strong>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</strong></div>
                        </div>
                        @php
                            $totalTagihan = $pembayaran->tagihan->tagihanDetails->sum('jumlah_biaya');
                            $totalPembayaran = $pembayaran->tagihan->pembayaran->where('status', 'berhasil')->sum('jumlah_bayar');
                            $sisaPembayaran = $totalTagihan - $totalPembayaran;
                        @endphp
                        <div class="row">
                            <div class="col-6 text-muted">Sisa Tagihan:</div>
                            <div class="col-6 text-end">
                                <strong class="{{ $sisaPembayaran > 0 ? 'text-warning' : 'text-success' }}">
                                    Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Terbilang -->
            <div class="mb-4">
                <h6 class="text-muted mb-2">Terbilang:</h6>
                <p class="border p-2 rounded bg-light">
                    <em>{{ terbilang($pembayaran->jumlah_bayar) }} rupiah</em>
                </p>
            </div>

            <!-- Footer/Tandatangan -->
            <div class="row mt-5">
                <div class="col-md-6">
                    @if($pembayaran->bukti_bayar)
                    <div class="text-center">
                        <small class="text-muted">Bukti Pembayaran:</small>
                        <div class="mt-2">
                            @if(pathinfo($pembayaran->bukti_bayar, PATHINFO_EXTENSION) == 'pdf')
                                <a href="{{ asset('storage/' . $pembayaran->bukti_bayar) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bx bx-file-pdf"></i> Lihat PDF
                                </a>
                            @else
                                <img src="{{ asset('storage/' . $pembayaran->bukti_bayar) }}" alt="Bukti Bayar" class="img-thumbnail" style="max-width: 150px;">
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <div class="text-center">
                        <p class="mb-1">{{ $lembaga->kota ?? 'Jakarta' }}, {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d F Y') }}</p>
                        <p class="mb-0">Petugas/Bendahara</p>
                        <div style="height: 80px;"></div>
                        <div class="border-top pt-2" style="display: inline-block; min-width: 200px;">
                            <strong>{{ $pembayaran->user->name ?? 'Admin' }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Note -->
            <div class="mt-4 pt-4 border-top">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">
                            <i class="bx bx-info-circle me-1"></i>
                            Kwitansi ini merupakan bukti pembayaran yang sah.
                        </small>
                    </div>
                    <div class="col-md-6 text-end">
                        <small class="text-muted">
                            Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
@media print {
    .no-print, .navbar, .sidebar, .footer {
        display: none !important;
    }
    
    .container-xxl {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .card-body {
        padding: 20px !important;
    }
    
    body {
        background: white !important;
        -webkit-print-color-adjust: exact;
        color-adjust: exact;
    }
    
    .table-bordered {
        border: 1px solid #000 !important;
    }
    
    .table-bordered td, .table-bordered th {
        border: 1px solid #000 !important;
    }
    
    .border {
        border: 1px solid #000 !important;
    }
    
    .bg-light {
        background-color: #f8f9fa !important;
    }
    
    .table-dark {
        background-color: #212529 !important;
        color: white !important;
    }
}

.table-sm td, .table-sm th {
    padding: 0.25rem;
}
</style>
@endsection
