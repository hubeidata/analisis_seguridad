<?php
function Conectarse()
{
		$db_host="192.168.15.23";
		$db_nombre="bd_entidades";
		$db_user="prueba";
		$db_pass="vehiculos123@.";
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos Entidad.");
mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
return $link;
}

function Conectarse_rq()
		{
		$db_host="192.168.10.201";
		$db_nombre="bd_dirin";
		$db_user="hera";
		$db_pass="Edison831.1";
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos Inti.");
mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
return $link;
}

function Conectarse_ref()
		{
		$db_host="192.168.10.201";
		$db_nombre="bd_referencias";
		$db_user="hera";
		$db_pass="Edison831.1";
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos Horus.");
mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
return $link;
}

function Conectarse_maspol()
		{
		$db_host="192.168.15.25";
		$db_nombre="bd_personalpnp";
		$db_user="dbcocor";
		$db_pass="dbcocor";
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos Personal.");
mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
return $link;
}

function Conectarse_bd_ig()
		{
		$db_host="192.168.15.23";
		$db_nombre="bd_ig";
		$db_user="prueba";
		$db_pass="vehiculos123@.";
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos Personal.");
mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
return $link;
}
function Conectarse_saga()
		{
		$db_host="192.168.15.23";
		$db_nombre="bd_saga"; 
		$db_user="prueba";
		$db_pass="vehiculos123@.";
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos.");
		mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
		return $link;
		}
function Conectarse_dircri()
{
	$db_host="192.168.15.23";
	$db_nombre="bd_dircri";
	$db_user="prueba";
	$db_pass="vehiculos123@.";
	$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos.");
	mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
	return $link;
}
function Conectarse_reniec()
{
	$db_host="192.168.15.23";
	$db_nombre="bd_reniec";
	$db_user="prueba";
	$db_pass="vehiculos123@.";
	$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos.");
	mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
	return $link;
}

function Conectarse_dirin(){	
	$db_host="192.168.10.201";
	$db_nombre="bd_dirin";
	$db_user="user55";
	$db_pass="bdDirinS3rpol";
	$link=mysqli_connect($db_host,$db_user,$db_pass) or die("Error conectando base de datosss");
	mysqli_select_db($link,$db_nombre) or die("Error seleccionando base de datosss");
	return $link;
}
function Conectarse_recuperacelularya(){
	$db_host="192.168.15.23"; 
	$db_nombre="recuperacelularya"; 
	$db_user="user55"; 
	$db_pass="4rt3m1saS3rpol"; // 
	$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos.");
	mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
return $link;
}
function Conectarse_DIPER()
	{
		$link = odbc_connect("MSSQLTest", "usuario_DIRIN", "Edison831.1");
		return $link;
	}
function Conectarse_DIPER_DIRTEL() //Actualizado hasta la fecha
	{ 
		// $link = odbc_connect("MSSQLDIPER_DIRTEL", "usuario_bedoya", "Masp0l195.");
		$link = odbc_connect("MSSQLDIRTELNEW", "usuario_bedoya", "EdisonMasp0l831.1.....");
		return $link;
	}
function Conectarse_diper_new(){
		// $link = odbc_connect("MSSQLTestnew", "usuario_bedoya", "Masp0l195.");
		$link = odbc_connect("MSSQLDIRTELNEW", "usuario_bedoya", "EdisonMasp0l831.1.....");
		return $link;
	}
function Conectarse_denuncia(){
		$link = odbc_connect("MySDNNAME", "usuario_bedoya", "Edison831.1");
		return $link;
	}
function Conectarse_CENOPOL()
{
	$link = odbc_connect("MSSQLCENOPOL_DIRTEL", "usuario_esalas", "CenoP0L195......"); 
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


function Conectarse_orion()
{
		$db_host="192.168.15.23";
		$db_nombre="orion";
		$db_user="prueba";
		$db_pass="vehiculos123@.";
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos Entidad.");
mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
return $link;
}

function conectarse_serpol(){

		$db_host="192.168.15.23";
		$db_nombre="serpol";
		$db_user="prueba";
		$db_pass="vehiculos123@.";
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos Personal.");
mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
return $link;
}

function conectarse_serpol_prueba(){

		$db_host="192.168.15.23";
		$db_nombre="serpol";
		$db_user="prueba";
		$db_pass="vehiculos123@.";
		$link=mysqli_connect($db_host, $db_user, $db_pass) or die ("Error conectando a la base de datos Personal.");
mysqli_select_db($link,$db_nombre) or die("Error seleccionando la base de datos.");
return $link;
}
// Parametros de correo
$smtp_debug = 0; //2 modo bug 0 sin bug
$smtp_host      = 'smtp.gmail.com';                    
$smtp_secure = 'ssl';
$smtp_port = '465';
$smtp_username = 'luisantonyhg@gmail.com';   
$smtp_password = 'tpkkbxxohfbextwf'; 


?>

