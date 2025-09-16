@extends('layouts.app')


@push('styles_custom')

    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css">

@endpush

@section('contenido')
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
            <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
                <!--begin::Info-->
                <div class="d-flex align-items-center flex-wrap mr-1">
                    <!--begin::Page Heading-->
                    <div class="d-flex align-items-baseline flex-wrap mr-5">
                        <!--begin::Page Title-->
                        <h5 class="text-dark font-weight-bold my-1 mr-5">HISTORIAL DE USUARIOS </h5>

                    </div>
                </div>

            </div>
        </div>
        <div class="d-flex flex-column-fluid">
            <div class="container">
                <div class="card card-custom gutter-b">
                    <div class="card-body">
                        <table class="table" id="historial_usuarios">
                            <thead>
                            <tr>
                                <th>N°</th>
                                <th>NRO REQUERIMIENTO</th>
                                <th>GRADO</th>
                                <th>NOMBRE</th>
                                <th>APELLIDO</th>
                                <th>UNIDAD</th>
                                <th>TELEFONO</th>
                                <th>CORREO</th>
                            </tr>
                            </thead>
                            <?php
                            $contador = 1;
                            ?>

                            @foreach($listaUsuarios  as $lista)

                                <tr>
                                    <td> {{$contador}}</td>
                                    <td>{{$lista->id_requerimientos}}</td>
                                    <td>{{$lista->grado}}</td>
                                    <td>{{$lista->nombres}}</td>
                                    <td>{{$lista->apellidos}}</td>
                                    <td>{{$lista->unidad}}</td>
                                    <td>{{$lista->telefono}}</td>
                                    <td>{{$lista->correo}}</td>

                                </tr>
                                <?php
                                $contador++;
                                ?>

                            @endforeach

                        </table>
                    </div>
                </div>


                <div class="col-xl-12 text-lg-center">
                    <a href="{{route('bandeja-pedido-informacion')}}" class="btn btn-danger font-weight-bolder  text-uppercase px-9 py-4">CERRAR</a>
                </div>
            </div>
        </div>
    </div>



@endsection

@push('scripts_custom')
    <script>

        const uri = "{{url("")}}";
    </script>

    <script  src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script  src="{{ asset('assets/plugins/custom/datatables/jquery.dataTables.min.js') }}"></script>
    <script  src="{{ asset('assets/plugins/custom/datatables/dataTables.responsive.min.js') }}"></script>

    <script  src= "{{ asset('assets/js/reniec/bandejas/calificar-usuarios.js') }}"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

