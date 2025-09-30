@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center">
  <h2>Editar servicio #{{ $servicio->id_servicio }}</h2>
  <a href="{{ route('servicio.index') }}" class="btn btn-outline-secondary">Volver</a>
</div>
<hr>
<form method="POST" action="{{ route('servicio.update', $servicio) }}">
  @include('servicio._form')
</form>
@endsection
