@extends('layouts.app')

@section('template_title')
    {{ $historialestado->name ?? __('Show') . " " . __('Historialestado') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Historialestado</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('historialestados.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Id Historial:</strong>
                                    {{ $historialestado->id_historial }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Id Solicitud:</strong>
                                    {{ $historialestado->id_solicitud }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Estado:</strong>
                                    {{ $historialestado->estado }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha:</strong>
                                    {{ $historialestado->fecha }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
