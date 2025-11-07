<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $fillable = ['nombre','curso','edad'];
    
    public function inscripcion(){
        return $this->hasMany(Inscripcion::class);
    }
    
    public function actividades(){
        return $this->belongsToMany(Alumno::class, 'inscripcion');
    }
}