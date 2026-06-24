@extends('layouts.app')

@section('template_title')
    Chats
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card fade-in-up">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                <i class="bi bi-chat-square-text text-primary me-2"></i>{{ __('Chats') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('chats.create') }}" class="btn btn-primary-custom btn-sm float-right"  data-placement="left">
                                  <i class="bi bi-plus-circle me-1"></i>{{ __('Crear Nuevo') }}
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
                                        
									<th ><i class="bi bi-hash text-muted me-1"></i>Id Chat</th>
									<th ><i class="bi bi-clipboard text-muted me-1"></i>Id Solicitud</th>
									<th ><i class="bi bi-calendar-event text-muted me-1"></i>Fecha Creacion</th>
									<th ><i class="bi bi-toggle-on text-muted me-1"></i>Activo</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($chats as $chat)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $chat->id_chat }}</td>
										<td >{{ $chat->id_solicitud }}</td>
										<td >{{ $chat->fecha_creacion }}</td>
										<td ><span class="badge-status badge-{{ $chat->activo ? 'active' : 'inactive' }}">{{ $chat->activo ? 'Activo' : 'Inactivo' }}</span></td>

                                            <td>
                                                <form action="{{ route('chats.destroy', $chat->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary-custom" href="{{ route('chats.show', $chat->id) }}"><i class="bi bi-eye me-1"></i> {{ __('Ver') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('chats.edit', $chat->id) }}"><i class="bi bi-pencil me-1"></i> {{ __('Editar') }}</a>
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
                {!! $chats->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
