<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Model
{
    use HasFactory;
    protected $connection = "mysql";
    protected $table = "usuarios";
    protected $primaryKey = "idusuarios";


    public function registros_llamadas(): HasMany
    {
        return $this->hasMany(RegistroLlamada::class, 'usuario_reg', 'idusuarios');
    }
}
