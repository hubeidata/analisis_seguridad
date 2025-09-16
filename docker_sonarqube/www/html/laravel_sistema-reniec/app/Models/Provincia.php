<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provincia extends Model
{
    use HasFactory;
    protected $table = "provincia";
    protected $primaryKey = "idprovincia";
    protected $fillable = [

        'opcion',
        'relacion',
        'ubigeo',
        'completo',

    ];
    public $timestamps = false;
}
