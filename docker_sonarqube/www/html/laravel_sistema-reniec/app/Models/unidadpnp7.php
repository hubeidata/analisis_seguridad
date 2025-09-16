<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class unidadpnp7 extends Model
{
    use HasFactory;
    protected $table = "unidadpnp7";
    protected $primaryKey = 'id';
    protected $fillable = [
        'coduni7',
        'unidad',
        'corta',
        'completa',
        'coduni6',
        'id_6',
        'se_encuentra_uni8',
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
