
@extends('layouts.app')

@section(  'content')
    <div class="container">
        <h1>Listado de Alumnos</h1>

        @foreach($alumnos as $alumno)
            <p>{{ $alumno->nombre }}</p>
        @endforeach

        {{ $alumnos->links() }}
    </div>
@endsection
