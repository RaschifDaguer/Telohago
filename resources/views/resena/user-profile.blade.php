@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- User Profile Header -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start">
                        <!-- User Avatar -->
                        <div class="me-4">
                            @if($usuario->foto_perfil)
                                <img src="{{ asset('storage/' . $usuario->foto_perfil) }}" 
                                     alt="{{ $usuario->nombre }}" 
                                     class="rounded-circle" 
                                     style="width: 100px; height: 100px; object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
                                     style="width: 100px; height: 100px;">
                                    <i class="fas fa-user text-white" style="font-size: 40px;"></i>
                                </div>
                            @endif
                        </div>
                        
                        <!-- User Info -->
                        <div class="flex-grow-1">
                            <h2 class="mb-2">{{ $usuario->nombre }} {{ $usuario->apellido }}</h2>
                            
                            <!-- Rating Section -->
                            <div class="mb-3">
                                <h5 class="text-warning mb-2">
                                    <span class="fs-4">{{ str_repeat('★', floor($usuario->puntuacion_promedio)) }}{{ str_repeat('☆', 5 - floor($usuario->puntuacion_promedio)) }}</span>
                                    <span class="ms-2">{{ $usuario->puntuacion_promedio }}/5</span>
                                </h5>
                                <small class="text-muted">
                                    Basado en <strong>{{ $usuario->total_resenas }}</strong> 
                                    reseña{{ $usuario->total_resenas !== 1 ? 's' : '' }}
                                </small>
                            </div>
                            
                            <!-- User Info -->
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <small class="text-muted">📧 {{ $usuario->correo }}</small><br>
                                    @if($usuario->telefono)
                                        <small class="text-muted">📱 {{ $usuario->telefono }}</small><br>
                                    @endif
                                    @if($usuario->zona)
                                        <small class="text-muted">📍 {{ $usuario->zona }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="row">
        <div class="col-md-12">
            <h3 class="mb-4">
                <i class="fas fa-comments"></i> Reseñas y Comentarios 
                <span class="badge bg-primary">{{ $usuario->total_resenas }}</span>
            </h3>

            @if($resenas->count() > 0)
                <div class="space-y-3">
                    @foreach($resenas as $resena)
                        <div class="card mb-3 border-left-{{ ['danger', 'warning', 'info', 'warning', 'success'][min($resena->puntuacion - 1, 4)] }}">
                            <div class="card-body">
                                <!-- Review Header -->
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="d-flex align-items-center flex-grow-1">
                                        @if($resena->usuarioCliente && $resena->usuarioCliente->foto_perfil)
                                            <img src="{{ asset('storage/' . $resena->usuarioCliente->foto_perfil) }}" 
                                                 alt="{{ $resena->usuarioCliente->nombre }}" 
                                                 class="rounded-circle me-3" 
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                        @endif
                                        
                                        <div>
                                            <h6 class="mb-1">
                                                {{ $resena->usuarioCliente ? $resena->usuarioCliente->nombre . ' ' . $resena->usuarioCliente->apellido : 'Usuario anónimo' }}
                                            </h6>
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($resena->fecha)->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                    
                                    <!-- Rating Stars -->
                                    <div class="text-warning text-end">
                                        <div style="font-size: 18px;">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $resena->puntuacion)
                                                    <span class="text-warning">★</span>
                                                @else
                                                    <span class="text-muted">☆</span>
                                                @endif
                                            @endfor
                                        </div>
                                        <small class="text-muted">{{ $resena->puntuacion }}/5</small>
                                    </div>
                                </div>

                                <!-- Comment -->
                                <div class="mb-3">
                                    <p class="card-text">{{ $resena->comentario }}</p>
                                </div>

                                <!-- Job Service Info -->
                                @if($resena->solicitudservicio && $resena->solicitudservicio->servicio)
                                    <div class="bg-light p-2 rounded mb-3">
                                        <small class="text-muted">
                                            <strong>Servicio:</strong> 
                                            <a href="{{ route('servicios.show', $resena->solicitudservicio->servicio->id_servicio) }}">
                                                {{ $resena->solicitudservicio->servicio->titulo }}
                                            </a>
                                        </small>
                                    </div>
                                @endif

                                <!-- Response from Worker -->
                                @if($resena->respuesta)
                                    <div class="card bg-light border-0 mt-3">
                                        <div class="card-body">
                                            <h6 class="card-title text-success mb-2">
                                                <i class="fas fa-reply"></i> Respuesta de {{ $usuario->nombre }}:
                                            </h6>
                                            <p class="card-text mb-0">{{ $resena->respuesta }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <nav class="mt-4">
                    {{ $resenas->links() }}
                </nav>
            @else
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-comment-slash" style="font-size: 40px; opacity: 0.5;"></i>
                    <p class="mt-3 mb-0">No hay reseñas aún. Este usuario aún no ha completado ningún trabajo.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-4">
        <a href="javascript:history.back()" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

<style>
    .border-left-danger {
        border-left: 4px solid #dc3545 !important;
    }
    .border-left-warning {
        border-left: 4px solid #ffc107 !important;
    }
    .border-left-info {
        border-left: 4px solid #17a2b8 !important;
    }
    .border-left-success {
        border-left: 4px solid #28a745 !important;
    }
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
</style>
@endsection
