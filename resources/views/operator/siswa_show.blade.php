@extends('layouts.app_sneat')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">{{ $title }}</h5>
            <div class="card-body">                
                <div class="table-responsive">
                    <a href="{{ route('siswa.index', $model->id) }}" class="btn btn-warning btn-sm">
                        <i class="fa fa-edit"></i> Kembali
                    </a>
                    <br>
                    <p></p>
                    <img src="{{ asset('storage/'.$model->foto) }}" width="150" alt="Foto Siswa">
                    <p></p>
                    <table class="table table-striped table-sm">
                        <tr>
                            <th width="15%">ID</th>
                            <td>{{ $model->id }}</td>
                        </tr>
                        <tr>
                            <th>NAMA</th>
                            <td>{{ $model->nama }}</td>
                        </tr>
                        <tr>
                            <th>NIS</th>
                            <td>{{ $model->nis }}</td>
                        </tr>
                        <tr>
                            <th>NISN</th>
                            <td>{{ $model->nisn }}</td>
                        </tr>
                        <tr>
                            <th>Jurusan</th>
                            <td>{{ $model->jurusan }}</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>{{ $model->kelas }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $model->jenis_kelamin }}</td>
                        </tr>
                        <tr>
                            <th>Tempat Lahir</th>
                            <td>{{ $model->tempat_lahir }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $model->alamat }}</td>
                        </tr>
                        <tr>
                            <th>No HP</th>
                            <td>{{ $model->no_telp }}</td>
                        </tr>
                        <tr>
                            <th>Agama</th>
                            <td>{{ $model->agama }}</td>
                        </tr>
                        <tr>
                            <th>Angkatan</th>
                            <td>{{ $model->angkatan }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Masuk</th>
                            <td>{{ $model->tanggal_masuk }}</td>
                        </tr>
                        @if($model->wali_status == 'ok')
                        <tr>
                            <th>Wali</th>
                            <td>{{ $model->wali->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>TGL BUAT</th>
                            <td>{{ $model->created_at->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <th>TGL UBAH</th>
                            <td>{{ $model->updated_at->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <th>DIBUAT OLEH</th>
                            <td>{{ $model->user->name }}</td>
                        </tr>
                        @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection