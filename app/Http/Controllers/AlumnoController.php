<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno;
use App\Http\Requests\StoreAlumnoRequest;

class AlumnoController extends Controller
{
    
    public function index()
    {
        $alumnos = Alumno::paginate(9);
        return view('alumnos.index', compact('alumnos'));
    }

    
    public function create()
    {
        return view('alumnos.create');
    }

   
    public function store(StoreAlumnoRequest $request)
    {
        Alumno::create($request->all());
        return redirect()->route('alumnos.index')
            ->with('success', 'Alumno creado con éxito!');
    }

  
    public function show(Alumno $alumno)
    {
        return view('alumnos.show', compact('alumno'));
    }

   
    public function edit(Alumno $alumno)
    {
        return view('alumnos.edit', compact('alumno'));
    }

   
    public function update(StoreAlumnoRequest $request, Alumno $alumno)
    {
        $alumno->update($request->all());
        return redirect()->route('alumnos.index')
            ->with('success', 'Alumno actualizado con éxito!');
    }

    
    public function destroy(Alumno $alumno)
    {
        $alumno->delete();
        return redirect()->route('alumnos.index')
            ->with('success', 'Alumno eliminado con éxito!');
    }
}