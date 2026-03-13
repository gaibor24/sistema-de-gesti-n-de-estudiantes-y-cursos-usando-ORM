<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Inscripcion extends Pivot
{
    protected $table = 'inscripciones';

    protected $fillable = [
        'estudiante_id',
        'curso_id',
        'fecha_inscripcion',
        'estado'
    ];

    protected $casts = [
        'fecha_inscripcion' => 'datetime'
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }
}