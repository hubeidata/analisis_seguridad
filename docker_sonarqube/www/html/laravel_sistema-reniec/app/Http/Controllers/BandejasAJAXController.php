<?php

namespace App\Http\Controllers;

use App\Models\ConstanciaRequerimiento;
use App\Models\Constancias;
use App\Models\Departamento;
use App\Models\Distrito;
use App\Models\OrigenIngresoTipo;
use App\Models\PIReferencia;
use App\Models\RequerimientoHt;
use App\Models\RequerimientoInforme;
use App\Models\RequerimientoOficio;
use App\Models\ServicioTipo;
use Illuminate\Support\Facades\DB;
use App\Models\Accesotipo;
use App\Models\CalificacionTipo;
use App\Models\departamentos;
use App\Models\distritos;
use App\Models\PedidoInformacion;
use App\Models\PedidoInformacionAccesoUsuarios;
use App\Models\provincia;
use App\Models\RequerimeintosUsuariosSolicitantes;
use App\Models\Requerimiento;

use Illuminate\Http\Request;

class BandejasAJAXController extends Controller
{
    //requerimientod
    public function obtenerRequerimientosReniecAJAX(Request $request)
    {
        $requerimientos = DB::table('requerimientos')
            ->select(
                'requerimientos.*',
                'origen_ingreso_tipos.descripcion',
                'departamento.opcion as depa',
                'provincia.opcion as pro',
                'distrito.opcion as dist',
            )
            ->join('origen_ingreso_tipos', 'origen_ingreso_tipos.id', '=', 'requerimientos.id_origen_tipo')
            ->join('departamento', 'departamento.iddepartamento', '=', 'requerimientos.id_dep')
            ->join('provincia', 'provincia.idprovincia', '=', 'requerimientos.id_prov')
            ->join('distrito', 'distrito.iddistrito', '=', 'requerimientos.id_dist')
            ->where('requerimientos.estado', '!=', 3)
            ->get();


        return datatables()->of($requerimientos)->toJson();
    }
    public function eliminarRequerimientosReniecAJAX(Request $request)
    {
        $post = Requerimiento::find($request->id);
        $post->estado = 3;
        $post->save();
        if ($post) {
            return response()->json('eliminados');
        } else {
            return response()->json('error');
        }
    }
    public function mostrarRequerimientosReniecAJAX(Request $request)
    {
        $mostrar = DB::table('requerimientos')
            ->select(
                'requerimientos.*',
               'origen_ingreso_tipos.descripcion',
                'departamento.opcion as depa',
                'provincia.opcion as pro',
               'distrito.opcion as dist',    
               'requerimiento_oficios.path_doc_file as oficio_pdf',
              
            )
            ->join('origen_ingreso_tipos', 'origen_ingreso_tipos.id', '=', 'requerimientos.id_origen_tipo')
            ->join('departamento', 'departamento.iddepartamento', '=', 'requerimientos.id_dep')
            ->join('provincia', 'provincia.idprovincia', '=', 'requerimientos.id_prov')
            ->join('distrito', 'distrito.iddistrito', '=', 'requerimientos.id_dist')
            ->join('requerimiento_oficios', 'requerimiento_oficios.id_req', '=', 'requerimientos.id')
            ->where('requerimientos.id', '=', $request->id)
            ->first();

        $dependecia = DB::table('requerimiento_usuarios_solicitante')->where('id_req', $request->id)->first();

        $documentos = DB::table('requerimientos')
             ->where('requerimientos.id', '=', $request->id)
            ->first();
            $ht = DB::table('requerimiento_ht')
             ->where('requerimiento_ht.id_req', '=', $request->id)
            ->first();
            $informe = DB::table('requerimiento_informes')
            ->where('requerimiento_informes.id_req', '=', $request->id)
           ->first();
           $oficio = DB::table('requerimiento_oficios')
           ->where('requerimiento_oficios.id_req', '=', $request->id)
          ->first();
         //dd($ht);
        return response()->json(
           [
               'mostrar'=> $mostrar,
               'dependencia'=> $dependecia,
               'documentos'=> $documentos,
               'ht'=> $ht,
               'informe'=> $informe,
               'oficio'=> $oficio,

           ]
        );
    }
    public function editarRequerimientosReniecAJAX(Request $request)
    {
       // dd($request);
        $reque = Requerimiento::where('id', $request->id)->first();

         return response()->json(
             $reque
         );
    }
    public function guardareditaAJAX(Request $request)
    {
        // dd($request);
        $reque = Requerimiento::where('id', $request->id)->update([
            "id_origen_tipo" => $request->origeneditar,
            "id_dep" => $request->departamentoeditar,
            "id_prov" => $request->provinciaeditar,
            "id_dist" => $request->distritoeditar,
            "ref_doc_fecha" => $request->fechaeditar,
            "observaciones" => $request->observacioneseditar,
            "updated_at" => now(),
            "updated_by" => $request->user()->cip,
        ]);

        return back();

    }
    public function editarUnidadReniecAJAX(Request $request)
    {
     //   dd($request);
        $reque = RequerimeintosUsuariosSolicitantes::where('id_req', $request->id)->first();
        return response()->json(
            $reque
        );
    }
    public function guardareditarUnidadReniecAJAX(Request $request)
    {
     //  dd($request);
        $reque = RequerimeintosUsuariosSolicitantes::where('id_req', $request->idunidad)->update([
            "id_req" => $request->idunidad,
            "nombre_jefe" => $request->jefeeditar,
            "telf_jefe_unidad" => $request->telefjefeeditar,
            "correo_unidad" => $request->correoeditar,
            "updated_at" => now(),
            "updated_by" => $request->user()->cip,
        ]);

        return back();

    }
    public function calificarUsuarioRequerimientoAJAX($id)
    {
        $calificacion = CalificacionTipo::all();

        $calificarUsuarios = RequerimeintosUsuariosSolicitantes::where('id_req', $id)->where('estado', 1)->get();

        //dd($calificarUsuarios);
        return view('bandejas.calificar-usuarios', compact('id', 'calificarUsuarios', 'calificacion'));
    }
    public function mostrarCalificarUsuarioAJAX($id)
    {
        $calificar = RequerimeintosUsuariosSolicitantes::where('id', $id)->get();
        // dd($calificar);
        return response()->json(
            $calificar
        );
    }
    public function editarCalificarUsuarioAJAX(Request $request)
    {
        //dd($request);
        RequerimeintosUsuariosSolicitantes::where('id', $request->id)->update([
            'id_calificacion_tipo' => $request->calificacion,
            'observaciones' => $request->observacion,
        ]);

        return back();

    }
    public function editarHabilitarUsuarioAJAX(Request $request)
    {
        // dd($request);
        RequerimeintosUsuariosSolicitantes::where('id', $request->id)->update([
            'id_estado_usuario' => $request->habilitar,
            'year_desha' => $request->year,
            'motivo_desha' => $request->motivo,
        ]);

        return back();

    }
    public function subirOficioRequerimientosReniecAJAX(Request $request){
        //dd($request);
        if ($request->hasFile('file_oficio')) {
            $file = $request->file("file_oficio");
            $nameoficiocompleto = time() . $file->getClientOriginalName();
            $destinationPath = ('/var/www/html/sistema-reniec/pdf_oficio/');
            $file->move($destinationPath, $nameoficiocompleto);
        } else {
            $nameoficiocompleto = null;
        }
        $guar = Requerimiento::where('id', $request->iddocoficio)->update([
            'ref_doc_nro' => $request->siglas_oficio,
            "updated_by" => $request->user()->cip,
            "updated_at" => now(),
        ]);
        $guardaroficio = RequerimientoOficio::where('id', $request->iddocoficio)->create([
            'id_req'=> $request->iddocoficio,
            'siglas' => $request->siglas_oficio,
            'nro' => $request->nro_oficio,
            'year' => $request->year_oficio,
            'fecha' => $request->fecha_oficio,
            'path_doc_file' => $nameoficiocompleto,
            "created_by" => $request->user()->cip,
            "created_at" => now(),
        ]);


        return back();
    }
    public function subirInformeRequerimientosReniecAJAX(Request $request){
          //dd($request);
        if ($request->hasFile('file_informe')) {
            $file = $request->file("file_informe");
            $nameinformecompleto = time() . $file->getClientOriginalName();
            $destinationPath = ('/var/www/html/sistema-reniec/pdf_informe/');
            $file->move($destinationPath, $nameinformecompleto);
        } else {
            $nameinformecompleto = null;
        }
        $guardarinforme = RequerimientoInforme::where('id', $request->iddoc)->create([
            'id_req' => $request->iddoc,
            'siglas' => $request->siglas_informe,
            'nro' => $request->nro_informe,
            'fecha' => $request->fecha_informe,
            'path_doc_file' => $nameinformecompleto,
            "created_by" => $request->user()->cip,
            "created_at" => now(),
        ]);
        return back();
    }
    public function subirHtRequerimientosReniecAJAX(Request $request){
        //  dd($request);
        if ($request->hasFile('file_ht')) {
            $file = $request->file("file_ht");
            $namehtcompleto = time() . $file->getClientOriginalName();
            $destinationPath = ('/var/www/html/sistema-reniec/pdf_ht/');
            $file->move($destinationPath, $namehtcompleto);
        } else {
            $namehtcompleto = null;
        }
        $guardarht = RequerimientoHt::where('id', $request->iddocht)->create([
            'id_req' => $request->iddocht,
            'nro' => $request->nro_ht,
            'oficina_registro' => $request->oficina_registro,
            'fecha' => $request->fecha_ht,
            'path_doc_file' => $namehtcompleto,
            "created_by" => $request->user()->cip,
            "created_at" => now(),
        ]);
        return back();
    }

