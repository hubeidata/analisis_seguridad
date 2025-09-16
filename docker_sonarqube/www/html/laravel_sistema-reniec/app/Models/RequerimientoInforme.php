<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequerimientoInforme extends Model
{
    use HasFactory;

    protected $table = "requerimiento_informes";
    protected $primaryKey = 'id';
    protected $fillable = [

        'id_req',
        'siglas',
        'nro',
        'fecha',
        'path_doc_file',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'estado',
    ];
    public $timestamps = false;
}
