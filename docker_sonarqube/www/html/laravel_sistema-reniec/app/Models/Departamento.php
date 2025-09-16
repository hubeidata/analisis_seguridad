<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;
    protected $table = "departamento";
    protected $primaryKey = "iddepartamento";
    protected $fillable = [

        'opcion',
        'relacion',
        'ubigeo',
        'completo',
    ];
    public $timestamps = false;
}
