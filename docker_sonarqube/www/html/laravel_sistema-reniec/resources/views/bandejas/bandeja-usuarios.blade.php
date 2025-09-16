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
                <div class="d-flex align-items-center flex-wrap mr-1">
                    <div class="d-flex align-items-baseline flex-wrap mr-5">
                        <h5 class="text-dark font-weight-bold my-1 mr-5">BANDEJA DE USUARIOS</h5>
                    </div>
                </div>

            </div>
        </div>
        <div class="d-flex flex-column-fluid">
            <div class="container-xxl">
                <div class="card card-custom gutter-b">
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <div class="card-title">
                            <h3 class="card-label">BANDEJA DE USUARIOS
                                <span class="d-block text-muted pt-2 font-size-sm">LOS MENSAJES ENVIADOS SE PODRAN VERIFICAR EN EL GMAIL RENIEC</span></h3>
                        </div>

                    </div>
                    <div class="card-body">
                        <table class="table " id="datatable_usuarios">
                            <thead>
                            <tr>
                                <th>N°</th>
                                <th>DNI</th>
  <th>CIP</th>

                                <th>NOMBRE Y APELLIDO</th>
                                <th>UNIDAD</th>
                                <th>TELEFONO PERSONAL</th>
                                <th>CORREO INST</th>
                                <th>FECHA DE CREACION</th>
                                <th>EVALUACION</th>
                                <th>ESTADO</th>
                                <th>ACCIONES</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!--end::Content-->
    <!-- Modal para ver detalles-->
    <div class="modal fade bs-example-modal-xl" id="modalverdetalle" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">

                <div class="bg-white rounded p-10">
                    <!--begin::Card-->
                    <div class="card card-custom card-border">
                        <div class="card-header">
                            <div class="card-title">
														<span class="card-icon">
															<i class="flaticon2-mail text-primary"></i>
														</span>
                                <h3 class="card-label">DETALLES DE USUARIOS:   </h3>
                            </div>

                        </div>

                        <div class="card-body">
                            <h3 class="font-size-lg text-dark font-weight-bold mb-6">1. BASICA:</h3>
                            <div class="mb-15">
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        DNI :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="dni"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        CIP :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left"  id="cip"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Grado / Nombre y Apellidos :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="grado"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Unidad :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="unidad"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Correo Personal :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="correopersonal"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Correo Institucional :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="correoinstitucional"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Telefono Personal :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="telefonopersonal"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Telefono Unidad :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="telefonounidad"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Sistema de Acceso :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="accesosistema"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Tipo de Acceso :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="tipoacceso"></strong>
                                </div>

                                

                            </div>


                        </div>
                        <div class="card-body">
                            <h3 class="font-size-lg text-dark font-weight-bold mb-6">2. DETALLE DE OFICIO:</h3>
                            <div class="mb-15">
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        SIGLAS DE OFICIO :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="siglaoficio"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        FECHA DE OFICIO :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left"  id="fechaoficio"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        CORREO DE UNIDAD :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left"  id="correounidad"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        TELEFONO DE UNIDAD :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left"  id="telefonounidad"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        NOMBRE DEL JEFE DE UNIDAD :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left"  id="nombrejefe"></strong>
                                </div>
                            </div>


                        </div>
                        <div class="card-body">
                            <h3 class="font-size-lg text-dark font-weight-bold mb-6">3. DETALLE DE ACTA:</h3>
                            <div class="mb-15">
                               
                                <div class="form-group row"  >
                                    <p class="col-lg-3 col-form-label text-right" >
                                       Nro de Acta :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="acta"></strong>
                                </div>
                                <div class="form-group row" >
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Archivo Adjunto :
                                    </p>
                                    <a class="col-lg-9 col-form-label text-left" target="_blank" id="acta_file">VER ACTA</a>

                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Observaciones :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="observaciones"></strong>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>

                        </div>


                    </div>
                    <!--end::Card-->
                </div>

                <div class="modal-header">
                    <h4 class="modal-title" name="oficiodetalle" id="oficiodetalle"></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

            </div>
        </div>

    </div>
    <!-- Modal para ver HISTORIAL-->
    <div class="modal fade bs-example-modal-xl" id="modalverhistorial" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">

                <div class="bg-white rounded p-10">
                    <!--begin::Card-->
                    <div class="card card-custom card-border">
                        <div class="card-header">
                            <div class="card-title">
														<span class="card-icon">
															<i class="flaticon2-mail text-primary"></i>
														</span>
                                <h3 class="card-label">DETALLES DE HISTORIAL :   </h3>
                            </div>

                        </div>

                        <div class="card-body">
                            <h3 class="font-size-lg text-dark font-weight-bold mb-6">1. HISTORIAL :</h3>
                            <form id="historial-usuario">

                                <div class="mb-15">
                                    <div class="form-group row">

                                        <div class="card-body">
                                            <!--begin: Datatable-->
                                            <table class="table " id="historial-usuario">
                                                <thead>
                                                <tr>
                                                    <th>N°</th>
                                                    <th>CREADO</th>
                                                    <th>HOJA DE TRAMITE</th>
                                                    <th>OFICIO</th>
                                                    <th>INFORME</th>
                                                    <th>UNIDAD</th>
                                                    <th>DOCUMENTOS</th>
                                                </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </form>



                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>

                        </div>


                    </div>
                    <!--end::Card-->
                </div>

                <div class="modal-header">
                    <h4 class="modal-title" name="oficiodetalle" id="oficiodetalle"></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

            </div>
        </div>

    </div>
    <!-- Modal para ver editar-->
    <div class="modal fade bs-example-modal-xl" id="modaleditar" tabindex="-1" role="dialog"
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
                                    <h3 class="card-label">EDITAR :   </h3>
                                </div>

                            </div>
                            <div class="card-body">

                                <h3 class="font-size-lg text-dark font-weight-bold mb-6">1. BASICA:</h3>
                                <div class="mb-15">

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">UNIDAD MASPOL :</label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="unidadmaspol" readonly/>
                                        </div>
                                    </div>
                                    <input type="hidden" class="form-control" id="ideditar"/>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Telefono Personal :</label>
                                        <div class="col-lg-6">
                                            <input type="number" class="form-control" id="telefonopersonaleditar"/>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Correo Personal :</label>
                                        <div class="col-lg-6">
                                            <input type="email" class="form-control" id="correopersonaleditar"/>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Correo Institucional :</label>
                                        <div class="col-lg-6">
                                            <input type="email" class="form-control" id="correoinstitucionaleditar"/>
                                        </div>
                                    </div>

                                   

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Tipo de Acceso :</label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="tipoaccesoeditar"/>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Observaciones :</label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="observacioneseditar" />
                                        </div>
                                    </div>



                                </div>
                                <h3 class="font-size-lg text-dark font-weight-bold mb-6">2. UNIDAD:</h3>
                                <div class="mb-15">

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Correo Unidad :</label>
                                        <div class="col-lg-6">
                                            <input type="email" class="form-control" id="correounidadeditar"/>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Telefono Unidad :</label>
                                        <div class="col-lg-6">
                                            <input type="number" class="form-control" id="telefonounidadeditar"/>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Telefono del Jefe de Unidad :</label>
                                        <div class="col-lg-6">
                                            <input type="email" class="form-control" id="telefonojefeeditar"/>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Nombre del Jefe :</label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="jefeeditar"/>
                                        </div>
                                    </div>

                                   
                                </div>


                            </div>
                            <div class="modal-footer">
                                <button id="editar_usuarios" type="submit"  class="btn-editarefectivo btn btn-primary" data-dismiss="modal">Actualizar</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>

                            </div>


                        </div>
                        <!--end::Card-->
                    </div>

                    <div class="modal-header">
                        <h4 class="modal-title" name="oficiodetalle" id="oficiodetalle"></h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </div>
    <!-- Modal acta-->
    <div class="modal fade bs-example-modal-xl" id="modalacta" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalScrollableTitle2" aria-hidden="true">
        <div class="modal-dialog modal-l" role="document">
            <div class="modal-content">
                <div class="modal-content">

                    <div class="bg-white rounded p-4">
                        <!--begin::Card-->
                        <form id="agregar-usuario" action="{{ route('subir-acta') }}"  class="form"  method="POST" enctype="multipart/form-data">
                            @csrf


                        <div class="card card-custom card-border">
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon"><i class="flaticon2-mail text-primary"></i></span>
                                    <h3 class="card-label">AGREGAR ACTA :   </h3>
                                </div>
                            </div>
                            <input type="hidden" id="idusuario" name="idusuario">
                            <div class="card-body">
                                <div class="mb-6">
                                    <div class="col-xl-12">
                                        <label >NRO° ACTA :</label>
                                        <input type="text" class="form-control" id="nro_acta"  name="nro_acta"/>
                                    </div>
                                    <div class="col-xl-12">
                                        <label >FECHA DE ENTREGA DEL ACTA :</label>
                                        <input type="text" class="form-control" id="fecha_acta"  name="fecha_acta"/>
                                    </div>
                                </div>
                                <div class="mb-6">
                                    <div class="col-xl-12">
                                        <label >Subir Acta:</label>
                                        <input type="file" name="file_acta_usuario" id="file_acta_usuario">
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" id="guardar-acta" class="btn btn-success" >Guardar</button>

                                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Modal para ver habilitar-->
    <div class="modal fade bs-example-modal-xl" id="modalhabilitar" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalScrollableTitle2" aria-hidden="true">
        <div class="modal-dialog modal-s" role="document">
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
                                    <h3 class="card-label">ESTADO FICHA : </h3>
                                </div>

                            </div>
                            <form id="estadousuario" >
                                <div class="card-body">
                                    <div class="mb-15">
                                        <div class="form-group row">
                                            <label class="col-lg-5 col-form-label" >Habilitar  :</label>
                                            <div class="col-lg-7">
                                                <input  type="hidden" name="id" id="id" readonly >
                                                <select class="form-control" name="habilitar" id="habilitar">
                                                    <option value="1">TRAMITE</option>
                                                    <option value="2">HABILITADO</option>
                                                    <option value="3">DESFAVORABLE</option>
                                                     <option value="4">CANCELADO</option>
                                                </select>
                                            </div>
                                        </div>
                                        <p><strong>EN CASO DE DESHABILITAR A UN USUARIO, DETALLE LO SIGUIENTE.</strong></p>
                                        <div class="form-group row">
                                            <label class="col-lg-5 col-form-label" >Año de Deshabilitacion  :</label>
                                            <div class="col-lg-7">
                                                <input type="number" class="form-control" id="year_desha"  name="year_desha"/>

                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-5 col-form-label" >Motivo de Deshabilitacion  :</label>
                                            <div class="col-lg-7">
                                                <textarea type="number" class="form-control" id="moti_desha"  name="moti_desha"/></textarea>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" id="guardar-estado" class="btn btn-success" >Guardar</button>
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
        const uri_pdf_actas = "{{$uri_pdf_actas}}";
        const uri = "{{url("")}}";
    </script>
    <!--begin::Page Vendors(used by this page)-->
    <script  src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script  src= "{{ asset('assets/js/reniec/bandejas/mostrar-usuarios.js') }}"></script>
    <script  src="{{ asset('assets/plugins/custom/datatables/jquery.dataTables.min.js') }}"></script>
    <script  src="{{ asset('assets/plugins/custom/datatables/dataTables.responsive.min.js') }}"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

