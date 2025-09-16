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
                                            <h3 class="wizard-title">3. Agregar Usuarios</h3>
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

                                        <input  type="hidden" name="id" id="id" value="{{request('id')}}">

                                        <div class="pb-5" data-wizard-type="step-content">
                                            <h2 class="mb-10 font-weight-bold text-dark text-lg-center">AGREGAR USUARIOS - Requerimiento Nro. {{request('id')}}</h2>
                                            <!--begin::Input-->
                                            <div class="row">
                                                <!--begin::Input-->
                                                <div class="col-xl-12 text-lg-center">
                                                    <button type="button" class="btn btn-primary btn-cip_consultar font-weight-bolder  text-uppercase px-9 py-4">BUSCAR EFECTIVO</button>

                                                </div>
                                                <!--end::Input-->
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <!--begin::Input-->
                                                    <div class="form-group">
                                                        <label for="inputEmail4" class="col-form-label text-muted">N° CIP :</label>
                                                        <input type="number" class="form-control " id="nro_cip" name="nro_cip"  readonly/>
                                                    </div>
                                                    <!--end::Input-->
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label for="inputEmail4" class="col-form-label text-muted">Nro. DNI:</label>
                                                        <input type="number" class="form-control" id="nro_dni" name="nro_dni"  readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-5">
                                                    <div class="form-group ">
                                                        <label for="inputEmail4" class="col-form-label text-muted">Grado:</label>
                                                        <input type="text" class="form-control" id="grado" name="grado" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-xl-7">
                                                    <!--begin::Input-->
                                                    <div class="form-group">
                                                        <label for="inputAddress" class="col-form-label text-muted">Nombres:</label>
                                                        <input type="text" class="form-control" id="nombres" name="nombres" readonly    >
                                                    </div>
                                                    <!--end::Input-->
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-12">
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
                                            <div class="form-group">
                                                <label for="inputAddress" class="col-form-label  form-control-solid text-muted">cod MASPOL PNP:</label>
                                                <input type="hidden" class="form-control" id="cod_unidad_pnp" name="cod_unidad_pnp" readonly    >
                                            </div>
                                            <div class="form-group" >
                                                <label>Unidad 1 :</label>
                                                <select id="unidad1"   name="unidad1" class="form-control form-control-solid form-control-lg" readonly >
                                                    <option value="">SELECCIONE</option>
                                                    @foreach($unidad1 as $uni1)
                                                        <option value="{{$uni1->coduni}}">{{$uni1 ->unidad}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group" id="uni2" style="display:none">
                                                <label>Unidad 2 :</label>
                                                <select name="unidad2" id="unidad2"  class="form-control form-control-solid form-control-lg">
                                                    <option value="">SELECCIONE</option>

                                                </select>
                                            </div>
                                            <div class="form-group" id="uni3" style="display:none">
                                                <label>Unidad 3 :</label>
                                                <select name="unidad3"  id="unidad3"  class="form-control form-control-solid form-control-lg">
                                                    <option value="">SELECCIONE</option>
                                                </select>
                                            </div>
                                            <div class="form-group" id="uni4" style="display:none">
                                                <label>Unidad 4 :</label>
                                                <select name="unidad4"  id="unidad4"  class="form-control form-control-solid form-control-lg">
                                                    <option value="">SELECCIONE</option>
                                                </select>
                                            </div>
                                            <div class="form-group" id="uni5" style="display:none">
                                                <label>Unidad 5 :</label>
                                                <select name="unidad5"  id="unidad5"  class="form-control form-control-solid form-control-lg">
                                                    <option value="">SELECCIONE</option>
                                                </select>
                                            </div>
                                            <div class="form-group" id="uni6" style="display:none">
                                                <label>Unidad 6 :</label>
                                                <select name="unidad6"  id="unidad6"  class="form-control form-control-solid form-control-lg">
                                                    <option value="">SELECCIONE</option>
                                                </select>
                                            </div>
                                            <div class="form-group " id="uni7" style="display:none">
                                                <label>Unidad 7 :</label>
                                                <select name="unidad7"  id="unidad7"  class="form-control form-control-solid form-control-lg">
                                                    <option value="">SELECCIONE</option>
                                                </select>
                                            </div>
                                            <div class="form-group" id="uni8" style="display:none">
                                                <label>Unidad 8 :</label>
                                                <select name="unidad8"  id="unidad8"  class="form-control form-control-solid form-control-lg">
                                                    <option value="">SELECCIONE</option>
                                                </select>
                                            </div>
                                            <div class="form-group" id="uni9" style="display:none">
                                                <label>Unidad 9 :</label>
                                                <select name="unidad9"  id="unidad9"  class="form-control form-control-solid form-control-lg">
                                                    <option value="">SELECCIONE</option>
                                                </select>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <!--begin::Input-->
                                                    <div class="form-group">
                                                        <label>Nombre del jefe de la Unidad :</label>
                                                        <input type="text" class="form-control form-control-solid form-control-lg" id="nombrejefe" name="nombrejefe" placeholder="CRNL. PNP ....." />

                                                    </div>
                                                    <!--end::Input-->
                                                </div>

                                            </div>


                                            <div class="row">

                                                <div class="col-xl-6">
                                                    <!--begin::Input-->
                                                    <div class="form-group">
                                                        <label>Teléfono del Jefe Unidad :</label>
                                                        <input type="number" class="form-control form-control-solid form-control-lg"  id="telfonojefeunidad"  name="telfonojefeunidad" placeholder="01 557846"  />
                                                    </div>
                                                    <!--end::Input-->
                                                </div>
                                                <div class="col-xl-6">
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
                                                        <label>Teléfono Personal :</label>
                                                        <input type="number" class="form-control form-control-solid form-control-lg" id="telefonopersonal" name="telefonopersonal" placeholder="987654321" />

                                                    </div>
                                                    <!--end::Input-->
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <!--begin::Input-->
                                                    <div class="form-group">
                                                        <label>Correo Personal :</label>
                                                        <input type="email" class="form-control form-control-solid form-control-lg"  id="correopersonal" name="correopersonal" placeholder="correo@gmail.com" required />

                                                    </div>
                                                    <!--end::Input-->
                                                </div>
                                                <div class="col-xl-6">
                                                    <!--begin::Input-->
                                                    <div class="form-group">
                                                        <label>Correo Institucional :</label>
                                                        <input type="email" class="form-control form-control-solid form-control-lg" id="correoinstitucional"  name="correoinstitucional" placeholder="correo@policia.gob.pe" required />

                                                    </div>
                                                    <!--end::Input-->
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>Motivo :</label>
                                                <select name="motivo" id="motivo" class="form-control form-control-solid form-control-lg">
                                                    @foreach($motivo as $moti)
                                                        <option value="{{$moti->id}}">{{$moti ->descripcion}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="row">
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
                                                <div class="col-xl-6">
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
                                                     <div class="col-xl-12 text-lg-center">
                                                        <button type="button" class="btn btn-guardar_efectivo btn-success font-weight-bolder text-uppercase px-9 py-4" id="guardar_usuarios">GUARDAR EFECTIVO</button>
                                                    </div>

                                            </div>

                                        </div>
                                        <h3 class="font-size-lg text-dark font-weight-bold mb-6">USUARIOS REGISTRADOS:</h3>
                                        <div class="mb-15">
                                            <div class="form-group row">

                                                <div class="card-body">
                                                    <table class="table" >
                                                        <thead>
                                                        <tr>
                                                            <th>N°</th>
                                                            <th>CIP</th>
                                                            <th>GRADO</th>
                                                            <th>NOMBRE Y APELLIDO</th>
                                                            <th>UNIDAD</th>
                                                            <th>TELF. PERSONAL</th>
                                                            <th>CORREO</th>
                                                            <th>ACCIONES</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php
                                                        $contador = 1;
                                                        ?>
                                                        @foreach($usuarios as $usuario)



                                                             <tr>
                                                                 <td> {{$contador}}</td>
                                                                 <td>{{$usuario->cip}}</td>
                                                                 <td>{{$usuario->grado}}</td>
                                                                 <td>{{$usuario->nombres.' '.$usuario->apellidos}}</td>
                                                                 <td>{{$usuario->unidad}}</td>
                                                                 <td>{{$usuario->telf_personal}}</td>
                                                                 <td>{{$usuario->email_institucional}}</td>
                                                                 <td><a href="{{route('eliminar-usuarios-table',['id'=>$usuario->id])}}" class="btn   btn-danger">Eliminar</a>
                                                                 </td>

                                                             </tr>
                                                             <?php
                                                             $contador++;
                                                             ?>

                                                        @endforeach

                                                        </tbody>


                                                    </table>
                                                </div>
                                            </div>

                                        </div>

                                    </form>
                                    <div class="col-xl-12 text-lg-center">
                                        <a href="{{route('bandeja-requerimientos')}}" type="button" class="btn btn-success font-weight-bolder text-uppercase px-9 py-4"  >FINALIZAR REGISTRO</a>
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
