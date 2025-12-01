@extends('layouts.app_sneat_blank')

@section('content')
<style>
    .receipt-container {
        font-family: 'Arial', sans-serif;
        color: #333;
        background-color: #f8f9fa;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    .receipt-header {
        text-align: center;
        margin-bottom: 20px;
    }

    .receipt-header h3 {
        color: #007bff;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .receipt-header h4 {
        color: #6c757d;
        margin-top: 0;
    }

    .receipt-details {
        margin-bottom: 20px;
    }

    .receipt-details p {
        margin: 5px 0;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }

    .table th,
    .table td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #dee2e6;
    }

    .table th {
        background-color: #e9ecef;
        color: #495057;
        text-transform: uppercase;
        font-weight: 600;
    }

    .table tbody tr:nth-of-type(odd) {
        background-color: rgba(0, 0, 0, 0.02);
    }

    .total-row {
        font-weight: bold;
        background-color: #f2f2f2;
    }

    .signature {
        text-align: right;
        margin-top: 30px;
    }

    .signature p {
        margin: 5px 0;
    }

    .btn-container {
        display: flex;
        gap: 10px;
        justify-content: center;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        text-decoration: none;
        color: white;
    }

    .btn-primary {
        background-color: #007bff;
    }

    .btn-success {
        background-color: #28a745;
    }

    .btn-primary:hover,
    .btn-success:hover {
        opacity: 0.8;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        .receipt-container,
        .receipt-container * {
            visibility: visible;
        }

        .receipt-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .btn-container {
            display: none;
        }
    }
</style>

<section class="py-3 py-md-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9 col-xl-8 col-xxl-7">
                <div class="receipt-container">
                    <div class="receipt-header">
                        <h3>Kwitansi Pembayaran</h3>
                        <h4>MTs. Fajrul Hidayah Batujai</h4>
                    </div>
                    <div class="receipt-details">
                        <p><strong>Tanggal Cetak:</strong> {{ $currentDate = date('Y-m-d'); }}</p>
                        <p><strong>Tanggal Tagihan:</strong> {{ $pembayaran->tagihan->tanggal_tagihan }}</p>
                        <p><strong>Status Pembayaran:</strong> <span
                                style="text-transform: uppercase;">{{ $pembayaran->tagihan->status }}</span></p>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tanggal Pembayaran</th>
                                    <th class="text-end">Jumlah Pembayaran</th>
                                    <th class="text-end">Metode Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{
                                        \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->translatedFormat('d/m/Y')
                                        }}</td>
                                    <td class="text-end">{{formatRupiah($pembayaran->jumlah_dibayar) }}</td>
                                    <td class="text-end">{{ $pembayaran->metode_pembayaran }}</td>
                                </tr>
                                <tr>
                                    <th colspan="3">Terbilang : <i>{{strtolower(terbilang($pembayaran->jumlah_dibayar))}} rupiah</i></th>
                                </tr>
                                <tr class="total-row">
                                    <td colspan="2" class="text-end"><strong>Total</strong></td>
                                    <td class="text-end">{{formatRupiah($pembayaran->jumlah_dibayar) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="signature">
                        <p>Mengetahui,</p>
                        <p class="mt-5">({{ $pembayaran->user->name }})</p>
                    </div>
                </div>
                <div class="btn-container">
                    <button onclick="printKwitansi()" class="btn btn-primary">
                        <i class="fas fa-print"></i> Print Kwitansi
                    </button>
                    <button onclick="downloadKwitansi()" class="btn btn-success">
                        <i class="fas fa-download"></i> Download Kwitansi
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function printKwitansi() {
        window.print();
    }

    function downloadKwitansi() {
        

        // Membuat blob dari HTML
        const blob = new Blob([content], { type: 'text/html' });

        // Membuat URL untuk blob
        const url = URL.createObjectURL(blob);

        // Membuat elemen anchor untuk download
        const a = document.createElement('a');
        a.href = url;
        a.download = 'kwitansi.html';
        document.body.appendChild(a);
        a.click();

        // Membersihkan
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }
</script>
@endsection