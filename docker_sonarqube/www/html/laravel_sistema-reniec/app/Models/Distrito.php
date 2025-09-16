<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distrito extends Model
{
    use HasFactory;
    protected $table = "distrito";
    protected $primaryKey = "iddistrito";
    protected $fillable = [

        'opcion',
        'relacion',
        'ubigeo',
        'ubigeo',
        'completo',
    ];
    public $timestamps = false;
}