    //usuarios
    public function obtenerUsuariosReniecAJAX(Request $request)
    {
        $RequerimientosUsuarios = RequerimeintosUsuariosSolicitantes::where('estado', 1)->get();
        //dd($RequerimientosUsuarios);
        return datatables()->of($RequerimientosUsuarios)->toJson();
    }

    public function eliminarUsuarioRequerimientosReniecAJAX(Request $request)
    {
        $post = RequerimeintosUsuariosSolicitantes::find($request->id);
        $post->estado = 3;
        $post->save();
        if ($post) {
            return response()->json('eliminados');
        } else {
            return response()->json('error');
        }
    }

    public function mostrarUsuarioRequerimientosReniecAJAX(Request $request)
    {
        $mostrar = DB::table('requerimiento_usuarios_solicitante')
            ->select(
                'requerimiento_usuarios_solicitante.*',
                'servicio_tipos.descripcion as servicio',
                'acceso_tipos.descripcion as acceso',
                'requerimiento_oficios.siglas as oficio',
                'requerimiento_oficios.fecha as oficiofecha',
            )
            ->join('servicio_tipos', 'servicio_tipos.id', '=', 'requerimiento_usuarios_solicitante.id_servicio_tipo')
            ->join('acceso_tipos', 'acceso_tipos.id', '=', 'requerimiento_usuarios_solicitante.id_acceso_tipo')
            ->join('requerimiento_oficios', 'requerimiento_oficios.id_req', '=', 'requerimiento_usuarios_solicitante.id_req')
           ->where('requerimiento_usuarios_solicitante.id', '=', $request->id)
            ->first();
        return response()->json($mostrar);



    }

