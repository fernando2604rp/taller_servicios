<?php

namespace App\Http\Controllers;

use App\Models\Tecnico;
use Illuminate\Http\Request;

class TecnicoController extends Controller
{
    public function index()
    {
        $tecnicos = Tecnico::orderByDesc('id_tecnico')->paginate(10);
        return view('tecnico.index', compact('tecnicos'));
    }

    public function create()
    {
        return view('tecnico.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'especialidad' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);
        Tecnico::create($data);
        return redirect()->route('tecnico.index')->with('success', 'Técnico creado correctamente');
    }

    public function show(Tecnico $tecnico)
    {
        return view('tecnico.show', compact('tecnico'));
    }

    public function edit(Tecnico $tecnico)
    {
        return view('tecnico.edit', compact('tecnico'));
    }

    public function update(Request $request, Tecnico $tecnico)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'especialidad' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);
        $tecnico->update($data);
        return redirect()->route('tecnico.index')->with('success', 'Técnico actualizado correctamente');
    }

    public function destroy(Tecnico $tecnico)
    {
        $tecnico->delete();
        return redirect()->route('tecnico.index')->with('success', 'Técnico eliminado');
    }
}
