<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class unidadpnp4 extends Model
{

    use HasFactory;
    protected $table = "unidadpnp4";
    protected $primaryKey = 'id';
    protected $fillable = [
        'coduni4',
        'unidad',
        'corta',
        'completa',
        'coduni3',
        'id_3',
        'se_encuentra_uni5',
        'estado',
        'tipo_unidad',
        'latitud',
        'longitud',
        'ubigeo',
        'depa',
        'prov',
        'dist',
    ];
    public $timestamps = false;
}
