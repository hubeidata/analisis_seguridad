<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class unidadpnp9 extends Model
{
    use HasFactory;
    protected $table = "unidadpnp9";
    protected $primaryKey = 'id';
    protected $fillable = [
        'coduni9',
        'unidad',
        'corta',
        'completa',
        'coduni8',
        'id_8',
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
