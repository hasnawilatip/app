@extends('layouts.app_sneat')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">

                <div class="row">
                    <div class="col-xl">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">{{ $title }}</h5>
                                <small class="text-muted float-end"></small>
                            </div>
                            <div class="card-body">
                                {!! Form::model($model, ['route' => $route, 'method' => $method]) !!}
                                <form>
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Nama</label>
                                        {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'awi', 'autofocus']) !!}
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email</label>
                                        {!! Form::text('email', null, ['class' => 'form-control', 'placeholder' => 'ex: awi@gmail.com']) !!}
                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="nohp">No HP</label>
                                        {!! Form::text('nohp', null, ['class' => 'form-control', 'placeholder' => 'ex: 085*******']) !!}
                                        <span class="text-danger">{{ $errors->first('nohp') }}</span>
                                    </div>
                                    @if (\Route::is('user.create'))
                                        <div class="mb-3">
                                            <label class="form-label" for="akses">Hak Akses</label>
                                            {!! Form::select(
                                                'akses',
                                                [
                                                    'operator' => 'Operator Sekolah',
                                                    'admin' => 'Administrator',
                                                    'wali' => 'Wali Murid',
                                                ],
                                                null,
                                                ['class' => 'form-control'],
                                            ) !!}
                                            <span class="text-danger">{{ $errors->first('akses') }}</span>
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <label class="form-label" for="password">Password</label>
                                        {!! Form::text('password', null, ['class' => 'form-control', 'placeholder' => 'minimal 6 digit']) !!}
                                        <span class="text-danger">{{ $errors->first('password') }}</span>
                                    </div>

                                    {!! Form::submit($button, ['class' => 'btn btn-primary']) !!}

                                </form>
                                {!! Form::close() !!}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
