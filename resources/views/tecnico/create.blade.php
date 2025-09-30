@extends('layouts.app')
@section('content')
<h2>Nuevo técnico</h2>
<form method="POST" action="{{ route('tecnico.store') }}" class="mt-3">
  @include('tecnico._form')
</form>
@endsection
