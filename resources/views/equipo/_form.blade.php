@csrf
<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Tipo de equipo</label>
    <select name="tipo_equipo" class="form-select @error('tipo_equipo') is-invalid @enderror">
      @php($tipos = ['laptop'=>'Laptop','smarphone'=>'Smartphone','pc'=>'PC','impresora'=>'Impresora','otro'=>'Otro'])
      <option value="">-- Seleccione --</option>
      @foreach($tipos as $val=>$text)
        <option value="{{ $val }}" @selected(old('tipo_equipo', $equipo->tipo_equipo ?? '')==$val)>{{ $text }}</option>
      @endforeach
    </select>
    @error('tipo_equipo')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label">Modelo</label>
    <input type="text" name="modelo" value="{{ old('modelo', $equipo->modelo ?? '') }}" class="form-control @error('modelo') is-invalid @enderror">
    @error('modelo')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label">Marca</label>
    <select name="id_marca" class="form-select @error('id_marca') is-invalid @enderror">
      <option value="">-- Sin marca --</option>
      @foreach($marcas as $id=>$nombre)
        <option value="{{ $id }}" @selected(old('id_marca', $equipo->id_marca ?? '')==$id)>{{ $nombre }}</option>
      @endforeach
    </select>
    @error('id_marca')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>
<div class="mt-3">
  <button class="btn btn-success" type="submit">Guardar</button>
  <a href="{{ route('equipo.index') }}" class="btn btn-secondary">Cancelar</a>
</div>
