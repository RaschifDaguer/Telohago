<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="id_multimedia" class="form-label">{{ __('Id Multimedia') }}</label>
            <input type="text" name="id_multimedia" class="form-control @error('id_multimedia') is-invalid @enderror" value="{{ old('id_multimedia', $multimediaservicio?->id_multimedia) }}" id="id_multimedia" placeholder="Id Multimedia">
            {!! $errors->first('id_multimedia', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="id_servicio" class="form-label">{{ __('Id Servicio') }}</label>
            <input type="text" name="id_servicio" class="form-control @error('id_servicio') is-invalid @enderror" value="{{ old('id_servicio', $multimediaservicio?->id_servicio) }}" id="id_servicio" placeholder="Id Servicio">
            {!! $errors->first('id_servicio', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="tipo" class="form-label">{{ __('Tipo') }}</label>
            <input type="text" name="tipo" class="form-control @error('tipo') is-invalid @enderror" value="{{ old('tipo', $multimediaservicio?->tipo) }}" id="tipo" placeholder="Tipo">
            {!! $errors->first('tipo', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="url" class="form-label">{{ __('Url') }}</label>
            <input type="text" name="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url', $multimediaservicio?->url) }}" id="url" placeholder="Url">
            {!! $errors->first('url', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>