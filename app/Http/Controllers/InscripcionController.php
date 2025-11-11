<?php

namespace App\Http\Controllers;

use App\Http\Requests\InscripcionRequest;
use Illuminate\Http\Request;
use App\Models\Inscripcion;
use App\Models\Actividad;
use App\Models\Alumno;

class InscripcionController extends Controller
{
    
    public function index()
    {
        $inscripciones = Inscripcion::with('alumno','actividad')->paginate(12);
        return view('inscripciones.index', compact('inscripciones'));
    }

   
    public function create()
    {
        $alumnos = Alumno::all();
        $actividades = Actividad::all();
        return view('inscripciones.create', compact('alumnos','actividades'));
    }


    public function store(InscripcionRequest $request)
    {
        $existe = Inscripcion::where('alumno_id', $request->alumno_id)
                            ->where('actividad_id', $request->actividad_id)
                            ->exist();
        if($existe){
            return back()->withErrors(['error' => 'El alumno ya está inscrito.']);
        }

        Inscripcion::create($request->all());
        return redirect()->route('inscripciones.index')
                        ->with('success', 'Inscripción creada con éxito!');
    }

   
    public function show(Inscripcion $inscripcion)
    {
        return view('inscripciones.show', compact('inscripcion'));
    }


    public function edit(Inscripcion $inscripcion)
    {
        $alumnos = Alumno::all();
        $actividades = Actividad::all();
        return view('inscripciones.edit', compact('alumnos', 'actividades'));
    }


    public function update(InscripcionRequest $request,Inscripcion $inscripcion)
    {
        $existe = Inscripcion::where('alumno_id', $request->alumno_id)
                            ->where('actividad_id', $request->actividad_id)
                            ->where('id', '!=', $inscripcion->id)
                            ->exist();
        if($existe){
            return back()->withErrors(['error' => 'Ya existe una inscripción para este alumno en esta actividad.']);
        }

        $inscripcion->update($request->all());
        return redirect()->route('inscripciones.index')
                        ->with('success', 'La actualización de la inscripción se ha realizado con éxito');
    }


    public function destroy(Inscripcion $inscripcion)
    {
        $inscripcion->delete();
        return redirect()->route('inscripciones.index')
                        ->with('success','Inscripción eliminada con éxito!');
    }
}