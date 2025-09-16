@extends('layouts.app')


@push('styles_custom')

    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css"><link rel="stylesheet" href="https: //cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css">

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
                        <h5 class="text-dark font-weight-bold my-1 mr-5">CALIFICACION A LOS EFECTIVOS DEL REQUERIMEINTO N° {{$id}}</h5>

                        <!--end::Page Title-->
                    </div>
                </div>

            </div>
        </div>
        <!--end::Subheader-->
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container">

                <div class="card card-custom gutter-b">

                    <div class="card-body">
                        <!--begin: Datatable-->
                        <table class="table" id="calificacion_usuarios">
                            <thead>
                            <tr>
                                <th>N°</th>
                                <th>CIP</th>
                                <th>GRADO</th>
                                <th>NOMBRE Y APELLIDO</th>
                                <th>UNIDAD</th>
                                <th>TELEFONO PERSONAL</th>
                                <th>CORREO INST</th>
                                <th>ESTADO</th>
                                <th>ACCIONES</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $contador = 1;
                            ?>
                            @foreach($calificarUsuarios as $calificar)



                                <tr>
                                    <td> {{$contador}}</td>
                                    <td>{{$calificar->cip}}</td>
                                    <td>{{$calificar->grado}}</td>
                                    <td>{{$calificar->nombres.' '.$calificar->apellidos}}</td>
                                    <td>{{$calificar->unidad}}</td>
                                    <td>{{$calificar->telf_personal}}</td>
                                    <td>{{$calificar->email_institucional}}</td>
                                    <td>
                                        @if($calificar->id_calificacion_tipo == 1)
                                            <span class="label label-lg font-weight-bold label-light-warning label-inline">SIN CALIFICAR</span>
                                        @elseif($calificar->id_calificacion_tipo == 2)
                                            <span class="label label-lg font-weight-bold label-light-primary label-inline">FAVORABLE</span>
                                        @elseif($calificar->id_calificacion_tipo == 3)
                                            <span class="label label-lg font-weight-bold label-light-danger label-inline">DESFAVORABLE</span>
                                        @endif
                                    </td>
                                    <td><a data-id-usuario="{{$calificar->id}}" class="btn btn-calificar btn-info" >CALIFICAR</a></td>

                                </tr>
                                <?php
                                $contador++;
                                ?>

                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>


                <div class="col-xl-12 text-lg-center">
                    <a type="button" href="{{route('bandeja-requerimientos')}}" class="btn btn-primary font-weight-bolder  text-uppercase px-9 py-4">GUARDAR</a>

                </div>


            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>


    <!-- Modal para ver editar-->
    <div class="modal fade bs-example-modal-xl" id="modalcalificar" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalScrollableTitle2" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-content">

                    <div class="bg-white rounded p-10">
                        <!--begin::Card-->
                        <div class="card card-custom card-border">
                            <div class="card-header">
                                <div class="card-title">
														<span class="card-icon">
															<i class="flaticon2-mail text-primary"></i>
														</span>
                                    <h3 class="card-label">CALIFICAR : </h3>
                                </div>

                            </div>
<form id="calificacionusuario" >
    <div class="card-body">

        <div class="mb-15">
            <div class="form-group row">
                <label class="col-lg-3 col-form-label" >Calificar  :</label>
                <div class="col-lg-6">

                    <input  type="hidden" name="idusuario" id="idusuario" readonly >

                    <select class="form-control" name="calificacion" id="calificacion">

                        <option value="1">SIN CALIFICAR</option>
                        <option value="2">FAVORABLE</option>
                        <option value="3">DESFAVORABLE</option>
                    </select>
                </div>

            </div>

            <div class="form-group row">
                <label class="col-lg-3 col-form-label">Observaciones :</label>
                <div class="col-lg-6">
                    <textarea class="form-control" rows="3" name="observacion" id="observacion"></textarea>
                </div>
            </div>


        </div>

    </div>



                            <div class="modal-footer">
                                <button type="submit" id="guardar-calificacion" class="btn btn-success" >Guardar</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>

                            </div>
</form>

                        </div>
                        <!--end::Card-->
                    </div>



                </div>
            </div>

        </div>
    </div>

@endsection

@push('scripts_custom')
    <script>

        const uri = "{{url("")}}";
    </script>

    <!--begin::Page Vendors(used by this page)-->
    <script  src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script  src="{{ asset('assets/plugins/custom/datatables/jquery.dataTables.min.js') }}"></script>
    <script  src="{{ asset('assets/plugins/custom/datatables/dataTables.responsive.min.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script  src= "{{ asset('assets/js/reniec/bandejas/calificar-usuarios.js') }}"></script>

@endpush

