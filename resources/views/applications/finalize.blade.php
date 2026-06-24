@extends('layouts.app')

@section('title', 'Finalizar Trabajo')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1"><i class="bi bi-check2-square text-success"></i> Finalizar trabajo</h4>
                        <p class="text-muted mb-0">Describe lo que hiciste y sube fotos comprobantes del trabajo terminado.</p>
                    </div>
                    <a href="{{ route('applications.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="fw-semibold">Trabajo</h5>
                        <p class="mb-1"><strong>{{ $application->servicio->titulo }}</strong></p>
                        <p class="text-muted mb-0">{{ $application->servicio->descripcion }}</p>
                    </div>

                    <form action="{{ route('applications.complete', $application) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="detalles_finales" class="form-label fw-semibold">¿Qué hiciste? *</label>
                            <textarea name="detalles_finales" id="detalles_finales" rows="6" class="form-control @error('detalles_finales') is-invalid @enderror" placeholder="Describe los trabajos completados, materiales usados y cualquier detalle relevante." required>{{ old('detalles_finales') }}</textarea>
                            @error('detalles_finales')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="fotos_finales" class="form-label fw-semibold">Fotos comprobantes</label>
                            <input type="file" name="fotos_finales[]" id="fotos_finales" class="form-control @error('fotos_finales.*') is-invalid @enderror" multiple accept="image/*">
                            @error('fotos_finales.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text"><i class="bi bi-images me-1"></i> Sube hasta 5 imágenes que prueben el trabajo realizado.</div>
                        </div>

                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('applications.show', $application) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Finalizar trabajo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
