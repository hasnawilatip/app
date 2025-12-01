@extends('layouts.app_sneat')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">
                {{ $title }}</h5>
            <div class="card-body">
                <a href="{{ route($routePrefix.'.create') }}" class="btn btn-primary btn-sm mb-3">Tambah Data</a>
                {!! Form::open(['route' => $routePrefix.'.index', 'method' => 'GET']) !!}
                <div class="input-group mb-3">
                    <input name="q" type="text" class="form-control" placeholder="Cari Data" value="{{ request('q') }}">
                    <button class="btn btn-outline-primary" type="submit" id="button-addon2">Cari</button>
                </div>
                {!! Form::close() !!}
                <div class="table-responive">
                    <div class="page-heading">
                        <!-- Striped rows start -->
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Biaya</th>
                                            <th>Jumlah</th>
                                            <th>Created By</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                <tbody>
                                    @forelse ($models as $item)
                                    <tr>
                                        <th>{{ $loop->iteration }}</th>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ formatRupiah($item->jumlah) }}</td>
                                        <td>{{ $item->user?->name ?? 'N/A' }}</td> <!-- Fix: Null-safe operator + fallback -->
                                        <td>
                                            {!! Form::open([
                                            'route' => [$routePrefix.'.destroy', $item->id],
                                            'method' => 'DELETE',
                                            'class' => 'd-inline',
                                            'onsubmit' => 'return confirm(\'Are you sure?\')'
                                            ]) !!}
                                            <a href="{{ route($routePrefix.'.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                            
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                            {!! Form::close() !!}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No data found.</td>
                                    </tr>
                                    @endforelse

                                    {{-- @forelse ($models as $item)
                                    <tr>
                                        <th>{{ $loop->iteration }}</th>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ formatRupiah($item->jumlah) }}</td>
                                        <td>{{ $item->user->name }}</td>
                                        <td>
                                            {!! Form::open([
                                            'route' => [$routePrefix.'.destroy',
                                            $item->id],
                                            'method' => 'DELETE',
                                            'class' => 'd-inline',
                                            'onsubmit' => 'return confirm("Are you sure?")'
                                            ]) !!}
                                            <a href="{{ route($routePrefix.'.edit', $item->id) }}"
                                                class="btn btn-warning btn-sm">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                            <a href="{{ route($routePrefix.'.show', $item->id) }}"
                                                class="btn btn-info btn-sm">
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
                                        <td colspan="4">Data tidak ada</td>
                                    </tr>
                                    @endforelse --}}

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>


@endsection