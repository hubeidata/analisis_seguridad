@extends('layouts.app')


@push('styles_custom')
    <link href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush



@section('contenido')
    <div class="card-body">
        <div class="row">
            <div class="col-md-2  grid-margin stretch-card">

            </div>
            <div class="col-md-8  grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title text-center">EXPORTAR</h2>
                        <label class="card-description">Seleccione fecha:</label>
                        <h2 class="card-title"></h2>
                        <form id="formularioRegistro" class="form-sample" method="POST"
                              action="{{ route('busqueda.deptradig') }}"
                              action enctype="multipart/form-data">
                            @csrf
                        <div class="form-group row">
                            <div class="col">
                                <label>Buscar Encargado:</label>
                                <select class="form-control" name="requerimientoformulario" required
                                        style="text-color : black" id="requerimientoformulario">
                                    <option value="">Seleccione...</option>

                                    @foreach ($deptradig as $personal)
                                        <option value="{{ $personal->id }}">
                                            {{ $personal->personal }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col">
                                <label>Fecha Inicial:</label>
                                <div id="the-basics">
                                    <input class="typeahead" id="fechaini" name="fechaini" type="date">
                                </div>
                            </div>
                            <div class="col">
                                <label>Fecha Final:</label>
                                <div id="bloodhound">
                                    <input class="typeahead" id="fechafin" name="fechafin" type="date">
                                </div>
                            </div>
                        </div>


                        <div class="template-demo">
                            <button type="submit" class="btn btn-success btn-lg btn-block">buscar</button>



                        </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-2  grid-margin stretch-card">
            </div>
        </div>
    </div>
@endsection



@push('scripts_custom')
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('js/bandeja.js') }}"></script>
@endpush
