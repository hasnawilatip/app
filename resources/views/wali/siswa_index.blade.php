@extends('layouts.app_sneat_wali')

@section('content')
<div class="row" id="table-hover-row">
    <div class="col-12">
        <div class="card">
            <h5 class="card-header">
                DATA SISWA</h5>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="" class="btn btn-primary btn-sm">Tambah Data</a>
                </div>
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