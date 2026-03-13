<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;

    protected $table = 'estudiantes';

    protected $fillable = [
        'nombre',
        'email',
        'fecha_nacimiento',
        'direccion',
        'telefono'
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date'
    ];

    public function cursos()
    {
        return $this->belongsToMany(Curso::class, 'inscripciones', 'estudiante_id', 'curso_id')
                    ->using(Inscripcion::class)
                    ->withPivot('fecha_inscripcion', 'estado')
                    ->withTimestamps();
    }
}