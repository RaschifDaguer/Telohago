@extends('layouts.app')

@section('template_title')
    {{ $pago->name ?? __('Ver') . " " . __('Pago') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default fade-in-up">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title"><i class="bi bi-currency-dollar text-primary me-2"></i>{{ __('Ver') }} Pago</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('pagos.index') }}"> <i class="bi bi-arrow-left"></i> {{ __('Volver') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-hash text-primary me-1"></i>Id Pago:</strong>
                                    {{ $pago->id_pago }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-file-earmark-text text-primary me-1"></i>Id Solicitud:</strong>
                                    {{ $pago->id_solicitud }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-cash text-primary me-1"></i>Monto:</strong>
                                    {{ $pago->monto }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-check-circle text-primary me-1"></i>Estado:</strong>
                                    <span class="badge badge-status">{{ $pago->estado }}</span>
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-credit-card text-primary me-1"></i>Metodo Pago:</strong>
                                    {{ $pago->metodo_pago }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-calendar-event text-primary me-1"></i>Fecha Pago:</strong>
                                    {{ $pago->fecha_pago }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-upc-scan text-primary me-1"></i>Transaccion Id:</strong>
                                    {{ $pago->transaccion_id }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
