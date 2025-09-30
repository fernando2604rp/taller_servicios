@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center">
  <h2>Nuevo servicio</h2>
  <a href="{{ route('servicio.index') }}" class="btn btn-outline-secondary">Volver</a>
</div>
<hr>
<form method="POST" action="{{ route('servicio.store') }}">
  @include('servicio._form')
</form>
@endsection
