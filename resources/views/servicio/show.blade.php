@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center">
  <h2>Detalle de servicio #{{ $servicio->id_servicio }}</h2>
  <div class="d-flex gap-2">
    <a href="{{ route('servicio.edit', $servicio) }}" class="btn btn-primary">Editar</a>
    <a href="{{ route('servicio.index') }}" class="btn btn-outline-secondary">Volver</a>
  </div>
</div>
<hr>
<div class="row g-3">
  <div class="col-md-6">
    <div class="card"><div class="card-body">
      <h5 class="card-title">Información general</h5>
      <p><strong>Cliente:</strong> {{ $servicio->cliente? $servicio->cliente->apellido.', '.$servicio->cliente->nombre : '-' }}</p>
      <p><strong>Equipo:</strong>
        @if($servicio->equipo)
          {{ $servicio->equipo->marca? $servicio->equipo->marca->nombre_marca.' ' : '' }}{{ $servicio->equipo->modelo }} [{{ $servicio->equipo->tipo_equipo }}]
        @else
          -
        @endif
      </p>
      <p><strong>Técnico:</strong> {{ $servicio->tecnico? $servicio->tecnico->apellido.', '.$servicio->tecnico->nombre : 'Sin asignar' }}</p>
      <p><strong>Fecha recepción:</strong> {{ optional($servicio->fecha_recepcion)->format('Y-m-d') }}</p>
      <p><strong>Estado:</strong> <span class="badge text-bg-{{ ['recibido'=>'secondary','reparando'=>'warning','finalizado'=>'info','entregado'=>'success'][$servicio->estado] ?? 'secondary' }}">{{ ucfirst($servicio->estado) }}</span></p>
      <p><strong>Fecha entrega:</strong> {{ optional($servicio->fecha_entrega)->format('Y-m-d') ?: '-' }}</p>
    </div></div>
  </div>
  <div class="col-md-6">
    <div class="card"><div class="card-body">
      <h5 class="card-title">Detalles técnicos</h5>
      <p><strong>Problema reportado:</strong><br>{{ $servicio->problema_reportado ?: '-' }}</p>
      <p><strong>Diagnóstico:</strong><br>{{ $servicio->diagnostico ?: '-' }}</p>
      <p><strong>Solución:</strong><br>{{ $servicio->solucion ?: '-' }}</p>
    </div></div>
  </div>
</div>
@endsection
