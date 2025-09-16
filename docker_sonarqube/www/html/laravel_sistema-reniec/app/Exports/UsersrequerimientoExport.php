<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
// use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\RequerimeintosUsuariosSolicitantes;
use App\Models\PedidoInformacionAccesoUsuarios;
use Illuminate\Support\Facades\DB;

class UsersrequerimientoExport implements  FromView, ShouldAutoSize
{
  
    protected $id;

    function __construct($id) {
            $this->id = $id;
    }
    public function view() : View
    {
 $id = $this->id;
      $data = DB::table('requerimiento_usuarios_solicitante')
            ->select(
                'requerimiento_usuarios_solicitante.*',
           
            )
            ->join('requerimientos', 'requerimientos.id', '=', 'requerimiento_usuarios_solicitante.id_req')
           
           ->join('pedido_informacion_acceso_usuarios', 'pedido_informacion_acceso_usuarios.id_requerimientos', '=', 'requerimientos.id')
           // ->join('pedido_informacion_acceso', 'pedido_informacion_acceso.id', '=', 'pedido_informacion_acceso_usuarios.id_requerimientos')
          
            ->where('pedido_informacion_acceso_usuarios.id_pedido_acceso', '=', $id)
            ->get();
        return view('exportar.usuarios_oficio',[
            'usuExpor' => $data
        ]);
    }
}

