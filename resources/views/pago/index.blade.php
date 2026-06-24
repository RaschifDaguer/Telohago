@extends('layouts.app')

@section('template_title')
    Pagos
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card card-default fade-in-up">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                <i class="bi bi-currency-dollar text-primary me-2"></i>{{ __('Pagos') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('pagos.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  <i class="bi bi-plus-circle"></i> {{ __('Crear Nuevo') }}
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
                                        
									<th >Id Pago</th>
									<th >Id Solicitud</th>
									<th >Monto</th>
									<th >Estado</th>
									<th >Metodo Pago</th>
									<th >Fecha Pago</th>
									<th >Transaccion Id</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pagos as $pago)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $pago->id_pago }}</td>
										<td >{{ $pago->id_solicitud }}</td>
										<td >{{ $pago->monto }}</td>
										<td ><span class="badge badge-status">{{ $pago->estado }}</span></td>
										<td >{{ $pago->metodo_pago }}</td>
										<td >{{ $pago->fecha_pago }}</td>
										<td >{{ $pago->transaccion_id }}</td>

                                            <td>
                                                <form action="{{ route('pagos.destroy', $pago->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('pagos.show', $pago->id) }}"><i class="bi bi-eye"></i> {{ __('Ver') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('pagos.edit', $pago->id) }}"><i class="bi bi-pencil"></i> {{ __('Editar') }}</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="event.preventDefault(); confirm('Are you sure to delete?') ? this.closest('form').submit() : false;"><i class="bi bi-trash"></i> {{ __('Eliminar') }}</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $pagos->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
