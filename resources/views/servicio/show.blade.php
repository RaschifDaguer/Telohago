@extends('layouts.app')

@section('template_title')
    {{ $servicio->name ?? __('Show') . " " . __('Servicio') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Servicio</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('servicios.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Id Servicio:</strong>
                                    {{ $servicio->id_servicio }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Id Usuario:</strong>
                                    {{ $servicio->id_usuario }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Id Categoria:</strong>
                                    {{ $servicio->id_categoria }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Titulo:</strong>
                                    {{ $servicio->titulo }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Descripcion:</strong>
                                    {{ $servicio->descripcion }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Precio Min:</strong>
                                    {{ $servicio->precio_min }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Precio Max:</strong>
                                    {{ $servicio->precio_max }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Zona Servicio:</strong>
                                    {{ $servicio->zona_servicio }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Estado:</strong>
                                    {{ $servicio->estado }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha Creacion:</strong>
                                    {{ $servicio->fecha_creacion }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
