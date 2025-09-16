@extends('layouts.app')


@push('styles_custom')
    <link href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush



@section('contenido')
    <div class="content-wrapper">


        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">

                        <h1 class="card-title text-center">CONTROL DE REGISTROS</h1>

                        <p class="card-description"> Servicio del <?php
                        $hora = date('d-M-Y ');
                        echo $hora;
                        ?> </p>
                        <div class="table-responsive">
                            <table id="bandejaUsuarios" class="table" style="color:white">
                                <thead>
                                    <tr>
                                        <th>#</th>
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
                                    @foreach ($users as $bandejaUsers)
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $bandejaUsers->medios }}</td>
                                            <td>{{ $bandejaUsers->solicitante_nombre }}</td>
                                            <td>{{ $bandejaUsers->cip }}</td>
                                            <td>{{ $bandejaUsers->unidad }}</td>
                                            <td>{{ $bandejaUsers->motivo }}</td>
                                            <td>{{ $bandejaUsers->usuario_registra }}</td>

                                            @if ($bandejaUsers->estadollamada === 1)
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
                                                            href="{{ route('detalles', ['id' => $bandejaUsers->idllamada]) }}">Ver
                                                            detalles</a>
                                                        <a class="dropdown-item"
                                                            href="{{ route('resolver', ['id' => $bandejaUsers->idllamada]) }}">Resolver</a>
                                                        <!--<a class="dropdown-item"
                                                            href="{{ route('editar', ['id' => $bandejaUsers->idllamada]) }}">Editar</a>-->
                                                        <button class="dropdown-item btn-eliminar"
                                                            data-id="{{ $bandejaUsers->idllamada }}">Eliminar </button>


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


    <!--- modal para abrir el buscador de nuemero de cip  -->

    <div class="modal fade " id="modal_eliminar_registro" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content text-center">
                <div class="modal-header ">
                    <h5 class="modal-title text-center" id="exampleModalLongTitle">ELIMINAR REGISTRO</h5>

                </div>
                <div class="modal-body">
                    <p>¿ESTA SEGURO QUE DESEA ELIMINAR EL REGISTRO?</p>

                </div>
                <div class="modal-footer">
                    <form id="eliminarformulario" class="form-sample" method="POST" action="{{ route('eliminar') }}"
                        action enctype="multipart/form-data">
                        @csrf
                        <input name="ideliminar" type="hidden" class="form-control" id="ideliminar">
                        <button type="submit" class="btn btn-danger">ELIMINAR</button>
                        <a type="button" class="btn btn-primary" href="{{ route('bandeja') }}">CANCELAR</a>
                    </form>





                </div>
            </div>
        </div>
    </div>
@endsection



@push('scripts_custom')
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('js/bandeja.js') }}"></script>
@endpush
