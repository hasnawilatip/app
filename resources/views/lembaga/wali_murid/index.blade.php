@extends('layouts.app_sneat_lembaga')

@section('content')
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title m-0">Data Wali Murid - {{ $lembaga->nama }}</h5>
                    <a href="#" class="btn btn-primary">
                        <i class="bx bx-plus"></i> Tambah Wali Murid
                    </a>
                </div>
                <div class="card-body">
                    <p class="text-muted">Halaman ini menampilkan data wali murid untuk lembaga {{ $lembaga->nama }}.</p>
                    
                    <!-- Table will be implemented later -->
                    <div class="alert alert-info">
                        <i class="bx bx-info-circle"></i>
                        Halaman ini sedang dalam pengembangan.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
