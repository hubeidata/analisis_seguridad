<?php

namespace App\Audita;

use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuditaUsuarios
{
    public function __construct()
    {
        $this->middleware(['auth','verified']);
    }

    public static function audita_sesion(array $data)
    {
        $date = new \DateTime();
        $data = DB::connection('mysql_dirin')
            ->table("auditoria_ingresos")
            ->insert([
            'usuarios_idusuarios' => $data['usuario'],
            'fecha' => $date->format('Y-m-d'),
            'hora' => $date->format('H:i:s'),
            'ip_utilizada' => \Request::ip(),
            'accion' => "INGRESO AL SUPERBUHO WEB",
            'estado' => 1
        ]);
    }

    public static function audita_servicios(array $data)
    {
        // tipo 1 dni , 2 cip , 3 nombres
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
            if(strpos($user_agent, 'MSIE') !== FALSE)
               $nombre_navegador= 'Internet explorer';
             elseif(strpos($user_agent, 'Edge') !== FALSE) //Microsoft Edge
                $nombre_navegador= 'Microsoft Edge';
             elseif(strpos($user_agent, 'Trident') !== FALSE) //IE 11
                $nombre_navegador= 'Internet explorer';
             elseif(strpos($user_agent, 'Opera Mini') !== FALSE)
                 $nombre_navegador= "Opera Mini";
             elseif(strpos($user_agent, 'Opera') || strpos($user_agent, 'OPR') !== FALSE)
                $nombre_navegador= "Opera";
             elseif(strpos($user_agent, 'Firefox') !== FALSE)
                $nombre_navegador= 'Mozilla Firefox';
             elseif(strpos($user_agent, 'Chrome') !== FALSE)
                $nombre_navegador= 'Google Chrome';
             elseif(strpos($user_agent, 'Safari') !== FALSE)
                $nombre_navegador= "Safari";
             else
                $nombre_navegador= 'SIN DETECTAR NAVEGADOR';  
        
        $date = new \DateTime();
        return $data = DB::table('audita_servicios')->insert([
            'user_reg' => Auth::user()->cip,
            'fecha_reg' => $date->format('Y-m-d H:i:s'),
            'tipo' => $data['tipo'],
            'item_buscado' => $data['item_buscado'],
            'documento' => $data['documento'],
            'token_busqueda' =>  Auth::user()->token_sesion,
            'ip' => \Request::ip(),
            'navegador' =>  strtoupper($nombre_navegador),
        ]);
    }

  
}
