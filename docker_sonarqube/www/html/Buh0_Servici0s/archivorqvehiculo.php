<?php
$vplaca = $_GET("placa");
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


?>