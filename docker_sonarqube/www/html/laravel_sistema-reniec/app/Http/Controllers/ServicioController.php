<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;
use App\Models\User;

class ServicioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function ServicioMaspol(Request $request)
    {
        //dd($request->datacip);
        // $cip_consulta = $request->datacip;
        if(App::environment('local')){
            $urlMaspol = "https://dirin.policia.gob.pe/Buh0_Servici0s/serviciosweb.php?cip=$request->datacip&idapp=15&idref=1&op=maspolcip&tk=MjAyMzAyMTUxNjM1NTnIMDAzMTQwMjAwMzE0MDI5NzM5NDHIMTc3OTEzMzcxMjY2yGQzcGczMW5m";
        }else{
            $urlMaspol="http://192.168.15.22/Buh0_Servici0s/serviciosweb.php?cip=".$request->datacip."&idapp=15&idref=1&op=maspolcip&tk=".Auth::user()->token;
        }

        

        $jsonMaspol = file_get_contents($urlMaspol);
        $jsonMaspolResultado = json_decode($jsonMaspol);
        //dd($json);


        if ($jsonMaspolResultado === null) {
            return ["data" => "secayomaspol"];

        } else {

            if ($jsonMaspolResultado->stateResponse === "0") {


                // return $jsonMaspolResultado;
                $datosmaspol = $jsonMaspolResultado->data[0];
                $cipmaspol = $datosmaspol->cip;
                $codunidadmaspol = $datosmaspol->coduni;
                $dnimaspol = $datosmaspol->dni;
                $gradomaspol = $datosmaspol->grado;
                $nommaspol = $datosmaspol->nom . ' ' . $datosmaspol->pater . ' ' . $datosmaspol->mater;
                $unidadmaspol = $datosmaspol->unidad;

                //despues de obtener los datos en maspol, llevamos el dni a reniec
//                $urlReniec = "https://dirin.policia.gob.pe/Buh0_Servici0s/serviciosweb.php?dni=$dnimaspol&idapp=7&idref=1&op=reniecmenor&tk=MjAyMzAyMTAxMDI3MzTJMDYwMTIzNzA2MDEyMzc3OTc3MTbJNDQ1MjgwMjk4OTPJZDNwZzMxbmY=";
//                $jsonReniec = file_get_contents($urlReniec);
//                $jsonReniecResultado = json_decode($jsonReniec);
////            dd($jsonReniecResultado->codigoMensaje == "Usuario cliente caducado");
//                if ($jsonReniecResultado->codigoMensaje == "Usuario cliente caducado") {
//
//                    $fechanacimientoreniec = 'SIN REGISTROS';
//                    $nompadrereniec = 'SIN REGISTROS';
//                    $nommadrereniec = 'SIN REGISTROS';
//                    $fotoreniec = 'SIN REGISTROS';
//
//                } else {
//                    $fechanacimientoreniec = $jsonReniecResultado->fechaNacimiento;
//                    if ($jsonReniecResultado->nombrePadre == NULL) {
//                        $nompadrereniec = 'SIN REGISTROS';
//                    } else {
//                        $nompadrereniec = $jsonReniecResultado->nombrePadre;
//                    }
//                    if ($jsonReniecResultado->nombreMadre == NULL) {
//                        $nommadrereniec = 'SIN REGISTROS';
//                    } else {
//                        $nommadrereniec = $jsonReniecResultado->nombreMadre;
//                    }
//                    $fotoreniec = $jsonReniecResultado->img_foto;
//                }
                //dd($jsonReniecResultado->dni);



                //hacemos consultas a la bd para sacar los estados de los sistemas
                $pi3 = DB::connection('mysql')->table('usuarios')->where('idusuarios', $cip_consulta)->first();
                if ($pi3 == null) {
                    $desnivel = 'NO EXISTE EN LA BD';
                    $estadomovilpi3vista = 'NO TIENE';
                    $estadopi3vista = 'NO TIENE';


                } else {
                    $nivelpi3 = $pi3->usuario_nivel;
                    $descripcionnivel = DB::connection('mysql')->table('usuario_nivel')->where('idusuario_nivel', $nivelpi3)->first();
                    $desnivel = $descripcionnivel->descripcion;
                    $estadopi3 = $pi3->estado;

                    if ($estadopi3 == 1) {
                        $estadopi3vista = 'ACTIVO';
                    } else {
                        $estadopi3vista = 'DESACTIVADO';
                    }
                    $estadomovilpi3 = $pi3->estado_movil;
                    if ($estadomovilpi3 == 1) {
                        $estadomovilpi3vista = 'ACTIVO';
                    } else {
                        $estadomovilpi3vista = 'DESACTIVADO';
                    }

                }


                //si tiene acceso DE SAGA
//                $sagamodulo = DB::connection('mysql2')->table('users')->where('cip', $cip_consulta)->first();
//
//                if ($sagamodulo == null) {
//                    $estadosagavista = 'NO EXISTE EN LA BD';
//                } else {
//                    $estadosaga = $sagamodulo->estado;
//                    if ($estadosaga == 1) {
//                        $estadosagavista = 'ACTIVO';
//                    } else {
//                        $estadosagavista = 'DESACTIVADO';
//                    }
//                }
//                //si tiene acceso DE SAGA
//                $serpolmodulo= DB::connection('mysql3')->table('users')->where('cip_usu', $cip_consulta)->first();
//
//                if ($serpolmodulo == null) {
//                    $estadoserpolvista = 'NO EXISTE EN LA BD';
//                } else {
//                    $estadosaga = $serpolmodulo->estado;
//                    if ($serpolmodulo == 1) {
//                        $estadoserpolvista = 'ACTIVO';
//                    } else {
//                        $estadoserpolvista = 'DESACTIVADO';
//                    }
//                }


                $json1 = array(
                    "efectivo" => $nommaspol,
                    "cip" => $cipmaspol,
                    "grado" => $gradomaspol,
                    "dni" => $dnimaspol,
                    "unidad" => $unidadmaspol,
                    "coduni" => $codunidadmaspol,
                   // "nommadre" => $nommadrereniec,
                    //"nompadre" => $nompadrereniec,
                    //"fechanac" => $fechanacimientoreniec,
                    //"foto" => $fotoreniec,
                    "nivelpi3" => $desnivel,
                    "estadopi3" => $estadopi3vista,
                    "estadonivelpi3" => $estadomovilpi3vista,
                   // "accesosaga" => $estadosagavista,
                    //"accesoserpol" => $estadoserpolvista,

                );
                //dd($json1);
                //traemos todos los datos obtenidos en un json
                $jsonString = json_encode($json1);
                return $jsonString;

            } else if ($jsonMaspolResultado->stateResponse === "1") {

                return ["data" => "No se encontraron registros, vuelva a intentarlo", "status" => 500];

            }


        }
    }


}

