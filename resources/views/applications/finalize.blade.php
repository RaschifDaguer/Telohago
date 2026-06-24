@extends('layouts.app')

@section('title', 'Finalizar Trabajo')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1"><i class="bi bi-check2-square text-success"></i> Finalizar trabajo</h4>
                        <p class="text-muted mb-0">Describe lo que hiciste y sube fotos comprobantes del trabajo terminado.</p>
                    </div>
                    <a href="{{ route('applications.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="fw-semibold">Trabajo</h5>
                        <p class="mb-1"><strong>{{ $application->servicio->titulo }}</strong></p>
                        <p class="text-muted mb-0">{{ $application->servicio->descripcion }}</p>
                    </div>

                    @php
                        $existingPhotos = $application->fotos_finales ?? [];
                        $maxPhotos = 5;
                        $available = $maxPhotos - count($existingPhotos);
                    @endphp

                    <form action="{{ route('applications.complete', $application) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="detalles_finales" class="form-label fw-semibold">¿Qué hiciste? *</label>
                            <textarea name="detalles_finales" id="detalles_finales" rows="6" class="form-control @error('detalles_finales') is-invalid @enderror" placeholder="Describe los trabajos completados, materiales usados y cualquier detalle relevante." required>{{ old('detalles_finales', $application->detalles_finales) }}</textarea>
                            @error('detalles_finales')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if(count($existingPhotos) > 0)
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Fotos ya subidas ({{ count($existingPhotos) }}/{{ $maxPhotos }})</label>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach($existingPhotos as $photo)
                                        <div class="position-relative">
                                            @if(str_ends_with(strtolower($photo), '.pdf'))
                                                <a href="{{ asset('storage/' . $photo) }}" target="_blank" class="text-decoration-none">
                                                    <div class="rounded border d-flex flex-column align-items-center justify-content-center" style="width: 120px; height: 120px; background: var(--surface-soft);">
                                                        <i class="bi bi-file-earmark-pdf" style="font-size: 2.5rem; color: #EF4444;"></i>
                                                        <small class="text-truncate px-1" style="max-width: 110px;">{{ basename($photo) }}</small>
                                                    </div>
                                                </a>
                                            @else
                                                <img src="{{ asset('storage/' . $photo) }}" alt="Comprobante" class="rounded border" style="width: 120px; height: 120px; object-fit: cover;">
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="mb-4">
                            <label for="fotos_finales" class="form-label fw-semibold">
                                @if($available > 0)
                                    Agregar fotos comprobantes ({{ $available }} disponible{{ $available > 1 ? 's' : '' }})
                                @else
                                    Límite de fotos alcanzado
                                @endif
                            </label>

                            @if($available > 0)
                                <input type="file" name="fotos_finales[]" id="fotos_finales" class="form-control @error('fotos_finales') is-invalid @enderror @error('fotos_finales.*') is-invalid @enderror" multiple accept="image/*,.pdf">
                                @error('fotos_finales')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @error('fotos_finales.*')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="bi bi-images me-1"></i> Máximo {{ $available }} archivo{{ $available > 1 ? 's' : '' }} más. Imágenes o PDF, hasta 10 MB cada uno.
                                </div>

                                <div id="photoPreview" class="d-flex flex-wrap gap-3 mt-3"></div>
                            @else
                                <div class="alert alert-info py-2 small mb-0">
                                    <i class="bi bi-info-circle me-1"></i> Ya subiste el máximo de {{ $maxPhotos }} fotos.
                                </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('applications.show', $application) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Finalizar trabajo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var input = document.getElementById('fotos_finales');
    var preview = document.getElementById('photoPreview');
    var maxFiles = {{ $available }};

    if (!input || !preview) return;

    input.addEventListener('change', function() {
        preview.innerHTML = '';

        if (this.files.length > maxFiles) {
            alert('Solo puedes seleccionar ' + maxFiles + ' imagen(es) más.');
            this.value = '';
            return;
        }

        Array.from(this.files).forEach(function(file) {
            var wrapper = document.createElement('div');
            wrapper.className = 'position-relative';

            var badge = document.createElement('span');
            badge.className = 'position-absolute top-0 start-0 badge bg-primary m-1';
            badge.style.fontSize = '0.65rem';
            badge.textContent = 'Nueva';

            if (file.type === 'application/pdf') {
                var pdfBox = document.createElement('div');
                pdfBox.className = 'rounded border d-flex flex-column align-items-center justify-content-center';
                pdfBox.style.cssText = 'width:120px;height:120px;background:var(--surface-soft);';
                pdfBox.innerHTML = '<i class="bi bi-file-earmark-pdf" style="font-size:2.5rem;color:#EF4444;"></i><small class="text-truncate px-1" style="max-width:110px;">' + file.name + '</small>';
                wrapper.appendChild(pdfBox);
            } else if (file.type.startsWith('image/')) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'rounded border';
                    img.style.cssText = 'width:120px;height:120px;object-fit:cover;';
                    wrapper.insertBefore(img, badge);
                };
                reader.readAsDataURL(file);
            }

            wrapper.appendChild(badge);
            preview.appendChild(wrapper);
        });
    });
});
</script>
@endpush
