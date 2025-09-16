@extends('layouts.app')
@push('styles_custom')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2-bootstrap-theme/select2-bootstrap.min.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.7.1/sweetalert2.css"
          integrity="sha512-JzSVRb7c802/njMbV97pjo1wuJAE/6v9CvthGTDxiaZij/TFpPQmQPTcdXyUVucsvLtJBT6YwRb5LhVxX3pQHQ=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>

@endpush

@section('contenido')
    <div class="content-wrapper">


        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title text-center">REGISTRO DE ATENCION AL USUARIO</h1>

                        <form id="formularioRegistro" class="form-sample" method="POST"
                              action="{{ route('users.store') }}"
                              action enctype="multipart/form-data">
                            @csrf
                            <p class="card-description">Por favor, tome un momento para registrar la Informacion
                                Personal.
                                <br>
                                Los campos marcados con (*) son obligatorios.
                                <br>
                                El campo marcado con (**) es obligatorio. OCURRENCIA: QUEJAS , SERVICIOS NO
                                CORRECTOS , RECLAMOS | REQUERIMIENTOS: SOLICITUDES , CREACIONES , ETC.</span>

                            </p>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Medio (*): </label>
                                        <div class="col-sm-9">
                                            <select class="form-control" name="medioformulario" id="medioformulario"
                                                    style="color:white" required>
                                                <option value="">Seleccione...</option>

                                                @foreach ($mostrarMedio as $medio)
                                                    <option value="{{ $medio->idtipo_medios }}">
                                                        {{ $medio->medios }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">N° Telefono: </label>
                                        <div class="col-sm-9">
                                            <input type="number" name="telefonoformulario" placeholder="Opcional.."
                                                   id="telefonoformulario" style="color:white" class="form-control"/>
                                        </div>

                                    </div>
                                    <div class="form-group row">
                                        <input type="hidden" id="cipsolicitanteformulario"
                                               name="cipsolicitanteformulario"
                                               class="form-control" readonly required>

                                    </div>


                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Solicitante (*): </label>
                                        <div class="input-group col-sm-9">
                                            <input type="text" id="solicitanteformulario" name="solicitanteformulario"
                                                   class="form-control" placeholder="Busque al solicitante"
                                                   style="color:black"
                                                   aria-describedby="basic-addon2" readonly required>

                                            <div class="input-group-append">
                                                <button class="btn btn-sm btn-primary btn-buscar_cip"
                                                        type="button">Buscar
                                                </button>
                                            </div>

                                        </div>

                                    </div>
                                    <div class="form-group row">

                                        <div class="col-sm-9">
                                            <input type="hidden" id="codunidadformulario" name="codunidadformulario"
                                                   class="form-control" readonly required/>

                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Unidad (*): </label>
                                        <div class="col-sm-9">

                                            <input type="text" id="unidadformulario" name="unidadformulario"
                                                   style="color:black" class="form-control" readonly required/>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Sistema: </label>
                                        <div class="col-sm-9">
                                            <select class="form-control" name="sistemaformulario" id="sistemaformulario"
                                                    style="color:white">
                                                <option value="">Seleccione...</option>

                                                @foreach ($mostrarSistemas as $sistemas)
                                                    <option value="{{ $sistemas->idaplicativos }}">
                                                        {{ $sistemas->descripcion }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">

                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Motivo de llamada (**):</label>
                                        <div class="col-sm-9">

                                            <select class="form-control" name="motivoformulario"
                                                    style=" color:white" id="motivoformulario" required>
                                                <option value="">Seleccione...</option>

                                                @foreach ($mostrarMotivo as $motivo)
                                                    <option value="{{ $motivo->idmotivo_llamada }}">
                                                        {{ $motivo->descripcion }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>

                                    </div>


                                    <div class="form-group row" id="caja_requerimientos">
                                        <label class="col-sm-3 col-form-label">Solicitud (*): </label>
                                        <div class="col-sm-9">

                                            <select class="form-control" name="requerimientoformulario" required
                                                    style="text-color : black" id="requerimientoformulario">
                                                <option value="">Seleccione...</option>

                                                @foreach ($mostrarRequerimiento as $requerimiento)
                                                    <option value="{{ $requerimiento->idrequerimientos }}">
                                                        {{ $requerimiento->descripcion }}
                                                    </option>
                                                @endforeach
                                            </select>


                                        </div>
                                    </div>


                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Detalle / Observacion: </label>
                                        <div class="col-sm-9">
                                            <textarea class="form-control" placeholder="Opcional.."
                                                      name="detalleformulario" style="color:white"
                                                      id="detalleformulario" rows="4"></textarea>

                                        </div>


                                    </div>

                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <button type="submit" name="registrarformulario" id="registrarformulario"
                                            class="btn btn-primary mr-2">REGISTRAR OCURRENCIA
                                    </button>

                                </div>

                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>


        <!--- modal para abrir el buscador de nuemero de cip  -->

        <div class="modal fade " id="modal_buscar_cip" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content text-center">
                    <div class="modal-header ">
                        <h5 class="modal-title text-center" id="exampleModalLongTitle">BUSCAR EFECTIVO PNP</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">


                        <form id="form-cip-usuario">


                            <div id="modal-busqueda-vista">
                                <div class="row">
                                    <div class="col-12">
                                        <img class="img-s" src="{{ asset('imagenes/pnp.png') }}" width="200"
                                             height="250"/>
                                    </div>
                                    <div class="col-12">
                                        <label class="col-sm-3 col-form-label">BUSCAR: </label>
                                        <input type="number" id="mandarCIP" style="color:white" name="mandarCIP"
                                               class="form-control "/>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button type="button" class="btn btn-primary btn-mandar-cip mt-2">BUSCAR
                                        </button>
                                    </div>
                                </div>
                            </div>


                            <div id="resultado-busqueda">
                                <div class="row">
                                    <div class="col-6">
                                        <img class="img-s" src="{{ asset('imagenes/pnp.png') }}" width="200"
                                             height="250"/>
                                    </div>
                                    <div class="col-6">
                                        <label class="col-12 col-form-label">INFORMACION DE LA PI3: </label>
                                        <label class="col-12 col-form-label">PERFIL: </label>
                                        <div class="form-group row">


                                            <input id="nivelpi3vista" name="nivelpi3vista" type="button"
                                                   class="btn col-11 btn-light">
                                        </div>
                                        <label class="col-12 col-form-label">ESTADO: </label>
                                        <div class="form-group row">

                                            <input id="estadopi3vista" name="estadopi3vista" type="button"
                                                   class="btn col-11 btn-light">
                                        </div>
                                        <label class="col-12 col-form-label">ESTADO MOVIL: </label>
                                        <div class="form-group row">


                                            <input id="estadomovilpi3vista" name="estadomovilpi3vista" type="button"
                                                   class="btn col-11 btn-light">
                                        </div>
{{--                                        <label class="col-12 col-form-label">ESTADO A SISTEMAS: </label>--}}
{{--                                        <div class="form-group row">--}}
{{--                                            <label class="col-4 col-form-label">SAGA: </label>--}}
{{--                                            <input type="button" class="btn col-8 btn-light" id="accesosagavista"--}}
{{--                                                   name="accesosagavista">--}}
{{--                                        </div>--}}
{{--                                        <div class="form-group row">--}}
{{--                                            <label class="col-4 col-form-label">SERPOL: </label>--}}
{{--                                            <input type="button" name="accesoserpolvista" id="accesoserpolvista"--}}
{{--                                                   class="btn col-8 btn-light">--}}
{{--                                        </div>--}}

                                    </div>
                                    <div class="col-12">
                                        <div class="form-grup">
                                            <label for="">Unidad:</label>
                                            <input name="unidadsolicita" type="text" class="form-control"
                                                   id="unidadsolicita">
                                            <input name="codunidadsolicita" type="hidden" class="form-control"
                                                   id="codunidadsolicita">
                                        </div>
                                        <div class="form-grup">
                                            <label for="">Nombres Completos:</label>
                                            <input name="nomsolicitavista" type="text" class="form-control"
                                                   id="nomsolicitavista">
                                        </div>
                                        <div class="form-grup">
                                            <label for="">Numero de Cip:</label>
                                            <input name="cipsolicita" type="number" class="form-control"
                                                   id="cipsolicitavista">
                                        </div>
                                        <div class="form-grup">
                                            <label for="">Nro. DNI:</label>
                                            <input name="dnisolicita" type="number" class="form-control"
                                                   id="dnisolicitavista">
                                        </div>
{{--                                        <div class="form-grup">--}}
{{--                                            <label for="">Fecha. Nacimiento:</label>--}}
{{--                                            <input name="fechanacsolicitavista" type="text" class="form-control"--}}
{{--                                                   id="fechanacsolicitavista">--}}
{{--                                        </div>--}}
{{--                                        <div class="form-grup">--}}
{{--                                            <label for="">Nombre del Padre:</label>--}}
{{--                                            <input name="patsolicitavista" type="text" class="form-control"--}}
{{--                                                   id="patsolicitavista">--}}
{{--                                        </div>--}}
{{--                                        <div class="form-grup">--}}
{{--                                            <label for="">Nombre de la Madre:</label>--}}
{{--                                            <input name="madsolicitavista" type="text" class="form-control"--}}
{{--                                                   id="madsolicitavista">--}}
{{--                                        </div>--}}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button type="button"
                                                class="btn btn-primary btn-mandar-datos-vista mt-2">ACEPTAR
                                        </button>
                                    </div>
                                </div>

                            </div>

                        </form>


                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">CERRAR</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endsection




        @push('scripts_custom')
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.7.1/sweetalert2.min.js"
                    integrity="sha512-vCI1Ba/Ob39YYPiWruLs4uHSA3QzxgHBcJNfFMRMJr832nT/2FBrwmMGQMwlD6Z/rAIIwZFX8vJJWDj7odXMaw=="
                    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

            <script src="{{ asset('assets/js/select2.js') }}"></script>
            <script src="{{ asset('js/registro.js') }}"></script>
            <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
            <script src="{{ asset('assets/vendors/typeahead.js/typeahead.bundle.min.js') }}"></script>
    @endpush
