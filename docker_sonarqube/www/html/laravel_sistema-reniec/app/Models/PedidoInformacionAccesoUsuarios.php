<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PedidoInformacionAccesoUsuarios extends Model
{
    use HasFactory;


    protected $table = "pedido_informacion_acceso_usuarios";
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_pedido_acceso' ,
        'id_requerimientos',
        'estado',
    ];

    public $timestamps = false;
}
