@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="p-4 bg-light border rounded-3">
      <h1 class="display-6">Taller de reparaciones</h1>
      <p class="lead">Sistema CRUD para gestionar clientes, técnicos, marcas, equipos y servicios.</p>
      <hr>
      <div class="row g-3">
        <div class="col-sm-6 col-md-4 col-lg-3"><a class="btn btn-primary w-100" href="{{ route('clientes.index') }}">Clientes</a></div>
        <div class="col-sm-6 col-md-4 col-lg-3"><a class="btn btn-primary w-100" href="{{ route('tecnico.index') }}">Técnicos</a></div>
        <div class="col-sm-6 col-md-4 col-lg-3"><a class="btn btn-primary w-100" href="{{ route('marca.index') }}">Marcas</a></div>
        <div class="col-sm-6 col-md-4 col-lg-3"><a class="btn btn-primary w-100" href="{{ route('equipo.index') }}">Equipos</a></div>
        <div class="col-sm-6 col-md-4 col-lg-3"><a class="btn btn-primary w-100" href="{{ route('servicio.index') }}">Servicios</a></div>
      </div>
    </div>
  </div>
</div>
@endsection
