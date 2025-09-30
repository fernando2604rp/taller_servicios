<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::orderBy('nombre_marca')->paginate(10);
        return view('marca.index', compact('marcas'));
    }

    public function create()
    {
        return view('marca.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_marca' => 'required|string|max:50',
        ]);
        Marca::create($data);
        return redirect()->route('marca.index')->with('success', 'Marca creada correctamente');
    }

    public function show(Marca $marca)
    {
        return view('marca.show', compact('marca'));
    }

    public function edit(Marca $marca)
    {
        return view('marca.edit', compact('marca'));
    }

    public function update(Request $request, Marca $marca)
    {
        $data = $request->validate([
            'nombre_marca' => 'required|string|max:50',
        ]);
        $marca->update($data);
        return redirect()->route('marca.index')->with('success', 'Marca actualizada correctamente');
    }

    public function destroy(Marca $marca)
    {
        $marca->delete();
        return redirect()->route('marca.index')->with('success', 'Marca eliminada');
    }
}
