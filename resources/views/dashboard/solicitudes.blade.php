@extends('layouts.app')

@section('title', 'Mis Solicitudes')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-send-check text-primary me-2"></i> Mis Solicitudes de Trabajo
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($solicitudes) && $solicitudes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm align-middle solicitudes-table">
                                <thead class="text-uppercase small">
                                    <tr>
                                        <th>Trabajo</th>
                                        <th>Cliente</th>
                                        <th>Mensaje</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($solicitudes as $solicitud)
                                        <tr>
                                            <td>
                                                <strong>{{ $solicitud->servicio->titulo ?? 'Trabajo' }}</strong>
                                            </td>
                                            <td>
                                                {{ $solicitud->servicio->usuario->nombre ?? 'Cliente' }} {{ $solicitud->servicio->usuario->apellido ?? '' }}
                                            </td>
                                            <td><small>{{ Str::limit($solicitud->descripcion_extra ?? 'Sin mensaje', 50) }}</small></td>
                                            <td>{{ \Carbon\Carbon::parse($solicitud->fecha_solicitud)->format('d/m/Y') }}</td>
                                            <td>
                                                @php
                                                    $badgeClass = match($solicitud->estado) {
                                                        'aceptado' => 'success',
                                                        'rechazado' => 'danger',
                                                        default => 'warning'
                                                    };
                                                    $estadoTexto = match($solicitud->estado) {
                                                        'aceptado' => 'Aceptado',
                                                        'rechazado' => 'Rechazado',
                                                        default => 'Pendiente'
                                                    };
                                                @endphp
                                                <span class="badge bg-{{ $badgeClass }}">{{ $estadoTexto }}</span>
                                            </td>
                                            <td>
                                                @if($solicitud->estado == 'aceptado')
                                                    <div class="d-grid gap-2">
                                                        <a href="{{ route('chats.open-by-solicitud', $solicitud->id_solicitud) }}" class="btn btn-sm btn-primary">
                                                            <i class="bi bi-chat-dots"></i> Chat
                                                        </a>
                                                        <a href="{{ route('jobs.show', $solicitud->id_servicio) }}#completar-trabajo" class="btn btn-sm btn-success">
                                                            <i class="bi bi-check2-circle"></i> Completar trabajo
                                                        </a>
                                                    </div>
                                                @elseif($solicitud->estado == 'finalizado')
                                                    <div class="d-grid gap-2">
                                                        <a href="{{ route('chats.open-by-solicitud', $solicitud->id_solicitud) }}" class="btn btn-sm btn-primary">
                                                            <i class="bi bi-chat-dots"></i> Chat
                                                        </a>
                                                        <span class="badge bg-success">Finalizado</span>
                                                    </div>
                                                @elseif($solicitud->estado == 'rechazado')
                                                    <span class="badge bg-danger">Rechazado</span>
                                                @else
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-responder"
                                                        data-accept-url="{{ route('jobs.aplicar.aceptar', [$solicitud->id_servicio, $solicitud->id_solicitud]) }}"
                                                        data-reject-url="{{ route('jobs.aplicar.rechazar', [$solicitud->id_servicio, $solicitud->id_solicitud]) }}">
                                                        <i class="bi bi-reply"></i> Responder
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-4">
                            {{ $solicitudes->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <h5 class="mt-3">No has solicitado ningún trabajo aún</h5>
                            <a href="{{ route('jobs.index') }}" class="btn btn-primary-custom mt-3">
                                <i class="bi bi-search"></i> Buscar trabajos
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="responseModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="responseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="responseModalLabel">Responder solicitud</h5>
                    <p class="small text-muted mb-0">Acepta o rechaza la solicitud y envía un mensaje opcional.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="responseForm" method="POST" action="">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="response_message" class="form-label">Mensaje opcional</label>
                        <textarea id="response_message" name="mensaje" class="form-control" rows="4" placeholder="Escribe un mensaje para el cliente..."></textarea>
                    </div>
                    <div class="alert alert-info py-2 small mb-0">
                        Si deseas hablar primero con el cliente, usa el chat antes de aceptar o rechazar.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="rejectResponseBtn">Rechazar</button>
                    <button type="button" class="btn btn-success" id="acceptResponseBtn">Aceptar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .solicitudes-table thead {
        background-color: var(--surface-soft);
    }

    .solicitudes-table tbody tr {
        transition: background-color 0.15s ease;
    }

    .solicitudes-table tbody tr:hover {
        background-color: var(--surface-soft);
    }

    .modal-footer button {
        min-width: 110px;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var modalEl = document.getElementById('responseModal');
    var responseForm = document.getElementById('responseForm');
    var messageField = document.getElementById('response_message');
    var modalInstance = null;
    var currentAcceptUrl = '';
    var currentRejectUrl = '';

    document.querySelectorAll('.btn-responder').forEach(function(btn) {
        btn.addEventListener('click', function() {
            currentAcceptUrl = this.dataset.acceptUrl;
            currentRejectUrl = this.dataset.rejectUrl;
            responseForm.action = currentAcceptUrl;
            messageField.value = '';

            if (!modalInstance) {
                modalInstance = new bootstrap.Modal(modalEl);
            }
            modalInstance.show();
        });
    });

    document.getElementById('rejectResponseBtn').addEventListener('click', function() {
        responseForm.action = currentRejectUrl;
        responseForm.submit();
    });

    document.getElementById('acceptResponseBtn').addEventListener('click', function() {
        responseForm.action = currentAcceptUrl;
        responseForm.submit();
    });
});
</script>
@endpush
