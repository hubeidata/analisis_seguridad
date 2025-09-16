@extends('layouts.app')


@push('styles_custom')
    <link href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush



@section('contenido')
    <div class="card-body">

        <div class="row">

            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">

                        <h1 class="card-title text-center">BUSQUEDA POR FECHA</h1>


                        <div class="table-responsive">
                            <table id="bandejaUsuarios" class="table" style="color:white">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Fecha</th>
                                    <th>Medio</th>
                                    <th>Solicitante</th>
                                    <th>CIP</th>
                                    <th>Unidad</th>
                                    <th>Motivo</th>
                                    <th>Quien Registra</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>

                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $i = 1;
                                ?>
                                @foreach ($busquedareque as $cip)
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>{{ $cip->requerimientos }}</td>
                                        <td>{{ $cip->medios }}</td>
                                        <td>{{ $cip->solicitante_nombre }}</td>
                                        <td>{{ $cip->cip }}</td>
                                        <td>{{ $cip->unidad }}</td>
                                        <td>{{ $cip->motivo }}</td>
                                        <td>{{ $cip->usuario_registra }}</td>

                                        @if ($cip->estadollamada === 1)
                                            <td><label class="badge badge-danger">PENDIENTE</label></td>
                                        @else
                                            <td><label class="badge badge-success">RESUELTO</label></td>
                                        @endif

                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-outline-info dropdown-toggle" type="button"
                                                        id="dropdownMenuOutlineButton6" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false">ACCIONES</button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuOutlineButton6">
                                                    <a class="dropdown-item"
                                                       href="{{ route('detalles', ['id' => $cip->idllamada]) }}">Ver
                                                        detalles</a>
                                                    <a class="dropdown-item"
                                                       href="{{ route('resolver', ['id' => $cip->idllamada]) }}">Resolver</a>
                                                <!--<a class="dropdown-item"
                                                            href="{{ route('editar', ['id' => $cip->idllamada]) }}">Editar</a>-->
                                                    <button class="dropdown-item btn-eliminar"
                                                            data-id="{{ $cip->idllamada }}">Eliminar </button>


                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                    $i++;
                                    ?>
                                @endforeach



                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>
@endsection



@push('scripts_custom')
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('js/bandeja.js') }}"></script>
@endpush
