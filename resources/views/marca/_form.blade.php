@csrf
<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nombre de la marca</label>
    <input type="text" name="nombre_marca" value="{{ old('nombre_marca', $marca->nombre_marca ?? '') }}" class="form-control @error('nombre_marca') is-invalid @enderror" required>
    @error('nombre_marca')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>
<div class="mt-3">
  <button class="btn btn-success" type="submit">Guardar</button>
  <a href="{{ route('marca.index') }}" class="btn btn-secondary">Cancelar</a>
</div>
