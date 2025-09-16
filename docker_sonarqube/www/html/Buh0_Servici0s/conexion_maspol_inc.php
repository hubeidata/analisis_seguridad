<?php
// Fichero con los datos de conexion a la BBDD


function Conectarse_SIDPOL()
{
    $link = odbc_connect("MyDSNName", "usuario_esalas", "Denuncia.195");
    return $link;
}

?>