    public function editarUsuarioRequerimientosReniecAJAX(Request $request)
    {
        //dd($request);
        $detalles = RequerimeintosUsuariosSolicitantes::where('id', $request->id)->first();
        // dd($detalles);
        return response()->json(
            $detalles
        );

    }

    public function updateUsuarioRequerimientosReniecAJAX(Request $request)
    {
        // dd($request);

        $json = json_decode($request->json_data);
        // dd($json);
        $usuarioedit = RequerimeintosUsuariosSolicitantes::where('id', $json->id)->update([
            "telf_personal" => $json->telefonoper,
            "telf_unidad" => $json->telefonouni,
            "email_personal" => $json->correoper,
            "email_institucional" => $json->correoins,
            "observaciones" => $json->observaciones,
            "updated_at" => now(),
            "updated_by" => $request->user()->cip,

            "telf_jefe_unidad" => $json->telefonojef,
            "nombre_jefe" => $json->nombrejef,
            "correo_unidad" => $json->correouni,
        ]);

        return response()->json([
            'message' => 'true',
            'registro' => $json,
            'data' => $usuarioedit,
        ]);

    }

    public function mostrarHistorialUsuarioRequerimientosReniecAJAX($dni)
    {
        //dd($cip);

        $reque = DB::table('requerimiento_usuarios_solicitante')
            ->select(
                'requerimiento_usuarios_solicitante.*',
                'motivo_tipos.descripcion as tipo',
                // 'requerimiento_ht.nro as ht',
                'requerimiento_oficios.siglas as oficio',
                // 'requerimiento_informes.siglas as informes',
                //   'requerimiento_ht.path_doc_file as ht_pdf',
                'requerimiento_oficios.path_doc_file as ht_oficio',
            // 'requerimiento_informes.path_doc_file as ht_informe',

            )
            ->join('motivo_tipos', 'motivo_tipos.id', '=', 'requerimiento_usuarios_solicitante.id_motivo_tipo')
            //   ->join('requerimiento_ht', 'requerimiento_ht.id_req', '=', 'requerimiento_usuarios_solicitante.id_req')
            ->join('requerimiento_oficios', 'requerimiento_oficios.id_req', '=', 'requerimiento_usuarios_solicitante.id_req')
            // ->join('requerimiento_informes', 'requerimiento_informes.id_req', '=', 'requerimiento_usuarios_solicitante.id_req')
            ->where('requerimiento_usuarios_solicitante.dni', '=', $dni)
            ->where('requerimiento_usuarios_solicitante.estado', '=', 1)
            ->get();


      
            $cancelacionveinteveinte = DB::table('cancelacion_2020')
            ->where('cip',$dni)
            ->get();
            $cancelacionveinteveintiuno = DB::table('cancelacion_2021')
            ->where('dni',$dni)
            ->get();
            $cancelacionveinteveintidos = DB::table('cancelacion_2022')
            ->where('dni',$dni)
            ->get();
            $basedirtic = DB::table('base_de_dirtic')
            ->where('dni',$dni)
            ->get();
            $baseantigua = DB::table('base_de_datos_antigua')
            ->where('dni',$dni)
            ->get();
            $eliminacionveintediecinueve = DB::table('eliminacion_2019')
            ->where('dni',$dni)
            ->get();
            $eliminacionpoveintediecinueve = DB::table('elim_po_2019')
            ->where('dni',$dni)
            ->get();
            $desactivacionveintediecinueve = DB::table('desactivacion_2019')
            ->where('dni',$dni)
            ->get();
            $respaldonov = DB::table('respaldo_reniec_nov_2021')
            ->where('dni',$dni)
            ->get();
     
           
            $reniecveintidos = DB::table('base_de_datos_reniec_2022')
            ->where('dni',$dni)
            ->get();
        //dd($reque);
        return view('bandejas.mostrar-historial-usuarios', compact('reniecveintidos','respaldonov','desactivacionveintediecinueve','eliminacionpoveintediecinueve','eliminacionveintediecinueve','cancelacionveinteveinte','cancelacionveinteveintiuno','cancelacionveinteveintidos','basedirtic','baseantigua','reque'));


    }

    public function subirActaRequerimientosReniecAJAX(Request $request)
    {
        //  dd($request);


        if ($request->hasFile('file_acta_usuario')) {
            $file = $request->file("file_acta_usuario");
            $nameactacompleto = time() . $file->getClientOriginalName();
            $destinationPath = ('/var/www/html/sistema-reniec/actas/');
            $file->move($destinationPath, $nameactacompleto);


        } else {
            $nameactacompleto = null;
        }


        $guardarrequerimiento = RequerimeintosUsuariosSolicitantes::where('id', $request->idusuario)->update([
            'nro_acta' => $request->nro_acta,
            'fecha_acta' => $request->fecha_acta,
            'path_doc_file' => $nameactacompleto,
        ]);


        return back();


    }

    //pedidos de informacion
    public function obtenerPedidosInformacionReniecAJAX(Request $request)
    {
        $PedidoInformacion = PedidoInformacion::where('estado', 1)->get();
        //dd($PedidoInformacion);
        return datatables()->of($PedidoInformacion)->toJson();
    }

    public function eliminarPedidoReniecAJAX(Request $request)
    {
        $post = PedidoInformacion::find($request->id);
        $post->estado = 3;
        $post->save();
        if ($post) {
            return response()->json('eliminados');
        } else {
            return response()->json('error');
        }
    }

    public function mostrarPedidoReniecAJAX(Request $request)
    {
        $mostrar = PedidoInformacion::find($request->id);
        return response()->json(
            $mostrar
        );
    }

    public function editarPedidoReniecAJAX(Request $request)
    {
        $mostrar = PedidoInformacion::find($request->id);
        return response()->json(
            $mostrar
        );

    }

    //pedidos de informacion usuarios
    public function obtenerPedidosInformacionAccesoUsuariosReniecAJAX(Request $request)
    {
        $PedidoInformacionUsuarios = PedidoInformacionAccesoUsuarios::where('estado', 1)->get();
        //dd($PedidoInformacionUsuarios);
        return datatables()->of($PedidoInformacionUsuarios)->toJson();
    }

