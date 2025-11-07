<?php

namespace App\Models;

use Database\Factories\ActividadFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Actividad extends Model
{
    use HasFactory;
       protected static function newFactory()
    {
        return ActividadFactory::new();
    }

    protected $table = 'actividades';

    protected $fillable = ['nombre','descripcion','dia','horario'];

    public function inscripcion(){
        return $this->hasMany(Inscripcion::class);
    }

    public function alumnos(){
        return $this->belongsToMany(Alumno::class, 'inscripcion');
    }
}