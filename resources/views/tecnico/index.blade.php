@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Técnicos</h2>
  <a href="{{ route('tecnico.create') }}" class="btn btn-primary">Nuevo técnico</a>
</div>
<table class="table table-striped table-hover">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Apellido</th>
      <th>Especialidad</th>
      <th>Teléfono</th>
      <th>Email</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    @forelse($tecnicos as $t)
      <tr>
        <td>{{ $t->id_tecnico }}</td>
        <td>{{ $t->nombre }}</td>
        <td>{{ $t->apellido }}</td>
        <td>{{ $t->especialidad }}</td>
        <td>{{ $t->telefono }}</td>
        <td>{{ $t->email }}</td>
        <td class="d-flex gap-1">
          <a class="btn btn-sm btn-info" href="{{ route('tecnico.show',$t) }}">Ver</a>
          <a class="btn btn-sm btn-warning" href="{{ route('tecnico.edit',$t) }}">Editar</a>
          <form method="POST" action="{{ route('tecnico.destroy',$t) }}" onsubmit="return confirm('¿Eliminar técnico?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" type="submit">Eliminar</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center">Sin registros</td></tr>
    @endforelse
  </tbody>
</table>
{{ $tecnicos->links() }}
@endsection
