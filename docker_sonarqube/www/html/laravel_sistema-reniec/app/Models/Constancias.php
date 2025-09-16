<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Constancias extends Model
{
    use HasFactory;
    protected $table = "constancias";
    protected $primaryKey = "idconstancias";
    protected $fillable = [
        'fecha',
        'year',
        'detalles',
        'path_doc_file',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'estado',

    ];
    public $timestamps = false;
}
