<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\App;
use App\Models\User;

class RegistroController extends Controller
{
     //declaramos variables
    
     public function __construct()
     {
         $this->middleware('auth');
     }
   public function index(){

    
          $mostrarMedio = DB::connection('mysql')->table('tipo_medios')
               ->where('estado', 1)
               ->get();

          $mostrarSistemas = DB::connection('mysql')->table('aplicativos')
               ->where('estado', 1)
               ->get();
              
          $mostrarMotivo = DB::connection('mysql')->table('motivo_llamada')
               ->where('estado', 1)
               ->get();

         
          $mostrarRequerimiento = DB::connection('mysql')->table('requerimientos')
               ->where('estado', 1)
               ->get();
           
        return view('registro', compact('mostrarMedio','mostrarSistemas','mostrarMotivo','mostrarRequerimiento'));
        
   }


   public function store(Request $request){

    
     $fechahora = Carbon::now();
     $fecha = $fechahora->toDateString();
     $hora = $fechahora->toTimeString();
     $relacion = Auth::user()->idusuarios.$fechahora->year.$fechahora->month.$fechahora->day.$fechahora->hour.$fechahora->minute.$fechahora->second;
    //dd($request);

     
    

     if($request->requerimientoformulario=='25'){
          $registroUsuario = DB::connection('mysql')->table('registro_llamada')->insert([
          'fechahora_reg' =>$fechahora,
          'relacion' => $relacion,
          'medio' => $request->medioformulario,
          'numero_telefonico' => $request->telefonoformulario,
          'recibe' => Auth::user()->idusuarios,
          'solicitante' => $request->cipsolicitanteformulario,
          'nombre_solicitante' => $request->solicitanteformulario,
          'unidad' => $request->codunidadformulario,
          'nombre_unidad' => $request->unidadformulario,
          'motivo_llamada' => $request->motivoformulario,
          //'categoria_requerimientos' => $request->medio,
          'requerimientos' => $request->requerimientoformulario,
          //'categoria' => $request->medio,
          //'incidente' => $request->ocurrenciasformulario,
          //'detalle_doc' => $request->medio,
          'descripcion' => $request->detalleformulario,
          //'importancia' => $request->medio,
          'sistema' => $request->sistemaformulario,
         // 'evaluacion' => $request->medio,
          'estado_llamada' => '3',
          'solucion' => 'Se dio solucion en el mismo momento',
          'usuario_reg' => Auth::user()->idusuarios,
          'fecha_in' => $fecha,
          'hora_in' => $hora,
          'fecha_fin' => $fecha,
          'hora_fin' => $hora,
          'estado' => '1',
     ]);
      }else{
          $registroUsuario = DB::connection('mysql')->table('registro_llamada')->insert([
          'fechahora_reg' =>$fechahora,
          'relacion' => $relacion,
          'medio' => $request->medioformulario,
          'numero_telefonico' => $request->telefonoformulario,
          'recibe' => Auth::user()->idusuarios,
          'solicitante' => $request->cipsolicitanteformulario,
          'nombre_solicitante' => $request->solicitanteformulario,
          'unidad' => $request->codunidadformulario,
          'nombre_unidad' => $request->unidadformulario,
          'motivo_llamada' => $request->motivoformulario,
          //'categoria_requerimientos' => $request->medio,
          'requerimientos' => $request->requerimientoformulario,
          //'categoria' => $request->medio,
          //'incidente' => $request->ocurrenciasformulario,
          //'detalle_doc' => $request->medio,
          'descripcion' => $request->detalleformulario,
          //'importancia' => $request->medio,
          'sistema' => $request->sistemaformulario,
         // 'evaluacion' => $request->medio,
          'estado_llamada' => '1',
         // 'solucion' => $request->medio,
          'usuario_reg' => Auth::user()->idusuarios,
          
          'fecha_in' => $fecha,
          'hora_in' => $hora,
          'estado' => '1',
     ]);
           }

    
     return redirect()->route('bandeja');

    }

    public function destroy(){
    
    }

}
