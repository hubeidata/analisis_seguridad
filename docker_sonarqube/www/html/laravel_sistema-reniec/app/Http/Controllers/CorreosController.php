<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\CorreoMailable;
use Illuminate\Support\Facades\Mail;

class CorreosController extends Controller
{
    public function actaCreacion(Request $request)
    {
       // dd($request->correo_institucional);

//

        $correoActaCreacion = new CorreoMailable;


        Mail::to($request->correo_institucional)->send($correoActaCreacion);
        //Mail::to($request->correo_personal)->send($correoActaCreacion);

        return "correo electronico enviado" ;
    }

}
