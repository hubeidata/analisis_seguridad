<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequerimientoOficio extends Model
{
    use HasFactory;

    protected $table = "requerimiento_oficios";
    protected $primaryKey = 'id';
    protected $fillable = [

        'id_req',
        'siglas',
        'nro',
        'year',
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
