@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Detalles del Alumno</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $alumno->nombre }}</h5>
            <p><strong>Correo:</strong> {{ $alumno->correo ?? 'No especificado' }}</p>
            <p><strong>Creado:</strong> {{ $alumno->created_at->format('d/m/Y') }}</p>
        </div>
    </div>

    <a href="{{ route('alumnos.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>
@endsection
