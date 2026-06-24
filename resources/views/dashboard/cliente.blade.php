@extends('layouts.app')

@section('title', 'Panel del Cliente')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4 page-header">
                <h1 class="h3 mb-0">
                    <i class="bi bi-speedometer2 text-primary me-2"></i> Mi Panel de Cliente
                </h1>
                <a href="{{ route('jobs.index') }}" class="btn btn-primary-custom">
                    <i class="bi bi-search"></i> Buscar Servicios
                </a>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card fade-in-up">
                <div class="stat-icon" style="background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%); color: white;">
                    <i class="bi bi-send-fill"></i>
                </div>
                <div class="stat-value">{{ $stats['solicitudes_enviadas'] ?? 0 }}</div>
                <div class="stat-label">Solicitudes Enviadas</div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card fade-in-up delay-1">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <div class="stat-value">{{ $stats['solicitudes_pendientes'] ?? 0 }}</div>
                <div class="stat-label">Pendientes de Respuesta</div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card fade-in-up delay-2">
                <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="stat-value">{{ $stats['solicitudes_aceptadas'] ?? 0 }}</div>
                <div class="stat-label">Aceptadas</div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card fade-in-up delay-3">
                <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white;">
                    <i class="bi bi-flag-fill"></i>
                </div>
                <div class="stat-value">{{ $stats['solicitudes_completadas'] ?? 0 }}</div>
                <div class="stat-label">Completadas</div>
            </div>
        </div>
    </div>

    <!-- Mis Solicitudes -->
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card fade-in-up delay-2">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-list text-primary me-2"></i> Mis Solicitudes Enviadas
                    </h5>
                </div>
                <div class="card-body">
                    @if($solicitudes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Servicio</th>
                                        <th>Trabajador</th>
                                        <th>Fecha de Solicitud</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($solicitudes as $solicitud)
                                        <tr>
                                            <td>
                                                <strong>{{ $solicitud->servicio->titulo }}</strong><br>
                                                <small class="text-muted">{{ Str::limit($solicitud->servicio->descripcion, 50) }}</small>
                                            </td>
                                            <td>
                                                {{ $solicitud->servicio->usuario->nombre }} {{ $solicitud->servicio->usuario->apellido }}
                                            </td>
                                            <td>
                                                {{ $solicitud->fecha_solicitud->format('d/m/Y H:i') }}
                                            </td>
                                            <td>
                                                <span class="badge badge-status badge-{{ $solicitud->estado == 'aceptado' ? 'accepted' : ($solicitud->estado == 'rechazado' ? 'rejected' : 'pending') }}">
                                                    {{ ucfirst($solicitud->estado) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('applications.show', $solicitud) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i> Ver Detalles
                                                </a>
                                                @if($solicitud->estado === 'finalizado')
                                                    @if(!$solicitud->resena)
                                                        <a href="{{ route('resenas.create-for-application', $solicitud->id_solicitud) }}" class="btn btn-sm btn-success ms-1">
                                                            <i class="bi bi-star"></i> Dejar reseña
                                                        </a>
                                                    @else
                                                        <span class="badge bg-success ms-2">Reseñado</span>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            {{ $solicitudes->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-send display-4 text-muted mb-3"></i>
                            <h6 class="text-muted mb-2">Aún no has enviado ninguna solicitud</h6>
                            <p class="text-muted small mb-3">Explora los servicios disponibles y realiza tu primera solicitud</p>
                            <a href="{{ route('jobs.index') }}" class="btn btn-primary-custom">
                                <i class="bi bi-search"></i> Explorar Servicios
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card fade-in-up delay-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-lightning text-warning me-2"></i> Acciones Rápidas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary w-100">
                                <i class="bi bi-search me-2"></i> Buscar Servicios
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary w-100">
                                <i class="bi bi-person me-2"></i> Editar Mi Perfil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection