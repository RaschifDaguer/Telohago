@extends('layouts.app')

@section('title', 'Publicar Nuevo Servicio')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card fade-in-up">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-plus-circle text-primary me-2"></i> Publicar Nuevo Servicio</h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('jobs.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="titulo" class="form-label fw-semibold">Título del servicio *</label>
                            <input type="text" name="titulo" id="titulo" class="form-control @error('titulo') is-invalid @enderror"
                                   value="{{ old('titulo') }}" placeholder="Ej: Pintura profesional para casas" required>
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="id_categoria" class="form-label fw-semibold">Categoría *</label>
                            <select name="id_categoria" id="id_categoria" class="form-select @error('id_categoria') is-invalid @enderror" required>
                                <option value="">Selecciona una categoría</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id_categoria }}" {{ old('id_categoria') == $category->id_categoria ? 'selected' : '' }}>
                                        {{ $category->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_categoria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="departamento" class="form-label fw-semibold">Departamento *</label>
                                <select name="departamento" id="departamento" class="form-select @error('departamento') is-invalid @enderror" required>
                                    @php
                                        $departamentos = ['La Paz','Oruro','Potosí','Cochabamba','Chuquisaca','Tarija','Santa Cruz','Beni','Pando'];
                                    @endphp
                                    @foreach($departamentos as $dep)
                                        <option value="{{ $dep }}" {{ old('departamento') == $dep ? 'selected' : '' }}>{{ $dep }}</option>
                                    @endforeach
                                </select>
                                @error('departamento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="ubicacion" class="form-label fw-semibold">Ubicación (detalle) *</label>
                                <input type="text" name="ubicacion" id="ubicacion" class="form-control @error('ubicacion') is-invalid @enderror"
                                       value="{{ old('ubicacion') }}" placeholder="Ej: Zona Sur, calle 123" required>
                                @error('ubicacion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="zona_servicio" class="form-label fw-semibold">Detalle de servicios y precios *</label>
                            <textarea name="zona_servicio" id="zona_servicio" rows="5" class="form-control @error('zona_servicio') is-invalid @enderror"
                                      placeholder="Ej: pintura 500\nlavado 700\nlimpieza 350" required>{{ old('zona_servicio') }}</textarea>
                            @error('zona_servicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text"><i class="bi bi-info-circle me-1"></i>Presiona Enter o Shift+Enter para separar líneas y mostrar cada detalle en su propia línea.</div>
                        </div>

                        <div class="mb-4">
                            <label for="descripcion" class="form-label fw-semibold">Descripción detallada *</label>
                            <textarea name="descripcion" id="descripcion" class="form-control @error('descripcion') is-invalid @enderror"
                                      rows="6" placeholder="Describe detalladamente el trabajo que necesitas..." required>{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text"><i class="bi bi-lightbulb me-1"></i>Incluye todos los detalles importantes: materiales, tiempo estimado, requisitos especiales, etc.</div>
                        </div>

                        <div class="mb-4">
                            <label for="imagenes" class="form-label fw-semibold">Imágenes del servicio</label>
                            <input type="file" name="imagenes[]" id="imagenes" class="form-control @error('imagenes.*') is-invalid @enderror" multiple accept="image/*">
                            @error('imagenes.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text"><i class="bi bi-images me-1"></i>Selecciona hasta 5 imágenes para mostrar mejor tu servicio. Cada archivo debe ser JPG, PNG o JPEG.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary-custom" id="submitJobButton">
                                <i class="bi bi-check-circle"></i> Publicar Trabajo
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-4 fade-in-up delay-1">
                <div class="card-body">
                    <h5 class="fw-semibold mb-3"><i class="bi bi-info-circle text-primary me-2"></i> Consejos para publicar un buen trabajo</h5>
                    <ul class="mb-0">
                        <li class="mb-2">Sé específico en la descripción del trabajo</li>
                        <li class="mb-2">Establece un presupuesto realista</li>
                        <li class="mb-2">Incluye fotos si es posible</li>
                        <li class="mb-2">Especifica la ubicación exacta</li>
                        <li>Menciona fechas límite si las hay</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const form = document.querySelector('form');
    const submitButton = document.getElementById('submitJobButton');

    if (form && submitButton) {
        form.addEventListener('submit', function() {
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="bi bi-hourglass-split"></i> Publicando...';
        });
    }
</script>
@endpush
@endsection