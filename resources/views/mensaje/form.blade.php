<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-3">
            <label for="id_mensaje" class="form-label fw-semibold">{{ __('Id Mensaje') }}</label>
            <input type="text" name="id_mensaje" class="form-control @error('id_mensaje') is-invalid @enderror" value="{{ old('id_mensaje', $mensaje?->id_mensaje) }}" id="id_mensaje" placeholder="Id Mensaje">
            {!! $errors->first('id_mensaje', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="id_chat" class="form-label fw-semibold">{{ __('Id Chat') }}</label>
            <input type="text" name="id_chat" class="form-control @error('id_chat') is-invalid @enderror" value="{{ old('id_chat', $mensaje?->id_chat) }}" id="id_chat" placeholder="Id Chat">
            {!! $errors->first('id_chat', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="id_emisor" class="form-label fw-semibold">{{ __('Id Emisor') }}</label>
            <input type="text" name="id_emisor" class="form-control @error('id_emisor') is-invalid @enderror" value="{{ old('id_emisor', $mensaje?->id_emisor) }}" id="id_emisor" placeholder="Id Emisor">
            {!! $errors->first('id_emisor', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="mensaje" class="form-label fw-semibold">{{ __('Mensaje') }}</label>
            <textarea name="mensaje" class="form-control @error('mensaje') is-invalid @enderror" id="mensaje" placeholder="Mensaje">{{ old('mensaje', $mensaje?->mensaje) }}</textarea>
            {!! $errors->first('mensaje', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="tipo_mensaje" class="form-label fw-semibold">{{ __('Tipo Mensaje') }}</label>
            <input type="text" name="tipo_mensaje" class="form-control @error('tipo_mensaje') is-invalid @enderror" value="{{ old('tipo_mensaje', $mensaje?->tipo_mensaje) }}" id="tipo_mensaje" placeholder="Tipo Mensaje">
            {!! $errors->first('tipo_mensaje', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="archivo_url" class="form-label fw-semibold">{{ __('Archivo Url') }}</label>
            <input type="text" name="archivo_url" class="form-control @error('archivo_url') is-invalid @enderror" value="{{ old('archivo_url', $mensaje?->archivo_url) }}" id="archivo_url" placeholder="Archivo Url">
            {!! $errors->first('archivo_url', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="fecha_envio" class="form-label">{{ __('Fecha Envio') }}</label>
            <input type="text" name="fecha_envio" class="form-control @error('fecha_envio') is-invalid @enderror" value="{{ old('fecha_envio', $mensaje?->fecha_envio) }}" id="fecha_envio" placeholder="Fecha Envio">
            {!! $errors->first('fecha_envio', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="leido" class="form-label">{{ __('Leido') }}</label>
            <input type="text" name="leido" class="form-control @error('leido') is-invalid @enderror" value="{{ old('leido', $mensaje?->leido) }}" id="leido" placeholder="Leido">
            {!! $errors->first('leido', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="editado" class="form-label">{{ __('Editado') }}</label>
            <input type="text" name="editado" class="form-control @error('editado') is-invalid @enderror" value="{{ old('editado', $mensaje?->editado) }}" id="editado" placeholder="Editado">
            {!! $errors->first('editado', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>