<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class unidadpnp3 extends Model
{
    use HasFactory;
    protected $table = "unidadpnp3";
    protected $primaryKey = 'id';
    protected $fillable = [
        'coduni3',
        'unidad',
        'corta',
        'completa',
        'coduni2',
        'id_2',
        'se_encuentra_uni4',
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
