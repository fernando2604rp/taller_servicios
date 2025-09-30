<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Marca;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with('marca')->orderByDesc('id_equipo')->paginate(10);
        return view('equipo.index', compact('equipos'));
    }

    public function create()
    {
        $marcas = Marca::orderBy('nombre_marca')->pluck('nombre_marca', 'id_marca');
        return view('equipo.create', compact('marcas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipo_equipo' => 'nullable|in:laptop,smarphone,pc,impresora,otro',
            'modelo' => 'nullable|string|max:100',
            'id_marca' => 'nullable|exists:marca,id_marca',
        ]);
        Equipo::create($data);
        return redirect()->route('equipo.index')->with('success', 'Equipo creado correctamente');
    }

    public function show(Equipo $equipo)
    {
        $equipo->load('marca');
        return view('equipo.show', compact('equipo'));
    }

    public function edit(Equipo $equipo)
    {
        $marcas = Marca::orderBy('nombre_marca')->pluck('nombre_marca', 'id_marca');
        return view('equipo.edit', compact('equipo','marcas'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $data = $request->validate([
            'tipo_equipo' => 'nullable|in:laptop,smarphone,pc,impresora,otro',
            'modelo' => 'nullable|string|max:100',
            'id_marca' => 'nullable|exists:marca,id_marca',
        ]);
        $equipo->update($data);
        return redirect()->route('equipo.index')->with('success', 'Equipo actualizado correctamente');
    }

    public function destroy(Equipo $equipo)
    {
        $equipo->delete();
        return redirect()->route('equipo.index')->with('success', 'Equipo eliminado');
    }
}
