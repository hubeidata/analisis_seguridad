<?php

namespace App\Http\Controllers;

use App\Models\PedidoInformacionAcceso;
use App\Models\RequerimeintosUsuariosSolicitantes;
use App\Models\Requerimiento;
use Illuminate\Http\Request;
use App\Exports\UsersExport;
use App\Exports\UsersrequerimientoExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportarController extends Controller
{
    public function crearOficio(){
        return view('exportar.crear-oficio');
    }

    public function exportarOficio()
    {

        try {
            $template = new \PhpOffice\PhpWord\TemplateProcessor(resource_path('modelo-pedido.docx'));
            $template->setValue('fecha', 'lesly');
            $template->setValue('nroofi', 'lesly');
            $template->setValue('nropedi', 'lesly');
            $tempFile = tempnam(sys_get_temp_dir(),'PHPWord');
            $template->saveAs($tempFile);

            $header =[
                "Content-Type: application/octet-stream"
            ];

            return response()->download($tempFile,'pedido.docx',$header)->deleteFileAfterSend(true);

        }catch (\PhpOffice\PhpWord\Exception\Exception $e){
            return back($e->getCode());
        }


    }
    public function exportarPedido()
    {

        try {
                $template = new \PhpOffice\PhpWord\TemplateProcessor(resource_path('modelo-pedido.docx'));
                $template->setValue('name', 'lesly');

                $tempFile = tempnam(sys_get_temp_dir(),'PHPWord');
                $template->saveAs($tempFile);

                $header =[
                    "Content-Type: application/octet-stream"
                ];

                return response()->download($tempFile,'pedido.docx',$header)->deleteFileAfterSend(true);

        }catch (\PhpOffice\PhpWord\Exception\Exception $e){
            return back($e->getCode());
        }


    }
    public function exportarUsuarios()
    {

        return view('exportar.usuarios');
    }
    public function exportarUsu()
    {

      
        return Excel::download(new UsersExport, 'usuarios.xlsx');
    }
   
    
    public function exportarPedidoExcel()
    {
         $requerimiento = PedidoInformacionAcceso::all();

        return view('exportar.pedidos', compact('requerimiento'));
    }
    public function exportarUsuExcel(Request $request)
    {
        return Excel::download(new UsersRequerimientoExport($request->nro_reque), 'usuarios_pedido.xlsx');
    }
    
}
