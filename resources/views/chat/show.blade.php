@extends('layouts.app')

@section('template_title')
    {{ $chat->name ?? __('Ver') . " " . __('Chat') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default fade-in-up">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title"><i class="bi bi-chat-dots text-primary me-2"></i>{{ __('Ver') }} Chat</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('chats.index') }}"> <i class="bi bi-arrow-left"></i> {{ __('Volver') }}</a>
                        </div>
                    </div>

                    <div class="card-body card-body">
                        
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-hash text-primary me-1"></i>Id Chat:</strong>
                                    {{ $chat->id_chat }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-file-earmark-text text-primary me-1"></i>Id Solicitud:</strong>
                                    {{ $chat->id_solicitud }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-calendar-event text-primary me-1"></i>Fecha Creacion:</strong>
                                    {{ $chat->fecha_creacion }}
                                </div>
                                <div class="form-group mb-3">
                                    <strong><i class="bi bi-toggle-on text-primary me-1"></i>Activo:</strong>
                                    <span class="badge {{ $chat->activo ? 'badge-status-active' : 'badge-status-inactive' }}">
                                        {{ $chat->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
