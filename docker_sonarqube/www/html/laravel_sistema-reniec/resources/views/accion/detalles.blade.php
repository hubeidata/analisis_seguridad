@extends('layouts.app')


@push('styles_custom')
@endpush



@section('contenido')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">


                <h1 class="card-title text-center">DETALLE DEL REQUERIMIENTO</h1>

                @foreach ($detalles as $detallesbandeja)
                    <p class="card-description">Registrado por {{ $detallesbandeja->usuario_registra }} <a
                            class="text-warning">{{ $detallesbandeja->horainicio }} /
                            {{ $detallesbandeja->efechainicio }}</a></p>


                    <form class="forms-sample">
                        <div class="form-group">
                            <div class="col-12 text-center">
                                <img class="img-s" src="{{ asset('imagenes/pnp.png') }}" width="200" height="250" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputName1">Efectivo : </label>
                            <input type="text" style="  background-color: #c0c0c0; color:black" readonly
                                class="form-control" value="{{ $detallesbandeja->solicitante_nombre }}">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail3">Unidad : </label>
                            <input type="text" style="background-color: #c0c0c0;color:black" readonly
                                class="form-control" value="{{ $detallesbandeja->unidad }}">
                        </div>


                        <div class="row form-group">
                            <div class="col-md-6">
                                <label>N° CIP :</label>
                                <div>
                                    <input type="text" style="background-color: #c0c0c0;color:black" readonly
                                        class="form-control" value="{{ $detallesbandeja->cip }}" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>N° Telefono : </label>
                                <div>
                                    <input type="text" style="background-color: #c0c0c0;color:black" readonly
                                        class="form-control" value="{{ $detallesbandeja->telef }}" />
                                </div>
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-md-6">
                                <label>Medio :</label>
                                <div>
                                    <input type="text" style="background-color: #c0c0c0;color:black" readonly
                                        class="form-control" value="{{ $detallesbandeja->medios }}" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Sistema : </label>
                                <div>
                                    <input type="text" style="background-color: #c0c0c0;color:black" readonly
                                        class="form-control" value="{{ $detallesbandeja->sistema }}" />
                                </div>
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-md-6">
                                <label>Solicitud :</label>
                                <div>
                                    <input type="text" style="background-color: #c0c0c0;color:black" readonly
                                        class="form-control" value="{{ $detallesbandeja->motivo }}" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Detalles : </label>
                                <div>
                                    <input type="text" style="background-color: #c0c0c0;color:black" readonly
                                        class="form-control" value="{{ $detallesbandeja->requerimientos }}" />
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="exampleInputPassword4">Descripcion : </label>
                            <input type="text" style="background-color: #c0c0c0;color:black" readonly
                                class="form-control" value="{{ $detallesbandeja->descripcion }}">
                        </div>
                        <div class="form-group">
                            <label for="exampleTextarea1">SOLUCION:</label>
                            <textarea class="form-control" style="background-color: #c0c0c0;color:black" readonly
                                value="{{ $detallesbandeja->solucion }}" rows="4"></textarea>
                        </div>
                        <div class="text-center">
                            <a class="btn btn-success " href="{{ route('bandeja') }}">ACEPTAR</a>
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
