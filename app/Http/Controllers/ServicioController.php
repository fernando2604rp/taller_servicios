<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Models\Cliente;
use App\Models\Tecnico;
use App\Models\Equipo;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index()
    {
        $servicios = Servicio::with(['cliente','tecnico','equipo.marca'])
            ->orderByDesc('id_servicio')->paginate(10);
        return view('servicio.index', compact('servicios'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('apellido')->selectRaw("CONCAT(apellido, ', ', nombre) AS nombre, id_cliente")->pluck('nombre','id_cliente');
        $tecnicos = Tecnico::orderBy('apellido')->selectRaw("CONCAT(apellido, ', ', nombre) AS nombre, id_tecnico")->pluck('nombre','id_tecnico');
        $equipos = Equipo::with('marca')->get()->mapWithKeys(function($e){
            $label = ($e->marca? $e->marca->nombre_marca.' ' : '') . ($e->modelo ?? '') . ' ['.$e->tipo_equipo.']';
            return [$e->id_equipo => trim($label)];
        });
        return view('servicio.create', compact('clientes','tecnicos','equipos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_cliente' => 'required|exists:clientes,id_cliente',
            'id_equipo' => 'required|exists:equipo,id_equipo',
            'id_tecnico' => 'nullable|exists:tecnico,id_tecnico',
            'fecha_recepcion' => 'required|date',
            'problema_reportado' => 'nullable|string',
            'diagnostico' => 'nullable|string',
            'solucion' => 'nullable|string',
            'estado' => 'required|in:recibido,reparando,finalizado,entregado',
            'fecha_entrega' => 'nullable|date',
        ]);
        Servicio::create($data);
        return redirect()->route('servicio.index')->with('success', 'Servicio creado correctamente');
    }

    public function show(Servicio $servicio)
    {
        $servicio->load(['cliente','tecnico','equipo.marca']);
        return view('servicio.show', compact('servicio'));
    }

    public function edit(Servicio $servicio)
    {
        $clientes = Cliente::orderBy('apellido')->selectRaw("CONCAT(apellido, ', ', nombre) AS nombre, id_cliente")->pluck('nombre','id_cliente');
        $tecnicos = Tecnico::orderBy('apellido')->selectRaw("CONCAT(apellido, ', ', nombre) AS nombre, id_tecnico")->pluck('nombre','id_tecnico');
        $equipos = Equipo::with('marca')->get()->mapWithKeys(function($e){
            $label = ($e->marca? $e->marca->nombre_marca.' ' : '') . ($e->modelo ?? '') . ' ['.$e->tipo_equipo.']';
            return [$e->id_equipo => trim($label)];
        });
        return view('servicio.edit', compact('servicio','clientes','tecnicos','equipos'));
    }

    public function update(Request $request, Servicio $servicio)
    {
        $data = $request->validate([
            'id_cliente' => 'required|exists:clientes,id_cliente',
            'id_equipo' => 'required|exists:equipo,id_equipo',
            'id_tecnico' => 'nullable|exists:tecnico,id_tecnico',
            'fecha_recepcion' => 'required|date',
            'problema_reportado' => 'nullable|string',
            'diagnostico' => 'nullable|string',
            'solucion' => 'nullable|string',
            'estado' => 'required|in:recibido,reparando,finalizado,entregado',
            'fecha_entrega' => 'nullable|date',
        ]);
        $servicio->update($data);
        return redirect()->route('servicio.index')->with('success', 'Servicio actualizado correctamente');
    }

    public function destroy(Servicio $servicio)
    {
        $servicio->delete();
        return redirect()->route('servicio.index')->with('success', 'Servicio eliminado');
    }
}
