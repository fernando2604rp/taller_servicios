@csrf
<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre ?? '') }}" class="form-control @error('nombre') is-invalid @enderror" required>
    @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label">Apellido</label>
    <input type="text" name="apellido" value="{{ old('apellido', $cliente->apellido ?? '') }}" class="form-control @error('apellido') is-invalid @enderror" required>
    @error('apellido')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label">Teléfono</label>
    <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono ?? '') }}" class="form-control @error('telefono') is-invalid @enderror">
    @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" value="{{ old('email', $cliente->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-12">
    <label class="form-label">Dirección</label>
    <input type="text" name="direccion" value="{{ old('direccion', $cliente->direccion ?? '') }}" class="form-control @error('direccion') is-invalid @enderror">
    @error('direccion')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>
<div class="mt-3">
  <button class="btn btn-success" type="submit">Guardar</button>
  <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
</div>
