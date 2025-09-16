<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PedidoInformacionAcceso extends Model
{
    use HasFactory;
    protected $table = "pedido_informacion_acceso";
    protected $primaryKey = "id";
    protected $fillable = [

        'id_req',
        'nro',
        'year',
        'fecha',
        'path_doc_file',
        'nro_ht',
        'fecha_ht',
        'nro_oficio',
        'nro_informe',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'estado',
    ];
    public $timestamps = false;
}
