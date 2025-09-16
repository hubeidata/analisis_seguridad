@extends('layouts.app')

@push('styles_custom')

    <link href="{{ asset('assets/css/pages/wizard/wizard-3.css') }}" rel="stylesheet" type="text/css" />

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
                        <h5 class="text-dark font-weight-bold my-1 mr-5">REGISTRO DE PEDIDO DE INFORMACION (DIRTIC)</h5>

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
                        <!--begin: Wizard-->
                        <div class="wizard wizard-3" id="kt_wizard_v3" data-wizard-state="step-first" data-wizard-clickable="true">
                            <!--begin: Wizard Nav-->
                            <div class="wizard-nav">
                                <div class="wizard-steps px-8 py-8 px-lg-15 py-lg-3">
                                    <!--begin::Wizard Step 1 Nav-->
                                    <div class="wizard-step" data-wizard-type="step" data-wizard-state="current">
                                        <div class="wizard-label">
                                            <h3 class="wizard-title">
                                                <span>1.</span>INFORMACION</h3>
                                            <div class="wizard-bar"></div>
                                        </div>
                                    </div>
                                    <!--end::Wizard Step 1 Nav-->
                                    <!--begin::Wizard Step 2 Nav-->
                                    <div class="wizard-step" data-wizard-type="step">
                                        <div class="wizard-label">
                                            <h3 class="wizard-title">
                                                <span>2.</span>Detalles</h3>
                                            <div class="wizard-bar"></div>
                                        </div>
                                    </div>
                                    <!--end::Wizard Step 2 Nav-->

                                    <!--begin::Wizard Step 4 Nav-->
                                    <div class="wizard-step" data-wizard-type="step">
                                        <div class="wizard-label">
                                            <h3 class="wizard-title">
                                                <span>3.</span>Requerimientos</h3>
                                            <div class="wizard-bar"></div>
                                        </div>
                                    </div>

                                    <!--end::Wizard Step 4 Nav-->
                                </div>
                            </div>
                            <!--end: Wizard Nav-->
                            <!--begin: Wizard Body-->
                            <div class="row justify-content-center py-10 px-8 py-lg-12 px-lg-10">
                                <div class="col-xl-12 col-xxl-7">
                                    <!--begin: Wizard Form-->
                                    <form class="form" id="kt_form" action="{{ route('store-pedido-informacion') }}"  method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
                                            <h4 class="mb-10 font-weight-bold text-dark">PEDIDO DE INFORMACION</h4>
                                            <div class="form-group">
                                                <label>NRO : *</label>
                                                <input type="text" class="form-control"  id="nro"  name="nro" placeholder="N° 001-2020" required/>
                                                 </div>
                                            <div class="form-group">
                                                <label>AÑO : </label>
                                                <input type="number" class="form-control" name="year" id="year" placeholder="2020" required />
                                                <span class="form-text text-muted">Please enter your Address.</span>
                                            </div>
                                            <div class="form-group">
                                                <label>FECHA : *</label>
                                                <input type="date" class="form-control" id="fecha" name="fecha" required/>
                                              </div>
                                        </div>
                                        <div class="pb-5" data-wizard-type="step-content">
                                            <h4 class="mb-10 font-weight-bold text-dark">INFORMACION COMPLEMENTARIA</h4>
                                            <div class="row">
                                                <div class="col-xl-9">
                                                    <div class="form-group">
                                                        <label>N° Hoja de Tramite :*</label>
                                                        <input type="text" class="form-control" id="nro_ht" name="nro_ht" placeholder="202209673" required/>
                                                         </div>
                                                </div>

                                                <div class="col-xl-3">
                                                    <div class="form-group">
                                                        <label>Fecha :*</label>
                                                        <input type="date" class="form-control" id="fecha_ht"  name="fecha_ht"required/>
                                                         </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <div class="form-group">
                                                        <label>N° Oficio :*</label>
                                                        <input type="text" class="form-control" id="nro_oficio" name="nro_oficio" placeholder="OFICIO N° 001-2020 / DRIN PNP ..." required/>
                                                        </div>
                                                </div>

                                            </div>

                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <div class="form-group">
                                                        <label>N° Informe :*</label>
                                                        <input type="text" class="form-control" id="nro_informe" name="nro_informe" placeholder="INFORME N° 001..." />

                                                    </div>
                                                </div>

                                            </div>
                                            <div class="form-group row">
                                                <div class="form-group">

                                                    <div class="col-xl-12">
                                                        <label >Subir Arhivos Completos:*</label>
                                                        <input type="file" name="file_pedido_completo" id="file_pedido_completo">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="pb-5" data-wizard-type="step-content">
                                            <h4 class="mb-10 font-weight-bold text-dark">Asocie Requerimientos</h4>
                                            <div class="form-group">
                                                <label>Seleccione los requerimientos del Pedido de Informacion</label>

                                                <div class="card-body">
                                                    <!--begin: Datatable-->
                                                    <div class="form-group row">
                                                        <div class="col-xl-12">



                                                            <select class="form-control selectpicker"  data-live-search="true" multiple="multiplerequerimiento" id="multiplerequerimiento[]" name="multiplerequerimiento[]" required >
                                                                @foreach($listarequerimientos as $lista)
                                                                    <option value="{{$lista->id}}">{{$lista ->ref_doc_nro}}</option>

                                                                @endforeach
                                                            </select>


                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <!--end: Wizard Step 4-->
                                        <!--begin: Wizard Actions-->
                                        <div class="d-flex justify-content-between border-top mt-5 pt-10">
                                            <div class="mr-2">
                                                <button type="button" class="btn btn-light-primary font-weight-bolder text-uppercase px-9 py-4" data-wizard-type="action-prev">Regresar</button>
                                            </div>
                                            <div>
                                                <button type="submit" class="btn btn-success font-weight-bolder text-uppercase px-9 py-4" data-wizard-type="action-submit">Siguiente</button>
                                                <button type="button" class="btn btn-primary font-weight-bolder text-uppercase px-9 py-4" data-wizard-type="action-next">Siguiente</button>
                                            </div>
                                        </div>
                                        <!--end: Wizard Actions-->
                                    </form>
                                    <!--end: Wizard Form-->
                                </div>
                            </div>
                            <!--end: Wizard Body-->
                        </div>
                        <!--end: Wizard-->
                    </div>
                </div>
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!--end::Content-->

@endsection



@push('scripts_custom')

    <script>

        const uri = "{{url("")}}";
    </script>

    <script src="{{ asset('assets/js/pages/custom/wizard/wizard-3.js') }}"></script>

    <script src="{{ asset("assets/js/pages/crud/forms/widgets/bootstrap-select.js") }}"></script>

@endpush
