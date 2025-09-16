<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


include('conexion.inc.php');
$ConectDirin  = Conectarse_dirin();
$linkSaga =Conectarse_saga();
$linkSerpol =conectarse_serpol();
$linkDircri =conectarse_dircri();
$linkReniec =conectarse_reniec();
$linkSerpol_prueba = conectarse_serpol_prueba();

date_default_timezone_set('America/Lima');
$fechaact = date ( "Y-m-d" );
$horaact=date("H:i:s"); 

$token=$_GET["tk"];
$idapp=$_GET["idapp"];
$idRef=$_GET["idref"];


if($_GET["op"]=='reniec'){
	$valor=trim($_GET["dni"]);
	$parametro='dniRecibido';
	$metodo='GETRENIEC_MAYOR';
}
if($_GET["op"]=='reniecmenor'){
	$valor=trim($_GET["dni"]);
	$parametro='dniRecibido';
	$metodo='RENIECMENORES';
}

if($_GET["op"]=='mtc'){
	$valor=trim($_GET["dni"]);
	$parametro='dniRecibido';
	$metodo='MTCMETODO';
}

if($_GET["op"]=='rq'){
//var_dump($_GET["dni"]);exit();
	$valor=trim($_GET["dni"]);
	$parametro='dniRecibido';
	$metodo='REFPI3';
}

if($_GET["op"]=='ant'){
	//var_dump($_GET["dni"]);exit();
	$valor=trim($_GET["dni"]);
	$parametro='dniRecibido';
	$metodo='GETANTECEDENTES';
}

if($_GET["op"]=='rqvehiculo'){
//var_dump($_GET["dni"]);exit();
	$valor=trim($_GET["placa"]);
	$parametro='placa';
	$metodo='GETRQVEHICULO';
}
if($_GET["op"]=='sunarplacanac'){
	//var_dump($_GET["dni"]);exit();
	$valor=trim($_GET["placa"]);
	$parametro='placa';
	$metodo='SUNARP_PLACA_NACIONAL';
}
	

if($_GET["op"]=='sunedu'){
//var_dump($_GET["dni"]);exit();
	$valor=trim($_GET["dni"]);
	$parametro='dniRecibido';
	$metodo='GETDNISUNEDU';
}

if($_GET["op"]=='sunatruc'){
	$valor=trim($_GET["ruc"]);
	$parametro='rucRecibido';
	$metodo='GETRUCSUNAT';
}

if($_GET["op"]=='sunarpnom'){
	$valor1=trim($_GET["nom"]);
	$valor2=trim($_GET["pat"]);
	$valor3=trim($_GET["mat"]);
	$parametro1='nom';
	$parametro2='pat';
	$parametro3='mat';
	$metodo='SUNARPM';
}


if($_GET["op"]=='reniecnombres_mayores'){
	$valor1=trim($_GET["nom"]);
	$valor2=trim($_GET["pat"]);
	$valor3=trim($_GET["mat"]);
	$parametro1='nom';
	$parametro2='pat';
	$parametro3='mat';
	$metodo='RENIEC_NOMBRES_MAYORES';
}

if($_GET["op"]=='reniecnombres_menores'){
	$valor1=trim($_GET["nom"]);
	$valor2=trim($_GET["pat"]);
	$valor3=trim($_GET["mat"]);
	$parametro1='nom';
	$parametro2='pat';
	$parametro3='mat';
	$metodo='GETNOMBRESMENOR';
}


if($_GET["op"]=='interpol'){
	$valor1=trim($_GET["nom"]);
	$valor2=trim($_GET["ape"]);
	//var_dump($valor1);echo "<br>"; var_dump($valor2); exit();
	$parametro1='nom';
	$parametro2='ape';
	$metodo='GETINTERPOL';
}

if($_GET["op"]=='maspolcip'){
	$valor=trim($_GET["cip"]);
	$parametro='cipRecibido';
	$metodo='GETMASPOLCIP';
}

if($_GET["op"]=='maspoldni'){
	$valor=trim($_GET["dni"]);
	$parametro='dniRecibido';
	$metodo='GETMASPOL';
}

// CENOPOL
if($_GET["op"]=='cenopol'){
    $valor=trim($_GET["dep"]);
    $parametro='dep';
    $valorini=trim($_GET["fechainicio"]);
    $parametroini='fechainicio';
    $valorfin=trim($_GET["fechafin"]);
    $parametrofin='fechafin';
    $metodo='GETCENOPOL';
}
if($_GET["op"]=='cenopolgeneral'){
    $valorini=trim($_GET["fechainicio"]);
    $parametroini='fechainicio';
    $valorfin=trim($_GET["fechafin"]);
    $parametrofin='fechafin';
    $metodo='GETCENOPOLGNRAL';
}

if($_GET["op"]=='cenopoldist'){ // id NOTA INFORMATIVA para distribucion
    $valor=trim($_GET["id"]);
    $parametro='id';
    $metodo='GETCENOPOLDIST';
}
if($_GET["op"]=='cenopolparr'){ // id NOTA INFORMATIVA para parrafo
    $valor=trim($_GET["idparr"]);
    $parametro='idparr';
    $metodo='GETCENOPOLPARR';
}
// FIN CENOPOL
// DENUNCIA POR DNI
if($_GET["op"]=='denunciadni'){
//var_dump($_GET["dni"]);exit();
    $valor=trim($_GET["docdni"]);
    $parametro='dniRecibido';
    $metodo='GETSIDPOL';
}
// FIN DENUNCIA POR DNI

