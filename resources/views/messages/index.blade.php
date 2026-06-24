@extends('layouts.app')

@section('title', 'Mensajes')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4 page-header">
                <h1 class="h3 mb-0">
                    <i class="bi bi-chat-dots text-primary me-2"></i> Mensajes
                </h1>
            </div>

            <!-- Mensaje de sistema de mensajes en desarrollo -->
            <div class="card fade-in-up">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="bi bi-chat-dots display-1 text-muted"></i>
                    </div>
                    <h4 class="text-muted mb-3">Sistema de Mensajes</h4>
                    <p class="text-muted mb-4">
                        El sistema de mensajería está en desarrollo. Pronto podrás comunicarte directamente con empleadores y trabajadores.
                    </p>
                    <div class="alert alert-info text-start" style="max-width: 500px; margin: 0 auto;">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Funcionalidades planeadas:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Chat en tiempo real con empleadores</li>
                            <li>Notificaciones de nuevas aplicaciones</li>
                            <li>Historial de conversaciones</li>
                            <li>Archivos adjuntos</li>
                        </ul>
                    </div>
                    <a href="{{ auth()->user()->es_trabajador ? route('dashboard.trabajador') : route('jobs.index') }}" class="btn btn-primary-custom mt-4">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection