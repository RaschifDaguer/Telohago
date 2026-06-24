@extends('layouts.app')

@section('template_title')
    {{ $categorium->name ?? __('Ver') . " " . __('Categoria') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default fade-in-up">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title"><i class="bi bi-tags text-primary me-2"></i>{{ __('Ver') }} Categoria</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('categoria.index') }}"> <i class="bi bi-arrow-left"></i> {{ __('Volver') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-hash text-primary me-1"></i>Id Categoria:</strong>
                                    {{ $categorium->id_categoria }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-tag text-primary me-1"></i>Nombre:</strong>
                                    <span class="badge badge-category">{{ $categorium->nombre }}</span>
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
