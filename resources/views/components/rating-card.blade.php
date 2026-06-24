<!-- Worker Rating Card Component -->
<div class="card shadow-sm h-100">
    <div class="card-body text-center">
        <!-- Rating Section -->
        <div class="mb-3">
            <div class="display-6 text-warning">
                @php
                    $rating = $usuario->puntuacion_promedio ?? 0;
                    echo str_repeat('★', floor($rating)) . str_repeat('☆', 5 - floor($rating));
                @endphp
            </div>
            <h5 class="text-muted">{{ number_format($usuario->puntuacion_promedio ?? 0, 1) }}/5</h5>
            <small class="text-muted">
                {{ $usuario->total_resenas ?? 0 }} reseña{{ ($usuario->total_resenas ?? 0) !== 1 ? 's' : '' }}
            </small>
        </div>

        <!-- View Reviews Button -->
        <a href="{{ route('resenas.user-profile', $usuario->id_usuario) }}" class="btn btn-sm btn-outline-primary w-100">
            <i class="fas fa-comments"></i> Ver Reseñas
        </a>
    </div>
</div>
