@extends('layouts.app')

@section('template_title')
    {{ $mensaje->name ?? __('Ver') . " " . __('Mensaje') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card fade-in-up">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title"><i class="bi bi-chat-dots text-primary me-2"></i>{{ __('Ver') }} Mensaje</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary-custom btn-sm" href="{{ route('mensajes.index') }}"> <i class="bi bi-arrow-left me-1"></i>{{ __('Volver') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-hash text-muted me-1"></i>Id Mensaje:</strong>
                                    {{ $mensaje->id_mensaje }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-chat-square text-muted me-1"></i>Id Chat:</strong>
                                    {{ $mensaje->id_chat }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-person text-muted me-1"></i>Id Emisor:</strong>
                                    {{ $mensaje->id_emisor }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-chat-text text-muted me-1"></i>Mensaje:</strong>
                                    {{ $mensaje->mensaje }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-tag text-muted me-1"></i>Tipo Mensaje:</strong>
                                    {{ $mensaje->tipo_mensaje }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-link-45deg text-muted me-1"></i>Archivo Url:</strong>
                                    {{ $mensaje->archivo_url }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-calendar-event text-muted me-1"></i>Fecha Envio:</strong>
                                    {{ $mensaje->fecha_envio }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-check-circle text-muted me-1"></i>Leido:</strong>
                                    {{ $mensaje->leido }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-pencil text-muted me-1"></i>Editado:</strong>
                                    {{ $mensaje->editado }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
