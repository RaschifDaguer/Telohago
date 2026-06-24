@extends('layouts.app')

@section('template_title')
    {{ $reporte->name ?? __('Ver') . " " . __('Reporte') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card fade-in-up">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title"><i class="bi bi-exclamation-triangle text-primary me-2"></i>{{ __('Ver') }} Reporte</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary-custom btn-sm" href="{{ route('reportes.index') }}"> <i class="bi bi-arrow-left me-1"></i>{{ __('Volver') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-hash text-muted me-1"></i>Id Reporte:</strong>
                                    {{ $reporte->id_reporte }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-person-x text-muted me-1"></i>Id Usuario Reportado:</strong>
                                    {{ $reporte->id_usuario_reportado }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-person text-muted me-1"></i>Id Usuario Reporta:</strong>
                                    {{ $reporte->id_usuario_reporta }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-chat-left-text text-muted me-1"></i>Motivo:</strong>
                                    {{ $reporte->motivo }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-info-circle text-muted me-1"></i>Estado:</strong>
                                    <span class="badge-status badge-{{ strtolower($reporte->estado) }}">{{ $reporte->estado }}</span>
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-calendar-event text-muted me-1"></i>Fecha:</strong>
                                    {{ $reporte->fecha }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
