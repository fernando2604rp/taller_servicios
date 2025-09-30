@extends('layouts.app')
@section('content')
<h2>Editar técnico</h2>
<form method="POST" action="{{ route('tecnico.update', $tecnico) }}" class="mt-3">
  @method('PUT')
  @include('tecnico._form')
</form>
@endsection
