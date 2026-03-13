@extends('layouts.app')

@section('title', 'Cursos del Estudiante')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Cursos de {{ $estudiante->nombre }}</h2>
    <a href="{{ route('estudiantes.show', $estudiante) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver al estudiante
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($cursos->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Nivel</th>
                            <th>Duración</th>
                            <th>Fecha Inscripción</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cursos as $curso)
                        <tr>
                            <td>{{ $curso->nombre }}</td>
                            <td>{{ ucfirst($curso->nivel) }}</td>
                            <td>{{ $curso->duracion_horas }} horas</td>
                            <td>{{ $curso->pivot->fecha_inscripcion->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $curso->pivot->estado == 'activa' ? 'success' : ($curso->pivot->estado == 'completada' ? 'info' : 'danger') }}">
                                    {{ ucfirst($curso->pivot->estado) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('cursos.show', $curso) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Este estudiante no está inscrito en ningún curso.</p>
            <a href="{{ route('inscripciones.create') }}" class="btn btn-primary">
                Inscribir a curso
            </a>
        @endif
    </div>
</div>
@endsection