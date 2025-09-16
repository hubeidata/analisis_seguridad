<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConstanciaRequerimiento extends Model
{
    use HasFactory;

    protected $table = "constancia_requerimiento";
    protected $primaryKey = 'id';
    protected $fillable = [

        'id_constancias' ,
        'id_requerimientos',
        'estado',
    ];

    public $timestamps = false;
}
