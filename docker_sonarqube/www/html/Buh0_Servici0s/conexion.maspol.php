<?php 
// Fichero con los datos de conexion a la BBDD
	function Conectarse()
		{
		$db_host="192.168.10.201";
		$db_nombre="bd_dirin"; 
		$db_user="hera";
		$db_pass="Edison831.1"; 
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos.");
		mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
		return $link;
		}
	
	function Conectarse_entidades()
		{
		$db_host="192.168.15.23";
		$db_nombre="bd_entidades"; 
		$db_user="prueba";
		$db_pass="prueba"; 
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos.");
		mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
		return $link;
		}

	function Conectarse_sagitario()
		{
		$db_host="192.168.10.201";
		$db_nombre="sagitario"; 
		$db_user="hera";
		$db_pass="Edison831.1"; 
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos.");
		mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
		return $link;
		}

	function Conectarse_bd_ig()
			{
			$db_host="192.168.15.23";
			$db_nombre="bd_ig";
			$db_user="prueba";
			$db_pass="prueba";
			$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos Personal.");
	mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
	return $link;
	
}

	function Conectarse_DIPER()
	{
		$link = odbc_connect("MSSQLTest", "usuario_DIRIN", "Edison831.1");
		return $link;
	}
	function Conectarse_DIPER_new()
	{
		//$link = odbc_connect("MSSQLTestnew", "usuario_bedoya", "Edison831.1");
		$link = odbc_connect("MSSQLDIRTELNEW", "usuario_bedoya", "EdisonMasp0l831.1........1111");
		return $link;
	}

	function Conectarse_DIPER_DIRTEL()
	{
		$link = odbc_connect("MSSQLDIPER_DIRTEL", "usuario_bedoya", "Edison831.1");
		return $link;
	}



	function Conectarse_SIDPOL()
	{
		$link = odbc_connect("MyDSNName", "usuario_esalas", "Denuncia.195");
		return $link;
	}
?>
