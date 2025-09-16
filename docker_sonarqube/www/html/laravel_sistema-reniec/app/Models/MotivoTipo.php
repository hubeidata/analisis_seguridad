<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MotivoTipo extends Model
{
    use HasFactory;
    protected $table = "motivo_tipos";
    protected $primaryKey = "id";
    protected $fillable = [

        'descripcion',
        'estado',
    ];
    public $timestamps = false;
}
