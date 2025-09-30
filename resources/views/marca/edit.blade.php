@extends('layouts.app')
@section('content')
<h2>Editar marca</h2>
<form method="POST" action="{{ route('marca.update', $marca) }}" class="mt-3">
  @method('PUT')
  @include('marca._form')
</form>
@endsection
