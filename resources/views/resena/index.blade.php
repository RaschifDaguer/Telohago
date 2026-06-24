@extends('layouts.app')

@section('template_title')
    Reseñas
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card fade-in-up">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                <i class="bi bi-star text-primary me-2"></i>{{ __('Reseñas') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('resenas.create') }}" class="btn btn-primary-custom btn-sm float-right"  data-placement="left">
                                  <i class="bi bi-plus-circle me-1"></i>{{ __('Crear Nueva') }}
                                </a>
                              </div>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success m-4">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body bg-white">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                    <tr>
                                        <th>No</th>
                                        
									<th ><i class="bi bi-hash text-muted me-1"></i>Id Resena</th>
									<th ><i class="bi bi-clipboard text-muted me-1"></i>Id Solicitud</th>
									<th ><i class="bi bi-person text-muted me-1"></i>Id Cliente</th>
									<th ><i class="bi bi-person-badge text-muted me-1"></i>Id Trabajador</th>
									<th ><i class="bi bi-star text-muted me-1"></i>Puntuacion</th>
									<th ><i class="bi bi-chat-left-text text-muted me-1"></i>Comentario</th>
									<th ><i class="bi bi-reply text-muted me-1"></i>Respuesta</th>
									<th ><i class="bi bi-calendar-event text-muted me-1"></i>Fecha</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($resenas as $resena)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $resena->id_resena }}</td>
										<td >{{ $resena->id_solicitud }}</td>
										<td >{{ $resena->id_cliente }}</td>
										<td >{{ $resena->id_trabajador }}</td>
										<td ><span class="badge-status badge-{{ $resena->puntuacion >= 4 ? 'active' : 'inactive' }}">{{ $resena->puntuacion }} <i class="bi bi-star-fill"></i></span></td>
										<td >{{ $resena->comentario }}</td>
										<td >{{ $resena->respuesta }}</td>
										<td >{{ $resena->fecha }}</td>

                                            <td>
                                                <form action="{{ route('resenas.destroy', $resena->id_resena) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary-custom" href="{{ route('resenas.show', $resena->id_resena) }}"><i class="bi bi-eye me-1"></i> {{ __('Ver') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('resenas.edit', $resena->id_resena) }}"><i class="bi bi-pencil me-1"></i> {{ __('Editar') }}</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="event.preventDefault(); confirm('Are you sure to delete?') ? this.closest('form').submit() : false;"><i class="bi bi-trash me-1"></i> {{ __('Eliminar') }}</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $resenas->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
