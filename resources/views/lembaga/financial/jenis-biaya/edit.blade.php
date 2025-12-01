@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Jenis Biaya')

@section('page_title', 'Edit Jenis Biaya')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('lembaga.financial.jenis-biaya.index', $lembaga->id) }}">Jenis Biaya</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Form Edit Jenis Biaya</h5>
                    <a href="{{ route('lembaga.financial.jenis-biaya.index', $lembaga->id) }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    {!! Form::model($jenisBiaya, ['route' => ['lembaga.financial.jenis-biaya.update', $lembaga->id, $jenisBiaya->id], 'method' => 'PUT', 'class' => 'form-horizontal']) !!}
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="nama">Nama Jenis Biaya</label>
                        <div class="col-sm-10">
                            {!! Form::text('nama', null, ['class' => 'form-control', 'placeholder' => 'Masukkan nama jenis biaya', 'required']) !!}
                            @error('nama')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="kode">Kode</label>
                        <div class="col-sm-10">
                            {!! Form::text('kode', null, ['class' => 'form-control', 'placeholder' => 'Masukkan kode jenis biaya', 'required']) !!}
                            @error('kode')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="nominal">Nominal</label>
                        <div class="col-sm-10">
                            {!! Form::number('nominal', null, ['class' => 'form-control', 'placeholder' => 'Masukkan nominal biaya', 'min' => '0', 'required']) !!}
                            @error('nominal')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="status">Status</label>
                        <div class="col-sm-10">
                            {!! Form::select('status', ['aktif' => 'Aktif', 'non-aktif' => 'Non-aktif'], null, ['class' => 'form-select', 'placeholder' => 'Pilih Status', 'required']) !!}
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="keterangan">Keterangan</label>
                        <div class="col-sm-10">
                            {!! Form::textarea('keterangan', null, ['class' => 'form-control', 'placeholder' => 'Masukkan keterangan (opsional)', 'rows' => 3]) !!}
                            @error('keterangan')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-10 offset-sm-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save"></i> Update
                            </button>
                            <a href="{{ route('lembaga.financial.jenis-biaya.index', $lembaga->id) }}" class="btn btn-secondary">
                                <i class="bx bx-x"></i> Batal
                            </a>
                        </div>
                    </div>

                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
