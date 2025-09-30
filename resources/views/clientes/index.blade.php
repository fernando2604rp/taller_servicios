@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Clientes</h2>
  <a href="{{ route('clientes.create') }}" class="btn btn-primary">Nuevo cliente</a>
</div>
<table class="table table-striped table-hover">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Apellido</th>
      <th>Teléfono</th>
      <th>Email</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    @forelse($clientes as $c)
      <tr>
        <td>{{ $c->id_cliente }}</td>
        <td>{{ $c->nombre }}</td>
        <td>{{ $c->apellido }}</td>
        <td>{{ $c->telefono }}</td>
        <td>{{ $c->email }}</td>
        <td class="d-flex gap-1">
          <a class="btn btn-sm btn-info" href="{{ route('clientes.show',$c) }}">Ver</a>
          <a class="btn btn-sm btn-warning" href="{{ route('clientes.edit',$c) }}">Editar</a>
          <form method="POST" action="{{ route('clientes.destroy',$c) }}" onsubmit="return confirm('¿Eliminar cliente?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" type="submit">Eliminar</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center">Sin registros</td></tr>
    @endforelse
  </tbody>
</table>
{{ $clientes->links() }}
@endsection
