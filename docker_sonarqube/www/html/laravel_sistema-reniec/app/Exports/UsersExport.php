<?php

namespace App\Exports;

use App\Models\RequerimeintosUsuariosSolicitantes;
use App\Models\User;
use Illuminate\Contracts\View\View;
// use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Http\Request;


class UsersExport implements FromView, ShouldAutoSize
{
    
    public function view() : View
    {
          $usuarios = RequerimeintosUsuariosSolicitantes::select('dni','cip','grado','nombres','apellidos','unidad','telf_personal','id_calificacion_tipo','id_estado_usuario')
         ->where('estado', 1)
         ->distinct('cip')
         ->get();
        // return $excel;
        return view('exportar.reniec_usuarios',[
            'usuarios' => $usuarios
        ]);
    }
}

