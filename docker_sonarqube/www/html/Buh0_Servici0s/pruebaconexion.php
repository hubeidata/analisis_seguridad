<?php
echo 'Comprobando si se puede conectar a BBDD<br><br>';
 
$link = new mysqli("192.168.10.201",  "hera", "Edison831.1","bd_dirin");

$strcnpersona= "select * from tb_seguridad"; 
$rscnpersona=mysqli_query($link,$strcnpersona);
$filaspersona=mysqli_num_rows($rscnpersona);
// echo $filaspersona;
$resultado=($filaspersona>0)?true:false;
echo $resultado;
 



