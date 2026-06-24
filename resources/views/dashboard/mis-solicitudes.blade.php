@extends('layouts.app')

@section('title', 'Mis solicitudes')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-send-check text-primary me-2"></i> Mis solicitudes</h5>
                    <small class="text-muted">Aquí ves todas las solicitudes que has enviado.</small>
                </div>
                <div class="card-body">
                    @if($solicitudes->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light small text-uppercase">
                                    <tr>
                                        <th>Trabajo</th>
                                        <th>Mensaje</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($solicitudes as $solicitud)
                                        <tr>
                                            <td style="min-width:250px;">
                                                <strong>{{ $solicitud->servicio->titulo ?? '—' }}</strong>
                                                <br>
                                                <small class="text-muted">{{ Str::limit($solicitud->servicio->descripcion ?? '', 80) }}</small>
                                            </td>
                                            <td>{{ $solicitud->descripcion_extra ?: 'Sin mensaje' }}</td>
                                            <td>{{ optional($solicitud->fecha_solicitud)->format('d/m/Y H:i') }}</td>
                                            <td>
                                                @php
                                                    $badge = 'warning';
                                                    if ($solicitud->estado == 'aceptado') $badge = 'success';
                                                    if ($solicitud->estado == 'rechazado') $badge = 'danger';
                                                    if ($solicitud->estado == 'finalizado') $badge = 'primary';
                                                @endphp
                                                <span class="badge bg-{{ $badge }}">{{ ucfirst($solicitud->estado) }}</span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('jobs.show', $solicitud->servicio) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-eye"></i> Ver</a>
                                                <a href="{{ route('chats.open-by-solicitud', $solicitud->id_solicitud) }}" class="btn btn-sm btn-primary me-1"><i class="bi bi-chat-dots"></i> Chat</a>

                                                @if($solicitud->estado == 'finalizado')
                                                    @if(!$solicitud->resena)
                                                        <a href="{{ route('resenas.create-for-application', $solicitud->id_solicitud) }}" class="btn btn-sm btn-success"><i class="bi bi-star"></i> Dejar reseña</a>
                                                    @else
                                                        <span class="text-success small">Reseña enviada</span>
                                                    @endif
                                                @endif

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-3">
                            {{ $solicitudes->links() }}
                        </div>

                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <h5 class="mt-3">No has enviado solicitudes aún</h5>
                            <p class="text-muted">Busca trabajos y solicita los que te interesen.</p>
                            <a href="{{ route('jobs.index') }}" class="btn btn-primary mt-2"><i class="bi bi-search"></i> Buscar trabajos</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
