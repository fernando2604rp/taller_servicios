@csrf
@if(isset($servicio))
  @method('PUT')
@endif
<div class="row g-3">
  <div class="col-md-4">
    <label class="form-label">Cliente</label>
    <select name="id_cliente" class="form-select @error('id_cliente') is-invalid @enderror" required>
      <option value="">-- Seleccione --</option>
      @foreach($clientes as $id => $nombre)
        <option value="{{ $id }}" {{ old('id_cliente', $servicio->id_cliente ?? '') == $id ? 'selected' : '' }}>{{ $nombre }}</option>
      @endforeach
    </select>
    @error('id_cliente')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Equipo</label>
    <select name="id_equipo" class="form-select @error('id_equipo') is-invalid @enderror" required>
      <option value="">-- Seleccione --</option>
      @foreach($equipos as $id => $label)
        <option value="{{ $id }}" {{ old('id_equipo', $servicio->id_equipo ?? '') == $id ? 'selected' : '' }}>{{ $label }}</option>
      @endforeach
    </select>
    @error('id_equipo')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Técnico (opcional)</label>
    <select name="id_tecnico" class="form-select @error('id_tecnico') is-invalid @enderror">
      <option value="">-- Sin asignar --</option>
      @foreach($tecnicos as $id => $nombre)
        <option value="{{ $id }}" {{ old('id_tecnico', $servicio->id_tecnico ?? '') == $id ? 'selected' : '' }}>{{ $nombre }}</option>
      @endforeach
    </select>
    @error('id_tecnico')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Fecha de recepción</label>
    <input type="date" name="fecha_recepcion" value="{{ old('fecha_recepcion', isset($servicio) && $servicio->fecha_recepcion ? $servicio->fecha_recepcion->format('Y-m-d') : '') }}" class="form-control @error('fecha_recepcion') is-invalid @enderror" required>
    @error('fecha_recepcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Estado</label>
    <select name="estado" class="form-select @error('estado') is-invalid @enderror" required>
      @php($estados = ['recibido' => 'Recibido','reparando' => 'Reparando','finalizado' => 'Finalizado','entregado' => 'Entregado'])
      @foreach($estados as $val => $text)
        <option value="{{ $val }}" {{ old('estado', $servicio->estado ?? 'recibido') == $val ? 'selected' : '' }}>{{ $text }}</option>
      @endforeach
    </select>
    @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Fecha de entrega (si aplica)</label>
    <input type="date" name="fecha_entrega" value="{{ old('fecha_entrega', isset($servicio) && $servicio->fecha_entrega ? $servicio->fecha_entrega->format('Y-m-d') : '') }}" class="form-control @error('fecha_entrega') is-invalid @enderror">
    @error('fecha_entrega')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12">
    <label class="form-label">Problema reportado</label>
    <textarea name="problema_reportado" rows="3" class="form-control @error('problema_reportado') is-invalid @enderror">{{ old('problema_reportado', $servicio->problema_reportado ?? '') }}</textarea>
    @error('problema_reportado')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12">
    <label class="form-label">Diagnóstico</label>
    <textarea name="diagnostico" rows="3" class="form-control @error('diagnostico') is-invalid @enderror">{{ old('diagnostico', $servicio->diagnostico ?? '') }}</textarea>
    @error('diagnostico')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12">
    <label class="form-label">Solución</label>
    <textarea name="solucion" rows="3" class="form-control @error('solucion') is-invalid @enderror">{{ old('solucion', $servicio->solucion ?? '') }}</textarea>
    @error('solucion')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12 d-flex gap-2 mt-2">
    <button class="btn btn-primary" type="submit">{{ isset($servicio) ? 'Actualizar' : 'Guardar' }}</button>
    <a href="{{ route('servicio.index') }}" class="btn btn-secondary">Cancelar</a>
  </div>
</div>
