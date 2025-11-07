@extends('layouts.app')

@section('content')
<h1>Crear actividad</h1>
<form action="{{ route('actividades.store') }}" method="POST">
  @csrf
  <div class="mb-3">
    <label>Nombre</label>
    <input name="nombre" class="form-control" value="{{ old('nombre') }}">
    @error('nombre') <div class="text-danger">{{ $message }}</div> @enderror
  </div>
  <div class="mb-3">
    <label>Descripción</label>
    <textarea name="descripcion" class="form-control">{{ old('descripcion') }}</textarea>
    @error('descripcion') <div class="text-danger">{{ $message }}</div> @enderror
  </div>
  <div class="mb-3 row">
    <div class="col">
      <label>Día</label>
      <input name="dia_semana" class="form-control" value="{{ old('dia_semana') }}">
      @error('dia_semana') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="col">
      <label>Horario</label>
      <input name="horario" class="form-control" value="{{ old('horario') }}">
      @error('horario') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
  </div>
  <button class="btn btn-primary">Crear</button>
</form>
@endsection
