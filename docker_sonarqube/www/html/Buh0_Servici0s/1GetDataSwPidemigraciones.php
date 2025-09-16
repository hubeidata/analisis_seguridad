<?php

/*if($_SERVER["HTTPS"] != "on"){ //obligar a usar https
    header("Location: https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]);
    exit();
}*/


include('conexion.inc.php');
include('funciones.php');

//header('Access-Control-Allow-Origin: *');	
header('Content-Type: application/json');
header("Access-Control-Allow-Methods: POST");


$ConectDirin  = Conectarse_dirin();
$linkEntidades = Conectarse();
$linkReferencias = Conectarse_ref();







if($_SERVER['REQUEST_METHOD'] === 'POST'){
  	$headers = apache_request_headers();
	$apiKey=$headers['x-api-key'];
	$idapp=$headers['idapp'];
	$method=$headers['method'];
	$isApiKey=GetApiKey($apiKey,$ConectDirin);

	if($isApiKey){

		if($idapp!=""){
		  
		    if($method=="GETRENIEC_MAYOR"){//METODO RENIEC
					$dato=file_get_contents('php://input');
					$requestJson=json_decode($dato);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$dniRecibido=$requestJson->dniRecibido;
					$idRef=$requestJson->idRef;
					$swMetodo="RENIEC_DNI_MAYORES";//para insertar en bd, no mucha importancia
				
				//validar request
				
				   if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){

					//Validar Token
					if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
						
						//GuardarAuditoria
						guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);
						//MostrarData
						GetDataReniecMayor($dniRecibido,$cip_usu);	
					

					}else{
					 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED121');	
					echo json_encode($dataError);exit;
					}
				   }else{
				    $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED222');	
				    echo json_encode($dataError);exit;
				   }
			
		    }else if($method=="GETRQ"){//METODO RQ
					//$idapp=$_REQUEST['idapp'];
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$dniRecibido=$requestJson->dniRecibido;
					$idRef=$requestJson->idRef;
					$swMetodo="RQ_MAYORES";//para insertar en bd, no mucha importancia

					//validar request
					if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){
						//$dataError=array('stateResponse'=>'402','description'=>'En mantenimiento');	
						//echo json_encode($dataError);exit;//error token

						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);
							//MostrarData
							GetRqPersona($dniRecibido);	
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}
		    }else if($method=="GETANTECEDENTES"){//METODO ATENCEDENTES
			     	//$idapp=$_REQUEST['idapp'];
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$dniRecibido=$requestJson->dniRecibido;
					$idRef=$requestJson->idRef;
					$swMetodo="ANTECEDENTES";//para insertar en bd, no mucha importancia

					//validar request
					if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);
							//MostrarData
							GetAntecedentesPersona($dniRecibido);
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}

		    }else if($method=="REFPI3"){//METODO PI3
		    	
		    		//$idapp=$_REQUEST['idapp'];
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$dniRecibido=$requestJson->dniRecibido;
					$idRef=$requestJson->idRef;
					$swMetodo="REFPI3";

					//validar request
					if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);

							//MostrarData
							
							//GetReferenciasPI3($dniRecibido, $cip_usu,$linkEntidades,$linkReferencias,$ConectDirin);
							$arra=buscar_registros_pi3($dniRecibido, $cip_usu,$linkEntidades,$linkReferencias,$ConectDirin);
							if($arra!=0){
								$dataSuccess=array('stateResponse'=>'0','description'=>'RESPONSE','data'=>$arra);
								echo json_encode($dataSuccess);exit;
							}else{
									$dataError=array('stateResponse'=>'1','description'=>'RESPONSE EMPTY');	
									echo json_encode($dataError);exit;//respuesta vacia
							}
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}
		    }else if($method=="MTCMETODO"){
		    		//$idapp=$_REQUEST['idapp'];
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$dniRecibido=$requestJson->dniRecibido;
					$idRef=$requestJson->idRef;
					$swMetodo="MTCMETODO";

					//validar request
					if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);

							//MostrarData
							
							GetDataMtc($dniRecibido);
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}
		    }else if($method=="MIGRACIONES"){
		    		//$idapp=$_REQUEST['idapp'];
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$dniRecibido=$requestJson->dniRecibido;
					$idRef=$requestJson->idRef;
					$swMetodo="MIGRACIONES";

					//validar request
					if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);

							//MostrarData
							
							GetDataMigraciones($dniRecibido);
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}

		    }else if($method=="SUNARPM"){
		    		//$idapp=$_REQUEST['idapp'];
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);

					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$nom=$requestJson->nom;
					$pat=$requestJson->pat;
					$mat=$requestJson->mat;
					$idRef=$requestJson->idRef;
					$swMetodo="SUNARPMETODO";
					$concat="$nom $pat $mat";

					//validar request
					if($cip_usu!="" && $token!="" && $nom!="" && $idRef!="" && $pat!="" && $mat!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$concat,$swMetodo,$idapp,$idRef,$ConectDirin);

							//MostrarData
							
							GetDataSunarp($nom,$pat,$mat);
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}

		    }else if($method=="RENIECMENORES"){
		    		//$idapp=$_REQUEST['idapp'];
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$dniRecibido=$requestJson->dniRecibido;
					$idRef=$requestJson->idRef;
					$swMetodo="RENIEC_DNI_MENORES";

					//validar request
					//var_dump($cip_usu);
					if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){

						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);


							//MostrarData
							GetDataReniecMenor($dniRecibido,$cip_usu,$linkEntidades);
							
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}
		    }else if($method=="RENIEC_NOMBRES_MAYORES"){
		    		//$idapp=$_REQUEST['idapp'];
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);

					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$nom=$requestJson->nom;
					$pat=$requestJson->pat;
					$mat=$requestJson->mat;
					$idRef=$requestJson->idRef;
					$swMetodo="RENIEC_NOMBRES_MAYORES";
					$concat="$nom $pat $mat";

					//validar request
					if($cip_usu!="" && $token!="" && $nom!="" && $idRef!="" && $pat!="" && $mat!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$concat,$swMetodo,$idapp,$idRef,$ConectDirin);

							//MostrarData
							GetNombresReniecMayores($nom,$pat,$mat);
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}
		    }else if($method=="GETMASPOL"){
		    		$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
                                       
					$token=$requestJson->token;
                                      
					$dniRecibido=$requestJson->dniRecibido;
					$idRef=$requestJson->idRef;
					$swMetodo="GETMASPOLM";


					//validar request
					if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){
                                           

						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);


							//MostrarData
							GetMaspol($dniRecibido);
							
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED1');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED2');	
						echo json_encode($dataError);exit;//error body
					}


		    }else if($method=="GETNOMBRESMENOR"){
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$nom=$requestJson->nom;
					$pat=$requestJson->pat;
					$mat=$requestJson->mat;
					$idRef=$requestJson->idRef;
					$swMetodo="GETNOMBRESMENOR";
					$concat="$nom $pat $mat";

					//validar request
					if($cip_usu!="" && $token!="" && $nom!="" && $idRef!="" && $pat!="" && $mat!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$concat,$swMetodo,$idapp,$idRef,$ConectDirin);


							//MostrarData
							GetNombresMenores($nom,$pat,$mat);
							
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}


		    }else if($method=="GETINTERPOL"){
		    		$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$nom=$requestJson->nom;
					$ape=$requestJson->ape;
					$swMetodo="GETINTERPOL";

					//validar request
					if($cip_usu!="" && $token!="" && $nom!=""  && $ape!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
						
							//MostrarData
							GetDataInterpol($nom,$ape);
							
							
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}
		    }else if($method=="GETRQVEHICULO"){
		    		$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$placa=$requestJson->placa;
					$idRef=$requestJson->idRef;
					$swMetodo="GETRQVEHICULO";

					//validar request
					if($cip_usu!="" && $token!="" && $placa!="" && $idRef!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$placa,$swMetodo,$idapp,$idRef,$ConectDirin);


							//MostrarData
							GetRqVehiculo($placa);
							
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}


		    }else if($method=="SUNARPVEHICULO"){
		    		$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$placa=$requestJson->placa;
					$idRef=$requestJson->idRef;
					$swMetodo="GETSUNARPVEHICULO";

					//validar request
					if($cip_usu!="" && $token!="" && $placa!="" && $idRef!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$placa,$swMetodo,$idapp,$idRef,$ConectDirin);


							//MostrarData
							GetSunarpVehiculoData($placa);
							
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}
		    }else if($method=="GETRENIEC_OTROS"){
				$dato=file_get_contents('php://input');
				$requestJson=json_decode($dato);
				$cip_usu=$requestJson->cip_usu;
				$dniRecibido=$requestJson->dniRecibido;
				if($cip_usu != "" && $dniRecibido != ""){
					GetDataReniecMayor($dniRecibido,$cip_usu);
				}else{
					$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
				    echo json_encode($dataError);exit;
				}

			}else if($method=="GETMASPOL_OTROS"){
				

				$bodyJson=file_get_contents('php://input');
				$requestJson=json_decode($bodyJson);
				$cip_usu=$requestJson->cip_usu;
				$dniRecibido=$requestJson->dniRecibido;
				// $idRef=$requestJson->idRef;
				// $swMetodo="GETMASPOLM";
				if($cip_usu != "" && $dniRecibido != ""){
				
					//MostrarData
					GetMaspol($dniRecibido);
							
				}else{
					$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
					echo json_encode($dataError);exit;//error body
				}

			}else if($method == "SUNARP_PLACA_NACIONAL"){
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$placa=$requestJson->placa;
					$idRef=$requestJson->idRef;
					$swMetodo="SUNARP_PLACA_NACIONAL";

					//validar request
					if($cip_usu!="" && $token!="" && $placa!="" && $idRef!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$placa,$swMetodo,$idapp,$idRef,$ConectDirin);


							//MostrarData
							GetSunarpVehiculoNacional($placa);
						}else{
							 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}
					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}
			}else if($method == "MASPE_COMPLETO_DIRREHUM"){
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$cip_ref=$requestJson->cip;
					$idRef=$requestJson->idRef;
					$swMetodo="MASPE_COMPLETO_DIRREHUM";

					//validar request
					if($cip_usu!="" && $token!="" && $cip_ref!="" && $idRef!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$cip_ref,$swMetodo,$idapp,$idRef,$ConectDirin);

							//MostrarData
							GetMaspeCompletoDirrehum($cip_ref,$cip_usu);
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}
					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error body
					}


			}else if($method=="GETSIDPOL"){
				$dato=file_get_contents('php://input');
				$requestJson=json_decode($dato);
				$cip_usu=$requestJson->cip_usu;
				$token=$requestJson->token;
				$dniRecibido=$requestJson->dniRecibido;
				$idRef=$requestJson->idRef;
				$swMetodo="SIDPOL";//para insertar en bd, no mucha importancia

				//validar request
				if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){
					//Validar Token
					if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp)){

						//GuardarAuditoria
						guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);
						//MostrarData
						GetDataSidpol($dniRecibido);



					}else{
						$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');
						echo json_encode($dataError);exit;
					}
				}else{
					$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');
					echo json_encode($dataError);exit;
				}

			}

			else{
		    	$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	//cerradno metodos
		    	echo json_encode($dataError);exit;
		    }




		}else{
				if($method == 'MASPE_APP_DIRREHUM'){
					$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					if($cip_usu!=""){
							//MostrarData
							GetMaspeCompletoDirrehum($cip_usu,$cip_usu);
					}
				}else{
					  $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	//IDAPP
			    echo json_encode($dataError);exit;
				}
		}

	}else{
				$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	//APIKEY
			    echo json_encode($dataError);exit;
	}

}else{
		if(isset($_GET['dni_rq_elecciones'])){
			$dni = $_GET['dni_rq_elecciones'];
			GetRqPersona($dni);exit;
		}
	  $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');//Not Method POST	
	  echo json_encode($dataError);exit;
}







	
/*
* INICIO DE METODOS DE RESPUESTA
*/
function GetDataReniecMayor($vdniRecibido,$vcip_usu){
	$servicio="http://192.168.10.44:7001/ServicioReniecImpl/ServicioReniecImplService?wsdl";
	$parametros=array();
	$parametros['clienteUsuario']="PNP_DIRIN";
	$parametros['clienteClave']="WTds9Vk9";
	$parametros['servicioCodigo']="WS_RENIEC_MAY_MEN";
	$parametros['clienteSistema']="pi3";
	$parametros['clienteIp']="192.168.1.1";
	$parametros['clienteMac']="AB:CD:DC";
	$parametros['dniAutorizado']="43016848";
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

function GetRqPersona($vdniRecibido){
	//80575968 80084514 80062265 80024584 80004982 75347267 15852776  09718806
	$servicio="http://192.168.11.31:80/ServicioWsEsinpol/ServicioWsEsinpolService?wsdl"; //url del servicio

	//$servicio=""; //url del servicio//aqui se borro por falla en rq 
	$parametros=array();

	$parametros['clienteUsuario']="PNP_DIRIN";
	$parametros['clienteClave']="WTds9Vk9";
	$parametros['servicioCodigo']="WS_REQ_ANT_INT";
	$parametros['clienteSistema']="pi3";
	$parametros['clienteIp']="192.168.1.1";

	$parametros['clienteMac']="AB:CD:DC";
	$parametros['tipoDocUserClieFin']="1";
	$parametros['nroDocUserClieFin']="123456";
	$parametros['inPersonaNroDoc']=$vdniRecibido;


	$clientRQ = new SoapClient($servicio, $parametros);

	$xmlRQ = $clientRQ->consultar_personas_nro_doc($parametros);
	$rptaPersona=$xmlRQ->respuestaPersona->codigoMensaje;

	if($rptaPersona=='17'){//no se encontro registro de su dni
		$estado=array('stateResponse'=>'1',
		'description'=>'Esta persona no tiene RQ');
		echo json_encode($estado);exit;

	}else{// tiene codigo, evaluar si tiene mas de 1 codigo, implementar logica y buscar si tiene rq
		
		$arraycodigo=$xmlRQ->respuestaPersona->listaPersona;

		if(count($arraycodigo)<2){// cuando tiene 01 codigo la persona
			$codpersonaRQ=$arraycodigo->codigoPersona;
		
			
			if(strlen($codpersonaRQ)>0){//ok su codigo
				$serviciodetRQ="http://192.168.11.31:80/ServicioWsEsinpol/ServicioWsEsinpolService?wsdl";
				$parametros1=array();
				$parametros1['clienteUsuario']="PNP_DIRIN";
				$parametros1['clienteClave']="WTds9Vk9";
				$parametros1['servicioCodigo']="WS_REQ_ANT_INT";
				$parametros1['clienteSistema']="pi3";
				$parametros1['clienteIp']="192.168.1.1";

				$parametros1['clienteMac']="AB:CD:DC";
				$parametros1['tipoDocUserClieFin']="1";
				$parametros1['nroDocUserClieFin']="123456";
				$parametros1['inCodigoPersona']="$codpersonaRQ";

				$clientdet = new SoapClient($serviciodetRQ, $parametros1);
				
				$xmldetRQ = $clientdet->consultar_requisitorias($parametros1);
				


				if($xmldetRQ->respuestaRequisitoria->codigoMensaje!="00"){
				$estado=array('stateResponse'=>'1',
				'cantcodigo'=>'1',
	      			'descripcion'=>'Esta persona no tiene RQ');
				echo json_encode($estado);exit;
				
		}

				//var_dump($xmldetRQ->respuestaRequisitoria->listaRequisitoria);exit;
				if(is_array($xmldetRQ->respuestaRequisitoria->listaRequisitoria)){//08774976 ok
				      $estado=array('stateResponse'=>'0',
				      'cant_canti'=>count($xmldetRQ->respuestaRequisitoria->listaRequisitoria),	
				      'descripcion'=>'OK DNI, OK REQUISITORIA',
					'cantcodigo'=>'1',
					'detalle'=>$xmldetRQ->respuestaRequisitoria->listaRequisitoria);
				echo json_encode($estado);exit;
				
		}

				if(is_object($xmldetRQ->respuestaRequisitoria->listaRequisitoria)){//80815279 ok
				      $estado=array('stateResponse'=>'1',
				      'cant_canti'=>'1',
				      'descripcion'=>'OK DNI, OK REQUISITORIA',
					'cantcodigo'=>'1',
					'detalle'=>$xmldetRQ->respuestaRequisitoria->listaRequisitoria);
				echo json_encode($estado);exit;
				
		}
			}else{//error con el codigo
				$estado=array('stateResponse'=>'2',
				'descripcion'=>'Esta persona no tiene RQ');
				echo json_encode($estado);
				
			}
		}else{//mas de dos codigos
			$arrayCargado=array();
		
		for($i=0;$i<count($arraycodigo);$i++){
			if(strlen($arraycodigo[$i]->codigoPersona)>0){//ok su codigo

				$serviciodetRQ="http://192.168.11.31:80/ServicioWsEsinpol/ServicioWsEsinpolService?wsdl";
				$parametros1=array();
				$parametros1['clienteUsuario']="PNP_DIRIN";
				$parametros1['clienteClave']="WTds9Vk9";
				$parametros1['servicioCodigo']="WS_REQ_ANT_INT";
				$parametros1['clienteSistema']="pi3";
				$parametros1['clienteIp']="192.168.1.1";

				$parametros1['clienteMac']="AB:CD:DC";
				$parametros1['tipoDocUserClieFin']="1";
				$parametros1['nroDocUserClieFin']="123456";
				$parametros1['inCodigoPersona']=$arraycodigo[$i]->codigoPersona;

				$clientdet = new SoapClient($serviciodetRQ, $parametros1);
				
				$xmldetRQ = $clientdet->consultar_requisitorias($parametros1);

				if($xmldetRQ->respuestaRequisitoria->listaRequisitoria==null){//evaluar si tiene RQ o no por codigo
								   
				}else{
				   $arrayCargado[]=$xmldetRQ->respuestaRequisitoria->listaRequisitoria;
				}
				
				
			}

		}//fin for

			if(count($arrayCargado)>0){//ok
				$estado=array(
				'stateResponse'=>'0',
				'descripcion'=>'ok rq',
				'cantcodigo'=>'>1',
				'detalle'=>$arrayCargado);
				echo json_encode($estado);exit;
				
			}else{
				
				$estado=array('stateResponse'=>'1',
			      	'descripcion'=>'Esta persona no tiene RQ');
				echo json_encode($estado);exit;
				
				
			}
		}
	}

}


function GetAntecedentesPersona($vdniRecibido){
	//$servicio="http://192.168/ServicioWsEsinpol/ServicioWsEsinpolService?wsdl"; //url del servicio
	$servicio="http://192.168.11.31:80/ServicioWsEsinpol/ServicioWsEsinpolService?wsdl"; //url del servicio

	$parametros=array();

	$parametros['clienteUsuario']="PNP_DIRIN";
	$parametros['clienteClave']="WTds9Vk9";
	$parametros['servicioCodigo']="WS_REQ_ANT_INT";
	$parametros['clienteSistema']="pi3";
	$parametros['clienteIp']="192.168.1.1";

	$parametros['clienteMac']="AB:CD:DC";
	$parametros['tipoDocUserClieFin']="1";
	$parametros['nroDocUserClieFin']="123456";
	$parametros['inPersonaNroDoc']=$vdniRecibido;


	$clientRQ = new SoapClient($servicio, $parametros);

	$xmlRQ = $clientRQ->consultar_personas_nro_doc($parametros);
	$rptaPersona=$xmlRQ->respuestaPersona->codigoMensaje;

	

	if($rptaPersona=='17'){//no se encontro registro de su dni
		$estado=array('stateResponse'=>'1',
		'description'=>'Esta persona no tiene Ant');
		echo json_encode($estado);exit;

	}else{// tiene codigo, evaluar si tiene mas de 1 codigo, implementar logica y buscar si tiene rq
		
		$arraycodigo=$xmlRQ->respuestaPersona->listaPersona;

		if(count($arraycodigo)<2){// cuando tiene 01 codigo la persona
			$codpersonaRQ=$arraycodigo->codigoPersona;
		
			
			if(strlen($codpersonaRQ)>0){//ok su codigo
				//$serviciodetRQ="http://192.168:80/ServicioWsEsinpol/ServicioWsEsinpolService?wsdl";
				$serviciodetRQ="http://192.168.11.31:80/ServicioWsEsinpol/ServicioWsEsinpolService?wsdl";
				
				$parametros1=array();
				//$parametros1['clienteUsuario']="PNP_DIRIN";

				$parametros1['clienteUsuario']="PNP";
				$parametros1['clienteClave']="WTds9Vk9";
				$parametros1['servicioCodigo']="WS_REQ_ANT_INT";
				$parametros1['clienteSistema']="pi3";
				$parametros1['clienteIp']="192.168.1.1";

				$parametros1['clienteMac']="AB:CD:DC";
				$parametros1['tipoDocUserClieFin']="1";
				$parametros1['nroDocUserClieFin']="123456";
				$parametros1['inCodigoPersona']="$codpersonaRQ";

				$clientdet = new SoapClient($serviciodetRQ, $parametros1);
				
				$xmldetRQ = $clientdet->consultar_antecedentes($parametros1);
				


				if($xmldetRQ->respuestaAntecedente->codigoMensaje!="00"){
				$estado=array('stateResponse'=>'1',
				'cantcodigo'=>'1',
	      			'descripcion'=>'Esta persona no tiene RQ');
				echo json_encode($estado);exit;
				
		}

				//var_dump($xmldetRQ->respuestaRequisitoria->listaRequisitoria);exit;
				if(is_array($xmldetRQ->respuestaAntecedente->listaAntecedente)){//08774976 ok
				      $estado=array('stateResponse'=>'0',
				      'cant_canti'=>count($xmldetRQ->respuestaAntecedente->listaAntecedente),	
				      'descripcion'=>'OK DNI, OK REQUISITORIA',
					'cantcodigo'=>'1',
					'detalle'=>$xmldetRQ->respuestaAntecedente->listaAntecedente);
				echo json_encode($estado);exit;
				
		}

				if(is_object($xmldetRQ->respuestaAntecedente->listaAntecedente)){//80815279 ok
				      $estado=array('stateResponse'=>'1',
				      'cant_canti'=>'1',
				      'descripcion'=>'OK DNI, OK REQUISITORIA',
					'cantcodigo'=>'1',
					'detalle'=>$xmldetRQ->respuestaAntecedente->listaAntecedente);
				echo json_encode($estado);exit;
				
		}
			}else{//error con el codigo
				$estado=array('stateResponse'=>'2',
				'descripcion'=>'Esta persona no tiene RQ');
				echo json_encode($estado);
				
			}
		}else{//mas de dos codigos
			$arrayCargado=array();
		
		for($i=0;$i<count($arraycodigo);$i++){
			if(strlen($arraycodigo[$i]->codigoPersona)>0){//ok su codigo

				$serviciodetRQ="http://192.168.11.31:80/ServicioWsEsinpol/ServicioWsEsinpolService?wsdl";
				$parametros1=array();
				$parametros1['clienteUsuario']="PNP_DIRIN";
				$parametros1['clienteClave']="WTds9Vk9";
				$parametros1['servicioCodigo']="WS_REQ_ANT_INT";
				$parametros1['clienteSistema']="pi3";
				$parametros1['clienteIp']="192.168.1.1";

				$parametros1['clienteMac']="AB:CD:DC";
				$parametros1['tipoDocUserClieFin']="1";
				$parametros1['nroDocUserClieFin']="123456";
				$parametros1['inCodigoPersona']=$arraycodigo[$i]->codigoPersona;

				$clientdet = new SoapClient($serviciodetRQ, $parametros1);
				
				$xmldetRQ = $clientdet->consultar_antecedentes($parametros1);

				if($xmldetRQ->respuestaAntecedente->listaAntecedente==null){//evaluar si tiene RQ o no por codigo
								   
				}else{
				   $arrayCargado[]=$xmldetRQ->respuestaAntecedente->listaAntecedente;
				}
				
				
			}

		}//fin for

			if(count($arrayCargado)>0){//ok
				$estado=array(
				'stateResponse'=>'0',
				'descripcion'=>'ok Ant',
				'cantcodigo'=>'>1',
				'detalle'=>$arrayCargado);
				echo json_encode($estado);exit;
				
			}else{
				
				$estado=array('stateResponse'=>'1',
			      	'descripcion'=>'Esta persona no tiene Ant');
				echo json_encode($estado);exit;
				
				
			}
		}
	}
}

function GetDataMtc($vdniRecibido){
	$servicio="http://192.168.11.31:80/ServicioPideMTCLicenciaConducirImpl/WSPideMTCLicenciaConducir?wsdl";
	$parametros=array();

	$parametros['autenticacion']['clienteUsuario']="PNP_DIRIN";
	$parametros['autenticacion']['clienteClave']="WTds9Vk9";
	$parametros['autenticacion']['servicioCodigo']="WS_PIDE_MTC_DATOS_LICENCIA_CONDUCIR";
	$parametros['autenticacion']['tipoDocUserClieFin']="1";
	$parametros['autenticacion']['nroDocUserClieFin']="123456";
	$parametros['autenticacion']['clienteSistema']="pi3";
	$parametros['autenticacion']['clienteIp']="192.168.1.1";
	$parametros['autenticacion']['clienteMac']="AB:CD:DC";


	$parametros['consulta']['sNroDocumento']="$vdniRecibido";
	$parametros['consulta']['iTipoDocumento']="2";

	$client = new SoapClient($servicio, $parametros);

	$xml=$client->getDatosLicenciaConducir($parametros);

	echo json_encode($xml->licenciaConducirResult);exit;
}
function GetDataMigraciones($vdniRecibido){
	$servicio="http://172.31.1.168:7013/MigracionesControllerImpl/MigracionesController?wsdl";
	$parametros=array();

	$parametros['autenticacion']['clienteUsuario']="PNP_DIRIN";
	$parametros['autenticacion']['clienteClave']="12345678";
	$parametros['autenticacion']['servicioCodigo']="WS_MIGRACIONES_CE";
	$parametros['autenticacion']['tipoDocUserClieFin']="1";
	$parametros['autenticacion']['nroDocUserClieFin']="391402";
	$parametros['autenticacion']['clienteSistema']="pi3";
	$parametros['autenticacion']['clienteIp']="192.168.15.22";
	$parametros['autenticacion']['clienteMac']="AB:CD:DC";


	$parametros['carneExtranjeriaBusqueda']="003587998";


	$client = new SoapClient($servicio, $parametros);

	$xml=$client->consultaMigracionesPorCarneExtranjeria($parametros);
	//var_dump($xml);

	echo json_encode($xml);exit;
}




function GetDataSunarp($vnom,$vpat,$vmat){
	$servicio="http://192.168.11.31:80/ServicioPideSunarpImpl/WSPideSunarp?wsdl";
	$parametros=array();

	$parametros['autenticacion']['clienteUsuario']="PNP_DIRIN";
	$parametros['autenticacion']['clienteClave']="WTds9Vk9";
	$parametros['autenticacion']['servicioCodigo']="WS_PIDE_SUNARP";
	$parametros['autenticacion']['tipoDocUserClieFin']="1";
	$parametros['autenticacion']['nroDocUserClieFin']="123456";
	$parametros['autenticacion']['clienteSistema']="pi3";
	$parametros['autenticacion']['clienteIp']="192.168.1.1";
	$parametros['autenticacion']['clienteMac']="AB:CD:DC";


	$parametros['consulta']['tipoParticipante']="N";
	$parametros['consulta']['apellidoPaterno']="$vpat";
	$parametros['consulta']['apellidoMaterno']="$vmat";
	$parametros['consulta']['nombres']="$vnom";

	$client = new SoapClient($servicio, $parametros);

	$xml=$client->buscarTitularidad($parametros);
	echo json_encode($xml->TitularidadResult);exit;
}


function GetDataReniecMenor($vdniRecibido,$vcip_usu,$lkentidades){
	$servicio="http://192.168.10.44:7001/ServicioReniecImpl/ServicioReniecImplService?wsdl";
	$parametros=array();
	$parametros['clienteUsuario']="PNP_DIRIN";
	$parametros['clienteClave']="WTds9Vk9";
	$parametros['servicioCodigo']="WS_RENIEC_MAY_MEN";
	$parametros['clienteSistema']="pi3";
	$parametros['clienteIp']="192.168.1.1";
	$parametros['clienteMac']="AB:CD:DC";
	$parametros['dniAutorizado']="43016848";
	$parametros['tipoDocUserClieFin']="1";
	$parametros['nroDocUserClieFin']="313131";
	$parametros['inDni']="$vdniRecibido";
	$parametros['inPioridad']="1";

	$client = new SoapClient($servicio, $parametros);
	$xml=$client->consultarDniMenor($parametros);
	
	if($xml->resultadoDniMenor->codigoMensaje=="00"){

		//Generando imagen en Base64
			$dataFotoMenor =$xml->resultadoDniMenor->foto;
			$imM = imagecreatefromstring($dataFotoMenor);
			ob_start();
			$imageFisicaM=imagejpeg($imM);
			$bin=ob_get_clean();
			$imagenB64=base64_encode($bin);	
			imagedestroy($imM);

		$rpta=array(
		'codigoMensaje'=>$xml->resultadoDniMenor->codigoMensaje,
		'descripcionMensaje'=>$xml->resultadoDniMenor->descripcionMensaje,
		'dni'=>$xml->resultadoDniMenor->dni,
		'nombres'=>$xml->resultadoDniMenor->nombres,
		'paterno'=>$xml->resultadoDniMenor->paterno,
		'materno'=>$xml->resultadoDniMenor->materno,
		'departamentoDomicilio'=>$xml->resultadoDniMenor->departamentoDomicilio,
		'provinciaDomicilio'=>$xml->resultadoDniMenor->provinciaDomicilio,
		'distritoDomicilio'=>$xml->resultadoDniMenor->distritoDomicilio,
		'localidadDomicilio'=>$xml->resultadoDniMenor->localidadDomicilio,
		'direccionDomicilio'=>$xml->resultadoDniMenor->direccionDomicilio,
		'estadoCivil'=>$xml->resultadoDniMenor->estadoCivil,
		'gradoInstruccion'=>$xml->resultadoDniMenor->gradoInstruccion,
		'estatura'=>$xml->resultadoDniMenor->estatura,
		'sexo'=>$xml->resultadoDniMenor->sexo,
		'departamentoNacimiento'=>$xml->resultadoDniMenor->departamentoNacimiento,
		'provinciaNacimiento'=>$xml->resultadoDniMenor->provinciaNacimiento,
		'distritoNacimiento'=>$xml->resultadoDniMenor->distritoNacimiento,
		'fechaNacimiento'=>$xml->resultadoDniMenor->fechaNacimiento,
		'nombrePadre'=>$xml->resultadoDniMenor->nombrePadre,
		'nombreMadre'=>$xml->resultadoDniMenor->nombreMadre,
		'fechaInscripcion'=>$xml->resultadoDniMenor->fechaInscripcion,
		'fechaExpedicion'=>$xml->resultadoDniMenor->fechaExpedicion,
		'constanciaVotacion'=>$xml->resultadoDniMenor->constanciaVotacion,
		'restricciones'=>$xml->resultadoDniMenor->restricciones,
		'caducidad'=>$xml->resultadoDniMenor->caducidad,
		'img_foto'=>$imagenB64);

		//=============================ACTUALIZAR O INSERTAR EN PERSONAS===============================================
		$fecha=date("Y-m-d H:i:s");
		$nuevafecha=strtotime('+1 hour',strtotime($fecha));
		$nuevafecha=date('Y-m-d H:i:s',$nuevafecha);
		
		$strcnpersona= "SELECT idpersona, foto FROM persona where tipo_documento = 'DNI' and documento_nro = '$vdniRecibido'"; 
		$rscnpersona=mysqli_query($lkentidades,$strcnpersona); 
		$filaspersona=mysqli_num_rows($rscnpersona);

		$edad=$rpta['fechaNacimiento'];
		$pEdad=explode("-",$edad);
		$eda=date("Y")-$pEdad[0];
		if($eda<18) $men=2;
		else $men=1; 

		
		if($filaspersona>0){//Actualizar
		$rowcnpersona=mysqli_fetch_object($rscnpersona);
		$idpersona=$rowcnpersona->idpersona;

	
	 	$strsqlpersona= "update persona set tipo_documento = 'DNI', documento_nro = '$rpta[dni]', nombre = '$rpta[nombres]', ape_paterno = '$rpta[paterno]', ape_materno = '$rpta[materno]', fecha_nacimiento = '$rpta[fechaNacimiento]', nombre_madre = '$rpta[nombreMadre]', nombre_padre = '$rpta[nombrePadre]', nacionalidad = 'PERUANO', sexo = '$rpta[sexo]', identificado = '1', domicilio_dep = '$rpta[departamentoDomicilio]', domicilio_prov = '$rpta[provinciaDomicilio]', domicilio_dis = '$rpta[distritoDomicilio]', domicilio_local = '$rpta[localidadDomicilio]', domicilio_direccion = '$rpta[direccionDomicilio]', nac_dep = '$rpta[departamentoNacimiento]', nac_pro = '$rpta[provinciaNacimiento]', nac_dis = '$rpta[distritoNacimiento]', nac_local = '$rpta[localidadDomicilio]', estado_civil = '$rpta[estadoCivil]', estatura = '$rpta[estatura]', grado_inst = '$rpta[gradoInstruccion]', fecha_expedicion = '$rpta[fechaExpedicion]', fecha_inscripcion = '$rpta[fechaInscripcion]', foto  = 1, caducidad = '$rpta[caducidad]', restriccion = '$rpta[restricciones]', error = '-', usuarioactualizacion='$vcip_usu', condicion='1',menor='$men',img_foto='$rpta[img_foto]' where idpersona = '$idpersona'";



		}else{//Insertar
			$a=$filaspersona;
			$b='11232030ES1'; $c=$a+$b; $ano=date("y"); $segundos=date("s");
			$idpersona="$ano"."$c"."$segundos"."$rpta[dni]";
			$strsqlpersona= "INSERT INTO persona (idpersona, tipo_documento, documento_nro, nombre, ape_paterno, ape_materno, fecha_nacimiento, nombre_madre, nombre_padre, nacionalidad, sexo, identificado, domicilio_dep, domicilio_prov,	domicilio_dis,  domicilio_local, domicilio_direccion, nac_dep, nac_pro, nac_dis, nac_local, estado_civil, estatura, grado_inst, fecha_expedicion, fecha_inscripcion, foto, caducidad, restriccion, error, usuario, condicion,menor,img_foto) 
						VALUES ('$idpersona', 'DNI', '$rpta[dni]', '$rpta[nombres]', '$rpta[paterno]', '$rpta[materno]',
			'$rpta[fechaNacimiento]', '$rpta[nombreMadre]', '$rpta[nombrePadre]', 'PERUANO',
			'$rpta[sexo]', '1', '$rpta[departamentoDomicilio]', '$rpta[provinciaDomicilio]',
			'$rpta[distritoDomicilio]', '$rpta[localidadDomicilio]', '$rpta[direccionDomicilio]',
			'$rpta[departamentoNacimiento]', '$rpta[provinciaNacimiento]', '$rpta[distritoDomicilio]',
			'$rpta[localidadDomicilio]', '$rpta[estadoCivil]', '$rpta[estatura]',
			'$rpta[gradoInstruccion]', '$rpta[fechaExpedicion]', '$rpta[fechaInscripcion]', 
			'0', '$rpta[caducidad]', '$rpta[restricciones]', '-', '$vcip_usu', '1','$men','$rpta[img_foto]')";
		}
		mysqli_query($lkentidades,$strsqlpersona) or die("Query: $strsqlpersona <br />Error: ".mysqli_error($link));

		echo json_encode($rpta);exit;

	}else{
		$rpta=array(
		'codigoMensaje'=>$xml->resultadoDniMenor->codigoMensaje,
		'descripcionMensaje'=>$xml->resultadoDniMenor->descripcionMensaje);
		echo json_encode($rpta);exit;
	}
}

function GetNombresReniecMayores($vnom,$vpat,$vmat){
	$servicio="http://192.168.10.44:7001/ServicioReniecImpl/ServicioReniecImplService?wsdl";
	$parametros=array();
	$parametros['clienteUsuario']="PNP_DIRIN";
	$parametros['clienteClave']="WTds9Vk9";
	$parametros['servicioCodigo']="WS_RENIEC_MAY_MEN";
	$parametros['clienteSistema']="pi3";
	$parametros['clienteIp']="192.168.1.1";
	$parametros['clienteMac']="AB:CD:DC";
	$parametros['dniAutorizado']="43327904";
	$parametros['tipoDocUserClieFin']="1";
	$parametros['nroDocUserClieFin']="313131";
	$parametros['inNombre']="$vnom";
	$parametros['inPaterno']="$vpat";
	$parametros['inMaterno']="$vmat";
	$parametros['inCasado']="";
	$client = new SoapClient($servicio, $parametros);

	$xml=$client->consultarNombreMayores($parametros);
	$data=$xml->resultadoNombres;
	echo json_encode($data);exit;

}

function GetMaspol($vdniRecibido){

}


function GetNombresMenores($vnom,$vpat,$vmat){
	$parametros=array();
	$servicio="http://192.168.10.44:7001/ServicioReniecImpl/ServicioReniecImplService?wsdl";
	$parametros['clienteUsuario']="PNP_DIRIN";
	$parametros['clienteClave']="WTds9Vk9";
	$parametros['servicioCodigo']="WS_RENIEC_MAY_MEN";
	$parametros['clienteSistema']="pi3";
	$parametros['clienteIp']="192.168.1.1";

	$parametros['clienteMac']="AB:CD:DC";
	$parametros['dniAutorizado']="43327904";
	$parametros['tipoDocUserClieFin']="1";
	$parametros['nroDocUserClieFin']="313131";
	$parametros['inNombre']="$vnom";
	$parametros['inPaterno']="$vpat";
	$parametros['inMaterno']="$vmat";

	$client = new SoapClient($servicio, $parametros);
	$xml=$client->consultarNombreMenores($parametros);
	echo json_encode($xml);exit;
	
}

function GetDataInterpol($vnom,$vape){
	$lChUrlWS="http://10.1.1.42:248/p2/find/nominal/1.2/ad/nominals.asmx";
	$param = array(
			"Name"=> trim("$vnom"),
			"Forename"=> trim("$vape"),
			"NbRecord"=> "20");

	//LLAMADA AL WEB SERVICES	
		$client = new SoapClient($lChUrlWS,array("trace"=>1,"excepcion"=>0));
			//PARAMETROS DE LA CABECERAS	
			$headerToken = array(
			"Username"=> trim("ncb.perudirinpnpfindnom12prod.pe"),
			"Password"=> trim("mmlerf65ft")
			);
			
			$headerInformation = array(
			'Username' => 'ncb.perudirinpnpfindnom12prod.pe',
			'ReferenceInCountry' => 'pe'
			);

			//LLAMADA A LA CABECERA
			$headers=array();
			$headers[] = new SoapHeader("urn:interpol:ws:find:nominal", 'UsernameToken', $headerToken);
			$headers[] = new SoapHeader("urn:interpol:ws:find:nominal", 'UserInformation', $headerInformation);
			$client->__setSoapHeaders($headers);
			//echo "</br>";

			//LLAMADA AL EVENTO
			$resultado1 = $client->Search($param);
			
			if($resultado1->SearchResult->resultCode=="NO_ERROR"){
				//Resultado Positivo
				
				echo json_encode($resultado1);exit;


			}else if($resultado1->SearchResult->resultCode=="NO_ANSWER"){

				//No encontro resultado
				echo json_encode($resultado1);exit;
			}else if($resultado1->SearchResult->resultCode=="TOO_MANY_ANSWERS"){
	
				echo json_encode($resultado1);exit;
			}else{
				
				echo json_encode($resultado1);exit;
			}
		
}


function GetRqVehiculo($vplaca){
	$servicio="http://192.168.11.31:80/erp_ws_rqvehiculoTipoVERI/WS_vehiculo_rq?wsdl";
	$parametros=array();
	$parametros['CIP']="11232030ES";
	$parametros['password']="Edison831.2";
	$parametros['number-plate']=$vplaca;

	$client = new SoapClient($servicio, $parametros);
	$xml = $client->PLATE_RQ_OBJ($parametros);

	//recupera el array
	$lista=$xml->return;

	echo json_encode($lista);exit;
}

function GetSunarpVehiculoData($vplaca){
	$servicio="http://192.168.11.31:80/ServicioPideSunarpImpl/WSPideSunarp?wsdl";
	$parametros=array();

	$parametros['autenticacion']['clienteUsuario']="PNP_DIRIN";
	$parametros['autenticacion']['clienteClave']="WTds9Vk9";
	$parametros['autenticacion']['servicioCodigo']="WS_PIDE_SUNARP";
	$parametros['autenticacion']['tipoDocUserClieFin']="1";
	$parametros['autenticacion']['nroDocUserClieFin']="43327904";
	$parametros['autenticacion']['clienteSistema']="DIRIN";
	$parametros['autenticacion']['clienteIp']="192.168.15.23";
	$parametros['autenticacion']['clienteMac']="AB:CD";

	$parametros['consulta']['zona']="01";
	$parametros['consulta']['oficina']="01";
	$parametros['consulta']['placa']="$vplaca";

	$client = new SoapClient($servicio, $parametros);

	$xml=$client->verDetalleRPV($parametros);
	echo json_encode($xml->VerDetalleRPVResult);exit;
}

function GetSunarpVehiculoNacional($vplaca){
	$servicio="http://192.168.11.33:80/ServicioSunarpTivImpl/ServicioSunarpTivImplService?wsdl";
	$parametros=array();

	$parametros['clienteUsuario']="PNP_DIRIN";
	$parametros['clienteClave']="WTds9Vk9";
	$parametros['servicioCodigo']="WS_SUNARP_TIV";
	$parametros['tipoDocUserClieFin']="1";
	$parametros['nroDocUserClieFin']="43327904";
	$parametros['clienteSistema']="DIRIN";
	$parametros['clienteIp']="192.168.15.23";
	$parametros['clienteMac']="AB:CD";

	$parametros['nroPlaca']="$vplaca";

	$client = new SoapClient($servicio, $parametros);
	$xml=$client->consultarTivNroPlaca($parametros);

	echo json_encode($xml);exit();
}

function GetMaspeCompletoDirrehum($vcip_ref,$vcip_usu){

	$vcip_ref = (strlen($vcip_ref)!=8?"00".$vcip_ref:$vcip_ref);
	$servicio="https://sigcpd.policia.gob.pe:7071/MaspeWS.svc?wsdl";
	$parametros=array();



	$parametros['Cip']="$vcip_ref";
	$parametros['Usuario']="DIRIN";
	$parametros['Clave']="HERRERADIRIN2021";
	$parametros['Sistema']="pi3";
	$parametros['Operador']="$vcip_usu";


	$client = new SoapClient($servicio,$parametros);
	$client->__setLocation($servicio);

	
	
	$xml=$client->Maspe($parametros);
	if($xml->MaspeResult->mASPE_CARNE != null){

		$fotoTitular= GetFotoTitular($xml->MaspeResult->mASPE_CARNE,$vcip_usu);

		$response1 = str_replace('<s:Envelope xmlns:s="http://schemas.xmlsoap.org/soap/envelope/"><s:Body><ImgTitularPNPResponse xmlns="http://tempuri.org/"><ImgTitularPNPResult xmlns:a="http://schemas.datacontract.org/2004/07/CapaEntidades" xmlns:i="http://www.w3.org/2001/XMLSchema-instance"><a:ImgFoto>',"",$fotoTitular);
		$response2 = str_replace('</a:ImgFoto></ImgTitularPNPResult></ImgTitularPNPResponse></s:Body></s:Envelope>',"", $response1);

	

		$rpta = array('status' => '200', 'data' =>  $xml->MaspeResult,'foto_efectivo' => $response2);
		echo json_encode($rpta);exit();

		
	}else{
		$rpta = array('status' => '200','response' => 'No existe el usuario');
		echo json_encode($rpta);exit();
	}
}

function GetFotoTitular($cipref,$cipope){

	$curl = curl_init();

	curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://sigcpd.policia.gob.pe:7071/FotoPNPWs.svc',
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'POST',
		  CURLOPT_POSTFIELDS =>'<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/">
		   <soapenv:Header/>
		   <soapenv:Body>
		      <tem:ImgTitularPNP>
		         <!--Optional:-->
		         <tem:CIP>'.$cipref.'</tem:CIP>
		         <!--Optional:-->
		         <tem:Sistema>pi3</tem:Sistema>
		         <!--Optional:-->
		         <tem:Operador>'.$cipope.'</tem:Operador>
		         <!--Optional:-->
		         <tem:Usuario>DIRIN</tem:Usuario>
		         <!--Optional:-->
		         <tem:Clave>HERRERADIRIN2021</tem:Clave>
		      </tem:ImgTitularPNP>
		   </soapenv:Body>
		</soapenv:Envelope>',
		  CURLOPT_HTTPHEADER => array(
		    'SOAPAction: "http://tempuri.org/IFotoPNPWs/ImgTitularPNP"',
		    'Content-Type: text/xml;charset=UTF-8'
		  ),
		));

		$response = curl_exec($curl);
		curl_close($curl);
		return $response;
}

