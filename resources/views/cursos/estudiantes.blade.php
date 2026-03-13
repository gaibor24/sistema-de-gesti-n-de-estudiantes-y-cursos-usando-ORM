@extends('layouts.app')

@section('title', 'Estudiantes del Curso')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Estudiantes de: {{ $curso->nombre }}</h2>
    <a href="{{ route('cursos.show', $curso) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver al curso
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($estudiantes->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th>Email</th>
                            <th>Fecha Inscripción</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($estudiantes as $estudiante)
                        <tr>
                            <td>{{ $estudiante->nombre }}</td>
                            <td>{{ $estudiante->email }}</td>
                            <td>{{ $estudiante->pivot->fecha_inscripcion->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $estudiante->pivot->estado == 'activa' ? 'success' : ($estudiante->pivot->estado == 'completada' ? 'info' : 'danger') }}">
                                    {{ ucfirst($estudiante->pivot->estado) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('estudiantes.show', $estudiante) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Este curso no tiene estudiantes inscritos.</p>
            <a href="{{ route('inscripciones.create') }}" class="btn btn-primary">
                Inscribir estudiante
            </a>
        @endif
    </div>
</div>
@endsection