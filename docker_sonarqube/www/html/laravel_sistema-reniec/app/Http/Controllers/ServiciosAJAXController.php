<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiciosAJAXController extends Controller
{


    function ServicioMaspol(Request $request){

       // dd($request->all());
       // $urlMaspol="https://dirin.policia.gob.pe/Buh0_Servici0s/serviciosweb.php?cip=$request->cip&idapp=7&idref=1&op=maspolcip&tk=".Auth::user()->token_session;
        $urlMaspol="http://192.168.15.22/Buh0_Servici0s/serviciosweb.php?cip=$request->cip&idapp=19&idref=1&op=maspolcip&tk=".Auth::user()->token_session;

        $json = file_get_contents($urlMaspol);
        $jsonObj = json_decode($json);
        if(!empty($jsonObj->data[0])){
            $finaljson = $jsonObj->data[0];
        }else{
            $finaljson=[];
        }
        return response()->json(
            $finaljson
        );
    }
}
