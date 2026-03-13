@extends('layouts.app')

@section('title', 'Detalles del Curso')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detalles del Curso</h2>
    <div>
        <a href="{{ route('cursos.edit', $curso) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('cursos.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Información del Curso</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">Nombre:</th>
                        <td>{{ $curso->nombre }}</td>
                    </tr>
                    <tr>
                        <th>Descripción:</th>
                        <td>{{ $curso->descripcion ?? 'Sin descripción' }}</td>
                    </tr>
                    <tr>
                        <th>Duración:</th>
                        <td>{{ $curso->duracion_horas }} horas</td>
                    </tr>
                    <tr>
                        <th>Nivel:</th>
                        <td>{{ ucfirst($curso->nivel) }}</td>
                    </tr>
                    <tr>
                        <th>Estado:</th>
                        <td>
                            <span class="badge bg-{{ $curso->activo ? 'success' : 'danger' }}">
                                {{ $curso->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Creado:</th>
                        <td>{{ $curso->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Estudiantes Inscritos</h5>
                <span class="badge bg-primary">{{ $curso->estudiantes->count() }} estudiantes</span>
            </div>
            <div class="card-body">
                @if($curso->estudiantes->count() > 0)
                    <div class="list-group">
                        @foreach($curso->estudiantes as $estudiante)
                            <a href="{{ route('estudiantes.show', $estudiante) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $estudiante->nombre }}</h6>
                                    <small class="text-muted">{{ $estudiante->pivot->estado }}</small>
                                </div>
                                <small>Inscrito: {{ $estudiante->pivot->fecha_inscripcion->format('d/m/Y') }}</small>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No hay estudiantes inscritos en este curso</p>
                    <a href="{{ route('inscripciones.create') }}" class="btn btn-primary btn-sm">
                        Inscribir estudiante
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection