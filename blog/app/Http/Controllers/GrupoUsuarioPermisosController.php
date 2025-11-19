<?php

namespace App\Http\Controllers;

use App\Models\GrupoUsuarioPermisos;
use App\Models\User;
use App\Models\Grupo;
use App\Models\Permisos;
use Illuminate\Http\Request;

class GrupoUsuarioPermisoController extends Controller
{
    public function index()
    {
        $registros = GrupoUsuarioPermisos::with(['usuario', 'grupo', 'permiso'])->paginate(10);
        return view('grupo_usuario_permisos.index', compact('registros'));
    }

    public function create()
    {
        $usuarios = User::all();
        $grupos = Grupo::all();
        $permisos = Permisos::all();

        return view('grupo_usuario_permisos.create', compact('usuarios', 'grupos', 'permisos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|exists:users,id',
            'grupo_id' => 'required|exists:grupos,id',
            'permiso_id' => 'required|exists:permisos,id'
        ]);

        GrupoUsuarioPermisos::create($request->all());

        return redirect()->route('grupo_usuario_permisos.index')
                         ->with('success', 'Registro creado correctamente');
    }

    public function show(GrupoUsuarioPermisos $grupoUsuarioPermiso)
    {
        return view('grupo_usuario_permisos.show', compact('grupoUsuarioPermiso'));
    }

    public function edit(GrupoUsuarioPermisos $grupoUsuarioPermiso)
    {
        $usuarios = User::all();
        $grupos = Grupo::all();
        $permisos = Permisos::all();

        return view('grupo_usuario_permisos.edit', compact(
            'grupoUsuarioPermiso',
            'usuarios',
            'grupos',
            'permisos'
        ));
    }

    public function update(Request $request, GrupoUsuarioPermisos $grupoUsuarioPermiso)
    {
        $request->validate([
            'usuario_id' => 'required|exists:users,id',
            'grupo_id' => 'required|exists:grupos,id',
            'permiso_id' => 'required|exists:permisos,id'
        ]);

        $grupoUsuarioPermiso->update($request->all());

        return redirect()->route('grupo_usuario_permisos.index')
                         ->with('success', 'Registro actualizado');
    }

    public function destroy(GrupoUsuarioPermisos $grupoUsuarioPermiso)
    {
        $grupoUsuarioPermiso->delete();

        return redirect()->route('grupo_usuario_permisos.index')
                         ->with('success', 'Registro eliminado');
    }
}