@extends('layouts.app')

@section('template_title')
    Reportes
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card fade-in-up">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                <i class="bi bi-exclamation-triangle text-primary me-2"></i>{{ __('Reportes') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('reportes.create') }}" class="btn btn-primary-custom btn-sm float-right"  data-placement="left">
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
                                        
									<th ><i class="bi bi-hash text-muted me-1"></i>Id Reporte</th>
									<th ><i class="bi bi-person-x text-muted me-1"></i>Id Usuario Reportado</th>
									<th ><i class="bi bi-person text-muted me-1"></i>Id Usuario Reporta</th>
									<th ><i class="bi bi-chat-left-text text-muted me-1"></i>Motivo</th>
									<th ><i class="bi bi-info-circle text-muted me-1"></i>Estado</th>
									<th ><i class="bi bi-calendar-event text-muted me-1"></i>Fecha</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reportes as $reporte)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $reporte->id_reporte }}</td>
										<td >{{ $reporte->id_usuario_reportado }}</td>
										<td >{{ $reporte->id_usuario_reporta }}</td>
										<td >{{ $reporte->motivo }}</td>
										<td ><span class="badge-status badge-{{ strtolower($reporte->estado) }}">{{ $reporte->estado }}</span></td>
										<td >{{ $reporte->fecha }}</td>

                                            <td>
                                                <form action="{{ route('reportes.destroy', $reporte->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary-custom" href="{{ route('reportes.show', $reporte->id) }}"><i class="bi bi-eye me-1"></i> {{ __('Ver') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('reportes.edit', $reporte->id) }}"><i class="bi bi-pencil me-1"></i> {{ __('Editar') }}</a>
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
                {!! $reportes->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
