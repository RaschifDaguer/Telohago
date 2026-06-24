@extends('layouts.app')

@section('title', 'Aplicar a Trabajo')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-send"></i> Aplicar a Trabajo
                    </h4>
                    <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Volver al Trabajo
                    </a>
                </div>
            </div>

            <div class="card-body">
                <!-- Información del trabajo -->
                <div class="alert alert-info mb-4">
                    <h6 class="alert-heading mb-2">
                        <i class="bi bi-briefcase"></i> {{ $job->titulo }}
                    </h6>
                    <p class="mb-1">{{ Str::limit($job->descripcion, 100) }}</p>
                    <p class="mb-0">
                        <strong>Presupuesto:</strong> ${{ number_format($job->precio_min, 0) }} - ${{ number_format($job->precio_max, 0) }}
                        <span class="ms-3"><strong>Ubicación:</strong> {{ $job->zona_servicio }}</span>
                    </p>
                </div>

                <!-- Formulario de aplicación -->
                <form method="POST" action="{{ route('applications.store') }}">
                    @csrf

                    <input type="hidden" name="servicio_id" value="{{ $job->id_servicio }}">

                    <div class="mb-3">
                        <label for="mensaje" class="form-label">
                            <i class="bi bi-chat-text"></i> Mensaje Personalizado (Opcional)
                        </label>
                        <textarea
                            class="form-control @error('mensaje') is-invalid @enderror"
                            id="mensaje"
                            name="mensaje"
                            rows="4"
                            placeholder="Cuéntale al empleador por qué eres el candidato ideal para este trabajo. Menciona tu experiencia relevante, habilidades y disponibilidad."
                        >{{ old('mensaje') }}</textarea>
                        @error('mensaje')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Un mensaje personalizado aumenta tus chances de ser seleccionado.
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle"></i>
                        <strong>Importante:</strong> Al enviar esta aplicación, el empleador podrá ver tu perfil y contactarte directamente.
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Enviar Aplicación
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection