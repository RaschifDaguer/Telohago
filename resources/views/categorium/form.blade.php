<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-3">
            <label for="id_categoria" class="form-label fw-semibold">{{ __('Id Categoria') }}</label>
            <input type="text" name="id_categoria" class="form-control @error('id_categoria') is-invalid @enderror" value="{{ old('id_categoria', $categorium?->id_categoria) }}" id="id_categoria" placeholder="Id Categoria">
            {!! $errors->first('id_categoria', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-3">
            <label for="nombre" class="form-label fw-semibold">{{ __('Nombre') }}</label>
            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $categorium?->nombre) }}" id="nombre" placeholder="Nombre">
            {!! $errors->first('nombre', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary-custom">{{ __('Guardar') }}</button>
    </div>
</div>