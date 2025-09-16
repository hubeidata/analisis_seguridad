<?php 

	
	if(isset($_GET['idNoti']) && isset($_GET['cip_operador'])){
		$idnot = $_GET['idNoti'];
	
		$operador = $_GET['cip_operador'];

		$servicio="https://sigcpd.policia.gob.pe:7071/PublicacionSW.svc?wsdl";
		$parametros=array();

		$parametros['Id']="$idnot";
		$parametros['Usuario']="DIRIN";
		$parametros['Clave']="HERRERADIRIN2021";
		$parametros['Sistema']="1";
		$parametros['Operador']="$operador";

		$client = new SoapClient($servicio,$parametros);
		$client->__setLocation($servicio);

		$xml=$client->PublicacionAdjunto($parametros);

		echo json_encode($xml);
	}else{
		$rpta = array('data' =>  'Error Service');
		echo json_encode($rpta);exit;
	}

 ?>
