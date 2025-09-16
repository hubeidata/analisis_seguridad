<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Requerimiento extends Model
{
    use HasFactory;
    protected $table = "requerimientos";
    protected $primaryKey = 'id';
    protected $fillable = [
        'cod_req',
        'id_origen_tipo',
        'id_dep',
        'id_prov',
        'id_dist',
        'estado_referencias',
        'estado_constancias',
        'ref_doc_fecha',
        'ref_doc_nro',
        'observaciones',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'estado',
    ];
    public $timestamps = false;




}
