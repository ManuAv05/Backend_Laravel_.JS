<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    public function usuariosPermisos()
{
    return $this->hasMany(GrupoUsuarioPermisos::class, 'grupo_id');
}
}
