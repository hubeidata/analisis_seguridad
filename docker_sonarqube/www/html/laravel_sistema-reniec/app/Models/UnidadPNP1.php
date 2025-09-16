<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnidadPNP1 extends Model
{

    use HasFactory;
    protected $table = "unidadpnp1";
    protected $primaryKey = 'id';
    protected $fillable = [
        'coduni',
        'unidad',
        'corta',
        'completa',
        'se_encuentra_uni2',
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
