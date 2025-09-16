@extends('layouts.app')


@push('styles_custom')
@endpush



@section('contenido')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h1 class="card-title text-center">RESOLVER REQUERIMIENTO</h1>
                @foreach ($resolver as $resolverbandeja)
                    <p class="card-description">Resolver requerimiento N°</p>

                    <div class="form-group">
                        <label for="exampleInputName1">Efectivo : </label>
                        <input type="text" class="form-control" value="{{ $resolverbandeja->solicitante_nombre }}"
                            style="  background-color: #c0c0c0; color:black" readonly>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail3">Unidad : </label>
                        <input type="text" class="form-control" value="{{ $resolverbandeja->unidad }}"
                            style="  background-color: #c0c0c0; color:black" readonly>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword4">Motivo : </label>
                        <input type="text" class="form-control" value="{{ $resolverbandeja->motivo }}"
                            style="  background-color: #c0c0c0; color:black" readonly>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword4">Solicitud : </label>
                        <input type="text" class="form-control" value="{{ $resolverbandeja->requerimientos }}"
                            style="  background-color: #c0c0c0; color:black" readonly>
                    </div>
                @endforeach
                <!--formulario para mandar la solucion  -->
                <form class="forms-sample" method="POST" action="{{ route('resolver.store') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <input type="hidden" class="form-control" name="idsolucionresolver" id="idsolucionresolver"
                            value="{{ $resolverbandeja->idllamada }}">

                        <label for="exampleTextarea1">SOLUCION:</label>

                        <textarea class="form-control" name="solucionResolver" id="solucionResolver" required rows="4"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success mr-2">Guardar</button>
                    <a class="btn btn-danger" href="{{ route('bandeja') }}">Cancelar</a>
                </form>

            </div>
        </div>
    </div>
@endsection



@push('scripts_custom')
    <script src="{{ asset('js/bandeja.js') }}"></script>
@endpush
