<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;
use App\Models\Departamento;
use App\Models\MotivoTipo;
use App\Models\UnidadPNP1;
use App\Models\unidadpnp2;
use App\Models\unidadpnp3;
use App\Models\unidadpnp4;
use App\Models\unidadpnp5;
use App\Models\unidadpnp6;
use App\Models\unidadpnp7;
use App\Models\unidadpnp8;
use App\Models\unidadpnp9;
use App\Models\ServicioTipo;
use App\Models\Provincia;
use App\Models\Distrito;
use App\Models\Accesotipo;
use App\Models\OrigenIngresoTipo;
use App\Models\RequerimeintosUsuariosSolicitantes;


class BandejasController extends Controller
{
    private $uri_pdf_oficio;
    private $uri_pdf_informe;
    private $uri_pdf_ht;
    private $uri_pdf_actas;
    private $uri_pdf_pedido_informacion;
    private $uri_pdf_constancia;



    public function __construct(){
        $this->middleware('auth');
        if (\Illuminate\Support\Facades\App::environment('production')) {
            $this->uri_pdf_oficio = "https://dirin.policia.gob.pe:8081/sistema-reniec/pdf_oficio/";
            $this->uri_pdf_informe = "https://dirin.policia.gob.pe:8081/sistema-reniec/pdf_informe/";
            $this->uri_pdf_ht = "https://dirin.policia.gob.pe:8081/sistema-reniec/pdf_ht/";
            $this->uri_pdf_actas = "https://dirin.policia.gob.pe:8081/sistema-reniec/actas/";
            $this->uri_pdf_pedido_informacion= "https://dirin.policia.gob.pe:8081/sistema-reniec/pedidos/";
            $this->uri_pdf_constancia= "https://dirin.policia.gob.pe:8081/sistema-reniec/constancias/";
        }else{
            $this->uri_pdf_oficio = "http://127.0.0.1:8000/pdf_oficio/";
            $this->uri_pdf_informe = "http://127.0.0.1:8000/pdf_informe/";
            $this->uri_pdf_ht = "http://127.0.0.1:8000/pdf_ht/";
           $this->uri_pdf_actas = "http://127.0.0.1:8000/actas/";
            $this->uri_pdf_pedido_informacion = "http://127.0.0.1:8000/pedidos/";
            $this->uri_pdf_constancias = "http://127.0.0.1:8000/constancias/";
        }
    }

    public function bandejasRequerimientos()
    {

       $depa = Departamento::all();
        $origen = OrigenIngresoTipo::all();
        $motivo = MotivoTipo::all();
         $provincia = Provincia::all();
         $distrito = Distrito::all();
         $acceso = Accesotipo::all();
         $servicio = ServicioTipo::all();
         $unidad1 = UnidadPNP1::all();
         $unidad2 = unidadpnp2::all();
         $unidad3 = unidadpnp3::all();
         $unidad4 = unidadpnp4::all();
         $unidad5 = unidadpnp5::all();
         $unidad6 = unidadpnp6::all();
         $unidad7 = unidadpnp7::all();
         $unidad8 = unidadpnp8::all();
         $unidad9 = unidadpnp9::all();


        $uri_pdf_oficio = $this->uri_pdf_oficio;
        return view('bandejas.bandeja-requerimientos',compact('motivo','uri_pdf_oficio','unidad9','unidad8','unidad7','unidad6','unidad5','unidad4','unidad3','unidad2',"unidad1","origen", "depa", "provincia", "distrito", "acceso", "servicio"));
      }
    public function bandejasUsuarios()
    {
        $uri_pdf_actas = $this->uri_pdf_actas;
        return view('bandejas.bandeja-usuarios',compact('uri_pdf_actas'));
    }
    public function bandejasPedidoInformacion()
    {
        $uri_pdf_pedido_informacion = $this->uri_pdf_pedido_informacion;
        return view('bandejas.bandeja-pedido-informacion',compact('uri_pdf_pedido_informacion'));
    }
    public function bandejasPedidoReferencia()
    {
        $uri_pdf_pedido_informacion = $this->uri_pdf_pedido_informacion;
        return view('bandejas.bandeja-pedido-referencias',compact('uri_pdf_pedido_informacion'));
    }
    public function bandejasConstancia()
    {
        $uri_pdf_constancia = $this->uri_pdf_constancia;
        return view('bandejas.bandeja-constancias',compact('uri_pdf_constancia'));
    }



