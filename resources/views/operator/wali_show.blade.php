@extends('layouts.app_sneat')

@section('content')
<div class="row" id="table-hover-row">
    <div class="col-md-15">
        <div class="card">
            <h5 class="card-header">{{ $title }}</h5>
            <div class="card-content">
            <div class="card-body">                
                <div class="table-responsive">
                    <a href="{{ route('wali.index', $model->id) }}" class="btn btn-warning btn-sm">
                        <i class="fa fa-edit"></i> Kembali
                    </a>
                    <br>
                    <p></p>                    
                    <table class="table-responsive">
                        <tr>
                            <th width="15%">ID</th>
                            <td>{{ $model->id }}</td>
                        </tr>
                        <tr>
                            <th>NAMA</th>
                            <td>{{ $model->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $model->email }}</td>
                        </tr>
                        <tr>
                            <th>No HP</th>
                            <td>{{ $model->nohp }}</td>
                        </tr>                        
                        <tr>
                            <th>TGL BUAT</th>
                            <td>{{ $model->created_at->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <th>TGL UBAH</th>
                            <td>{{ $model->updated_at->format('d-m-Y') }}</td>
                        </tr>
                    </table>
                    <h4 class="my-3">TAMBAH DATA ANAK</h4> 
                    {!! Form::open(['route' => 'walisiswa.store','method' => 'POST']) !!}
                    {!! Form::hidden('wali_id', $model->id) !!}
                    <div class="form-group">
                        <label for="siswa_id">Pilih Data Siswa</label>
                        {!! Form::select('siswa_id', $siswa, null, ['class' => 'form-control select2']) !!}
                        <button class="btn btn-primary my-2" type="submit">Tambah</button>
                        <span class="text-danger">{{ $errors->first('siswa_id') }}</span>
                    </div>                    
                    {!! Form::close() !!}
                    <h4 class="my-3">DATA ANAK</h4> 
                    <table class="table table-light">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nisn</th>
                                <th>Nama</th>
                                <th>Action</th>
                             </tr>
                        </thead>
                        <tbody>
                            @foreach ($model->siswa as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nisn }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        {!! Form::open([
                                            'route' => ['walisiswa.update', $item->id],
                                            'method' => 'PUT',
                                            'onsubmit' => 'return confirm("Yakin ingin menghapus data ini?")'
                                        ]) !!}
                                        <button class="btn btn-danger btn-sm" type="submit">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                        {!! Form::close() !!}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>                        
                </div>
            </div>
            </div>

        </div>
    </div>
</div>
@endsection