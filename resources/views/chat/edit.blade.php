@extends('layouts.app')

@section('template_title')
    {{ __('Editar') }} Chat
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="">
            <div class="col-md-12">

                <div class="card card-default fade-in-up">
                    <div class="card-header">
                        <span class="card-title"><i class="bi bi-pencil-square text-primary me-2"></i>{{ __('Editar') }} Chat</span>
                    </div>
                    <div class="card-body bg-white">
                        <form method="POST" action="{{ route('chats.update', $chat->id) }}"  role="form" enctype="multipart/form-data">
                            {{ method_field('PATCH') }}
                            @csrf

                            @include('chat.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
