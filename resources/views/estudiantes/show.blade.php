@extends('layouts.app')

@section('title', 'Detalles del Estudiante')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detalles del Estudiante</h2>
    <div>
        <a href="{{ route('estudiantes.edit', $estudiante) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Información Personal</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">Nombre:</th>
                        <td>{{ $estudiante->nombre }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $estudiante->email }}</td>
                    </tr>
                    <tr>
                        <th>Fecha Nacimiento:</th>
                        <td>{{ $estudiante->fecha_nacimiento->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Teléfono:</th>
                        <td>{{ $estudiante->telefono ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Dirección:</th>
                        <td>{{ $estudiante->direccion ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Registrado:</th>
                        <td>{{ $estudiante->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Cursos Inscritos</h5>
                <span class="badge bg-primary">{{ $estudiante->cursos->count() }} cursos</span>
            </div>
            <div class="card-body">
                @if($estudiante->cursos->count() > 0)
                    <div class="list-group">
                        @foreach($estudiante->cursos as $curso)
                            <a href="{{ route('cursos.show', $curso) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $curso->nombre }}</h6>
                                    <small class="text-muted">{{ $curso->pivot->estado }}</small>
                                </div>
                                <small>Inscrito: {{ $curso->pivot->fecha_inscripcion->format('d/m/Y') }}</small>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No está inscrito en ningún curso</p>
                    <a href="{{ route('inscripciones.create') }}" class="btn btn-primary btn-sm">
                        Inscribir a curso
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection