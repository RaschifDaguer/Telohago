@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <!-- Worker Card Sidebar -->
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-body text-center">
                    @if($usuario->foto_perfil)
                        <img src="{{ asset('storage/' . $usuario->foto_perfil) }}" 
                             alt="{{ $usuario->nombre }}" 
                             class="rounded-circle mb-3" 
                             style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 120px; height: 120px;">
                            <i class="fas fa-user text-white" style="font-size: 50px;"></i>
                        </div>
                    @endif
                    
                    <h5>{{ $usuario->nombre }} {{ $usuario->apellido }}</h5>
                    
                    <!-- Rating Badge -->
                    <div class="mb-3 p-3 bg-light rounded">
                        <div class="display-5 text-warning">
                            {{ str_repeat('★', floor($usuario->puntuacion_promedio)) }}{{ str_repeat('☆', 5 - floor($usuario->puntuacion_promedio)) }}
                        </div>
                        <div class="h5">{{ number_format($usuario->puntuacion_promedio, 1) }}/5</div>
                        <small class="text-muted">{{ $usuario->total_resenas }} reseña{{ $usuario->total_resenas !== 1 ? 's' : '' }}</small>
                    </div>

                    <!-- Contact Info -->
                    @if($usuario->telefono)
                        <p class="small mb-2">
                            <i class="fas fa-phone text-primary"></i> 
                            {{ $usuario->telefono }}
                        </p>
                    @endif
                    
                    @if($usuario->zona)
                        <p class="small mb-2">
                            <i class="fas fa-map-marker-alt text-danger"></i> 
                            {{ $usuario->zona }}
                        </p>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 mt-3">
                        @if(auth()->check() && auth()->id() !== $usuario->id_usuario)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $usuario->telefono) }}?text=Hola%20{{ urlencode($usuario->nombre) }}" 
                               class="btn btn-success btn-sm" 
                               target="_blank">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <a href="mailto:{{ $usuario->correo }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-envelope"></i> Email
                            </a>
                        @endif
                        <a href="{{ route('resenas.user-profile', $usuario->id_usuario) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-comments"></i> Ver Reseñas
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <!-- Reviews List -->
            <h3 class="mb-4">
                <i class="fas fa-star"></i> Reseñas y Comentarios
            </h3>

            @if($resenas->count() > 0)
                @foreach($resenas as $resena)
                    <div class="card mb-3 border-start border-{{ ['danger', 'warning', 'info', 'warning', 'success'][min($resena->puntuacion - 1, 4)] }}" 
                         style="border-start-width: 4px;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="mb-1">
                                        @if($resena->usuarioCliente)
                                            {{ $resena->usuarioCliente->nombre }} {{ $resena->usuarioCliente->apellido }}
                                        @else
                                            Usuario Anónimo
                                        @endif
                                    </h6>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($resena->fecha)->diffForHumans() }}
                                    </small>
                                </div>
                                <div class="text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $resena->puntuacion)
                                            <span class="text-warning">★</span>
                                        @else
                                            <span class="text-muted">☆</span>
                                        @endif
                                    @endfor
                                    <br><small>{{ $resena->puntuacion }}/5</small>
                                </div>
                            </div>

                            <p class="card-text">{{ $resena->comentario }}</p>

                            @if($resena->respuesta)
                                <div class="card bg-light mt-3">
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

                <!-- Pagination -->
                <nav>
                    {{ $resenas->links() }}
                </nav>
            @else
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-comment-slash" style="font-size: 40px; opacity: 0.5;"></i>
                    <p class="mt-3">Este usuario aún no tiene reseñas.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
