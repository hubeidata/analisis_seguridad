<?php
/*
if($_SERVER["HTTPS"] != "on"){ //obligar a usar https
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
$linkSaga =Conectarse_saga();
$linkSerpol =conectarse_serpol();
$linkDircri =conectarse_dircri();
$linkbdreniec =conectarse_reniec();
$linkSerpol_prueba = conectarse_serpol_prueba();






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
					if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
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
			}else if($method=="GETSIDPOL"){//METODO SIDPOL
				//$idapp=$_REQUEST['idapp'];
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
					if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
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
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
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
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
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
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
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
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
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
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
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
					if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
							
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
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
						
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
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);


							//MostrarData
							GetMaspol($dniRecibido);
							
							
						}else{
							$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
							echo json_encode($dataError);exit;//error token
						}

					}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZEDbody');	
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
					$concat="$nom $pat $mat";
					$idRef=$requestJson->idRef;
					$swMetodo="GETNOMBRESMENOR";

					//validar request
					if($cip_usu!="" && $token!="" && $nom!="" && $idRef!="" && $pat!="" && $mat!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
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

			}else if($method=="GETCENOPOL"){
				$dato=file_get_contents('php://input');
				$requestJson=json_decode($dato);
				$cip_usu=$requestJson->cip_usu;
				$token=$requestJson->token;
				$dep=$requestJson->dep;
				$fechainicio=$requestJson->fechainicio;
				$fechafin=$requestJson->fechafin;
				$idRef=$requestJson->idRef;
				$swMetodo="CENOPOL";//para insertar en bd, no mucha importancia
				//validar request
				if($cip_usu!="" && $token!="" && $fechainicio!="" && $idRef!="" && $fechafin !="" && $dep !=""){

					//Validar Token
					if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
						//echo "Ingresoaaaab"; exit();
						//GuardarAuditoria
						//guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);
						//MostrarData
						GetDataCenopol($fechainicio,$fechafin,$dep);




					}else{
						$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZEDVALIDTOKEN');
						echo json_encode($dataError);exit;
					}
				}else{
					$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZEDSINPARAMETROS');
					echo json_encode($dataError);exit;
				}
			}else if($method=="GETCENOPOLGNRAL"){
				$dato=file_get_contents('php://input');
				$requestJson=json_decode($dato);
				$cip_usu=$requestJson->cip_usu;
				$token=$requestJson->token;
				$fechainicio=$requestJson->fechainicio;
				$fechafin=$requestJson->fechafin;
				$idRef=$requestJson->idRef;
				$swMetodo="CENOPOL";//para insertar en bd, no mucha importancia

				//validar request
				if($cip_usu!="" && $token!="" && $fechainicio!="" && $idRef!="" && $fechafin !=""){
					//Validar Token
					//echo "Ingresoaaaaa"; exit();
					if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
						//echo "Ingresoaaaab"; exit();
						//GuardarAuditoria
						//guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);
						//MostrarData
						GetDataCenopolgnral($fechainicio,$fechafin);




					}else{
						$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZEDVALIDTOKEN');
						echo json_encode($dataError);exit;
					}
				}else{
					$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZEDSINPARAMETROS');
					echo json_encode($dataError);exit;
				}

			}else if($method=="GETCENOPOLDIST"){
				$dato=file_get_contents('php://input');
				$requestJson=json_decode($dato);
				$cip_usu=$requestJson->cip_usu;
				$token=$requestJson->token;
				$idcenopol=$requestJson->id;
				$idRef=$requestJson->idRef;
				$swMetodo="CENOPOL";//para insertar en bd, no mucha importancia

				//validar request
				if($cip_usu!="" && $token!="" && $idcenopol!="" && $idRef!=""){
					//Validar Token
					//echo "Ingresoaaaaa"; exit();
					if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
						//echo "Ingresoaaaab"; exit();
						//GuardarAuditoria
						//guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);
						//MostrarData
						GetDataCenopoldist($idcenopol);




					}else{
						$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZEDVALIDTOKEN');
						echo json_encode($dataError);exit;
					}
				}else{
					$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZEDSINPARAMETROS');
					echo json_encode($dataError);exit;
				}

			}else if($method=="GETCENOPOLPARR"){
				$dato=file_get_contents('php://input');
				$requestJson=json_decode($dato);
				$cip_usu=$requestJson->cip_usu;
				$token=$requestJson->token;
				$idcenopol=$requestJson->idparr;
				$idRef=$requestJson->idRef;
				$swMetodo="CENOPOL";//para insertar en bd, no mucha importancia

				//validar request
				if($cip_usu!="" && $token!="" && $idcenopol!="" && $idRef!=""){
					//Validar Token
					//echo "Ingresoaaaaa"; exit();
					if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
						//echo "Ingresoaaaab"; exit();
						//GuardarAuditoria
						//guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);
						//MostrarData
						GetDataCenopolparr($idcenopol);




					}else{
						$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZEDVALIDTOKEN');
						echo json_encode($dataError);exit;
					}
				}else{
					$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZEDSINPARAMETROS');
					echo json_encode($dataError);exit;
				}
		    }else if($method=="GETINTERPOL"){
		    		$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$nom=$requestJson->nom;
					$ape=$requestJson->ape;
					$concat="$nom $ape";
					$idRef=$requestJson->idRef;
					$swMetodo="GETINTERPOL";
					
					//validar request
					if($cip_usu!="" && $token!="" && $nom!=""  && $ape!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$concat,$swMetodo,$idapp,$idRef,$ConectDirin);
						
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
			}else if($method=="GETMASPOLCIP"){
					
					$dato=file_get_contents('php://input');
					$requestJson=json_decode($dato);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$cipRecibido=$requestJson->cipRecibido;
					$idRef=$requestJson->idRef;
					$swMetodo="MASPOLCIP";//para insertar en bd, no mucha importancia
					//echo "Ingresoaaa"; exit();
					//validar request
				   if($cip_usu!="" && $token!="" && $cipRecibido!="" && $idRef!=""){
						//echo "Ingresobb"; exit();
						//Validar Token
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
							//echo "Ingresoaaaa"; exit();
							//GuardarAuditoria
							guardarAuditoriaDetalle($cip_usu,$cipRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);
							//MostrarData
							GetDataMaspolCip($cipRecibido);
							
							
						

						}else{
						 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;
						}
				   }else{
				    $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
				    echo json_encode($dataError);exit;
				   }

			}else if($method=="GETRUCSUNAT"){
				$bodyJson=file_get_contents('php://input');
				$requestJson=json_decode($bodyJson);
				$cip_usu=$requestJson->cip_usu;
				$token=$requestJson->token;
				$ruc=$requestJson->rucRecibido;
				$idRef=$requestJson->idRef;
				$swMetodo="GETRUCSUNAT";

				//validar request
				if($cip_usu!="" && $token!="" && $ruc!="" && $idRef!="" ){
					if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
						//GuardarAuditoria
						guardarAuditoriaDetalle($cip_usu,$ruc,$swMetodo,$idapp,$idRef,$ConectDirin);
						//MostrarData
						GetDataSunatRuc($ruc);
						
						
						
					}else{
						$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
						echo json_encode($dataError);exit;//error token
					}

				}else{
					 $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	
					echo json_encode($dataError);exit;//error body
				}
			}else if($method=="GETDNISUNEDU"){
				$bodyJson=file_get_contents('php://input');
				$requestJson=json_decode($bodyJson);
				$cip_usu=$requestJson->cip_usu;
				$token=$requestJson->token;
				$dniRecibido=$requestJson->dniRecibido;
				$idRef=$requestJson->idRef;
				$swMetodo="GETDNISUNEDU";

				//validar request
				if($cip_usu!="" && $token!="" && $dniRecibido!="" && $idRef!=""){
					
					if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
						//GuardarAuditoria
						guardarAuditoriaDetalle($cip_usu,$dniRecibido,$swMetodo,$idapp,$idRef,$ConectDirin);
						//MostrarData
						GetDataSuneduDni($dniRecibido);
						
						
						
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
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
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


		    }else if($method=="SUNARP_PLACA_NACIONAL"){
		    		$bodyJson=file_get_contents('php://input');
					$requestJson=json_decode($bodyJson);
					$cip_usu=$requestJson->cip_usu;
					$token=$requestJson->token;
					$placa=$requestJson->placa;
					$idRef=$requestJson->idRef;
					$swMetodo="SUNARP_PLACA_NACIONAL";

					//validar request
					if($cip_usu!="" && $token!="" && $placa!="" && $idRef!=""){
						if(tokenIsValid($cip_usu,$token,$ConectDirin,$idapp,$linkSaga,$linkSerpol,$linkDircri,$linkbdreniec,$linkSerpol_prueba)){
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
		    }else{
		    	$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	//cerradno metodos
		    	echo json_encode($dataError);exit;
		    }




		}else{
			    $dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	//IDAPP
			    echo json_encode($dataError);exit;
		}

	}else{
				$dataError=array('stateResponse'=>'401','description'=>'UNAUTHORIZED');	//APIKEY
			    echo json_encode($dataError);exit;
	}

}else{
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
	// dni mayor salas=43327904 dni cap velasquez=43016848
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

function GetDataSunatRuc($vruc){
	$servicio="http://192.168.11.31:80/ServicioPideSunatImpl/WSPideSunat?wsdl";
	$parametros=array();

	$parametros['autenticacion']['clienteUsuario']="PNP_DIRIN";
	$parametros['autenticacion']['clienteClave']="WTds9Vk9";
	$parametros['autenticacion']['servicioCodigo']="WS_PIDE_SUNAT";
	$parametros['autenticacion']['tipoDocUserClieFin']="1";
	$parametros['autenticacion']['nroDocUserClieFin']="43327904";
	$parametros['autenticacion']['clienteSistema']="DIRIN";
	$parametros['autenticacion']['clienteIp']="192.168.10.23";
	$parametros['autenticacion']['clienteMac']="AB:CD:DC";
	$parametros['numRuc']="$vruc";

	$client = new SoapClient($servicio, $parametros);

	$xml=$client->getDatosPrincipales($parametros);
	//var_dump($xml); exit();
	echo json_encode($xml->BeanDdpResult);exit;
}

function GetDataSuneduDni($vdni){
	$vdni= str_pad($vdni, 8,'0',STR_PAD_LEFT);
	$servicio="http://192.168.11.31:80/ServicioPideSuneduImpl/WSPideSunedu?wsdl";
	$parametros=array();

	$parametros['autenticacion']['clienteUsuario']="PNP_DIRIN";
	$parametros['autenticacion']['clienteClave']="WTds9Vk9";
	$parametros['autenticacion']['servicioCodigo']="WS_PIDE_SUNEDU";
	$parametros['autenticacion']['tipoDocUserClieFin']="1";
	$parametros['autenticacion']['nroDocUserClieFin']="345079";
	$parametros['autenticacion']['clienteSistema']="SYSPOLY";
	$parametros['autenticacion']['clienteIp']="192.168.15.20";
	$parametros['autenticacion']['clienteMac']="00:50:56:9E:AA";
	$parametros['nroDocIdentidad']="$vdni";

	$client = new SoapClient($servicio, $parametros);

	$xml=$client->consultarGradosTitulos($parametros);
	//var_dump($xml); exit();
	echo json_encode($xml->GradosTitulosResult);exit;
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
	// dni mayor salas=43327904 dni cap velasquez=43016848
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

			$dataFirmaMenor =$xml->resultadoDniMenor->firma;
			$fiM = imagecreatefromstring($dataFirmaMenor);
			ob_start();
			$imageFirmaM=imagejpeg($fiM);
			$binf=ob_get_clean();
			$imagenB64f=base64_encode($binf);
			imagedestroy($fiM);

		$rpta=array(
		'codigoMensaje'=>$xml->resultadoDniMenor->codigoMensaje,
		'descripcionMensaje'=>$xml->resultadoDniMenor->descripcionMensaje,
		'dni'=>$xml->resultadoDniMenor->dni,
		'nombres'=>addslashes($xml->resultadoDniMenor->nombres),
		'paterno'=>addslashes($xml->resultadoDniMenor->paterno),
		'materno'=>addslashes($xml->resultadoDniMenor->materno),
		'departamentoDomicilio'=>$xml->resultadoDniMenor->departamentoDomicilio,
		'provinciaDomicilio'=>$xml->resultadoDniMenor->provinciaDomicilio,
		'distritoDomicilio'=>$xml->resultadoDniMenor->distritoDomicilio,
		'localidadDomicilio'=>addslashes($xml->resultadoDniMenor->localidadDomicilio),
		'direccionDomicilio'=>addslashes($xml->resultadoDniMenor->direccionDomicilio),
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
		'img_foto'=>$imagenB64,
		'img_firma'=>$imagenB64f);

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
		mysqli_query($lkentidades,$strsqlpersona) or die("Query: $strsqlpersona <br />Error: ".mysqli_error($lkentidades));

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
	// dni mayor salas=43327904 dni cap velasquez=43016848
	$parametros['dniAutorizado']="43016848";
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
	$link = Conectarse_DIPER_DIRTEL();
	$rrhh=array();
	$query="select maspe_carne, maspe_dni, tgrad_des, tsit.TSITUA_DESL, e.TESPE_DESL,maspe_pater, maspe_mater, maspe_nomb,0 unidad, 'S. INF' as maspe_fascen, maspe_codper, tsite_des,m.tgrad_cod,maspe_codunilr coduni,s.TSEXO_DES,m.MASPE_FNACIM,m.MASPE_FIESCU, m.MASPE_FEGRES,TCARGO_COD from maspe m, tespe e, tgrad g, tsitua tsit, tsite tesp,tsexo s where m.tespe_cod=e.tespe_cod and m.tgrad_cod=g.tgrad_cod  and	m.tsitua_cod=tsit.tsitua_cod and m.tsite_cod=tesp.tsite_cod and m.MASPE_SEXO=s.TSEXO_COD and maspe_dni =  $vdniRecibido order by maspe_pater, maspe_mater, maspe_nomb";

	$result = odbc_exec($link, $query);
	$i = 0; $reg=1;

	while(odbc_fetch_row($result))
	{
		$nro=$reg; $cip=odbc_result($result, 1); $dni=odbc_result($result, 2); $grado=odbc_result($result, 3);
		$sitpol=odbc_result($result, 4); $esp=odbc_result($result, 5); $pater=odbc_result($result, 6); 
		$mater=odbc_result($result, 7); $nom=odbc_result($result, 8); $url=odbc_result($result, 9);
		$fasc=odbc_result($result, 10); $codofin=odbc_result($result, 11); $sitesp=odbc_result($result, 12);
		$tgrad_cod=odbc_result($result, 13);$coduni=odbc_result($result, 14);$tsexo_des=odbc_result($result, 15);
		$fnac=odbc_result($result, 16);$fing=odbc_result($result, 17);$fegr=odbc_result($result, 18);$cargo_cod=odbc_result($result, 19);

		$query="select TCARGO_DES from TCARGO where TCARGO_COD='$cargo_cod'";
		$result = odbc_exec($link, $query);
		$dcargo="S. INF";
		while(odbc_fetch_row($result))
		{
			$dcargo=odbc_result($result, 1);
		}

		// Sacar la unidad
		$query="select UNIDAD from tabuni where coduni='$coduni'";
		$result = odbc_exec($link, $query);
		$url="S. INF";
		while(odbc_fetch_row($result))
		{
			$url=odbc_result($result, 1);
		}
		$rrhh[$i]['nro']=$reg; $rrhh[$i]['pater']=trim($pater); $rrhh[$i]['mater']=trim($mater);
		$rrhh[$i]['nom']=trim($nom); $rrhh[$i]['cip']=trim($cip); 
		$rrhh[$i]['dni']=$dni; $rrhh[$i]['grado']=$grado; 
		$rrhh[$i]['sitpol']=$sitpol; $rrhh[$i]['esp']=$esp; $rrhh[$i]['unidad']=trim($url); 
		$rrhh[$i]['fascenso']=$fasc; $rrhh[$i]['codofin']=$codofin; $rrhh[$i]['sitesp']=$sitesp;
		$rrhh[$i]['tgrad_cod']=$tgrad_cod;$rrhh[$i]['coduni']=$coduni;$rrhh[$i]['tsexo_des']=$tsexo_des;
		$rrhh[$i]['fnac']=$fnac;$rrhh[$i]['fing']=$fing;$rrhh[$i]['fegr']=$fegr;$rrhh[$i]['dcargo']=$dcargo;
		$i++;$reg++;
	}
	if(count($rrhh)>0){ 
		$data=array('stateResponse'=>'0','description'=>'ok','data'=>$rrhh);
  		echo json_encode($data);exit;
	}else{
		$dataError=array('stateResponse'=>'1','description'=>'empty');
  		echo json_encode($dataError);exit;
	}
}


function GetDataMaspolCip($vcipRecibido){
	$link = Conectarse_DIPER_DIRTEL();
	$rrhh=array();
	$query="select maspe_carne, maspe_dni, tgrad_des, tsit.TSITUA_DESL, e.TESPE_DESL,maspe_pater, maspe_mater, maspe_nomb,0 unidad, 'S. INF' as maspe_fascen, maspe_codper, tsite_des,m.tgrad_cod,maspe_codunilr coduni,s.TSEXO_DES,m.MASPE_FNACIM,m.MASPE_FIESCU, m.MASPE_FEGRES,TCARGO_COD from maspe m, tespe e, tgrad g, tsitua tsit, tsite tesp,tsexo s where m.tespe_cod=e.tespe_cod and m.tgrad_cod=g.tgrad_cod  and	m.tsitua_cod=tsit.tsitua_cod and m.tsite_cod=tesp.tsite_cod and m.MASPE_SEXO=s.TSEXO_COD and maspe_carne =  $vcipRecibido order by maspe_pater, maspe_mater, maspe_nomb";

	$result = odbc_exec($link, $query);
	$i = 0; $reg=1;

	while(odbc_fetch_row($result))
	{
		$nro=$reg; $cip=odbc_result($result, 1); $dni=odbc_result($result, 2); $grado=odbc_result($result, 3);
		$sitpol=odbc_result($result, 4); $esp=odbc_result($result, 5); $pater=odbc_result($result, 6); 
		$mater=odbc_result($result, 7); $nom=odbc_result($result, 8); $url=odbc_result($result, 9);
		$fasc=odbc_result($result, 10); $codofin=odbc_result($result, 11); $sitesp=odbc_result($result, 12);
		$tgrad_cod=odbc_result($result, 13);$coduni=odbc_result($result, 14);$tsexo_des=odbc_result($result, 15);
		$fnac=odbc_result($result, 16);$fing=odbc_result($result, 17);$fegr=odbc_result($result, 18);$cargo_cod=odbc_result($result, 19);

		$query="select TCARGO_DES from TCARGO where TCARGO_COD='$cargo_cod'";
		$result = odbc_exec($link, $query);
		$dcargo="S. INF";
		while(odbc_fetch_row($result))
		{
			$dcargo=odbc_result($result, 1);
		}

		// Sacar la unidad
		$query="select UNIDAD from tabuni where coduni='$coduni'";
		$result = odbc_exec($link, $query);
		$url="S. INF";
		while(odbc_fetch_row($result))
		{
			$url=odbc_result($result, 1);
		}
		$rrhh[$i]['nro']=$reg; $rrhh[$i]['pater']=trim($pater); $rrhh[$i]['mater']=trim($mater);
		$rrhh[$i]['nom']=trim($nom); $rrhh[$i]['cip']=trim($cip); 
		$rrhh[$i]['dni']=$dni; $rrhh[$i]['grado']=$grado; 
		$rrhh[$i]['sitpol']=$sitpol; $rrhh[$i]['esp']=$esp; $rrhh[$i]['unidad']=trim($url); 
		$rrhh[$i]['fascenso']=$fasc; $rrhh[$i]['codofin']=$codofin; $rrhh[$i]['sitesp']=$sitesp;
		$rrhh[$i]['tgrad_cod']=$tgrad_cod;$rrhh[$i]['coduni']=$coduni;$rrhh[$i]['tsexo_des']=$tsexo_des;
		$rrhh[$i]['fnac']=$fnac;$rrhh[$i]['fing']=$fing;$rrhh[$i]['fegr']=$fegr;$rrhh[$i]['dcargo']=$dcargo;
		$i++;$reg++;
	}
	if(count($rrhh)>0){ 
		$data=array('stateResponse'=>'0','description'=>'ok','data'=>$rrhh);
  		echo json_encode($data);exit;
	}else{
		$dataError=array('stateResponse'=>'1','description'=>'empty');
  		echo json_encode($dataError);exit;
	}
	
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
	// dni mayor salas=43327904 dni cap velasquez=43016848
	$parametros['dniAutorizado']="43016848";
	$parametros['tipoDocUserClieFin']="1";
	$parametros['nroDocUserClieFin']="313131";
	$parametros['inNombre']="$vnom";
	$parametros['inPaterno']="$vpat";
	$parametros['inMaterno']="$vmat";

	$client = new SoapClient($servicio, $parametros);
	$xml=$client->consultarNombreMenores($parametros);
	echo json_encode($xml);exit;
	
}
// Cenopol
function GetDataCenopol($vfechainicio,$vfechafin,$vdep){
	$link = Conectarse_CENOPOL();
	$link_maspol = Conectarse_DIPER();
	$rrhh=array();

	$query="select ni.id,nic.Categoria,cdoc.TCLASDOC_DES,ni.siglas,ni.asunto,ni.Referencia,ni.lugar,ni.latitud,ni.Longitud,ni.FechaFirma,ni.FirmaCip,ni.FirmaGrado,ni.FirmaUnidad,ni.FirmaCargo,ni.FirmaPorCip,ni.FirmaPorCargo,ni.FirmaPorUnidad,ni.ConflictoSocial_Id,ni.FechaRegistro,ni.Estado,ni.revisado,ni.NRo,ni.modovalida,CoduniCenopol,unidad,tuni.depa,tuni.prov,tuni.dist,ubigeo,ni.usuario from NI ni, NICategoria nic, TCLASDOC cdoc, tabuni_PRUEB tuni where ni.NICategoria_Id=nic.id and ni.TCLASDOC_COD=cdoc.TCLASDOC_COD and ni.CoduniCenopol=tuni.coduni and cast(FechaRegistro as date) >='$vfechainicio' and cast(FechaRegistro as date) <='$vfechafin' and tuni.depa=$vdep and ni.Estado='I'";
	//echo $query; exit;
	$result = odbc_exec($link, $query);
	$i = 0; $reg=1;
	$cantidadreg=odbc_num_rows($result);

	while(odbc_fetch_row($result))
	{
		$nrofila=$reg; $id=odbc_result($result, 1); $categoria=odbc_result($result, 2); $clasedoc=odbc_result($result, 3);
		$siglas=odbc_result($result, 4); $asunto=odbc_result($result, 5); $referencia=odbc_result($result, 6);
		$lugar=odbc_result($result, 7); $latitud=odbc_result($result, 8); $longitud=odbc_result($result, 9);
		$fechafirma=odbc_result($result, 10); $firmacip=odbc_result($result, 11); $firmagrado=odbc_result($result, 12);
		$fechaunidad=odbc_result($result, 13); $firmacargo=odbc_result($result, 14); $firmaporcip=odbc_result($result, 15);
		$firmaporcargo=odbc_result($result, 16); $firmaporunidad=odbc_result($result, 17); $conflictosocial_id=odbc_result($result, 18);
		$fecharegistro=odbc_result($result, 19); $estado=odbc_result($result, 20); $revisado=odbc_result($result, 21);
		$nroni=odbc_result($result, 22); $modovalida=odbc_result($result, 23);
		//CoduniCenopol,unidad,tuni.depa,tuni.prov,tuni.dist
		$codunicenopol=odbc_result($result, 24); $unidad=odbc_result($result, 25);
		$depa=odbc_result($result, 26);$prov=odbc_result($result, 27);$dist =odbc_result($result, 28);
		$ubigeo =odbc_result($result, 29);$usuarioregistro =odbc_result($result, 30);
		//Codigo
		$fechahoraguion=str_replace("-", "", $fecharegistro);
		$fechahoradospuntos=str_replace(":", "", $fechahoraguion);
		$fechahoraespacio=str_replace(" ", "", $fechahoradospuntos);
		$codigo=$fechahoraespacio.$usuarioregistro.$id;





		$rrhh[$i]['nrofila']=$nrofila; $rrhh[$i]['id']=$id; $rrhh[$i]['categoria']=$categoria; $rrhh[$i]['clasedoc']=$clasedoc;
		$rrhh[$i]['siglas']=$siglas; $rrhh[$i]['asunto']=$asunto; $rrhh[$i]['referencia']=$referencia;
		$rrhh[$i]['lugar']=$lugar; $rrhh[$i]['latitud']=$latitud; $rrhh[$i]['longitud']=$longitud;
		$rrhh[$i]['fechafirma']=$fechafirma; $rrhh[$i]['firmacip']=$firmacip; $rrhh[$i]['firmagrado']=$firmagrado;
		$rrhh[$i]['fechaunidad']=$fechaunidad; $rrhh[$i]['firmacargo']=$firmacargo; $rrhh[$i]['firmaporcip']=$firmaporcip;
		$rrhh[$i]['firmaporcargo']=$firmaporcargo; $rrhh[$i]['firmaporunidadd']=$firmaporunidad; $rrhh[$i]['conflictosocial_id']=$conflictosocial_id;
		$rrhh[$i]['fecharegistro']=$fecharegistro; $rrhh[$i]['estado']=$estado; $rrhh[$i]['revisado']=$revisado;
		$rrhh[$i]['nroni']=$nroni; $rrhh[$i]['modovalida']=$modovalida;$rrhh[$i]['cantidadreg']=$cantidadreg;
		$rrhh[$i]['codunicenopol']=$codunicenopol; $rrhh[$i]['unidad']=$unidad;
		$query1 = "SELECT RTRIM(UBIGEO) AS UBIGEO, [DISTRITO],[PROVINCIA],[DEPARTAM] FROM [UBIGEOS_25ENE2019] where RTRIM(UBIGEO)='$ubigeo'";
		$result1 = odbc_exec($link_maspol, $query1);
		while(odbc_fetch_row($result1)){
			$dist=odbc_result($result1, 2); $prov=odbc_result($result1, 3); $depa=odbc_result($result1, 4);
			$rrhh[$i]['depauni']=$depa; $rrhh[$i]['provuni']=$prov; $rrhh[$i]['distuni']=$dist;

		}
		$rrhh[$i]['ubigeo']=$ubigeo; $rrhh[$i]['usuarioregistro']=$usuarioregistro ;
		//Codigo
		$rrhh[$i]['codigoceind']=$codigo;

		$i++;$reg++;
	}
	if(count($rrhh)>0){
		$data=array('stateResponse'=>'0','description'=>'ok','data'=>$rrhh);
		echo json_encode($data);exit;
	}else{
		$dataError=array('stateResponse'=>'1','description'=>'empty');
		echo json_encode($dataError);exit;
	}

}
function GetDataCenopolgnral($vfechainicio,$vfechafin){
	$link = Conectarse_CENOPOL();
	$link_maspol = Conectarse_DIPER();
	$rrhh=array();

	$query="select ni.id ,nic.Categoria,cdoc.TCLASDOC_DES,ni.siglas,ni.asunto,ni.Referencia,ni.lugar,ISNULL(ni.latitud, 0) as latitud,ISNULL(ni.Longitud, 0) as Longitud,ISNULL(ni.FechaFirma, 0) as FechaFirma, ni.FirmaCip,ni.FirmaGrado,ni.FirmaUnidad,ISNULL(ni.FirmaCargo, 0) as FirmaCargo,ni.FirmaPorCip,ni.FirmaPorCargo,ni.FirmaPorUnidad,ni.ConflictoSocial_Id,ni.FechaRegistro,ni.Estado,ni.revisado,ni.NRo,ISNULL(ni.modovalida, 0) as modovalida,CoduniCenopol,unidad,tuni.depa,tuni.prov,tuni.dist,ubigeo,ni.usuario from NI ni, NICategoria nic, TCLASDOC cdoc, tabuni_PRUEB tuni where ni.NICategoria_Id=nic.id and ni.TCLASDOC_COD=cdoc.TCLASDOC_COD and ni.CoduniCenopol=tuni.coduni and cast(FechaRegistro as date) >='$vfechainicio' and cast(FechaRegistro as date) <='$vfechafin' and ni.Estado='I' order by FechaRegistro desc";
	//ho $query; exit;
	$result = odbc_exec($link, $query);
	$i = 0; $reg=1;
	$cantidadreg=odbc_num_rows($result);

	while(odbc_fetch_row($result))
	{
		$nrofila=$reg; $id=odbc_result($result, 1); $categoria=odbc_result($result, 2); $clasedoc=odbc_result($result, 3);
		$siglas=addslashes(odbc_result($result, 4)); $asunto=addslashes(odbc_result($result, 5)); $referencia=addslashes(odbc_result($result, 6));
		$lugar=addslashes(odbc_result($result, 7)); $latitud=odbc_result($result, 8); $longitud=odbc_result($result, 9);
		$fechafirma=odbc_result($result, 10); $firmacip=odbc_result($result, 11); $firmagrado=odbc_result($result, 12);
		$fechaunidad=odbc_result($result, 13); $firmacargo=odbc_result($result, 14); $firmaporcip=odbc_result($result, 15);
		$firmaporcargo=odbc_result($result, 16); $firmaporunidad=odbc_result($result, 17); $conflictosocial_id=odbc_result($result, 18);
		$fecharegistro=odbc_result($result, 19); $estado=odbc_result($result, 20); $revisado=odbc_result($result, 21);
		$nroni=odbc_result($result, 22); $modovalida=odbc_result($result, 23);
		//CoduniCenopol,unidad,tuni.depa,tuni.prov,tuni.dist
		$codunicenopol=odbc_result($result, 24); $unidad=odbc_result($result, 25);
		$depa=odbc_result($result, 26);$prov=odbc_result($result, 27);$dist =odbc_result($result, 28);
		$ubigeo =odbc_result($result, 29); $usuarioregistro =odbc_result($result, 30);
		//Codigo
		$fechahoraguion=str_replace("-", "", $fecharegistro);
		$fechahoradospuntos=str_replace(":", "", $fechahoraguion);
		$fechahoraespacio=str_replace(" ", "", $fechahoradospuntos);
		$codigo=$fechahoraespacio.$usuarioregistro.$id;




		$rrhh[$i]['nrofila']=$nrofila; $rrhh[$i]['id']=$id; $rrhh[$i]['categoria']=$categoria; $rrhh[$i]['clasedoc']=$clasedoc;
		$rrhh[$i]['siglas']=$siglas; $rrhh[$i]['asunto']=$asunto; $rrhh[$i]['referencia']=$referencia;
		$rrhh[$i]['lugar']=$lugar; $rrhh[$i]['latitud']=$latitud; $rrhh[$i]['longitud']=$longitud;
		$rrhh[$i]['fechafirma']=$fechafirma; $rrhh[$i]['firmacip']=$firmacip; $rrhh[$i]['firmagrado']=$firmagrado;
		$rrhh[$i]['fechaunidad']=$fechaunidad; $rrhh[$i]['firmacargo']=$firmacargo; $rrhh[$i]['firmaporcip']=$firmaporcip;
		$rrhh[$i]['firmaporcargo']=$firmaporcargo; $rrhh[$i]['firmaporunidadd']=$firmaporunidad; $rrhh[$i]['conflictosocial_id']=$conflictosocial_id;
		$rrhh[$i]['fecharegistro']=$fecharegistro; $rrhh[$i]['estado']=$estado; $rrhh[$i]['revisado']=$revisado;
		$rrhh[$i]['nroni']=$nroni; $rrhh[$i]['modovalida']=$modovalida;$rrhh[$i]['cantidadreg']=$cantidadreg;
		$rrhh[$i]['codunicenopol']=$codunicenopol; $rrhh[$i]['unidad']=$unidad;
		$query1 = "SELECT RTRIM(UBIGEO) AS UBIGEO, [DISTRITO],[PROVINCIA],[DEPARTAM] FROM [UBIGEOS_25ENE2019] where RTRIM(UBIGEO)='$ubigeo'";
		$result1 = odbc_exec($link_maspol, $query1);
		while(odbc_fetch_row($result1)){
			$dist=odbc_result($result1, 2); $prov=odbc_result($result1, 3); $depa=odbc_result($result1, 4);
			$rrhh[$i]['depauni']=$depa; $rrhh[$i]['provuni']=$prov; $rrhh[$i]['distuni']=$dist;

		}
		$rrhh[$i]['ubigeo']=$ubigeo; $rrhh[$i]['usuarioregistro']=$usuarioregistro;
		//Codigo
		$rrhh[$i]['codigoceind']=$codigo;

		$i++;$reg++;
	}
	if(count($rrhh)>0){
		$data=array('stateResponse'=>'0','description'=>'ok','data'=>$rrhh);
		echo json_encode($data);exit;
	}else{
		$dataError=array('stateResponse'=>'1','description'=>'empty');
		echo json_encode($dataError);exit;
	}

}


function GetDataCenopolDist($vid){
	$link = Conectarse_CENOPOL();
	$rrhh=array();

	$query="select ni.id,nic.Categoria,cdoc.TCLASDOC_DES,ni.siglas,ni.asunto,ni.Referencia,ni.lugar,ni.latitud,ni.Longitud,ni.FechaFirma,ni.FirmaCip,ni.FirmaGrado,ni.FirmaUnidad,ni.FirmaCargo,ni.FirmaPorCip,ni.FirmaPorCargo,ni.FirmaPorUnidad,ni.ConflictoSocial_Id,ni.FechaRegistro,ni.Estado,ni.revisado,ni.NRo,ni.modovalida,dist.FechaRegistro as FechaRegistro_Distribucion,dist.Estado as estado_Distribucion,tabuni.UNIDAD,dist.recibido,dist.CoduniCenopol as codunidist from NI ni,NICategoria nic, TCLASDOC cdoc, Distribucion dist, tabuni_PRUEB tabuni where ni.NICategoria_Id=nic.id and ni.TCLASDOC_COD=cdoc.TCLASDOC_COD  and dist.NI_Id=ni.Id and dist.CoduniCenopol=tabuni.coduni and ni.Estado='I' and dist.Estado='I' and ni.Id='$vid'";
	//echo $query; exit;
	$result = odbc_exec($link, $query);
	$i = 0; $reg=1;
	$cantidadreg=odbc_num_rows($result);

	while(odbc_fetch_row($result))
	{
		$nrofila=$reg; $id=odbc_result($result, 1); $categoria=odbc_result($result, 2); $clasedoc=odbc_result($result, 3);
		$siglas=odbc_result($result, 4); $asunto=odbc_result($result, 5); $referencia=odbc_result($result, 6);
		$lugar=odbc_result($result, 7); $latitud=odbc_result($result, 8); $longitud=odbc_result($result, 9);
		$fechafirma=odbc_result($result, 10); $firmacip=odbc_result($result, 11); $firmagrado=odbc_result($result, 12);
		$fechaunidad=odbc_result($result, 13); $firmacargo=odbc_result($result, 14); $firmaporcip=odbc_result($result, 15);
		$firmaporcargo=odbc_result($result, 16); $firmaporunidad=odbc_result($result, 17); $conflictosocial_id=odbc_result($result, 18);
		$fecharegistro=odbc_result($result, 19); $estado=odbc_result($result, 20); $revisado=odbc_result($result, 21);
		$nroni=odbc_result($result, 22); $modovalida=odbc_result($result, 23);
		//dist.FechaRegistro as FechaRegistro_Distribucion,dist.Estado as estado_Distribucion,tabuni.UNIDAD,dist.recibido
		$FechaRegistro_Distribucion=odbc_result($result, 24); $estado_Distribucion=odbc_result($result, 25);
		$unidad_Distribucion=odbc_result($result, 26);$recibido_Distribucion=odbc_result($result, 27);
		$codunidist=odbc_result($result, 28);




		$rrhh[$i]['nrofila']=$nrofila; $rrhh[$i]['id']=$id; $rrhh[$i]['categoria']=$categoria; $rrhh[$i]['clasedoc']=$clasedoc;
		$rrhh[$i]['siglas']=$siglas; $rrhh[$i]['asunto']=$asunto; $rrhh[$i]['referencia']=$referencia;
		$rrhh[$i]['lugar']=$lugar; $rrhh[$i]['latitud']=$latitud; $rrhh[$i]['longitud']=$longitud;
		$rrhh[$i]['fechafirma']=$fechafirma; $rrhh[$i]['firmacip']=$firmacip; $rrhh[$i]['firmagrado']=$firmagrado;
		$rrhh[$i]['fechaunidad']=$fechaunidad; $rrhh[$i]['firmacargo']=$firmacargo; $rrhh[$i]['firmaporcip']=$firmaporcip;
		$rrhh[$i]['firmaporcargo']=$firmaporcargo; $rrhh[$i]['firmaporunidadd']=$firmaporunidad; $rrhh[$i]['conflictosocial_id']=$conflictosocial_id;
		$rrhh[$i]['fecharegistro']=$fecharegistro; $rrhh[$i]['estado']=$estado; $rrhh[$i]['revisado']=$revisado;
		$rrhh[$i]['nroni']=$nroni; $rrhh[$i]['modovalida']=$modovalida;$rrhh[$i]['cantidadreg']=$cantidadreg;
		$rrhh[$i]['FechaRegistro_Distribucion']=$FechaRegistro_Distribucion; $rrhh[$i]['estado_Distribucion']=$estado_Distribucion;
		$rrhh[$i]['unidad_Distribucion']=$unidad_Distribucion; $rrhh[$i]['recibido_Distribucion']=$recibido_Distribucion;
		$rrhh[$i]['codunidist']=$codunidist;


		$i++;$reg++;
	}
	if(count($rrhh)>0){
		$data=array('stateResponse'=>'0','description'=>'ok','data'=>$rrhh);
		echo json_encode($data);exit;
	}else{
		$dataError=array('stateResponse'=>'1','description'=>'empty');
		echo json_encode($dataError);exit;
	}


}
function GetDataCenopolParr($vid){
	$link = Conectarse_CENOPOL();
	$link_maspol = Conectarse_DIPER_DIRTEL();
	$rrhh=array();

	$query="select ni.id,nic.Categoria,cdoc.TCLASDOC_DES,ni.siglas,ni.asunto,ni.Referencia,ni.lugar,ni.latitud,ni.Longitud,ni.FechaFirma,ni.FirmaCip,ni.FirmaGrado,ni.FirmaUnidad,ni.FirmaCargo,ni.FirmaPorCip,ni.FirmaPorCargo,ni.FirmaPorUnidad,ni.ConflictoSocial_Id,ni.FechaRegistro,ni.Estado,ni.revisado,ni.NRo,ni.modovalida,nip.nro,nip.Parrafo,nip.FechaRegistro as FechaRegistro_NIParrafo,nip.Estado as estado_NIParrafo,ni.usuario,nip.Id as idparr from NI ni, NICategoria nic, TCLASDOC cdoc, NIParrafo nip where ni.NICategoria_Id=nic.id and ni.TCLASDOC_COD=cdoc.TCLASDOC_COD  and ni.id=nip.NI_Id  and ni.Estado='I' AND nip.Estado='I' and ni.Id='$vid'";//echo $query; exit;
	$result = odbc_exec($link, $query);
	$i = 0; $reg=1;
	$cantidadreg=odbc_num_rows($result);

	while(odbc_fetch_row($result))
	{
		$nrofila=$reg; $id=odbc_result($result, 1); $categoria=odbc_result($result, 2); $clasedoc=odbc_result($result, 3);
		$siglas=odbc_result($result, 4); $asunto=odbc_result($result, 5); $referencia=odbc_result($result, 6);
		$lugar=odbc_result($result, 7); $latitud=odbc_result($result, 8); $longitud=odbc_result($result, 9);
		$fechafirma=odbc_result($result, 10); $firmacip=odbc_result($result, 11); $firmagrado=odbc_result($result, 12);
		$fechaunidad=odbc_result($result, 13); $firmacargo=odbc_result($result, 14); $firmaporcip=odbc_result($result, 15);
		$firmaporcargo=odbc_result($result, 16); $firmaporunidad=odbc_result($result, 17); $conflictosocial_id=odbc_result($result, 18);
		$fecharegistro=odbc_result($result, 19); $estado=odbc_result($result, 20); $revisado=odbc_result($result, 21);
		$nroni=odbc_result($result, 22); $modovalida=odbc_result($result, 23);
		//nip.nro,nip.Parrafo,nip.FechaRegistro as FechaRegistro_NIParrafo,nip.Estado as estado_NIParrafo
		$nipnro=odbc_result($result, 24); $Parrafo=odbc_result($result, 25);
		$FechaRegistro_NIParrafo=odbc_result($result, 26);$estado_NIParrafo=odbc_result($result, 27); $usuarioregistro=odbc_result($result, 28);
		$idparr=odbc_result($result, 29);
		$rrhh[$i]['nrofila']=$nrofila; $rrhh[$i]['id']=$id; $rrhh[$i]['categoria']=$categoria; $rrhh[$i]['clasedoc']=$clasedoc;
		$rrhh[$i]['siglas']=$siglas; $rrhh[$i]['asunto']=$asunto; $rrhh[$i]['referencia']=$referencia;
		$rrhh[$i]['lugar']=$lugar; $rrhh[$i]['latitud']=$latitud; $rrhh[$i]['longitud']=$longitud;
		$rrhh[$i]['fechafirma']=$fechafirma; $rrhh[$i]['firmacip']=$firmacip; $rrhh[$i]['firmagrado']=$firmagrado;
		$rrhh[$i]['fechaunidad']=$fechaunidad; $rrhh[$i]['firmacargo']=$firmacargo; $rrhh[$i]['firmaporcip']=$firmaporcip;
		$rrhh[$i]['firmaporcargo']=$firmaporcargo; $rrhh[$i]['firmaporunidadd']=$firmaporunidad; $rrhh[$i]['conflictosocial_id']=$conflictosocial_id;
		$rrhh[$i]['fecharegistro']=$fecharegistro; $rrhh[$i]['estado']=$estado; $rrhh[$i]['revisado']=$revisado;
		$rrhh[$i]['nroni']=$nroni; $rrhh[$i]['modovalida']=$modovalida;$rrhh[$i]['cantidadreg']=$cantidadreg;
		$rrhh[$i]['nipnro']=$nipnro; $rrhh[$i]['Parrafo']=$Parrafo;
		$rrhh[$i]['FechaRegistro_NIParrafo']=$FechaRegistro_NIParrafo; $rrhh[$i]['estado_NIParrafo']=$estado_NIParrafo;
		$rrhh[$i]['idparr']=$idparr;

		// Nombre del que firma
		if($firmacip==null){
			$rrhh[$i]['dnifirma']='null'; $rrhh[$i]['nombrefirma']='null'; $rrhh[$i]['unidadfirma']='null';
		}else{
			$query1 = "SELECT maspe_dni, concat(RTRIM(TGRAD_DES),' PNP ',RTRIM(MASPE_PATER),' ',RTRIM(m.MASPE_MATER),' ',RTRIM(MASPE_NOMB)) AS nombre, unidad as unidadefectivo, coduni as codunifirma  FROM [DIPER_DIRTEL].[dbo].[MASPE] m,[DIPER_DIRTEL].[dbo].TABUNI b, TGRAD g where m.MASPE_CODUNILR=b.coduni and m.TGRAD_COD=g.TGRAD_COD AND MASPE_CARNE ='$firmacip'";
			$result1 = odbc_exec($link_maspol, $query1);
			while(odbc_fetch_row($result1)){
				$dnifirma=odbc_result($result1, 1); $nombrefirma=odbc_result($result1, 2); $unidadefectivo=odbc_result($result1, 3); $codunifirma=odbc_result($result1, 4);
				$rrhh[$i]['dnifirma']=$dnifirma; $rrhh[$i]['nombrefirma']=$nombrefirma; $rrhh[$i]['unidadfirma']=$unidadefectivo; $rrhh[$i]['codunifirma']=$codunifirma;

			}
		}
		// Nombre del que registra
		$query1 = "SELECT maspe_dni, concat(RTRIM(TGRAD_DES),' PNP ',RTRIM(MASPE_PATER),' ',RTRIM(m.MASPE_MATER),' ',RTRIM(MASPE_NOMB)) AS nombre, unidad as unidadefectivo, coduni as codunireg FROM [DIPER_DIRTEL].[dbo].[MASPE] m,[DIPER_DIRTEL].[dbo].TABUNI b, TGRAD g where m.MASPE_CODUNILR=b.coduni and m.TGRAD_COD=g.TGRAD_COD AND MASPE_CARNE ='$usuarioregistro'";
		$result1 = odbc_exec($link_maspol, $query1);
		while(odbc_fetch_row($result1)){
			$dniregistra=odbc_result($result1, 1); $nombreregistra=odbc_result($result1, 2); $unidaderegistra=odbc_result($result1, 3); $codunireg=odbc_result($result1, 4);
			$rrhh[$i]['dniregistra']=$dniregistra; $rrhh[$i]['nombreregistra']=$nombreregistra; $rrhh[$i]['unidaderegistra']=$unidaderegistra; $rrhh[$i]['codunireg']=$codunireg; $rrhh[$i]['usuarioregistra']=$usuarioregistro;

		}


		$i++;$reg++;
	}
	if(count($rrhh)>0){
		$data=array('stateResponse'=>'0','description'=>'ok','data'=>$rrhh);
		echo json_encode($data);exit;
	}else{
		$dataError=array('stateResponse'=>'1','description'=>'empty');
		echo json_encode($dataError);exit;
	}


}
// Fin Cenopol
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
function GetDataSidpol($vdniRecibido){
	$dnim = str_pad(trim($vdniRecibido), 8, '0', STR_PAD_LEFT);
	$link = Conectarse_denuncia();
	$rrhh=array();

	// $query="select p.apellido_paterno, p.apellido_materno, p.nombre, d.fec_hora_hecho, d.fec_registro, cfg.descripcion, ct.Materia, ct.Tipo, ct.[Sub Tipo], c.DescripcionComisaria, cd.contenido, tv.descripcion as tvia, dis.nombre as ddist, ubicacion, d.id_doc_denuncia, pdd.cod_situacion_persona, cfg.descripcion as situaciondenuncia, p.id_persona, ct.[Modalidad]  from Denuncia d, PersonaDocDenuncia pdd, Persona p, tipificaciondenuncia td, consultatipificacion ct, Comisarias c, cfgTablaMaestra cfg, ContenidoDenuncia cd, Tipo_Via tv, Distrito dis where pdd.id_doc_denuncia=d.id_doc_denuncia and p.ID_PERSONA=pdd.id_persona and td.id_doc_denuncia=d.id_doc_denuncia and ct.Id=td.id_modalidad and c.id_comisaria=d.id_comisaria and cfg.codigo=pdd.cod_situacion_persona and cd.id_doc_denuncia=d.id_doc_denuncia and  tv.cod_via=d.tipo_via and dis.id_dist=d.id_distrito and p.dni='$dnim' order by d.fec_registro  asc";
	$query="select p.apellido_paterno, p.apellido_materno, p.nombre, d.fec_hora_hecho, d.fec_registro, cfg.descripcion, tmt.descripcion Materia, tt.descripcion Tipo, tst.descripcion [Sub Tipo], c.DescripcionComisaria, cd.contenido, tv.descripcion as tvia, dis.nombre as ddist, ubicacion, d.id_doc_denuncia, pdd.cod_situacion_persona, cfg.descripcion as situaciondenuncia, p.id_persona, tm.descripcion [Modalidad] from Denuncia d, PersonaDocDenuncia pdd, Persona p, tipificaciondenuncia td, TipificacionModalidad tm,TipificacionSubTipo tst,TipificacionTipo tt , TipificacionMateria tmt, Comisarias c, cfgTablaMaestra cfg, ContenidoDenuncia cd, Tipo_Via tv, Distrito dis where pdd.id_doc_denuncia=d.id_doc_denuncia and p.ID_PERSONA=pdd.id_persona and td.id_doc_denuncia=d.id_doc_denuncia and td.id_modalidad = tm.id_modalidad and tm.id_subtipo = tst.id_subtipo and tst.id_tipo = tt.id_tipo and tt.id_materia = tmt.id_materia and c.id_comisaria=d.id_comisaria and cfg.codigo=pdd.cod_situacion_persona and cd.id_doc_denuncia=d.id_doc_denuncia and  tv.cod_via=d.tipo_via and dis.id_dist=d.id_distrito and p.dni='$dnim' order by d.fec_registro  asc";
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
function tokenIsValid($cip_usu,$token,$vConectDirin,$vidapp,$vlinkSaga,$vlinkSerpol,$vlinkDircri,$vlinkReniec,$vlinkSerpol_prueba){

	//EVALUAR EL ID QUE SOLICITA EL SW, PARA NO AMARRAR SOLO USUARIOS SIPOL A LOS SW
	if($vidapp=="1" || $vidapp=="7" || $vidapp=="8" || $vidapp=="9" ||  $vidapp=="10"  || $vidapp=="11"  || $vidapp=="12" ||  $vidapp=="13" || $vidapp=="15" ){//CAMBIAR POR ID ORIGINAL(VERIFICA LA TABLA QUE CONTENGA EL TOKEN SEGUN APP)
		$query="select nombre from usuarios where idusuarios='$cip_usu' and token='$token' and estado=1";
		$result=mysqli_query($vConectDirin,$query);
		return ($result->num_rows>0)?true:false;
	}elseif( $vidapp=="14"){ // Saga
		$query="select name from users where cip='$cip_usu' and token_sesion='$token' and estado=1"; 
		$result=mysqli_query($vlinkSaga,$query);
		return ($result->num_rows>0)?true:false;
	}elseif( $vidapp=="16"){ // Dircri
		$query="select nro_dni from users where nro_dni='$cip_usu' and token_session='$token' and estado=1";
		$result=mysqli_query($vlinkDircri,$query);
		return ($result->num_rows>0)?true:false;
	}elseif($vidapp=="17"){
		$query="select cip_usu from users where cip_usu='$cip_usu' and token_session='$token' and estado=1";
		$result=mysqli_query($vlinkSerpol,$query);
		return ($result->num_rows>0)?true:false;
	}elseif($vidapp=="22"){
		$query="select cip_usu from serpol.users where cip_usu='$cip_usu' and token='$token' and estado=1";
		$result=mysqli_query($vlinkSerpol_prueba,$query);
		return ($result->num_rows>0)?true:false;
	}elseif($vidapp=="19"){
		$query="select cip from bd_reniec.users where cip='$cip_usu' and token_session='$token'";
		$result=mysqli_query($vlinkReniec,$query);
		return ($result->num_rows>0)?true:false;
	}


	return false;
}


function guardarAuditoriaDetalle($vcip_usu,$vdniRecibido,$vswMetodo,$vidapp,$vidRef,$vConectDirin){
	$nac='0';
	$fechaact=date("Y-m-d"); $horaact=date("H:i:s");
	$fecha=date("Y-m-d H:i:s");
	$horaact=date("H:i:s");
	if($vidapp=="1" || $vidapp=="7" || $vidapp=="8" || $vidapp=="9" ||  $vidapp=="10"  || $vidapp=="11"  || $vidapp=="12" ||  $vidapp=="13" || $vidapp=="15"){//CAMBIAR POR ID ORIGINAL(VERIFICA LA TABLA QUE CONTENGA EL TOKEN
		$sentenciaMYSQL = "INSERT INTO auditoria_referencias (usuarios_idusuarios, referenciado, motivo, fecha, hora,servicioweb,aplicativo,idauditoria_referencias_unica)  
			VALUES('$vcip_usu', '$vdniRecibido', '$vswMetodo', '$fechaact','$horaact','$vswMetodo','$vidapp','$vidRef')";
		mysqli_query($vConectDirin,$sentenciaMYSQL) or die("Query: $sentenciaMYSQL <br />Error: ".mysqli_error($vConectDirin));
	}elseif( $vidapp=="14" || $vidapp=="16" || $vidapp=="17" || $vidapp == "19" || $vidapp == "22"){
		// solo va grabar en auditoria_referencias considerando el 1 idref
		$sentenciaMYSQL = "INSERT INTO auditoria_referencias_no_pi3 (usuarios_idusuarios, referenciado, motivo, fecha, hora,servicioweb,aplicativo,idauditoria_referencias_unica)  
			VALUES('$vcip_usu', '$vdniRecibido', '$vswMetodo', '$fechaact','$horaact','$vswMetodo','$vidapp','$vidRef')";
		mysqli_query($vConectDirin,$sentenciaMYSQL) or die("Query: $sentenciaMYSQL <br />Error: ".mysqli_error($vConectDirin));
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