// Obtiene el token
// 14 es Saga
if($idapp==14) { // saga
    $query = "select cip as idusuarios from users where token_sesion='$token' and estado=1";
    $result = mysqli_query($linkSaga, $query);
    $num_row = mysqli_num_rows($result);
}else if($idapp == 16){ // dircri
    $query = "select nro_dni as idusuarios from users where token_session='$token' and estado=1";
    $result = mysqli_query($linkDircri, $query);
    $num_row = mysqli_num_rows($result);
}else if($idapp==17) { // serpol web caducado
    //$query="select cip_usu as idusuarios FROM bd_serpol.users where token_session='$token' and estado=1";
    //$result=mysqli_query($linkSerpol,$query);
    //$num_row=mysqli_num_rows($result);
}else if($idapp==19) { // reniec
    $query="select cip as idusuarios FROM bd_reniec.users where token_session='$token'";
    $result=mysqli_query($linkReniec,$query);
    $num_row=mysqli_num_rows($result);
}else if($idapp==22) { // NUEVO SERPOL
    $query="select cip_usu as idusuarios FROM serpol.users where token='$token'";
    $result=mysqli_query($linkSerpol_prueba,$query);
    $num_row=mysqli_num_rows($result);
}else if($idapp<>14 && $idapp<>16 && $idapp<>17 ){
	$query="select idusuarios from usuarios where token='$token' and estado=1";
	$result=mysqli_query($ConectDirin,$query);
	$num_row=mysqli_num_rows($result);
}

if($num_row>0){

	$row=mysqli_fetch_object($result);
	$idusuarios=$row->idusuarios;

	if($_GET["op"]=='reniec' || $_GET["op"]=='reniecmenor' || $_GET["op"]=='rq' || $_GET["op"]=='rqvehiculo' ||
        $_GET["op"]=='sunedu' || $_GET["op"]=='sunatruc' || $_GET["op"]=='maspolcip' || $_GET["op"]=='cenopolparr' || $_GET["op"]=='cenopoldist'
        || $_GET["op"]=='denunciadni' || $_GET["op"]=='maspoldni' || $_GET["op"]=='ant' || $_GET["op"]=='mtc' || $_GET["op"]=='sunarplacanac'
        ){
		$datos_post = json_encode(
			array(
				'cip_usu' => $idusuarios,
				'token' => $token,
				$parametro => $valor,
				'idRef' => $idRef
			)
		);
	}elseif($_GET["op"]=='interpol') {
        $datos_post = json_encode(
            array(
                'cip_usu' => $idusuarios,
                'token' => $token,
                $parametro1 => $valor1,
                $parametro2 => $valor2,
                'idRef' => $idRef
            )
        );
    }elseif($_GET["op"]=='cenopol'){ // Esto solo el CENOPOL
        $datos_post = json_encode(
            array(
                'cip_usu' => $idusuarios,
                'token' => $token,
                $parametro => $valor,
                $parametroini => $valorini,
                $parametrofin => $valorfin,
                'idRef' => $idRef
            )
        );
    }elseif($_GET["op"]=='cenopolgeneral'){ // Esto solo el CENOPOL
        $datos_post = json_encode(
            array(
                'cip_usu' => $idusuarios,
                'token' => $token,
                $parametroini => $valorini,
                $parametrofin => $valorfin,
                'idRef' => $idRef
            )
        );
	}else{
		$datos_post = json_encode(
			array(
				'cip_usu' => $idusuarios,
				'token' => $token,
				$parametro1 => $valor1,
				$parametro2 => $valor2,
				$parametro3 => $valor3,
				'idRef' => $idRef
			)
		);
	}
	//var_dump($datos_post); exit;


	$opciones = array('http' =>
		array(
			'method' 	=> 'POST',
			'header' 	=> array(
						'x-api-key: ZGlyZWNjaW9uRDNJbnQzbDFnZW5jMWE=',
						'Content-Type: application/json',
						'idapp: '.$idapp ,
						'method: '.$metodo
					),
			'content' 	=> $datos_post
		)
	); 
	//var_dump($opciones); exit;
	$contexto = stream_context_create($opciones);
// $url = "http://dirin.policia.gob.pe/Buh0_Servici0s/GetDataSwPideA.php";
//$url = "http://192.168.15.22/Buh0_Servici0s/GetDataSwPideAborrar.php";
//$url = "https://192.168.15.22/Buh0_Servici0s/phpinfo2.php";
	$url = "http://192.168.15.22/Buh0_Servici0s/GetDataSwPideA_ver.php"; // Si funciona phpinfo2.php
	$resultado = file_get_contents($url, false, $contexto);
	echo $resultado;
	// $jsonObj= json_decode($resultado);
	//var_dump($jsonObj);
}else{
	echo "No inicio sesion en la PI3";
}
?>