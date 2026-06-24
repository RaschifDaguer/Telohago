@extends('layouts.app')

@section('template_title')
    Usuarios
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-sm-12">
                <div class="card fade-in-up">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                <i class="bi bi-people text-primary me-2"></i>{{ __('Usuarios') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('usuarios.create') }}" class="btn btn-primary-custom btn-sm float-right"  data-placement="left">
                                  <i class="bi bi-plus-circle me-1"></i>{{ __('Create New') }}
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
                                        
									<th >Id Usuario</th>
									<th >Nombre</th>
									<th >Apellido</th>
									<th >Correo</th>
									<th >Telefono</th>
									<th >Zona</th>
									<th >Es Cliente</th>
									<th >Es Trabajador</th>
									<th >Estado</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($usuarios as $usuario)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $usuario->id_usuario }}</td>
										<td >{{ $usuario->nombre }}</td>
										<td >{{ $usuario->apellido }}</td>
										<td >{{ $usuario->correo }}</td>
										<td >{{ $usuario->telefono }}</td>
										<td >{{ $usuario->zona }}</td>
										<td >
                                            @if($usuario->es_cliente)
                                                <span class="badge badge-status badge-accepted">Sí</span>
                                            @else
                                                <span class="text-muted">No</span>
                                            @endif
                                        </td>
										<td >
                                            @if($usuario->es_trabajador)
                                                <span class="badge badge-status badge-accepted">Sí</span>
                                            @else
                                                <span class="text-muted">No</span>
                                            @endif
                                        </td>
										<td ><span class="badge badge-status badge-{{ $usuario->estado == 'activo' ? 'accepted' : 'pending' }}">{{ ucfirst($usuario->estado) }}</span></td>

                                            <td>
                                                <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('usuarios.show', $usuario->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('usuarios.edit', $usuario->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="event.preventDefault(); confirm('Are you sure to delete?') ? this.closest('form').submit() : false;"><i class="fa fa-fw fa-trash"></i> {{ __('Delete') }}</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $usuarios->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
