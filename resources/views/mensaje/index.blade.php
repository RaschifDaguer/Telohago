@extends('layouts.app')

@section('template_title')
    Mensajes
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-sm-12">
                <div class="card fade-in-up">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                <i class="bi bi-chat-dots text-primary me-2"></i>{{ __('Mensajes') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('mensajes.create') }}" class="btn btn-primary-custom btn-sm float-right"  data-placement="left">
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
                                        
									<th >Id Mensaje</th>
									<th >Id Chat</th>
									<th >Id Emisor</th>
									<th >Mensaje</th>
									<th >Tipo Mensaje</th>
									<th >Fecha Envio</th>
									<th >Leido</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mensajes as $mensaje)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $mensaje->id_mensaje }}</td>
										<td >{{ $mensaje->id_chat }}</td>
										<td >{{ $mensaje->id_emisor }}</td>
										<td >{{ $mensaje->mensaje }}</td>
										<td >{{ $mensaje->tipo_mensaje }}</td>
										<td >{{ $mensaje->archivo_url }}</td>
										<td >{{ $mensaje->fecha_envio }}</td>
										<td >{{ $mensaje->leido }}</td>
										<td >{{ $mensaje->editado }}</td>

                                            <td>
                                                <form action="{{ route('mensajes.destroy', $mensaje->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('mensajes.show', $mensaje->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('mensajes.edit', $mensaje->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $mensajes->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
