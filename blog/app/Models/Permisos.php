<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permisos extends Model
{
    public function gruposUsuarios()
{
    return $this->hasMany(GrupoUsuarioPermisos::class, 'permiso_id');
}
}
