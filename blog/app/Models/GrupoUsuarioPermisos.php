<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrupoUsuarioPermisos extends Model
{
    protected $table = 'grupo_usuario_permiso';
    protected $fillable = ['usuario_id', 'grupo_id', 'permiso_id'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function permiso()
    {
        return $this->belongsTo(Permisos::class, 'permiso_id');
    }
}
