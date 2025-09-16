@extends('layouts.app')


@push('styles_custom')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet"
          type="text/css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="https: //cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css">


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
                        <h5 class="text-dark font-weight-bold my-1 mr-5">BANDEJA DE REQUERIMIENTOS</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container">

                <div class="card card-custom gutter-b">
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <div class="card-title">
                            <h3 class="card-label">BANDEJA DE REQUERIMIENTOS
                                <span class="d-block text-muted pt-2 font-size-sm">scrollable datatable with fixed height</span>
                            </h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table " id="datatable_mostrar_requerimientos">
                            <thead>
                            <tr>
                                <th>NÂ°</th>
                                <th>ORIGEN</th>
                                <th>DEPARTAMENTO</th>
                                <th>PROVINCIA</th>
                                <th>DISTRITO</th>
                                <th>OFICIO</th>
                                <th>FECHA</th>
                                <th>ESTADO DE REGISTRO</th>

                                <th>ACCIONES</th>
                            </tr>
                            </thead>

                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
                <!--end::Card-->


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
                                <h3 class="card-label">DETALLES : </h3>
                            </div>

                        </div>

                        <div class="card-body">
                            <h3 class="font-size-lg text-dark font-weight-bold mb-6">1. LUGAR:</h3>
                            <div class="mb-15">
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right">
                                        Departamento :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="departamento"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right">
                                        Provincia :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="provincia"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right">
                                        Distrito :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="distrito"></strong>
                                </div>
                            </div>
                            <div class="card-body">
                                <h3 class="font-size-lg text-dark font-weight-bold mb-6">2. DEPENDENCIA POLICIAL:</h3>
                                <div class="mb-15">
                                    <div class="form-group row">

                                        <p class="col-lg-3 col-form-label text-right">
                                            Nombre del Jefe de Unidad :
                                        </p>
                                        <strong class="col-lg-9 col-form-label text-left"
                                                id="nombre_jefe_unidad"></strong>
                                    </div>
                                    <div class="form-group row">

                                        <p class="col-lg-3 col-form-label text-right">
                                            Telefono del Jefe de Unidad :
                                        </p>
                                        <strong class="col-lg-9 col-form-label text-left"
                                                id="telf_jefe_unidad"></strong>
                                    </div>
                                    <div class="form-group row">
                                        <p class="col-lg-3 col-form-label text-right">
                                            Correo Unidad :
                                        </p>
                                        <strong class="col-lg-9 col-form-label text-left" id="correo_unidad"></strong>
                                    </div>
                                    <div class="form-group row">
                                        <p class="col-lg-3 col-form-label text-right">
                                            Telefono Unidad :
                                        </p>
                                        <strong class="col-lg-9 col-form-label text-left" id="telf_unidad"></strong>
                                    </div>

                                </div>
                                <h3 class="font-size-lg text-dark font-weight-bold mb-6">3. DETALLE DEL
                                    REQUERIMIENTO:</h3>
                                <div class="mb-3">

                                    <div class="form-group row">
                                        <p class="col-lg-3 col-form-label text-right">
                                            Siglas de Oficio :
                                        </p>
                                        <strong class="col-lg-9 col-form-label text-left" id="siglasoficio"></strong>
                                    </div>
 <div class="form-group row">
                                        <p class="col-lg-3 col-form-label text-right">
                                            Fecha de creacion :
                                        </p>
                                        <strong class="col-lg-9 col-form-label text-left" id="dateoficio"></strong>
                                    </div>
                                    <div class="form-group row">
                                        <p class="col-lg-3 col-form-label text-right">
                                            Creado por :
                                        </p>
                                        <strong class="col-lg-9 col-form-label text-left" id="createoficio"></strong>
                                    </div>
                                    <div class="form-group row">
                                        <p class="col-lg-3 col-form-label text-right">
                                            Archivo Oficio :
                                        </p>
                                        <a class="col-lg-9 col-form-label text-left" id="vista_file_oficio" target="_blank">ver
                                            archivo</a>
                                    </div>
                                     {{-- <div class="form-group row" >
                                        <p class="col-lg-3 col-form-label text-right" >
                                            Hoja de Tramite :
                                        </p>
                                        <a class="col-lg-9 col-form-label text-left" id="file_ht" target="_blank">ver archivo</a>
                                    </div>

                                    <div class="form-group row">
                                        <p class="col-lg-3 col-form-label text-right" >
                                            Informe :
                                        </p>
                                        <a class="col-lg-9 col-form-label text-left" id="file_informe" target="_blank">ver archivo</a>
                                    </div> --}}
                                    <div class="form-group row">
                                        <p class="col-lg-3 col-form-label text-right">
                                            Observaciones :
                                        </p>
                                        <strong class="col-lg-9 col-form-label text-left" id="siglasinforme"></strong>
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
                                    <h3 class="card-label">EDITAR : </h3>
                                </div>

                            </div>
                            <form id="editarrequerimiento" action="{{ route('guardar-modificacions') }}">


                                <div class="card-body">
                                    <h3 class="font-size-lg text-dark font-weight-bold mb-6">1. LUGAR:</h3>
                                    <div class="mb-15">
                                        <input type="hidden" id="id" name="id">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Origen del documento :</label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="origeneditar" name="origeneditar"/>

                                            </div>

                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Departamento :</label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="departamentoeditar" name="departamentoeditar"/>

                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Provincia :</label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="provinciaeditar" name="provinciaeditar"/>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Distrito :</label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="distritoeditar" name="distritoeditar"/>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Fecha del documento :</label>
                                            <div class="col-lg-6">
                                                <input type="date" class="form-control" id="fechaeditar" name="fechaeditar"/>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Observaciones :</label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="observacioneseditar" name="observacioneseditar"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="submit" id="guardar-calificacion" class="btn btn-success">
                                        Guardar
                                    </button>
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar
                                    </button>

                                </div>
                            </form>

                        </div>
                        <!--end::Card-->
                    </div>


                </div>
            </div>

        </div>
    </div>
    <!-- Modal para ver editar datos de unidad-->
    <div class="modal fade bs-example-modal-xl" id="modaleditarunidad" tabindex="-1" role="dialog"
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
                                    <h3 class="card-label">EDITAR DATOS DE UNIDAD : </h3>
                                </div>

                            </div>
                            <form id="editarrequerimiento"  action="{{ route('guardar-editar') }}">
                                <div class="card-body">
                                    <h3 class="font-size-lg text-dark font-weight-bold mb-6">1. DATOS DE UNIDAD:</h3>
                                    <div class="mb-15">
                                        <input type="hidden" id="idunidad" name="idunidad">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Jefe de Unidad :</label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="jefeeditar" name="jefeeditar"/>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Telefono del Jefe de Unidad :</label>
                                            <div class="col-lg-6">
                                                <input type="number" class="form-control" id="telefjefeeditar" name="telefjefeeditar"/>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Correo Unidad :</label>
                                            <div class="col-lg-6">
                                                <input type="email" class="form-control" id="correoeditar" name="correoeditar"/>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" id="mandar-unidad" class="btn btn-success"> Guardar
                                    </button>
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar
                                    </button>
                                </div>
                            </form>
                        </div>
                        <!--end::Card-->
                    </div>


                </div>
            </div>

        </div>
    </div>
    <!-- Modal informe-->
    <div class="modal fade bs-example-modal-xl" id="modalSubirInforme" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalScrollableTitle2" aria-hidden="true">
        <div class="modal-dialog modal-l" role="document">
            <div class="modal-content">
                <div class="modal-content">

                    <div class="bg-white rounded p-4">
                        <!--begin::Card-->
                        <form id="agregar-usuario" action="{{ route('subir-informe') }}" class="form" method="POST"
                              enctype="multipart/form-data">
                            @csrf


                            <div class="card card-custom card-border">
                                <div class="card-header">
                                    <div class="card-title">
                                        <span class="card-icon"><i class="flaticon2-mail text-primary"></i></span>
                                        <h3 class="card-label">AGREGAR ARCHIVO - INFORME : </h3>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="mb-6">
                                        <input type="hidden" id="iddoc" name="iddoc">
                                        <div class="col-xl-12">
                                            <label>SIGLAS :</label>
                                            <input type="text" class="form-control" id="siglas_informe" name="siglas_informe"/>
                                        </div>
                                        <div class="col-xl-12">
                                            <label>NÂ° DE INFORME :</label>
                                            <input type="number" class="form-control" id="nro_informe"
                                                   name="nro_informe"/>
                                        </div>
                                        <div class="col-xl-12">
                                            <label>FECHA DE INFORME :</label>
                                            <input type="date" class="form-control" id="fecha_informe"
                                                   name="fecha_informe"/>
                                        </div>
                                    </div>
                                    <div class="mb-6">
                                        <div class="col-xl-12">
                                            <label>Subir Informe:</label>
                                            <input type="file" name="file_informe" id="file_informe">
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="submit" id="guardar-informe" class="btn btn-success">Guardar</button>

                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Modal Oficio-->
    <div class="modal fade bs-example-modal-xl" id="modalSubirOficio" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalScrollableTitle2" aria-hidden="true">
        <div class="modal-dialog modal-l" role="document">
            <div class="modal-content">
                <div class="modal-content">

                    <div class="bg-white rounded p-4">
                        <!--begin::Card-->
                        <form id="agregar-oficio" action="{{ route('subir-oficio') }}"  class="form" method="POST"  enctype="multipart/form-data">
                            @csrf
                            <div class="card card-custom card-border">
                                <div class="card-header">
                                    <div class="card-title">
                                        <span class="card-icon"><i class="flaticon2-mail text-primary"></i></span>
                                        <h3 class="card-label">AGREGAR ARCHIVO - OFICIO : </h3>
                                    </div>
                                </div>
                                <input type="hidden" id="iddocoficio" name="iddocoficio">

                                <div class="card-body">
                                    <div class="mb-6">
                                        <div class="col-xl-12">
                                            <label>SIGLAS :</label>
                                            <input type="text" class="form-control" id="siglas_oficio" name="siglas_oficio"/>
                                        </div>
                                        <div class="col-xl-12">
                                            <label>NÂ° DE OFICIO :</label>
                                            <input type="number" class="form-control" id="nro_oficio"
                                                   name="nro_oficio"/>
                                        </div>
                                        <div class="col-xl-12">
                                            <label>AÃ‘O DE OFICIO :</label>
                                            <input type="number" class="form-control" id="year_oficio"
                                                   name="year_oficio"/>
                                        </div>
                                        <div class="col-xl-12">
                                            <label>FECHA DE OFICIO :</label>
                                            <input type="date" class="form-control" id="fecha_oficio"
                                                   name="fecha_oficio"/>
                                        </div>
                                    </div>
                                    <div class="mb-6">
                                        <div class="col-xl-12">
                                            <label>Subir Oficio:</label>
                                            <input type="file" name="file_oficio" id="file_oficio">
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="submit" id="guardar-oficio" class="btn btn-success">Guardar</button>

                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Modal ht-->
    <div class="modal fade bs-example-modal-xl" id="modalSubirHt" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalScrollableTitle2" aria-hidden="true">
        <div class="modal-dialog modal-l" role="document">
            <div class="modal-content">
                <div class="modal-content">

                    <div class="bg-white rounded p-4">
                        <!--begin::Card-->
                        <form id="agregar-usuario" action="{{ route('subir-ht') }}"   class="form" method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            <div class="card card-custom card-border">
                                <div class="card-header">
                                    <div class="card-title">
                                        <span class="card-icon"><i class="flaticon2-mail text-primary"></i></span>
                                        <h3 class="card-label">AGREGAR ARCHIVO - HT : </h3>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="mb-6">
                                        <input type="hidden" id="iddocht" name="iddocht">
                                        <div class="col-xl-12">
                                            <label>NRO DE HT :</label>
                                            <input type="text" class="form-control" id="nro_ht" name="nro_ht"/>
                                        </div>
                                        <div class="col-xl-12">
                                            <label>OFICINA DE REGISTRO :</label>
                                            <input type="text" class="form-control" id="oficina_registro"
                                                   name="oficina_registro"/>
                                        </div>
                                        <div class="col-xl-12">
                                            <label>FECHA DE HT :</label>
                                            <input type="date" class="form-control" id="fecha_ht"
                                                   name="fecha_ht"/>
                                        </div>
                                    </div>
                                    <div class="mb-6">
                                        <div class="col-xl-12">
                                            <label>Subir HT:</label>
                                            <input type="file" name="file_ht" id="file_ht">
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="submit" id="guardar-ht" class="btn btn-success">Guardar</button>

                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>


 <!-- Modal agregar usuario-->
       <div class="modal fade" id="modalagregarusuario" tabindex="-1" role="dialog"
       aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
          <div class="modal-content">

            <div class="bg-white rounded p-4">
                <!--begin::Card-->
                <form class="form" id="kt_form" method="POST" name="tablausuarios" action="{{route('agregar-usuarios' )}}" enctype="multipart/form-data">
                    @csrf

                    <input  type="hidden" name="idreq" id="idreq" value="{{request('id')}}">

                    <div class="pb-5" data-wizard-type="step-content">
                        <h2 class="mb-10 font-weight-bold text-dark text-lg-center">AGREGAR USUARIOS</h2>
                        <!--begin::Input-->
                        <div class="row">
                            <!--begin::Input-->
                            <div class="col-xl-12 text-lg-center">
                                <button type="button" class="btn btn-primary btn-cip_consultar font-weight-bolder  text-uppercase px-2 py-2">BUSCAR EFECTIVO</button>

                            </div>
                            <!--end::Input-->
                        </div>
                        <div class="row">
                            <div class="col-xl-4">
                                <!--begin::Input-->
                                <div class="form-group">
                                    <label for="inputEmail4" class="col-form-label text-muted">N° CIP :</label>
                                    <input type="number" class="form-control " id="nro_cip" name="nro_cip"  readonly/>
                                </div>
                                <!--end::Input-->
                            </div>
                            <div class="col-xl-4">
                                <div class="form-group">
                                    <label for="inputEmail4" class="col-form-label text-muted">Nro. DNI:</label>
                                    <input type="number" class="form-control" id="nro_dni" name="nro_dni"  readonly>
                                </div>
                            </div>
                            <div class="col-xl-4">
                                <div class="form-group ">
                                    <label for="inputEmail4" class="col-form-label text-muted">Grado:</label>
                                    <input type="text" class="form-control" id="grado" name="grado" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                           
                            <div class="col-xl-6">
                                <!--begin::Input-->
                                <div class="form-group">
                                    <label for="inputAddress" class="col-form-label text-muted">Nombres:</label>
                                    <input type="text" class="form-control" id="nombres" name="nombres" readonly    >
                                </div>
                                <!--end::Input-->
                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label for="inputEmail4" class="col-form-label text-muted">Apellidos:</label>
                                    <input type="text" class="form-control" id="apellidos" name="apellidos"  readonly>
                                </div>
                            </div>
                        </div>
                     
                        <div class="form-group">
                            <label for="inputAddress" class="col-form-label  form-control-solid text-muted">Unidad MASPOL PNP:</label>
                            <input type="text" class="form-control" id="unidad_pnp" name="unidad_pnp" readonly    >
                        </div>
                    
                    <div class="row">
                       
                    <div class="col-xl-4">
                        <div class="form-group" >
                            <label>Unidad 1 :</label>
                            <select id="unidad1"   name="unidad1" class="form-control form-control-solid form-control-lg" readonly >
                                <option value="">SELECCIONE</option>
                               @foreach($unidad1 as $uni1)
                                    <option value="{{$uni1->coduni}}">{{$uni1 ->unidad}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="form-group" id="uni2" style="display:none">
                            <label>Unidad 2 :</label>
                            <select name="unidad2" id="unidad2"  class="form-control form-control-solid form-control-lg">
                                <option value="">SELECCIONE</option>

                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4">
                    <div class="form-group" id="uni3" style="display:none">
                        <label>Unidad 3 :</label>
                        <select name="unidad3"  id="unidad3"  class="form-control form-control-solid form-control-lg">
                            <option value="">SELECCIONE</option>
                        </select>
                    </div>
                </div>
                </div>
                <div class="row">
                       
                    <div class="col-xl-4">
                       
                        <div class="form-group" id="uni4" style="display:none">
                            <label>Unidad 4 :</label>
                            <select name="unidad4"  id="unidad4"  class="form-control form-control-solid form-control-lg">
                                <option value="">SELECCIONE</option>
                            </select>
                        </div>

                    </div>
                    <div class="col-xl-4">
                        <div class="form-group" id="uni5" style="display:none">
                            <label>Unidad 5 :</label>
                            <select name="unidad5"  id="unidad5"  class="form-control form-control-solid form-control-lg">
                                <option value="">SELECCIONE</option>
                            </select>
                        </div>
                                  
                </div>
                <div class="col-xl-4">
                    <div class="form-group" id="uni6" style="display:none">
                        <label>Unidad 6 :</label>
                        <select name="unidad6"  id="unidad6"  class="form-control form-control-solid form-control-lg">
                            <option value="">SELECCIONE</option>
                        </select>
                    </div>
                                  
                </div>
                </div>
                <div class="row">
                       
                    <div class="col-xl-4">
                        
                        
                        <div class="form-group " id="uni7" style="display:none">
                            <label>Unidad 7 :</label>
                            <select name="unidad7"  id="unidad7"  class="form-control form-control-solid form-control-lg">
                                <option value="">SELECCIONE</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="form-group" id="uni8" style="display:none">
                            <label>Unidad 8 :</label>
                            <select name="unidad8"  id="unidad8"  class="form-control form-control-solid form-control-lg">
                                <option value="">SELECCIONE</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="form-group" id="uni9" style="display:none">
                            <label>Unidad 9 :</label>
                            <select name="unidad9"  id="unidad9"  class="form-control form-control-solid form-control-lg">
                                <option value="">SELECCIONE</option>
                            </select>
                        </div>
                    </div>
                </div>
                        
                       
                        <div class="row">
                            <div class="col-xl-4">
                                <!--begin::Input-->
                                <div class="form-group">
                                    <label>Nombre del jefe de la Unidad :</label>
                                    <input type="text" class="form-control form-control-solid form-control-lg" id="nombrejefe" name="nombrejefe" placeholder="CRNL. PNP ....." />

                                </div>
                                <!--end::Input-->
                            </div>
                            <div class="col-xl-4">
                                <!--begin::Input-->
                                <div class="form-group">
                                    <label>Teléfono del Jefe Unidad :</label>
                                    <input type="number" class="form-control form-control-solid form-control-lg"  id="telfonojefeunidad"  name="telfonojefeunidad" placeholder="01 557846"  />
                                </div>
                                <!--end::Input-->
                            </div>
                            <div class="col-xl-4">
                                <!--begin::Input-->
                                <div class="form-group">
                                    <label>Telefono de la Unidad :</label>
                                    <input type="number" class="form-control form-control-solid form-control-lg"  id="telfonoinstitucional"  name="telfonoinstitucional" placeholder="01 551981"  />

                                </div>

                                <!--end::Input-->
                            </div>

                        </div>


                        <div class="row">

                          
                            
                            <div class="col-xl-6">
                                <!--begin::Input-->
                                <div class="form-group">
                                    <label>Correo de la Unidad :</label>
                                    <input type="email" class="form-control form-control-solid form-control-lg" id="correounidad" name="correounidad" placeholder="unidad@policia.gob.pe" />

                                </div>
                                <!--end::Input-->
                            </div>
                            <div class="col-xl-6">
                                <!--begin::Input-->
                                <div class="form-group">
                                    <label>Servicio :</label>
                                    <select name="servicio" id="servicio"  class="form-control form-control-solid form-control-lg">
                                        @foreach($servicio as $servicios)
                                            <option value="{{$servicios->id}}">{{$servicios ->descripcion}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <!--end::Input-->
                            </div>
                        </div>


                        <div class="row">
                           
                            <div class="col-xl-6">
                                <!--begin::Input-->
                                <div class="form-group">
                                    <label>Teléfono Personal :</label>
                                    <input type="number" class="form-control form-control-solid form-control-lg" id="telefonopersonal" name="telefonopersonal" placeholder="987654321" />

                                </div>
                                <!--end::Input-->
                            </div>
                            <div class="col-xl-6">
                                <!--begin::Input-->
                                <div class="form-group">
                                    <label>Correo Personal :</label>
                                    <input type="email" class="form-control form-control-solid form-control-lg"  id="correopersonal" name="correopersonal" placeholder="correo@gmail.com" required />

                                </div>
                                <!--end::Input-->
                            </div>

                        </div>
                        <div class="row">
                           
                            <div class="col-xl-4">
                                <!--begin::Input-->
                                <div class="form-group">
                                    <label>Correo Institucional :</label>
                                    <input type="email" class="form-control form-control-solid form-control-lg" id="correoinstitucional"  name="correoinstitucional" placeholder="correo@policia.gob.pe" required />

                                </div>
                                <!--end::Input-->
                            </div>
                            <div class="col-xl-4">
                                <div class="form-group">
                                    <label>Motivo :</label>
                                    <select name="motivo" id="motivo" class="form-control form-control-solid form-control-lg">
                                        @foreach($motivo as $moti)
                                            <option value="{{$moti->id}}">{{$moti ->descripcion}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4">
                                <!--begin::Select-->
                                <div class="form-group">
                                    <label>Acceso :</label>
                                    <select name="acceso" id="acceso"  class="form-control form-control-solid form-control-lg">
                                        @foreach($acceso as $accesos)
                                            <option value="{{$accesos->id}}">{{$accesos ->descripcion}}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                           
                        </div>
                       
                        <div class="row">
                           
                 
                                 <div class="col-xl-12 text-lg-center">
                                    <button type="submit" class="btn btn-guardar_efectivo btn-success font-weight-bolder text-uppercase px-2 py-2" id="guardar_usuarios">GUARDAR EFECTIVO</button>
                                </div>

                        </div>

                    </div>
                   

                </form>
            </div>
          </div>

      </div>
       <!-- MODALES PRA BUSCAR A UN EFECTIVO -->
    <div class="modal fade" id="buscarEfectivo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
   <div class="modal-dialog" role="document">
       <div class="modal-content">
           <div class="modal-header">
               <h5 class="modal-title" id="exampleModalLabel">Agregar Efectivo</h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                   <span aria-hidden="true">&times;</span>
               </button>
           </div>
           <div class="modal-body">

               <div class="" style="width: 100%;">
                   <div align="center">
                       <img src="{{ asset("assets/images/police.png") }}" class="card-img-top" alt=""  id="fotonegra"  style="width:70%;">
                   </div>
                   <div class="card-body">
                       <!-- formulario para busqueda de cip-->
                       <form >
                           <div class="form-group">
                               <label for="">Ingrese el número de CIP:</label>
                               <input name="cipsolicita" type="number" class="form-control" id="cipsolicita" required>
                           </div>
                           <button id="form-cip-usuario"  type="button" class="btn btn-primary">Buscar CIP</button>
                       </form>
                   </div>
               </div>
           </div>
           <div class="modal-footer">
               <button type="button" class="btn  btn-secondary btn-danger" id="btn-cerrar-consulta">CERRAR</button>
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
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/reniec/bandejas/mostrar-requerimientos.js') }}"></script>
    <script src="{{ asset('assets/plugins/custom/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/custom/datatables/dataTables.responsive.min.js') }}"></script>

    <script src="{{ asset('assets/plugins/custom/sweetalert2/sweetalert2.min.js') }}"></script>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

