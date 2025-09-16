<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
include("conexion.inc.php");
date_default_timezone_set('America/Lima');
$link_pi3 = Conectarse_dirin();
$link_recuperacelularya = Conectarse_recuperacelularya();
$id_celular = $_GET['k'];
$correo = $_GET['l'];
$token = $_GET['token'];

$sqltoken = "select idusuarios from usuarios where token='$token'";
$rstoken = mysqli_query($link_pi3,$sqltoken);
$ntoken = mysqli_num_rows($rstoken);
if($ntoken == 1){

  $sqltoken = "select idusuarios from tele where token='$token'";
  $rstoken = mysqli_query($link_pi3,$sqltoken);
  $ntoken = mysqli_num_rows($rstoken);

  require 'PHPMailer/Exception.php';
  require 'PHPMailer/PHPMailer.php';
  require 'PHPMailer/SMTP.php';

  $mail = new PHPMailer(true);

  try {
      //Server settings
      $mail->SMTPDebug = $smtp_debug;                      //2 modo bug
      $mail->isSMTP();                                            //Send using SMTP
      $mail->Host       = $smtp_host;                     //Set the SMTP server to send through
      $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
      $mail->Username   = $smtp_username;                     //SMTP username
      $mail->Password   = $smtp_password;                               //SMTP password
      $mail->SMTPSecure = $smtp_secure;            //Enable implicit TLS encryption
      $mail->Port       = $smtp_port;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

      //Recipients
      $mail->setFrom($smtp_username, 'Pi3');
      $mail->addAddress($correo);     //Add a recipient
      //$mail->addAddress('ellen@example.com');               //Name is optional
      /*
      $mail->addReplyTo('info@example.com', 'Information');
      $mail->addCC('cc@example.com');
      $mail->addBCC('bcc@example.com');

      //Agregar archivos adjuntos
      $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
      $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name*/

      //Content
      $mail->isHTML(true);                                  //Set email format to HTML
      $mail->Subject = 'RECUPERACION DE CELULAR';

      // Para abrir un archivo html
      /*
      $file = fopen("bodyEmails.html","r");
      $str = fread($file, filesize("bodyEmail.html"));
      $str = trim($str);
      fclose($file);
      $mail->Body    = $str;*/
      $mail->Body    = '<!doctype html>
      <html lang="en">
        <head>
          <meta charset="utf-8">
          <meta name="viewport" content="width=device-width, initial-scale=1">
          <title>Mensaje Saga!</title>
        </head>
      
      
        <body>
        <div style="font:inherit;font-size:100%;margin:0;padding:0;background-color:#f5f5f5;font-family:Arial,sans-serif;font-size:14px;color:#575757;line-height:1.5">
      <div dir="ltr">
        <table role="presentation" style="max-width:615px;vertical-align:top;margin:0 auto;padding:0;font:inherit;border-spacing:0;border-collapse:collapse"><tbody><tr height="50px;" style="vertical-align:bottom;background-color:#f5f5f5;font-size:11px;color:#575757"><td style="text-align:right;padding-bottom:5px;padding-right:5px;padding-left:5px">
              <span dir="ltr">
                SISTEMA SAGA: DIRIN-DEPGEINF
              </span>
            </td></tr><tr><td colspan="2" height="100%" style="background-color:#ffffff">
              <div dir="ltr">
                <img align="center" alt="ERROR DE IMAGEN" src="https://drive.google.com/uc?id=1M8gOwPtT8CidxvlXR1NcyiTbm6KtlMfr" width="600" style="max-width:600px;padding-bottom:0;display:inline!important;vertical-align:bottom;border:0;height:auto;outline:none;text-decoration:none" class="m_-5023203477874687135mcnImage CToWUd" data-bit="iit">
              
      
              </div>
      
      
              
      
      <div style="padding:0 10%;color:#202124"><p dir="ltr" style="margin:0px 0px 10px 0px">
        <span style="font-weight:bold;color:blue" style="">TUS CREDENCIALES SON : </span>
      </p>
      <p dir="ltr" style="margin:0px 0px 10px 0px">
      <span style="font-weight:bold;color:blue"><a>CIP : {{$cip}}  </a></span>
      </p>
      <p dir="ltr" style="margin:0px 0px 10px 0px">
      <span style="font-weight:bold;color:blue" style="">TU TOKEN SAGA ES  : ( {{ $token }} )</span>
      
      </p>
      </div>
      <img align="center" alt="ERROR DE IMAGEN" src="https://drive.google.com/uc?id=11myjUDgv3MFu2HCOOY1nzpOk03e8SMaO" width="600" style="max-width:600px;padding-bottom:0;display:inline!important;vertical-align:bottom;border:0;height:auto;outline:none;text-decoration:none" class="m_-5023203477874687135mcnImage CToWUd" data-bit="iit">
      </div>
      
      
        </body>
      </html>';
      


      $mail->send();
      $data=array('stateResponse'=>'200','description'=>'ENVIADO CORRECTAMENTE');	
      echo json_encode($data);exit;
  } catch (Exception $e) {
      $dataError=array('stateResponse'=>'402','description'=>$mail->ErrorInfo);	
      echo json_encode($dataError);exit;
  }

}else{
  $dataError=array('stateResponse'=>'401','description'=>'NO AUTORIZADO');	
  echo json_encode($dataError);exit;
}


