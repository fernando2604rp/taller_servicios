@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Equipos</h2>
  <a href="{{ route('equipo.create') }}" class="btn btn-primary">Nuevo equipo</a>
</div>
<table class="table table-striped table-hover">
  <thead>
    <tr>
      <th>ID</th>
      <th>Tipo</th>
      <th>Modelo</th>
      <th>Marca</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    @forelse($equipos as $e)
      <tr>
        <td>{{ $e->id_equipo }}</td>
        <td>{{ $e->tipo_equipo }}</td>
        <td>{{ $e->modelo }}</td>
        <td>{{ $e->marca->nombre_marca ?? '' }}</td>
        <td class="d-flex gap-1">
          <a class="btn btn-sm btn-info" href="{{ route('equipo.show',$e) }}">Ver</a>
          <a class="btn btn-sm btn-warning" href="{{ route('equipo.edit',$e) }}">Editar</a>
          <form method="POST" action="{{ route('equipo.destroy',$e) }}" onsubmit="return confirm('¿Eliminar equipo?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" type="submit">Eliminar</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="text-center">Sin registros</td></tr>
    @endforelse
  </tbody>
</table>
{{ $equipos->links() }}
@endsection
