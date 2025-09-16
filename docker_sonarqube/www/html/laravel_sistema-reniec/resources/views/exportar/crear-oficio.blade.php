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
                                            <i class="wizard-icon flaticon-list"></i>
                                            <h3 class="wizard-title">1. Crear Oficio</h3>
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
														</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center my-10 px-8 my-lg-15 px-lg-10">
                                <div class="col-xl-12 col-xxl-7">
                                    <!--begin::Wizard Form-->
                                    <form class="form" id="kt_form" action="{{ route('store-requerimientos') }} " method="POST" enctype="multipart/form-data">
                                        @csrf



                                        <div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
                                            <h2 class="mb-10 font-weight-bold text-dark text-lg-center">EXPORTAR OFICIO</h2>
                                            <div class="row">

                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label>Fecha del documento:</label>
                                                        <input value="{{old('fechadocinforme')}}" type="text" class="form-control form-control-solid form-control-lg" name="fechadocinforme" id="fechadocinforme" placeholder="05 de marzo del 2022" />

                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label>Nro del oficio:</label>
                                                        <input value="{{old('nrooficio')}}" type="text" class="form-control form-control-solid form-control-lg" name="nrooficio" id="nrooficio" placeholder="335-2022" required/>

                                                    </div>
                                                </div>

                                            </div>
                                            <div class="row">

                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label>Referencia del Pedido:</label>
                                                        <input value="{{old('referenciapedido')}}" type="text" class="form-control form-control-solid form-control-lg" name="referenciapedido" id="referenciapedido" placeholder="009-2022" />

                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label>Nro de Informe:</label>
                                                        <input value="{{old('nroinforme')}}" type="text" class="form-control form-control-solid form-control-lg" name="nroinforme" placeholder="451-2022" required/>

                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                        <div class="form-group">
                                                <label>Motivo : </label>
                                                <input value="{{old('motivo')}}" type="text" class="form-control form-control-solid form-control-lg" name="motivo" placeholder="Solicitando cancelación de claves" required/>
                                            </div>

                                        <div class="col-xl-12 text-lg-center">
                                             <button  type="submit" class="btn btn-success font-weight-bolder text-uppercase px-9 py-4"  >GENERAR</button>
                                        </div>
                                         </form>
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


@endsection

@push('scripts_custom')


    <!--begin::Page Scripts(used by this page)-->
    <script src="{{ asset('assets/js/pages/custom/wizard/wizard-1.js') }}"></script>
    <script src="{{ asset('assets/js/reniec/requerimientos/crear-requerimientos.js') }}"></script>
    <script src="{{ asset('assets/js/reniec/requerimientos/agregar-usuarios.js') }}"></script>
    <script src="{{ asset('assets/js/pages/crud/file-upload/dropzonejs.js') }}"></script>
@endpush
