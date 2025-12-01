@extends('layouts.app_sneat_blank')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Operator /</span> Kartu SPP</h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <h5 class="card-header">Informasi Siswa</h5>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Sekolah:</label>
                            <input type="text" class="form-control" value="MTs Fajrul Hidayah Batujai" disabled />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Siswa:</label>
                            <input type="text" class="form-control" value="{{ $siswa->nama }}" disabled />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">Detail Tagihan SPP</h5>
                <div class="table-responsive text-nowrap">
                    <table class="table table-striped">
                        <thead>
                            <tr class="align-middle">
                                <th>No</th>
                                <th>Bulan Tagihan</th>
                                <th>Item Tagihan</th>
                                <th>Total</th>
                                <th>Paraf</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach($tagihan as $item)
                            <tr class="align-middle">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_tagihan)->translatedFormat('F Y') }}</td>
                                <td>
                                    <ul>
                                        @foreach ($item -> tagihanDetails as $itemDetails)
                                        <li>{{ $itemDetails->nama_biaya }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>{{ formatRupiah($item->tagihanDetails->sum('jumlah_biaya')) }}</td>
                                <td></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection