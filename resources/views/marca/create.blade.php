@extends('layouts.app')
@section('content')
<h2>Nueva marca</h2>
<form method="POST" action="{{ route('marca.store') }}" class="mt-3">
  @include('marca._form')
</form>
@endsection
