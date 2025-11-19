<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Models\User;
use Illuminate\Http\Request;

class GrupoController extends Controller
{
    public function index()
    {
        $grupos = Grupo::with('usuariosPermisos')->paginate(10);
        return view('grupos.index', compact('grupos'));
    }

    public function create()
    {
        $usuarios = User::all();
        return view('grupos.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_grupo' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'imagen_grupo' => 'nullable|string|max:255',
            'usuario_id' => 'required|exists:users,id|unique:grupos,usuario_id'
        ]);

        Grupo::create($request->all());

        return redirect()->route('grupos.index')->with('success', 'Grupo creado correctamente');
    }

    public function show(Grupo $grupo)
    {
        return view('grupos.show', compact('grupo'));
    }

    public function edit(Grupo $grupo)
    {
        $usuarios = User::all();
        return view('grupos.edit', compact('grupo', 'usuarios'));
    }

    public function update(Request $request, Grupo $grupo)
    {
        $request->validate([
            'nombre_grupo' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'imagen_grupo' => 'nullable|string|max:255',
            'usuario_id' => 'required|exists:users,id|unique:grupos,usuario_id,' . $grupo->id,
        ]);

        $grupo->update($request->all());

        return redirect()->route('grupos.index')->with('success', 'Grupo actualizado');
    }

    public function destroy(Grupo $grupo)
    {
        $grupo->delete();
        return redirect()->route('grupos.index')->with('success', 'Grupo eliminado');
    }
}