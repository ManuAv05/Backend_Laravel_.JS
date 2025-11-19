<?php

namespace App\Http\Controllers;

use App\Models\Permisos;
use Illuminate\Http\Request;

class PermisoController extends Controller
{
    public function index()
    {
        $permisos = Permisos::paginate(10);
        return view('permisos.index', compact('permisos'));
    }

    public function create()
    {
        return view('permisos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_permiso' => 'required|string|max:255',
            'activo_acceso' => 'boolean'
        ]);

        Permisos::create($request->all());

        return redirect()->route('permisos.index')
                         ->with('success', 'Permiso creado correctamente');
    }

    public function show(Permisos $permiso)
    {
        return view('permisos.show', compact('permiso'));
    }

    public function edit(Permisos $permiso)
    {
        return view('permisos.edit', compact('permiso'));
    }

    public function update(Request $request, Permisos $permiso)
    {
        $request->validate([
            'nombre_permiso' => 'required|string|max:255',
            'activo_acceso' => 'boolean'
        ]);

        $permiso->update($request->all());

        return redirect()->route('permisos.index')->with('success', 'Permiso actualizado');
    }

    public function destroy(Permisos $permiso)
    {
        $permiso->delete();
        return redirect()->route('permisos.index')->with('success', 'Permiso eliminado');
    }
}