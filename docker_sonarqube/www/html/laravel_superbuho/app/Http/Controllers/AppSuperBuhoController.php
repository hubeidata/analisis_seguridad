<?php

namespace App\Http\Controllers;

use DB;
use App\BienModel;
use App\Audita\Services;
use Illuminate\Http\Request;
use App\Audita\AuditaUsuarios;
use App\Audita\BloqueoController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
// FPDF
use Codedge\Fpdf\Fpdf\Fpdf;
//http
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class AppSuperBuhoController extends Controller
{
    private $fpdf;
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index()
    {
        $relacion_servicio = DB::connection('mysql_bd_agente')
        ->table("relacion_servicio")
        ->where([
            ['idusuarios',Auth::user()->idusuarios],
            ['estado',1],
        ])
        ->first();
            return view('home',compact('relacion_servicio'));
    }

    public function perfil()
    {
        return view('perfil');
    }
    public function guardarNA(Request $request){
        if( env('APP_ENV') == 'local'){
            $upload_photo = public_path('imagenes/reportes');
        }else{
            $upload_photo = '/var/www/html/superbuho/imagenes/reportes';
        }
        $date = new \DateTime();
        $fechahora =  $request->fecha." ".$request->hora;
        $hechos_elecciones = DB::connection('mysql_maguy')
        ->table("notas")
        ->insertGetId([
            'asunto' => $request->asunto ? $request->asunto : null,
            'contenido' => $request->contenido ? $request->contenido : null,
            'latitud' => $request->lat ? $request->lat : 0,
            'longitud' => $request->lng ? $request->lng : 0,
            'fechahora' => $fechahora ? $fechahora : null,
            'factor' => $request->factores ? $request->factores : null,
            'idplan' => 'PL808773129133649',
            'idunidadusuaria' => Auth::user()->cod_uni1,
            // 'idgrupo' => $request->xxxxx ? $request->xxxxx : null,
            'iddistrito' => $request->distrito ? $request->distrito : null,
            'fk_id_usuario' => Auth::user()->idusuarios,
            'fecharegistro' => $date->format('Y-m-d H:i:s'),
            'estado' => 1,
        ]);

        $supid = 1;
        foreach($request->archivo_ as $casarchiv){
            $namephoto = 'SW'.$supid.Auth::user()->idusuarios.$date->format('YmdHis').'.'.$casarchiv->getClientOriginalExtension();
            $casarchiv->move($upload_photo, $namephoto);
            $image_permiso = $upload_photo.'/'.$namephoto;
            chmod($image_permiso, 0777);

            $regima = DB::connection('mysql_maguy')
            ->table("imagenes")
            ->insertGetId([
                'nombre_imagen' => $namephoto,
                'size_imagen' => null,
                'fk_id_nota' => $hechos_elecciones,
                'enviado_por' => 3,
            ]);
            // $extension = $casarchiv->getClientOriginalExtension();
            // $mimeType = $casarchiv->getClientMimeType();
            // // $textplain = base64_decode($casarchiv);
            // // $file = $casarchiv;
            // // dd($casarchiv);
            // $url = 'https://dirin.policia.gob.pe/AgentesDirin/InsertNotasFiles_laravel.php';
            // $client = new Client();
            // try {
            //     $response = Http::withBody(
            //         base64_encode($casarchiv), 'image/jpeg'
            //     )->post($url);
            //     // dd($response);
            //     // [
            //     //     'name'     => 'file',
            //     //     'contents' => fopen('data://text/plain;base64,'.$casarchiv, 'r'),
            //     //     'filename' => 'NewFileUplodad'.'.'.$extension
            //     // ]
            //     return $response;
            // } catch (Exception $e) {
            //   dd($e);
            // }
            $supid++;
        }   
        return response()->json([
            'idNota' => $hechos_elecciones
        ]);
    }
    public function get_colegios(){
        $relacion_servicio = DB::connection('mysql_bd_agente')
        ->table("relacion_servicio")
        ->where([
            ['idusuarios',Auth::user()->idusuarios],
            ['estado',1],
        ])
        ->first();
      
        if($relacion_servicio->idcargo_usuario == 1 && $relacion_servicio->iddepartamento == 14){
            // EFE OPERATIVO - Lima
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","local_votacion.direccion_local","local_votacion.mesas","local_votacion.electores","local_votacion.idlocal_votacion as contexto")
            ->join("relacion_servicio","relacion_servicio.idzona","=","local_votacion.idzona")
            ->where([
                ['relacion_servicio.estado',1],
                ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
            ])
            ->get();
        }elseif($relacion_servicio->idcargo_usuario == 5 && $relacion_servicio->iddepartamento == 14){
            // Bienvenido AGENTE - Lima
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","local_votacion.direccion_local","local_votacion.mesas","local_votacion.electores","local_votacion.idlocal_votacion as contexto")
            ->join("relacion_servicio","relacion_servicio.idlocal_votacion","=","local_votacion.idlocal_votacion")
            ->where([
                ['relacion_servicio.estado',1],
                ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
            ])
            ->get();
        }elseif($relacion_servicio->idcargo_usuario == 4 && $relacion_servicio->iddepartamento == 14){
            // Bienvenido OFICIAL DE CONTROL - Lima
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","local_votacion.direccion_local","local_votacion.mesas","local_votacion.electores","local_votacion.idlocal_votacion as contexto")
            ->join("relacion_servicio","relacion_servicio.idseccion","=","local_votacion.idseccion")
            ->where([
                ['relacion_servicio.estado',1],
                // ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
            ])
            ->get();
        }elseif($relacion_servicio->idcargo_usuario == 5 && $relacion_servicio->iddepartamento != 14){
            // Bienvenido AGENTE - Provincias
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","local_votacion.direccion_local","local_votacion.mesas","local_votacion.electores","local_votacion.idlocal_votacion as contexto")
            ->join("relacion_servicio","relacion_servicio.iddepartamento","=","local_votacion.iddepartamento")
            ->where([
                ['relacion_servicio.estado',1],
                // ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
            ])
            ->get();
        }else{
            $data = [];
        }
        return response()->json([
            'data' => $data
        ]);
    }
    public function getcomisarias(Request $request){
        $local_votacion = DB::connection('mysql_bd_agente')
        ->table("local_votacion")
        ->select("idprovincia")
        ->where([
            ['idlocal_votacion',base64_decode($request->codigo)]
        ])
        ->first();

        $data = DB::connection('mysql_bd_agente')
        ->table("comisaria")
        ->select("idcomisaria as id","unidadcompleto as descripcion")
        ->where([
            ['idprovincia',$local_votacion->idprovincia],
        ])
        ->get();
        return response()->json([
            'data' => $data
        ]);
    }

    
    public function ofi_asignaciones(){
        $relacion_servicio = DB::connection('mysql_bd_agente')
        ->table("relacion_servicio")
        ->where([
            ['idusuarios',Auth::user()->idusuarios],
            ['estado',1],
            ['idcargo_usuario',4],
        ])
        ->exists();
        return response()->json([
            'data' => $relacion_servicio
        ]);
    }

    public function getlocales(Request $request){
        // $relacion_servicio = DB::connection('mysql_bd_agente')
        // ->table("relacion_servicio")
        // ->where([
        //     ['idusuarios',Auth::user()->idusuarios],
        //     ['estado',1],
        //     ['idcargo_usuario',4],
        // ])
        // ->first();
        // if($relacion_servicio){
        //     $local_votacion = DB::connection('mysql_bd_agente')
        //     ->table("local_votacion")
        //     ->select("nombre_local as descripcion","idlocal_votacion as id","iddepartamento","idzona","idseccion","iddistrito")
        //     ->where([
        //         ['idzona',$relacion_servicio->idzona]
        //     ])
        //     ->get();
        // }else{
        //     $local_votacion = [];
        // }

       
        return response()->json([
            'data' => [],
            'caducado' => 'url caducado'
        ]);
    }

    public function add_asignaciones(Request $request){
        $date = new \DateTime();
        $registrando = false;
        $usuarioactivo = false;
        $usuarios = DB::connection('mysql_dirin')
        ->table("usuarios")
        //->select("idusuarios","nombre","unidad","estado")
        ->where([
            ['idusuarios',$request->cip],
        ])
        ->first();
        if(isset($usuarios->estado)){
            $tieneusuario = true;
            if($usuarios->estado == 1){
                $usuarioactivo = true;
                $yatieneestelocal = DB::connection('mysql_bd_agente')
                ->table("relacion_servicio")
                ->where([
                    ['idlocal_votacion',$request->local],
                    ['idusuarios',$request->cip],
                    ['estado',1],
                ])
                ->exists();

                if($yatieneestelocal == false){
                    $local_votacion = DB::connection('mysql_bd_agente')
                    ->table("local_votacion")
                    ->where([
                        ['idlocal_votacion',$request->local],
                    ])
                    ->first();
                    $registrando = DB::connection('mysql_bd_agente')
                    ->table("relacion_servicio")
                    ->insert([
                        'idusuarios' => $usuarios->idusuarios,
                        'idcargo_usuario' => 5,
                        'iddepartamento' => $local_votacion->iddepartamento ? $local_votacion->iddepartamento : null,
                        'idzona' => $local_votacion->idzona ? $local_votacion->idzona : null,
                        'idseccion' => $local_votacion->idseccion ? $local_votacion->idseccion : null,
                        'idlocal_votacion' => $local_votacion->idlocal_votacion ? $local_votacion->idlocal_votacion : 0,
                        'grado' => "",
                        'apellidos_nombres' => $usuarios->nombre ? $usuarios->nombre : null,
                        'unidad' => $usuarios->unidad ? $usuarios->unidad : null,
                        'telefono' => $usuarios->telefono ? $usuarios->telefono : null,
                        'estado' =>1,
                        'idusuario_registra' => Auth::user()->idusuarios,
                        'fechahoraregistra' => $date->format('Y-m-d H:i:s')
                       
                    ]);
                }
            }else{
                $usuarioactivo = false;
            }
        }else{
            $tieneusuario = false;
        }
        return response()->json([
            'tieneusuario' => $tieneusuario,
            'usuarioactivo' => $usuarioactivo,
            'usuario' => $usuarios,
            'registrando' => $registrando,
            'yatieneestelocal' => $yatieneestelocal
        ]);
    }
    public function delete_asignaciones(Request $request){
        $date = new \DateTime();
        $local_votacion = DB::connection('mysql_bd_agente')
        ->table("relacion_servicio")
        ->where('idrelacion_servicio', $request->servicio)
        ->update([
            'estado' => 3,
            'idusuario_elimina' => Auth::user()->idusuarios,
            'fechahoraelimina' => $date->format('Y-m-d H:i:s')
        ]);
        return response()->json([
            'data' => $local_votacion
        ]);
    }
    
    public function getpersonalidades(Request $request){
        $data = DB::connection('mysql_bd_agente')
        ->table("personalidadesvip")
        ->select("nombres_apellidos","organizacion_politica","cargo","dni","mesa_sufragio","grupo_vip")
        ->where([
            ['idlocal_votacion',base64_decode($request->codigo)],
            ['estado',1],
        ])
        ->get();
        return response()->json([
            'data' => $data
        ]);
    }


    public function getrqs(Request $request){
        $data = DB::connection('mysql_bd_agente')
        ->table("requisitoriados_local_votacion")
        ->select("dni","paterno_padron","materno_padron","nombres_padron","lugar_nacimiento_rq","direccion_rq","lugar_direccion_rq","autoridad_rq","lugar_autoridad_rq","estado_rq","fecha_caducidad_rq", "tipo_rq","delito_rq","departamento_padron")
        ->where([
            ['idlocal_votacion',base64_decode($request->codigo)],
        ])
        ->get();
        return response()->json([
            'data' => $data
        ]);
    }
  
    public function getresumenes(Request $request){      
        $data = DB::connection('mysql_bd_agente')
        ->table("hechos_elecciones")
        ->select("fechahoraregistro as fecha_hecho","hora_hecho","resumen","idusuarios as usuario","latitud","longitud","fechahoraregistro")
        ->where([
            ['idlocal_votacion',base64_decode($request->codigo)],
            ['estado',1],
            ['fechahoraregistro','>','2022-09-01'],
        ])
        ->orderByDesc('fechahoraregistro')
        ->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function historial_reportes_jefes(Request $request){
        $relacion_servicio = DB::connection('mysql_bd_agente')
        ->table("relacion_servicio")
        ->where([
            ['idusuarios',Auth::user()->idusuarios],
            ['estado',1],
        ])
        ->first();
        if($relacion_servicio->idcargo_usuario == 1 && $relacion_servicio->iddepartamento == 14){
            // EFE OPERATIVO - Lima
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","hechos_elecciones.fechahoraregistro as fecha_hecho","hechos_elecciones.hora_hecho","hechos_elecciones.resumen","hechos_elecciones.idusuarios as usuario","hechos_elecciones.latitud","hechos_elecciones.longitud","hechos_elecciones.fechahoraregistro")
            ->join("relacion_servicio","relacion_servicio.idzona","=","local_votacion.idzona")
            ->join("hechos_elecciones","hechos_elecciones.idlocal_votacion","=","local_votacion.idlocal_votacion")
            ->where([
                ['relacion_servicio.estado',1],
                // ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
                ['hechos_elecciones.fechahoraregistro','>','2022-09-01'],
            ])
            ->get();
        }elseif($relacion_servicio->idcargo_usuario == 4 && $relacion_servicio->iddepartamento == 14){
            // Bienvenido OFICIAL DE CONTROL - Lima
            $data = DB::connection('mysql_bd_agente') 
            ->table("local_votacion")
            ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","hechos_elecciones.fechahoraregistro as fecha_hecho","hechos_elecciones.hora_hecho","hechos_elecciones.resumen","hechos_elecciones.idusuarios as usuario","hechos_elecciones.latitud","hechos_elecciones.longitud","hechos_elecciones.fechahoraregistro")
            ->join("relacion_servicio","relacion_servicio.idseccion","=","local_votacion.idseccion")
            ->join("hechos_elecciones","hechos_elecciones.idlocal_votacion","=","local_votacion.idlocal_votacion")
            ->where([
                ['relacion_servicio.estado',1],
                // ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
                ['hechos_elecciones.fechahoraregistro','>','2022-09-01'],
            ])
            ->get();
        }elseif($relacion_servicio->idcargo_usuario == 5 && $relacion_servicio->iddepartamento != 14){
            // Bienvenido AGENTE - Provincias
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","hechos_elecciones.fechahoraregistro as fecha_hecho","hechos_elecciones.hora_hecho","hechos_elecciones.resumen","hechos_elecciones.idusuarios as usuario","hechos_elecciones.latitud","hechos_elecciones.longitud","hechos_elecciones.fechahoraregistro")
            ->join("relacion_servicio","relacion_servicio.iddepartamento","=","local_votacion.iddepartamento")
            ->join("hechos_elecciones","hechos_elecciones.idlocal_votacion","=","local_votacion.idlocal_votacion")
            ->where([
                ['relacion_servicio.estado',1],
                // ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
                ['hechos_elecciones.fechahoraregistro','>','2022-09-01'],
            ])
            ->get();
        }else{
            $data = [];
        }
        return response()->json([
            'data' => $data
        ]);
    }
    public function historial_na_jefes(Request $request){
        $array = [];
        $relacion_servicio = DB::connection('mysql_bd_agente')
        ->table("relacion_servicio")
        ->where([
            ['idusuarios',Auth::user()->idusuarios],
            ['estado',1],
        ])
        ->first();
        if($relacion_servicio->idcargo_usuario == 1 && $relacion_servicio->iddepartamento == 14){
            // EFE OPERATIVO - Lima
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","local_votacion.direccion_local","local_votacion.mesas","local_votacion.electores","local_votacion.idlocal_votacion as contexto")
            ->join("relacion_servicio","relacion_servicio.idzona","=","local_votacion.idzona")
            ->where([
                ['relacion_servicio.estado',1],
                ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
            ])
            ->get();
        }elseif($relacion_servicio->idcargo_usuario == 5 && $relacion_servicio->iddepartamento == 14){
            // Bienvenido AGENTE - Lima
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","local_votacion.direccion_local","local_votacion.mesas","local_votacion.electores","local_votacion.idlocal_votacion as contexto")
            ->join("relacion_servicio","relacion_servicio.idlocal_votacion","=","local_votacion.idlocal_votacion")
            ->where([
                ['relacion_servicio.estado',1],
                ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
            ])
            ->get();
        }elseif($relacion_servicio->idcargo_usuario == 4 && $relacion_servicio->iddepartamento == 14){
            // Bienvenido OFICIAL DE CONTROL - Lima
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","local_votacion.direccion_local","local_votacion.mesas","local_votacion.electores","local_votacion.idlocal_votacion as contexto")
            ->join("relacion_servicio","relacion_servicio.idseccion","=","local_votacion.idseccion")
            ->where([
                ['relacion_servicio.estado',1],
                ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
            ])
            ->get();
        }elseif($relacion_servicio->idcargo_usuario == 5 && $relacion_servicio->iddepartamento != 14){
            // Bienvenido AGENTE - Provincias
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","local_votacion.direccion_local","local_votacion.mesas","local_votacion.electores","local_votacion.idlocal_votacion as contexto")
            ->join("relacion_servicio","relacion_servicio.iddepartamento","=","local_votacion.iddepartamento")
            ->where([
                ['relacion_servicio.estado',1],
                // ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
            ])
            ->get();
        }else{
            $data = [];
        }
        $i = 0;

        foreach($data as $locales){
            $getlocales = DB::connection('mysql_bd_agente')
            ->table("relacion_servicio")
            ->where([
                ['estado',1],
                ['idlocal_votacion',"=",$locales->contexto]
            ])
            ->get();
            foreach($getlocales as $efectivo){
                $NOTASAGENTES = DB::connection('mysql_maguy')
                ->table("notas")
                ->where([
                    ['idplan','PL808773129133649'],
                    ['estado',1],
                    ['fk_id_usuario',$efectivo->idusuarios]
                ])
                ->get();
                foreach($NOTASAGENTES as $NA){
                    $array[$i] = array(
                        "provincia" => $locales->provincia,
                        "distrito" => $locales->distrito,
                        "departamento" => $locales->departamento,
                        "nombre_local" => $locales->local,
                        "direccion_local" => $locales->direccion_local,
                        "asunto" => $NA->asunto,
                        "contenido" => $NA->contenido,
                        "usuario" => $NA->fk_id_usuario,
                        "fechahora" => $NA->fechahora,
                        "fecharegistro" => $NA->fecharegistro,
                        "latitud" => $NA->latitud,
                        "longitud" => $NA->longitud,
                    );
                    $i++;
                }
            }
        }
        return response()->json([
            'data' => $array
        ]);
    }
    public function getagenteslocal(Request $request){
        $data = DB::connection('mysql_bd_agente')
        ->table("relacion_servicio")
        ->select("idrelacion_servicio as context","idusuarios","grado","apellidos_nombres","unidad","telefono","fechahoraregistra","idusuario_registra")
        ->where([
            ['idlocal_votacion',base64_decode($request->codigo)],
            ['estado',1],
        ])
        ->orderByDesc('fechahoraregistra')
        ->get();
        return response()->json([
            'data' => $data
        ]);
    }
    
    public function getpaises(){
        $data = DB::connection('mysql_bd_agente')
        ->table("pais")
        ->select("idpais as id","pais as descripcion")
        ->get();
        return response()->json([
            'data' => $data
        ]);
    }

    public function newhecho(Request $request){
        $date = new \DateTime();
        $hechos_elecciones = DB::connection('mysql_bd_agente')
        ->table("hechos_elecciones")
        ->insertGetId([
            'idexpediene' => 1,
            'idlocal_votacion' => base64_decode($request->codigo),
            'idnivel_transcendencia' => $request->trascendencia ? $request->trascendencia : null,
            'iddetalle_motivo' => $request->motivodetalle ? $request->motivodetalle : null,
            'idcomisaria' => $request->comisaria ? $request->comisaria : null,
            'cant_personas' => $request->cantidadpersonas ? $request->cantidadpersonas : 0,
            'fecha_hecho' => $request->fecha ? $request->fecha : null,
            'hora_hecho' => $request->hora ? $request->hora : null,
            'resumen' => $request->resumen ? $request->resumen : null,
            'latitud' => $request->latitude ? $request->latitude : null,
            'longitud' => $request->longitud ? $request->longitud : null,
            'idunidadusuaria' => Auth::user()->cod_uni1,
            'idunidad_da_cuenta' => Auth::user()->cod_uni1,
            'idusuarios' => Auth::user()->idusuarios,
            'fechahoraregistro' => $date->format('Y-m-d H:i:s'),
            'estado' => 1,
           
        ]);
        if($hechos_elecciones){
            for ($i=0; $i < $request->totalinternevidos; $i++) {
                $persona = DB::connection('mysql_bd_agente')
                    ->table("persona")
                    ->insertGetId([
                    'idtipo_documento_identidad' => $request->tipodocuemnto_[$i] ? $request->tipodocuemnto_[$i] : null,
                    'numero_documento_identidad' => $request->documento_[$i] ? $request->documento_[$i] : 0,
                    'nombres' => $request->nombre_[$i] ? $request->nombre_[$i] : null,
                    'ape_paterno' => $request->paterno_[$i] ? $request->paterno_[$i] : null,
                    'ape_materno' => $request->materno_[$i] ? $request->materno_[$i] : null,
                    'apellidos_nombres' => $request->paterno_[$i].' '.$request->materno_[$i].' '.$request->nombre_[$i],
                    'idpais' => $request->pais_[$i] ? $request->pais_[$i] : 0,
                    'idusuarios' => Auth::user()->idusuarios,
                    'fechahoraregistro' => $date->format('Y-m-d H:i:s'),
                    'estado' => 1,
                ]);
               if($persona){
                    $hecho_intervenidos = DB::connection('mysql_bd_agente')
                    ->table("hecho_intervenidos")
                    ->insertGetId([
                        'idhechos_elecciones' => $hechos_elecciones,
                        'idpersona' => $persona,
                        'idsituacion_intervenidos' => $request->situacion_[$i] ? $request->situacion_[$i] : null,
                        'idusuarios' => Auth::user()->idusuarios,
                        'fechahoraregistro' => $date->format('Y-m-d H:i:s'),
                        'estado' => 1
                    ]);
               }
                
            }

            for ($i=0; $i < $request->totalautoridades; $i++) {
                $persona = DB::connection('mysql_bd_agente')
                    ->table("persona")
                    ->insertGetId([
                    'idtipo_documento_identidad' => $request->tipodocuemnto_[$i] ? $request->tipodocuemnto_[$i] : null,
                    'numero_documento_identidad' => $request->documento_[$i] ? $request->documento_[$i] : 0,
                    'nombres' => $request->nombre_[$i] ? $request->nombre_[$i] : null,
                    'ape_paterno' => $request->paterno_[$i] ? $request->paterno_[$i] : null,
                    'ape_materno' => $request->materno_[$i] ? $request->materno_[$i] : null,
                    'apellidos_nombres' => $request->paterno_[$i].' '.$request->materno_[$i].' '.$request->nombre_[$i],
                    'idpais' => $request->pais_[$i] ? $request->pais_[$i] : 0,
                    'idusuarios' => Auth::user()->idusuarios,
                    'fechahoraregistro' => $date->format('Y-m-d H:i:s'),
                    'estado' => 1,
                ]);
               if($persona){
                    $hecho_funcionario_autoridad_representanteoea = DB::connection('mysql_bd_agente')
                    ->table("hecho_funcionario_autoridad_representanteoea")
                    ->insertGetId([
                        'idhechos_elecciones' => $hechos_elecciones,
                        'idpersona' => $persona,
                        'idcargo' => $request->cargo_[$i] ? $request->cargo_[$i] : null,
                        'idusuarios' => Auth::user()->idusuarios,
                        'fechahoraregistro' => $date->format('Y-m-d H:i:s'),
                        'estado' => 1
                    ]);
               }
                
            }
        }
        return response()->json([
            'data' => $hechos_elecciones
        ]);
    }

    public function newhecho_reducido(Request $request){
        $date = new \DateTime();
        $hechos_elecciones = DB::connection('mysql_bd_agente')
        ->table("hechos_elecciones")
        ->insertGetId([
            'idexpediene' => 1,
            'idlocal_votacion' => base64_decode($request->codigo),
            'idnivel_transcendencia' => 3,
            'iddetalle_motivo' => $request->motivo ? $request->motivo : null,
            'idcomisaria' => $request->comisaria ? $request->comisaria : null,
            'cant_personas' => 0,
            'fecha_hecho' => $request->fecha ? $request->fecha : null,
            'hora_hecho' => $request->hora ? $request->hora : null,
            'resumen' => $request->resumen ? $request->resumen : null,
            'latitud' => $request->latitude ? $request->latitude : 0,
            'longitud' => $request->longitud ? $request->longitud : 0,
            'idunidadusuaria' => Auth::user()->cod_uni1,
            'idunidad_da_cuenta' => Auth::user()->cod_uni1,
            'idusuarios' => Auth::user()->idusuarios,
            'fechahoraregistro' => $date->format('Y-m-d H:i:s'),
            'estado' => 1,
           
        ]);
        return response()->json([
            'data' => $hechos_elecciones
        ]);
    }

    public function reporte_locales(){
        $date = new \DateTime();
        
        $this->fpdf = new Fpdf();
        $this->fpdf->AliasNbPages();
        $this->fpdf->AddPage();
        $this->fpdf->SetFont('Arial','b',13);
        $this->fpdf->MultiCell(190,5,utf8_decode('LOCALES DE VOTACION'),0,'C');
        $this->fpdf->SetFont('Arial','b',12);
        $this->fpdf->MultiCell(190,5,utf8_decode(Auth::user()->nombre),0,'C');
        $this->fpdf->SetFont('Arial','b',11);
        $this->fpdf->MultiCell(190,5,$date->format('Y-m-d H:i:s'),0,'C');

        $data = DB::connection('mysql_bd_agente')
        ->table("local_votacion")
        ->select("local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","local_votacion.idlocal_votacion as contexto","relacion_servicio.idusuario_registra","relacion_servicio.fechahoraregistra")
        ->join("relacion_servicio","relacion_servicio.idlocal_votacion","=","local_votacion.idlocal_votacion")
        ->where([
            ['relacion_servicio.estado',1],
            ['relacion_servicio.idlocal_votacion',"!=",0],
            ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
        ])
        ->get();
        
        if(count($data) == 0){
            $relacion_servicio = DB::connection('mysql_bd_agente')
            ->table("relacion_servicio")
            ->where([
                ['idusuarios',Auth::user()->idusuarios],
                ['iddepartamento',"!=",14],
                ['estado',1],
            ])
            ->first();
            //dd($relacion_servicio);
            if($relacion_servicio){
                $data = DB::connection('mysql_bd_agente')
                ->table("local_votacion")
                ->select("nombre_local as local","departamento","provincia","distrito","idlocal_votacion as contexto","iddepartamento")
                ->where([
                    ['iddepartamento',$relacion_servicio->iddepartamento],
                ])
                ->get();
                //dd(count($data));
            }
           
        }


        $this->fpdf->Ln(15);
        $this->fpdf->MultiCell(190,5,'TOTAL DE LOCALES EN ACTIVIDAD :',0,'I');

        $i = 1;
        $this->fpdf->Ln(4);
        $this->fpdf->SetFont('Arial','',8);
        $this->fpdf->SetTextColor(0,0,0);

        foreach($data as $local){
            $this->fpdf->Cell(10,6,$i.'.- ',0,0,'C');
            $this->fpdf->Cell(45,6,'LOCAL DE VOTACION :',1,0,'L');
            $this->fpdf->Cell(100,6,$local->local,1,1,'C');

            $this->fpdf->Cell(10,6,'',0,0,'C');
            $this->fpdf->Cell(45,6,'DEPARTAMENTO DEL LOCAL :',1,0,'L');
            $this->fpdf->Cell(100,6,$local->departamento,1,1,'C');

            $this->fpdf->Cell(10,6,'',0,0,'C');
            $this->fpdf->Cell(45,6,'PROVINCIA DEL LOCAL :',1,0,'L');
            $this->fpdf->Cell(100,6,$local->provincia,1,1,'C');

            $this->fpdf->Cell(10,6,'',0,0,'C');
            $this->fpdf->Cell(45,6,'DISTRITO DEL LOCAL :',1,0,'L');
            $this->fpdf->Cell(100,6,$local->distrito,1,1,'C');

            if(isset($local->idusuario_registra)){
                $this->fpdf->Cell(10,6,'',0,0,'C');
                $this->fpdf->Cell(45,6,'FECHA DE REGISTRO :',1,0,'L');
                $this->fpdf->Cell(100,6,$local->fechahoraregistra,1,1,'C');
        
                $this->fpdf->Cell(10,6,'',0,0,'C');
                $this->fpdf->Cell(45,6,'USUARIO QUE REGISTRO :',1,0,'L');
                $this->fpdf->Cell(100,6,$local->idusuario_registra,1,1,'C');
            }
            $i++;
            $this->fpdf->Ln(4);
        }

        
       
        
        
        $this->fpdf->header('Content-type: application/pdf');  
        $this->fpdf->header("Content-Disposition:attachment;filename='downloaded.pdf'");
        $this->fpdf->Output('D','reporte_locales_'.Auth::user()->nombre.'.pdf',true);
        
    }

    public function reporte_hechos(){
        $date = new \DateTime();
        
        $this->fpdf = new Fpdf();
        $this->fpdf->AliasNbPages();
        $this->fpdf->AddPage();
        $this->fpdf->SetFont('Arial','b',13);
        $this->fpdf->MultiCell(190,5,utf8_decode('MIS REPORTES'),0,'C');
        $this->fpdf->SetFont('Arial','b',12);
        $this->fpdf->MultiCell(190,5,utf8_decode(Auth::user()->nombre),0,'C');
        $this->fpdf->SetFont('Arial','b',11);
        $this->fpdf->MultiCell(190,5,$date->format('Y-m-d H:i:s'),0,'C');
  
        $data = DB::connection('mysql_bd_agente')
            ->table("hechos_elecciones as he")
            ->join("local_votacion as lv","lv.idlocal_votacion","=","he.idlocal_votacion")
            ->join("nivel_transcendencia as nt","nt.idnivel_transcendencia","=","he.idnivel_transcendencia")
            ->join("detalle_motivo as dm","dm.iddetalle_motivo","=","he.iddetalle_motivo")
            ->join("zona","zona.idzona","=","lv.idzona")
        

            ->select("he.fechahoraregistro as fecha_hecho","he.hora_hecho","he.resumen","he.idusuarios as agente","he.fechahoraregistro", "lv.departamento","lv.provincia", "lv.distrito", "lv.nombre_local", "zona.zona", "nt.nivel_transcendencia", "dm.detalle_motivo")
            ->where([
                ['he.estado',1],
                ['he.idusuarios',Auth::user()->idusuarios],
                ['he.fechahoraregistro','>','2022-09-01'],
            ])
            ->orderByDesc('he.fechahoraregistro')
            ->get();


        $this->fpdf->Ln(15);
        $this->fpdf->MultiCell(190,5,'REGISTROS :',0,'I');

        $i = 1;
        $this->fpdf->Ln(4);
        $this->fpdf->SetFont('Arial','',8);
        $this->fpdf->SetTextColor(0,0,0);

        foreach($data as $local){
            $this->fpdf->Cell(10,6,$i.'.- ',0,0,'C');
            $this->fpdf->Cell(45,6,'LOCAL DE VOTACION :',1,0,'L');
            $this->fpdf->Cell(100,6,$local->nombre_local,1,1,'C');

            $this->fpdf->Cell(10,6,'',0,0,'C');
            $this->fpdf->Cell(45,6,'UBICACION :',1,0,'L');
            $this->fpdf->Cell(100,6,$local->departamento." ".$local->provincia." ".$local->distrito,1,1,'C');

            $this->fpdf->Cell(10,6,'',0,0,'C');
            $this->fpdf->Cell(45,6,'FECHA Y HORA DEL HECHO :',1,0,'L');
            $this->fpdf->Cell(100,6,$local->fecha_hecho." ".$local->hora_hecho,1,1,'C');

            $this->fpdf->Cell(10,6,$i.'.- ',0,0,'C');
            $this->fpdf->Cell(45,6,'ZONA :',1,0,'L');
            $this->fpdf->Cell(100,6,$local->zona,1,1,'C');

            $this->fpdf->Cell(10,6,$i.'.- ',0,0,'C');
            $this->fpdf->Cell(45,6,'TRASCENDENCIA :',1,0,'L');
            $this->fpdf->Cell(100,6,$local->nivel_transcendencia,1,1,'C');

            $this->fpdf->Cell(10,6,$i.'.- ',0,0,'C');
            $this->fpdf->Cell(45,6,'MOTIVO :',1,0,'L');
            $this->fpdf->Cell(100,6,$local->detalle_motivo,1,1,'C');

            $this->fpdf->Cell(10,6,'',0,0,'C');
            $this->fpdf->Cell(45,6,'FECHA DE REGISTRO :',1,0,'L');
            $this->fpdf->Cell(100,6,$local->fechahoraregistro,1,1,'C');

            $this->fpdf->Cell(10,6,'',0,0,'C');
            $this->fpdf->Cell(45,6,'RESUMEN :',1,0,'L');
            //$this->fpdf->Cell(100,6,$local->resumen,0,1,'L');
            $this->fpdf->MultiCell(100,6,utf8_decode($local->resumen),1,'J');
            $this->fpdf->Cell(10,6,'',0,1,'C');
                
            $i++;
            $this->fpdf->Ln(4);
        }

        
       
        
        
        $this->fpdf->header('Content-type: application/pdf');  
        $this->fpdf->Output('D','reporte_hechos_'.Auth::user()->nombre.'.pdf',true);
        
    }

    public function getdepartamento(){
        $data = DB::connection('mysql_bd_agente')
        ->table("departamento")
        ->select("iddepartamento as id","opcion as descripcion")
        ->get();
        return response()->json([
            'data' => $data
        ]);
    }

    public function getprovincia(Request $request){
        $data = DB::connection('mysql_bd_agente')
        ->table("provincia")
        ->select("idprovincia as id","opcion as descripcion")
        ->where([
            ['relacion',$request->departamento],
        ])
        ->get();
        return response()->json([
            'data' => $data
        ]);
    }

    public function getdistrito(Request $request){
        $data = DB::connection('mysql_bd_agente')
        ->table("distrito")
        ->select("iddistrito as id","opcion as descripcion")
        ->where([
            ['relacion',$request->provincia],
        ])
        ->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function getfactores(Request $request){
        $data = DB::connection('mysql_dirin')
        ->table("factor")
        ->select("idfactor as id","opcion as descripcion")
        ->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function getFactoresReportes(Request $request){
        $data = DB::connection('mysql_bd_agente')
        ->table("detalle_motivo")
        ->select("iddetalle_motivo as id","detalle_motivo as descripcion")
        ->where('estado',1)
        ->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function getpuntoscriticos(Request $request){
        $relacion_servicio = DB::connection('mysql_bd_agente')
        ->table("relacion_servicio")
        ->where([
            ['idusuarios',Auth::user()->idusuarios],
            ['estado',1],
        ])
        ->exists();
        if($relacion_servicio){
            $local_votacion = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("nombre_local as descripcion","idlocal_votacion as contexto","direccion_local")
            ->where([
                ['iddepartamento',$request->departamento],
                ['idprovincia',$request->provincia],
                ['iddistrito',$request->distrito],
                ['estado',1],
            ])
            ->get();
        }else{
            $local_votacion = [];
        }
       
        return response()->json([
            'data' => $local_votacion
        ]);
    }
    public function newpoint(Request $request){
        $resultado = false;

        $departamento = DB::connection('mysql_bd_agente')
        ->table("departamento")
        ->select("iddepartamento as id","opcion as descripcion")
        ->where([
            ['iddepartamento',$request->departamento],
        ])
        ->first();

        $provincia = DB::connection('mysql_bd_agente')
        ->table("provincia")
        ->select("idprovincia as id","opcion as descripcion")
        ->where([
            ['idprovincia',$request->provincia],
        ])
        ->first();

        $distrito = DB::connection('mysql_bd_agente')
        ->table("distrito")
        ->select("iddistrito as id","opcion as descripcion","relacion_zona")
        ->where([
            ['iddistrito',$request->distrito],
        ])
        ->first();

        $resultado = DB::connection('mysql_bd_agente')
        ->table("local_votacion")
        ->insert([
            'orden' => 0,
            'odpe' => 0,
            'nombre_odpe' => '',
            'sede_odpe' => '',
            'ubigeo' => 0,
            'departamento' => $departamento->descripcion ? $departamento->descripcion : null,
            'iddepartamento' => $request->departamento ? $request->departamento : null,
            'provincia' => $provincia->descripcion ? $provincia->descripcion : null,
            'idprovincia' => $request->provincia ? $request->provincia : null,
            'distrito' => $distrito->descripcion ? $distrito->descripcion : null,
            'iddistrito' => $request->distrito ? $request->distrito : null,
            'idlocal_onpe' => 0,
            'direccion_local' => $request->direccion ? $request->direccion : null,
            'nombre_local' => $request->punto ? $request->punto : null,
            'idzona' =>$distrito->relacion_zona ? $distrito->relacion_zona : 0,
            'idseccion' =>1,
            'estado' =>1,
           
        ]);       
        //  'idusuario_registra' => Auth::user()->idusuarios,
        // 'fechahoraregistra' => $date->format('Y-m-d H:i:s') 
        return response()->json([
            'data' => $resultado
        ]);
    }

    
    public function historial_reportes_mapa(Request $request){
        if($request->fechaini == null || $request->fechaini == '' || $request->fechaend == null || $request->fechaend == ''){
            return response()->json([
                'data' => []
            ]);
        }
        $relacion_servicio = DB::connection('mysql_bd_agente')
        ->table("relacion_servicio")
        ->where([
            ['idusuarios',Auth::user()->idusuarios],
            ['estado',1],
        ])
        ->first();
        if($relacion_servicio->idcargo_usuario == 1 && $relacion_servicio->iddepartamento == 14){
            // EFE OPERATIVO - Lima
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("hechos_elecciones.idhechos_elecciones as id","local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","hechos_elecciones.fechahoraregistro as fecha_hecho","hechos_elecciones.hora_hecho","hechos_elecciones.resumen","hechos_elecciones.idusuarios as usuario","hechos_elecciones.latitud","hechos_elecciones.longitud","hechos_elecciones.fechahoraregistro")
            ->join("relacion_servicio","relacion_servicio.idzona","=","local_votacion.idzona")
            ->join("hechos_elecciones","hechos_elecciones.idlocal_votacion","=","local_votacion.idlocal_votacion")
            ->where([
                ['relacion_servicio.estado',1],
                // ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
                ['hechos_elecciones.fechahoraregistro','>','2022-09-01'],
                ['hechos_elecciones.fechahoraregistro','>',$request->fechaini],
                ['hechos_elecciones.fechahoraregistro','<',$request->fechaend],
            ])
            ->get();
        }elseif($relacion_servicio->idcargo_usuario == 4 && $relacion_servicio->iddepartamento == 14){
            // Bienvenido OFICIAL DE CONTROL - Lima
            $data = DB::connection('mysql_bd_agente') 
            ->table("local_votacion")
            ->select("hechos_elecciones.idhechos_elecciones as id","local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","hechos_elecciones.fechahoraregistro as fecha_hecho","hechos_elecciones.hora_hecho","hechos_elecciones.resumen","hechos_elecciones.idusuarios as usuario","hechos_elecciones.latitud","hechos_elecciones.longitud","hechos_elecciones.fechahoraregistro")
            ->join("relacion_servicio","relacion_servicio.idseccion","=","local_votacion.idseccion")
            ->join("hechos_elecciones","hechos_elecciones.idlocal_votacion","=","local_votacion.idlocal_votacion")
            ->where([
                ['relacion_servicio.estado',1],
                // ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
                ['hechos_elecciones.fechahoraregistro','>',$request->fechaini],
                ['hechos_elecciones.fechahoraregistro','<',$request->fechaend],
            ])
            ->get();
        }elseif($relacion_servicio->idcargo_usuario == 5 && $relacion_servicio->iddepartamento != 14){
            // Bienvenido AGENTE - Provincias
            $data = DB::connection('mysql_bd_agente')
            ->table("local_votacion")
            ->select("hechos_elecciones.idhechos_elecciones as id","local_votacion.nombre_local as local","local_votacion.departamento","local_votacion.provincia","local_votacion.distrito","hechos_elecciones.fechahoraregistro as fecha_hecho","hechos_elecciones.hora_hecho","hechos_elecciones.resumen","hechos_elecciones.idusuarios as usuario","hechos_elecciones.latitud","hechos_elecciones.longitud","hechos_elecciones.fechahoraregistro")
            ->join("relacion_servicio","relacion_servicio.iddepartamento","=","local_votacion.iddepartamento")
            ->join("hechos_elecciones","hechos_elecciones.idlocal_votacion","=","local_votacion.idlocal_votacion")
            ->where([
                ['relacion_servicio.estado',1],
                // ['relacion_servicio.idlocal_votacion',"!=",0],
                ['relacion_servicio.idusuarios',Auth::user()->idusuarios],
                ['hechos_elecciones.fechahoraregistro','>','2022-09-01'],
                ['hechos_elecciones.fechahoraregistro','>',$request->fechaini],
                ['hechos_elecciones.fechahoraregistro','<',$request->fechaend],
            ])
            ->get();
        }else{
            $data = [];
        }
        return response()->json([
            'data' => $data
        ]);
    }

}