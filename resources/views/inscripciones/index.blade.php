@extends('layouts.app')

@section('title', 'Inscripciones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Listado de Inscripciones</h2>
    <a href="{{ route('inscripciones.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nueva Inscripción
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Estudiante</th>
                        <th>Curso</th>
                        <th>Fecha Inscripción</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inscripciones as $inscripcion)
                    <tr>
                        <td>{{ $inscripcion->id }}</td>
                        <td>
                            <a href="{{ route('estudiantes.show', $inscripcion->estudiante) }}">
                                {{ $inscripcion->estudiante->nombre }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('cursos.show', $inscripcion->curso) }}">
                                {{ $inscripcion->curso->nombre }}
                            </a>
                        </td>
                        <td>{{ $inscripcion->fecha_inscripcion->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge bg-{{ $inscripcion->estado == 'activa' ? 'success' : ($inscripcion->estado == 'completada' ? 'info' : 'danger') }}">
                                {{ ucfirst($inscripcion->estado) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('inscripciones.edit', $inscripcion) }}" class="btn btn-sm btn-warning" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('inscripciones.destroy', $inscripcion) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar" 
                                        onclick="return confirm('¿Estás seguro de eliminar esta inscripción?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No hay inscripciones registradas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $inscripciones->links() }}
        </div>
    </div>
</div>
@endsection