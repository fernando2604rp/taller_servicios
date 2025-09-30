@extends('layouts.app')
@section('content')
<h2>Nuevo cliente</h2>
<form method="POST" action="{{ route('clientes.store') }}" class="mt-3">
  @include('clientes._form')
</form>
@endsection
