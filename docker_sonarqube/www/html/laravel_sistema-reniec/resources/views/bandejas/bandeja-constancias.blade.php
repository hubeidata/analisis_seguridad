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
                        <h5 class="text-dark font-weight-bold my-1 mr-5">BANDEJA DE CONSTANCIAS EMITIDAS</h5>

                    </div>
                    <!--end::Page Heading-->
                </div>

            </div>
        </div>
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container">
                <div class="card card-custom">
                    <div class="card-body p-0">
                        <div class="card card-custom gutter-b">
                            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                                <div class="card-title">
                                    <h3 class="card-label">BANDEJA DE CONSTANCIAS
                                        <span class="d-block text-muted pt-2 font-size-sm">Constancias Emitidas</span></h3>
                                </div>

                            </div>
                            <div class="card-body">
                                <!--begin: Datatable-->
                                <table class="table " id="datatable_constancia">
                                    <thead>
                                    <tr>

                                        <th>Nro</th>
                                        <th>Detalles</th>
                                        <th>Año</th>
                                        <th>Fecha</th>
                                        <th>Usuario Registra</th>
                                        <th>Fecha Registro</th>
                                        <th>acciones</th>
                                    </tr>
                                    </thead>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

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
                                <h3 class="card-label">DETALLES :   </h3>
                            </div>

                        </div>

                        <div class="card-body">
                            <h3 class="font-size-lg text-dark font-weight-bold mb-6">1. LUGAR:</h3>
                            <div class="mb-15">
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Nro :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="nro"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Año :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left"  id="year"></strong>
                                </div>

                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Fecha :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="fecha"></strong>
                                </div>

                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Usuario Registra :
                                    </p>
                                    <strong class="col-lg-9 col-form-label text-left" id="usereg"></strong>
                                </div>
                                <div class="form-group row">
                                    <p class="col-lg-3 col-form-label text-right" >
                                        Archivo Constancias :
                                    </p>
                                    <a class="col-lg-9 col-form-label text-left" id="file_constancias"> VER CONSTANCIA</a>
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

    <!-- Modal para ver oficio-->
    <div class="modal fade bs-example-modal-xl" id="modalveroficio" tabindex="-1" role="dialog"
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
                                <h3 class="card-label">OFICIOS VINCULADOS :   </h3>
                            </div>

                        </div>

                        <div class="card-body">
                            <table class="table " id="datatable_constancia">
                                <thead>
                                <tr>

                                    <th id="nro">Nro</th>
                                    <th id="fecha">Fecha</th>
                                    <th id="oficio">Oficio</th>
                                    <th id="file_oficio" >Ver</th>


                                </tr>
                                </thead>

                            </table>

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


@endsection

@push('scripts_custom')
    <script>
               const uri = "{{url("")}}";
    </script>
    <!--begin::Page Vendors(used by this page)-->
    <script  src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script  src= "{{ asset('assets/js/reniec/bandejas/mostrar-constancia.js') }}"></script>
    <script  src="{{ asset('assets/plugins/custom/datatables/jquery.dataTables.min.js') }}"></script>
    <script  src="{{ asset('assets/plugins/custom/datatables/dataTables.responsive.min.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script  src= "{{ asset('assets/plugins/custom/sweetalert2/sweetalert2.min.js') }}"></script>

@endpush

