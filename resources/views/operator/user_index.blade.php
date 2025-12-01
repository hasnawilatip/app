@extends('layouts.app_sneat')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">{{ $title }}</h5>
            <div class="card-body">
                <a href="{{ route($routePrefix.'.create') }}" class="btn btn-primary btn-sm">Tambah Data</a>
                <div class="table-responive">
                    <table class="table table-stiped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>No. HP</th>
                                <th>Email</th>
                                <th>Akses</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($model as $item)
                            <tr>
                                <th>{{ $loop->iteration }}</th>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->nohp }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->akses }}</td>
                                <td>
                                    {!! Form::open([
                                        'route' => [$routePrefix.'.destroy', $item->id], 
                                        'method' => 'DELETE', 
                                        'class' => 'd-inline',
                                        'onsubmit' => 'return confirm("Are you sure?")'
                                        ]) !!}
                                    <a href="{{ route($routePrefix.'.edit', $item->id) }}" 
                                        class="btn btn-warning btn-sm">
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
                                <td colspan="4">Data tidak ada</td>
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