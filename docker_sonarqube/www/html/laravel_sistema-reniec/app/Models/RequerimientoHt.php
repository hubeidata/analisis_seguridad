<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequerimientoHt extends Model
{
    use HasFactory;

    protected $table = "requerimiento_ht";
    protected $primaryKey = 'id';
    protected $fillable = [

        'id_req',
        'nro',
        'fecha',
        'oficina_registro',
        'path_doc_file',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'estado',
    ];
    public $timestamps = false;
}
