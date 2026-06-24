@extends('layouts.app')

@section('title', 'Postular como Trabajador')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm fade-in-up">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-person-badge text-primary me-2"></i> Panel de Trabajador</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a class="list-group-item list-group-item-action active" href="#">
                        <i class="bi bi-person-lines-fill me-2"></i> Mi Perfil de Trabajador
                    </a>
                    <button type="button" class="list-group-item list-group-item-action disabled">
                        <i class="bi bi-briefcase me-2"></i> Mis Servicios
                    </button>
                    <button type="button" class="list-group-item list-group-item-action disabled">
                        <i class="bi bi-inbox me-2"></i> Solicitudes Recibidas
                    </button>
                </div>
                <div class="card-body">
                    <p class="mb-2 text-muted">Rellena los datos de trabajador para comenzar a ofrecer tus servicios.</p>
                    <p class="small text-muted mb-0">Una vez guardes, tu cuenta será habilitada para publicar servicios y recibir solicitudes.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm fade-in-up">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><i class="bi bi-pencil-square text-primary me-2"></i> Completa tus datos</h4>
                        <p class="mb-0 text-muted">Tu perfil de trabajador</p>
                    </div>
                    <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="postular_trabajador" value="1">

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

                        <h5 class="mb-3 mt-4 fw-semibold"><i class="bi bi-shield-lock text-primary me-2"></i>Información de Cuenta</h5>

                        <div class="mb-3">
                            <label for="correo" class="form-label fw-semibold">Correo Electrónico</label>
                            <input type="email" class="form-control @error('correo') is-invalid @enderror" id="correo" name="correo" value="{{ old('correo', auth()->user()->correo) }}">
                            <div class="form-text">Si no cambias el correo, se mantendrá el correo del cliente registrado. Si tienes correo laboral, complétalo abajo.</div>
                            @error('correo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="correo_laboral" class="form-label fw-semibold">Correo Laboral (opcional)</label>
                            <input type="email" class="form-control @error('correo_laboral') is-invalid @enderror" id="correo_laboral" name="correo_laboral" value="{{ old('correo_laboral', auth()->user()->correo_laboral) }}">
                            <div class="form-text">Si tienes correo laboral, este se usará en vez del correo personal del cliente para comunicaciones de trabajo.</div>
                            @error('correo_laboral')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @include('profile._trabajador-fields')

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="bi bi-check-circle me-2"></i> Guardar y postular
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
