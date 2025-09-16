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

                    <input  type="text" name="id" id="id" value="{{$id}}" >
                    <div class="card-body">
                        <table class="table " id="datatable_usuarios">
                            <thead>
                            <tr>
                                <th>N°</th>
                                <th>NOMBRE Y APELLIDO</th>
                                <th>UNIDAD</th>
                                <th>TELEFONO PERSONAL</th>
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
        const uri = "{{url("")}}";
        const idmaspol = "{{$id}}";
    </script>
    <!--begin::Page Vendors(used by this page)-->
    <script  src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script  src= "{{ asset('assets/js/reniec/bandejas/maspol-mostrar-usuarios.js') }}"></script>
    <script  src="{{ asset('assets/plugins/custom/datatables/jquery.dataTables.min.js') }}"></script>
    <script  src="{{ asset('assets/plugins/custom/datatables/dataTables.responsive.min.js') }}"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {


            $('#datatable_usuarios').DataTable({


                language: {
                    "url": "https://cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json"
                },
                ajax: uri + "/usuarios-unidades-mapsol/"+ idmaspol,
                dataSrc: 'data',
                "order": [0, 'desc'],

                columns: [
                    {data: 'id'},
                    {
                        render: function (data, type, row, meta) {
                            return `${row.grado} PNP ${row.nombres} ${row.apellidos} `
                        }
                    },
                    {data: 'unidad'},
                    {data: 'telf_personal'},
                    {data: 'created_at'},

                    {
                        render: function (data, type, row, meta) {
                            if (row.id_calificacion_tipo == 1) return `<button class="btn btn-warning btn-s btn-block " >SIN CALIFICAR</button>`;
                            else if (row.id_calificacion_tipo == 2) return `<button class="btn btn-success btn-s btn-block " >FAVORABLE</button> `;
                            else return `<button class="btn btn-danger btn-s btn-block " >DESFAVORABLE</button> `;
                        }
                    },
                    {
                        render: function (data, type, row, meta) {
                            if (row.id_estado_usuario == 1) return `<button class="btn btn-warning btn-s btn-block " >TRAMITE</button>`;
                            else if (row.id_estado_usuario == 2) return `<button class="btn btn-success btn-s btn-block " >HABILITADO</button> `;
                            else return `<button class="btn btn-danger btn-s btn-block " >DESHABILITADO</button> `;
                        }
                    },

                    {
                        render: function (data, type, row, meta) {
                            if (row.path_doc_file == null)
                                return `
                            <input id="${row.id}" type="hidden">
                            <button data-id="${row.id}" class="btn btn-info btn-sm btn-block btn-ver-detalle" >DETALLES</button>
                             <button data-id="${row.id}" class="btn btn-primary btn-sm btn-block btn-editar" >EDITAR</button>
                              <button   data-id="${row.dni}" class="btn btn-warning btn-sm btn-block btn-ver-historial" >HISTORIAL</button>
                             <button data-id="${row.id}" class="btn btn-danger btn-sm btn-block btn-eliminar">ELIMINAR</button>
                              <button data-correo-institucional="${row.email_institucional}"    class="btn btn-bg-secondary btn-sm btn-block btn-correo" >ENVIAR ACTA AL CORREO</button>
                            <button data-id="${row.id}"  class="btn btn-success btn-sm btn-block btn-acta" >AGREGAR ACTA</button>
                             <button data-id="${row.id}"  class="btn btn-light-info btn-sm btn-block btn-habilitar usuario" >HABILITAR USUARIO</button>

                            `

                            else
                                return `
                            <input id="${row.id}" type="hidden">
                            <button data-id="${row.id}" class="btn btn-info btn-sm btn-block btn-ver-detalle" >DETALLES</button>
                             <button data-id="${row.id}" class="btn btn-primary btn-sm btn-block btn-editar" >EDITAR</button>
                              <button   data-id="${row.dni}" class="btn btn-warning btn-sm btn-block btn-ver-historial" >HISTORIAL</button>
                             <button data-id="${row.id}" class="btn btn-danger btn-sm btn-block btn-eliminar">ELIMINAR</button>
                               <button data-id="${row.id}"  class="btn btn-light-info btn-sm btn-block btn-habilitar usuario" >HABILITAR USUARIO</button>

                             `


                        }
                    },
                ]
            });

            //   modal para ver detalles
            $("#datatable_usuarios").on("click", ".btn-ver-detalle", function (e) {
                e.preventDefault();
                let id = $(this).data('id')
                console.log(id);
                $('#modalverdetalle').modal({show: true});
                $.ajax({
                    type: "get",
                    url: uri + "/usuario/requerimiento/" + id + "/mostrar",
                }).done(function (resolve) {
                    console.log({resolve});
                    $('#cip').text(resolve.cip);
                    $('#dni').text(resolve.dni);
                    let datocompleto = resolve.grado + ' ' + 'PNP' + ' ' + resolve.nombres + ' ' + resolve.apellidos;
                    $('#grado').text(datocompleto);
                    $('#unidad').text(resolve.unidad);
                    $('#correopersonal').text(resolve.email_personal);
                    $('#correoinstitucional').text(resolve.email_institucional);
                    $('#telefonopersonal').text(resolve.telf_personal);

                    $('#accesosistema').text(resolve.servicio);
                    $('#tipoacceso').text(resolve.acceso);


                    $('#siglaoficio').text(resolve.oficio);
                    $('#fechaoficio').text(resolve.oficiofecha);
                    $('#correounidad').text(resolve.correo_unidad);
                    $('#nombrejefe').text(resolve.nombre_jefe);
                    $('#telefonounidad').text(resolve.telf_unidad);


                    if (resolve.nro_acta == '' || resolve.nro_acta == null) {
                        // console.log('vacio')
                        $('#acta').text("Sin Numero");
                    } else {

                        $('#acta').text(resolve.nro_acta);
                    }
                    if (resolve.path_doc_file == '' || resolve.path_doc_file == null) {
                        $('#acta_file').text("Sin Archivo");
                    } else {

                        let actafile = `${uri_pdf_actas}${resolve.path_doc_file}`
                        $('#acta_file').attr('href', actafile);

                    }
                    if (resolve.observaciones == '' || resolve.observaciones == null) {
                        $('#observaciones').text("Sin Observaciones");
                    } else {

                        $('#observaciones').text(resolve.observaciones);
                    }
                })

            })
            //   modal para ver el id de usuario para hitorial
            $("#datatable_usuarios").on("click", ".btn-ver-historial", function (e) {
                e.preventDefault();
                let dni = $(this).attr("data-id");
                //console.log(id);
                //const rowId = $(this).parent().parent();
                window.location.href = uri + "/usuario/requerimiento/historial/" + dni;


            })
            //   alerta para borrar
            $("#datatable_usuarios").on("click", ".btn-eliminar", function (e) {
                e.preventDefault();
                let id = $(this).attr("data-id");
                const rowId = $(this).parent().parent();
                Swal.fire({
                    title: '¿Esta seguro de eliminar?',
                    text: "No podrás revertir esto!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, bórralo!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "get",
                            url: uri + "/usuario/requerimiento/" + id + "/eliminar",
                        }).done(function (resolve) {
                            if (resolve == "eliminados") {
                                Swal.fire(
                                    'Eliminado!',
                                    'Your file has been deleted.',
                                    'success'
                                );
                                rowId.remove();
                            } else {
                                Swal.fire(
                                    'Ocurrio un error',
                                    'Your imaginary file is safe :)',
                                    'error'
                                )
                            }
                        })
                    }
                })
            });
            //   modal para ver editar
            $("#datatable_usuarios").on("click", ".btn-editar", function (e) {
                e.preventDefault();
                let id = $(this).attr("data-id");
                // console.log(id);
                //const rowId = $(this).parent().parent();
                $('#modaleditar').modal({show: true});
                $.ajax({
                    type: "get",
                    url: uri + "/usuario/requerimiento/" + id + "/editar",
                }).done(function (resolve) {
                    console.log(resolve);
                    $('#ideditar').val(resolve.id);
                    $('#unidadeditar').val(resolve.unidad);
                    $('#correopersonaleditar').val(resolve.email_personal);
                    $('#correoinstitucionaleditar').val(resolve.email_institucional);
                    $('#telefonopersonaleditar').val(resolve.telf_personal);
                    $('#telefonounidadeditar').val(resolve.telf_unidad);
                    $('#accesosistemaeditar').val(resolve.id_servicio_tipo);
                    $('#tipoaccesoeditar').val(resolve.id_acceso_tipo);
                    $('#observacioneseditar').val(resolve.observaciones);
                    $('#unidadmaspol').val(resolve.unidad);

                    $('#correounidadeditar').val(resolve.correo_unidad);
                    $('#telefonojefeeditar').val(resolve.telf_jefe_unidad);
                    $('#jefeeditar').val(resolve.nombre_jefe);

                    let datocompleto = resolve.grado + ' ' + 'PNP' + ' ' + resolve.nombres + ' ' + resolve.apellidos;
                    $('#grado').text(datocompleto);

                })
            })

            //mandar datos al ajax de editar EFECTIVO
            $("#editar_usuarios").on("click", function (e) {
                e.preventDefault();
                let idform = $('#ideditar').val();
                let correopersonalform = $('#correopersonaleditar').val();
                let correoinstitucionalform = $('#correoinstitucionaleditar').val();
                let telefonopersonalform = $('#telefonopersonaleditar').val();
                let telefonounidadform = $('#telefonounidadeditar').val();
                let accesoform = $('#tipoaccesoeditar').val();
                let observacionesform = $('#observacioneseditar').val();

                let telefonojefeform = $('#telefonojefeeditar').val();
                let nombrejefe = $('#jefeeditar').val();
                let correounidad = $('#correounidadeditar').val();


                let json_data = JSON.stringify({
                    id: idform,
                    telefonoper: telefonopersonalform,
                    telefonouni: telefonounidadform,
                    correoper: correopersonalform,
                    correoins: correoinstitucionalform,
                    acceso: accesoform,
                    observaciones: observacionesform,

                    telefonojef: telefonojefeform,
                    nombrejef: nombrejefe,
                    correouni: correounidad,



                })
                // console.log(json_data);
                $.ajax({
                    type: "get",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        "Content-Type": "application/x-www-form-urlencoded",
                        "Authorization": "bearer token",
                        "accept": "application/json"
                    },
                    data: {
                        json_data,
                    },
                    url: uri + "/sr-update",
                }).done(function (resolve) {
                    let input = $('#' + idform).parent().parent();
                    input[0].cells[4].innerText = resolve.registro.telefonoper;
                    input[0].cells[5].innerText = resolve.registro.correoins;
                    if (resolve != '') {
                        //location.reload()
                        Swal.fire({
                            icon: 'success',
                            title: 'ACTUALIZADO',
                            text: 'SE ACTUALIZARON SUS DATOS CORRECTAMENTE !',

                        })
                        //location.reload();
                    }

                }).catch(() => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'No se puedo guardar !',
                        footer: 'intentelo de nuevo'
                    })
                    location.reload();
                })

            });
            //   modal para abrir agregar acat
            $("#datatable_usuarios").on("click", ".btn-acta", function (e) {
                e.preventDefault();
                let id = $(this).attr("data-id");
                //console.log(id);
                //const rowId = $(this).parent().parent();
                $('#modalacta').modal({show: true});


                /* capturamos el id y lo ponemos dentro de una variable*/
                $('#idusuario').val(id);

            })
            //   MANDAR ACTA
            $("#datatable_usuarios").on("click", ".btn-correo", function (e) {
                $(".btn-correo").text("enviando ....");
                $(".btn-correo").prop('disabled', true);
                e.preventDefault();
                e.preventDefault();
                const correo_institucional = $(this).data("correo-institucional");

                //console.log(correo_institucional);
                //  const rowId = $(this).parent().parent();
                Swal.fire({
                    title: '¿Esta seguro de mandarle el acta de creacion a su correo?',
                    text: "No podrás revertir esto!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, enviar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "get",
                            // url: "/correopnp/"+correo,
                            url: uri + `/correopnp/${correo_institucional}`,
                        }).done(function (resolve) {
                            // console.log(resolve);
                            if (resolve == "correo electronico enviado") {
                                Swal.fire(
                                    'Enviado!',
                                    'Se envió correctamente el Acta de Creacion.',
                                    'success'
                                );
                                //   rowId.remove();
                            } else {
                                Swal.fire(
                                    'Ocurrio un error',
                                    'Your imaginary file is safe :)',
                                    'error'
                                )
                            }
                            $(".btn-correo").text("ENVIAR ACTA AL CORREO");
                            $(".btn-correo").prop('disabled', false);
                            e.preventDefault();
                        })
                    }
                })
            });

            // MODAL PARA habilitar EFECTIVO POR CIP¿
            $("#datatable_usuarios").on("click", ".btn-habilitar", function (e) {
                e.preventDefault();
                $('#modalhabilitar').modal({show: true});
                e.preventDefault();
                let id = $(this).attr("data-id");
                // console.log(id);
                /* capturamos el id y lo ponemos dentro de una variable*/
                $('#id').val(id);

            });

            //MODAL PARA mandar por ajax y editarlo
            $("#guardar-estado").on("click", function (e) {
                e.preventDefault();


                var idform = $('#id').val();
                var habilitarform = $('#habilitar').val();
                var yearform = $('#year_desha').val();
                var motivoform = $('#moti_desha').val();


                window.axios.get(uri + '/habilitar-usuario/', {
                    params: {
                        id: idform,
                        habilitar: habilitarform,
                        year: yearform,
                        motivo: motivoform,
                    }
                })
                    .then(function (response) {
                        //  console.log(resolve);
                        if (resolve != '') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'No se puedo guardar !',
                                footer: 'intentelo de nuevo'
                            })
                        }
                        location.reload();
                    })
                    .catch(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'GUARDADO',
                            text: 'SE HABILITÓ AL EFECTIVO CORRECTAMENTE !',

                        })
                    })
                location.reload();
            });


        });

    </script>

@endpush

