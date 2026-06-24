@extends('layouts.app')

@section('template_title')
    Solicitud de Servicios
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card fade-in-up">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                <i class="bi bi-clipboard-check text-primary me-2"></i>{{ __('Solicitudes de Servicios') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('solicitudservicios.create') }}" class="btn btn-primary-custom btn-sm float-right"  data-placement="left">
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
                                        
									<th ><i class="bi bi-hash text-muted me-1"></i>Id Solicitud</th>
									<th ><i class="bi bi-person text-muted me-1"></i>Id Cliente</th>
									<th ><i class="bi bi-briefcase text-muted me-1"></i>Id Servicio</th>
									<th ><i class="bi bi-calendar-event text-muted me-1"></i>Fecha Solicitud</th>
									<th ><i class="bi bi-info-circle text-muted me-1"></i>Estado</th>
									<th ><i class="bi bi-geo-alt text-muted me-1"></i>Direccion Trabajo</th>
									<th ><i class="bi bi-text-paragraph text-muted me-1"></i>Descripcion Extra</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($solicitudservicios as $solicitudservicio)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $solicitudservicio->id_solicitud }}</td>
										<td >{{ $solicitudservicio->id_cliente }}</td>
										<td >{{ $solicitudservicio->id_servicio }}</td>
										<td >{{ $solicitudservicio->fecha_solicitud }}</td>
										<td ><span class="badge-status badge-{{ strtolower($solicitudservicio->estado) }}">{{ $solicitudservicio->estado }}</span></td>
										<td >{{ $solicitudservicio->direccion_trabajo }}</td>
										<td >{{ $solicitudservicio->descripcion_extra }}</td>

                                            <td>
                                                <form action="{{ route('solicitudservicios.destroy', $solicitudservicio->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary-custom" href="{{ route('solicitudservicios.show', $solicitudservicio->id) }}"><i class="bi bi-eye me-1"></i> {{ __('Ver') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('solicitudservicios.edit', $solicitudservicio->id) }}"><i class="bi bi-pencil me-1"></i> {{ __('Editar') }}</a>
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
                {!! $solicitudservicios->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
