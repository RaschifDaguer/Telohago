@extends('layouts.app')

@section('title', 'Solicitudes y Publicaciones')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4 page-header">
                <h1 class="h3 mb-0">
                    <i class="bi bi-send-check text-primary me-2"></i> Solicitudes y Publicaciones
                </h1>
                <a href="{{ route('jobs.create') }}" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle"></i> Publicar Servicio
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm fade-in-up">
                <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <div>
                        <div class="text-muted small">Calificación General del Trabajador</div>
                        <div class="h2 mb-1">{{ number_format($usuario->puntuacion_promedio ?? 0, 1) }}/5</div>
                        <div>
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= round($usuario->puntuacion_promedio ?? 0) ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                            @endfor
                        </div>
                    </div>
                    <div class="text-md-end">
                        <div class="small text-muted">Total de reseñas</div>
                        <div class="h4 mb-0">{{ $usuario->total_resenas ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card fade-in-up">
                <div class="stat-icon" style="background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%); color: white;">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <div class="stat-value">{{ $stats['servicios_publicados'] ?? 0 }}</div>
                <div class="stat-label">Servicios Publicados</div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card fade-in-up delay-1">
                <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <i class="bi bi-play-circle-fill"></i>
                </div>
                <div class="stat-value">{{ $stats['servicios_activos'] ?? 0 }}</div>
                <div class="stat-label">Servicios Activos</div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card fade-in-up delay-2">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                    <i class="bi bi-inbox-fill"></i>
                </div>
                <div class="stat-value">{{ $stats['solicitudes_recibidas'] ?? 0 }}</div>
                <div class="stat-label">Solicitudes Recibidas</div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card fade-in-up delay-3">
                <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white;">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="stat-value">{{ $stats['solicitudes_aceptadas'] ?? 0 }}</div>
                <div class="stat-label">Aceptadas</div>
            </div>
        </div>
    </div>

    <!-- Tabs para organizar la información -->
    <ul class="nav nav-tabs mb-4" id="workPanel" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="servicios-tab" data-bs-toggle="tab" data-bs-target="#servicios" type="button" role="tab">
                <i class="bi bi-briefcase me-2"></i> Mis Servicios
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="solicitudes-tab" data-bs-toggle="tab" data-bs-target="#solicitudes" type="button" role="tab">
                <i class="bi bi-inbox me-2"></i> Solicitudes Recibidas ({{ $stats['solicitudes_recibidas'] ?? 0 }})
            </button>
        </li>
    </ul>

    <!-- Contenido de Tabs -->
    <div class="tab-content" id="workPanelContent">
        <!-- Tab: Servicios Publicados -->
        <div class="tab-pane fade show active" id="servicios" role="tabpanel">
            <div class="card fade-in-up">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-briefcase text-primary me-2"></i> Mis Servicios Publicados
                    </h5>
                </div>
                <div class="card-body">
                    @if($servicios->count() > 0)
                        <div class="row">
                            @foreach($servicios as $servicio)
                                <div class="col-md-6 mb-3">
                                    <div class="job-card h-100">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h5 class="fw-semibold text-truncate">
                                                    <a href="{{ route('jobs.show', $servicio) }}" class="text-decoration-none text-dark">
                                                        {{ $servicio->titulo }}
                                                    </a>
                                                </h5>
                                                <span class="badge badge-category">{{ $servicio->categoria->nombre }}</span>
                                            </div>
                                            <span class="badge badge-status badge-{{ $servicio->estado == 'activo' ? 'accepted' : 'pending' }}">
                                                {{ ucfirst($servicio->estado) }}
                                            </span>
                                        </div>

                                        <p class="mb-3 text-muted small">{{ Str::limit($servicio->descripcion, 80) }}</p>
                                        <div class="mb-2">
                                            <span class="badge bg-secondary">Calif. {{ number_format($usuario->puntuacion_promedio ?? 0, 1) }}/5</span>
                                        </div>

                                        <div class="mb-3">
                                            <small class="text-muted">
                                                <i class="bi bi-currency-dollar"></i> Bs {{ number_format($servicio->precio_min, 0, ',', '.') }} - Bs {{ number_format($servicio->precio_max, 0, ',', '.') }}
                                            </small>
                                            <br>
                                            <small class="text-muted">
                                                <i class="bi bi-geo-alt"></i> {{ $servicio->zona_servicio }}
                                            </small>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <a href="{{ route('jobs.show', $servicio) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                                                <i class="bi bi-eye"></i> Ver
                                            </a>
                                            <a href="{{ route('jobs.edit', $servicio) }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-4">
                            {{ $servicios->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-briefcase display-4 text-muted mb-3"></i>
                            <h6 class="text-muted mb-2">Aún no has publicado servicios</h6>
                            <p class="text-muted small mb-3">Comienza publicando tu primer servicio para que los clientes puedan encontrarte</p>
                            <a href="{{ route('jobs.create') }}" class="btn btn-primary-custom">
                                <i class="bi bi-plus-circle"></i> Publicar Mi Primer Servicio
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tab: Solicitudes Recibidas -->
        <div class="tab-pane fade" id="solicitudes" role="tabpanel">
            <div class="card fade-in-up">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                    <h5 class="mb-0">
                        <i class="bi bi-inbox text-primary me-2"></i> Solicitudes Recibidas de Clientes
                    </h5>
                    <div class="badge bg-warning text-dark py-2 px-3 rounded-pill">
                        <strong>Calificación del trabajador:</strong> {{ number_format($usuario->puntuacion_promedio ?? 0, 1) }}/5
                    </div>
                </div>
                <div class="card-body">
                    @if($solicitudes_recibidas->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Cliente</th>
                                        <th>Servicio</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($solicitudes_recibidas as $solicitud)
                                        <tr>
                                            <td>
                                                <strong>{{ $solicitud->cliente->nombre }} {{ $solicitud->cliente->apellido }}</strong>
                                            </td>
                                            <td>
                                                {{ $solicitud->servicio->titulo }}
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
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            {{ $solicitudes_recibidas->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-inbox display-4 text-muted mb-3"></i>
                            <h6 class="text-muted mb-2">Aún no tienes solicitudes</h6>
                            <p class="text-muted small">Cuando los clientes soliciten tus servicios, aparecerán aquí</p>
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
                        <div class="col-md-4 mb-2 mb-md-0">
                            <a href="{{ route('jobs.create') }}" class="btn btn-outline-primary w-100">
                                <i class="bi bi-plus-circle me-2"></i> Publicar Nuevo Servicio
                            </a>
                        </div>
                        <div class="col-md-4 mb-2 mb-md-0">
                            <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary w-100">
                                <i class="bi bi-search me-2"></i> Ver Servicios
                            </a>
                        </div>
                        <div class="col-md-4">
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

@push('scripts')
<script>
    // Restaurar tab activa desde localStorage
    const workPanelTabs = document.querySelectorAll('#workPanel button[data-bs-toggle="tab"]');
    workPanelTabs.forEach(tab => {
        tab.addEventListener('show.bs.tab', function (e) {
            localStorage.setItem('workPanelTab', e.target.getAttribute('data-bs-target'));
        });
    });

    const savedTab = localStorage.getItem('workPanelTab');
    if (savedTab) {
        const tab = new bootstrap.Tab(document.querySelector(`a[data-bs-target="${savedTab}"]`));
        tab.show();
    }
</script>
@endpush
@endsection