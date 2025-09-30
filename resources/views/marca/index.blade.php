@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Marcas</h2>
  <a href="{{ route('marca.create') }}" class="btn btn-primary">Nueva marca</a>
</div>
<table class="table table-striped table-hover">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    @forelse($marcas as $m)
      <tr>
        <td>{{ $m->id_marca }}</td>
        <td>{{ $m->nombre_marca }}</td>
        <td class="d-flex gap-1">
          <a class="btn btn-sm btn-info" href="{{ route('marca.show',$m) }}">Ver</a>
          <a class="btn btn-sm btn-warning" href="{{ route('marca.edit',$m) }}">Editar</a>
          <form method="POST" action="{{ route('marca.destroy',$m) }}" onsubmit="return confirm('¿Eliminar marca?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" type="submit">Eliminar</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="3" class="text-center">Sin registros</td></tr>
    @endforelse
  </tbody>
</table>
{{ $marcas->links() }}
@endsection