  public function busquedausuario()
    {
       
        return view('bandejas.historico-reniec');
    }
    public function busquedaHojasdeExcel(Request $request)
    {
        //dd($request->usuario);
$dni = $request->usuario; 
       $cancelacionveinteveinte = DB::table('cancelacion_2020')
       ->where('cip',$request->usuario)
       ->get();
       $cancelacionveinteveintiuno = DB::table('cancelacion_2021')
       ->where('dni',$request->usuario)
       ->get();
       $cancelacionveinteveintidos = DB::table('cancelacion_2022')
       ->where('dni',$request->usuario)
       ->get();
       $basedirtic = DB::table('base_de_dirtic')
       ->where('dni',$request->usuario)
       ->get();
       $baseantigua = DB::table('base_de_datos_antigua')
       ->where('dni',$request->usuario)
       ->get();
       $eliminacionveintediecinueve = DB::table('eliminacion_2019')
       ->where('dni',$request->usuario)
       ->get();
       $eliminacionpoveintediecinueve = DB::table('elim_po_2019')
       ->where('dni',$request->usuario)
       ->get();
       $desactivacionveintediecinueve = DB::table('desactivacion_2019')
       ->where('dni',$request->usuario)
       ->get();
       $respaldonov = DB::table('respaldo_reniec_nov_2021')
       ->where('dni',$request->usuario)
       ->get();

       
       $reniecveintidos = DB::table('base_de_datos_reniec_2022')
       ->where('dni',$request->usuario)
       ->get();
 $actas = DB::table('actas_historicas')
       ->where('dni_usuario',$request->usuario)
       ->get();
       
       

      // dd(is_null($respaldonov));

        return view('bandejas.vista-historico',compact('actas','dni','reniecveintidos','respaldonov','desactivacionveintediecinueve','eliminacionpoveintediecinueve','eliminacionveintediecinueve','cancelacionveinteveinte','cancelacionveinteveintiuno','cancelacionveinteveintidos','basedirtic','baseantigua'));
    }


  public function agreUsu(Request $request)
    {
       //dd("si funciona");
       
 //dd($request);


            $usuariosrequerimientos = RequerimeintosUsuariosSolicitantes::create(
                [
            "id_req" => $request->idreq ,
            "dni" => $request->nro_dni,
            "cip" => $request->nro_cip,
            "grado" => $request->grado,
            "nombres" => $request->nombres,
            "apellidos" => $request->apellidos,
            "unidad" => $request->unidad_pnp,
                "unidad1" => $request->unidad1 ? $request->unidad1 : null,
                "unidad2" => $request->unidad2 ? $request->unidad2 : null,
                "unidad3" => $request->unidad3 ? $request->unidad3 : null,
                "unidad4" => $request->unidad4 ? $request->unidad4 : null,
                "unidad5" => $request->unidad5 ? $request->unidad5 : null,
                "unidad6" => $request->unidad6 ? $request->unidad6 : null,
                "unidad7" => $request->unidad7 ? $request->unidad7 : null,
                "unidad8" => $request->unidad8 ? $request->unidad8 : null,
                "unidad9" => $request->unidad9 ? $request->unidad9 : null,
                    "correo_unidad" => $request->correounidad ,
                    "telf_jefe_unidad" => $request->telefonojefe,
                    "nombre_jefe" => $request->nombrejefe,

            "telf_personal" => $request->telefonoper ,
            "telf_unidad" => $request->telefonouni,
            "email_personal" => $request->correopersonal,
            "email_institucional" => $request->correoinstitucional,
            "id_motivo_tipo" => $request->motivo,
            "id_servicio_tipo" => $request->servicio,
            "id_acceso_tipo" => $request->acceso,
            "created_at" => now(),
            "created_by" => $request->user()->cip,
        ]);


        return back();

    }


