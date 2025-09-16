<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroLlamada extends Model
{
    use HasFactory;
    protected $connection = "mysql";
    protected $table = "registro_llamada";
    protected $primaryKey = "idregistro_llamada";

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_reg', 'idusuario')->where('estado', 1);
    }
}
