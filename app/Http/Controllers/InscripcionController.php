<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscripcion;
use App\Models\Actividad;
use App\Models\Alumno;
use App\Http\Requests\InscripcionRequest;
use App\Http\Requests\StoreInscripcionRequest;

class InscripcionController extends Controller
{
    
    public function index()
    {
        $inscripcion = Inscripcion::with('alumno','actividad')->paginate(12);
        return view('inscripcion.index', compact('inscripcion'));
    }

   
    public function create()
    {
        $alumnos = Alumno::all();
        $actividades = Actividad::all();
        return view('inscripcion.create', compact('alumnos','actividades'));
    }


    public function store(StoreInscripcionRequest $request)
    {
        $existe = Inscripcion::where('alumno_id', $request->alumno_id)
                            ->where('actividad_id', $request->actividad_id)
                            ->exist();
        if($existe){
            return back()->withErrors(['error' => 'El alumno ya está inscrito.']);
        }

        Inscripcion::create($request->all());
        return redirect()->route('inscripcion.index')
                        ->with('success', 'Inscripción creada con éxito!');
    }

   
    public function show(Inscripcion $inscripcion)
    {
        return view('inscripcion.show', compact('inscripcion'));
    }


    public function edit(Inscripcion $inscripcion)
    {
        $alumnos = Alumno::all();
        $actividades = Actividad::all();
        return view('inscripcion.edit', compact('alumnos', 'actividades'));
    }


    public function update(StoreInscripcionRequest $request,Inscripcion $inscripcion)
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