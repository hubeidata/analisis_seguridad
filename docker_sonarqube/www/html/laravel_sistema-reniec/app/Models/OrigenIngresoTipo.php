<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrigenIngresoTipo extends Model
{

    use HasFactory;
    protected $table = "origen_ingreso_tipos";
    protected $primaryKey = "id";
    protected $fillable = [

        'descripcion',
        'estado',

    ];
    public $timestamps = false;

}
