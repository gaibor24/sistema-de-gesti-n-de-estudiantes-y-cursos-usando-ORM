<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;

    protected $table = 'cursos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'duracion_horas',
        'nivel',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    public function estudiantes()
    {
        return $this->belongsToMany(Estudiante::class, 'inscripciones', 'curso_id', 'estudiante_id')
                    ->using(Inscripcion::class)
                    ->withPivot('fecha_inscripcion', 'estado')
                    ->withTimestamps();
    }
}