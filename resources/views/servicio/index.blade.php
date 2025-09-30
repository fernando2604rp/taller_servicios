@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center">
  <h2>Servicios</h2>
  <a href="{{ route('servicio.create') }}" class="btn btn-primary">Nuevo servicio</a>
</div>
<hr>
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="table-responsive">
<table class="table table-striped align-middle">
  <thead>
    <tr>
      <th>#</th>
      <th>Cliente</th>
      <th>Equipo</th>
      <th>Técnico</th>
      <th>Fecha recepción</th>
      <th>Estado</th>
      <th>Fecha entrega</th>
      <th class="text-end">Acciones</th>
    </tr>
  </thead>
  <tbody>
    @forelse($servicios as $s)
      <tr>
        <td>{{ $s->id_servicio }}</td>
        <td>{{ $s->cliente? ($s->cliente->apellido.', '.$s->cliente->nombre) : '-' }}</td>
        <td>
          @if($s->equipo)
            {{ $s->equipo->marca? $s->equipo->marca->nombre_marca.' ' : '' }}{{ $s->equipo->modelo }} [{{ $s->equipo->tipo_equipo }}]
          @else - @endif
        </td>
        <td>{{ $s->tecnico? ($s->tecnico->apellido.', '.$s->tecnico->nombre) : 'Sin asignar' }}</td>
        <td>{{ optional($s->fecha_recepcion)->format('Y-m-d') }}</td>
        <td>
          <span class="badge text-bg-{{ ['recibido'=>'secondary','reparando'=>'warning','finalizado'=>'info','entregado'=>'success'][$s->estado] ?? 'secondary' }}">{{ ucfirst($s->estado) }}</span>
        </td>
        <td>{{ optional($s->fecha_entrega)->format('Y-m-d') }}</td>
        <td class="text-end">
          <a href="{{ route('servicio.show', $s) }}" class="btn btn-sm btn-outline-info">Ver</a>
          <a href="{{ route('servicio.edit', $s) }}" class="btn btn-sm btn-outline-primary">Editar</a>
          <form action="{{ route('servicio.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este servicio?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="8" class="text-center">No hay servicios cargados.</td></tr>
    @endforelse
  </tbody>
</table>
</div>

<div>
  {{ $servicios->links() }}
</div>
@endsection
