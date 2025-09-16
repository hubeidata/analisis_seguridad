<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;


use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\App;
use App\Models\User;

class BandejaController extends Controller
{

  public function __construct()
  {
      $this->middleware('auth');
  }



  public function index()
  {


    $users = DB::connection('mysql')->table('registro_llamada')
      ->select('registro_llamada.idregistro_llamada as idllamada', 'registro_llamada.estado_llamada as estadollamada', 'tipo_medios.medios as medios', 'registro_llamada.nombre_solicitante as solicitante_nombre', 'registro_llamada.solicitante as cip', 'registro_llamada.nombre_unidad as unidad', 'motivo_llamada.descripcion as motivo', 'usuarios.nombre as usuario_registra')
      ->join('tipo_medios', 'tipo_medios.idtipo_medios', '=', 'registro_llamada.medio') //inner join
      ->join('motivo_llamada', 'motivo_llamada.idmotivo_llamada', '=', 'registro_llamada.motivo_llamada')
      ->join('usuarios', 'usuarios.idusuarios', '=', 'registro_llamada.usuario_reg')

      ->where('registro_llamada.estado', 1)
      ->where('registro_llamada.fecha_in', Carbon::create()->today())
      ->get();



    //dd($users);
    return view('bandeja', compact('users'));

  }

  public function detalles(Request $request)
  {
    //dd($request->id);
    $detalles = DB::connection('mysql')->table('registro_llamada')
      ->select('registro_llamada.solucion as solucion', 'registro_llamada.descripcion as descripcion', 'requerimientos.descripcion as requerimientos', 'aplicativos.descripcion as sistema', 'registro_llamada.numero_telefonico as telef', 'registro_llamada.fecha_in as efechainicio', 'registro_llamada.hora_in as horainicio', 'registro_llamada.idregistro_llamada as idllamada', 'tipo_medios.medios as medios', 'registro_llamada.nombre_solicitante as solicitante_nombre', 'registro_llamada.solicitante as cip', 'registro_llamada.nombre_unidad as unidad', 'motivo_llamada.descripcion as motivo', 'usuarios.nombre as usuario_registra')
      ->join('motivo_llamada', 'motivo_llamada.idmotivo_llamada', '=', 'registro_llamada.motivo_llamada')
      ->join('usuarios', 'usuarios.idusuarios', '=', 'registro_llamada.usuario_reg')
      ->join('aplicativos', 'aplicativos.idaplicativos', '=', 'registro_llamada.sistema')
      ->join('requerimientos', 'requerimientos.idrequerimientos', '=', 'registro_llamada.requerimientos')
      ->join('tipo_medios', 'tipo_medios.idtipo_medios', '=', 'registro_llamada.medio') //inner join
      ->where('registro_llamada.idregistro_llamada', $request->id)

      ->get();
    //dd($detalles);
    return view('accion.detalles', compact('detalles'));

  }
  public function resolver(Request $request)
  {

    $resolver = DB::connection('mysql')->table('registro_llamada')
      ->select('requerimientos.descripcion as requerimientos', 'registro_llamada.idregistro_llamada as idllamada', 'registro_llamada.nombre_solicitante as solicitante_nombre', 'registro_llamada.nombre_unidad as unidad', 'motivo_llamada.descripcion as motivo')
      ->join('motivo_llamada', 'motivo_llamada.idmotivo_llamada', '=', 'registro_llamada.motivo_llamada')
      ->join('requerimientos', 'requerimientos.idrequerimientos', '=', 'registro_llamada.requerimientos')

      ->where('registro_llamada.idregistro_llamada', $request->id)
        //->update(['active' => true]);
      ->get();
    // dd($resolver );
    return view('accion.resolver', compact('resolver'));

  }
  public function resolverStore(Request $request)
  {

    $fechahora = Carbon::now();
    $fecha = $fechahora->toDateString();
    $hora = $fechahora->toTimeString();

    // dd($request->all());
    $resolverStore = DB::connection('mysql')->table('registro_llamada')
      ->where('registro_llamada.idregistro_llamada', $request->idsolucionresolver)
      ->update([
        'solucion' => $request->solucionResolver,
        'fecha_fin' => $fecha,
        'hora_fin' => $hora,
        'usuario_mod' =>  Auth::user()->idusuarios,
        'estado_llamada' => 3,
      ]);
    return redirect()->route('bandeja');

  }
  public function editar(Request $request)
  {

    //dd($request->id);
    $editar = DB::connection('mysql')->table('registro_llamada')
      ->where('registro_llamada.idregistro_llamada', $request->id)
      ->get();
    //dd($editar);
    return view('accion.editar', compact('editar'));

  }
  public function eliminar(Request $request)
  {
    // dd($request->all());
    $fechahora = Carbon::now();
    $fecha = $fechahora->toDateString();
    $hora = $fechahora->toTimeString();


    $eliminar = DB::connection('mysql')->table('registro_llamada')
      ->where('registro_llamada.idregistro_llamada', $request->ideliminar)
      ->update([
        'fecha_eliminar' => $fecha,
        'hora_eliminar' => $hora,
        'estado' => 3,
        'usuario_eliminar' =>  Auth::user()->idusuarios,
      ]);
    return redirect()->route('bandeja');


  }
}
