<?php

namespace App\Audita;

use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class Tokens
{
    public function __construct()
    {
        $this->middleware(['auth','verified']);
    }   

    public static function token_sesion()
    {
        $date = new \DateTime();
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < 5; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        $codigo = $randomString.rand(10000, 99999);
        $generate_token = $date->format('YmdHis').$codigo.Auth::user()->cip;
        $generatetoken = DB::table('users')
        ->where('id','=',Auth::user()->id)
        ->update([
            'token_sesion' => base64_encode($generate_token),
            'fecha_sesion' => $date->format('Y-m-d H:i:s'),
            'ip_sesion' => \Request::ip(),
        ]);
        try {
            $auditasesion = DB::table('audita_sesion')
            ->insert([
                'usuario' => Auth::user()->cip,
                'fecha_reg' => $date->format('Y-m-d H:i:s'),
                'ip' => \Request::ip(),
                'token_sesion' => base64_encode($generate_token),
    
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
        // return $data;
    }
    
}
