@extends('layouts.app')

@section('template_title')
    {{ __('Crear') }} Solicitud de Servicio
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-default fade-in-up">
                    <div class="card-header">
                        <span class="card-title"><i class="bi bi-clipboard-plus text-primary me-2"></i>{{ __('Crear') }} Solicitud de Servicio</span>
                    </div>
                    <div class="card-body bg-white">
                        <form method="POST" action="{{ route('solicitudservicios.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf

                            @include('solicitudservicio.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
