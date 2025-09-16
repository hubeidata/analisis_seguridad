<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class unidadpnp6 extends Model
{
    use HasFactory;
    protected $table = "unidadpnp6";
    protected $primaryKey = 'id';
    protected $fillable = [
        'coduni6',
        'unidad',
        'corta',
        'completa',
        'coduni5',
        'id_5',
        'se_encuentra_uni7',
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
