@extends('layouts.app')
@section('content')
<h2>Detalle de técnico</h2>
<div class="card">
  <div class="card-body">
    <p><strong>ID:</strong> {{ $tecnico->id_tecnico }}</p>
    <p><strong>Nombre:</strong> {{ $tecnico->nombre }}</p>
    <p><strong>Apellido:</strong> {{ $tecnico->apellido }}</p>
    <p><strong>Especialidad:</strong> {{ $tecnico->especialidad }}</p>
    <p><strong>Teléfono:</strong> {{ $tecnico->telefono }}</p>
    <p><strong>Email:</strong> {{ $tecnico->email }}</p>
  </div>
</div>
<div class="mt-3">
  <a href="{{ route('tecnico.edit',$tecnico) }}" class="btn btn-warning">Editar</a>
  <a href="{{ route('tecnico.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
