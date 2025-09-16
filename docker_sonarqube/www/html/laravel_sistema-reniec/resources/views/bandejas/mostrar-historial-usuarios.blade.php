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
                        <h5 class="text-dark font-weight-bold my-1 mr-5">HISTORIAL DE USUARIOS </h5>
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
                    <h2>HISTORIAL DE SOLICITUDES</h2>
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <table class="table" id="historial_usuarios">
                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>FECHA</th>
                                    <th>MOTIVO</th>
                                    <th>N° ACTA</th>
                                    {{--                                <th>HOJA DE TRAMITE</th> --}}
                                    <th>OFICIO</th>
                                    {{--                                <th>INFORME</th> --}}
                                    <th>VER</th>

                                </tr>
                            </thead>
                            <?php
                            $contador = 1;
                            ?>

                            @foreach ($reque as $requerimiento)
                                <tr>
                                    <td> {{ $contador }}</td>
                                    <td>{{ $requerimiento->created_at }}</td>
                                    <td>{{ $requerimiento->tipo }}</td>
                                    <td>{{ $requerimiento->nro_acta }}
                                        {{--                                    <td>{{$requerimiento->ht}}</td> --}}
                                    <td>{{ $requerimiento->oficio }}</td>
                                        {{--                                    <td>{{$requerimiento->informes}}</td> --}}


                                    <td>
                                        <div class="btn-group" role="group">
                                            <button id="btnGroupDrop1" type="button"
                                                class="btn btn-primary font-weight-bold dropdown-toggle"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                VER PDF'S
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                                {{--                                                <a class="dropdown-item" href="{{url("pdf_ht")}}/{{$requerimiento->ht_pdf}}">ver HT</a> --}}
                                                <a class="dropdown-item"
                                                    href="{{ url('pdf_oficio') }}/{{ $requerimiento->ht_oficio }}">ver
                                                    Oficio</a>
                                                <a class="dropdown-item"
                                                    href="{{ url('actas') }}/{{ $requerimiento->path_doc_file }}">ver
                                                    Acta</a>
                                                {{--                                                <a class="dropdown-item" href="{{url("pdf_informe")}}/{{$requerimiento->ht_informe}}">ver Informe</a> --}}
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <?php
                                $contador++;
                                ?>
                            @endforeach

                        </table>
                    </div>
                </div>

                <div class="card card-custom gutter-b">
                    <h2>HISTORICOS RENIEC</h2>

                    <div class="d-flex flex-column-fluid">
                        <!--begin::Container-->
                        <div class="container">
                            @if (count($reniecveintidos) > 0)
                                <h5>Base de datos de RENIEC2022</h5>
                                <div class="card-body">
                                    <!--begin: Datatable-->
                                    <table class="table" id="historial_usuarios">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>FECHA</th>
                                                <th>MOTIVO</th>
                                                <th>OFICIO</th>
                                                <th>N° ACTA</th>
                                                <th>N° PEDIDO</th>
                                                <th>VER</th>

                                            </tr>
                                        </thead>
                                        @foreach ($reniecveintidos as $reniec2022)
                                            <tr>
                                                <td> {{ $reniec2022->id }}</td>
                                                <td>{{ $reniec2022->fecha_creacion }}</td>
                                                <td>{{ $reniec2022->acceso_menores }}</td>
                                                <td>{{ $reniec2022->doc_1 }}</td>
                                                <td>{{ $reniec2022->f_entrega_acta }}</td>
                                                <td>{{ $reniec2022->pedidos }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button data-id="{{ $reniec2022->id }}"
                                                            id="btn-detalle-reniec-veinteveintidos" type="button"
                                                            class="btn btn-primary font-weight-bold dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            DETALLES
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </table>
                                    <!-- modal rneiec 2022-->
                                    <div class="modal fade bd-example-modal-lg" id="modal-reniec-veinteveintidos"
                                        tabindex="-1" role="dialog" aria-labelledby="modal-reniec-veinteveintiuno"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">

                                                <div class="modal-body">
                                                    <div class="row justify-content-center py-2 px-2 py-lg-12 px-lg-10">
                                                        <div class="col-xl-12 col-xxl-7">
                                                            <!--begin: Wizard Form-->

                                                            <div class="form-group" id="numerodivreniectidos">
                                                                <label>numero : </label>
                                                                <input type="text" class="form-control"
                                                                    name="numeroreniecveinteveintidos"
                                                                    id="numeroreniecveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="estado_fichadivreniecveinteveintidos">
                                                                <label>estado_ficha : </label>
                                                                <input type="text" disabled class="form-control"
                                                                    id="estado_fichareniecveinteveintidos"
                                                                    name="estado_fichareniecveinteveintidos" />
                                                            </div>

                                                            <div class="form-group" id="habdivreniecveinteveintidos">
                                                                <label>hab :</label>
                                                                <input type="text" class="form-control"
                                                                    id="habreniecveinteveintidos"
                                                                    name="habreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="lima_provinciadivreniecveinteveintidos">
                                                                <label>lima_provincia : </label>
                                                                <input type="text" class="form-control"
                                                                    name="lima_provinciareniecveinteveintidos"
                                                                    id="lima_provinciareniecveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group" id="c_adivreniecveinteveintidos">
                                                                <label>c_a : </label>
                                                                <input type="text" class="form-control"
                                                                    id="c_areniecveinteveintidos"
                                                                    name="c_reniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="n_divreniecveinteveintidos">
                                                                <label>n_acta :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_reniecveinteveintidos"
                                                                    name="n_reniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="f_entrega_actadivreniecveinteveintidos">
                                                                <label>f_entrega_acta : </label>
                                                                <input type="text" class="form-control"
                                                                    name="f_entrega_actareniecveinteveintidos"
                                                                    id="f_entrega_actareniecveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group" id="oficiosdivreniecveinteveintidos">
                                                                <label>oficios : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficiosreniecveinteveintidos"
                                                                    name="oficiosreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="pedidosdivreniecveinteveintidos">
                                                                <label>pedidos : </label>
                                                                <input type="text" class="form-control"
                                                                    id="pedidosreniecveinteveintidos"
                                                                    name="pedidosreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="reseteodivreniecveinteveintidos">
                                                                <label>reseteo :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reseteoreniecveinteveintidos"
                                                                    name="reseteoreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="acceso_menoresdivreniecveinteveintidos">
                                                                <label>acceso_menores : </label>
                                                                <input type="text" class="form-control"
                                                                    name="acceso_menoresreniecveinteveintidos"
                                                                    id="acceso_menoresreniecveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="situaciondivreniecveinteveintidos">
                                                                <label>situacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="situacionreniecveinteveintidos"
                                                                    name="situacionreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="otrosdivreniecveinteveintidos">
                                                                <label>otros : </label>
                                                                <input type="text" class="form-control"
                                                                    id="otrosreniecveinteveintidos"
                                                                    name="otrosreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="cipdivreniecveinteveintidos">
                                                                <label>cip : </label>
                                                                <input type="text" class="form-control"
                                                                    id="cipreniecveinteveintidos"
                                                                    name="cipreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="dnidivreniecveinteveintidos">
                                                                <label>dni :</label>
                                                                <input type="text" class="form-control"
                                                                    id="dnireniecveinteveintidos"
                                                                    name="dnireniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="gradodivreniecveinteveintidos">
                                                                <label>grado : </label>
                                                                <input type="text" class="form-control"
                                                                    name="gradoreniecveinteveintidos"
                                                                    id="gradoreniecveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group" id="ape_nombdivreniecveinteveintidos">
                                                                <label>ape_nomb : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ape_nombreniecveinteveintidos"
                                                                    name="ape_nombreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="ano_creaciondivreniecveinteveintidos">
                                                                <label>ano_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ano_creacionreniecveinteveintidos"
                                                                    name="ano_creacionreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="fecha_creaciondivreniecveinteveintidos">
                                                                <label>fecha_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="fecha_creacionreniecveinteveintidos"
                                                                    name="fecha_creacionreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="macrepoldivreniecveinteveintidos">
                                                                <label>macrepol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="macrepolreniecveinteveintidos"
                                                                    name="macrepolreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="reg_poldivreniecveinteveintidos">
                                                                <label>reg_pol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reg_polreniecveinteveintidos"
                                                                    name="reg_polreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="direcciondivreniecveinteveintidos">
                                                                <label>direccion : </label>
                                                                <input type="text" class="form-control"
                                                                    name="direccionreniecveinteveintidos"
                                                                    id="direccionreniecveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="division_policialdivreniecveinteveintidos">
                                                                <label>division_policial : </label>
                                                                <input type="text" class="form-control"
                                                                    id="division_policialreniecveinteveintidos"
                                                                    name="division_policialreniecveinteveintidos"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="comisariadivreniecveinteveintidos">
                                                                <label>comisaria : </label>
                                                                <input type="text" class="form-control"
                                                                    id="comisariareniecveinteveintidos"
                                                                    name="comisariareniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="unidaddivreniecveinteveintidos">
                                                                <label>unidad : </label>
                                                                <input type="text" class="form-control"
                                                                    id="unidadreniecveinteveintidos"
                                                                    name="unidadreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="departamentodivreniecveinteveintidos">
                                                                <label>departamento : </label>
                                                                <input type="text" class="form-control"
                                                                    id="departamentoreniecveinteveintidos"
                                                                    name="departamentoreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="secciondivreniecveinteveintidos">
                                                                <label>seccion :</label>
                                                                <input type="text" class="form-control"
                                                                    id="seccionreniecveinteveintidos"
                                                                    name="seccionreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="areadivreniecveinteveintidos">
                                                                <label>area : </label>
                                                                <input type="text" class="form-control"
                                                                    name="areareniecveinteveintidos"
                                                                    id="areareniecveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group" id="oficinadivreniecveinteveintidos">
                                                                <label>oficina : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficinareniecveinteveintidos"
                                                                    name="oficinareniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="celulardivreniecveinteveintidos">
                                                                <label>celular : </label>
                                                                <input type="text" class="form-control"
                                                                    id="celularreniecveinteveintidos"
                                                                    name="celularreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="telefonodivreniecveinteveintidos">
                                                                <label>telefono : </label>
                                                                <input type="text" class="form-control"
                                                                    id="telefonoreniecveinteveintidos"
                                                                    name="telefonoreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="n_jefedivreniecveinteveintidos">
                                                                <label>n_jefe :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_jefereniecveinteveintidos"
                                                                    name="n_jefereniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_electronicodivreniecveinteveintidos">
                                                                <label>correo_electronico : </label>
                                                                <input type="text" class="form-control"
                                                                    name="correo_electronicoreniecveinteveintidos"
                                                                    id="correo_electronicoreniecveinteveintidos"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_personaldivreniecveinteveintidos">
                                                                <label>correo_personal : </label>
                                                                <input type="text" class="form-control"
                                                                    id="correo_personalreniecveinteveintidos"
                                                                    name="correo_personalreniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="ndivreniecveinteveintidos">
                                                                <label>n : </label>
                                                                <input type="text" class="form-control"
                                                                    name="nreniecveinteveintidos"
                                                                    id="nreniecveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group" id="doc_1divreniecveinteveintidos">
                                                                <label>doc_1 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_1reniecveinteveintidos"
                                                                    name="doc_1reniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_2divreniecveinteveintidos">
                                                                <label>doc_2 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_2reniecveinteveintidos"
                                                                    name="doc_2reniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_3divreniecveinteveintidos">
                                                                <label>doc_3 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_3reniecveinteveintidos"
                                                                    name="doc_3reniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_4divreniecveinteveintidos">
                                                                <label>doc_4 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_4reniecveinteveintidos"
                                                                    name="doc_4reniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_5divreniecveinteveintidos">
                                                                <label>doc_5 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_5reniecveinteveintidos"
                                                                    name="doc_5reniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_6divreniecveinteveintidos">
                                                                <label>doc_6 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_6reniecveinteveintidos"
                                                                    name="doc_6reniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_7divreniecveinteveintidos">
                                                                <label>doc_7 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_7reniecveinteveintidos"
                                                                    name="doc_7reniecveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_8divreniecveinteveintidos">
                                                                <label>doc_8 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_8reniecveinteveintidos"
                                                                    name="doc_8reniecveinteveintidos" disabled />
                                                            </div>

                                                            <!--end: Wizard Form-->
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger"
                                                        data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                            @else
                                <br>
                                <font color="red">No hay datos en la hoja de excel RENIEC2022</font>
                            @endif
                            @if (count($cancelacionveinteveintidos) > 0)
                                <h5>Cancelacion 2022</h5>
                                <div class="card-body">
                                    <!--begin: Datatable-->
                                    <table class="table" id="historial_usuarios">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>FECHA</th>
                                                <th>MOTIVO</th>
                                                <th>OFICIO</th>
                                                <th>N° ACTA</th>
                                                <th>N° PEDIDO</th>
                                                <th>VER</th>

                                            </tr>
                                        </thead>
                                        @foreach ($cancelacionveinteveintidos as $cancelacion2022)
                                            <tr>
                                                <td> {{ $cancelacion2022->id }}</td>
                                                <td>{{ $cancelacion2022->fecha_creacion }}</td>
                                                <td>{{ $cancelacion2022->acceso_menores }}</td>
                                                <td>{{ $cancelacion2022->doc_1 }}</td>
                                                <td>{{ $cancelacion2022->f_entrega_acta }}</td>
                                                <td>{{ $cancelacion2022->pedidos }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button data-id="{{ $cancelacion2022->id }}"
                                                            id="btn-detalle-cancelacion-veinteveintidos" type="button"
                                                            class="btn btn-primary font-weight-bold dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            DETALLES
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </table>
                                    <!-- modal cancelacion 2022-->
                                    <div class="modal fade bd-example-modal-lg" id="modal-cancelacion-veinteveintidos"
                                        tabindex="-1" role="dialog" aria-labelledby="modal-cancelacion-veinteveintiuno"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">

                                                <div class="modal-body">
                                                    <div class="row justify-content-center py-2 px-2 py-lg-12 px-lg-10">
                                                        <div class="col-xl-12 col-xxl-7">
                                                            <!--begin: Wizard Form-->

                                                            <div class="form-group"
                                                                id="numerodivcancelacionveinteveintidos">
                                                                <label>numero : </label>
                                                                <input type="text" class="form-control"
                                                                    name="numerocancelacionveinteveintidos"
                                                                    id="numerocancelacionveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="estado_fichadivcancelacionveinteveintidos">
                                                                <label>estado_ficha : </label>
                                                                <input type="text" disabled class="form-control"
                                                                    id="estado_fichacancelacionveinteveintidos"
                                                                    name="estado_fichacancelacionveinteveintidos" />
                                                            </div>

                                                            <div class="form-group" id="habdivcancelacionveinteveintidos">
                                                                <label>hab :</label>
                                                                <input type="text" class="form-control"
                                                                    id="habcancelacionveinteveintidos"
                                                                    name="habcancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="lima_provinciadivcancelacionveinteveintidos">
                                                                <label>lima_provincia : </label>
                                                                <input type="text" class="form-control"
                                                                    name="lima_provinciacancelacionveinteveintidos"
                                                                    id="lima_provinciacancelacionveinteveintidos"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="c_adivcancelacionveinteveintidos">
                                                                <label>c_a : </label>
                                                                <input type="text" class="form-control"
                                                                    id="c_acancelacionveinteveintidos"
                                                                    name="c_cancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="n_divcancelacionveinteveintidos">
                                                                <label>n_acta :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_cancelacionveinteveintidos"
                                                                    name="n_cancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="f_entrega_actadivcancelacionveinteveintidos">
                                                                <label>f_entrega_acta : </label>
                                                                <input type="text" class="form-control"
                                                                    name="f_entrega_actacancelacionveinteveintidos"
                                                                    id="f_entrega_actacancelacionveinteveintidos"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="oficiosdivcancelacionveinteveintidos">
                                                                <label>oficios : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficioscancelacionveinteveintidos"
                                                                    name="oficioscancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="pedidosdivcancelacionveinteveintidos">
                                                                <label>pedidos : </label>
                                                                <input type="text" class="form-control"
                                                                    id="pedidoscancelacionveinteveintidos"
                                                                    name="pedidoscancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="reseteodivcancelacionveinteveintidos">
                                                                <label>reseteo :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reseteocancelacionveinteveintidos"
                                                                    name="reseteocancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="acceso_menoresdivcancelacionveinteveintidos">
                                                                <label>acceso_menores : </label>
                                                                <input type="text" class="form-control"
                                                                    name="acceso_menorescancelacionveinteveintidos"
                                                                    id="acceso_menorescancelacionveinteveintidos"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="situaciondivcancelacionveinteveintidos">
                                                                <label>situacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="situacioncancelacionveinteveintidos"
                                                                    name="situacioncancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="otrosdivcancelacionveinteveintidos">
                                                                <label>otros : </label>
                                                                <input type="text" class="form-control"
                                                                    id="otroscancelacionveinteveintidos"
                                                                    name="otroscancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="cipdivcancelacionveinteveintidos">
                                                                <label>cip : </label>
                                                                <input type="text" class="form-control"
                                                                    id="cipcancelacionveinteveintidos"
                                                                    name="cipcancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="dnidivcancelacionveinteveintidos">
                                                                <label>dni :</label>
                                                                <input type="text" class="form-control"
                                                                    id="dnicancelacionveinteveintidos"
                                                                    name="dnicancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="gradodivcancelacionveinteveintidos">
                                                                <label>grado : </label>
                                                                <input type="text" class="form-control"
                                                                    name="gradocancelacionveinteveintidos"
                                                                    id="gradocancelacionveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="ape_nombdivcancelacionveinteveintidos">
                                                                <label>ape_nomb : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ape_nombcancelacionveinteveintidos"
                                                                    name="ape_nombcancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="ano_creaciondivcancelacionveinteveintidos">
                                                                <label>ano_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ano_creacioncancelacionveinteveintidos"
                                                                    name="ano_creacioncancelacionveinteveintidos"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="fecha_creaciondivcancelacionveinteveintidos">
                                                                <label>fecha_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="fecha_creacioncancelacionveinteveintidos"
                                                                    name="fecha_creacioncancelacionveinteveintidos"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="macrepoldivcancelacionveinteveintidos">
                                                                <label>macrepol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="macrepolcancelacionveinteveintidos"
                                                                    name="macrepolcancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="reg_poldivcancelacionveinteveintidos">
                                                                <label>reg_pol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reg_polcancelacionveinteveintidos"
                                                                    name="reg_polcancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="direcciondivcancelacionveinteveintidos">
                                                                <label>direccion : </label>
                                                                <input type="text" class="form-control"
                                                                    name="direccioncancelacionveinteveintidos"
                                                                    id="direccioncancelacionveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="division_policialdivcancelacionveinteveintidos">
                                                                <label>division_policial : </label>
                                                                <input type="text" class="form-control"
                                                                    id="division_policialcancelacionveinteveintidos"
                                                                    name="division_policialcancelacionveinteveintidos"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="comisariadivcancelacionveinteveintidos">
                                                                <label>comisaria : </label>
                                                                <input type="text" class="form-control"
                                                                    id="comisariacancelacionveinteveintidos"
                                                                    name="comisariacancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="unidaddivcancelacionveinteveintidos">
                                                                <label>unidad : </label>
                                                                <input type="text" class="form-control"
                                                                    id="unidadcancelacionveinteveintidos"
                                                                    name="unidadcancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="departamentodivcancelacionveinteveintidos">
                                                                <label>departamento : </label>
                                                                <input type="text" class="form-control"
                                                                    id="departamentocancelacionveinteveintidos"
                                                                    name="departamentocancelacionveinteveintidos"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="secciondivcancelacionveinteveintidos">
                                                                <label>seccion :</label>
                                                                <input type="text" class="form-control"
                                                                    id="seccioncancelacionveinteveintidos"
                                                                    name="seccioncancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="areadivcancelacionveinteveintidos">
                                                                <label>area : </label>
                                                                <input type="text" class="form-control"
                                                                    name="areacancelacionveinteveintidos"
                                                                    id="areacancelacionveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="oficinadivcancelacionveinteveintidos">
                                                                <label>oficina : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficinacancelacionveinteveintidos"
                                                                    name="oficinacancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="celulardivcancelacionveinteveintidos">
                                                                <label>celular : </label>
                                                                <input type="text" class="form-control"
                                                                    id="celularcancelacionveinteveintidos"
                                                                    name="celularcancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="telefonodivcancelacionveinteveintidos">
                                                                <label>telefono : </label>
                                                                <input type="text" class="form-control"
                                                                    id="telefonocancelacionveinteveintidos"
                                                                    name="telefonocancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="n_jefedivcancelacionveinteveintidos">
                                                                <label>n_jefe :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_jefecancelacionveinteveintidos"
                                                                    name="n_jefecancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_electronicodivcancelacionveinteveintidos">
                                                                <label>correo_electronico : </label>
                                                                <input type="text" class="form-control"
                                                                    name="correo_electronicocancelacionveinteveintidos"
                                                                    id="correo_electronicocancelacionveinteveintidos"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_personaldivcancelacionveinteveintidos">
                                                                <label>correo_personal : </label>
                                                                <input type="text" class="form-control"
                                                                    id="correo_personalcancelacionveinteveintidos"
                                                                    name="correo_personalcancelacionveinteveintidos"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="ndivcancelacionveinteveintidos">
                                                                <label>n : </label>
                                                                <input type="text" class="form-control"
                                                                    name="ncancelacionveinteveintidos"
                                                                    id="ncancelacionveinteveintidos" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_1divcancelacionveinteveintidos">
                                                                <label>doc_1 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_1cancelacionveinteveintidos"
                                                                    name="doc_1cancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_2divcancelacionveinteveintidos">
                                                                <label>doc_2 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_2cancelacionveinteveintidos"
                                                                    name="doc_2cancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_3divcancelacionveinteveintidos">
                                                                <label>doc_3 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_3cancelacionveinteveintidos"
                                                                    name="doc_3cancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_4divcancelacionveinteveintidos">
                                                                <label>doc_4 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_4cancelacionveinteveintidos"
                                                                    name="doc_4cancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_5divcancelacionveinteveintidos">
                                                                <label>doc_5 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_5cancelacionveinteveintidos"
                                                                    name="doc_5cancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_6divcancelacionveinteveintidos">
                                                                <label>doc_6 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_6cancelacionveinteveintidos"
                                                                    name="doc_6cancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_7divcancelacionveinteveintidos">
                                                                <label>doc_7 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_7cancelacionveinteveintidos"
                                                                    name="doc_7cancelacionveinteveintidos" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_8divcancelacionveinteveintidos">
                                                                <label>doc_8 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_8cancelacionveinteveintidos"
                                                                    name="doc_8cancelacionveinteveintidos" disabled />
                                                            </div>

                                                            <!--end: Wizard Form-->
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger"
                                                        data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <br>
                                <font color="red">No hay datos en la hoja de excel CANCELACION2022</font>
                            @endif
                            @if (count($cancelacionveinteveintiuno) > 0)
                                <h5>Cancelacion 2021</h5>
                                <div class="card-body">
                                    <!--begin: Datatable-->
                                    <table class="table" id="historial_usuarios">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>FECHA</th>
                                                <th>MOTIVO</th>
                                                <th>OFICIO</th>
                                                <th>N° ACTA</th>
                                                <th>N° PEDIDO</th>
                                                <th>VER</th>

                                            </tr>
                                        </thead>
                                        @foreach ($cancelacionveinteveintiuno as $cancelacion2021)
                                            <tr>
                                                <td> {{ $cancelacion2021->id }}</td>
                                                <td>{{ $cancelacion2021->fecha_creacion }}</td>
                                                <td>{{ $cancelacion2021->acceso_menores }}</td>
                                                <td>{{ $cancelacion2021->doc_1 }}</td>
                                                <td>{{ $cancelacion2021->f_entrega_acta }}</td>
                                                <td>{{ $cancelacion2021->pedidos }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button data-id="{{ $cancelacion2021->id }}"
                                                            id="btn-detalle-cancelacion-veinteveintiuno" type="button"
                                                            class="btn btn-primary font-weight-bold dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            DETALLES
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach



                                    </table>
                                    <!-- modal cancelacion 2021-->
                                    <div class="modal fade bd-example-modal-lg" id="modal-cancelacion-veinteveintiuno"
                                        tabindex="-1" role="dialog" aria-labelledby="modal-cancelacion-veinteveintiuno"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">

                                                <div class="modal-body">
                                                    <div class="row justify-content-center py-2 px-2 py-lg-12 px-lg-10">
                                                        <div class="col-xl-12 col-xxl-7">
                                                            <!--begin: Wizard Form-->

                                                            <div class="form-group"
                                                                id="numerodivcancelacionveinteveintiuno">
                                                                <label>numero : </label>
                                                                <input type="text" class="form-control"
                                                                    name="numerocancelacionveinteveintiuno"
                                                                    id="numerocancelacionveinteveintiuno" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="estado_fichadivcancelacionveinteveintiuno">
                                                                <label>estado_ficha : </label>
                                                                <input type="text" disabled class="form-control"
                                                                    id="estado_fichacancelacionveinteveintiuno"
                                                                    name="estado_fichacancelacionveinteveintiuno" />
                                                            </div>

                                                            <div class="form-group" id="habdivcancelacionveinteveintiuno">
                                                                <label>hab :</label>
                                                                <input type="text" class="form-control"
                                                                    id="habcancelacionveinteveintiuno"
                                                                    name="habcancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="lima_provinciadivcancelacionveinteveintiuno">
                                                                <label>lima_provincia : </label>
                                                                <input type="text" class="form-control"
                                                                    name="lima_provinciacancelacionveinteveintiuno"
                                                                    id="lima_provinciacancelacionveinteveintiuno"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="c_adivcancelacionveinteveintiuno">
                                                                <label>c_a : </label>
                                                                <input type="text" class="form-control"
                                                                    id="c_acancelacionveinteveintiuno"
                                                                    name="c_cancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group" id="n_divcancelacionveinteveintiuno">
                                                                <label>n_acta :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_cancelacionveinteveintiuno"
                                                                    name="n_cancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="f_entrega_actadivcancelacionveinteveintiuno">
                                                                <label>f_entrega_acta : </label>
                                                                <input type="text" class="form-control"
                                                                    name="f_entrega_actacancelacionveinteveintiuno"
                                                                    id="f_entrega_actacancelacionveinteveintiuno"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="oficiosdivcancelacionveinteveintiuno">
                                                                <label>oficios : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficioscancelacionveinteveintiuno"
                                                                    name="oficioscancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="pedidosdivcancelacionveinteveintiuno">
                                                                <label>pedidos : </label>
                                                                <input type="text" class="form-control"
                                                                    id="pedidoscancelacionveinteveintiuno"
                                                                    name="pedidoscancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="reseteodivcancelacionveinteveintiuno">
                                                                <label>reseteo :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reseteocancelacionveinteveintiuno"
                                                                    name="reseteocancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="acceso_menoresdivcancelacionveinteveintiuno">
                                                                <label>acceso_menores : </label>
                                                                <input type="text" class="form-control"
                                                                    name="acceso_menorescancelacionveinteveintiuno"
                                                                    id="acceso_menorescancelacionveinteveintiuno"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="situaciondivcancelacionveinteveintiuno">
                                                                <label>situacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="situacioncancelacionveinteveintiuno"
                                                                    name="situacioncancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="otrosdivcancelacionveinteveintiuno">
                                                                <label>otros : </label>
                                                                <input type="text" class="form-control"
                                                                    id="otroscancelacionveinteveintiuno"
                                                                    name="otroscancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group" id="cipdivcancelacionveinteveintiuno">
                                                                <label>cip : </label>
                                                                <input type="text" class="form-control"
                                                                    id="cipcancelacionveinteveintiuno"
                                                                    name="cipcancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group" id="dnidivcancelacionveinteveintiuno">
                                                                <label>dni :</label>
                                                                <input type="text" class="form-control"
                                                                    id="dnicancelacionveinteveintiuno"
                                                                    name="dnicancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="gradodivcancelacionveinteveintiuno">
                                                                <label>grado : </label>
                                                                <input type="text" class="form-control"
                                                                    name="gradocancelacionveinteveintiuno"
                                                                    id="gradocancelacionveinteveintiuno" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="ape_nombdivcancelacionveinteveintiuno">
                                                                <label>ape_nomb : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ape_nombcancelacionveinteveintiuno"
                                                                    name="ape_nombcancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="ano_creaciondivcancelacionveinteveintiuno">
                                                                <label>ano_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ano_creacioncancelacionveinteveintiuno"
                                                                    name="ano_creacioncancelacionveinteveintiuno"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="fecha_creaciondivcancelacionveinteveintiuno">
                                                                <label>fecha_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="fecha_creacioncancelacionveinteveintiuno"
                                                                    name="fecha_creacioncancelacionveinteveintiuno"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="macrepoldivcancelacionveinteveintiuno">
                                                                <label>macrepol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="macrepolcancelacionveinteveintiuno"
                                                                    name="macrepolcancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="reg_poldivcancelacionveinteveintiuno">
                                                                <label>reg_pol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reg_polcancelacionveinteveintiuno"
                                                                    name="reg_polcancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="direcciondivcancelacionveinteveintiuno">
                                                                <label>direccion : </label>
                                                                <input type="text" class="form-control"
                                                                    name="direccioncancelacionveinteveintiuno"
                                                                    id="direccioncancelacionveinteveintiuno" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="division_policialdivcancelacionveinteveintiuno">
                                                                <label>division_policial : </label>
                                                                <input type="text" class="form-control"
                                                                    id="division_policialcancelacionveinteveintiuno"
                                                                    name="division_policialcancelacionveinteveintiuno"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="comisariadivcancelacionveinteveintiuno">
                                                                <label>comisaria : </label>
                                                                <input type="text" class="form-control"
                                                                    id="comisariacancelacionveinteveintiuno"
                                                                    name="comisariacancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="unidaddivcancelacionveinteveintiuno">
                                                                <label>unidad : </label>
                                                                <input type="text" class="form-control"
                                                                    id="unidadcancelacionveinteveintiuno"
                                                                    name="unidadcancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="departamentodivcancelacionveinteveintiuno">
                                                                <label>departamento : </label>
                                                                <input type="text" class="form-control"
                                                                    id="departamentocancelacionveinteveintiuno"
                                                                    name="departamentocancelacionveinteveintiuno"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="secciondivcancelacionveinteveintiuno">
                                                                <label>seccion :</label>
                                                                <input type="text" class="form-control"
                                                                    id="seccioncancelacionveinteveintiuno"
                                                                    name="seccioncancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="areadivcancelacionveinteveintiuno">
                                                                <label>area : </label>
                                                                <input type="text" class="form-control"
                                                                    name="areacancelacionveinteveintiuno"
                                                                    id="areacancelacionveinteveintiuno" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="oficinadivcancelacionveinteveintiuno">
                                                                <label>oficina : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficinacancelacionveinteveintiuno"
                                                                    name="oficinacancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="celulardivcancelacionveinteveintiuno">
                                                                <label>celular : </label>
                                                                <input type="text" class="form-control"
                                                                    id="celularcancelacionveinteveintiuno"
                                                                    name="celularcancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="telefonodivcancelacionveinteveintiuno">
                                                                <label>telefono : </label>
                                                                <input type="text" class="form-control"
                                                                    id="telefonocancelacionveinteveintiuno"
                                                                    name="telefonocancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="n_jefedivcancelacionveinteveintiuno">
                                                                <label>n_jefe :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_jefecancelacionveinteveintiuno"
                                                                    name="n_jefecancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_electronicodivcancelacionveinteveintiuno">
                                                                <label>correo_electronico : </label>
                                                                <input type="text" class="form-control"
                                                                    name="correo_electronicocancelacionveinteveintiuno"
                                                                    id="correo_electronicocancelacionveinteveintiuno"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_personaldivcancelacionveinteveintiuno">
                                                                <label>correo_personal : </label>
                                                                <input type="text" class="form-control"
                                                                    id="correo_personalcancelacionveinteveintiuno"
                                                                    name="correo_personalcancelacionveinteveintiuno"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="ndivcancelacionveinteveintiuno">
                                                                <label>n : </label>
                                                                <input type="text" class="form-control"
                                                                    name="ncancelacionveinteveintiuno"
                                                                    id="ncancelacionveinteveintiuno" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_1divcancelacionveinteveintiuno">
                                                                <label>doc_1 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_1cancelacionveinteveintiuno"
                                                                    name="doc_1cancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_2divcancelacionveinteveintiuno">
                                                                <label>doc_2 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_2cancelacionveinteveintiuno"
                                                                    name="doc_2cancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_3divcancelacionveinteveintiuno">
                                                                <label>doc_3 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_3cancelacionveinteveintiuno"
                                                                    name="doc_3cancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_4divcancelacionveinteveintiuno">
                                                                <label>doc_4 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_4cancelacionveinteveintiuno"
                                                                    name="doc_4cancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_5divcancelacionveinteveintiuno">
                                                                <label>doc_5 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_5cancelacionveinteveintiuno"
                                                                    name="doc_5cancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_6divcancelacionveinteveintiuno">
                                                                <label>doc_6 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_6cancelacionveinteveintiuno"
                                                                    name="doc_6cancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_7divcancelacionveinteveintiuno">
                                                                <label>doc_7 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_7cancelacionveinteveintiuno"
                                                                    name="doc_7cancelacionveinteveintiuno" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_8divcancelacionveinteveintiuno">
                                                                <label>doc_8 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_8cancelacionveinteveintiuno"
                                                                    name="doc_8cancelacionveinteveintiuno" disabled />
                                                            </div>

                                                            <!--end: Wizard Form-->
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger"
                                                        data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <br>
                                <font color="red">No hay datos en la hoja de excel CANCELACION2021</font>
                            @endif
                            @if (count($respaldonov) > 0)
                                <h5>Respaldo RENIEC NOV21</h5>
                                <div class="card-body">
                                    <!--begin: Datatable-->
                                    <table class="table" id="historial_usuarios">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>FECHA</th>
                                                <th>MOTIVO</th>
                                                <th>OFICIO</th>
                                                <th>N° ACTA</th>
                                                <th>N° PEDIDO</th>
                                                <th>VER</th>
                                            </tr>
                                        </thead>
                                        @foreach ($respaldonov as $nov2021)
                                            <tr>
                                                <td> {{ $nov2021->id }}</td>
                                                <td>{{ $nov2021->fecha_creacion }}</td>
                                                <td>{{ $nov2021->acceso_menores }}</td>
                                                <td>{{ $nov2021->doc_1 }}</td>
                                                <td>{{ $nov2021->f_entrega_acta }}</td>
                                                <td>{{ $nov2021->pedidos }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button data-id="{{ $nov2021->id }}"
                                                            id="btn-detalle-repaldo_nov" type="button"
                                                            class="btn btn-primary font-weight-bold dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            DETALLES
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </table>
                                    <!-- modal repaldo nov-->
                                    <div class="modal fade bd-example-modal-lg" id="modal-repaldo_nov" tabindex="-1"
                                        role="dialog" aria-labelledby="modal-repaldo_nov" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">

                                                <div class="modal-body">
                                                    <div class="row justify-content-center py-2 px-2 py-lg-12 px-lg-10">
                                                        <div class="col-xl-12 col-xxl-7">
                                                            <!--begin: Wizard Form-->

                                                            <div class="form-group" id="numerodivrespaldonov">
                                                                <label>numero : </label>
                                                                <input type="text" class="form-control"
                                                                    name="numerorespaldonov" id="numerorespaldonov"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="estado_fichadivrespaldonov">
                                                                <label>estado_ficha : </label>
                                                                <input type="text" disabled class="form-control"
                                                                    id="estado_ficharespaldonov"
                                                                    name="estado_ficharespaldonov" />
                                                            </div>

                                                            <div class="form-group" id="habdivrespaldonov">
                                                                <label>hab :</label>
                                                                <input type="text" class="form-control"
                                                                    id="habrespaldonov" name="habrespaldonov" disabled />
                                                            </div>
                                                            <div class="form-group" id="lima_provinciadivrespaldonov">
                                                                <label>lima_provincia : </label>
                                                                <input type="text" class="form-control"
                                                                    name="lima_provinciarespaldonov"
                                                                    id="lima_provinciarespaldonov" disabled />

                                                            </div>
                                                            <div class="form-group" id="c_adivrespaldonov">
                                                                <label>c_a : </label>
                                                                <input type="text" class="form-control"
                                                                    id="c_arespaldonov" name="c_respaldonov" disabled />
                                                            </div>
                                                            <div class="form-group" id="n_divrespaldonov">
                                                                <label>n_acta :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_respaldonov" name="n_respaldonov" disabled />
                                                            </div>
                                                            <div class="form-group" id="f_entrega_actadivrespaldonov">
                                                                <label>f_entrega_acta : </label>
                                                                <input type="text" class="form-control"
                                                                    name="f_entrega_actarespaldonov"
                                                                    id="f_entrega_actarespaldonov" disabled />

                                                            </div>
                                                            <div class="form-group" id="oficiosdivrespaldonov">
                                                                <label>oficios : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficiosrespaldonov" name="oficiosrespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="pedidosdivrespaldonov">
                                                                <label>pedidos : </label>
                                                                <input type="text" class="form-control"
                                                                    id="pedidosrespaldonov" name="pedidosrespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="reseteodivrespaldonov">
                                                                <label>reseteo :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reseteorespaldonov" name="reseteorespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="acceso_menoresdivrespaldonov">
                                                                <label>acceso_menores : </label>
                                                                <input type="text" class="form-control"
                                                                    name="acceso_menoresrespaldonov"
                                                                    id="acceso_menoresrespaldonov" disabled />

                                                            </div>
                                                            <div class="form-group" id="situaciondivrespaldonov">
                                                                <label>situacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="situacionrespaldonov" name="situacionrespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="otrosdivrespaldonov">
                                                                <label>otros : </label>
                                                                <input type="text" class="form-control"
                                                                    id="otrosrespaldonov" name="otrosrespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="cipdivrespaldonov">
                                                                <label>cip : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ciprespaldonov" name="ciprespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="dnidivrespaldonov">
                                                                <label>dni :</label>
                                                                <input type="text" class="form-control"
                                                                    id="dnirespaldonov" name="dnirespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="gradodivrespaldonov">
                                                                <label>grado : </label>
                                                                <input type="text" class="form-control"
                                                                    name="gradorespaldonov" id="gradorespaldonov"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="ape_nombdivrespaldonov">
                                                                <label>ape_nomb : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ape_nombrespaldonov" name="ape_nombrespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="ano_creaciondivrespaldonov">
                                                                <label>ano_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ano_creacionrespaldonov"
                                                                    name="ano_creacionrespaldonov" disabled />
                                                            </div>
                                                            <div class="form-group" id="fecha_creaciondivrespaldonov">
                                                                <label>fecha_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="fecha_creacionrespaldonov"
                                                                    name="fecha_creacionrespaldonov" disabled />
                                                            </div>
                                                            <div class="form-group" id="macrepoldivrespaldonov">
                                                                <label>macrepol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="macrepolrespaldonov" name="macrepolrespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="reg_poldivrespaldonov">
                                                                <label>reg_pol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reg_polrespaldonov" name="reg_polrespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="direcciondivrespaldonov">
                                                                <label>direccion : </label>
                                                                <input type="text" class="form-control"
                                                                    name="direccionrespaldonov"
                                                                    id="direccionrespaldonov" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="division_policialdivrespaldonov">
                                                                <label>division_policial : </label>
                                                                <input type="text" class="form-control"
                                                                    id="division_policialrespaldonov"
                                                                    name="division_policialrespaldonov" disabled />
                                                            </div>
                                                            <div class="form-group" id="comisariadivrespaldonov">
                                                                <label>comisaria : </label>
                                                                <input type="text" class="form-control"
                                                                    id="comisariarespaldonov"
                                                                    name="comisariarespaldonov" disabled />
                                                            </div>
                                                            <div class="form-group" id="unidaddivrespaldonov">
                                                                <label>unidad : </label>
                                                                <input type="text" class="form-control"
                                                                    id="unidadrespaldonov" name="unidadrespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="departamentodivrespaldonov">
                                                                <label>departamento : </label>
                                                                <input type="text" class="form-control"
                                                                    id="departamentorespaldonov"
                                                                    name="departamentorespaldonov" disabled />
                                                            </div>
                                                            <div class="form-group" id="secciondivrespaldonov">
                                                                <label>seccion :</label>
                                                                <input type="text" class="form-control"
                                                                    id="seccionrespaldonov" name="seccionrespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="areadivrespaldonov">
                                                                <label>area : </label>
                                                                <input type="text" class="form-control"
                                                                    name="arearespaldonov" id="arearespaldonov"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="oficinadivrespaldonov">
                                                                <label>oficina : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficinarespaldonov" name="oficinarespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="celulardivrespaldonov">
                                                                <label>celular : </label>
                                                                <input type="text" class="form-control"
                                                                    id="celularrespaldonov" name="celularrespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="telefonodivrespaldonov">
                                                                <label>telefono : </label>
                                                                <input type="text" class="form-control"
                                                                    id="telefonorespaldonov" name="telefonorespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="n_jefedivrespaldonov">
                                                                <label>n_jefe :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_jeferespaldonov" name="n_jeferespaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_electronicodivrespaldonov">
                                                                <label>correo_electronico : </label>
                                                                <input type="text" class="form-control"
                                                                    name="correo_electronicorespaldonov"
                                                                    id="correo_electronicorespaldonov" disabled />

                                                            </div>
                                                            <div class="form-group" id="correo_personaldivrespaldonov">
                                                                <label>correo_personal : </label>
                                                                <input type="text" class="form-control"
                                                                    id="correo_personalrespaldonov"
                                                                    name="correo_personalrespaldonov" disabled />
                                                            </div>
                                                            <div class="form-group" id="ndivrespaldonov">
                                                                <label>n : </label>
                                                                <input type="text" class="form-control"
                                                                    name="nrespaldonov" id="nrespaldonov" disabled />

                                                            </div>
                                                            <div class="form-group" id="doc_1divrespaldonov">
                                                                <label>doc_1 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_1respaldonov" name="doc_1respaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_2divrespaldonov">
                                                                <label>doc_2 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_2respaldonov" name="doc_2respaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_3divrespaldonov">
                                                                <label>doc_3 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_3respaldonov" name="doc_3respaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_4divrespaldonov">
                                                                <label>doc_4 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_4respaldonov" name="doc_4respaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_5divrespaldonov">
                                                                <label>doc_5 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_5respaldonov" name="doc_5respaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_6divrespaldonov">
                                                                <label>doc_6 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_6respaldonov" name="doc_6respaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_7divrespaldonov">
                                                                <label>doc_7 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_7respaldonov" name="doc_7respaldonov"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_8divrespaldonov">
                                                                <label>doc_8 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_8respaldonov" name="doc_8respaldonov"
                                                                    disabled />
                                                            </div>

                                                            <!--end: Wizard Form-->
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger"
                                                        data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <br>
                                <font color="red">No hay datos en la hoja de excel RENIEC NOV2021</font>
                            @endif
                            @if (count($cancelacionveinteveinte) > 0)
                                <h5>CANCELACION 2020</h5>
                                <div class="card-body">
                                    <!--begin: Datatable-->
                                    <table class="table" id="historial_usuarios">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>FECHA</th>
                                                <th>MOTIVO</th>
                                                <th>OFICIO </th>
                                                <th>N° ACTA</th>
                                                <th>N° PEDIDO</th>
                                                <th>ACCIONES</th>

                                            </tr>
                                        </thead>

                                        @foreach ($cancelacionveinteveinte as $cancelacion2020)
                                            <tr>
                                                <td> {{ $cancelacion2020->id }}</td>
                                                <td>{{ $cancelacion2020->fecha_creacion }}</td>
                                                <td>{{ $cancelacion2020->acceso_menores }}</td>
                                                <td>{{ $cancelacion2020->doc_1 }}</td>
                                                <td>{{ $cancelacion2020->f_entrega_acta }}</td>
                                                <td>{{ $cancelacion2020->pedidos }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button data-id="{{ $cancelacion2020->id }}"
                                                            id="btn-detalle-cancelacion-veinteveinte" type="button"
                                                            class="btn btn-primary font-weight-bold dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            DETALLES
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        <!-- modal cancelacion 2020 -->
                                        <div class="modal fade bd-example-modal-lg" id="modal-cancelacion-veinteveinte"
                                            tabindex="-1" role="dialog"
                                            aria-labelledby="modal-cancelacion-veinteveinte-label" aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">

                                                    <div class="modal-body">
                                                        <div
                                                            class="row justify-content-center py-2 px-2 py-lg-12 px-lg-10">
                                                            <div class="col-xl-12 col-xxl-7">
                                                                <!--begin: Wizard Form-->

                                                                <div class="form-group"
                                                                    id="numerodivcancelacionveinteveinte">
                                                                    <label>numero : </label>
                                                                    <input type="text" class="form-control"
                                                                        name="numerocancelacionveinteveinte"
                                                                        id="numerocancelacionveinteveinte" disabled />

                                                                </div>
                                                                <div class="form-group"
                                                                    id="estado_fichadivcancelacionveinteveinte">
                                                                    <label>estado_ficha : </label>
                                                                    <input type="text" disabled class="form-control"
                                                                        id="estado_fichacancelacionveinteveinte"
                                                                        name="estado_fichacancelacionveinteveinte" />
                                                                </div>

                                                                <div class="form-group"
                                                                    id="habdivcancelacionveinteveinte">
                                                                    <label>hab :</label>
                                                                    <input type="text" class="form-control"
                                                                        id="habcancelacionveinteveinte"
                                                                        name="habcancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="lima_provinciadivcancelacionveinteveinte">
                                                                    <label>lima_provincia : </label>
                                                                    <input type="text" class="form-control"
                                                                        name="lima_provinciacancelacionveinteveinte"
                                                                        id="lima_provinciacancelacionveinteveinte"
                                                                        disabled />

                                                                </div>
                                                                <div class="form-group"
                                                                    id="c_adivcancelacionveinteveinte">
                                                                    <label>c_a : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="c_acancelacionveinteveinte"
                                                                        name="c_cancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="n_divcancelacionveinteveinte">
                                                                    <label>n_acta :</label>
                                                                    <input type="text" class="form-control"
                                                                        id="n_cancelacionveinteveinte"
                                                                        name="n_cancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="f_entrega_actadivcancelacionveinteveinte">
                                                                    <label>f_entrega_acta : </label>
                                                                    <input type="text" class="form-control"
                                                                        name="f_entrega_actacancelacionveinteveinte"
                                                                        id="f_entrega_actacancelacionveinteveinte"
                                                                        disabled />

                                                                </div>
                                                                <div class="form-group"
                                                                    id="oficiosdivcancelacionveinteveinte">
                                                                    <label>oficios : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="oficioscancelacionveinteveinte"
                                                                        name="oficioscancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="pedidosdivcancelacionveinteveinte">
                                                                    <label>pedidos : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="pedidoscancelacionveinteveinte"
                                                                        name="pedidoscancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="reseteodivcancelacionveinteveinte">
                                                                    <label>reseteo :</label>
                                                                    <input type="text" class="form-control"
                                                                        id="reseteocancelacionveinteveinte"
                                                                        name="reseteocancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="acceso_menoresdivcancelacionveinteveinte">
                                                                    <label>acceso_menores : </label>
                                                                    <input type="text" class="form-control"
                                                                        name="acceso_menorescancelacionveinteveinte"
                                                                        id="acceso_menorescancelacionveinteveinte"
                                                                        disabled />

                                                                </div>
                                                                <div class="form-group"
                                                                    id="situaciondivcancelacionveinteveinte">
                                                                    <label>situacion : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="situacioncancelacionveinteveinte"
                                                                        name="situacioncancelacionveinteveinte"
                                                                        disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="otrosdivcancelacionveinteveinte">
                                                                    <label>otros : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="otroscancelacionveinteveinte"
                                                                        name="otroscancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="cipdivcancelacionveinteveinte">
                                                                    <label>cip : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="cipcancelacionveinteveinte"
                                                                        name="cipcancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="dnidivcancelacionveinteveinte">
                                                                    <label>dni :</label>
                                                                    <input type="text" class="form-control"
                                                                        id="dnicancelacionveinteveinte"
                                                                        name="dnicancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="gradodivcancelacionveinteveinte">
                                                                    <label>grado : </label>
                                                                    <input type="text" class="form-control"
                                                                        name="gradocancelacionveinteveinte"
                                                                        id="gradocancelacionveinteveinte" disabled />

                                                                </div>
                                                                <div class="form-group"
                                                                    id="ape_nombdivcancelacionveinteveinte">
                                                                    <label>ape_nomb : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="ape_nombcancelacionveinteveinte"
                                                                        name="ape_nombcancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="ano_creaciondivcancelacionveinteveinte">
                                                                    <label>ano_creacion : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="ano_creacioncancelacionveinteveinte"
                                                                        name="ano_creacioncancelacionveinteveinte"
                                                                        disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="fecha_creaciondivcancelacionveinteveinte">
                                                                    <label>fecha_creacion : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="fecha_creacioncancelacionveinteveinte"
                                                                        name="fecha_creacioncancelacionveinteveinte"
                                                                        disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="macrepoldivcancelacionveinteveinte">
                                                                    <label>macrepol :</label>
                                                                    <input type="text" class="form-control"
                                                                        id="macrepolcancelacionveinteveinte"
                                                                        name="macrepolcancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="reg_poldivcancelacionveinteveinte">
                                                                    <label>reg_pol :</label>
                                                                    <input type="text" class="form-control"
                                                                        id="reg_polcancelacionveinteveinte"
                                                                        name="reg_polcancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="direcciondivcancelacionveinteveinte">
                                                                    <label>direccion : </label>
                                                                    <input type="text" class="form-control"
                                                                        name="direccioncancelacionveinteveinte"
                                                                        id="direccioncancelacionveinteveinte" disabled />

                                                                </div>
                                                                <div class="form-group"
                                                                    id="division_policialdivcancelacionveinteveinte">
                                                                    <label>division_policial : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="division_policialcancelacionveinteveinte"
                                                                        name="division_policialcancelacionveinteveinte"
                                                                        disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="comisariadivcancelacionveinteveinte">
                                                                    <label>comisaria : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="comisariacancelacionveinteveinte"
                                                                        name="comisariacancelacionveinteveinte"
                                                                        disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="unidaddivcancelacionveinteveinte">
                                                                    <label>unidad : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="unidadcancelacionveinteveinte"
                                                                        name="unidadcancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="departamentodivcancelacionveinteveinte">
                                                                    <label>departamento : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="departamentocancelacionveinteveinte"
                                                                        name="departamentocancelacionveinteveinte"
                                                                        disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="secciondivcancelacionveinteveinte">
                                                                    <label>seccion :</label>
                                                                    <input type="text" class="form-control"
                                                                        id="seccioncancelacionveinteveinte"
                                                                        name="seccioncancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="areadivcancelacionveinteveinte">
                                                                    <label>area : </label>
                                                                    <input type="text" class="form-control"
                                                                        name="areacancelacionveinteveinte"
                                                                        id="areacancelacionveinteveinte" disabled />

                                                                </div>
                                                                <div class="form-group"
                                                                    id="oficinadivcancelacionveinteveinte">
                                                                    <label>oficina : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="oficinacancelacionveinteveinte"
                                                                        name="oficinacancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="celulardivcancelacionveinteveinte">
                                                                    <label>celular : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="celularcancelacionveinteveinte"
                                                                        name="celularcancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="telefonodivcancelacionveinteveinte">
                                                                    <label>telefono : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="telefonocancelacionveinteveinte"
                                                                        name="telefonocancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="n_jefedivcancelacionveinteveinte">
                                                                    <label>n_jefe :</label>
                                                                    <input type="text" class="form-control"
                                                                        id="n_jefecancelacionveinteveinte"
                                                                        name="n_jefecancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="correo_electronicodivcancelacionveinteveinte">
                                                                    <label>correo_electronico : </label>
                                                                    <input type="text" class="form-control"
                                                                        name="correo_electronicocancelacionveinteveinte"
                                                                        id="correo_electronicocancelacionveinteveinte"
                                                                        disabled />

                                                                </div>
                                                                <div class="form-group"
                                                                    id="correo_personaldivcancelacionveinteveinte">
                                                                    <label>correo_personal : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="correo_personalcancelacionveinteveinte"
                                                                        name="correo_personalcancelacionveinteveinte"
                                                                        disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="ndivcancelacionveinteveinte">
                                                                    <label>n : </label>
                                                                    <input type="text" class="form-control"
                                                                        name="ncancelacionveinteveinte"
                                                                        id="ncancelacionveinteveinte" disabled />

                                                                </div>
                                                                <div class="form-group"
                                                                    id="doc_1divcancelacionveinteveinte">
                                                                    <label>doc_1 : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="doc_1cancelacionveinteveinte"
                                                                        name="doc_1cancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="doc_2divcancelacionveinteveinte">
                                                                    <label>doc_2 : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="doc_2cancelacionveinteveinte"
                                                                        name="doc_2cancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="doc_3divcancelacionveinteveinte">
                                                                    <label>doc_3 : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="doc_3cancelacionveinteveinte"
                                                                        name="doc_3cancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="doc_4divcancelacionveinteveinte">
                                                                    <label>doc_4 : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="doc_4cancelacionveinteveinte"
                                                                        name="doc_4cancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="doc_5divcancelacionveinteveinte">
                                                                    <label>doc_5 : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="doc_5cancelacionveinteveinte"
                                                                        name="doc_5cancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="doc_6divcancelacionveinteveinte">
                                                                    <label>doc_6 : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="doc_6cancelacionveinteveinte"
                                                                        name="doc_6cancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="doc_7divcancelacionveinteveinte">
                                                                    <label>doc_7 : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="doc_7cancelacionveinteveinte"
                                                                        name="doc_7cancelacionveinteveinte" disabled />
                                                                </div>
                                                                <div class="form-group"
                                                                    id="doc_8divcancelacionveinteveinte">
                                                                    <label>doc_8 : </label>
                                                                    <input type="text" class="form-control"
                                                                        id="doc_8cancelacionveinteveinte"
                                                                        name="doc_8cancelacionveinteveinte" disabled />
                                                                </div>

                                                                <!--end: Wizard Form-->
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-danger"
                                                            data-dismiss="modal">Cerrar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </table>

                                </div>
                            @else
                                <br>
                                <font color="red">No hay datos en la hoja de excel CANCELACION2020</font>
                            @endif
                            @if (count($desactivacionveintediecinueve) > 0)
                                <h5>DESACTIVACION 2019</h5>
                                <div class="card-body">
                                    <!--begin: Datatable-->
                                    <table class="table" id="historial_usuarios">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>FECHA</th>
                                                <th>MOTIVO</th>
                                                <th>OFICIO</th>
                                                <th>N° ACTA</th>
                                                <th>N° PEDIDO</th>
                                                <th>VER</th>

                                            </tr>
                                        </thead>
                                        @foreach ($desactivacionveintediecinueve as $desactivacion2019)
                                            <tr>
                                                <td> {{ $desactivacion2019->id }}</td>
                                                <td>{{ $desactivacion2019->fecha_creacion }}</td>
                                                <td>{{ $desactivacion2019->reseteo }}</td>
                                                <td>{{ $desactivacion2019->doc_1 }}</td>
                                                <td>{{ $desactivacion2019->n_acta }}</td>
                                                <td>{{ $desactivacion2019->pedidos }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button data-id="{{ $desactivacion2019->id }}"
                                                            id="btn-detalle-desactivacion-veintediecinueve"
                                                            type="button"
                                                            class="btn btn-primary font-weight-bold dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            DETALLES
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </table>
                                    <!-- modal desactivacion 2019 -->
                                    <div class="modal fade bd-example-modal-lg"
                                        id="modal-desactivacion-veintediecinueve" tabindex="-1" role="dialog"
                                        aria-labelledby="modal-desactivacion-veintediecinueve-label" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">

                                                <div class="modal-body">
                                                    <div class="row justify-content-center py-2 px-2 py-lg-12 px-lg-10">
                                                        <div class="col-xl-12 col-xxl-7">
                                                            <!--begin: Wizard Form-->

                                                            <div class="form-group"
                                                                id="numerodivdesactivacionveintediecinueve">
                                                                <label>numero : </label>
                                                                <input type="text" class="form-control"
                                                                    name="numerodesactivacionveintediecinueve"
                                                                    id="numerodesactivacionveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="estado_fichadivdesactivacionveintediecinueve">
                                                                <label>estado_ficha : </label>
                                                                <input type="text" disabled class="form-control"
                                                                    id="estado_fichadesactivacionveintediecinueve"
                                                                    name="estado_fichadesactivacionveintediecinueve" />
                                                            </div>

                                                            <div class="form-group"
                                                                id="habdivdesactivacionveintediecinueve">
                                                                <label>hab :</label>
                                                                <input type="text" class="form-control"
                                                                    id="habdesactivacionveintediecinueve"
                                                                    name="habdesactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="lima_provinciadivdesactivacionveintediecinueve">
                                                                <label>lima_provincia : </label>
                                                                <input type="text" class="form-control"
                                                                    name="lima_provinciadesactivacionveintediecinueve"
                                                                    id="lima_provinciadesactivacionveintediecinueve"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="c_adivdesactivacionveintediecinueve">
                                                                <label>c_a : </label>
                                                                <input type="text" class="form-control"
                                                                    id="c_adesactivacionveintediecinueve"
                                                                    name="c_avdesactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="n_actadivdesactivacionveintediecinueve">
                                                                <label>n_acta :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_actadesactivacionveintediecinueve"
                                                                    name="n_actadesactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="f_entrega_actadivdesactivacionveintediecinueve">
                                                                <label>f_entrega_acta : </label>
                                                                <input type="text" class="form-control"
                                                                    name="f_entrega_actadesactivacionveintediecinueve"
                                                                    id="f_entrega_actadesactivacionveintediecinueve"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="oficiosdivdesactivacionveintediecinueve">
                                                                <label>oficios : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficiosdesactivacionveintediecinueve"
                                                                    name="oficiosdesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="pedidosdivdesactivacionveintediecinueve">
                                                                <label>pedidos : </label>
                                                                <input type="text" class="form-control"
                                                                    id="pedidosdesactivacionveintediecinueve"
                                                                    name="pedidosdesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="reseteodivdesactivacionveintediecinueve">
                                                                <label>reseteo :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reseteodesactivacionveintediecinueve"
                                                                    name="reseteodesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="acceso_menoresdivdesactivacionveintediecinueve">
                                                                <label>acceso_menores : </label>
                                                                <input type="text" class="form-control"
                                                                    name="acceso_menoresdesactivacionveintediecinueve"
                                                                    id="acceso_menoresdesactivacionveintediecinueve"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="situaciondivdesactivacionveintediecinueve">
                                                                <label>situacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="situaciondesactivacionveintediecinueve"
                                                                    name="situaciondesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="otrosdivdesactivacionveintediecinueve">
                                                                <label>otros : </label>
                                                                <input type="text" class="form-control"
                                                                    id="otrosdesactivacionveintediecinueve"
                                                                    name="otrosdesactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="cipdivdesactivacionveintediecinueve">
                                                                <label>cip : </label>
                                                                <input type="text" class="form-control"
                                                                    id="cipdesactivacionveintediecinueve"
                                                                    name="cipdesactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="dnidivdesactivacionveintediecinueve">
                                                                <label>dni :</label>
                                                                <input type="text" class="form-control"
                                                                    id="dnidesactivacionveintediecinueve"
                                                                    name="dnidesactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="gradodivdesactivacionveintediecinueve">
                                                                <label>grado : </label>
                                                                <input type="text" class="form-control"
                                                                    name="gradodesactivacionveintediecinueve"
                                                                    id="gradodesactivacionveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="ape_nombdivdesactivacionveintediecinueve">
                                                                <label>ape_nomb : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ape_nombdesactivacionveintediecinueve"
                                                                    name="ape_nombdesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="ano_creaciondivdesactivacionveintediecinueve">
                                                                <label>ano_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ano_creaciondesactivacionveintediecinueve"
                                                                    name="ano_creaciondesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="fecha_creaciondivdesactivacionveintediecinueve">
                                                                <label>fecha_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="fecha_creaciondesactivacionveintediecinueve"
                                                                    name="fecha_creaciondesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="macrepoldivdesactivacionveintediecinueve">
                                                                <label>macrepol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="macrepoldesactivaciondesactivacionveintediecinueve"
                                                                    name="macrepoldesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="reg_poldivdesactivacionveintediecinueve">
                                                                <label>reg_pol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reg_poldesactivacionveintediecinueve"
                                                                    name="reg_poldesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="direcciondivdesactivacionveintediecinueve">
                                                                <label>direccion : </label>
                                                                <input type="text" class="form-control"
                                                                    name="direcciondesactivacionveintediecinueve"
                                                                    id="direcciondesactivacionveintediecinueve"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="division_policialdivdesactivacionveintediecinueve">
                                                                <label>division_policial : </label>
                                                                <input type="text" class="form-control"
                                                                    id="division_policialdesactivacionveintediecinueve"
                                                                    name="division_policialdesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="comisariadivdesactivacionveintediecinueve">
                                                                <label>comisaria : </label>
                                                                <input type="text" class="form-control"
                                                                    id="comisariadesactivacionveintediecinueve"
                                                                    name="comisariadesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="unidaddivdesactivacionveintediecinueve">
                                                                <label>unidad : </label>
                                                                <input type="text" class="form-control"
                                                                    id="unidaddesactivacionveintediecinueve"
                                                                    name="unidaddesactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="departamentodivdesactivacionveintediecinueve">
                                                                <label>departamento : </label>
                                                                <input type="text" class="form-control"
                                                                    id="departamentodesactivacionveintediecinueve"
                                                                    name="departamentodesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="secciondivdesactivacionveintediecinueve">
                                                                <label>seccion :</label>
                                                                <input type="text" class="form-control"
                                                                    id="secciondesactivacionveintediecinueve"
                                                                    name="secciondesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="areadivdesactivacionveintediecinueve">
                                                                <label>area : </label>
                                                                <input type="text" class="form-control"
                                                                    name="areadesactivacionveintediecinueve"
                                                                    id="areadesactivacionveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="oficinadivdesactivacionveintediecinueve">
                                                                <label>oficina : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficinadesactivacionveintediecinueve"
                                                                    name="oficinadesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="celulardivdesactivacionveintediecinueve">
                                                                <label>celular : </label>
                                                                <input type="text" class="form-control"
                                                                    id="celulardesactivacionveintediecinueve"
                                                                    name="celulardesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="telefonodivdesactivacionveintediecinueve">
                                                                <label>telefono : </label>
                                                                <input type="text" class="form-control"
                                                                    id="telefonodesactivacionveintediecinueve"
                                                                    name="telefonodesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="n_jefedivdesactivacionveintediecinueve">
                                                                <label>n_jefe :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_jefedesactivacionveintediecinueve"
                                                                    name="n_jefedesactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_electronicodivdesactivacionveintediecinueve">
                                                                <label>correo_electronico : </label>
                                                                <input type="text" class="form-control"
                                                                    name="correo_electronicodesactivacionveintediecinueve"
                                                                    id="correo_electronicodesactivacionveintediecinueve"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_personaldivdesactivacionveintediecinueve">
                                                                <label>correo_personal : </label>
                                                                <input type="text" class="form-control"
                                                                    id="correo_personaldesactivacionveintediecinueve"
                                                                    name="correo_personaldesactivacionveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="ndivdesactivacionveintediecinueve">
                                                                <label>n : </label>
                                                                <input type="text" class="form-control"
                                                                    name="ndesactivacionveintediecinueve"
                                                                    id="ndesactivacionveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_1divdesactivacionveintediecinueve">
                                                                <label>doc_1 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_1desactivacionveintediecinueve"
                                                                    name="doc_1desactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_2divdesactivacionveintediecinueve">
                                                                <label>doc_2 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_2desactivacionveintediecinueve"
                                                                    name="doc_2desactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_3divdesactivacionveintediecinueve">
                                                                <label>doc_3 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_3desactivacionveintediecinueve"
                                                                    name="doc_3desactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_4divdesactivacionveintediecinueve">
                                                                <label>doc_4 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_4desactivacionveintediecinueve"
                                                                    name="doc_4desactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_5divdesactivacionveintediecinueve">
                                                                <label>doc_5 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_5desactivacionveintediecinueve"
                                                                    name="doc_5desactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_6divdesactivacionveintediecinueve">
                                                                <label>doc_6 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_6desactivacionveintediecinueve"
                                                                    name="doc_6desactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_7divdesactivacionveintediecinueve">
                                                                <label>doc_7 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_7desactivacionveintediecinueve"
                                                                    name="doc_7desactivacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="doc_8divdesactivacionveintediecinueve">
                                                                <label>doc_8 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_8desactivacionveintediecinueve"
                                                                    name="doc_8desactivacionveintediecinueve" disabled />
                                                            </div>

                                                            <!--end: Wizard Form-->
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger"
                                                        data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <br>
                                <font color="red">No hay datos en la hoja de excel DESACTIVACION2019</font>
                            @endif
                            @if (count($eliminacionpoveintediecinueve) > 0)
                                <h5>Elim. PO 2019</h5>
                                <div class="card-body">
                                    <!--begin: Datatable-->
                                    <table class="table" id="historial_usuarios">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>FECHA</th>
                                                <th>MOTIVO</th>
                                                <th>OFICIO</th>
                                                <th>N° ACTA</th>
                                                <th>N° PEDIDO</th>
                                                <th>VER</th>

                                            </tr>
                                        </thead>
                                        @foreach ($eliminacionpoveintediecinueve as $eliminacionpo2019)
                                            <tr>
                                                <td> {{ $eliminacionpo2019->id }}</td>
                                                <td>{{ $eliminacionpo2019->fecha_creacion }}</td>
                                                <td>{{ $eliminacionpo2019->reseteo }}</td>
                                                <td>{{ $eliminacionpo2019->doc_1 }}</td>
                                                <td>{{ $eliminacionpo2019->n_acta }}</td>
                                                <td>{{ $eliminacionpo2019->pedidos }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button data-id="{{ $eliminacionpo2019->id }}"
                                                            id="btn-detalle-veintediecinueve-po" type="button"
                                                            class="btn btn-primary font-weight-bold dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            DETALLES
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </table>
                                    <!-- modal ELIMINACION PO 2019 -->
                                    <div class="modal fade bd-example-modal-lg" id="modal-veintediecinueve-po"
                                        tabindex="-1" role="dialog"
                                        aria-labelledby="modal-veintediecinueve-po-label" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">

                                                <div class="modal-body">
                                                    <div class="row justify-content-center py-2 px-2 py-lg-12 px-lg-10">
                                                        <div class="col-xl-12 col-xxl-7">
                                                            <!--begin: Wizard Form-->

                                                            <div class="form-group" id="numerodivveintediecinuevepo">
                                                                <label>numero : </label>
                                                                <input type="text" class="form-control"
                                                                    name="numeroveintediecinuevepo"
                                                                    id="numeroveintediecinuevepo" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="estado_fichadivveintediecinuevepo">
                                                                <label>estado_ficha : </label>
                                                                <input type="text" disabled class="form-control"
                                                                    id="estado_fichaveintediecinuevepo"
                                                                    name="estado_fichaveintediecinuevepo" />
                                                            </div>

                                                            <div class="form-group" id="habdivveintediecinuevepo">
                                                                <label>hab :</label>
                                                                <input type="text" class="form-control"
                                                                    id="habveintediecinuevepo"
                                                                    name="habveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="lima_provinciadivveintediecinuevepo">
                                                                <label>lima_provincia : </label>
                                                                <input type="text" class="form-control"
                                                                    name="lima_provinciaveintediecinuevepo"
                                                                    id="lima_provinciaveintediecinuevepo" disabled />

                                                            </div>
                                                            <div class="form-group" id="c_adivveintediecinuevepo">
                                                                <label>c_a : </label>
                                                                <input type="text" class="form-control"
                                                                    id="c_aveintediecinuevepo"
                                                                    name="c_aveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="n_actadivveintediecinuevepo">
                                                                <label>n_acta :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_actaveintediecinuevepo"
                                                                    name="n_actaveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="f_entrega_actadivveintediecinuevepo">
                                                                <label>f_entrega_acta : </label>
                                                                <input type="text" class="form-control"
                                                                    name="f_entrega_actaveintediecinuevepo"
                                                                    id="f_entrega_actaveintediecinuevepo" disabled />

                                                            </div>
                                                            <div class="form-group" id="oficiosdivveintediecinuevepo">
                                                                <label>oficios : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficiosveintediecinuevepo"
                                                                    name="oficiosveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="pedidosdivveintediecinuevepo">
                                                                <label>pedidos : </label>
                                                                <input type="text" class="form-control"
                                                                    id="pedidosveintediecinuevepo"
                                                                    name="pedidosveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="reseteodivveintediecinuevepo">
                                                                <label>reseteo :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reseteoveintediecinuevepo"
                                                                    name="reseteoveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="acceso_menoresdivveintediecinuevepo">
                                                                <label>acceso_menores : </label>
                                                                <input type="text" class="form-control"
                                                                    name="acceso_menoresveintediecinuevepo"
                                                                    id="acceso_menoresveintediecinuevepo" disabled />

                                                            </div>
                                                            <div class="form-group" id="situaciondivveintediecinuevepo">
                                                                <label>situacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="situacionveintediecinuevepo"
                                                                    name="situacionveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="otrosdivveintediecinuevepo">
                                                                <label>otros : </label>
                                                                <input type="text" class="form-control"
                                                                    id="otrosveintediecinuevepo"
                                                                    name="otrosveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="cipdivveintediecinuevepo">
                                                                <label>cip : </label>
                                                                <input type="text" class="form-control"
                                                                    id="cipveintediecinuevepo"
                                                                    name="cipveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="dnidivveintediecinuevepo">
                                                                <label>dni :</label>
                                                                <input type="text" class="form-control"
                                                                    id="dniveintediecinuevepo"
                                                                    name="dniveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="gradodivveintediecinueve">
                                                                <label>grado : </label>
                                                                <input type="text" class="form-control"
                                                                    name="gradoveintediecinuevepo"
                                                                    id="gradoveintediecinuevepo" disabled />

                                                            </div>
                                                            <div class="form-group" id="ape_nombdivveintediecinuevepo">
                                                                <label>ape_nomb : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ape_nombveintediecinuevepo"
                                                                    name="ape_nombveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="ano_creaciondivveintediecinuevepo">
                                                                <label>ano_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ano_creacionveintediecinuevepo"
                                                                    name="ano_creacionveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="fecha_creaciondivveintediecinuevepo">
                                                                <label>fecha_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="fecha_creacionveintediecinuevepo"
                                                                    name="fecha_creacionveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="macrepoldivveintediecinuevepo">
                                                                <label>macrepol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="macrepolveintediecinuevepo"
                                                                    name="macrepolveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="reg_poldivveintediecinuevepo">
                                                                <label>reg_pol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reg_polveintediecinuevepo"
                                                                    name="reg_polveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="direcciondivveintediecinuevepo">
                                                                <label>direccion : </label>
                                                                <input type="text" class="form-control"
                                                                    name="direccionveintediecinuevepo"
                                                                    id="direccionveintediecinuevepo" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="division_policialdivveintediecinuevepo">
                                                                <label>division_policial : </label>
                                                                <input type="text" class="form-control"
                                                                    id="division_policialveintediecinuevepo"
                                                                    name="division_policialveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="comisariadivveintediecinuevepo">
                                                                <label>comisaria : </label>
                                                                <input type="text" class="form-control"
                                                                    id="comisariaveintediecinuevepo"
                                                                    name="comisariaveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="unidaddivveintediecinuevepo">
                                                                <label>unidad : </label>
                                                                <input type="text" class="form-control"
                                                                    id="unidadveintediecinuevepo"
                                                                    name="unidadveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="departamentodivveintediecinuevepo">
                                                                <label>departamento : </label>
                                                                <input type="text" class="form-control"
                                                                    id="departamentoveintediecinuevepo"
                                                                    name="departamentoveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="secciondivveintediecinuevepo">
                                                                <label>seccion :</label>
                                                                <input type="text" class="form-control"
                                                                    id="seccionveintediecinuevepo"
                                                                    name="seccionveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="areadivveintediecinuevepo">
                                                                <label>area : </label>
                                                                <input type="text" class="form-control"
                                                                    name="areaveintediecinuevepo"
                                                                    id="areaveintediecinuevepo" disabled />

                                                            </div>
                                                            <div class="form-group" id="oficinadivveintediecinuevepo">
                                                                <label>oficina : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficinaveintediecinuevepo"
                                                                    name="oficinaveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="celulardivveintediecinuevepo">
                                                                <label>celular : </label>
                                                                <input type="text" class="form-control"
                                                                    id="celularveintediecinuevepo"
                                                                    name="celularveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="telefonodivveintediecinuevepo">
                                                                <label>telefono : </label>
                                                                <input type="text" class="form-control"
                                                                    id="telefonoveintediecinuevepo"
                                                                    name="telefonoveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="n_jefedivveintediecinuevepo">
                                                                <label>n_jefe :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_jefeveintediecinuevepo"
                                                                    name="n_jefeveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_electronicodivveintediecinuevepo">
                                                                <label>correo_electronico : </label>
                                                                <input type="text" class="form-control"
                                                                    name="correo_electronicoveintediecinuevepo"
                                                                    id="correo_electronicoveintediecinuevepo" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_personaldivveintediecinuevepo">
                                                                <label>correo_personal : </label>
                                                                <input type="text" class="form-control"
                                                                    id="correo_personalveintediecinuevepo"
                                                                    name="correo_personalveintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="ndivveintediecinuevepo">
                                                                <label>n : </label>
                                                                <input type="text" class="form-control"
                                                                    name="nveintediecinuevepo" id="nveintediecinuevepo"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="doc_1divveintediecinuevepo">
                                                                <label>doc_1 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_1veintediecinuevepo"
                                                                    name="doc_1veintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_2divveintediecinuevepo">
                                                                <label>doc_2 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_2veintediecinuevepo"
                                                                    name="doc_2veintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_3divveintediecinuevepo">
                                                                <label>doc_3 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_3veintediecinuevepo"
                                                                    name="doc_3veintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_4divveintediecinuevepo">
                                                                <label>doc_4 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_4veintediecinuevepo"
                                                                    name="doc_4veintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_5divveintediecinuevepo">
                                                                <label>doc_5 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_5veintediecinuevepo"
                                                                    name="doc_5veintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_6divveintediecinuevepo">
                                                                <label>doc_6 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_6veintediecinuevepo"
                                                                    name="doc_6veintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_7divveintediecinuevepo">
                                                                <label>doc_7 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_7veintediecinuevepo"
                                                                    name="doc_7veintediecinuevepo" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_8divveintediecinuevepo">
                                                                <label>doc_8 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_8veintediecinuevepo"
                                                                    name="doc_8veintediecinuevepo" disabled />
                                                            </div>

                                                            <!--end: Wizard Form-->
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger"
                                                        data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <br>
                                <font color="red">No hay datos en la hoja de excel ELIMINACION PO. 2019</font>
                            @endif
                            @if (count($eliminacionveintediecinueve) > 0)
                                <h5>Eliminacion 2019</h5>
                                <div class="card-body">
                                    <!--begin: Datatable-->
                                    <table class="table" id="historial_usuarios">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>FECHA</th>
                                                <th>MOTIVO</th>
                                                <th>OFICIO</th>
                                                <th>N° ACTA</th>
                                                <th>N° PEDIDO</th>
                                                <th>VER</th>

                                            </tr>
                                        </thead>
                                        @foreach ($eliminacionveintediecinueve as $eliminacion2019)
                                            <tr>
                                                <td> {{ $eliminacion2019->id }}</td>
                                                <td>{{ $eliminacion2019->fecha_creacion }}</td>
                                                <td>{{ $eliminacion2019->reseteo }}</td>
                                                <td>{{ $eliminacion2019->doc_1 }}</td>
                                                <td>{{ $eliminacion2019->n_acta }}</td>
                                                <td>{{ $eliminacion2019->pedidos }}</td>
                                                <td>

                                                    <div class="btn-group" role="group">
                                                        <button data-id="{{ $eliminacion2019->id }}"
                                                            id="btn-detalle-veintediecinueve" type="button"
                                                            class="btn btn-primary font-weight-bold dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            DETALLES
                                                        </button>

                                                    </div>

                                                </td>
                                            </tr>
                                        @endforeach

                                    </table>
                                    <!-- modal ELIMINACION 2019 -->
                                    <div class="modal fade bd-example-modal-lg" id="modal-veintediecinueve"
                                        tabindex="-1" role="dialog" aria-labelledby="modal-veintediecinueve-label"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">

                                                <div class="modal-body">
                                                    <div class="row justify-content-center py-2 px-2 py-lg-12 px-lg-10">
                                                        <div class="col-xl-12 col-xxl-7">
                                                            <!--begin: Wizard Form-->

                                                            <div class="form-group" id="numerodivveintediecinueve">
                                                                <label>numero : </label>
                                                                <input type="text" class="form-control"
                                                                    name="numeroveintediecinueve"
                                                                    id="numeroveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="estado_fichadivveintediecinueve">
                                                                <label>estado_ficha : </label>
                                                                <input type="text" disabled class="form-control"
                                                                    id="estado_fichaveintediecinueve"
                                                                    name="estado_fichaveintediecinueve" />
                                                            </div>

                                                            <div class="form-group" id="habdivveintediecinueve">
                                                                <label>hab :</label>
                                                                <input type="text" class="form-control"
                                                                    id="habveintediecinueve" name="habveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="lima_provinciadivveintediecinueve">
                                                                <label>lima_provincia : </label>
                                                                <input type="text" class="form-control"
                                                                    name="lima_provinciaveintediecinueve"
                                                                    id="lima_provinciaveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group" id="c_adivveintediecinueve">
                                                                <label>c_a : </label>
                                                                <input type="text" class="form-control"
                                                                    id="c_aveintediecinueve" name="c_aveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="n_actadivveintediecinueve">
                                                                <label>n_acta :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_actaveintediecinueve"
                                                                    name="n_actaveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="f_entrega_actadivveintediecinueve">
                                                                <label>f_entrega_acta : </label>
                                                                <input type="text" class="form-control"
                                                                    name="f_entrega_actaveintediecinueve"
                                                                    id="f_entrega_actaveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group" id="oficiosdivveintediecinueve">
                                                                <label>oficios : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficiosveintediecinueve"
                                                                    name="oficiosveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="pedidosdivveintediecinueve">
                                                                <label>pedidos : </label>
                                                                <input type="text" class="form-control"
                                                                    id="pedidosveintediecinueve"
                                                                    name="pedidosveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="reseteodivveintediecinueve">
                                                                <label>reseteo :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reseteoveintediecinueve"
                                                                    name="reseteoveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="acceso_menoresdivveintediecinueve">
                                                                <label>acceso_menores : </label>
                                                                <input type="text" class="form-control"
                                                                    name="acceso_menoresveintediecinueve"
                                                                    id="acceso_menoresveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group" id="situaciondivveintediecinueve">
                                                                <label>situacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="situacionveintediecinueve"
                                                                    name="situacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="otrosdivveintediecinueve">
                                                                <label>otros : </label>
                                                                <input type="text" class="form-control"
                                                                    id="otrosveintediecinueve"
                                                                    name="otrosveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="cipdivveintediecinueve">
                                                                <label>cip : </label>
                                                                <input type="text" class="form-control"
                                                                    id="cipveintediecinueve" name="cipveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="dnidivveintediecinueve">
                                                                <label>dni :</label>
                                                                <input type="text" class="form-control"
                                                                    id="dniveintediecinueve" name="dniveintediecinueve"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="gradodivveintediecinueve">
                                                                <label>grado : </label>
                                                                <input type="text" class="form-control"
                                                                    name="gradoveintediecinueve"
                                                                    id="gradoveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group" id="ape_nombdivveintediecinueve">
                                                                <label>ape_nomb : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ape_nombveintediecinueve"
                                                                    name="ape_nombveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="ano_creaciondivveintediecinueve">
                                                                <label>ano_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ano_creacionveintediecinueve"
                                                                    name="ano_creacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="fecha_creaciondivveintediecinueve">
                                                                <label>fecha_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="fecha_creacionveintediecinueve"
                                                                    name="fecha_creacionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="macrepoldivveintediecinueve">
                                                                <label>macrepol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="macrepolveintediecinueve"
                                                                    name="macrepolveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="reg_poldivveintediecinueve">
                                                                <label>reg_pol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reg_polveintediecinueve"
                                                                    name="reg_polveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="direcciondivveintediecinueve">
                                                                <label>direccion : </label>
                                                                <input type="text" class="form-control"
                                                                    name="direccionveintediecinueve"
                                                                    id="direccionveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="division_policialdivveintediecinueve">
                                                                <label>division_policial : </label>
                                                                <input type="text" class="form-control"
                                                                    id="division_policialveintediecinueve"
                                                                    name="division_policialveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="comisariadivveintediecinueve">
                                                                <label>comisaria : </label>
                                                                <input type="text" class="form-control"
                                                                    id="comisariaveintediecinueve"
                                                                    name="comisariaveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="unidaddivveintediecinueve">
                                                                <label>unidad : </label>
                                                                <input type="text" class="form-control"
                                                                    id="unidadveintediecinueve"
                                                                    name="unidadveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="departamentodivveintediecinueve">
                                                                <label>departamento : </label>
                                                                <input type="text" class="form-control"
                                                                    id="departamentoveintediecinueve"
                                                                    name="departamentoveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="secciondivveintediecinueve">
                                                                <label>seccion :</label>
                                                                <input type="text" class="form-control"
                                                                    id="seccionveintediecinueve"
                                                                    name="seccionveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="areadivveintediecinueve">
                                                                <label>area : </label>
                                                                <input type="text" class="form-control"
                                                                    name="areaveintediecinueve"
                                                                    id="areaveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group" id="oficinadivveintediecinueve">
                                                                <label>oficina : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficinaveintediecinueve"
                                                                    name="oficinaveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="celulardivveintediecinueve">
                                                                <label>celular : </label>
                                                                <input type="text" class="form-control"
                                                                    id="celularveintediecinueve"
                                                                    name="celularveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="telefonodivveintediecinueve">
                                                                <label>telefono : </label>
                                                                <input type="text" class="form-control"
                                                                    id="telefonoveintediecinueve"
                                                                    name="telefonoveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="n_jefedivveintediecinueve">
                                                                <label>n_jefe :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_jefeveintediecinueve"
                                                                    name="n_jefeveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_electronicodivveintediecinueve">
                                                                <label>correo_electronico : </label>
                                                                <input type="text" class="form-control"
                                                                    name="correo_electronicoveintediecinueve"
                                                                    id="correo_electronicoveintediecinueve" disabled />

                                                            </div>
                                                            <div class="form-group"
                                                                id="correo_personaldivveintediecinueve">
                                                                <label>correo_personal : </label>
                                                                <input type="text" class="form-control"
                                                                    id="correo_personalveintediecinueve"
                                                                    name="correo_personalveintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="ndivveintediecinueve">
                                                                <label>n : </label>
                                                                <input type="text" class="form-control"
                                                                    name="nveintediecinueve" id="nveintediecinueve"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="doc_1divveintediecinueve">
                                                                <label>doc_1 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_1veintediecinueve"
                                                                    name="doc_1veintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_2divveintediecinueve">
                                                                <label>doc_2 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_2veintediecinueve"
                                                                    name="doc_2veintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_3divveintediecinueve">
                                                                <label>doc_3 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_3veintediecinueve"
                                                                    name="doc_3veintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_4divveintediecinueve">
                                                                <label>doc_4 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_4veintediecinueve"
                                                                    name="doc_4veintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_5divveintediecinueve">
                                                                <label>doc_5 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_5veintediecinueve"
                                                                    name="doc_5veintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_6divveintediecinueve">
                                                                <label>doc_6 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_6veintediecinueve"
                                                                    name="doc_6veintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_7divveintediecinueve">
                                                                <label>doc_7 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_7veintediecinueve"
                                                                    name="doc_7veintediecinueve" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_8divveintediecinueve">
                                                                <label>doc_8 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_8veintediecinueve"
                                                                    name="doc_8veintediecinueve" disabled />
                                                            </div>

                                                            <!--end: Wizard Form-->
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger"
                                                        data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <br>
                                <font color="red">No hay datos en la hoja de excel ELIMINACION2019</font>
                            @endif
                            @if (count($baseantigua) > 0)
                                <h5>Base de Datos Antigua</h5>
                                <div class="card-body">
                                    <!--begin: Datatable-->
                                    <table class="table" id="historial_usuarios_bdantigua">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>FECHA</th>
                                                <th>MOTIVO</th>
                                                <th>OFICIO</th>
                                                <th>N° ACTA</th>
                                                <th>N° PEDIDO</th>
                                                <th>VER</th>

                                            </tr>
                                        </thead>
                                        @foreach ($baseantigua as $bdantigua)
                                            <tr>
                                                <td> {{ $bdantigua->id }}</td>
                                                <td>{{ $bdantigua->fecha_creacion }}</td>
                                                <td>{{ $bdantigua->reseteo }}</td>
                                                <td>{{ $bdantigua->doc_1 }}</td>
                                                <td>{{ $bdantigua->n_acta }}</td>
                                                <td>{{ $bdantigua->pedidos }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button data-id="{{ $bdantigua->id }}" id="btn-detalle-antigua"
                                                            type="button"
                                                            class="btn btn-primary font-weight-bold dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            DETALLES
                                                        </button>

                                                    </div>




                                                </td>
                                            </tr>
                                        @endforeach

                                    </table>
                                    <!-- modal bd_antigua -->
                                    <div class="modal fade bd-example-modal-lg" id="modal-antigua" tabindex="-1"
                                        role="dialog" aria-labelledby="modal-antigua-label" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">

                                                <div class="modal-body">
                                                    <div class="row justify-content-center py-2 px-2 py-lg-12 px-lg-10">
                                                        <div class="col-xl-12 col-xxl-7">
                                                            <!--begin: Wizard Form-->

                                                            <div class="form-group" id="numerodivantigua">
                                                                <label>numero : </label>
                                                                <input type="text" class="form-control"
                                                                    name="numeroantigua" id="numeroantigua" disabled />

                                                            </div>
                                                            <div class="form-group" id="estado_fichadivantigua">
                                                                <label>estado_ficha : </label>
                                                                <input type="text" disabled class="form-control"
                                                                    id="estado_fichaantigua"
                                                                    name="estado_fichaantigua" />
                                                            </div>

                                                            <div class="form-group" id="habdivantigua">
                                                                <label>hab :</label>
                                                                <input type="text" class="form-control"
                                                                    id="habantigua" name="habantigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="lima_provinciadivantigua">
                                                                <label>lima_provincia : </label>
                                                                <input type="text" class="form-control"
                                                                    name="lima_provinciaantigua"
                                                                    id="lima_provinciaantigua" disabled />

                                                            </div>
                                                            <div class="form-group" id="c_adivantigua">
                                                                <label>c_a : </label>
                                                                <input type="text" class="form-control"
                                                                    id="c_aantigua" name="c_aantigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="n_actadivantigua">
                                                                <label>n_acta :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_actaantigua" name="n_actaantigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="f_entrega_actadivantigua">
                                                                <label>f_entrega_acta : </label>
                                                                <input type="text" class="form-control"
                                                                    name="f_entrega_actaantigua"
                                                                    id="f_entrega_actaantigua" disabled />

                                                            </div>
                                                            <div class="form-group" id="oficiosdivantigua">
                                                                <label>oficios : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficiosantigua" name="oficiosantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="pedidosdivantigua">
                                                                <label>pedidos : </label>
                                                                <input type="text" class="form-control"
                                                                    id="pedidosantigua" name="pedidosantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="reseteodivantigua">
                                                                <label>reseteo :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reseteoantigua" name="reseteoantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="acceso_menoresdivantigua">
                                                                <label>acceso_menores : </label>
                                                                <input type="text" class="form-control"
                                                                    name="acceso_menoresantigua"
                                                                    id="acceso_menoresantigua" disabled />

                                                            </div>
                                                            <div class="form-group" id="situaciondivantigua">
                                                                <label>situacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="situacionantigua" name="situacionantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="otrosdivantigua">
                                                                <label>otros : </label>
                                                                <input type="text" class="form-control"
                                                                    id="otrosantigua" name="otrosantigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="cipdivantigua">
                                                                <label>cip : </label>
                                                                <input type="text" class="form-control"
                                                                    id="cipantigua" name="cipantigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="dnidivantigua">
                                                                <label>dni :</label>
                                                                <input type="text" class="form-control"
                                                                    id="dniantigua" name="dniantigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="gradodivantigua">
                                                                <label>grado : </label>
                                                                <input type="text" class="form-control"
                                                                    name="gradoantigua" id="gradoantigua" disabled />

                                                            </div>
                                                            <div class="form-group" id="ape_nombdivantigua">
                                                                <label>ape_nomb : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ape_nombantigua" name="ape_nombantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="ano_creaciondivantigua">
                                                                <label>ano_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ano_creacionantigua" name="ano_creacionantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="fecha_creaciondivantigua">
                                                                <label>fecha_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="fecha_creacionantigua"
                                                                    name="fecha_creacionantigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="macrepoldivantigua">
                                                                <label>macrepol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="macrepolantigua" name="macrepolantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="reg_poldivantigua">
                                                                <label>reg_pol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reg_polantigua" name="reg_polantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="direcciondivantigua">
                                                                <label>direccion : </label>
                                                                <input type="text" class="form-control"
                                                                    name="direccionantigua" id="direccionantigua"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="division_policialdivantigua">
                                                                <label>division_policial : </label>
                                                                <input type="text" class="form-control"
                                                                    id="division_policialantigua"
                                                                    name="division_policialantigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="comisariadivantigua">
                                                                <label>comisaria : </label>
                                                                <input type="text" class="form-control"
                                                                    id="comisariaantigua" name="comisariaantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="unidaddivantigua">
                                                                <label>unidad : </label>
                                                                <input type="text" class="form-control"
                                                                    id="unidadantigua" name="unidadantigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="departamentodivantigua">
                                                                <label>departamento : </label>
                                                                <input type="text" class="form-control"
                                                                    id="departamentoantigua" name="departamentoantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="secciondivantigua">
                                                                <label>seccion :</label>
                                                                <input type="text" class="form-control"
                                                                    id="seccionantigua" name="seccionantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="areadivantigua">
                                                                <label>area : </label>
                                                                <input type="text" class="form-control"
                                                                    name="areaantigua" id="areaantigua" disabled />

                                                            </div>
                                                            <div class="form-group" id="oficinadivantigua">
                                                                <label>oficina : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficinaantigua" name="oficinaantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="celulardivantigua">
                                                                <label>celular : </label>
                                                                <input type="text" class="form-control"
                                                                    id="celularantigua" name="celularantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="telefonodivantigua">
                                                                <label>telefono : </label>
                                                                <input type="text" class="form-control"
                                                                    id="telefonoantigua" name="telefonoantigua"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="n_jefedivantigua">
                                                                <label>n_jefe :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_jefeantigua" name="n_jefeantigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="correo_electronicodivantigua">
                                                                <label>correo_electronico : </label>
                                                                <input type="text" class="form-control"
                                                                    name="correo_electronicoantigua"
                                                                    id="correo_electronicoantigua" disabled />

                                                            </div>
                                                            <div class="form-group" id="correo_personaldivantigua">
                                                                <label>correo_personal : </label>
                                                                <input type="text" class="form-control"
                                                                    id="correo_personalantigua"
                                                                    name="correo_personalantigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="ndivantigua">
                                                                <label>n : </label>
                                                                <input type="text" class="form-control"
                                                                    name="nantigua" id="nantigua" disabled />

                                                            </div>
                                                            <div class="form-group" id="doc_1divantigua">
                                                                <label>doc_1 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_1antigua" name="doc_1antigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_2divantigua">
                                                                <label>doc_2 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_2antigua" name="doc_2antigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_3divantigua">
                                                                <label>doc_3 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_3antigua" name="doc_3antigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_4divantigua">
                                                                <label>doc_4 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_4antigua" name="doc_4antigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_5divantigua">
                                                                <label>doc_5 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_5antigua" name="doc_5antigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_6divantigua">
                                                                <label>doc_6 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_6antigua" name="doc_6antigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_7divantigua">
                                                                <label>doc_7 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_7antigua" name="doc_7antigua" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_8divantigua">
                                                                <label>doc_8 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_8antigua" name="doc_8antigua" disabled />
                                                            </div>

                                                            <!--end: Wizard Form-->
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger"
                                                        data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <br>
                                <font color="red">No hay datos en la hoja de excel BD ANTIGUA</font>
                            @endif
                            @if (count($basedirtic) > 0)
                                <h5>Base DIRTIC</h5>
                                <div class="card-body">
                                    <!--begin: Datatable-->
                                    <table class="table" id="historial_usuarios_dirtic">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>FECHA</th>
                                                <th>MOTIVO</th>
                                                <th>OFICIO</th>
                                                <th>N° ACTA</th>
                                                <th>N° PEDIDO</th>
                                                <th>VER</th>

                                            </tr>
                                        </thead>
                                        @foreach ($basedirtic as $dirtic)
                                            <tr>
                                                <td> {{ $dirtic->id }}</td>
                                                <td>{{ $dirtic->fecha_creacion }}</td>
                                                <td>{{ $dirtic->reseteo }}</td>
                                                <td>{{ $dirtic->doc_1 }}</td>
                                                <td>{{ $dirtic->n_acta }}</td>
                                                <td>{{ $dirtic->pedidos }}</td>

                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" aria-haspopup="true"
                                                            aria-expanded="false" data-id="{{ $dirtic->id }}"
                                                            id="btn-detalle-dirtic" name="btn-detalle-dirtic"
                                                            class="btn btn-primary font-weight-bold dropdown-toggle"
                                                            data-toggle="modal" data-target="#modal-dirtic">
                                                            DETALLES
                                                        </button>
                                                    </div>


                                                </td>
                                            </tr>
                                        @endforeach

                                    </table>
                                    <!-- modal dirtic -->
                                    <div class="modal fade bd-example-modal-lg" id="modal-dirtic" tabindex="-1"
                                        role="dialog" aria-labelledby="modal-dirtic-label" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modal-dirtic-label">DNI :<input
                                                            type="text" class="form-control" id="ape_nomb"
                                                            name="ape_nomb" /></h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row justify-content-center py-2 px-2 py-lg-12 px-lg-10">
                                                        <div class="col-xl-12 col-xxl-7">
                                                            <!--begin: Wizard Form-->

                                                            <div class="form-group" id="numerodiv" name="numero">
                                                                <label>numero : </label>
                                                                <input type="text" class="form-control"
                                                                    name="numero" id="numero" disabled />

                                                            </div>
                                                            <div class="form-group" id="estado_fichadiv">
                                                                <label>estado_ficha : </label>
                                                                <input type="text" disabled class="form-control"
                                                                    id="estado_ficha" name="estado_ficha" />
                                                            </div>

                                                            <div class="form-group" id="habdiv">
                                                                <label>hab :</label>
                                                                <input type="text" class="form-control"
                                                                    id="hab" name="hab" disabled />
                                                            </div>
                                                            <div class="form-group" id="lima_provinciadiv">
                                                                <label>lima_provincia : </label>
                                                                <input type="text" class="form-control"
                                                                    name="lima_provincia" id="lima_provincia"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="c_adiv">
                                                                <label>c_a : </label>
                                                                <input type="text" class="form-control"
                                                                    id="c_a" name="c_a" disabled />
                                                            </div>
                                                            <div class="form-group" id="n_actadiv">
                                                                <label>n_acta :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_acta" name="n_acta" disabled />
                                                            </div>
                                                            <div class="form-group" id="f_entrega_actadiv">
                                                                <label>f_entrega_acta : </label>
                                                                <input type="text" class="form-control"
                                                                    name="f_entrega_acta" id="f_entrega_acta"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="oficiosdiv">
                                                                <label>oficios : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficios" name="oficios" disabled />
                                                            </div>
                                                            <div class="form-group" id="pedidosdiv">
                                                                <label>pedidos : </label>
                                                                <input type="text" class="form-control"
                                                                    id="pedidos" name="pedidos" disabled />
                                                            </div>
                                                            <div class="form-group" id="reseteodiv">
                                                                <label>reseteo :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reseteo" name="reseteo" disabled />
                                                            </div>
                                                            <div class="form-group" id="acceso_menoresdiv">
                                                                <label>acceso_menores : </label>
                                                                <input type="text" class="form-control"
                                                                    name="acceso_menores" id="acceso_menores"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="situaciondiv">
                                                                <label>situacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="situacion" name="situacion" disabled />
                                                            </div>
                                                            <div class="form-group" id="otrosdiv">
                                                                <label>otros : </label>
                                                                <input type="text" class="form-control"
                                                                    id="otros" name="otros" disabled />
                                                            </div>
                                                            <div class="form-group" id="cipdiv">
                                                                <label>cip : </label>
                                                                <input type="text" class="form-control"
                                                                    id="cip" name="cip" disabled />
                                                            </div>
                                                            <div class="form-group" id="dnidiv">
                                                                <label>dni :</label>
                                                                <input type="text" class="form-control"
                                                                    id="dni" name="dni" disabled />
                                                            </div>
                                                            <div class="form-group" id="gradodiv">
                                                                <label>grado : </label>
                                                                <input type="text" class="form-control"
                                                                    name="grado" id="grado" disabled />

                                                            </div>
                                                            <div class="form-group" id="ape_nombdiv">
                                                                <label>ape_nomb : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ape_nomb" name="ape_nomb" disabled />
                                                            </div>
                                                            <div class="form-group" id="ano_creaciondiv">
                                                                <label>ano_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="ano_creacion" name="ano_creacion" disabled />
                                                            </div>
                                                            <div class="form-group" id="fecha_creaciondiv">
                                                                <label>fecha_creacion : </label>
                                                                <input type="text" class="form-control"
                                                                    id="fecha_creacion" name="fecha_creacion"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="macrepoldiv">
                                                                <label>macrepol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="macrepol" name="macrepol" disabled />
                                                            </div>
                                                            <div class="form-group" id="reg_poldiv">
                                                                <label>reg_pol :</label>
                                                                <input type="text" class="form-control"
                                                                    id="reg_pol" name="reg_pol" disabled />
                                                            </div>
                                                            <div class="form-group" id="direcciondiv">
                                                                <label>direccion : </label>
                                                                <input type="text" class="form-control"
                                                                    name="direccion" id="direccion" disabled />

                                                            </div>
                                                            <div class="form-group" id="division_policialdiv">
                                                                <label>division_policial : </label>
                                                                <input type="text" class="form-control"
                                                                    id="division_policial" name="division_policial"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="comisariadiv">
                                                                <label>comisaria : </label>
                                                                <input type="text" class="form-control"
                                                                    id="comisaria" name="comisaria" disabled />
                                                            </div>
                                                            <div class="form-group" id="unidaddiv">
                                                                <label>unidad : </label>
                                                                <input type="text" class="form-control"
                                                                    id="unidad" name="unidad" disabled />
                                                            </div>
                                                            <div class="form-group" id="departamentodiv">
                                                                <label>departamento : </label>
                                                                <input type="text" class="form-control"
                                                                    id="departamento" name="departamento" disabled />
                                                            </div>
                                                            <div class="form-group" id="secciondiv">
                                                                <label>seccion :</label>
                                                                <input type="text" class="form-control"
                                                                    id="seccion" name="seccion" disabled />
                                                            </div>
                                                            <div class="form-group" id="areadiv">
                                                                <label>area : </label>
                                                                <input type="text" class="form-control"
                                                                    name="area" id="area" disabled />

                                                            </div>
                                                            <div class="form-group" id="oficinadiv">
                                                                <label>oficina : </label>
                                                                <input type="text" class="form-control"
                                                                    id="oficina" name="oficina" disabled />
                                                            </div>
                                                            <div class="form-group" id="celulardiv">
                                                                <label>celular : </label>
                                                                <input type="text" class="form-control"
                                                                    id="celular" name="celular" disabled />
                                                            </div>
                                                            <div class="form-group" id="telefonodiv">
                                                                <label>telefono : </label>
                                                                <input type="text" class="form-control"
                                                                    id="telefono" name="telefono" disabled />
                                                            </div>
                                                            <div class="form-group" id="n_jefediv">
                                                                <label>n_jefe :</label>
                                                                <input type="text" class="form-control"
                                                                    id="n_jefe" name="n_jefe" disabled />
                                                            </div>
                                                            <div class="form-group" id="correo_electronicodiv">
                                                                <label>correo_electronico : </label>
                                                                <input type="text" class="form-control"
                                                                    name="correo_electronico" id="correo_electronico"
                                                                    disabled />

                                                            </div>
                                                            <div class="form-group" id="correo_personaldiv">
                                                                <label>correo_personal : </label>
                                                                <input type="text" class="form-control"
                                                                    id="correo_personal" name="correo_personal"
                                                                    disabled />
                                                            </div>
                                                            <div class="form-group" id="ndiv">
                                                                <label>n : </label>
                                                                <input type="text" class="form-control"
                                                                    name="n" id="n" disabled />

                                                            </div>
                                                            <div class="form-group" id="doc_1div">
                                                                <label>doc_1 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_1" name="doc_1" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_2div">
                                                                <label>doc_2 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_2" name="doc_2" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_3div">
                                                                <label>doc_3 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_3" name="doc_3" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_4div">
                                                                <label>doc_4 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_4" name="doc_4" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_5div">
                                                                <label>doc_5 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_5" name="doc_5" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_6div">
                                                                <label>doc_6 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_6" name="doc_6" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_7div">
                                                                <label>doc_7 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_7" name="doc_7" disabled />
                                                            </div>
                                                            <div class="form-group" id="doc_8div">
                                                                <label>doc_8 : </label>
                                                                <input type="text" class="form-control"
                                                                    id="doc_8" name="doc_8" disabled />
                                                            </div>

                                                            <!--end: Wizard Form-->
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger"
                                                        data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            @else
                                <br>
                                <font color="red">No hay datos en la hoja de excel BD DIRTIC</font>
                            @endif

                        </div>
                    </div>


                </div>

            </div>




        </div>
           <!--end::Container-->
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
                        <form id="calificacionusuario">
                            <div class="card-body">

                                <div class="mb-15">


                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">VER ARCHIVOS :</label>
                                        <div class="col-lg-6">
                                            <textarea class="form-control" rows="3" name="observacion" id="observacion"></textarea>
                                        </div>
                                    </div>


                                </div>

                            </div>



                            <div class="modal-footer">
                                <button type="submit" id="guardar-calificacion"
                                    class="btn btn-success">Guardar</button>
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
        <div class="col-xl-12 text-lg-center">
            <a href="{{ route('bandeja-usuarios') }}"
                class="btn btn-danger font-weight-bolder  text-uppercase px-9 py-4">CERRAR</a>

        </div>
     
    </div>
    
   

@endsection

@push('scripts_custom')
    <script>
        const uri = "{{ url('') }}";
    </script>

    <!--begin::Page Vendors(used by this page)-->
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="{{ asset('assets/plugins/custom/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/custom/datatables/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/js/reniec/historial/ver-detalles.js') }}"></script>
    <script src="{{ asset('assets/js/reniec/bandejas/calificar-usuarios.js') }}"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
