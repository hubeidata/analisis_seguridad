<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class unidadpnp2 extends Model
{
    use HasFactory;
    protected $table = "unidadpnp2";
    protected $primaryKey = 'id';
    protected $fillable = [
        'coduni2',
        'unidad',
        'corta',
        'completa',
        'coduni1',
        'id_1',
        'se_encuentra_uni3',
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
