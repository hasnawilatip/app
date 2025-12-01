@extends('layouts.app_sneat')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">{{ $title }}</h5>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{ route($routePrefix.'.create') }}" class="btn btn-primary btn-sm mb-3">Tambah
                            Data</a>
                    </div>
                    <div class="col-md-6">
                        {!! Form::open(['route' => $routePrefix.'.index', 'method' => 'GET']) !!}
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                {!! Form::selectMonth('bulan', request('bulan'), ['class'=>'form-control']) !!}
                            </div>
                            <div class="col-md-4 col-sm-12">
                               {!! Form::selectRange('tahun', 2022, date('Y')+1, request('tahun'), ['class'=>'form-control']) !!}
                            </div>
                            <div class="col">
                                <button class="btn btn-primary" type="submit">Tampil</button>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NISN</th>
                                    <th>Nama</th>
                                    <th>Tanggal Tagihan</th>
                                    <th>Status</th>
                                    <th>Total Tagihan</th>
                                </tr>
                            </thead>
                        <tbody>
                            @forelse ($models as $item)
                            <tr>
                                <th>{{ $loop->iteration }}</th>
                                <td>{{ $item->siswa->nisn }}</td>
                                <td>{{ $item->siswa->nama }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_tagihan)->translatedFormat('d F Y') }}</td>
                                <td>{{ $item->status }}</td>
                                <td>{{ formatRupiah($item->tagihanDetails->sum('jumlah_biaya')) }}</td>
                                <td>
                                    {!! Form::open([
                                    'route' => [$routePrefix.'.destroy', $item->id],
                                    'method' => 'DELETE',
                                    'onsubmit' => 'return confirm("Are you sure?")'
                                    ]) !!}
                                    <a href="{{ route($routePrefix.'.show', [
                                                $item->id,
                                                'siswa_id' => $item->siswa_id,
                                                'bulan' => \Carbon\Carbon::parse($item->tanggal_tagihan)->format('m'),
                                                'tahun' => \Carbon\Carbon::parse($item->tanggal_tagihan)->format('Y'),                                  
                                            ]) }}" class="btn btn-info btn-sm">
                                        <i class="fa fa-edit"></i> Detail
                                    </a>
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                    {!! Form::close() !!}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7">Data tidak ada</td> <!-- Fixed colspan to match actual columns -->
                            </tr>
                            @endforelse
                            

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection