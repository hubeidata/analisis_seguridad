<?php

namespace App\Http\Controllers;

use App\Models\Accesotipo;
use App\Models\ConstanciaRequerimiento;
use App\Models\Constancias;
use App\Models\Departamento;
use App\Models\Distrito;
use App\Models\MotivoTipo;
use App\Models\OrigenIngresoTipo;
use App\Models\PedidoInformacion;
use App\Models\PedidoInformacionAccesoUsuarios;
use App\Models\PIReferencia;
use App\Models\PIReferenciaRequerimiento;
use App\Models\Provincia;
use App\Models\RequerimeintosUsuariosSolicitantes;
use App\Models\Requerimiento;
use App\Models\RequerimientoHt;
use App\Models\RequerimientoInforme;
use App\Models\RequerimientoOficio;
use App\Models\ServicioTipo;
use App\Models\UnidadPNP1;
use App\Models\unidadpnp2;
use App\Models\unidadpnp3;
use App\Models\unidadpnp4;
use App\Models\unidadpnp5;
use App\Models\unidadpnp6;
use App\Models\unidadpnp7;
use App\Models\unidadpnp8;
use App\Models\unidadpnp9;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use function GuzzleHttp\Promise\all;
use function Sodium\compare;

class RequerimientosController extends Controller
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


    public function createRequerimientos()
    {
        $origen = OrigenIngresoTipo::all();
        $departamento = Departamento::all();
        $provincia = Provincia::all();
        $distrito = Distrito::all();
        $acceso = Accesotipo::all();
        $servicio = ServicioTipo::all();
        return view('requerimientos.crear-requerimientos', compact("origen", "departamento", "provincia", "distrito", "acceso", "servicio"));
    }

    public function provinciaRequerimientos(Request $request)
    {
        // dd($id);
        $provincia = Provincia::where('relacion', $request->id)->get();
        return response()->json(
            $provincia
        );
    }

    public function distritoRequerimientos(Request $request)
    {
        $distrito = Distrito::where('relacion', $request->id)->get();
        return response()->json(
            $distrito
        );
    }

    public function storeRequerimientos(Request $request)
    {
        // dd($request);
        $request->validate([
            "id_origen_tipo" => 'required',
            "id_dep" => 'required',
            "id_prov" => 'required',
            "id_dist" => 'required',
            "ref_doc_nro" => 'required',
            "nrooficio" => 'required',
            "ref_doc_fecha" => 'required',
            "observaciones" => 'required',
        ]);
        $requerimientos = Requerimiento::create([
            //"cod_req" => $request->cod_req,
            "id_origen_tipo" => $request->id_origen_tipo,
            "id_dep" => $request->id_dep,
            "id_prov" => $request->id_prov,
            "id_dist" => $request->id_dist,
            "ref_doc_fecha" => $request->ref_doc_fecha,
            "ref_doc_nro" => $request->ref_doc_nro,
            "observaciones" => $request->observaciones,
            "created_by" => $request->user()->cip,
            "created_at" => now(),
        ]);

        $idrequerimiento = $requerimientos->id;
        //dd($idrequerimiento);

        if ($request->hasFile('file_ht')) {
            $file = $request->file("file_ht");
            $name = time() . $file->getClientOriginalName();
            $destinationPath = ('/var/www/html/sistema-reniec/pdf_ht/');
            $file->move($destinationPath, $name);
        } else {
            $name = null;
        }
        if ($request->fecha_ht != null) {
            $htrequerimientos = RequerimientoHt::create([
                "id_req" => $idrequerimiento,
                "fecha" => ($request->fecha_ht) ? $request->fecha_ht : null,
                "nro" => $request->hoja_tram ? $request->hoja_tram : null,
                "oficina_registro" => $request->oficina_reg ? $request->oficina_reg : null,
                "created_by" => $request->user()->cip,
                "path_doc_file" => $name,
                "created_at" => now(),
            ]);

        }


        //dd($htrequerimientos);
        $siglasoficio = $requerimientos->ref_doc_nro;
        $fechaoficio = $requerimientos->ref_doc_fecha;


        if ($request->hasFile('file_oficio')) {
            $file = $request->file("file_oficio");
            $nameoficio = time() . $file->getClientOriginalName();
            $destinationPath = ('/var/www/html/sistema-reniec/pdf_oficio/');
            $file->move($destinationPath, $nameoficio);
        } else {
            $nameoficio = null;
        }
        $htrequerimientos = RequerimientoOficio::create([
            "id_req" => $idrequerimiento,
            "siglas" => $siglasoficio,
            "nro" => $request->nrooficio,
            "year" => $request->anooficio,
            "fecha" => $fechaoficio,
            "path_doc_file" => $nameoficio,
            "created_by" => $request->user()->cip,
            "created_at" => now(),
        ]);

        if ($request->hasFile('file_informe')) {
            $file = $request->file("file_informe");
            $nameinforme = time() . $file->getClientOriginalName();
            $destinationPath = ('/var/www/html/sistema-reniec/pdf_informe/');
            $file->move($destinationPath, $nameinforme);
        } else {
            $nameinforme = null;
        }
        if ($request->siglasinforme != null) {
            $htrequerimientos = RequerimientoInforme::create([
                "id_req" => $idrequerimiento,
                "siglas" => $request->siglasinforme,
                "nro" => $request->nroinforme,
                "fecha" => $request->fechainforme,
                "path_doc_file" => $nameinforme,
                "created_by" => $request->user()->cip,
                "created_at" => now(),
            ]);
        }

        return redirect()->route('create-requerimientos-usuarios', $requerimientos->id);

    }

    public function createRequerimientosUsuarios($id)
    {
        $usuarios = RequerimeintosUsuariosSolicitantes::where('id_req', $id)->where('estado', 1)->get();
        $acceso = Accesotipo::all();
        $servicio = ServicioTipo::all();
        $motivo = MotivoTipo::all();
        $unidad1 = UnidadPNP1::all();
        $unidad2 = unidadpnp2::all();
        $unidad3 = unidadpnp3::all();
        $unidad4 = unidadpnp4::all();
        $unidad5 = unidadpnp5::all();
        $unidad6 = unidadpnp6::all();
        $unidad7 = unidadpnp7::all();
        $unidad8 = unidadpnp8::all();
        $unidad9 = unidadpnp9::all();
        return view('requerimientos.crear-requerimientos-usuarios', compact('unidad9','unidad8','unidad7','unidad6','unidad5','unidad4','unidad3','unidad2','unidad1','acceso', 'servicio', 'usuarios', 'motivo'));
    }
    public function unidad2(Request $request)
    {
       //  dd($request->id);
        $unidad2 = unidadpnp2::where('coduni1', $request->id)->get();
        return response()->json(
            $unidad2
        );
    }
    public function unidad3(Request $request)
    {
        // dd($id);
        $unidad3 = unidadpnp3::where('coduni2', $request->id)->get();
        return response()->json(
            $unidad3
        );
    }
    public function unidad4(Request $request)
    {
        $unidad4 = unidadpnp4::where('coduni3', $request->id)->get();
        return response()->json(
            $unidad4
        );
    }
    public function unidad5(Request $request)
    {
        $unidad5 = unidadpnp5::where('coduni4', $request->id)->get();
        return response()->json(
            $unidad5
        );
    }
    public function unidad6(Request $request)
    {
        $unidad6 = unidadpnp6::where('coduni5', $request->id)->get();
        return response()->json(
            $unidad6
        );
    }
    public function unidad7(Request $request)
    {
        $unidad7 = unidadpnp7::where('coduni6', $request->id)->get();
        return response()->json(
            $unidad7
        );
    }
    public function unidad8(Request $request)
    {
        $unidad8 = unidadpnp8::where('coduni7', $request->id)->get();
        return response()->json(
            $unidad8
        );
    }
    public function unidad9(Request $request)
    {
        $unidad9 = unidadpnp9::where('coduni8', $request->id)->get();
        return response()->json(
            $unidad9
        );
    }

    public function storeRequerimientosUsuarios(Request $request)
    {

        $json = json_decode($request->json_data);
 //dd($json);
//        $request->validate([
//             $json->dni => 'required',
//             $json->cip => 'required',
//            $json-> grado=> 'required',
//             $json->nombres => 'required',
//             $json->apellidos => 'required',
//            $json-> unidad => 'required',
//
//        ]);


            $usuariosrequerimientos = RequerimeintosUsuariosSolicitantes::create(
                [
            "id_req" => $json->id ,
            "dni" => $json->dni,
            "cip" => $json->cip,
            "grado" => $json->grado,
            "nombres" => $json->nombres,
            "apellidos" => $json->apellidos,
            "unidad" => $json->unidad,
            "codigounidad" => $json->codigounidad,
                "unidad1" => $json->unidad1 ? $json->unidad1 : null,
                "unidad2" => $json->unidad2 ? $json->unidad2 : null,
                "unidad3" => $json->unidad3 ? $json->unidad3 : null,
                "unidad4" => $json->unidad4 ? $json->unidad4 : null,
                "unidad5" => $json->unidad5 ? $json->unidad5 : null,
                "unidad6" => $json->unidad6 ? $json->unidad6 : null,
                "unidad7" => $json->unidad7 ? $json->unidad7 : null,
                "unidad8" => $json->unidad8 ? $json->unidad8 : null,
                "unidad9" => $json->unidad9 ? $json->unidad9 : null,
                    "correo_unidad" => $json->correounidad ,
                    "telf_jefe_unidad" => $json->telefonojefe,
                    "nombre_jefe" => $json->nombrejefe,

            "telf_personal" => $json->telefonoper ,
            "telf_unidad" => $json->telefonouni,
            "email_personal" => $json->correoper,
            "email_institucional" => $json->correoins,
            "id_motivo_tipo" => $json->motivo,
            "id_servicio_tipo" => $json->servicio,
            "id_acceso_tipo" => $json->acceso,
            "created_at" => now(),
            "created_by" => $request->user()->cip,
        ]);


        return response()->json([
            'message' => 'true',
            'registro' => $json,
            'data' => $usuariosrequerimientos,
        ]);


    }

    function eliminarUsuarioTablas($id)
    {
        //dd($id);
        RequerimeintosUsuariosSolicitantes::where('id', $id)->update([
            'estado' => 3,

        ]);

        return back();
    }


    //pedido de informacion dirtic
    public function createPedidoInformacion()
    {

        $listarequerimientos = Requerimiento::where('estado_referencias', '=', 0)->get();
        $usuarioscalificado = RequerimeintosUsuariosSolicitantes::where('id_calificacion_tipo', '=', 2)->get();
        //dd($usuarioscalificado);
       // dd($listarequerimientos);
        return view('requerimientos.crear-pedido-informacion', compact('listarequerimientos', 'usuarioscalificado'));
    }

    public function storePedidoInformacion(Request $request)
    {
        //dd($request->all());
        $request->validate([

            "nro" => 'required',
            "year" => 'required',
            "fecha" => 'required',
            "nro_ht" => 'required',
            "fecha_ht" => 'required',
            "nro_oficio" => 'required',
            "nro_informe" => 'required',

        ]);


        if ($request->hasFile('file_pedido_completo')) {
            $file = $request->file("file_pedido_completo");
            $namepedidocompleto = time() . $file->getClientOriginalName();
            $destinationPath = ('/var/www/html/sistema-reniec/pedidos/');
            $file->move($destinationPath, $namepedidocompleto);
        } else {
            $namepedidocompleto =null ;
        }
            $pedidoInformacion = PedidoInformacion::create([
                //"cod_req" => $request->cod_req,
                //"id_req" => $request->id_origen_tipo,
                "nro" => $request->nro,
                "year" => $request->year,
                "fecha" => $request->fecha,
                "path_doc_file" => $namepedidocompleto,
                "nro_ht" => $request->nro_ht,
                "fecha_ht" => $request->fecha_ht,
                "nro_oficio" => $request->nro_oficio,
                "nro_informe" => $request->nro_informe,
                "created_by" => $request->user()->cip,
                "created_at" => now(),
            ]);

            $idpedido = $pedidoInformacion->id;
            $requerimeintosasociados = $request->multiplerequerimiento;
            $usuariosasociados = $request->multipleusuarios;
            $usuarios = [];
            foreach ($requerimeintosasociados as $requeaso) {

                $actualizarestado = Requerimiento::where('id', '=', $requeaso)->update([
                    'estado_referencias' => 2,

                ]);
                $pedidoAcceso = PedidoInformacionAccesoUsuarios::create([
                    "id_pedido_acceso" => $idpedido,
                    "id_requerimientos" => $requeaso,
                ]);

                $usuariosTemp = RequerimeintosUsuariosSolicitantes::where('id_req', '=', $requeaso)
                    ->where('id_calificacion_tipo', '=', '2')
                    ->where('estado', '=', '1')
                    ->get();

                $usuarios[] = $usuariosTemp;
            }

            return view('requerimientos.crear-pedido-informacion-usuarios', compact('idpedido', 'usuarios'));



    }


    //pedido de informacion referencia
    public function createPIReferencias()
    {

        $listarequerimientos = Requerimiento::where('estado_referencias', '=', 0)->get();
        //dd($usuarioscalificado);
        return view('requerimientos.registrar-pi-referencias', compact('listarequerimientos'));
    }

    public function storePIReferencias(Request $request)
    {
        $request->validate([

            "nro" => 'required',
            "year" => 'required',
            "fecha" => 'required',


        ]);

        $pedidoInformacionR = PIReferencia::create([
            "nro" => $request->nro,
            "year" => $request->year,
            "fecha" => $request->fecha,
            "created_by" => $request->user()->cip,
            "created_at" => now(),
        ]);

        // dd($pedidoInformacionR);
        $idpedido = $pedidoInformacionR->id;

        $requerimeintosasociados = $request->multiplerequerimiento;


        // dd($requerimeintosasociados);
        $usuariosasociados = $request->multipleusuarios;
        // dd($usuariosasociados);

        foreach ($requerimeintosasociados as $requeaso) {

            $actualizarestado = Requerimiento::where('id', '=', $requeaso)->update([
                'estado_referencias' => 1,//evaluado con pedido

            ]);
            $pedidoAcceso = PIReferenciaRequerimiento::create([
                "id_pedido_acceso" => $idpedido,
                "id_requerimientos" => $requeaso,
            ]);
        }

        // dd($usuarios);
        return view('bandejas.bandeja-pedido-referencias');

    }

    //registro de constancia
    public function createConstancia()
    {

        $listarequerimientos = Requerimiento::where('estado_constancias', '=', 0)->get();
        //dd($usuarioscalificado);
        return view('requerimientos.crear-constancia', compact('listarequerimientos'));
    }

    public function storeConstancia(Request $request)
    {
        //dd($request);
        $request->validate([

            "detalles" => 'required',
            "year" => 'required',
            "fecha" => 'required',
            "multiplerequerimiento" => 'required',

        ]);

        if ($request->hasFile('file_constancia')) {
            $file = $request->file("file_constancia");
            $name = time() . $file->getClientOriginalName();
            $destinationPath = ('/var/www/html/sistema-reniec/constancias/');
            $file->move($destinationPath, $name);

        } else {
            $name = null;
        }

        $constancia = Constancias::create([
            "detalles" => $request->detalles,
            "fecha" => $request->fecha,
            "year" => $request->year,
            "path_doc_file" => $name,
            "created_by" => $request->user()->cip,
            "created_at" => now(),
        ]);


        $idcontancia = $constancia->idconstancias;
        //  dd($idcontancia);

        $requerimeintosasociados = $request->multiplerequerimiento;


        foreach ($requerimeintosasociados as $requeaso) {

            $actualizarestado = Requerimiento::where('id', '=', $requeaso)->update([
                'estado_constancias' => 1,//se nguardo su constancia
            ]);
            $pedidoAcceso = ConstanciaRequerimiento::create([
                "id_constancias" => $idcontancia,
                "id_requerimientos" => $requeaso,
            ]);
        }

        // dd($usuarios);
        return view('bandejas.bandeja-constancias');

    }


}
