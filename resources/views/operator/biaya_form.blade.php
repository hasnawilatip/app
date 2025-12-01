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
                            {!! Form::model($model, [
                            'route' => $route,
                            'method' => $method,                            
                            ], ) !!}

                            
                            <div class="mb-3">
                                <label for="nama">Nama Biaya</label>
                                {!! Form::text('nama', null, ['class' => 'form-control', 'placeholder' => 'ex:Biaya SPP',
                                'autofocus']) !!}
                                <span class="text-danger">{{ $errors->first('nama') }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="jumlah">Jumlah</label>
                                {!! Form::text('jumlah', null, ['class' => 'form-control rupiah'])
                                !!}
                                <span class="text-danger">{{ $errors->first('jumlah') }}</span>
                            </div>
                            
                            {!! Form::submit($button, ['class' => 'btn btn-primary']) !!}
                            {!! Form::close() !!}
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection