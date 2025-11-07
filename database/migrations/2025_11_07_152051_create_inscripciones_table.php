<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
      
        Schema::create('inscripcions', function (Blueprint $table) {
    $table->id();

    // Asegúrate de que 'actividades' y 'alumnos' usen 'id' como unsignedBigInteger
    $table->unsignedBigInteger('actividad_id');
    $table->unsignedBigInteger('alumno_id');

    $table->string('estado')->default('pendiente'); // ej. 'pendiente', 'aceptada', 'cancelada'

    $table->unique(['alumno_id', 'actividad_id']);

    $table->timestamps();

    // Claves foráneas
    $table->foreign('actividad_id')
          ->references('id')
          ->on('actividades')
          ->onDelete('cascade');

    $table->foreign('alumno_id')
          ->references('id')
          ->on('alumnos')
          ->onDelete('cascade');
          
});
          
     
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripcion');
    }
};