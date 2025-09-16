@extends('layouts.app')


@push('styles_custom')
    <link href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush



@section('contenido')
    <div class="card-body">
        <div class="row">
            <div class="col-md-4  grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <form class="forms-sample" method="POST" action="{{ route('busqueda.cip') }}"
                        enctype="multipart/form-data">
                        @csrf

                            <h2 class="card-title text-center">BUSQUEDA POR CIP</h2>
                        <h2 class="card-title"></h2>
                        <div class="form-group row">
                            <div class="col">
                                <label>Ingrese el N° de CIP:</label>
                                <div id="the-basics">
                                    <input class="typeahead" style="color:white"  name="numerocip" id="numerocip" type="number">
                                </div>
                            </div>

                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-m text-center">BUSCAR</button>


                        </div>

                    </form>



                    </div>
                </div>
            </div>
            <div class="col-md-4  grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <form class="forms-sample" method="POST" action="{{ route('busqueda.fecha') }}"
                        enctype="multipart/form-data">
                        @csrf

                        <h2 class="card-title text-center">BUSQUEDA POR FECHA</h2>
                        <label class="card-description">Seleccione fecha:</label>
                        <h2 class="card-title"></h2>
                        <div class="form-group row">
                            <div class="col">
                                <label>Fecha Inicial:</label>
                                <div id="the-basics">
                                    <input style="color:white" class="typeahead" id="inicial" name="inicial" type="date">
                                </div>
                            </div>
                            <div class="col">
                                <label>Fecha Final:</label>
                                <div id="bloodhound">
                                    <input style="color:white" class="typeahead" id="final" name="final" type="date">
                                </div>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-m text-center">BUSCAR</button>


                        </div>

                    </form>


                    </div>
                </div>
            </div>
            <div class="col-md-4  grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title text-center">BUSQUEDA POR REQUERIMIENTOS</h2>
                        <form class="forms-sample" method="POST" action="{{ route('busqueda.requerimiento') }}"
                              enctype="multipart/form-data">
                            @csrf
                        <h2 class="card-title"></h2>
                        <div class="form-group row">
                            <div class="col">
                                <label>Seleccione el motivo:</label>
                                <div id="the-basics">
                                    <select class="form-control" name="requerimientoformulario" required
                                                    style="text-color : white" id="requerimientoformulario">
                                                <option value="">Seleccione...</option>

                                                @foreach ($requerimientos as $reque)
                                                    <option value="{{ $reque->idrequerimientos }}">
                                                        {{ $reque->descripcion }}
                                                    </option>
                                                @endforeach
                                            </select>
                                </div>
                            </div>

                        </div>


                        <div class="template-demo text-center">
                            <button type="submit" class="btn btn-success btn-m ">BUSCAR</button>

                        </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection



@push('scripts_custom')
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('js/bandeja.js') }}"></script>
@endpush
