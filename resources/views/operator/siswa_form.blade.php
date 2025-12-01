@extends('layouts.app_sneat')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <div class="row">
                <div class="col-xl">
                    <div class="card mb-4">
                        <h5 class="card-header">{{ $title }}</h5>
                        <div class="card-body">
                            {!! Form::model($model, ['route' => $route, 'method' => $method, 'enctype' => 'multipart/form-data']) !!}

                            <div class="form-group mb-3" >
                                <label for="wali_id">Wali Murid (opsional)</label>
                                {!! Form::select('wali_id',$wali, null,[
                                'class'=>'form-control select2',
                                'placeholder'=>'Pilih Wali Murid',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('wali_id') }}</span>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nis">NIS</label>
                                <input type="text" name="nis" class="form-control" value="{{ old('nis', $model->nis ?? $generatedNIS ?? '') }}" readonly>
                                <span class="text-danger">{{ $errors->first('nis') }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="nisn">NISN</label>
                                {!! Form::text('nisn', null, ['class' => 'form-control', 'placeholder' => 'ex:12240'])
                                !!}
                                <span class="text-danger">{{ $errors->first('nisn') }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="nama">Nama</label>
                                {!! Form::text('nama', null, ['class' => 'form-control', 'placeholder' => 'awi',
                                'autofocus']) !!}
                                <span class="text-danger">{{ $errors->first('nama') }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                {!! Form::select(
                                'jenis_kelamin',
                                [
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                                ],
                                null,
                                ['class'=>'form-control'],
                                )!!}
                                <span class="text-danger">{{ $errors->first('jurusan') }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="jurusan">Jurusan</label>
                                {!! Form::select(
                                'jurusan',
                                [
                                'UM' => 'Umum',
                                ],
                                null,
                                ['class'=>'form-control'],
                                )!!}
                                <span class="text-danger">{{ $errors->first('jurusan') }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="kelas">Kelas</label>
                                {!! Form::selectRange('kelas',7, 9, null,['class'=>'form-control'])
                                !!}
                                <span class="text-danger">{{ $errors->first('kelas') }}</span>
                            </div>
                            <div class="form-group mt-3">
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                {!! Form::date('tanggal_lahir', $model->tanggal_lahir ?? date('Y-m-d'),['class' =>
                                'form-control datepicker']) !!}
                                <span class="text-danger">{{ $errors->first('tanggal_lahir') }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="tempat_lahir">Tempat Lahir</label>
                                {!! Form::text('tempat_lahir', null, ['class' => 'form-control', 'placeholder' => 'tempat_lahir',
                                'autofocus']) !!}
                                <span class="text-danger">{{ $errors->first('tempat_lahir') }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="alamat">Alamat</label>
                                {!! Form::text('alamat', null, ['class' => 'form-control', 'placeholder' => 'alamat',
                                'autofocus']) !!}
                                <span class="text-danger">{{ $errors->first('alamat') }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="agama">Agama</label>
                                {!! Form::text('agama', null, ['class' => 'form-control', 'placeholder' => 'agama',
                                'autofocus']) !!}
                                <span class="text-danger">{{ $errors->first('agama') }}</span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="no_telp">No HP</label>
                                {!! Form::text('no_telp', null, ['class' => 'form-control', 'placeholder' => 'ex: 085*******']) !!}
                                <span class="text-danger">{{ $errors->first('no_telp') }}</span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="email">Email</label>
                                {!! Form::text('email', null, ['class' => 'form-control', 'placeholder' => 'ex: awi@gmail.com']) !!}
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            </div>
                            <div class="form-group mt-3">
                                <label for="tanggal_masuk">Tanggal Masuk</label>
                                {!! Form::date('tanggal_masuk', $model->tanggal_lahir ?? date('Y-m-d'),['class' =>
                                'form-control datepicker']) !!}
                                <span class="text-danger">{{ $errors->first('tanggal_masuk') }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="angkatan">Angkatan</label>
                                {!! Form::selectRange('angkatan',2024,date('Y')+1, null,['class'=>'form-control'])
                                !!}
                                <span class="text-danger">{{ $errors->first('angkatan') }}</span>
                            </div>
                            @if ($model->foto != null)
                            <div class="m-3">
                                <img src="{{ \Storage::url($model->foto) }}" alt="" width="200" class="img-thumbnail">
                            </div>
                            @endif

                            <div class="form-group mb-3">
                                <label for="foto">Foto <b>Format: jpg,jpeg,png, Ukuran maks: 5MB</b></label>
                                {!! Form::file('foto',['class'=>'form-control','accept'=>'image/*']) !!}
                                <span class="text-danger">{{ $errors->first('foto') }}</span>
                            </div>
                            {!! Form::submit($button, ['class' => 'btn btn-primary', 'id' => 'btnSimpan']) !!}
                            {!! Form::close() !!}

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    console.log('Siswa form JavaScript loaded');
    
    // Initialize Select2 untuk wali murid
    $('.select2').select2({
        placeholder: 'Pilih Wali Murid',
        allowClear: true
    });
    
    // Debug button
    $('#btnSimpan').on('click', function(e) {
        console.log('Submit button clicked');
        
        // Validasi basic sebelum submit
        const nama = $('input[name="nama"]').val();
        const nisn = $('input[name="nisn"]').val();
        
        if (!nama || nama.trim() === '') {
            alert('Nama siswa wajib diisi');
            e.preventDefault();
            return false;
        }
        
        if (!nisn || nisn.trim() === '') {
            alert('NISN wajib diisi');
            e.preventDefault();
            return false;
        }
        
        console.log('Form validation passed, submitting...');
        // Show loading
        $(this).prop('disabled', true).val('Menyimpan...');
        
        // Allow form submission to continue
        return true;
    });
    
    // Form submit handler
    $('form').on('submit', function(e) {
        console.log('Form submitted via form handler');
    });
    
    // Debug all form elements
    console.log('Form elements:', {
        form: $('form').length,
        submitButton: $('#btnSimpan').length,
        namaInput: $('input[name="nama"]').length,
        nisnInput: $('input[name="nisn"]').length
    });
});
</script>
@endsection