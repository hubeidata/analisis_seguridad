<?php
/*
	$link = odbc_connect("MSSQLCENOPOL_DIRTEL", "usuario_esalas", "Edison831.1");
	$query="SELECT top 1 Col1 FROM Delito ";
	//echo $query; exit;
	$result = odbc_exec($link, $query);
	$i = 0; $reg=1;
	$cantidadreg=odbc_num_rows($result);
	odbc_fetch_row($result);
	$cip=odbc_result($result, 1);
	echo $cip;*/
/*
	$link2 = odbc_connect("MySDNNAME", "usuario_esalas", "Denuncia195.");
	$query="select nombre from departamento where id_dpto=2";
	$result = odbc_exec($link2, $query);
	odbc_fetch_row($result);
	$alias=odbc_result($result, 1);
	echo $alias;*/

/*
$link2 = odbc_connect("MSSQLDIPER_DIRTEL", "usuario_bedoya", "Masp0l195.");
$query="select * from maspe where maspe_carne=31634748";
$result = odbc_exec($link2, $query);
odbc_fetch_row($result);
$alias=odbc_result($result, 1);
echo $alias;
*/
$link2 = odbc_connect("MI_POLICIA_CIUDADANO", "MiPoliciaDigital", "147258369");
echo $query="select * from Mipolicia.TipoIncidente"; exit();
$result = odbc_exec($link2, $query);
odbc_fetch_row($result);
$alias=odbc_result($result, 1);
echo $alias;
/*

[MySDNNAME]
Driver = ODBC Driver 17 for SQl Server
Trace = Yes
Server = 192.168.20.21
port=1433
Database = SISDEWEB

[MSSQLTestnew]
Driver = ODBC Driver 17 for SQl Server
Trace = Yes
Server = tcp:172.31.1.53\DIADCECO,49878
Database=DIPER

[MSSQLDIPER_DIRTEL]
Driver = ODBC Driver 17 for SQl Server
Trace = Yes
Server = tcp:172.31.1.53\DIADCECO,49878
Database=DIPER_DIRTEL*/




	
?>

