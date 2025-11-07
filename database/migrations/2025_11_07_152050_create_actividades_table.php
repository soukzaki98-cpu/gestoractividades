<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id(); // Esto crea un unsignedBigInteger como PRIMARY KEY
        $table->string('nombre');
        $table->string('dia');
        $table->time('hora_inicio')->nullable();
        $table->time('hora_fin')->nullable();
        $table->text('descripcion')->nullable();
        $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};
