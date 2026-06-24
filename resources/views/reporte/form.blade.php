<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-3">
            <label for="id_usuario_reportado" class="form-label fw-semibold">{{ __('Id Usuario Reportado') }}</label>
            <input type="text" name="id_usuario_reportado" class="form-control @error('id_usuario_reportado') is-invalid @enderror" value="{{ old('id_usuario_reportado', $reporte?->id_usuario_reportado) }}" id="id_usuario_reportado" placeholder="Id Usuario Reportado">
            {!! $errors->first('id_usuario_reportado', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="id_usuario_reporta" class="form-label fw-semibold">{{ __('Id Usuario Reporta') }}</label>
            <input type="text" name="id_usuario_reporta" class="form-control @error('id_usuario_reporta') is-invalid @enderror" value="{{ old('id_usuario_reporta', $reporte?->id_usuario_reporta) }}" id="id_usuario_reporta" placeholder="Id Usuario Reporta">
            {!! $errors->first('id_usuario_reporta', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="motivo" class="form-label fw-semibold">{{ __('Motivo') }}</label>
            <textarea name="motivo" class="form-control @error('motivo') is-invalid @enderror" id="motivo" placeholder="Motivo">{{ old('motivo', $reporte?->motivo) }}</textarea>
            {!! $errors->first('motivo', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="estado" class="form-label fw-semibold">{{ __('Estado') }}</label>
            <input type="text" name="estado" class="form-control @error('estado') is-invalid @enderror" value="{{ old('estado', $reporte?->estado) }}" id="estado" placeholder="Estado">
            {!! $errors->first('estado', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="fecha" class="form-label fw-semibold">{{ __('Fecha') }}</label>
            <input type="text" name="fecha" class="form-control @error('fecha') is-invalid @enderror" value="{{ old('fecha', $reporte?->fecha) }}" id="fecha" placeholder="Fecha">
            {!! $errors->first('fecha', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt-2">
        <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-circle me-1"></i>{{ __('Guardar') }}</button>
    </div>
</div>