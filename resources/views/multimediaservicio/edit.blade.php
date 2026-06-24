@extends('layouts.app')

@section('template_title')
    {{ __('Update') }} Multimediaservicio
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Update') }} Multimediaservicio</span>
                    </div>
                    <div class="card-body bg-white">
                        <form method="POST" action="{{ route('multimediaservicios.update', $multimediaservicio->id) }}"  role="form" enctype="multipart/form-data">
                            {{ method_field('PATCH') }}
                            @csrf

                            @include('multimediaservicio.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
