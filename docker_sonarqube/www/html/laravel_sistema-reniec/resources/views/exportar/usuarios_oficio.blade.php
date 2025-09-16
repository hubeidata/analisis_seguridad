<table>
    <thead>
        <tr>
 <th>NRO</th>
            <th>DNI</th>
            <th>CIP</th>
            <th>GRADO</th>
            <th>NOMBRES</th>
            <th>APELLIDOS</th>
            <th>UNIDAD</th>
            <th>TELEFONO</th>
            <th>CALIFICACION</th>
            <th>ESTADO</th>

        </tr>
    </thead>
    <tbody>
<?php $i= 1;?>
        @foreach ($usuExpor as $usuExportar)
            <tr>
 <td>{{ $i }}</td>
                <td>{{ $usuExportar->dni }}</td>
                <td>{{ $usuExportar->cip }}</td>
                <td>{{ $usuExportar->grado }}</td>
                <td>{{ $usuExportar->nombres }}</td>
                <td>{{ $usuExportar->apellidos }}</td>
                <td>{{ $usuExportar->unidad }}</td>
                <td>{{ $usuExportar->telf_personal }}</td>
               

                @if( $usuExportar->id_calificacion_tipo == 1)
                <td>SIN CALIFICAR</td>
                @elseif($usuExportar->id_calificacion_tipo == 2)
                <td>FAVORABLE</td>
            @elseif($usuExportar->id_calificacion_tipo == 3)
            <td>DESFAVORABLE</td>
            @endif


               

            @if( $usuExportar->id_estado_usuario == 1)
            <td>TRAMITE</td>
            @elseif($usuExportar->id_estado_usuario == 2)
            <td>HABILITADO</td>
        @elseif($usuExportar->id_estado_usuario == 3)
        <td>DESHABILITADO</td>
        @endif
                 <?php $i++;
        ?>
            </tr>
        @endforeach
    </tbody>
</table>
