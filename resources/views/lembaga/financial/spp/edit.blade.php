@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit SPP')

@section('page_title', 'Edit SPP')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('lembaga.financial.spp.index', $lembaga->id) }}">SPP</a></li>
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
                    <h5 class="mb-0">Form Edit SPP</h5>
                    <a href="{{ route('lembaga.financial.spp.index', $lembaga->id) }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    {{-- {!! Form::model($spp, ['route' => ['lembaga.financial.spp.update', $lembaga->id, $spp->id], 'method' => 'PUT', 'class' => 'form-horizontal']) !!} --}}
                    {!! Form::open(['route' => ['lembaga.financial.spp.update', $lembaga->id, 1], 'method' => 'PUT', 'class' => 'form-horizontal']) !!}
                    
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="nama">Nama SPP</label>
                        <div class="col-sm-10">
                            {!! Form::text('nama', null, ['class' => 'form-control', 'placeholder' => 'Masukkan nama SPP (contoh: SPP Bulan Januari)', 'required']) !!}
                            @error('nama')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="kelas_id">Kelas</label>
                        <div class="col-sm-10">
                            {!! Form::select('kelas_id', $kelasList ?? [], null, ['class' => 'form-control', 'placeholder' => 'Pilih Kelas', 'required']) !!}
                            @error('kelas_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="nominal">Nominal SPP</label>
                        <div class="col-sm-10">
                            {!! Form::number('nominal', null, ['class' => 'form-control', 'placeholder' => 'Masukkan nominal SPP', 'min' => '0', 'required']) !!}
                            @error('nominal')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="periode">Periode</label>
                        <div class="col-sm-10">
                            {!! Form::select('periode', [
                                'januari' => 'Januari',
                                'februari' => 'Februari', 
                                'maret' => 'Maret',
                                'april' => 'April',
                                'mei' => 'Mei',
                                'juni' => 'Juni',
                                'juli' => 'Juli',
                                'agustus' => 'Agustus',
                                'september' => 'September',
                                'oktober' => 'Oktober',
                                'november' => 'November',
                                'desember' => 'Desember'
                            ], null, ['class' => 'form-control', 'placeholder' => 'Pilih Periode', 'required']) !!}
                            @error('periode')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="tahun_ajaran_id">Tahun Ajaran</label>
                        <div class="col-sm-10">
                            {!! Form::select('tahun_ajaran_id', $tahunAjaranList ?? [], null, ['class' => 'form-control', 'placeholder' => 'Pilih Tahun Ajaran', 'required']) !!}
                            @error('tahun_ajaran_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="semester">Semester</label>
                        <div class="col-sm-10">
                            {!! Form::select('semester', [
                                'ganjil' => 'Semester Ganjil (1)',
                                'genap' => 'Semester Genap (2)'
                            ], null, ['class' => 'form-control', 'placeholder' => 'Pilih Semester', 'required']) !!}
                            @error('semester')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="jatuh_tempo">Jatuh Tempo</label>
                        <div class="col-sm-10">
                            {!! Form::date('jatuh_tempo', null, ['class' => 'form-control', 'required']) !!}
                            @error('jatuh_tempo')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="denda_per_hari">Denda per Hari</label>
                        <div class="col-sm-10">
                            {!! Form::number('denda_per_hari', null, ['class' => 'form-control', 'placeholder' => 'Masukkan denda keterlambatan per hari (optional)', 'min' => '0']) !!}
                            <small class="text-muted">Kosongkan jika tidak ada denda keterlambatan</small>
                            @error('denda_per_hari')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="status">Status SPP</label>
                        <div class="col-sm-10">
                            {!! Form::select('status', [
                                'aktif' => 'Aktif - Dapat dibayar',
                                'non_aktif' => 'Non Aktif - Tidak dapat dibayar',
                                'draft' => 'Draft - Belum dipublikasi'
                            ], null, ['class' => 'form-control', 'required']) !!}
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
                            <a href="{{ route('lembaga.financial.spp.index', $lembaga->id) }}" class="btn btn-secondary">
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
