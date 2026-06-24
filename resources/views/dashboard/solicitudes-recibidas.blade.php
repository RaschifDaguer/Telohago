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
                            <table class="table table-hover table-sm align-middle">
                                <thead class="table-light text-uppercase small">
                                    <tr>
                                        <th>Trabajo</th>
                                        <th>Cliente</th>
                                        <th>Mi Mensaje</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($solicitudes as $solicitud)
                                        <tr>
                                            <td>
                                                <strong>{{ $solicitud->servicio->titulo ?? 'Trabajo' }}</strong>
                                                <br>
                                                <small class="text-muted">Bs {{ number_format($solicitud->servicio->precio_min ?? 0, 0) }} - Bs {{ number_format($solicitud->servicio->precio_max ?? 0, 0) }}</small>
                                            </td>
                                            <td>
                                                {{ $solicitud->servicio->usuario->nombre ?? 'Cliente' }} {{ $solicitud->servicio->usuario->apellido ?? '' }}
                                            </td>
                                            <td>
                                                <div class="mensaje-box">
                                                    <i class="bi bi-chat-quote text-muted me-1"></i>
                                                    <em>{{ $solicitud->descripcion_extra ?: 'Sin mensaje' }}</em>
                                                </div>
                                            </td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($solicitud->fecha_solicitud)->format('d/m/Y H:i') }}
                                            </td>
                                            <td>
                                                @php
                                                    $badgeClass = match($solicitud->estado) {
                                                        'aceptado' => 'success',
                                                        'rechazado' => 'danger',
                                                        default => 'warning'
                                                    };
                                                    $estadoTexto = match($solicitud->estado) {
                                                        'aceptado' => 'Aceptado ✅',
                                                        'rechazado' => 'Rechazado ❌',
                                                        default => 'Pendiente ⏳'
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
                                                        <a href="{{ route('jobs.show', $solicitud->id_servicio) }}" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i> Detalles
                                                        </a>
                                                        <a href="{{ route('applications.finalize', $solicitud) }}" class="btn btn-sm btn-success">
                                                            <i class="bi bi-check2-square"></i> Finalizar trabajo
                                                        </a>
                                                    </div>
                                                @elseif($solicitud->estado == 'finalizado')
                                                    <div class="d-grid gap-2">
                                                        <a href="{{ route('chats.open-by-solicitud', $solicitud->id_solicitud) }}" class="btn btn-sm btn-primary">
                                                            <i class="bi bi-chat-dots"></i> Chat
                                                        </a>
                                                        @if(!$solicitud->resena)
                                                            <a href="{{ route('resenas.create-for-application', $solicitud->id_solicitud) }}" class="btn btn-sm btn-success">
                                                                <i class="bi bi-star"></i> Dejar reseña
                                                            </a>
                                                        @else
                                                            <span class="badge bg-success">Reseña enviada</span>
                                                        @endif
                                                    </div>
                                                @elseif($solicitud->estado == 'rechazado')
                                                    <span class="badge bg-danger">Rechazado</span>
                                                @else
                                                    <div class="d-grid gap-2">
                                                        <a href="{{ route('chats.open-by-solicitud', $solicitud->id_solicitud) }}" class="btn btn-sm btn-outline-secondary">
                                                            <i class="bi bi-chat-dots"></i> Chat
                                                        </a>
                                                        <button type="button" class="btn btn-sm btn-primary" onclick="openResponseModal('{{ route('jobs.aplicar.aceptar', [$solicitud->id_servicio, $solicitud->id_solicitud]) }}', '{{ route('jobs.aplicar.rechazar', [$solicitud->id_servicio, $solicitud->id_solicitud]) }}')">
                                                            <i class="bi bi-reply"></i> Responder
                                                        </button>
                                                    </div>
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

                        <!-- Shared response modal -->
                        <div class="modal fade" id="responseModal" tabindex="-1" aria-labelledby="responseModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content shadow-lg">
                                    <div class="modal-header border-0">
                                        <div>
                                            <h5 class="modal-title" id="responseModalLabel">Responder solicitud</h5>
                                            <p class="small text-muted mb-0">Acepta o rechaza el trabajo y envía un mensaje opcional al trabajador.</p>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                    </div>
                                    <form id="responseForm" method="POST" action="">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="response_message" class="form-label">Mensaje opcional</label>
                                                <textarea id="response_message" class="form-control" name="mensaje" rows="5" placeholder="Ej: Hola, comenzaré el trabajo mañana a las 10:00..."></textarea>
                                            </div>
                                            <div class="alert alert-info py-2 small">
                                                Si deseas hablar primero con el solicitante, usa el botón <strong>Chat</strong> antes de aceptar o rechazar.
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="button" class="btn btn-danger" id="rejectResponseBtn">Rechazar</button>
                                            <button type="button" class="btn btn-success" id="acceptResponseBtn">Aceptar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <h5 class="mt-3">No has solicitado ningún trabajo aún</h5>
                            <p class="text-muted">Cuando solicites un trabajo, aparecerá aquí.</p>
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
@endsection

@push('styles')
<style>
    .mensaje-box {
        background-color: var(--surface-soft);
        padding: 10px 14px;
        border-radius: 14px;
        min-height: 48px;
        font-size: 13px;
        color: var(--text-2);
        word-wrap: break-word;
        display: inline-flex;
        align-items: center;
    }

    .table-hover tbody tr:hover {
        background-color: var(--surface-soft);
    }

    .modal-footer button {
        min-width: 110px;
    }
</style>
@endpush

@push('scripts')
<script>
    var currentAcceptUrl = '';
    var currentRejectUrl = '';

    function openResponseModal(acceptUrl, rejectUrl) {
        currentAcceptUrl = acceptUrl;
        currentRejectUrl = rejectUrl;
        document.getElementById('responseForm').action = acceptUrl;
        document.getElementById('response_message').value = '';
        var modal = new bootstrap.Modal(document.getElementById('responseModal'));
        modal.show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        var rejectBtn = document.getElementById('rejectResponseBtn');
        var acceptBtn = document.getElementById('acceptResponseBtn');
        var responseForm = document.getElementById('responseForm');
        var responseMessage = document.getElementById('response_message');

        if (rejectBtn) {
            rejectBtn.addEventListener('click', function() {
                responseForm.action = currentRejectUrl;
                responseForm.submit();
            });
        }

        if (acceptBtn) {
            acceptBtn.addEventListener('click', function() {
                responseForm.action = currentAcceptUrl;
                responseForm.submit();
            });
        }
    });
</script>
@endpush