function GetDataSidpol($vdniRecibido){
	$dnim = str_pad(trim($vdniRecibido), 8, '0', STR_PAD_LEFT);
	$link = odbc_connect("MySDNNAME", "usuario_bedoya", "Edison831.1");



	$rrhh=array();

	// $query="select p.apellido_paterno, p.apellido_materno, p.nombre, d.fec_hora_hecho, d.fec_registro, cfg.descripcion, ct.Materia, ct.Tipo, ct.[Sub Tipo], c.DescripcionComisaria, cd.contenido, tv.descripcion as tvia, dis.nombre as ddist, ubicacion, d.id_doc_denuncia, pdd.cod_situacion_persona, cfg.descripcion as situaciondenuncia, p.id_persona, ct.[Modalidad]  from Denuncia d, PersonaDocDenuncia pdd, Persona p, tipificaciondenuncia td, consultatipificacion ct, Comisarias c, cfgTablaMaestra cfg, ContenidoDenuncia cd, Tipo_Via tv, Distrito dis where pdd.id_doc_denuncia=d.id_doc_denuncia and p.ID_PERSONA=pdd.id_persona and td.id_doc_denuncia=d.id_doc_denuncia and ct.Id=td.id_modalidad and c.id_comisaria=d.id_comisaria and cfg.codigo=pdd.cod_situacion_persona and cd.id_doc_denuncia=d.id_doc_denuncia and  tv.cod_via=d.tipo_via and dis.id_dist=d.id_distrito and p.dni='$dnim' order by d.fec_registro  asc";
	$query="select p.apellido_paterno, p.apellido_materno, p.nombre, d.fec_hora_hecho, d.fec_registro, cfg.descripcion, tmt.descripcion Materia, tt.descripcion Tipo, tst.descripcion [Sub Tipo], c.DescripcionComisaria, cd.contenido, tv.descripcion as tvia, dis.nombre as ddist, ubicacion, d.id_doc_denuncia, pdd.cod_situacion_persona, cfg.descripcion as situaciondenuncia, p.id_persona, tm.descripcion [Modalidad] from  Denuncia d, PersonaDocDenuncia pdd, Persona p, tipificaciondenuncia td,  Comisarias c, cfgTablaMaestra cfg, ContenidoDenuncia cd, Tipo_Via tv, Distrito dis, TipificacionModalidad tm,TipificacionSubTipo tst,TipificacionTipo tt , TipificacionMateria tmt where pdd.id_doc_denuncia=d.id_doc_denuncia and p.ID_PERSONA=pdd.id_persona and td.id_doc_denuncia=d.id_doc_denuncia and td.id_modalidad = tm.id_modalidad and tm.id_subtipo = tst.id_subtipo and tst.id_tipo = tt.id_tipo and tt.id_materia = tmt.id_materia and c.id_comisaria=d.id_comisaria and cfg.codigo=pdd.cod_situacion_persona and cd.id_doc_denuncia=d.id_doc_denuncia and  tv.cod_via=d.tipo_via and dis.id_dist=d.id_distrito and p.dni='$dnim' and d.estado=1 order by d.fec_registro asc";
	$result = odbc_exec($link, $query);

	$i = 0; $reg=1;

	while(odbc_fetch_row($result)){
		$nro=$reg; $pater=odbc_result($result, 1); $mater=odbc_result($result, 2); $nom=odbc_result($result, 3);
		$fechahecho=odbc_result($result, 4); $fecharegistro=odbc_result($result, 5);
		$calidad=odbc_result($result, 6); $materia=odbc_result($result, 7); $tipo=odbc_result($result, 8);
		$subtipo=odbc_result($result, 9); $cia=odbc_result($result, 10); $contenido=odbc_result($result, 11); $contenido=preg_replace('([^A-Za-z0-9 ()-@.,:"])', '', $contenido); 
		$tvia=odbc_result($result, 12); $ddist=odbc_result($result, 13); $ubicacion=odbc_result($result, 14);
		$idden=odbc_result($result, 15); $csituden=odbc_result($result, 16); $dsituden=odbc_result($result, 17);
		$idpersona=odbc_result($result, 18); $modalidad=odbc_result($result, 19);

		$query1 = "select descripcion, observacion from EspecieDocDenuncia where id_doc_denuncia = $idden";
		$result1 = odbc_exec($link, $query1);
		while(odbc_fetch_row($result1)){
			$descesp=odbc_result($result1, 1); $obsesp=odbc_result($result1, 2);
			$rrhh[$i]['descesp']=$descesp; $rrhh[$i]['obsesp']=$obsesp;

		}
		$rrhh[$i]['nro']=$reg; $rrhh[$i]['pater']=trim($pater); $rrhh[$i]['mater']=trim($mater);
		$rrhh[$i]['nom']=trim($nom); $rrhh[$i]['fechahecho']=trim($fechahecho);
		$rrhh[$i]['fecharegistro']=$fecharegistro; $rrh[$i]['calidad']=$calidad;
		$rrhh[$i]['materia']=$materia; $rrhh[$i]['tipo']=$tipo; $rrhh[$i]['modalidad']=$modalidad;
		$rrhh[$i]['subtipo']=$subtipo; $rrhh[$i]['cia']=$cia; $rrhh[$i]['contenido']=$contenido;
		$rrhh[$i]['idden']=$idden; $rrhh[$i]['idpersona']=$idpersona;
		$rrhh[$i]['tvia']=$tvia; $rrhh[$i]['ddist']=$ddist; $rrhh[$i]['ubica']=$ubicacion;
		$rrhh[$i]['csituden']=$csituden; $rrhh[$i]['dsituden']=$dsituden;
		$i++;$reg++;
	}

	if(count($rrhh)>0){
		echo json_encode($rrhh);exit;
	}else{
		$dataError=array('stateResponse'=>'1','description'=>'empty');//Not Method POST
		echo json_encode($dataError);exit;
	}
}

