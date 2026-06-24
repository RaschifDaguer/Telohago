<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-3">
            <label for="id_solicitud" class="form-label fw-semibold">{{ __('Id Solicitud') }}</label>
            <input type="text" name="id_solicitud" class="form-control @error('id_solicitud') is-invalid @enderror" value="{{ old('id_solicitud', $solicitudservicio?->id_solicitud) }}" id="id_solicitud" placeholder="Id Solicitud">
            {!! $errors->first('id_solicitud', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="id_cliente" class="form-label fw-semibold">{{ __('Id Cliente') }}</label>
            <input type="text" name="id_cliente" class="form-control @error('id_cliente') is-invalid @enderror" value="{{ old('id_cliente', $solicitudservicio?->id_cliente) }}" id="id_cliente" placeholder="Id Cliente">
            {!! $errors->first('id_cliente', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="id_servicio" class="form-label fw-semibold">{{ __('Id Servicio') }}</label>
            <input type="text" name="id_servicio" class="form-control @error('id_servicio') is-invalid @enderror" value="{{ old('id_servicio', $solicitudservicio?->id_servicio) }}" id="id_servicio" placeholder="Id Servicio">
            {!! $errors->first('id_servicio', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="fecha_solicitud" class="form-label fw-semibold">{{ __('Fecha Solicitud') }}</label>
            <input type="text" name="fecha_solicitud" class="form-control @error('fecha_solicitud') is-invalid @enderror" value="{{ old('fecha_solicitud', $solicitudservicio?->fecha_solicitud) }}" id="fecha_solicitud" placeholder="Fecha Solicitud">
            {!! $errors->first('fecha_solicitud', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="estado" class="form-label fw-semibold">{{ __('Estado') }}</label>
            <input type="text" name="estado" class="form-control @error('estado') is-invalid @enderror" value="{{ old('estado', $solicitudservicio?->estado) }}" id="estado" placeholder="Estado">
            {!! $errors->first('estado', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="direccion_trabajo" class="form-label fw-semibold">{{ __('Direccion Trabajo') }}</label>
            <input type="text" name="direccion_trabajo" class="form-control @error('direccion_trabajo') is-invalid @enderror" value="{{ old('direccion_trabajo', $solicitudservicio?->direccion_trabajo) }}" id="direccion_trabajo" placeholder="Direccion Trabajo">
            {!! $errors->first('direccion_trabajo', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="descripcion_extra" class="form-label fw-semibold">{{ __('Descripcion Extra') }}</label>
            <textarea name="descripcion_extra" class="form-control @error('descripcion_extra') is-invalid @enderror" id="descripcion_extra" placeholder="Descripcion Extra">{{ old('descripcion_extra', $solicitudservicio?->descripcion_extra) }}</textarea>
            {!! $errors->first('descripcion_extra', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt-2">
        <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-circle me-1"></i>{{ __('Guardar') }}</button>
    </div>
</div>