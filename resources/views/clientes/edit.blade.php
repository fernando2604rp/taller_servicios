@extends('layouts.app')
@section('content')
<h2>Editar cliente</h2>
<form method="POST" action="{{ route('clientes.update', $cliente) }}" class="mt-3">
  @method('PUT')
  @include('clientes._form')
</form>
@endsection
