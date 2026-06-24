@extends('layouts.app')

@section('title', 'Detalles de Aplicación')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-send-check"></i> Detalles de Aplicación
                    </h4>
                    <a href="{{ route('applications.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
            </div>

            <div class="card-body">
                <!-- Estado de la aplicación -->
                <div class="alert alert-{{ $application->estado == 'aceptado' ? 'success' : ($application->estado == 'rechazado' ? 'danger' : 'warning') }} mb-4">
                    <h5 class="alert-heading mb-2">
                        <i class="bi bi-info-circle"></i> Estado: {{ ucfirst($application->estado) }}
                    </h5>
                    @if($application->estado == 'pendiente')
                        <p class="mb-0">Tu aplicación está siendo revisada por el empleador.</p>
                    @elseif($application->estado == 'aceptado')
                        <p class="mb-0">¡Felicitaciones! Tu aplicación ha sido aceptada. El empleador se pondrá en contacto contigo pronto.</p>
                    @elseif($application->estado == 'rechazado')
                        <p class="mb-0">Tu aplicación no fue seleccionada esta vez. No te desanimes, hay muchas más oportunidades.</p>
                    @endif
                </div>

                <!-- Información del trabajo -->
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="mb-3">
                            <i class="bi bi-briefcase"></i> Trabajo Aplicado
                        </h5>
                        <div class="card border-primary">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ route('jobs.show', $application->servicio) }}" class="text-decoration-none">
                                        {{ $application->servicio->titulo }}
                                    </a>
                                </h5>
                                <p class="card-text">{{ $application->servicio->descripcion }}</p>

                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1">
                                            <strong><i class="bi bi-geo-alt"></i> Ubicación:</strong> {{ $application->servicio->zona_servicio }}
                                        </p>
                                        <p class="mb-1">
                                            <strong><i class="bi bi-cash"></i> Presupuesto:</strong>
                                            ${{ number_format($application->servicio->precio_min, 0) }} - ${{ number_format($application->servicio->precio_max, 0) }}
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1">
                                            <strong><i class="bi bi-person"></i> Empleador:</strong>
                                            {{ $application->servicio->usuario->nombre }} {{ $application->servicio->usuario->apellido }}
                                        </p>
                                        <p class="mb-1">
                                            <strong><i class="bi bi-tag"></i> Categoría:</strong>
                                            {{ $application->servicio->categoria->nombre }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de la aplicación -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h5 class="mb-3">
                            <i class="bi bi-file-text"></i> Detalles de tu Aplicación
                        </h5>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1">
                                            <strong><i class="bi bi-calendar"></i> Fecha de aplicación:</strong>
                                            {{ $application->fecha_solicitud->format('d/m/Y H:i') }}
                                        </p>
                                        <p class="mb-1">
                                            <strong><i class="bi bi-clock"></i> Fecha de solicitud:</strong>
                                            {{ optional($application->fecha_solicitud)->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        @if($application->descripcion_extra)
                                            <p class="mb-1">
                                                <strong><i class="bi bi-chat-text"></i> Tu mensaje:</strong>
                                            </p>
                                            <p class="text-muted">{{ $application->descripcion_extra }}</p>
                                        @else
                                            <p class="text-muted"><em>No incluiste un mensaje personalizado</em></p>
                                        @endif
                                    </div>
                                </div>

                                @if($application->detalles_finales)
                                    <hr>
                                    <h6 class="mt-4"><i class="bi bi-check-circle"></i> Detalles de finalización</h6>
                                    <p>{{ $application->detalles_finales }}</p>

                                    @if($application->fotos_finales)
                                        <div class="row g-3">
                                            @foreach($application->fotos_finales as $foto)
                                                <div class="col-sm-6 col-md-4">
                                                    <div class="ratio ratio-4x3 rounded overflow-hidden border">
                                                        <img src="{{ Storage::url($foto) }}" class="img-fluid object-cover" alt="Foto de comprobante">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Acciones -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('jobs.show', $application->servicio) }}" class="btn btn-primary">
                                <i class="bi bi-eye"></i> Ver Trabajo Completo
                            </a>

                            @if($application->estado == 'aceptado')
                                <a href="#" class="btn btn-success">
                                    <i class="bi bi-chat-dots"></i> Contactar Empleador
                                </a>
                            @endif

                            @auth
                                @if(auth()->user()->es_trabajador && $application->servicio->id_usuario == auth()->id() && in_array($application->estado, ['aceptado','en_proceso']))
                                    <a href="{{ route('applications.finalize', $application) }}" class="btn btn-success">
                                        <i class="bi bi-check2-square"></i> Finalizar trabajo
                                    </a>
                                @endif
                            @endauth

                            @if($application->estado == 'pendiente')
                                <form method="POST" action="{{ route('applications.destroy', $application) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta aplicación?')">
                                        <i class="bi bi-trash"></i> Cancelar Aplicación
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection