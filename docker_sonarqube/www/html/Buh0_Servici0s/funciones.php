<?php 

	function buscar_registros_pi3($dni, $detalle,$linkEntidades,$linkReferencias,$linkDirin){

		
		$pi3=array();
		$nro=1;


		
		$query = "SELECT idpersona FROM persona WHERE documento_nro='$dni'";
		$resultado = mysqli_query($linkEntidades,$query);


		/////buscar referencias en refpi3
		$nrow=mysqli_num_rows($resultado);
		if($nrow>0){//var_dump('holaC');

			$row=mysqli_fetch_object($resultado);
			$idpersona = $row->idpersona;
			$qrpi3= "SELECT direccion, fecha_hecho, sumilla FROM implicados_policial ip inner join policial p on ip.policial_idpolicial=p.idpolicial WHERE ip.estado=1 and p.estado=1 and persona_idpersona ='" . $idpersona ."'";
			
			$rspi3 = mysqli_query($linkDirin,$qrpi3);
			$nrowpi3=mysqli_num_rows($rspi3);
			if($nrowpi3>0){	
				while ($rowpi3=mysqli_fetch_object($rspi3)){	


					$direccion = $rowpi3->direccion;
					$fecha = $rowpi3->fecha_hecho;
					$sumilla = $rowpi3->sumilla;
					
					//$pi3[$nro]['nro']=$nro;
					$pi3[$nro]['direccion']=$direccion;
					$pi3[$nro]['fecha']=$fecha;					
					$pi3[$nro]['descripcion']=utf8_encode($sumilla);
					$nro++;
				}
			//	return $pi3;
			}
			//return 0;
		}		
		//var_dump('holaT');

		/////buscar referencias en refcivil
		//$link3=Conectarse_ref();
		$query = "SELECT codigo FROM persona WHERE nro in (" . $dni . "," . (int)$dni . ")";	
		$resultado = mysqli_query($linkReferencias,$query);
 		$swchk=0;
		//var_dump('hola');
		$nrow=mysqli_num_rows($resultado);
		if($nrow>0){
			while($row=mysqli_fetch_object($resultado)){

				$idpersona = $row->codigo;
				//var_dump($idpersona);
				$qrpi3= "SELECT lugar, fecha, resumen FROM refcivil where codigo  ='" . $idpersona ."'";
			//	var_dump($qrpi3);
				$rspi3 = mysqli_query($linkReferencias,$qrpi3);
				$nrowpi3=mysqli_num_rows($rspi3);
				if($nrowpi3>0){	
					while ($rowpi3=mysqli_fetch_object($rspi3)){
						//var_dump($idpersona);
						$direccion = $rowpi3->lugar;
						$fecha = $rowpi3->fecha;
						$sumilla = $rowpi3->resumen;
						
						//$pi3[$nro]['nro']=$nro;
						$pi3[$nro]['direccion']=utf8_encode(trim($direccion));
						$pi3[$nro]['fecha']=$fecha;					
						$pi3[$nro]['descripcion']=utf8_encode($sumilla);
						$nro++;
					}
								}
			}
		}


		/////buscar referencias en otros detalles
		//$link3=Conectarse_ref();
		$query = "SELECT Campo5, Campo7, Campo4, Resumen FROM documentoreferenciadetalle WHERE nrodocumentoidentidad in (" . $dni . "," . (int)$dni . ")";
		$resultado = mysqli_query($linkReferencias,$query);
 		$swchk=0;
		$nrow=mysqli_num_rows($resultado);
		if($nrow>0){
			while($row=mysqli_fetch_object($resultado)){
				$direccion = $row->Campo5;
				$fecha = $row->Campo7;
				$sumilla = $row->Campo4.' '.$row->Resumen;
				
				//$pi3[$nro]['nro']=$nro;
				$pi3[$nro]['direccion']=utf8_encode(trim($direccion));
				$pi3[$nro]['fecha']=$fecha;					
				$pi3[$nro]['descripcion']=utf8_encode($sumilla);
				$nro++;
			}
					//return $pi3;
					//return $query;
		}

		/////buscar cip para dci
		$service_url="http://192.168.15.20/ws_PI3/ws_rrhh.php?peticion=pordni&detalle=$detalle&dni=$dni";
		$rpta=file_get_contents($service_url);
		$rrpp=json_decode($rpta, true);
		//var_dump($rrpp);
		$error=$rrpp["codigo"];
		if($error=='000'){
			$cip=$rrpp['registro']['cip'];

			/////buscar referencias dci
			//$link3=Conectarse_ref();
			$query = "SELECT carnet, resumen FROM dci WHERE carnet=$cip";
			$resultado = mysqli_query($linkReferencias,$query);
	 		$swchk=0;
			$nrow=mysqli_num_rows($resultado);
			if($nrow>0){
				while($row=mysqli_fetch_object($resultado)){
					$direccion = $row->carnet;
					$sumilla = utf8_encode($row->resumen);
					
					//$pi3[$nro]['nro']=$nro;
					$pi3[$nro]['direccion']=trim($cip);
					$pi3[$nro]['fecha']="";					
					$pi3[$nro]['descripcion']=$sumilla;
					$nro++;
				}
			}		

			/////buscar cip para pad
			$query = "SELECT acta, fechaacta, asunto  FROM pad WHERE carnet=$cip";
			$resultado = mysqli_query($linkReferencias,$query);
	 		$swchk=0;
			$nrow=mysqli_num_rows($resultado);
			if($nrow>0){
				while($row=mysqli_fetch_object($resultado)){
					$acta = $row->acta;
					$fecha = $row->fechaacta;
					$sumilla = utf8_encode($row->asunto);
					
					//$pi3[$nro]['nro']=$nro;
					$pi3[$nro]['direccion']=trim($acta);
					$pi3[$nro]['fecha']=$fecha;					
					$pi3[$nro]['descripcion']=trim($sumilla);
					$nro++;
				}
			}		


			/////buscar cip para refpnp
			$query = "SELECT dia, mes, anio, lugar, resumen  FROM refpnp WHERE carnet=$cip";
			$resultado = mysqli_query($linkReferencias,$query);
	 		$swchk=0;
			$nrow=mysqli_num_rows($resultado);
			if($nrow>0){
				while($row=mysqli_fetch_object($resultado)){
					$lugar = $row->lugar;
					$fecha = trim($row->dia).'/'.trim($row->mes).'/'.trim($row->anio);
					$sumilla = utf8_encode($row->resumen);
					
					//$pi3[$nro]['nro']=$nro;
					$pi3[$nro]['direccion']=trim($acta);
					$pi3[$nro]['fecha']=$fecha;					
					$pi3[$nro]['descripcion']=trim($sumilla);
					$nro++;
				}
			}	

		} //fin buscar cip


		/////buscar cip para viajes
		$query = "SELECT tipodoc, nro, siglas, fecha, motivo, periodo, lugarvisita, pais  FROM viajes WHERE dni in (" . $dni . "," . (int)$dni . ")";
//		var_dump($query); exit;
		$resultado = mysqli_query($linkReferencias,$query);
 		$swchk=0;
		$nrow=mysqli_num_rows($resultado);
		if($nrow>0){
			while($row=mysqli_fetch_object($resultado)){
				$lugar = trim($row->lugarvisita).' '.trim($row->pais);
				$fecha = trim($row->fecha);
				$sumilla = trim($row->tipodoc).' '.trim($row->nro).' '.trim($row->siglas).'.- PERIODO: '.trim($row->periodo);
				
				//$pi3[$nro]['nro']=$nro;
				$pi3[$nro]['direccion']=utf8_encode($lugar);
				$pi3[$nro]['fecha']=$fecha;					
				$pi3[$nro]['descripcion']=utf8_encode($sumilla);
				$nro++;
			}
		}

		if(count($pi3)){
			//var_dump($pi3);
			return $pi3;
		}else{
			//var_dump('hola');
			return 0; 			
		}
	}


function utf8_converter($array)
{
    array_walk_recursive($array, function(&$item, $key){
        if(!mb_detect_encoding($item, 'utf-8', true)){
                $item = utf8_encode($item);
        }
    });
 
    return $array;
}
 ?>
