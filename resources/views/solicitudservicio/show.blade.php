@extends('layouts.app')

@section('template_title')
    {{ $solicitudservicio->name ?? __('Ver') . " " . __('Solicitud de Servicio') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card fade-in-up">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title"><i class="bi bi-clipboard-check text-primary me-2"></i>{{ __('Ver') }} Solicitud de Servicio</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary-custom btn-sm" href="{{ route('solicitudservicios.index') }}"> <i class="bi bi-arrow-left me-1"></i>{{ __('Volver') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-hash text-muted me-1"></i>Id Solicitud:</strong>
                                    {{ $solicitudservicio->id_solicitud }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-person text-muted me-1"></i>Id Cliente:</strong>
                                    {{ $solicitudservicio->id_cliente }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-briefcase text-muted me-1"></i>Id Servicio:</strong>
                                    {{ $solicitudservicio->id_servicio }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-calendar-event text-muted me-1"></i>Fecha Solicitud:</strong>
                                    {{ $solicitudservicio->fecha_solicitud }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-info-circle text-muted me-1"></i>Estado:</strong>
                                    <span class="badge-status badge-{{ strtolower($solicitudservicio->estado) }}">{{ $solicitudservicio->estado }}</span>
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-geo-alt text-muted me-1"></i>Direccion Trabajo:</strong>
                                    {{ $solicitudservicio->direccion_trabajo }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-text-paragraph text-muted me-1"></i>Descripcion Extra:</strong>
                                    {{ $solicitudservicio->descripcion_extra }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
