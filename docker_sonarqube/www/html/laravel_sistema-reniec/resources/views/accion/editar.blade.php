@extends('layouts.app')


@push('styles_custom')
@endpush



@section('contenido')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h1 class="card-title text-center">EDITAR DEL REQUERIMIENTO</h1>
                @foreach ($editar as $editarbandeja)
                    <form class="forms-sample">
                        <div class="form-group">
                            <div class="col-12 text-center">
                                <img class="img-s" src="{{ asset('imagenes/pnp.png') }}" width="200" height="250" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputName1">Efectivo : </label>
                            <input type="text" style="  background-color: #c0c0c0; color:black" readonly
                                class="form-control" value="{{ $editarbandeja->nombre_solicitante }}">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail3">Unidad : </label>
                            <input type="text" style="background-color: #c0c0c0;color:black" readonly
                                class="form-control" value="{{ $editarbandeja->nombre_unidad }}">
                        </div>


                        <div class="row form-group">
                            <div class="col-md-6">
                                <label>N° CIP :</label>
                                <div>
                                    <input type="text" style="background-color: #c0c0c0;color:black" readonly
                                        class="form-control" value="{{ $editarbandeja->solicitante }}" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>N° Telefono : </label>
                                <div>
                                    <input type="text" class="form-control"
                                        value="{{ $editarbandeja->numero_telefonico }}" />
                                </div>
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-md-6">
                                <label>Motivo :</label>
                                <div>
                                    <input type="text" class="form-control"
                                        value="{{ $editarbandeja->motivo_llamada }}" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Sistema : </label>
                                <div>
                                    <input type="text" class="form-control" value="{{ $editarbandeja->sistema }}" />
                                </div>
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-md-6">
                                <label>Solicitud :</label>
                                <div>
                                    <input type="text" class="form-control"
                                        value="{{ $editarbandeja->numero_telefonico }}" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Detalles : </label>
                                <div>
                                    <input type="text" class="form-control"
                                        value="{{ $editarbandeja->numero_telefonico }}" />
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="exampleInputPassword4">Descripcion : </label>
                            <input type="text" class="form-control" value="{{ $editarbandeja->numero_telefonico }}">
                        </div>
                        <div class="form-group">
                            <label for="exampleTextarea1">SOLUCION:</label>
                            <textarea class="form-control" value="{{ $editarbandeja->solucion }}"rows="4"></textarea>
                        </div>
                        <div class="text-center">
                            <a class="btn btn-success " type="submit">GUARDAR</a>
                            <a class="btn btn-danger " href="{{ route('bandeja') }}">CANCELAR</a>
                        </div>

                    </form>
                @endforeach
            </div>
        </div>
    </div>
@endsection



@push('scripts_custom')
    <script src="{{ asset('js/bandeja.js') }}"></script>
@endpush
