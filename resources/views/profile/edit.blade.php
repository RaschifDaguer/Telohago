@extends('layouts.app')

@section('title', 'Editar Perfil')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card fade-in-up">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="bi bi-person text-primary me-2"></i> Editar Perfil
                        </h4>
                        <a href="{{ auth()->user()->es_trabajador ? route('dashboard.trabajador') : route('jobs.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <!-- Información Personal -->
                        <h5 class="mb-3 fw-semibold"><i class="bi bi-person-badge text-primary me-2"></i>Información Personal</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label fw-semibold">Nombre *</label>
                                <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ old('nombre', auth()->user()->nombre) }}" required>
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="apellido" class="form-label fw-semibold">Apellido *</label>
                                <input type="text" class="form-control @error('apellido') is-invalid @enderror" id="apellido" name="apellido" value="{{ old('apellido', auth()->user()->apellido) }}" required>
                                @error('apellido')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label fw-semibold">Teléfono</label>
                                <input type="tel" class="form-control @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ old('telefono', auth()->user()->telefono) }}">
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="fecha_nacimiento" class="form-label fw-semibold">Fecha de Nacimiento</label>
                                <input type="date" class="form-control @error('fecha_nacimiento') is-invalid @enderror" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', auth()->user()->fecha_nacimiento ? auth()->user()->fecha_nacimiento->format('Y-m-d') : '') }}">
                                @error('fecha_nacimiento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="direccion" class="form-label fw-semibold">Dirección</label>
                            <textarea class="form-control @error('direccion') is-invalid @enderror" id="direccion" name="direccion" rows="3">{{ old('direccion', auth()->user()->direccion) }}</textarea>
                            @error('direccion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Información de Cuenta -->
                        <h5 class="mb-3 mt-4 fw-semibold"><i class="bi bi-shield-lock text-primary me-2"></i>Información de Cuenta</h5>

                        <div class="mb-3">
                            <label for="correo" class="form-label fw-semibold">Correo Electrónico</label>
                            <input type="email" class="form-control @error('correo') is-invalid @enderror" id="correo" name="correo" value="{{ old('correo', auth()->user()->correo) }}">
                            <div class="form-text">Si no cambias este correo, se mantendrá el correo registrado como cliente.</div>
                            @error('correo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="correo_laboral" class="form-label fw-semibold">Correo Laboral (opcional)</label>
                            <input type="email" class="form-control @error('correo_laboral') is-invalid @enderror" id="correo_laboral" name="correo_laboral" value="{{ old('correo_laboral', auth()->user()->correo_laboral) }}">
                            <div class="form-text">Agrega un correo laboral si deseas separar tus contactos de trabajo del correo personal.</div>
                            @error('correo_laboral')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    <!-- Información Específica por Rol -->
                    @if(auth()->user()->es_trabajador)
                        <h5 class="mb-3 mt-4">Información Profesional</h5>

                        <div class="mb-3">
                            <label for="experiencia" class="form-label">Experiencia Laboral</label>
                            <textarea class="form-control @error('experiencia') is-invalid @enderror" id="experiencia" name="experiencia" rows="4" placeholder="Describe tu experiencia laboral, habilidades y especialidades...">{{ old('experiencia', auth()->user()->experiencia) }}</textarea>
                            @error('experiencia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="habilidades" class="form-label">Habilidades</label>
                            <input type="text" class="form-control @error('habilidades') is-invalid @enderror" id="habilidades" name="habilidades" value="{{ old('habilidades', auth()->user()->habilidades) }}" placeholder="Ej: Electricista, Plomero, Carpintero (separadas por coma)">
                            @error('habilidades')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    @if(auth()->user()->es_cliente)
                        <h5 class="mb-3 mt-4">Información de Empresa</h5>

                        <div class="mb-3">
                            <label for="empresa" class="form-label">Nombre de Empresa</label>
                            <input type="text" class="form-control @error('empresa') is-invalid @enderror" id="empresa" name="empresa" value="{{ old('empresa', auth()->user()->empresa) }}">
                            @error('empresa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="sitio_web" class="form-label">Sitio Web</label>
                            <input type="url" class="form-control @error('sitio_web') is-invalid @enderror" id="sitio_web" name="sitio_web" value="{{ old('sitio_web', auth()->user()->sitio_web) }}" placeholder="https://www.ejemplo.com">
                            @error('sitio_web')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ auth()->user()->es_trabajador ? route('dashboard.trabajador') : route('jobs.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection