@extends('layouts.app')

@push('styles_custom')

    <!--begin::Page Custom Styles(used by this page)-->
    <link href="{{ asset('assets/css/pages/wizard/wizard-1.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Page Custom Styles-->

@endpush




@section('contenido')


    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
            <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
                <!--begin::Info-->
                <div class="d-flex align-items-center flex-wrap mr-1">
                    <div class="d-flex align-items-baseline flex-wrap mr-5">
                        <h5 class="text-dark font-weight-bold my-1 mr-5">REGISTRO DE REQUERIMIENTOS</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container">
                <div class="card card-custom">
                    <div class="card-body p-0">
                        <!--begin::Wizard-->
                        <div class="wizard wizard-1" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
                            <!--begin::Wizard Nav-->
                            <div class="wizard-nav border-bottom">
                                <div class="wizard-steps p-8 p-lg-10">



                                    <!--begin::Wizard Step 5 Nav-->
                                    <div class="wizard-step" data-wizard-type="step">
                                        <div class="wizard-label">
                                            <i class="wizard-icon flaticon-network"></i>
                                            <h3 class="wizard-title">3. Asociar Usuarios</h3>
                                        </div>
                                        <span class="svg-icon svg-icon-xl wizard-arrow last">
															<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Arrow-right.svg-->
															<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																	<polygon points="0 0 24 0 24 24 0 24" />
																	<rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1" />
																	<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
																</g>
															</svg>
                                            <!--end::Svg Icon-->
														</span>
                                    </div>
                                    <!--end::Wizard Step 5 Nav-->
                                </div>
                            </div>
                            <!--end::Wizard Nav-->
                            <!--begin::Wizard Body-->
                            <div class="row justify-content-center my-10 px-8 my-lg-15 px-lg-10">
                                <div class="col-xl-12 col-xxl-7">
                                    <!--begin::Wizard Form-->
                                    <form class="form" id="kt_form" name="tablausuarios" >
                                        @csrf

                                        <input  type="hidden" name="id" id="id" value="{{request('idpedido')}}">

                                        <div class="pb-5" data-wizard-type="step-content">
                                            <h2 class="mb-10 font-weight-bold text-dark text-lg-center">USUARIOS FAVORABLES - Pedido Nro. {{request('id')}}</h2>


                                        </div>
                                        <div class="mb-15">
                                            <div class="form-group row">

                                                <div class="card-body">
                                                    <table class="table" >
                                                        <thead>
                                                        <tr>
                                                            <th>N° REQUERIMIENTO</th>
                                                            <th>GRADO</th>
                                                            <th>NOMBRE Y APELLIDO</th>


                                                        </tr>
                                                        </thead>
                                                        <tbody>

                                                        @forelse($usuarios as $usuario)
                                                            @foreach($usuario as $usu)

                                                                <td>{{$usu->id_req}}</td>
                                                                <td>{{$usu->grado}}</td>
                                                                <td>{{$usu->nombres}}</td>                                                                s</tr>

                                                            @endforeach
                                                        @empty
                                                        @endforelse

                                                        </tbody>




                                                    </table>
                                                </div>
                                            </div>

                                        </div>

                                    </form>
                                    <div class="col-xl-12 text-lg-center">
                                        <a href="{{route('bandeja-pedido-informacion')}}" type="button" class="btn btn-success font-weight-bolder text-uppercase px-9 py-4"  >FINALIZAR REGISTRO</a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!--end::Content-->
    <!-- MODALES PRA BUSCAR A UN EFECTIVO -->
    <div class="modal fade" id="buscarEfectivo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Asociar Efectivo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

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

@endsection

@push('scripts_custom')

    <script>

        const uri = "{{url("")}}";
    </script>


    <!--begin::Page Scripts(used by this page)-->
    <script src="{{ asset('assets/js/pages/custom/wizard/wizard-1.js') }}"></script>
    <script src="{{ asset('assets/js/reniec/requerimientos/crear-requerimientos.js') }}"></script>
    <script src="{{ asset('assets/js/reniec/requerimientos/agregar-usuarios.js') }}"></script>
    <script src="{{ asset('assets/js/pages/crud/file-upload/dropzonejs.js') }}"></script>

@endpush
