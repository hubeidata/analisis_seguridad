<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class unidadpnp5 extends Model
{
    use HasFactory;
    protected $table = "unidadpnp5";
    protected $primaryKey = 'id';
    protected $fillable = [
        'coduni5',
        'unidad',
        'corta',
        'completa',
        'coduni4',
        'id_4',
        'se_encuentra_uni6',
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
