@extends('layouts.app')
@section('content')
<h2>Nuevo equipo</h2>
<form method="POST" action="{{ route('equipo.store') }}" class="mt-3">
  @include('equipo._form')
</form>
@endsection