 public function busquedaDirtic(Request $request)
    {

     //  dd($request);
        $basedirtic = DB::table('base_de_dirtic')
        ->where('id',$request->id)
        ->get();
       
        return response()->json($basedirtic[0]);
     
    }
    public function busquedaAntigua(Request $request)
    {

     //  dd($request);
        $baseantigua = DB::table('base_de_datos_antigua')
        ->where('id',$request->id)
        ->get();
       
        return response()->json($baseantigua[0]);
     
    }
    
    public function veintediecinueve(Request $request)
    {

       //dd($request);
        $veintediecinueve = DB::table('eliminacion_2019')
        ->where('id',$request->id)
        ->get();
       
        return response()->json($veintediecinueve[0]);
     
    }
    
    public function diecinuevepo(Request $request)
    {

       //dd($request);
        $diecinuevepo = DB::table('elim_po_2019')
        ->where('id',$request->id)
        ->get();
       
        return response()->json($diecinuevepo[0]);
     
    }
    
    public function desactivacionveintediecinueve(Request $request)
    {

       //dd($request);
        $desactivacionveintediecinueve = DB::table('desactivacion_2019')
        ->where('id',$request->id)
        ->get();
       
        return response()->json($desactivacionveintediecinueve[0]);
     
    }
    public function cancelacionveinteveinte(Request $request)
    {
       //dd($request);
        $cancelacionveinteveinte = DB::table('cancelacion_2020')
        ->where('id',$request->id)
        ->get();
       
        return response()->json($cancelacionveinteveinte[0]);
    }
    public function repaldonov(Request $request)
    {
       //dd($request);
        $repaldo_nov = DB::table('respaldo_reniec_nov_2021')
        ->where('id',$request->id)
        ->get();
       
        return response()->json($repaldo_nov[0]);
    }

    public function cancelacionveinteveintiuno(Request $request)
    {
       //dd($request);
        $cancelacion2021 = DB::table('cancelacion_2021')
        ->where('id',$request->id)
        ->get();
       
        return response()->json($cancelacion2021[0]);
    }
        public function cancelacionveinteveintidos(Request $request)
    {
       //dd($request);
        $cancelacion2022 = DB::table('cancelacion_2022')
        ->where('id',$request->id)
        ->get();
       
        return response()->json($cancelacion2022[0]);
    }

   public function reniecveinteveintidos(Request $request)
    {
       //dd($request);
        $reniec2022 = DB::table('base_de_datos_reniec_2022')
        ->where('id',$request->id)
        ->get();
       
        return response()->json($reniec2022[0]);
    }


    public function subirActaHistorial(Request $request)
    {
     // dd($request);


        if ($request->hasFile('file_acta_usuario')) {
            $file = $request->file("file_acta_usuario");
            $nameactacompleto = time() . $file->getClientOriginalName();
           $destinationPath = ('/var/www/html/sistema-reniec/actas/');
          
            $file->move($destinationPath, $nameactacompleto);


        } else {
            $nameactacompleto = null;
        }


        $guardaracta = DB::table('actas_historicas')
        ->insert([
            'dni_usuario' => $request->nro_dni,
            'nro_acta' => $request->nro_acta,
            'fecha_acta' => $request->fecha_acta,
            'path_doc_file' => $nameactacompleto,
            "created_by" => $request->user()->cip,
            "created_at" => now(),
        ]);

       
//dd($guardaracta);

       // return back();
return view('bandejas.historico-reniec');


    }
    public function usuariosmaspol(Request $request)
    {
   //dd($request->codunimaspol);
   
       $usuariosunidadesmaspol = DB::table('requerimiento_usuarios_solicitante')
           ->where('codigounidad','=',$request->codunimaspol)
           ->where('estado','=',1)
           ->where('id_estado_usuario','=',1)
           ->get();
    //   dd($usuariosunidadesmaspol);
      return datatables()->of($usuariosunidadesmaspol)->toJson();
        //return response()->json($usuariosunidadesmaspol);
        //return view('bandejas.bandeja-unidades', ['usuariosunidadesmaspol' => $usuariosunidadesmaspol]);
   //dd($unidadesmaspol);
      //  return view('bandejas.bandeja-unidades', compact('usuariosunidadesmaspol'));
   
    }
       public function usuariosmaspolvista(Request $request)
       {
   
           $id= $request->id;
           //dd($id);
   
            return view('bandejas.bandeja-unidades', compact('id'));
   
       }
   


}
