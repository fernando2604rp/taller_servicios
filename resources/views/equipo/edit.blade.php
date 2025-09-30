@extends('layouts.app')
@section('content')
<h2>Editar equipo</h2>
<form method="POST" action="{{ route('equipo.update', $equipo) }}" class="mt-3">
  @method('PUT')
  @include('equipo._form')
</form>
@endsection
