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
        @foreach ($usuarios as $usuario)
       
            <tr>
                <td>{{ $i }}</td>
                <td>{{ $usuario->dni }}</td>
                <td>{{ $usuario->cip }}</td>
                <td>{{ $usuario->grado }}</td>
                <td>{{ $usuario->nombres }}</td>
                <td>{{ $usuario->apellidos }}</td>
                <td>{{ $usuario->unidad }}</td>
                <td>{{ $usuario->telf_personal }}</td>
                @if( $usuario->id_calificacion_tipo == 1)
                <td>SIN CALIFICAR</td>
                @elseif($usuario->id_calificacion_tipo == 2)
                <td>FAVORABLE</td>
            @elseif($usuario->id_calificacion_tipo == 3)
            <td>DESFAVORABLE</td>
            @endif


               

            @if( $usuario->id_estado_usuario == 1)
            <td>TRAMITE</td>
            @elseif($usuario->id_estado_usuario == 2)
            <td>HABILITADO</td>
        @elseif($usuario->id_estado_usuario == 3)
        <td>DESHABILITADO</td>
        @elseif($usuario->id_estado_usuario == 4)
                <td>CANCELADO</td>
        @endif
    <?php $i++;
?>

            </tr>
        @endforeach
    </tbody>
</table>
