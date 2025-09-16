<?php

namespace App\Audita;

use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class BloqueoController
{
    public function __construct()
    {
        $this->middleware(['auth','verified']);
    }   

    public static function DenegarAccesoDiseno()
    {
        if(Auth::user()->modulo_17 == 1 && Auth::user()->estado == 1){
            return true;
        }else{
            Auth::logout();
            return false;
        }
    }

    public static function sistemaActivoDiseno()
    {
        return $modulos_saga = DB::table('modulos_saga')
        ->where([
            ['id','=',17],
            ['activo','=',1]
            ])
        ->exists();
    }


    
}
