@extends('layouts.app')

@section('template_title')
    Servicios
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Servicios') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('servicios.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  {{ __('Create New') }}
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
                                        
									<th >Id Servicio</th>
									<th >Id Usuario</th>
									<th >Id Categoria</th>
									<th >Titulo</th>
									<th >Descripcion</th>
									<th >Precio Min</th>
									<th >Precio Max</th>
									<th >Zona Servicio</th>
									<th >Estado</th>
									<th >Fecha Creacion</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($servicios as $servicio)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $servicio->id_servicio }}</td>
										<td >{{ $servicio->id_usuario }}</td>
										<td >{{ $servicio->id_categoria }}</td>
										<td >{{ $servicio->titulo }}</td>
										<td >{{ $servicio->descripcion }}</td>
										<td >{{ $servicio->precio_min }}</td>
										<td >{{ $servicio->precio_max }}</td>
										<td >{{ $servicio->zona_servicio }}</td>
										<td >{{ $servicio->estado }}</td>
										<td >{{ $servicio->fecha_creacion }}</td>

                                            <td>
                                                <form action="{{ route('servicios.destroy', $servicio->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('servicios.show', $servicio->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('servicios.edit', $servicio->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $servicios->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
