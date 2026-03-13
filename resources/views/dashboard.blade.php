@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dashboard</h2>
</div>

<!-- Cards de resumen -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Estudiantes</h6>
                        <h2 class="mb-0">{{ $totalEstudiantes }}</h2>
                    </div>
                    <i class="bi bi-people-fill" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Cursos</h6>
                        <h2 class="mb-0">{{ $totalCursos }}</h2>
                    </div>
                    <i class="bi bi-book-fill" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Inscripciones Activas</h6>
                        <h2 class="mb-0">{{ $inscripcionesActivas }}</h2>
                    </div>
                    <i class="bi bi-pencil-fill" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Inscripciones</h6>
                        <h2 class="mb-0">{{ $totalInscripciones }}</h2>
                    </div>
                    <i class="bi bi-journal-bookmark-fill" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estadísticas por nivel -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Distribución por Nivel de Cursos</h5>
            </div>
            <div class="card-body">
                @forelse($estadisticasNiveles as $estadistica)
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <span>{{ ucfirst($estadistica->nivel) }}</span>
                        <span>{{ $estadistica->total }} cursos</span>
                    </div>
                    <div class="progress">
                        @php
                            $porcentaje = $totalCursos > 0 ? ($estadistica->total / $totalCursos) * 100 : 0;
                        @endphp
                        <div class="progress-bar bg-{{ $estadistica->nivel == 'principiante' ? 'success' : ($estadistica->nivel == 'intermedio' ? 'warning' : 'danger') }}" 
                             role="progressbar" 
                             style="width: {{ $porcentaje }}%"
                             aria-valuenow="{{ $porcentaje }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            {{ number_format($porcentaje, 1) }}%
                        </div>
                    </div>
                </div>
                @empty
                    <p class="text-muted">No hay cursos registrados</p>
                @endforelse
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Cursos Populares</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @forelse($cursosPopulares as $curso)
                        <a href="{{ route('cursos.show', $curso) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $curso->nombre }}</h6>
                                <span class="badge bg-primary">{{ $curso->estudiantes_count }} estudiantes</span>
                            </div>
                            <small>{{ $curso->descripcion ?? 'Sin descripción' }}</small>
                        </a>
                    @empty
                        <p class="text-muted">No hay cursos disponibles</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tablas recientes -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Estudiantes Recientes</h5>
                <a href="{{ route('estudiantes.index') }}" class="btn btn-sm btn-primary">Ver todos</a>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @forelse($estudiantesRecientes as $estudiante)
                        <a href="{{ route('estudiantes.show', $estudiante) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $estudiante->nombre }}</h6>
                                <small>{{ $estudiante->created_at->diffForHumans() }}</small>
                            </div>
                            <small>{{ $estudiante->email }}</small>
                        </a>
                    @empty
                        <p class="text-muted">No hay estudiantes recientes</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Inscripciones Recientes</h5>
                <a href="{{ route('inscripciones.index') }}" class="btn btn-sm btn-primary">Ver todas</a>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @forelse($inscripcionesRecientes as $inscripcion)
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $inscripcion->estudiante->nombre ?? 'N/A' }}</h6>
                                <small>{{ $inscripcion->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1">Curso: {{ $inscripcion->curso->nombre ?? 'N/A' }}</p>
                            <small>Estado: 
                                <span class="badge bg-{{ $inscripcion->estado == 'activa' ? 'success' : ($inscripcion->estado == 'completada' ? 'info' : 'danger') }}">
                                    {{ ucfirst($inscripcion->estado ?? 'desconocido') }}
                                </span>
                            </small>
                        </div>
                    @empty
                        <p class="text-muted">No hay inscripciones recientes</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection