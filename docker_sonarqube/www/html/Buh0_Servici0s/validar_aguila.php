<?php 

	
	if(isset($_GET['usu']) && isset($_GET['pwd'])){
		
		$usu = (strlen($_GET['usu'])!=8)?"00".$_GET['usu']:$_GET['usu'];
		$pwd = $_GET['pwd'];

		$servicio="https://sigcpd.policia.gob.pe:7071/CuentaSW.svc?wsdl";
		$parametros=array();

		$parametros['User']="$usu";
		$parametros['Pass']="$pwd";
		$parametros['Sistema']="pi3";

		$client = new SoapClient($servicio,$parametros);
		$client->__setLocation($servicio);

		$xml=$client->Login($parametros);

		echo json_encode($xml);
	}else{
		$rpta = array('data' =>  'Error Service');
		echo json_encode($rpta);exit;
	}

 ?>
