@extends('layouts.app')

@section('contenido')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<!--begin::Subheader-->
						<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
							<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
								<!--begin::Info-->
								<div class="d-flex align-items-center flex-wrap mr-1">
									<!--begin::Page Title-->
									<h5 class="text-dark font-weight-bold my-1 mr-5">ESTADISTICA</h5>

								</div>
								<!--end::Info-->

							</div>
						</div>
						<!--end::Subheader-->
						<!--begin::Entry-->
						<div class="d-flex flex-column-fluid">
							

							<div class="container">

                            <div class="row">

<div class="col-lg-12">
    <div class="card card-custom gutter-b">
        <div class="card-header">
            <div class="card-title">
                <h3 class="card-label">MAXIMO USUARIOS POR UNIDAD</h3>
            </div>
        </div>
        <div class="card-body">
            <table class="table " id="datatable_usuarios">
                <thead>
                <tr>
                <tr>
                    <th>N°</th>
                    <th>UNIDAD</th>
                    <th>codigpo uni</th>
                    <th>total usuario</th>
                    <th>ACCIONES</th>
                </tr>
                </tr>
                <tr>
                <?php
                $i =1;
                ?>
                @foreach ($unidadesmaspol as $unidad)
                    <tr>

                        <td>{{$i}}</td>
                        <td>{{ $unidad->unidad}}</td>
                        <td>{{ $unidad->codigounidad}}</td>
                        <td><button type="button"class="btn btn-danger">{{ $unidad->totalunidad}}</button></td>
                        <td>
                            <a href="{{route('usuarios.maspol.vista',['id'=>$unidad->codigounidad])}}"
                               class="btn   btn-success">Ver</a>

                        </td>

                    </tr>
                    <?php
                    $i++
                    ?>
                @endforeach
                </thead>
            </table>
        </div>
    </div>
</div>
</div>
                                <div class="row">

                                    <div class="col-lg-12">
                                        <div class="card card-custom gutter-b">
                                            <div class="card-header">
                                                <div class="card-title">
                                                    <h3 class="card-label">CAMBIOS MASPOL</h3>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <table class="table " id="datatable_usuarios">
                                                    <thead>
                                                    <tr>
                                                        <th>N�</th>
                                                        <th>CIP</th>
                                                        <th>NOMBRE Y APELLIDO</th>
                                                        <th>UNIDAD</th>
                                                        <th>ESTADO</th>
                                                        <th>ACCIONES</th>
                                                    </tr>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>32083114</td>
                                                        <td>Lesly gonzales chavez</td>
                                                        <td>dirin</td>
                                                        <td><button type="button"class="btn btn-danger">cambiado de unidad</button></td>
                                                        <td>deshabilitar</td>
                                                    </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                
                                <div class="row">
                                    <div class="col-lg-6">
                                        <!--begin::Card-->
                                        <div class="card card-custom gutter-b">
                                            <div class="card-header">
                                                <div class="card-title">
                                                    <h3 class="card-label">ORIGEN DE REQUERIMIENTOS</h3>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <!--begin::Chart-->
                                                <div id="chart_11" class="d-flex justify-content-center"></div>
                                                <!--end::Chart-->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="card card-custom gutter-b">
                                            <div class="card-header">
                                                <div class="card-title">
                                                    <h3 class="card-label">CALIFICACION DE USUARIOS</h3>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div id="chart_12" class="d-flex justify-content-center"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
								<div class="row">
                                            <div class="col-lg-6">
                                                <!--begin::Card-->
                                                <div class="card card-custom gutter-b">
                                                    <div class="card-header">
                                                        <div class="card-title">
                                                            <h3 class="card-label">NUMERO DE REQUERIMIENTOS</h3>
                                                        </div>
                                                    </div>
                                                    <div class="card-body">
                                                        <div id="chart_13"></div>
                                                    </div>
                                                </div>
                                            </div>
                                    <div class="col-lg-6">
                                        <div class="card card-custom gutter-b">
                                            <div class="card-header">
                                                <div class="card-title">
                                                    <h3 class="card-label">TIPO DE ACCESO</h3>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div id="chart_3"></div>
                                            </div>
                                        </div>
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
    <script src="{{ asset('assets/js/pages/features/charts/apexcharts.js') }}"></script>



@endpush

