<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){

    //numeros de usuarios en cada sistema
        //usuario dirin
        $userPi3 = DB::connection('mysql')->table('usuarios')
        ->where('estado', '=','1')
        ->count();
        $userPi3Desactivado = DB::connection('mysql')->table('usuarios')
        ->where('estado', '=','3')
        ->count();

        //consulta saga
        $userSaga = DB::connection('mysql2')->table('users')
        ->where('estado', '=','1')
        ->count();
        $userSagaDesactivado = DB::connection('mysql2')->table('users')
        ->where('estado', '=','3')
        ->count();

        //consulta serpol
        $userSerpol = DB::connection('mysql3')->table('users')
        ->where('estado', '=','1')
        ->count();
        $userSerpolDesactivado = DB::connection('mysql3')->table('users')
        ->where('estado', '=','2')
        ->count();

       //dd($userPi3);


    //estadistica por medio (barar pie)
         //llamadas
         $llamadas = DB::connection('mysql')->table('registro_llamada')
         ->where('medio', '=','1')
         ->count();
         //verbal/fisica
         $verbalFisica = DB::connection('mysql')->table('registro_llamada')
         ->where('medio', '=','2')
         ->count();
         //documentos
         $documentos = DB::connection('mysql')->table('registro_llamada')
         ->where('medio', '=','3')
         ->count();
         //orden directa
         $ordenDirecta = DB::connection('mysql')->table('registro_llamada')
         ->where('medio', '=','4')
         ->count();
         //orden whatsapp
         $whatsapp = DB::connection('mysql')->table('registro_llamada')
         ->where('medio', '=','5')
         ->count();
         //TOTAL
         $total = DB::connection('mysql')->table('registro_llamada')
         ->count();


      //array de medios

      $arrayMedios = array(
       $llamadas,
       $verbalFisica,
       $documentos,
       $ordenDirecta,
       $whatsapp,
       $total,
      );

    //listar requerimeintos pendientes


        //$requePendiente = DB::connection('mysql')->table('registro_llamada')
        //->select('registro_llamada.fecha_in as fecha','motivo_llamada.descripcion as motivo','registro_llamada.nombre_solicitante as solicitante_nombre','registro_llamada.nombre_unidad as unidad')
        //->join('motivo_llamada','motivo_llamada.idmotivo_llamada', '=','registro_llamada.motivo_llamada')
        //->where('registro_llamada.estado_llamada', '=','1')
        //->get();
        // dd($requePendiente);



    //estadistica de deptradig

//    $estadisticaDeptradig = DB::connection('mysql')->table('registro_llamada')
//    ->select('registro_llamada.usuario_reg as cip', DB::raw('count(*) as total'),'usuarios.nombre as nombre')
//    ->join('usuarios','usuarios.idusuarios', '=','registro_llamada.usuario_reg')
//    ->groupBy('registro_llamada.usuario_reg')
//    ->orderBy('total', 'DESC')
//    ->take(7)
//    ->get();
      //dd($estadisticaDeptradig);

//        $estadisticaDeptradig = Usuario::where('idusuarios', '32083114')->with('registros_llamadas')->get();
        $estadisticaDeptradig = Usuario::withCount('registros_llamadas')->orderBy('registros_llamadas_count', 'DESC')->take(7)->get();
//        return response()->json($estadisticaDeptradig);


      return view('index',compact('estadisticaDeptradig','userPi3','userPi3Desactivado','userSaga','userSagaDesactivado','userSerpol','userSerpolDesactivado','llamadas','verbalFisica','documentos','ordenDirecta','whatsapp', 'arrayMedios'));

   }




}
