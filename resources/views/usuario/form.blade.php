<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-3">
            <label for="id_usuario" class="form-label fw-semibold">{{ __('Id Usuario') }}</label>
            <input type="text" name="id_usuario" class="form-control @error('id_usuario') is-invalid @enderror" value="{{ old('id_usuario', $usuario?->id_usuario) }}" id="id_usuario" placeholder="Id Usuario">
            {!! $errors->first('id_usuario', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="nombre" class="form-label fw-semibold">{{ __('Nombre') }}</label>
            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $usuario?->nombre) }}" id="nombre" placeholder="Nombre">
            {!! $errors->first('nombre', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="apellido" class="form-label fw-semibold">{{ __('Apellido') }}</label>
            <input type="text" name="apellido" class="form-control @error('apellido') is-invalid @enderror" value="{{ old('apellido', $usuario?->apellido) }}" id="apellido" placeholder="Apellido">
            {!! $errors->first('apellido', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="correo" class="form-label fw-semibold">{{ __('Correo') }}</label>
            <input type="text" name="correo" class="form-control @error('correo') is-invalid @enderror" value="{{ old('correo', $usuario?->correo) }}" id="correo" placeholder="Correo">
            {!! $errors->first('correo', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="contrasena" class="form-label fw-semibold">{{ __('Contraseña') }}</label>
            <input type="text" name="contrasena" class="form-control @error('contrasena') is-invalid @enderror" value="{{ old('contrasena', $usuario?->contrasena) }}" id="contrasena" placeholder="Contraseña">
            {!! $errors->first('contrasena', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="telefono" class="form-label fw-semibold">{{ __('Teléfono') }}</label>
            <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $usuario?->telefono) }}" id="telefono" placeholder="Teléfono">
            {!! $errors->first('telefono', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="direccion" class="form-label fw-semibold">{{ __('Dirección') }}</label>
            <input type="text" name="direccion" class="form-control @error('direccion') is-invalid @enderror" value="{{ old('direccion', $usuario?->direccion) }}" id="direccion" placeholder="Dirección">
            {!! $errors->first('direccion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="zona" class="form-label fw-semibold">{{ __('Zona') }}</label>
            <input type="text" name="zona" class="form-control @error('zona') is-invalid @enderror" value="{{ old('zona', $usuario?->zona) }}" id="zona" placeholder="Zona">
            {!! $errors->first('zona', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="latitud" class="form-label fw-semibold">{{ __('Latitud') }}</label>
            <input type="text" name="latitud" class="form-control @error('latitud') is-invalid @enderror" value="{{ old('latitud', $usuario?->latitud) }}" id="latitud" placeholder="Latitud">
            {!! $errors->first('latitud', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="longitud" class="form-label fw-semibold">{{ __('Longitud') }}</label>
            <input type="text" name="longitud" class="form-control @error('longitud') is-invalid @enderror" value="{{ old('longitud', $usuario?->longitud) }}" id="longitud" placeholder="Longitud">
            {!! $errors->first('longitud', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="foto_perfil" class="form-label">{{ __('Foto Perfil') }}</label>
            <input type="text" name="foto_perfil" class="form-control @error('foto_perfil') is-invalid @enderror" value="{{ old('foto_perfil', $usuario?->foto_perfil) }}" id="foto_perfil" placeholder="Foto Perfil">
            {!! $errors->first('foto_perfil', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="es_cliente" class="form-label">{{ __('Es Cliente') }}</label>
            <input type="text" name="es_cliente" class="form-control @error('es_cliente') is-invalid @enderror" value="{{ old('es_cliente', $usuario?->es_cliente) }}" id="es_cliente" placeholder="Es Cliente">
            {!! $errors->first('es_cliente', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="es_trabajador" class="form-label">{{ __('Es Trabajador') }}</label>
            <input type="text" name="es_trabajador" class="form-control @error('es_trabajador') is-invalid @enderror" value="{{ old('es_trabajador', $usuario?->es_trabajador) }}" id="es_trabajador" placeholder="Es Trabajador">
            {!! $errors->first('es_trabajador', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="es_admin" class="form-label">{{ __('Es Admin') }}</label>
            <input type="text" name="es_admin" class="form-control @error('es_admin') is-invalid @enderror" value="{{ old('es_admin', $usuario?->es_admin) }}" id="es_admin" placeholder="Es Admin">
            {!! $errors->first('es_admin', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="estado" class="form-label">{{ __('Estado') }}</label>
            <input type="text" name="estado" class="form-control @error('estado') is-invalid @enderror" value="{{ old('estado', $usuario?->estado) }}" id="estado" placeholder="Estado">
            {!! $errors->first('estado', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="fecha_registro" class="form-label">{{ __('Fecha Registro') }}</label>
            <input type="text" name="fecha_registro" class="form-control @error('fecha_registro') is-invalid @enderror" value="{{ old('fecha_registro', $usuario?->fecha_registro) }}" id="fecha_registro" placeholder="Fecha Registro">
            {!! $errors->first('fecha_registro', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="ultimo_login" class="form-label">{{ __('Ultimo Login') }}</label>
            <input type="text" name="ultimo_login" class="form-control @error('ultimo_login') is-invalid @enderror" value="{{ old('ultimo_login', $usuario?->ultimo_login) }}" id="ultimo_login" placeholder="Ultimo Login">
            {!! $errors->first('ultimo_login', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>