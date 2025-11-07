<?php

use App\Http\Controllers\ActividadController;
use Illuminate\Routing\Route;

Route::get('actividades/{actividad}/export-pdf', [ActividadController::class,'exportAlumnosPorActividad'])->name('actividades.exportPdf');
