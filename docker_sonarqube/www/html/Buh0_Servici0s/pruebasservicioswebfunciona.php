<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('conexion.inc.php');
$ConectDirin  = Conectarse_dirin();

$token=$_GET["tk"];
//var_dump($token);

$dni=trim($_GET["dni"]);

$query="select idusuarios from usuarios where token='$token' and estado=1";
$result=mysqli_query($ConectDirin,$query);
$num_row=mysqli_num_rows($result);
if($num_row>0){

	$row=mysqli_fetch_object($result);
	$idusuarios=$row->idusuarios;
	
	$datos_post = json_encode(
		array(
			'cip_usu' => $idusuarios,
			'token' => $token,
			'dniRecibido' => $dni,
			'idRef' => '38341'
		)
	);


	$opciones = array('http' =>
		array(
			'method' 	=> 'POST',
			'header' 	=> array(
						'x-api-key: ZGlyZWNjaW9uRDNJbnQzbDFnZW5jMWE=',
						'Content-Type: application/json',
						'idapp: 8',
						'method: GETRENIEC_MAYOR'
					),
			'content' 	=> $datos_post
		)
	); 

	$contexto = stream_context_create($opciones);
// $url = "http://dirin.policia.gob.pe/Buh0_Servici0s/GetDataSwPideA.php";
//$url = "http://192.168.15.22/Buh0_Servici0s/GetDataSwPideA.php";
//$url = "https://192.168.15.22/Buh0_Servici0s/phpinfo2.php";
	$url = "http://192.168.15.22/Buh0_Servici0s/GetDataSwPideA.php"; // Si funciona phpinfo2.php
	$resultado = file_get_contents($url, false, $contexto);
	echo $resultado;
	// $jsonObj= json_decode($resultado);
	//var_dump($jsonObj);
}else{
	echo "No inicio sesion en la PI3";
}
?>