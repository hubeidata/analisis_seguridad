<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalificacionTipo extends Model
{
    use HasFactory;
    protected $table = "calificacion_tipos";
    protected $primaryKey = "id";
    protected $fillable = [

        'descripcion',
        'estado',
    ];
    public $timestamps = false;
}
