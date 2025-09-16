<?php 

	
	if(isset($_GET['desde']) && isset($_GET['hasta']) && isset($_GET['cip_operador'])&& isset($_GET['pag'])){
		$desde = $_GET['desde'];
		$hasta = $_GET['hasta'];
		$operador = $_GET['cip_operador'];
		$pag = $_GET['pag'];

		$servicio="https://sigcpd.policia.gob.pe:7071/PublicacionSW.svc?wsdl";
		$parametros=array();

		$parametros['FechaDesde']="$desde";
		$parametros['FechaHasta']="$hasta";
		$parametros['Pagina']="$pag";
		$parametros['Usuario']="DIRIN";
		$parametros['Clave']="HERRERADIRIN2021";
		$parametros['Sistema']="1";
		$parametros['Operador']="$operador";

		$client = new SoapClient($servicio,$parametros);
		$client->__setLocation($servicio);

		$xml=$client->Publicaciones($parametros);

		echo json_encode($xml);
	}else{
		$rpta = array('data' =>  'Error Service');
		echo json_encode($rpta);exit;
	}

 ?>
