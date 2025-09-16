<?php

namespace App\Http\Controllers;

use App\Models\RequerimeintosUsuariosSolicitantes;
use App\Models\Requerimiento;
use Illuminate\Http\Request;

class EstadisticaController extends Controller
{
  /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $unidadesmaspol = RequerimeintosUsuariosSolicitantes::select('unidad', 'codigounidad' , \DB::raw("count(unidad) as totalunidad "))
        ->groupBy('unidad')
        ->groupBy('codigounidad')
        ->havingRaw('totalunidad > 5')
        ->where('estado','=',1)
        ->where('id_estado_usuario','=',1)
        ->get();
  // dd($unidadesmaspol);
        return view('home',compact('unidadesmaspol'));
    }
    public function estadisticaOrigen(){
        $dataOrigen = [
            "lima" => count(Requerimiento::where('id_origen_tipo','=',1)->get()) ,
            "provincia" => count(Requerimiento::where('id_origen_tipo','=',2)->get())
        ];
        return response()->json(
            $dataOrigen
        );
    }
    public function estadisticaCalificacion(){
        $dataCalificacion = [
            "sinCalificar" => count(RequerimeintosUsuariosSolicitantes::where('id_calificacion_tipo','=',1)->get()) ,
            "favorable" =>  count(RequerimeintosUsuariosSolicitantes::where('id_calificacion_tipo','=',2)->get()) ,
            "desfavorable" =>  count(RequerimeintosUsuariosSolicitantes::where('id_calificacion_tipo','=',3)->get()) ,
             "cancelado" =>  count(RequerimeintosUsuariosSolicitantes::where('id_calificacion_tipo','=',4)->get()) ,
        ];
        return response()->json(
            $dataCalificacion
        );
    }
    public function estadisticaMotivo(){
        $dataMotivo = [
            "creacion" => count(RequerimeintosUsuariosSolicitantes::where('id_motivo_tipo','=',1)->get()) ,
            "actualizacion" =>  count(RequerimeintosUsuariosSolicitantes::where('id_motivo_tipo','=',2)->get()) ,
            "cancelacion" =>  count(RequerimeintosUsuariosSolicitantes::where('id_motivo_tipo','=',3)->get()) ,
            "reseteo" =>  count(RequerimeintosUsuariosSolicitantes::where('id_motivo_tipo','=',4)->get()) ,
        ];
        return response()->json(
            $dataMotivo
        );
    }
    public function estadisticaAcceso(){

        $dataMotivo = [
            "mayores" => count(RequerimeintosUsuariosSolicitantes::where('id_acceso_tipo','=',2)->get()) ,
            "menoresMayores" =>  count(RequerimeintosUsuariosSolicitantes::where('id_acceso_tipo','=',3)->get()) ,
        ];
        return response()->json(
            $dataMotivo
        );
    }

}