/*
* FIN DE METODOS DE RESPUESTA
*/









/*
*METODOS UTULITARIOS
*/
function tokenIsValid($cip_usu,$token,$vConectDirin,$vidapp){

	//EVALUAR EL ID QUE SOLICITA EL SW, PARA NO AMARRAR SOLO USUARIOS SIPOL A LOS SW
	if($vidapp=="1"||$vidapp=="7"||$vidapp=="8"||$vidapp=="9"||$vidapp=="10"||$vidapp=="11"||$vidapp=="12"||$vidapp=="13"){//SuperBuho
		$query="select nombre from usuarios where idusuarios='$cip_usu' and token='$token' and estado=1";
		$result=mysqli_query($vConectDirin,$query);
		return ($result->num_rows>0)?true:false;

	}else if($vidapp=="3"){//Serpol
		$conect = conectarse_serpol_prueba();
		$query="select nombre_usu from users where cip_usu='$cip_usu' and token='$token' and estado=1";
		$result=mysqli_query($conect,$query);
		return ($result->num_rows>0)?true:false;
	}

	return false;
}


function guardarAuditoriaDetalle($vcip_usu,$vdniRecibido,$vswMetodo,$vidapp,$vidRef,$vConectDirin){
	if($vidapp=="1"||$vidapp=="7"||$vidapp=="8"||$vidapp=="9"||$vidapp=="10"||$vidapp=="11"||$vidapp=="12"||$vidapp=="13"){//guardar auditoria en app sipol
		$nac='0';
		$fechaact=date("Y-m-d"); $horaact=date("H:i:s");
		$fecha=date("Y-m-d H:i:s");
		$horaact=date("H:i:s");

		$sentenciaMYSQL = "INSERT INTO auditoria_referencias (usuarios_idusuarios, referenciado, motivo, fecha, hora,servicioweb,aplicativo,idauditoria_referencias_unica)  
				VALUES('$vcip_usu', '$vdniRecibido', '$vswMetodo', '$fechaact','$horaact','$vswMetodo','$vidapp','$vidRef')";

		mysqli_query($vConectDirin,$sentenciaMYSQL) or die("Query: $sentenciaMYSQL <br />Error: ".mysqli_error($vConectDirin));

	}else if($vidapp=="3"  or $vidapp=="20" or $vidapp=="21" or $vidapp=="22"){
		$conect = conectarse_serpol_prueba();	
		$query="insert into auditoria_referencia_detalle(servicio_web,fk_auditoria) values('$vswMetodo','$vidRef')";
		mysqli_query($conect,$query) or die("Query: $sentenciaMYSQL <br />Error: ".mysqli_error($vConectDirin));
	}
	
}

function GetApiKey($api,$link){
	$strcnpersona= "select * from tb_seguridad where api_key='$api' and estado=1"; 
	$rscnpersona=mysqli_query($link,$strcnpersona);
	$filaspersona=mysqli_num_rows($rscnpersona);
	return ($filaspersona>0)?true:false;
}



/*
*FIN METODOS UTULITARIOS
*/

?>
