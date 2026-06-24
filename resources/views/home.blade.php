@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card fade-in-up">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-speedometer2 text-primary me-2"></i>{{ __('Dashboard') }}</h5>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="text-center py-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                        <h3 class="mt-3">{{ __('You are logged in!') }}</h3>
                        <p class="text-muted">Bienvenido a TeloHago</p>
                        
                        @auth
                            @if(auth()->user()->es_cliente)
                                <a href="{{ route('jobs.index') }}" class="btn btn-primary-custom mt-3">
                                    <i class="bi bi-briefcase me-2"></i>Ver Trabajos
                                </a>
                            @elseif(auth()->user()->es_trabajador)
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <a href="{{ route('jobs.index') }}" class="btn btn-primary-custom mt-3">
                                        <i class="bi bi-search me-2"></i>Buscar Trabajos
                                    </a>
                                    <a href="{{ route('dashboard.trabajador') }}" class="btn btn-outline-primary mt-3">
                                        <i class="bi bi-speedometer2 me-2"></i>Mi Panel
                                    </a>
                                    <a href="{{ route('solicitudes.recibidas') }}" class="btn btn-outline-secondary mt-3">
                                        <i class="bi bi-send-check me-2"></i>Mis Solicitudes
                                    </a>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
