@extends('layouts.app')
@section('content')
<h2>Detalle de cliente</h2>
<div class="card">
  <div class="card-body">
    <p><strong>ID:</strong> {{ $cliente->id_cliente }}</p>
    <p><strong>Nombre:</strong> {{ $cliente->nombre }}</p>
    <p><strong>Apellido:</strong> {{ $cliente->apellido }}</p>
    <p><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
    <p><strong>Email:</strong> {{ $cliente->email }}</p>
    <p><strong>Dirección:</strong> {{ $cliente->direccion }}</p>
  </div>
</div>
<div class="mt-3">
  <a href="{{ route('clientes.edit',$cliente) }}" class="btn btn-warning">Editar</a>
  <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
