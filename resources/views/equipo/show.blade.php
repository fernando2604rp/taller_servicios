@extends('layouts.app')
@section('content')
<h2>Detalle de equipo</h2>
<div class="card">
  <div class="card-body">
    <p><strong>ID:</strong> {{ $equipo->id_equipo }}</p>
    <p><strong>Tipo:</strong> {{ $equipo->tipo_equipo }}</p>
    <p><strong>Modelo:</strong> {{ $equipo->modelo }}</p>
    <p><strong>Marca:</strong> {{ $equipo->marca->nombre_marca ?? '' }}</p>
  </div>
</div>
<div class="mt-3">
  <a href="{{ route('equipo.edit',$equipo) }}" class="btn btn-warning">Editar</a>
  <a href="{{ route('equipo.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
