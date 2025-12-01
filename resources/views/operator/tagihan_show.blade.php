@extends('layouts.app_sneat')

@section('content')


<div class="row mt-sm-4 mt-3">
    <div class="col-12 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-header">DATA TAGIHAN SPP SISWA {{ strtoupper($periode) }} </h5>
                    </div>
                    <div>
                        <a href="{{ route('kartuspp.index',[
                            'siswa_id' => $siswa->id,
                            'tahun' => request('tahun'),
                        ]) }}" class="btn btn-primary btn-sm me-2" target="blank" ><i class="fa fa-file"></i> Kartu Tagihan {{ request('tahun') }}</a>
                        <a href="{{ route('tagihan.index') }}" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> Kembali</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <tr>
                            <td rowspan="8" width="100">
                                <img src="{{ \Storage::url($siswa->foto) }}" alt="{{ $siswa->nama }}" width="150">
                            </td>
                            <td width="50">NISN</td>
                            <td>: {{ $siswa->nisn }}</td>

                        </tr>
                        <tr>
                            <td>Nama</td>
                            <td>: {{ $siswa->nama }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <!-- Basic Layout -->
    <div class="col-xxl">
        <div class="card mb-4">
            {{-- <div class="card-header d-flex align-items-center justify-content-between"> --}}
                <div class="card-header p-4 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">DATA TAGIHAN {{ strtoupper($periode) }}</h5>
                </div>
                <div class="card-body ps ps--active-y">
                    <table class="table tabale-sm table-bordered pm-0">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Tagihan</th>
                                <th>Jumlah Tagihan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tagihan->tagihanDetails as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_biaya }}</td>
                                <td>{{ formatRupiah($item->jumlah_biaya) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2">Total Pembayaran</td>
                                <td>{{ formatRupiah($tagihan->tagihanDetails->sum('jumlah_biaya')) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                    <p></p>

                </div>
                
            </div>

        </div>
        <!-- Basic with Icons -->
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">DATA PEMBAYARAN</h5>
                </div>
                <div class="card-body ps ps--active-y">
                    <table class="table tabale-sm table-bordered pm-0">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Tanggal Pembayaran</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tagihan->pembayaran as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('kwitansipembayaran.show',$item->id) }}" target="_blank"><i
                                            class="fa fa-print"></i></a>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_bayar)->translatedFormat('d/m/Y') }}</td>
                                <td>{{ formatRupiah($item->jumlah_bayar) }}</td>
                                <td>{{ $item->metode_pembayaran }}</td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                
                    </table>
                    <p></p>
                    <label>Status Pembayaran : {{strtoupper($tagihan->status) }}</label>
                </div>
                <div class="card-header">
                    <h5 class="mb-0">FORM PEMBAYARAN</h5>
                    <small class="text-muted float-end"></small>
                </div>
                <div class="card-body ps ps--active-y" id="vertical-example">
                    <table class="table tabale-sm table-bordered">
                        {!! Form::model($model, ['route'=>'pembayaran.store','method'=>'POST']) !!}
                        {!! Form::hidden('tagihan_id', $tagihan->id, []) !!}
                        <div class="form-group">
                            <label for="tanggal_bayar">Tanggal Pembayaran</label>
                            {!! Form::date('tanggal_bayar',$model->tanggal_bayar ?? \Carbon\Carbon::now(),
                            ['class' => 'form-control',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('tanggal_bayar') }}</span>
                
                        </div>
                        <div class="form-group mt-3">
                            <label for="jumlah_bayar">Jumlah yang dibayarkan</label>
                            {!! Form::text('jumlah_bayar',null,['class'=>'form-control rupiah']) !!}
                            <span class="text-danger">{{ $errors->first('jumlah_bayar') }}</span>
                        </div>
                        {!! Form::submit('SIMPAN', ['class'=> 'btn btn-primary mt-3']) !!}
                        {!! Form::close() !!}
                    </table>
                    <div class="ps__rail-x" style="left: 0px; bottom: -43px;">
                        <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                    </div>
                </div>
                <div class="card-body ps ps--active-y" id="vertical-example">
                    

                    <div class="ps__rail-x" style="left: 0px; bottom: -43px;">
                        <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                    </div>
                    <div class="ps__rail-y" style="top: 43px; height: 232px; right: 0px;">
                        <div class="ps__thumb-y" tabindex="0" style="top: 8px; height: 45px;"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @endsection