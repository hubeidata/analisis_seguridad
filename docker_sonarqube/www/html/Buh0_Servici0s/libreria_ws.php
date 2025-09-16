<?php
include 'conexion.inc.php';
date_default_timezone_set('America/Lima');

function buscar_ws_reniec_dni($dni, $idusuario){
	$fechaact = date ( "Y-m-d" ); $horaact=date("H:i:s"); 
	$fechalocal = date("Y-m-d H:i:s");
	$nuevafecha = strtotime('+1 hour', strtotime($fechalocal));
	$nuevafecha = date("Y-m-d H:i:s", $nuevafecha);
	//$servicio="http://192.168.11.31:80/sis_reniec/ConsultaReniecService?wsdl";
	$servicio="http://192.168.10.44:7001/ServicioReniecImpl/ServicioReniecImplService?wsdl";
	$parametros=array();
	/*$parametros['vUsuario']="pnpdirin";
	$parametros['vClave']="pnpd1r3n16";
	$parametros['vRazon']="dirteltest";
	$parametros['vDni']="$dni";
	$parametros['vToken']="k10sk0";
	$parametros['vUnidad']="72";*/

	$parametros['clienteUsuario']="PNP_DIRIN";
	$parametros['clienteClave']="tN1V32uC";
	$parametros['servicioCodigo']="WS_RENIEC_MAY_MEN";
	$parametros['clienteSistema']="pi3";
	$parametros['clienteIp']="192.168.1.1";
	$parametros['clienteMac']="AB:CD:DC";
	$parametros['dniAutorizado']="43327904";
	$parametros['tipoDocUserClieFin']="1";
	$parametros['nroDocUserClieFin']="313131";
	$parametros['inDni']="$dni";
	$parametros['inPioridad']="1";

	$client = new SoapClient($servicio, $parametros);
	//$xml = $client->consultaPorDNI($parametros);
	$xml=$client->consultarDniMayor($parametros);
	//var_dump($xml);exit();
	/*$encontrado=$xml->return->observacion;
	$restricciones=$xml->return->restricciones;*/

	//if($encontrado=='NO ENCONTRADO EN RENIEC' or $restricciones =='NO ENCONTRADO EN RENIEC'){ //encontro reniec
//var_dump($xml->resultadoDniMayor->codigoMensaje);
	if($xml->resultadoDniMayor->codigoMensaje<>"00"){
		return 0;
	}else{
		if($xml->resultadoDniMayor->dni){
			$dni=$xml->resultadoDniMayor->dni;$nombres=addslashes($xml->resultadoDniMayor->nombres);
			$paterno=addslashes($xml->resultadoDniMayor->paterno); 
			$materno=addslashes($xml->resultadoDniMayor->materno); $apenom=$paterno.$materno.$nombres;
			$sexo=$xml->resultadoDniMayor->sexo; $estadoCivil=$xml->resultadoDniMayor->estadoCivil;
			$estatura=$xml->resultadoDniMayor->estatura; 
			$gradoInstruccion=$xml->resultadoDniMayor->gradoInstruccion;
			$nombreMadre=$xml->resultadoDniMayor->nombreMadre; 
			$nombrePadre=$xml->resultadoDniMayor->nombrePadre;
			$observacion=$xml->resultadoDniMayor->descripcionMensaje; 
			$fechaNacimiento=$xml->resultadoDniMayor->fechaNacimiento;
			$departamentoNacimiento=$xml->resultadoDniMayor->departamentoNacimiento; 
			$provinciaNacimiento=$xml->resultadoDniMayor->provinciaNacimiento;
			$distritoNacimiento=$xml->resultadoDniMayor->distritoNacimiento; 
			$localidadNacimiento="";
			$departamentoDomicilio=$xml->resultadoDniMayor->departamentoDomicilio;
			$provinciaDomicilio=$xml->resultadoDniMayor->provinciaDomicilio;
			$distritoDomicilio=$xml->resultadoDniMayor->distritoDomicilio; 
			$localidadDomicilio=$xml->resultadoDniMayor->localidadDomicilio;
			$direccionDomicilio=addslashes($xml->resultadoDniMayor->direccionDomicilio); 
			$fechaExpedicion=$xml->resultadoDniMayor->fechaExpedicion;
			$fechaInscripcion=$xml->resultadoDniMayor->fechaInscripcion; 
			$caducidad=$xml->resultadoDniMayor->caducidad;
			$error=$xml->resultadoDniMayor->codigoMensaje; 
			$restricciones=$xml->resultadoDniMayor->restricciones;
			$constancia = $xml->resultadoDniMayor->constanciaVotacion;
/*
			$foto=0;
			$data =$xml->resultadoDniMayor->foto;
			//var_dump($data);
			$im = imagecreatefromstring($data);

			if ($im !== false) {
				$a=imagejpeg($im, 'imagenes_reniec/'.$dni.'.jpg');
				imagedestroy($im);
				$foto = 1;
			}else{
	//			var_dump('fallo'); exit();
			    	echo 'Un error ocurrio al convertir la imagen.';
			} //fin imagen

			$dataf =$xml->resultadoDniMayor->firma;
			$imf = imagecreatefromstring($dataf);
			if ($imf !== false) {
			    imagejpeg($imf, 'imagenes_firma/'.$dni.'.jpg');
			    imagedestroy($imf);
			}else {
			    echo 'Un error ocurrio al convertir la firma.';
			} //fin firma
*/
			//Generando imagen en Base64
			$foto = 0;
			$dataFoto =$xml->resultadoDniMayor->foto;
			$im = imagecreatefromstring($dataFoto);
			if ($im !== false) {
				ob_start();
				$imageFisica=imagejpeg($im);
				$bin=ob_get_clean();
				$imagenB64=base64_encode($bin);	
				imagedestroy($im);
				//$a=imagejpeg($im, 'imagenes_reniec/'.$dni.'.jpg');
				//imagedestroy($im);
				$foto = 1;
			}else{
				//var_dump('fallo'); exit();
			    	echo 'Un error ocurrio al convertir la imagen.';
			} //fin imagen

			

			
			//Generando Firma en Base64
			$datafirma =$xml->resultadoDniMayor->firma;
			$imF = imagecreatefromstring($datafirma);
			if ($imf !== false) {
		            ob_start();
			    $imageFisicaF=imagejpeg($imF);
			    $binF=ob_get_clean();
			    $imagenB64F=base64_encode($binF);	
			    imagedestroy($imF);
			    //imagejpeg($imf, 'imagenes_firma/'.$dni.'.jpg');
			    //imagedestroy($imf);
			}else {
			    echo 'Un error ocurrio al convertir la firma.';
			} //fin firma

					
			

			//$origen= "http://192.168.15.20/imagenes_reniec/foto.jpg';

			//$destino= "http://192.168.15.27/imagenes_reniec/".$dni.".jpg';

			$link=Conectarse();
			$strcnpersona= "SELECT idpersona, foto FROM persona where tipo_documento = 'DNI' and documento_nro = '$dni'";
			$rscnpersona=mysqli_query($link,$strcnpersona); 
			$filaspersona=mysqli_num_rows($rscnpersona);

			if($filaspersona>0){ // si encontro persona

				$rowcnpersona=mysqli_fetch_object($rscnpersona);
				$idpersona=$rowcnpersona->idpersona;
				$strsqlpersona= "update persona set tipo_documento = 'DNI', documento_nro = '$dni', nombre = '$nombres', ape_paterno = '$paterno', ape_materno = '$materno', fecha_nacimiento =	'$fechaNacimiento', nombre_madre = '$nombreMadre', nombre_padre = '$nombrePadre', nacionalidad = 'PERUANO', sexo = '$sexo', identificado = '1', domicilio_dep = '$departamentoDomicilio', domicilio_prov = '$provinciaDomicilio', domicilio_dis = '$distritoDomicilio', domicilio_local = '$localidadDomicilio', domicilio_direccion = '$direccionDomicilio', nac_dep = '$departamentoNacimiento', nac_pro = '$provinciaNacimiento', nac_dis = '$distritoNacimiento', nac_local = '$localidadNacimiento', estado_civil = '$estadoCivil', estatura = '$estatura', grado_inst = '$gradoInstruccion', fecha_expedicion = '$fechaExpedicion', fecha_inscripcion = '$fechaInscripcion', foto  = 1, caducidad = '$caducidad', restriccion = '$restricciones', error = '$error', usuarioactualizacion='$idusuario', fechaactualizacion='$nuevafecha', condicion='SERVICIO WEB', constanciavotacion='$constancia',img_foto='$imagenB64',img_firma='$imagenB64F' where idpersona = '$idpersona'";		

			}else{ //sino encontro persona
				if($dni<>'' or $paterno<>''){
				$a=$filaspersona;
				$b='11232030ES1'; $c=$a+$b; $ano=date("y"); $segundos=date("s");
				$idpersona="$ano"."$c"."$segundos"."$dni";
				$strsqlpersona= "INSERT INTO persona (idpersona, tipo_documento, documento_nro, nombre, ape_paterno, ape_materno, fecha_nacimiento, nombre_madre, nombre_padre, nacionalidad, sexo, identificado, domicilio_dep, domicilio_prov,	domicilio_dis,  domicilio_local, domicilio_direccion, nac_dep, nac_pro, nac_dis, nac_local, estado_civil, estatura, grado_inst, fecha_expedicion, fecha_inscripcion, foto, caducidad, restriccion, error, usuario, fechadigitacion, condicion, constanciavotacion, img_foto,img_firma) 
					VALUES ('$idpersona', 'DNI', '$dni', '$nombres', '$paterno', '$materno',
						'$fechaNacimiento', '$nombreMadre', '$nombrePadre', 'PERUANO',
						'$sexo', '1', '$departamentoDomicilio', '$provinciaDomicilio',
						'$distritoDomicilio', '$localidadDomicilio', '$direccionDomicilio',
						'$departamentoNacimiento', '$provinciaNacimiento', '$distritoNacimiento',
						'$localidadNacimiento', '$estadoCivil', '$estatura',
						'$gradoInstruccion', '$fechaExpedicion', '$fechaInscripcion', 
						$foto, '$caducidad', '$restricciones', '$error', $idusuario, '$nuevafecha', 'SERVICIO WEB', '$constancia','$imagenB64','$imagenB64F')";}
			} //fin si encontro persona
			$rscnpersona->close();
			//if($dni == 27929083){ var_dump($strsqlpersona); exit(); }
			mysqli_query($link,$strsqlpersona) or die("Query: $strsqlpersona <br />Error: ".mysqli_error($link));
			return $idpersona;
		}else{ return 0; }
	} //fin encontrado reniec

}


function busca_ws_rq_codpersona($codpersonaRQ,$idusuario, $idsesion, $dnirecibido){
$servicioRQ="http://192.168.11.31:80/ws_personas_rq-ant/WS_persona_rq_ant?wsdl"; //url del servicio
$parametros=array(); //parametros de la llamada
$parametros['vUsuario']="11232030ES";
$parametros['vClave']="Edison831.1";
$parametros['vCodPer']=$codpersonaRQ;//45689036 4811076  4863308 (tiene 4 rq)
$client = new SoapClient($servicioRQ, $parametros);
$xmlRQ = $client->consultaRq($parametros); //Nombre del metodo de RQ llamado consultaRq
$contrq=0;
$apemat=$xmlRQ->return->cabecera->apeMat;
$apepat=$xmlRQ->return->cabecera->apePat;
$nombre=$xmlRQ->return->cabecera->nombre;
$edad=$xmlRQ->return->cabecera->edad;
$fechaNacimiento=$xmlRQ->return->cabecera->fec_nac;
$lugarNac=$xmlRQ->return->cabecera->lugarNac;
$nombrecompleto=$xmlRQ->return->cabecera->nomCompleto;
$madre=$xmlRQ->return->cabecera->nomMadre;
$padre=$xmlRQ->return->cabecera->nomPadre;
$tipodoc=$xmlRQ->return->cabecera->tipoDoc;
$numdoc=$xmlRQ->return->cabecera->numDoc;
$edad = (int) $edad;
$link = Conectarse();
$strsqlpersonarq= 'INSERT INTO personarq (codpersona,apepat, apemat, nombre, edad,fechanac,lugarnac,nombrecompleto,nombrepadre,nombremadre,tipodoc,numdoc, usuario, resultado, sesionid, otrodoc)
	VALUES ("'.$codpersonaRQ.'", "'.$apepat.'", "'.$apemat.'", "'.$nombre.'",'. $edad.',"'.$fechaNacimiento.'","'.$lugarNac.'","'.$nombrecompleto.'","'.$padre.'", "'.$madre.'","'.$tipodoc.'", "'.$dnirecibido.'", '.$idusuario.', "RQ", "'.$idsesion.'", "'.$numdoc.'")';
mysqli_query($link,$strsqlpersonarq) or die("Query: $strsqlpersonarq <br /> ".mysqli_error($link));
//var_dump($strsqlpersonarq); exit();
$idpersonarq=mysqli_insert_id($link);

if($xmlRQ->return->detalle->situacion<>NULL){
	$autjud=$xmlRQ->return->detalle->detalleRQ->autoridadJudicial;
	$motivolarga=$xmlRQ->return->detalle->detalleRQ->motivoDescLar;
	$reqFecDoc=$xmlRQ->return->detalle->detalleRQ->reqFecDoc;
	$reqFecReg=$xmlRQ->return->detalle->detalleRQ->reqFecReg;
	$reqLugAut=$xmlRQ->return->detalle->detalleRQ->reqLugAut;
	$reqNumAut=$xmlRQ->return->detalle->detalleRQ->reqNumAut;
	$reqNumDoc=$xmlRQ->return->detalle->detalleRQ->reqNumDoc;
	$reqTipoDocName=$xmlRQ->return->detalle->detalleRQ->reqTipoDocName;
	$tipo=$xmlRQ->return->detalle->detalleRQ->tipo;
	$lugarauto=$xmlRQ->return->detalle->lugarAuto;
	$motivo=$xmlRQ->return->detalle->motivo;
	$nomcomp=$xmlRQ->return->detalle->nomComp;
	$situacion=$xmlRQ->return->detalle->situacion;
	$tipodoc=$xmlRQ->return->detalle->tipoDoc;

	$sentenciaMYSQL= 'INSERT INTO personarqdetalle (idPersonaRQ,autoridadjudicial, motivolarga,fechadocumento,fecharegistroRQ,lugarautoridad, numautoridadRQ,numDocumentoRQ,tipodocumentoRQ, tipoRQ, lugarautoridadcorta, motivocorta, nombrecompleto, situacion,tipodoccorta)
			VALUES ("'.$idpersonarq.'", "'.$autjud.'", "'.$motivolarga.'", "'.$reqFecDoc.'", "'.$reqFecReg.'","'.$reqLugAut.'","'.$reqNumAut.'","'.$reqNumDoc.'","'.$reqTipoDocName.'", "'.$tipo.'","'.$lugarauto.'", "'.$motivo.'","'.$nomcomp.'","'.$situacion.'","'.$tipodoc.'")';
	mysqli_query($link,$sentenciaMYSQL) or die("Query: $sentenciaMYSQL <br />Error: ".mysqli_error($link));
}else{ //sino xml situacion
	$sw='TRUE'; $i=0;
	while($sw='TRUE')
	{
		if($xmlRQ->return->detalle[$i]->situacion<>NULL)
		{
			$autjud=$xmlRQ->return->detalle[$i]->detalleRQ->autoridadJudicial;
			$motivolarga=$xmlRQ->return->detalle[$i]->detalleRQ->motivoDescLar;
			$reqFecDoc=$xmlRQ->return->detalle[$i]->detalleRQ->reqFecDoc;
			$reqFecReg=$xmlRQ->return->detalle[$i]->detalleRQ->reqFecReg;
			$reqLugAut=$xmlRQ->return->detalle[$i]->detalleRQ->reqLugAut;
			$reqNumAut=$xmlRQ->return->detalle[$i]->detalleRQ->reqNumAut;
			$reqNumDoc=$xmlRQ->return->detalle[$i]->detalleRQ->reqNumDoc;
			$reqTipoDocName=$xmlRQ->return->detalle[$i]->detalleRQ->reqTipoDocName;
			$tipo=$xmlRQ->return->detalle[$i]->detalleRQ->tipo;
			$lugarauto=$xmlRQ->return->detalle[$i]->lugarAuto;
			$motivo=$xmlRQ->return->detalle[$i]->motivo;
			$nomcomp=$xmlRQ->return->detalle[$i]->nomComp;
			$situacion=$xmlRQ->return->detalle[$i]->situacion;
			$tipodoc=$xmlRQ->return->detalle[$i]->tipoDoc;
			$sentenciaMYSQL= 'INSERT INTO personarqdetalle (idPersonaRQ,autoridadjudicial, motivolarga,fechadocumento,fecharegistroRQ,lugarautoridad, numautoridadRQ,numDocumentoRQ,tipodocumentoRQ, tipoRQ, lugarautoridadcorta, motivocorta, nombrecompleto, situacion,tipodoccorta)
				VALUES ("'.$idpersonarq.'", "'.$autjud.'", "'.$motivolarga.'", "'.$reqFecDoc.'", "'.$reqFecReg.'","'.$reqLugAut.'","'.$reqNumAut.'","'.$reqNumDoc.'","'.$reqTipoDocName.'", "'.$tipo.'","'.$lugarauto.'", "'.$motivo.'","'.$nomcomp.'", "'.$situacion.'","'.$tipodoc.'")';
			mysqli_query($link,$sentenciaMYSQL) or die("Query: $sentenciaMYSQL <br />Error: ".mysqli_error($link));
			$i++;
		}else{  //sino xml situacion array
			$sw='FALSE'; 
			break;
		} //fin situacion array
	} //fin while array situacion
} //fin situacion
}

function busca_ws_ant_persona($codpersonaRQ, $idusuario, $idsesion, $dnirecibido)
{
$servicio="http://192.168.11.31:80/ws_personas_rq-ant/WS_persona_rq_ant?wsdl"; //url del servicio
$parametros=array(); //parametros de la llamada
$parametros['vUsuario']="11232030ES";
$parametros['vClave']="Edison831.1";
$parametros['vCodPer']=$codpersonaRQ;//45689036 4811076  4863308 (tiene 4 rq)
$client = new SoapClient($servicio, $parametros);
$xmlANT = $client->consultaAnt($parametros);

$contant=0;
$fechaNacimiento=$xmlANT->return->cabecera->fec_nac;
$lugarNac=$xmlANT->return->cabecera->lugar_nac;
$nombrecompleto=$xmlANT->return->cabecera->nomCompleto;
$madre=$xmlANT->return->cabecera->nomMadre;
$padre=$xmlANT->return->cabecera->nomPadre;
$tipodoc=$xmlANT->return->cabecera->tipoDoc;
$numdoc=$xmlANT->return->cabecera->numDoc;

$link = Conectarse();
$fnac=substr($fec_nac,6,4)+"-"+substr($fec_nac, 3,2)+"-"+substr($fec_nac,0,2);
$sentenciaMYSQL= 'INSERT INTO personarq (codpersona, fechanac, lugarnac, nombrecompleto, nombrepadre, nombremadre,tipodoc,numdoc, usuario, resultado, sesionid, otrodoc)
		VALUES ("'.$codpersonaRQ.'", "'.$fechaNacimiento.'","'.$lugarNac.'","'.$nombrecompleto.'","'.$padre.'", "'.$madre.'","'.$tipodoc.'", "'.$dnirecibido.'", '.$idusuario.',"AN", "'.$idsesion.'", "'.$numdoc.'")';
mysqli_query($link,$sentenciaMYSQL) or die("Query: $sentenciaMYSQL <br /> ".mysqli_error($link));
$idpersonaant=mysqli_insert_id($link);
if($xmlANT->return->detalle->est<>NULL){
	$autjud=$xmlANT->return->detalle->detalleANT->autorJudicial;
	$autpol=$xmlANT->return->detalle->detalleANT->autorPol;
	$docfor=$xmlANT->return->detalle->detalleANT->docFormulado;
	$fecdoc=$xmlANT->return->detalle->detalleANT->fecDoc;
	$lugaut=$xmlANT->return->detalle->detalleANT->lugarAutor;
	$numaut=$xmlANT->return->detalle->detalleANT->numAutor;
	$numdoc=$xmlANT->return->detalle->detalleANT->numDoc;
	$numdocf=$xmlANT->return->detalle->detalleANT->numDocForm;
	$numreg=$xmlANT->return->detalle->detalleANT->numReg;
	$est=$xmlANT->return->detalle->est;
	$motivo=$xmlANT->return->detalle->motivo;
	$tipodoc=$xmlANT->return->detalle->tipDocFo;

	$sentenciaMYSQL= 'INSERT INTO personaantdetalle (idPersonaANT,autoridadjudicial, autoridadpolicial,docformulado,fecdoc, lugarautoridad, numautoridad,numdocumento,numdocform,numreg, estado, motivo,tipodocform,nombrecompleto)
		VALUES ("'.$idpersonaant.'", "'.$autjud.'", "'.$autpol.'", "'.$docfor.'", "'.$fecdoc.'","'.$lugaut.'","'.$numaut.'","'.$numdoc.'","'.$numdocf.'", "'.$numreg.'","'.$est.'", "'.$motivo.'","'.$tipodoc.'","'.$nombrecompleto.'")';
	mysqli_query($link,$sentenciaMYSQL) or die("Query: $sentenciaMYSQL <br />Error: ".mysqli_error($link));
}else{ //sino xml situacion
		$sw='TRUE'; $i=0;
		while($sw='TRUE')
		{
			if($xmlANT->return->detalle[$i]->est<>NULL)
			{
				$autjud=$xmlANT->return->detalle[$i]->detalleANT->autorJudicial;
				$autpol=$xmlANT->return->detalle[$i]->detalleANT->autorPol;
				$docfor=$xmlANT->return->detalle[$i]->detalleANT->docFormulado;
				$fecdoc=$xmlANT->return->detalle[$i]->detalleANT->fecDoc;
				$lugaut=$xmlANT->return->detalle[$i]->detalleANT->lugarAutor;
				$numaut=$xmlANT->return->detalle[$i]->detalleANT->numAutor;
				$numdoc=$xmlANT->return->detalle[$i]->detalleANT->numDoc;
				$numdocf=$xmlANT->return->detalle[$i]->detalleANT->numDocForm;
				$numreg=$xmlANT->return->detalle[$i]->detalleANT->numReg;
				$est=$xmlANT->return->detalle[$i]->est;
				$motivo=$xmlANT->return->detalle[$i]->motivo;
				$tipodoc=$xmlANT->return->detalle[$i]->tipDocFo;

				$sentenciaMYSQL= 'INSERT INTO personaantdetalle (idPersonaANT,autoridadjudicial, autoridadpolicial,docformulado,fecdoc, lugarautoridad, numautoridad,numdocumento,numdocform, numreg, estado, motivo,tipodocform,nombrecompleto)
			VALUES ("'.$idpersonaant.'", "'.$autjud.'", "'.$autpol.'", "'.$docfor.'", "'.$fecdoc.'","'.$lugaut.'","'.$numaut.'","'.$numdoc.'","'.$numdocf.'", "'.$numreg.'","'.$est.'", "'.$motivo.'","'.$tipodoc.'","'.$nombrecompleto.'")';

				//var_dump($sentenciaMYSQL);
				mysqli_query($link,$sentenciaMYSQL) or die("Query: $sentenciaMYSQL <br />Error: ".mysqli_error($link));
				$i++;
			}else{  //sino xml situacion array
				$sw='FALSE'; 
				break;
			} //fin situacion array
		} //fin while array situacion
	//} //fin situacion
}
return $idpersonaant;
} 

?>
