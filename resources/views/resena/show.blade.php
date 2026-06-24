@extends('layouts.app')

@section('template_title')
    {{ $resena->name ?? __('Ver') . " " . __('Reseña') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card fade-in-up">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title"><i class="bi bi-star text-primary me-2"></i>{{ __('Ver') }} Reseña</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary-custom btn-sm" href="{{ route('resenas.index') }}"> <i class="bi bi-arrow-left me-1"></i>{{ __('Volver') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-hash text-muted me-1"></i>Id Resena:</strong>
                                    {{ $resena->id_resena }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-clipboard text-muted me-1"></i>Id Solicitud:</strong>
                                    {{ $resena->id_solicitud }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-person text-muted me-1"></i>Id Cliente:</strong>
                                    {{ $resena->id_cliente }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-person-badge text-muted me-1"></i>Id Trabajador:</strong>
                                    {{ $resena->id_trabajador }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-star text-muted me-1"></i>Puntuacion:</strong>
                                    <span class="badge-status badge-{{ $resena->puntuacion >= 4 ? 'active' : 'inactive' }}">{{ $resena->puntuacion }} <i class="bi bi-star-fill"></i></span>
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-chat-left-text text-muted me-1"></i>Comentario:</strong>
                                    {{ $resena->comentario }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-reply text-muted me-1"></i>Respuesta:</strong>
                                    {{ $resena->respuesta }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-calendar-event text-muted me-1"></i>Fecha:</strong>
                                    {{ $resena->fecha }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
