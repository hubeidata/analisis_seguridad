<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

class BusquedaController extends Controller
{   
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){

        $requerimientos = DB::connection('mysql')->table('requerimientos')
        ->get();
       // dd($requerimientos);

        return view('busqueda', compact('requerimientos'));

   }

   public function busquedaporcip(Request $request){

    //dd($request);
    $busquedacip = DB::connection('mysql')->table('registro_llamada')
       ->select('registro_llamada.idregistro_llamada as idllamada', 'registro_llamada.estado_llamada as estadollamada', 'tipo_medios.medios as medios', 'registro_llamada.nombre_solicitante as solicitante_nombre', 'registro_llamada.solicitante as cip', 'registro_llamada.nombre_unidad as unidad', 'motivo_llamada.descripcion as motivo', 'usuarios.nombre as usuario_registra')
           ->join('tipo_medios', 'tipo_medios.idtipo_medios', '=', 'registro_llamada.medio') //inner join
           ->join('motivo_llamada', 'motivo_llamada.idmotivo_llamada', '=', 'registro_llamada.motivo_llamada')
           ->join('usuarios', 'usuarios.idusuarios', '=', 'registro_llamada.usuario_reg')

           ->where('registro_llamada.solicitante', $request->numerocip)
           ->where('registro_llamada.estado', 1)
            ->get();

       // dd($busquedacip);
       return view('busqueda.cip', compact('busquedacip'));

}


public function busquedaporfecha(Request $request){

    //dd($request);
    $busquedafecha = DB::connection('mysql')->table('registro_llamada')
        ->select('registro_llamada.fecha_in as fecha', 'registro_llamada.idregistro_llamada as idllamada', 'registro_llamada.estado_llamada as estadollamada', 'tipo_medios.medios as medios', 'registro_llamada.nombre_solicitante as solicitante_nombre', 'registro_llamada.solicitante as cip', 'registro_llamada.nombre_unidad as unidad', 'motivo_llamada.descripcion as motivo', 'usuarios.nombre as usuario_registra')
        ->join('tipo_medios', 'tipo_medios.idtipo_medios', '=', 'registro_llamada.medio') //inner join
        ->join('motivo_llamada', 'motivo_llamada.idmotivo_llamada', '=', 'registro_llamada.motivo_llamada')
        ->join('usuarios', 'usuarios.idusuarios', '=', 'registro_llamada.usuario_reg')


        ->whereBetween('registro_llamada.fecha_in', [$request->inicial, $request->final])
    ->where('registro_llamada.estado', 1)
    ->get();

  //dd($busquedafecha);

    return view('busqueda.fecha', compact('busquedafecha'));

}

public function busquedaporrequerimiento(Request $request){

    //dd($request);
    $busquedareque = DB::connection('mysql')->table('registro_llamada')
        ->select('requerimientos.descripcion as requerimientos', 'registro_llamada.idregistro_llamada as idllamada', 'registro_llamada.estado_llamada as estadollamada', 'tipo_medios.medios as medios', 'registro_llamada.nombre_solicitante as solicitante_nombre', 'registro_llamada.solicitante as cip', 'registro_llamada.nombre_unidad as unidad', 'motivo_llamada.descripcion as motivo', 'usuarios.nombre as usuario_registra')
        ->join('tipo_medios', 'tipo_medios.idtipo_medios', '=', 'registro_llamada.medio') //inner join
        ->join('motivo_llamada', 'motivo_llamada.idmotivo_llamada', '=', 'registro_llamada.motivo_llamada')
        ->join('usuarios', 'usuarios.idusuarios', '=', 'registro_llamada.usuario_reg')
        ->join('requerimientos', 'requerimientos.idrequerimientos', '=', 'registro_llamada.requerimientos')
        ->where('registro_llamada.requerimientos', $request->requerimientoformulario)
    ->where('registro_llamada.estado', 1)
    ->get();

  //dd($busquedareque);

    return view('busqueda.requerimientos', compact('busquedareque'));

}

}
