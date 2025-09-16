<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class unidadpnp8 extends Model
{
    use HasFactory;
    protected $table = "unidadpnp8";
    protected $primaryKey = 'id';
    protected $fillable = [
        'coduni8',
        'unidad',
        'corta',
        'completa',
        'coduni7',
        'id_7',
        'se_encuentra_uni9',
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
