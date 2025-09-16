<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequerimeintosUsuariosSolicitantes extends Model
{  use HasFactory;


    protected $table = "requerimiento_usuarios_solicitante";
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_req' ,
        'dni',
        'cip',
        'grado',
        'nombres',
        'apellidos',
        'unidad',
        'codigounidad',
        'unidad1',
        'unidad2',
        'unidad3',
        'unidad4',
        'unidad5',
        'unidad6',
        'unidad7',
        'unidad8',
        'unidad9',
        'correo_unidad',
        'telf_jefe_unidad',
        'nombre_jefe',
        'email_personal',
        'email_institucional',
        'telf_personal',
        'telf_unidad',

       ' id_estado_usuario',

        'id_servicio_tipo',
        'id_motivo_tipo',
        'id_acceso_tipo',
        'id_calificacion_tipo',
        'id_constancias',
        'observaciones',
        'id_motivo_tipo',
        'nro_acta',
        'path_doc_file',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'estado',
        'year_desha',
        'motivo_desha',
    ];

    public $timestamps = false;


}
