<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
// FPDF

class ApivilelaController extends Controller
{
    //private $fpdf;
    public function __construct()
    {
        //$this->middleware(['auth']);
    }

    public function geojson(Request $request){

        // "departamento", "iddepartamento", "provincia", "idprovincia", "distrito", "iddistrito", "nombre_local", "idzona", "idseccion"
       // idhechos_elecciones, idexpediene, idlocal_votacion, idnivel_transcendencia, iddetalle_motivo, idcomisaria, cant_personas, fecha_hecho, hora_hecho, idunidad_da_cuenta, resumen, latitud, longitud, idusuarios, fechahoraregistro, idunidadusuaria, estado
        
       if(isset($request->fechahecho) && $request->usuario=="vilela"){
            $data = DB::connection('mysql_bd_agente')
            ->table("hechos_elecciones as he")
            ->join("local_votacion as lv","lv.idlocal_votacion","=","he.idlocal_votacion")
            ->join("nivel_transcendencia as nt","nt.idnivel_transcendencia","=","he.idnivel_transcendencia")
            ->join("detalle_motivo as dm","dm.iddetalle_motivo","=","he.iddetalle_motivo")
            ->join("zona","zona.idzona","=","lv.idzona")
            ->select("he.idhechos_elecciones as contexto_hecho","he.fecha_hecho","he.hora_hecho","he.resumen","he.idusuarios as agente","he.latitud","he.longitud","he.fechahoraregistro", "lv.idlocal_votacion as contexto_local", "lv.departamento", "lv.iddepartamento", "lv.provincia", "lv.idprovincia", "lv.distrito", "lv.iddistrito", "lv.nombre_local", "lv.idzona","zona.zona", "nt.nivel_transcendencia", "dm.detalle_motivo")
            ->where([
                ['he.estado',1],
                ['he.fecha_hecho',$request->fechahecho],
            ])
            ->orderByDesc('he.fechahoraregistro')
            ->get();
        }else{
            $data = [];
        }

        $i = 0;
        foreach($data as $feature){
            $array[$i] = array(
                "type" => "Feature",
                "geometry" => array(
                    "type" => "Point",
                     "coordinates" => array(
                        $feature->longitud,$feature->latitud
                     )
                ),
                "properties" => array(
                   "contexto_hecho" => $feature->contexto_hecho,
                   "fecha_hecho" => $feature->fecha_hecho,
                   "hora_hecho" => $feature->hora_hecho,
                   "resumen" => $feature->resumen,
                    "agente" => $feature->agente,
                    "fechahoraregistro"=> $feature->fechahoraregistro,
                    "contexto_local"=> $feature->contexto_local,
                    "departamento"=> $feature->departamento,
                    "iddepartamento"=> $feature->iddepartamento,
                    "provincia"=> $feature->provincia,
                    "idprovincia"=> $feature->idprovincia,
                    "distrito"=> $feature->distrito,
                    "iddistrito"=> $feature->iddistrito,
                    "nombre_local"=> $feature->nombre_local,
                    "idzona"=> $feature->idzona,
                    "zona"=> $feature->zona,
                    "nivel_transcendencia"=> $feature->nivel_transcendencia,
                    "detalle_motivo"=> $feature->detalle_motivo,
                )
            );
            $i++;
        }
        
        return response()->json([
            "type" => "FeatureCollection",
            'features' => $array
        ]);

     

    }

    

}