@extends('layouts.app')

@section('title', 'Mis Aplicaciones')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4 page-header">
                <h1><i class="bi bi-send-check text-primary me-2"></i> Mis Aplicaciones</h1>
                <a href="{{ route('jobs.index') }}" class="btn btn-primary-custom">
                    <i class="bi bi-search"></i> Buscar Más Trabajos
                </a>
            </div>
        </div>
    </div>

@if($applications->count() > 0)
    <div class="row">
        @foreach($applications as $application)
            <div class="col-md-6 col-lg-4 mb-4 fade-in-up delay-{{ $loop->iteration % 4 + 1 }}">
                <div class="job-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="category-tag badge-category">{{ $application->servicio->categoria->nombre }}</span>
                        <span class="badge badge-status badge-{{ $application->estado == 'aceptado' ? 'accepted' : ($application->estado == 'rechazado' ? 'rejected' : 'pending') }}">
                            {{ ucfirst($application->estado) }}
                        </span>
                    </div>

                    <h5 class="mb-2">
                        <a href="{{ route('jobs.show', $application->servicio) }}" class="text-decoration-none text-dark fw-semibold">
                            {{ Str::limit($application->servicio->titulo, 40) }}
                        </a>
                    </h5>

                    <p class="text-muted mb-3" style="font-size: 0.875rem;">
                        {{ Str::limit($application->servicio->descripcion, 80) }}
                    </p>

                    <div class="d-flex align-items-center mb-3">
                        <small class="text-muted">
                            <i class="bi bi-geo-alt me-1"></i> {{ $application->servicio->zona_servicio }}
                        </small>
                        <small class="text-muted ms-3">
                            <i class="bi bi-calendar me-1"></i> {{ $application->fecha_solicitud->format('d/m/Y') }}
                        </small>
                    </div>

                    <div class="mb-3">
                        <span class="price-tag">${{ number_format($application->servicio->precio_min, 0, ',', '.') }} - ${{ number_format($application->servicio->precio_max, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-person me-1"></i> {{ $application->servicio->usuario->nombre }} {{ $application->servicio->usuario->apellido }}
                        </small>
                    </div>

                    <hr class="my-3">

                    <div class="d-flex gap-2">
                        <a href="{{ route('applications.show', $application) }}" class="btn btn-sm btn-outline-primary flex-fill">
                            <i class="bi bi-eye me-1"></i> Ver Detalles
                        </a>
                        @if($application->estado == 'pendiente')
                            <form method="POST" action="{{ route('applications.destroy', $application) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro de eliminar esta aplicación?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Paginación -->
    @if($applications->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $applications->links() }}
        </div>
    @endif
@else
    <div class="card fade-in-up">
        <div class="card-body text-center py-5">
            <i class="bi bi-send-check" style="font-size: 4rem; color: #9ca3af;"></i>
            <h4 class="mt-3 text-muted">No tienes aplicaciones aún</h4>
            <p class="text-muted">Explora los trabajos disponibles y aplica a los que te interesen</p>
            <a href="{{ route('jobs.index') }}" class="btn btn-primary-custom mt-2">
                <i class="bi bi-search"></i> Buscar Trabajos
            </a>
        </div>
    </div>
@endif
</div>
@endsection