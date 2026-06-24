@extends('layouts.app')

@section('title', 'Buscar Trabajos')

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="text-white fade-in-up">Encuentra el trabajo perfecto para ti</h1>
                <p class="text-white-50 fade-in-up delay-1" style="font-size: 1.125rem;">
                    Conectamos clientes con trabajadores de confianza para todo tipo de trabajos informales
                </p>
            </div>
            <div class="col-lg-4">
                <div class="row text-center fade-in-up delay-2">
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="stat-number">{{ $jobs->total() }}+</div>
                            <div class="stat-label">Trabajos</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="stat-number">500+</div>
                            <div class="stat-label">Trabajadores</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="stat-number">100%</div>
                            <div class="stat-label">Verificados</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4 page-header">
                <h1><i class="bi bi-search text-primary"></i> Buscar Trabajos</h1>
                @auth
                    @if(auth()->user()->es_trabajador)
                        <a href="{{ route('jobs.create') }}" class="btn btn-primary-custom">
                            <i class="bi bi-plus-circle"></i> Publicar Nuevo Servicio
                        </a>
                    @elseif(auth()->user()->es_cliente)
                        <a href="{{ route('postular.trabajador') }}" class="btn btn-primary-custom">
                            <i class="bi bi-person-badge"></i> Postular como Trabajador
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Filtros de búsqueda -->
    <div class="filters-card fade-in-up delay-1">
        <form method="GET" action="{{ route('jobs.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="categoria" class="form-label fw-semibold">Categoría</label>
                <select name="categoria" id="categoria" class="form-select">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id_categoria }}" {{ request('categoria') == $category->id_categoria ? 'selected' : '' }}>
                            {{ $category->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="departamento" class="form-label fw-semibold">Departamento</label>
                <select name="departamento" id="departamento" class="form-select">
                    <option value="">Todos los departamentos</option>
                    @foreach($departamentos as $dep)
                        <option value="{{ $dep }}" {{ request('departamento') == $dep ? 'selected' : '' }}>{{ $dep }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="busqueda" class="form-label fw-semibold">Palabras clave</label>
                <input type="text" name="busqueda" id="busqueda" class="form-control"
                       value="{{ request('busqueda') }}" placeholder="Título o descripción">
            </div>

            <div class="col-md-2">
                <label for="ubicacion" class="form-label fw-semibold">Ubicación</label>
                <input type="text" name="ubicacion" id="ubicacion" class="form-control"
                       value="{{ request('ubicacion') }}" placeholder="Ciudad/Zona">
            </div>

            <div class="col-md-2">
                <label for="orden" class="form-label fw-semibold">Ordenar por</label>
                <select name="orden" id="orden" class="form-select">
                    <option value="fecha" {{ request('orden') == 'fecha' ? 'selected' : '' }}>Más recientes</option>
                </select>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary-custom me-2">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Limpiar filtros
                </a>
            </div>
        </form>
    </div>

    <!-- Lista de trabajos -->
    <div class="row">
        @forelse($jobs as $job)
            <div class="col-md-6 col-lg-4 mb-4 fade-in-up delay-{{ $loop->iteration % 4 + 1 }}">
                <div class="job-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="category-tag badge-category">{{ $job->categoria->nombre }}</span>
                        @if($job->urgente)
                            <span class="urgent-badge"><i class="bi bi-lightning-charge-fill me-1"></i>Urgente</span>
                        @endif
                    </div>

                    <h5 class="mb-2">
                        <a href="{{ route('jobs.show', $job) }}" class="text-decoration-none text-dark fw-semibold">
                            {{ Str::limit($job->titulo, 40) }}
                        </a>
                    </h5>

                    @if($job->multimediaservicios->isNotEmpty())
                        @php $media = $job->multimediaservicios->first(); @endphp
                        <div class="mb-3">
                            <div class="ratio ratio-16x9 rounded overflow-hidden border">
                                <img src="{{ Storage::url($media->url) }}" alt="Imagen del servicio" class="img-fluid object-cover" style="width:100%; height:100%; object-fit:cover;">
                            </div>
                        </div>
                    @endif

                                    @php
                                        $reviews = $job->solicitudservicios->map(function($s){ return $s->resena ?? null; })->filter();
                                        $avg = $reviews->avg('puntuacion');
                                        $avgFormatted = $avg ? number_format($avg, 1) : null;
                                        $commentsCount = $reviews->filter(function($r){ return !empty($r->comentario); })->count();
                                    @endphp

                                    <div class="d-flex align-items-center mb-2">
                                        <div class="me-3">
                                            @if($avgFormatted)
                                                <span class="badge bg-light text-dark"><i class="bi bi-star-fill text-warning"></i> {{ $avgFormatted }}</span>
                                            @else
                                                <span class="text-muted">Sin calificación</span>
                                            @endif
                                        </div>
                                        <div class="text-muted"><i class="bi bi-chat-left-text me-1"></i> {{ $commentsCount }} comentarios</div>
                                    </div>

                    <p class="text-muted mb-3" style="font-size: 0.95rem;">{{ Str::limit($job->descripcion, 140) }}</p>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('jobs.show', $job) }}" class="btn btn-sm btn-primary-custom">
                            Ver detalles <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-search" style="font-size: 4rem; color: #9ca3af;"></i>
                    <h4 class="mt-3 text-muted">No se encontraron trabajos</h4>
                    <p class="text-muted">Intenta con otros filtros de búsqueda</p>
                    <a href="{{ route('jobs.index') }}" class="btn btn-primary-custom mt-2">
                        <i class="bi bi-arrow-counterclockwise"></i> Ver todos los trabajos
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    @if($jobs->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $jobs->links('vendor.pagination.custom') }}
        </div>
    @endif
</div>
@endsection