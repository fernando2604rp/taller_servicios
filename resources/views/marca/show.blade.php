@extends('layouts.app')
@section('content')
<h2>Detalle de marca</h2>
<div class="card">
  <div class="card-body">
    <p><strong>ID:</strong> {{ $marca->id_marca }}</p>
    <p><strong>Nombre:</strong> {{ $marca->nombre_marca }}</p>
  </div>
</div>
<div class="mt-3">
  <a href="{{ route('marca.edit',$marca) }}" class="btn btn-warning">Editar</a>
  <a href="{{ route('marca.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
