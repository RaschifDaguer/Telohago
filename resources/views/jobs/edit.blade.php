@extends('layouts.app')

@section('title', 'Editar Servicio')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card fade-in-up">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-pencil-square text-primary me-2"></i> Editar Servicio</h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('jobs.update', $job) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="titulo" class="form-label fw-semibold">Título del servicio *</label>
                            <input type="text" name="titulo" id="titulo" class="form-control @error('titulo') is-invalid @enderror"
                                   value="{{ old('titulo', $job->titulo) }}" placeholder="Ej: Pintura profesional para casas" required>
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="id_categoria" class="form-label fw-semibold">Categoría *</label>
                            <select name="id_categoria" id="id_categoria" class="form-select @error('id_categoria') is-invalid @enderror" required>
                                <option value="">Selecciona una categoría</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id_categoria }}" {{ old('id_categoria', $job->id_categoria) == $category->id_categoria ? 'selected' : '' }}>
                                        {{ $category->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_categoria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @php
                            // intentar extraer departamento y ubicacion si el campo tiene el formato marcado
                            $raw = old('zona_servicio', $job->zona_servicio ?? '');
                            $departamentoVal = old('departamento');
                            $ubicacionVal = old('ubicacion');
                            if (!$departamentoVal || !$ubicacionVal) {
                                if (str_contains($raw, "DETALLES_START")) {
                                    preg_match('/DETALLES_END\\nDEPARTAMENTO:(.*)\\nUBICACION:(.*)/s', $raw, $m);
                                    if (count($m) >= 3) {
                                        $departamentoVal = $departamentoVal ?? trim($m[1]);
                                        $ubicacionVal = $ubicacionVal ?? trim($m[2]);
                                        // extraer detalles entre markers
                                        preg_match('/DETALLES_START\\n(.*)\\nDETALLES_END/s', $raw, $d);
                                        $detallesVal = $d[1] ?? '';
                                    }
                                } else {
                                    $detallesVal = $raw;
                                }
                            }
                        @endphp

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="departamento" class="form-label fw-semibold">Departamento *</label>
                                <select name="departamento" id="departamento" class="form-select @error('departamento') is-invalid @enderror" required>
                                    @php
                                        $departamentos = ['La Paz','Oruro','Potosí','Cochabamba','Chuquisaca','Tarija','Santa Cruz','Beni','Pando'];
                                    @endphp
                                    @foreach($departamentos as $dep)
                                        <option value="{{ $dep }}" {{ (old('departamento', $departamentoVal ?? '') == $dep) ? 'selected' : '' }}>{{ $dep }}</option>
                                    @endforeach
                                </select>
                                @error('departamento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="ubicacion" class="form-label fw-semibold">Ubicación (detalle) *</label>
                                <input type="text" name="ubicacion" id="ubicacion" class="form-control @error('ubicacion') is-invalid @enderror"
                                       value="{{ old('ubicacion', $ubicacionVal ?? '') }}" placeholder="Ej: Zona Sur, calle 123" required>
                                @error('ubicacion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="zona_servicio" class="form-label fw-semibold">Detalle de servicios y precios *</label>
                            <textarea name="zona_servicio" id="zona_servicio" rows="5" class="form-control @error('zona_servicio') is-invalid @enderror"
                                      placeholder="Ej: pintura 500\nlavado 700\nlimpieza 350" required>{{ old('zona_servicio', $detallesVal ?? $job->zona_servicio) }}</textarea>
                            @error('zona_servicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text"><i class="bi bi-info-circle me-1"></i>Presiona Enter o Shift+Enter para separar líneas y mostrar cada detalle en su propia línea.</div>
                        </div>

                        <div class="mb-4">
                            <label for="descripcion" class="form-label fw-semibold">Descripción detallada *</label>
                            <textarea name="descripcion" id="descripcion" class="form-control @error('descripcion') is-invalid @enderror"
                                      rows="6" placeholder="Describe detalladamente el trabajo que necesitas..." required>{{ old('descripcion', $job->descripcion) }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text"><i class="bi bi-lightbulb me-1"></i>Incluye todos los detalles importantes: materiales, tiempo estimado, requisitos especiales, etc.</div>
                        </div>

                        <div class="mb-4">
                            <label for="estado" class="form-label fw-semibold">Estado *</label>
                            <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror" required>
                                <option value="activo" {{ old('estado', $job->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ old('estado', $job->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                                <option value="completado" {{ old('estado', $job->estado) == 'completado' ? 'selected' : '' }}>Completado</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="bi bi-check-circle"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelector('form')?.addEventListener('submit', function() {
        const submitButton = document.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
        }
    });
</script>
@endpush
@endsection