    //detalles pedido listar usuairos de un pedido
    public function listaUsuarios($id)
    {
        $listaUsuarios = DB::table('pedido_informacion_acceso_usuarios')
            ->select(
                'pedido_informacion_acceso_usuarios.*',
                'requerimiento_usuarios_solicitante.grado as grado',
                'requerimiento_usuarios_solicitante.nombres as nombres',
                'requerimiento_usuarios_solicitante.apellidos as apellidos',
                'requerimiento_usuarios_solicitante.unidad as unidad',
                'requerimiento_usuarios_solicitante.telf_personal as telefono',
                'requerimiento_usuarios_solicitante.email_institucional as correo',


            )
            ->join('requerimiento_usuarios_solicitante', 'requerimiento_usuarios_solicitante.id_req', '=', 'pedido_informacion_acceso_usuarios.id_requerimientos')
            ->where('pedido_informacion_acceso_usuarios.id_pedido_acceso', '=', $id)
            ->where('requerimiento_usuarios_solicitante.id_calificacion_tipo', '=', 2)
            ->where('requerimiento_usuarios_solicitante.estado', '=', 1)
            ->get();

        // dd($listaUsuarios);
        return view('bandejas.mostrar-usuarios-asociados', compact('listaUsuarios'));


    }

    //pedidos de informacion REFENCIA
    public function obtenerPedidosInformacionReferenciaAJAX(Request $request)
    {
       
          $PedidoInformacion = DB::connection('mysql2')->table('pedido_informacion')
          ->select('pedido_informacion.idpedido_informacion as id','pedido_informacion.nrodoc as nropedido', 'pedido_informacion.asunto as asunto','unidadusuaria.denominacion as destino', 'destino_pedido.usuario_respuesta as respuesta', 'destino_pedido.fecha_recibe as fecha_recibe')
       
         ->join('destino_pedido', 'destino_pedido.pedido_informacion', 'pedido_informacion.idpedido_informacion')
         ->join('unidadusuaria', 'unidadusuaria.idunidadusuaria', 'destino_pedido.unidad')
        //  ->join('pedido_informacion', 'pedido_informacion.idpedido_informacion', '=', 'destino_pedido.pedido_informacion')
        //  ->join('destino_pedido', 'destino_pedido.unidad', '=',  'unidadusuaria.idunidadusuaria') //inner join
         ->where('pedido_informacion.usuario_reg', 31768763)
         ->where('pedido_informacion.estado', 1)
         ->get();

        // dd($PedidoInformacion);
        return datatables()->of($PedidoInformacion)->toJson();
    }

    public function eliminarPedidoReferenciaAJAX(Request $request)
    {
        //dd($request);
        $post = PIReferencia::find($request->id);
        $post->estado = 3;
        $post->save();
        if ($post) {
            return response()->json('eliminados');
        } else {
            return response()->json('error');
        }
    }

    public function mostrarPedidoReferenciaAJAX(Request $request)
    {
        
        //dd($request->id);
        $mostrar = DB::connection('mysql2')->table('pedido_informacion')
        ->select( 'destino_pedido.usuario_respuesta as usures', 'destino_pedido.fecha_recibe as fecha')
       
        ->join('destino_pedido', 'destino_pedido.pedido_informacion', 'pedido_informacion.idpedido_informacion')
      
       ->where('pedido_informacion.idpedido_informacion', $request->id)
       ->where('pedido_informacion.estado', 1)
       ->get();
       //dd($mostrar);
        return response()->json(
            $mostrar
        );
    }

    //constancias
    public function mostrarListaConstanciaAJAX(Request $request)
    {
        $constancias = Constancias::where('estado', 1)->get();
        //  dd($constancias);
        return datatables()->of($constancias)->toJson();
    }

    public function eliminarConstanciaAJAX(Request $request)
    {
        //dd($request);
        $post = Constancias::find($request->id);
        $post->estado = 3;
        $post->save();
        if ($post) {
            return response()->json('eliminados');
        } else {
            return response()->json('error');
        }
    }

    public function mostrarConstanciaAJAX(Request $request)
    {
        $mostrar = Constancias::find($request->id);
        return response()->json(
            $mostrar
        );
    }

    public function oficiosConstancia(Request $request)
    {
        $listaOficio = DB::table('constancia_requerimiento')
            ->select(
                'constancia_requerimiento.*',
                'requerimiento_oficios.siglas as siglas',
                'requerimiento_oficios.fecha as fecha',
                'requerimiento_oficios.path_doc_file as archivo',
            )
            ->join('requerimiento_oficios', 'requerimiento_oficios.id_req', '=', 'constancia_requerimiento.id_requerimientos')
            ->where('constancia_requerimiento.id_constancias', '=', $request->id)
            ->where('requerimiento_oficios.estado', '=', 1)
            ->get();


        //dd($listaOficio);
        return view('bandejas.mostrar-ofiicios-constancias', compact('listaOficio'));


    }
}
