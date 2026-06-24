@extends('layouts.app')

@section('title', $job->titulo)

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card fade-in-up">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="h4 mb-0">{{ $job->titulo }}</h1>
                        <span class="badge-category">{{ $job->categoria->nombre }}</span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        @php
                            $rawZona = $job->zona_servicio ?? '';
                            $priceDetails = $rawZona;
                            $departamento = '';
                            $ubicacion = '';
                            if (str_contains($rawZona, 'DETALLES_START')) {
                                preg_match('/DETALLES_START\\n(.*)\\nDETALLES_END/s', $rawZona, $md);
                                $priceDetails = $md[1] ?? '';
                                preg_match('/DEPARTAMENTO:(.*)\\nUBICACION:(.*)/s', $rawZona, $mu);
                                $departamento = trim($mu[1] ?? '');
                                $ubicacion = trim($mu[2] ?? '');
                            }
                        @endphp

                        <div class="col-md-6">
                            <h5 class="fw-semibold"><i class="bi bi-currency-dollar text-success me-2"></i>Presupuesto</h5>
                            <p class="text-success h5 mb-0 fw-bold" style="white-space: pre-wrap;">{{ $priceDetails }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="fw-semibold"><i class="bi bi-geo-alt text-primary me-2"></i>Ubicación</h5>
                            <p class="mb-0">
                                <i class="bi bi-geo-alt"></i>
                                @if($departamento)
                                    <strong>{{ $departamento }}</strong>
                                    @if($ubicacion)
                                        - <span style="white-space: pre-wrap;">{{ $ubicacion }}</span>
                                    @endif
                                @else
                                    <span style="white-space: pre-wrap;">{{ $job->zona_servicio }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-semibold"><i class="bi bi-text-paragraph text-primary me-2"></i>Descripción del trabajo</h5>
                        <p class="lead">{{ $job->descripcion }}</p>
                    </div>

                    @php
                        $reviews = $job->solicitudservicios->map(function($s){ return $s->resena ?? null; })->filter();
                        $avg = $reviews->avg('puntuacion');
                        $avgFormatted = $avg ? number_format($avg, 1) : null;
                        $comments = $reviews->filter(function($r){ return !empty($r->comentario); });
                    @endphp

                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-star text-warning me-2"></i>Reseñas</h5>
                            <div>
                                    @if($avgFormatted)
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <span class="fw-semibold ms-1">{{ $avgFormatted }}</span>
                                    @else
                                        <span class="text-muted">Sin calificaciones</span>
                                    @endif
                                    <small class="text-muted ms-2">({{ $reviews->count() }} reseñas)</small>
                                </div>
                        </div>
                        <div class="card-body">
                            @if($comments->isEmpty())
                                <p class="text-muted mb-0">Aún no hay comentarios para este trabajo.</p>
                            @else
                                @foreach($comments as $review)
                                    <div class="d-flex mb-3">
                                        <div class="me-3">
                                            <div class="avatar">{{ optional($review->usuarioCliente)->nombre ? substr(optional($review->usuarioCliente)->nombre,0,1) : 'U' }}</div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <strong>{{ optional($review->usuarioCliente)->nombre ?? 'Usuario' }} {{ optional($review->usuarioCliente)->apellido ?? '' }}</strong>
                                                    <div class="small">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= intval($review->puntuacion))
                                                                <i class="bi bi-star-fill text-warning"></i>
                                                            @else
                                                                <i class="bi bi-star text-muted"></i>
                                                            @endif
                                                        @endfor
                                                        <span class="text-muted ms-2">{{ $review->puntuacion }} pts</span>
                                                    </div>
                                                </div>
                                                <div class="text-muted small">{{ $review->fecha ?? '' }}</div>
                                            </div>
                                            <p class="mb-0 mt-2">{{ $review->comentario }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    @if($job->multimediaservicios->isNotEmpty())
                        <div class="mb-4">
                            <h5 class="fw-semibold"><i class="bi bi-images text-primary me-2"></i>Imágenes del servicio</h5>
                            <div class="row g-3">
                                @foreach($job->multimediaservicios as $media)
                                    <div class="col-md-4">
                                        <div class="ratio ratio-4x3 rounded overflow-hidden border">
                                            <img src="{{ Storage::url($media->url) }}" class="img-fluid object-cover" alt="Imagen del servicio">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="fw-semibold"><i class="bi bi-person text-primary me-2"></i>Publicado por</h5>
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-lg me-3">
                                    {{ substr($job->usuario->nombre, 0, 1) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $job->usuario->nombre }} {{ $job->usuario->apellido }}</h6>
                                    <small class="text-muted">Trabajador</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="fw-semibold"><i class="bi bi-calendar text-primary me-2"></i>Fecha de publicación</h5>
                            <p class="mb-0">
                                <i class="bi bi-calendar"></i> {{ $job->fecha_creacion->format('d/m/Y H:i') }}
                            </p>
                            <small class="text-muted">Estado: <span class="badge badge-status badge-{{ $job->estado == 'activo' ? 'accepted' : 'pending' }}">{{ ucfirst($job->estado) }}</span></small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Solicitudes al servicio (solo visible para el trabajador propietario) -->
            @auth
                @if(auth()->user()->es_trabajador && auth()->user()->id_usuario == $job->id_usuario)
                    <div class="card mt-4 fade-in-up delay-1">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-send-check text-primary me-2"></i>Solicitudes recibidas ({{ $job->solicitudservicios->count() }})</h5>
                        </div>
                        <div class="card-body">
                            @forelse($job->solicitudservicios as $application)
                                <div class="border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6>{{ $application->cliente->nombre }} {{ $application->cliente->apellido }}</h6>
                                            <p class="mb-1">{{ $application->descripcion_extra }}</p>
                                            <small class="text-muted">
                                                Solicitó el {{ $application->fecha_solicitud->format('d/m/Y') }}
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge badge-status badge-{{ $application->estado == 'aceptado' ? 'accepted' : ($application->estado == 'rechazado' ? 'rejected' : 'pending') }}">
                                            {{ ucfirst($application->estado) }}
                                        </span>
                                    </div>
                                </div>
                                @if($application->estado == 'pendiente')
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-success btn-sm me-2 accept-application" data-application-id="{{ $application->id_solicitud }}">
                                            <i class="bi bi-check"></i> Aceptar
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm reject-application" data-application-id="{{ $application->id_solicitud }}">
                                            <i class="bi bi-x"></i> Rechazar
                                        </button>
                                    </div>
                                @elseif(in_array($application->estado, ['aceptado','en_proceso']))
                                    <div class="mt-2">
                                        <a href="{{ route('applications.finalize', $application) }}" class="btn btn-success btn-sm me-2">
                                            <i class="bi bi-check2-square"></i> Finalizar trabajo
                                        </a>
                                        <a href="{{ route('chats.open-by-solicitud', $application->id_solicitud) }}" class="btn btn-sm btn-primary me-2">
                                            <i class="bi bi-chat-dots"></i> Chat
                                        </a>
                                        <a href="{{ route('jobs.show', $job) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Detalles
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted mb-0">Aún no hay solicitudes para este servicio.</p>
                        @endforelse
                    </div>
                </div>
            @endif
        @endauth
    </div>

    <div class="col-lg-4">
        <!-- Acciones -->
        <div class="card fade-in-up delay-1">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-gear text-primary me-2"></i>Acciones</h5>
            </div>
            <div class="card-body">
                @auth
                    @if(auth()->user()->es_cliente && $job->estado == 'activo' && auth()->id() != $job->id_usuario)
                            @if(!$yaSolicito)
                                <a href="{{ route('applications.create', ['job_id' => $job->id_servicio]) }}" class="btn btn-success w-100 mb-2">
                                <i class="bi bi-send"></i> Solicitar servicio
                            </a>
                        @else
                            <button class="btn btn-secondary w-100 mb-2" disabled>
                                <i class="bi bi-check-circle"></i> Ya has solicitado
                            </button>
                        @endif
                    @endif

                    @if(auth()->user()->es_trabajador && auth()->user()->id_usuario == $job->id_usuario)
                        <a href="{{ route('jobs.edit', $job) }}" class="btn btn-primary-custom w-100 mb-2">
                            <i class="bi bi-pencil"></i> Editar servicio
                        </a>
                        <form method="POST" action="{{ route('jobs.destroy', $job) }}" onsubmit="return confirm('¿Estás seguro de eliminar este servicio?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-trash"></i> Eliminar servicio
                            </button>
                        </form>
                    @endif
                @else
                    <p class="text-muted mb-0">Inicia sesión para solicitar este servicio.</p>
                @endauth
            </div>
        </div>

        <!-- Información adicional -->
        <div class="card mt-4 fade-in-up delay-2">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle text-primary me-2"></i>Información adicional</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="bi bi-clock text-muted me-2"></i>
                        <strong>Publicado:</strong> {{ $job->fecha_creacion->diffForHumans() }}
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-muted me-2"></i>
                        <strong>Estado:</strong> <span class="badge badge-status badge-{{ $job->estado == 'activo' ? 'accepted' : 'pending' }}">{{ ucfirst($job->estado) }}</span>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-collection text-muted me-2"></i>
                        <strong>Categoría:</strong> {{ $job->categoria->nombre }}
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-tag text-muted me-2"></i>
                        <strong>Detalle de servicios:</strong>
                        <div style="white-space: pre-wrap; margin-top:6px;">{{ $priceDetails }}</div>
                    </li>
                    @if($departamento)
                    <li class="mb-2">
                        <i class="bi bi-geo-alt text-muted me-2"></i>
                        <strong>Departamento:</strong> {{ $departamento }}
                    </li>
                    @endif
                    @if($ubicacion)
                    <li class="mb-2">
                        <i class="bi bi-pin text-muted me-2"></i>
                        <strong>Ubicación:</strong> <span style="white-space: pre-wrap;">{{ $ubicacion }}</span>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function handleApplicationAction(button, action) {
    const applicationId = button.dataset.applicationId;
    const actionLabel = action === 'accept' ? 'aceptar' : 'rechazar';

    if (!applicationId) {
        return;
    }

    if (confirm(`¿${actionLabel === 'aceptar' ? 'Aceptar' : 'Rechazar'} esta aplicación?`)) {
        // Aquí iría la lógica para aceptar o rechazar la aplicación
        // Por ahora, solo mostramos un mensaje
        alert(`Funcionalidad para ${actionLabel} la aplicación ${applicationId} en desarrollo`);
    }
}

document.querySelectorAll('.accept-application').forEach(button => {
    button.addEventListener('click', () => handleApplicationAction(button, 'accept'));
});

document.querySelectorAll('.reject-application').forEach(button => {
    button.addEventListener('click', () => handleApplicationAction(button, 'reject'));
});
</script>
@endsection