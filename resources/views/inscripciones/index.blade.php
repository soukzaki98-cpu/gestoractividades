@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Listado de Inscripciones</h1>

        @if($inscripciones->isEmpty())
            <p>No hay inscripciones registradas.</p>
        @else
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Actividad</th>
                        <th>Alumno</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inscripciones as $inscripcion)
                        <tr>
                            <td>{{ $inscripcion->id }}</td>
                            <td>{{ $inscripcion->actividad_id }}</td>
                            <td>{{ $inscripcion->alumno_id }}</td>
                            <td>{{ $inscripcion->estado }}</td>
                            <td>{{ $inscripcion->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection