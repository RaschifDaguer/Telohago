<div class="mb-4">
    <h5 class="mb-3 fw-semibold"><i class="bi bi-tools text-primary me-2"></i> Información de Trabajador</h5>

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

    <div class="mb-3">
        <label for="carnet_numero" class="form-label">Número de Carnet <span class="text-danger">*</span></label>
        <input type="text" required class="form-control @error('carnet_numero') is-invalid @enderror" id="carnet_numero" name="carnet_numero" value="{{ old('carnet_numero', auth()->user()->carnet_numero ?? '') }}" placeholder="Ej: 12345678">
        @error('carnet_numero')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="carnet_foto" class="form-label">Foto del Carnet <span class="text-danger">*</span></label>
        <input type="file" required class="form-control @error('carnet_foto') is-invalid @enderror" id="carnet_foto" name="carnet_foto" accept="image/*">
        <div class="form-text">Sube una foto clara de tu carnet de identidad.</div>
        @error('carnet_foto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="documentos" class="form-label">Títulos o documentos (opcional)</label>
        <input type="file" class="form-control @error('documentos.*') is-invalid @enderror" id="documentos" name="documentos[]" multiple accept="image/*,application/pdf">
        <div class="form-text">Puedes subir más de un archivo (imágenes o PDF) que respalden tu experiencia.</div>
        @error('documentos.*')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
