<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-3">
            <label for="id_resena" class="form-label fw-semibold">{{ __('Id Resena') }}</label>
            <input type="text" name="id_resena" class="form-control @error('id_resena') is-invalid @enderror" value="{{ old('id_resena', $resena?->id_resena) }}" id="id_resena" placeholder="Id Resena">
            {!! $errors->first('id_resena', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="id_solicitud" class="form-label fw-semibold">{{ __('Id Solicitud') }}</label>
            <input type="text" name="id_solicitud" class="form-control @error('id_solicitud') is-invalid @enderror" value="{{ old('id_solicitud', $resena?->id_solicitud) }}" id="id_solicitud" placeholder="Id Solicitud">
            {!! $errors->first('id_solicitud', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="id_cliente" class="form-label fw-semibold">{{ __('Id Cliente') }}</label>
            <input type="text" name="id_cliente" class="form-control @error('id_cliente') is-invalid @enderror" value="{{ old('id_cliente', $resena?->id_cliente) }}" id="id_cliente" placeholder="Id Cliente">
            {!! $errors->first('id_cliente', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="id_trabajador" class="form-label fw-semibold">{{ __('Id Trabajador') }}</label>
            <input type="text" name="id_trabajador" class="form-control @error('id_trabajador') is-invalid @enderror" value="{{ old('id_trabajador', $resena?->id_trabajador) }}" id="id_trabajador" placeholder="Id Trabajador">
            {!! $errors->first('id_trabajador', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="puntuacion" class="form-label fw-semibold">{{ __('Puntuacion') }}</label>
            <input type="text" name="puntuacion" class="form-control @error('puntuacion') is-invalid @enderror" value="{{ old('puntuacion', $resena?->puntuacion) }}" id="puntuacion" placeholder="Puntuacion">
            {!! $errors->first('puntuacion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="comentario" class="form-label fw-semibold">{{ __('Comentario') }}</label>
            <textarea name="comentario" class="form-control @error('comentario') is-invalid @enderror" id="comentario" placeholder="Comentario">{{ old('comentario', $resena?->comentario) }}</textarea>
            {!! $errors->first('comentario', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="respuesta" class="form-label fw-semibold">{{ __('Respuesta') }}</label>
            <textarea name="respuesta" class="form-control @error('respuesta') is-invalid @enderror" id="respuesta" placeholder="Respuesta">{{ old('respuesta', $resena?->respuesta) }}</textarea>
            {!! $errors->first('respuesta', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="fecha" class="form-label fw-semibold">{{ __('Fecha') }}</label>
            <input type="text" name="fecha" class="form-control @error('fecha') is-invalid @enderror" value="{{ old('fecha', $resena?->fecha) }}" id="fecha" placeholder="Fecha">
            {!! $errors->first('fecha', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt-2">
        <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-circle me-1"></i>{{ __('Guardar') }}</button>
    </div>
</div>