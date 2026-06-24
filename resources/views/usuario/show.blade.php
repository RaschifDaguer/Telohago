@extends('layouts.app')

@section('template_title')
    {{ $usuario->name ?? __('Ver') . " " . __('Usuario') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card fade-in-up">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title"><i class="bi bi-person text-primary me-2"></i>{{ __('Ver') }} Usuario</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary-custom btn-sm" href="{{ route('usuarios.index') }}"> <i class="bi bi-arrow-left me-1"></i>{{ __('Volver') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-hash text-muted me-1"></i>Id Usuario:</strong>
                                    {{ $usuario->id_usuario }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-person text-muted me-1"></i>Nombre:</strong>
                                    {{ $usuario->nombre }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-person text-muted me-1"></i>Apellido:</strong>
                                    {{ $usuario->apellido }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-envelope text-muted me-1"></i>Correo:</strong>
                                    {{ $usuario->correo }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-telephone text-muted me-1"></i>Teléfono:</strong>
                                    {{ $usuario->telefono }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-geo-alt text-muted me-1"></i>Dirección:</strong>
                                    {{ $usuario->direccion }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Zona:</strong>
                                    {{ $usuario->zona }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Latitud:</strong>
                                    {{ $usuario->latitud }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Longitud:</strong>
                                    {{ $usuario->longitud }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Foto Perfil:</strong>
                                    {{ $usuario->foto_perfil }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Es Cliente:</strong>
                                    {{ $usuario->es_cliente }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Es Trabajador:</strong>
                                    {{ $usuario->es_trabajador }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Es Admin:</strong>
                                    {{ $usuario->es_admin }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Estado:</strong>
                                    {{ $usuario->estado }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha Registro:</strong>
                                    {{ $usuario->fecha_registro }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Ultimo Login:</strong>
                                    {{ $usuario->ultimo_login }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
