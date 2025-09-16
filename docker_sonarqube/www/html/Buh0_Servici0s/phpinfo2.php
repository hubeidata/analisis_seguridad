<?php
include('conexion.inc.php');
include('funciones.php');

header('Content-Type: application/json');
header("Access-Control-Allow-Methods: POST");

$ConectDirin  = Conectarse_dirin();
$linkEntidades = Conectarse();
$linkReferencias = Conectarse_ref();



if($_SERVER['REQUEST_METHOD'] === 'POST'){
	$headers = apache_request_headers();
	$apikey=$headers['x-api-key'];
	//$apikey=2;
	$ConectDirina='xd';
	$idapp=$headers['idapp'];
	$method=$headers['method'];
	$isApiKey=GetApiKey($apikey,$ConectDirin);

	if($isApiKey){
	if($method=="GETRENIEC_MAYOR"){
		$dato=file_get_contents('php://input');
		$requestJson=json_decode($dato);
		$cip_usu=$requestJson->cip_usu;
		$token=$requestJson->token;
		$dniRecibido=$requestJson->dniRecibido;
		$idRef=$requestJson->idRef;
				
		if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){

					
					
					//Validar Token
					if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
						//$arr = array('a' => 1, 'b' => 2, 'c' => 3, 'd' => $cip_usu, 'e' => $isApiKey, 'f' => $ConectDirina);
						//echo json_encode($arr);
						//GuardarAuditoria
						guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);
						//MostrarData
						GetDataReniecMayor($dniRecibido,$cip_usu);	
					

					}else{
					 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
					echo json_encode($dataError);exit;
					}
		}else{
				    $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
				    echo json_encode($dataError);exit;
		}

		
	}
	}
}
function GetApiKey($a,$b){
	$strcnpersona= "select * from tb_seguridad where api_key='$a' and estado=1"; 
	$rscnpersona=mysqli_query($b,$strcnpersona);
	$filaspersona=mysqli_num_rows($rscnpersona);
	//return ($filaspersona>0)?true:false;
	return $strcnpersona;
}
function tokenIsValid($cip_usu,$token,$vConectDirin,$vidapp){

	//EVALUAR EL ID QUE SOLICITA EL SW, PARA NO AMARRAR SOLO USUARIOS SIPOL A LOS SW
	if($vidapp=="1" || $vidapp=="7" || $vidapp==8 || $vidapp==9 || $vidapp==10 || $vidapp==13){//CAMBIAR POR ID ORIGINAL(VERIFICA LA TABLA QUE CONTENGA EL TOKEN SEGUN APP)
		$query="select nombre from usuarios where idusuarios='$cip_usu' and token='$token' and estado=1";
		$result=mysqli_query($vConectDirin,$query);
		return ($result->num_rows>0)?true:false;
	}

	return false;
}
function guardarAuditoriaDetalle($vcip_usu,$vdniRecibido,$vswMetodo,$vidapp,$vidRef,$vConectDirin){
	$nac='0';
	$fechaact=date("Y-m-d"); $horaact=date("H:i:s");
	$fecha=date("Y-m-d H:i:s");
	$horaact=date("H:i:s");

	$sentenciaMYSQL = "INSERT INTO auditoria_referencias (usuarios_idusuarios, referenciado, motivo, fecha, hora,servicioweb,aplicativo,idauditoria_referencias_unica)  
			VALUES('$vcip_usu', '$vdniRecibido', '$vswMetodo', '$fechaact','$horaact','$vswMetodo','$vidapp','$vidRef')";

	mysqli_query($vConectDirin,$sentenciaMYSQL) or die("Query: $sentenciaMYSQL <br />Error: ".mysqli_error($vConectDirin));
}
function GetDataReniecMayor($vdniRecibido,$vcip_usu){
	$servicio="http://192.168.10.44:7001/ServicioReniecImpl/ServicioReniecImplService?wsdl";
	$parametros=array();
	$parametros['clienteUsuario']="PNP_DIRIN";
	$parametros['clienteClave']="tN1V32uC";
	$parametros['servicioCodigo']="WS_RENIEC_MAY_MEN";
	$parametros['clienteSistema']="pi3";
	$parametros['clienteIp']="192.168.1.1";
	$parametros['clienteMac']="AB:CD:DC";
	$parametros['dniAutorizado']="43327904";
	$parametros['tipoDocUserClieFin']="1";
	$parametros['nroDocUserClieFin']="313131";
	$parametros['inDni']="$vdniRecibido";		
	$parametros['inPioridad']="1";
	$client = new SoapClient($servicio, $parametros);
	$xml = $client->consultarDniMayor($parametros);

	$estado=$xml->resultadoDniMayor->codigoMensaje;

	if($estado!="16"){

			$dni=$xml->resultadoDniMayor->dni;
			$nombres=addslashes($xml->resultadoDniMayor->nombres);
			$paterno=addslashes($xml->resultadoDniMayor->paterno);
			$materno=addslashes($xml->resultadoDniMayor->materno); 
			$apenom=$paterno.$materno.$nombres;
			$sexo=$xml->resultadoDniMayor->sexo; 
			$estadoCivil=$xml->resultadoDniMayor->estadoCivil;
			$estatura=$xml->resultadoDniMayor->estatura; 
			$gradoInstruccion=$xml->resultadoDniMayor->gradoInstruccion;
			$nombreMadre=$xml->resultadoDniMayor->nombreMadre; 
			$nombrePadre=$xml->resultadoDniMayor->nombrePadre;
			$observacion=$xml->resultadoDniMayor->observacion; 
			$fechaNacimiento=$xml->resultadoDniMayor->fechaNacimiento;
			$departamentoNacimiento=$xml->resultadoDniMayor->departamentoNacimiento; 
			$provinciaNacimiento=$xml->resultadoDniMayor->provinciaNacimiento;
			$distritoNacimiento=$xml->resultadoDniMayor->distritoNacimiento; 
			$localidadNacimiento=$xml->resultadoDniMayor->localidadNacimiento;
			$departamentoDomicilio=$xml->resultadoDniMayor->departamentoDomicilio; 
			$provinciaDomicilio=$xml->resultadoDniMayor->provinciaDomicilio;
			$distritoDomicilio=$xml->resultadoDniMayor->distritoDomicilio; 
			$localidadDomicilio=$xml->resultadoDniMayor->localidadDomicilio;
			$direccionDomicilio=addslashes($xml->resultadoDniMayor->direccionDomicilio); 
			$fechaExpedicion=$xml->resultadoDniMayor->fechaExpedicion;
			$fechaInscripcion=$xml->resultadoDniMayor->fechaInscripcion; 
			$caducidad=$xml->resultadoDniMayor->caducidad;
			$error=$xml->resultadoDniMayor->codigoMensaje;	
				//foto firma binario

			
			//Generando imagen en Base64
			$dataFoto =$xml->resultadoDniMayor->foto;
			$im = imagecreatefromstring($dataFoto);
			ob_start();
			$imageFisica=imagejpeg($im);
			$bin=ob_get_clean();
			$imagenB64=base64_encode($bin);	
			imagedestroy($im);


			//Generando Firma en Base64		
			$datafirma =$xml->resultadoDniMayor->firma;
			$imF = imagecreatefromstring($datafirma);
			ob_start();
			$imageFisicaF=imagejpeg($imF);
			$binF=ob_get_clean();
			$imagenB64F=base64_encode($binF);	
			imagedestroy($imF);
			


	

			$link=Conectarse();
			$strcnpersona= "SELECT idpersona, foto FROM persona where tipo_documento = 'DNI' and documento_nro = '$dni'"; 
			$rscnpersona=mysqli_query($link,$strcnpersona); 
			$filaspersona=mysqli_num_rows($rscnpersona);


			if($filaspersona>0){ // si encontro persona
				$rowcnpersona=mysqli_fetch_object($rscnpersona);

				$idpersona=$rowcnpersona->idpersona;

				$strsqlpersona= "update persona set tipo_documento = 'DNI', documento_nro = '$dni', nombre = '$nombres', ape_paterno = '$paterno', ape_materno = '$materno', fecha_nacimiento =	'$fechaNacimiento', nombre_madre = '$nombreMadre', nombre_padre = '$nombrePadre', nacionalidad = 'PERUANO', sexo = '$sexo', identificado = '1', domicilio_dep = '$departamentoDomicilio', domicilio_prov = '$provinciaDomicilio', domicilio_dis = '$distritoDomicilio', domicilio_local = '$localidadDomicilio', domicilio_direccion = '$direccionDomicilio', nac_dep = '$departamentoNacimiento', nac_pro = '$provinciaNacimiento', nac_dis = '$distritoNacimiento', nac_local = '$localidadNacimiento', estado_civil = '$estadoCivil', estatura = '$estatura', grado_inst = '$gradoInstruccion', fecha_expedicion = '$fechaExpedicion', fecha_inscripcion = '$fechaInscripcion', foto  = 1, caducidad = '$caducidad', restriccion = '$restricciones', error = '$error', usuarioactualizacion='$vcip_usu', condicion='2',img_foto='$imagenB64',img_firma='$imagenB64F' where idpersona = '$idpersona'";		

			}else{ //sino encontro persona
				$a=$filaspersona;
				$b='11232030ES1'; $c=$a+$b; $ano=date("y"); $segundos=date("s");
				$idpersona="$ano"."$c"."$segundos"."$dni";
				$strsqlpersona= "INSERT INTO persona (idpersona, tipo_documento, documento_nro, nombre, ape_paterno, ape_materno, fecha_nacimiento, nombre_madre, nombre_padre, nacionalidad, sexo, identificado, domicilio_dep, domicilio_prov,	domicilio_dis,  domicilio_local, domicilio_direccion, nac_dep, nac_pro, nac_dis, nac_local, estado_civil, estatura, grado_inst, fecha_expedicion, fecha_inscripcion, foto, caducidad, restriccion, error, usuario, condicion,img_foto,img_firma) 
				VALUES ('$idpersona', 'DNI', '$dni', '$nombres', '$paterno', '$materno',
					'$fechaNacimiento', '$nombreMadre', '$nombrePadre', 'PERUANO',
					'$sexo', '1', '$departamentoDomicilio', '$provinciaDomicilio',
					'$distritoDomicilio', '$localidadDomicilio', '$direccionDomicilio',
					'$departamentoNacimiento', '$provinciaNacimiento', '$distritoNacimiento',
					'$localidadNacimiento', '$estadoCivil', '$estatura',
					'$gradoInstruccion', '$fechaExpedicion', '$fechaInscripcion', 
					'$foto', '$caducidad', '0', '$error', '$vcip_usu', '0','$imagenB64','$imagenB64F')";


			} //fin si encontro persona	

	mysqli_query($link,$strsqlpersona) or die("Query: $strsqlpersona <br />Error : ".mysqli_error($link));	

	//formateando respuesta

	$arra['dni']=$dni;
	$arra['nombres']=$nombres;
	$arra['paterno']=$paterno;
	$arra['materno']=$materno;
	$arra['sexo']=$sexo;
	$arra['estadoCivil']=$estadoCivil;
	$arra['estatura']=$estatura;
	$arra['gradoInstruccion']=$gradoInstruccion;
	$arra['nombreMadre']=$nombreMadre;
	$arra['nombrePadre']=$nombrePadre;
	$arra['fechaNacimiento']=$fechaNacimiento;
	$arra['departamentoNacimiento']=$departamentoNacimiento;
	$arra['provinciaNacimiento']=$provinciaNacimiento;
	$arra['distritoNacimiento']=$distritoNacimiento;
	$arra['departamentoDomicilio']=$departamentoDomicilio;
	$arra['provinciaDomicilio']=$provinciaDomicilio;
	$arra['distritoDomicilio']=$distritoDomicilio;
	$arra['direccionDomicilio']=$direccionDomicilio;
	$arra['caducidad']=$caducidad;
	$arra['img_foto']=$imagenB64;
	$arra['img_firma']=$imagenB64F;


	$respuesta=array(
	  'stateResponse'=>'00',
	  'description'=>'DATA_RENIEC',
	  'datetime'=>	date("Y")."-".date("m")."-".date("d")."_".date(h).":".date(i),
	  'data'=>$arra);

		echo json_encode($respuesta);exit;

		}else{
		 $dataError=array('stateResponse'=>'16','description'=>'DNI NO ENCONTRADO');	
			    echo json_encode($dataError);exit;
		}

}

