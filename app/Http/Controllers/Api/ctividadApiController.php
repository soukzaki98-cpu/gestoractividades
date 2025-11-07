<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Actividad;
use App\Http\Controllers\Controller;

class ActividadApiController extends Controller
{

    public function index()
    {
        $actividades = Actividad::select('id','nombre','descripcion','dia','hora_inicio','hora_fin')
                                ->orderBy('dia')
                                ->orderBy('hora_inicio')
                                ->get();

        return response()->json([
            'success' => true,
            'data' => $actividades,
            'message' => 'actividades obtenidas correctamente.',
            'count' => $actividades->count(),
        ], 200);
    }

    
}