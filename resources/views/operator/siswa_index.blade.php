@extends('layouts.app_sneat')

@section('content')
<div class="row" id="table-hover-row">
    <div class="col-12">
        <div class="card">
            <h5 class="card-header">
                {{ $title }}</h5>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route($routePrefix.'.create') }}" class="btn btn-primary btn-sm">Tambah Data</a>
                    <a href="" class="btn btn-primary">Upload Data Siswa</a>
                </div>
                {!! Form::open(['route' => $routePrefix.'.index', 'method' => 'GET']) !!}
                <div class="input-group mb-3">
                    <input name="q" type="text" class="form-control"
                        placeholder="Cari berdasarkan nama, NISN, jurusan, kelas, atau angkatan" value="{{ request('q') }}">
                    <button class="btn btn-outline-primary" type="submit" id="button-addon2">Cari</button>      </div>
                {!! Form::close() !!}
                <div class="page-heading">
                    <div class="page-heading">
                        <!-- Striped rows start -->
                        <section class="section">
                            <div class="row" id="table-striped">
                                <div class="col-12">
                                    <div class="card">                                        
                                        <div class="card-content">                                            
                                            <div class="table-responsive">
                                                <table class="table table-striped mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Nama Wali Murid</th>
                                                            <th>Nama</th>
                                                            <th>NISN</th>
                                                            <th>Jurusan</th>
                                                            <th>Kelas</th>
                                                            <th>Angkatan</th>
                                                            <th>Created By</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse ($models as $item)
                                                        <tr>
                                                            <th>{{ $loop->iteration }}</th>
                                                            <td>{{ $item->wali->name }}</td>
                                                            <td>{{ $item->nama }}</td>
                                                            <td>{{ $item->nisn }}</td>
                                                            <td>{{ $item->jurusan }}</td>
                                                            <td>{{ $item->kelas }}</td>
                                                            <td>{{ $item->angkatan }}</td>
                                                            <td>{{ $item->user->name }}</td>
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
                                                        @endforelse

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection