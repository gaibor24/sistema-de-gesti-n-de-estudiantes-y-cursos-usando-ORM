@extends('layouts.app')

@section('title', 'Cursos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Listado de Cursos</h2>
    <a href="{{ route('cursos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo Curso
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Nivel</th>
                        <th>Duración</th>
                        <th>Estado</th>
                        <th>Estudiantes</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cursos as $curso)
                    <tr>
                        <td>{{ $curso->id }}</td>
                        <td>{{ $curso->nombre }}</td>
                        <td>{{ ucfirst($curso->nivel) }}</td>
                        <td>{{ $curso->duracion_horas }} horas</td>
                        <td>
                            <span class="badge bg-{{ $curso->activo ? 'success' : 'danger' }}">
                                {{ $curso->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $curso->estudiantes->count() }} estudiantes</span>
                        </td>
                        <td>
                            <a href="{{ route('cursos.show', $curso) }}" class="btn btn-sm btn-info" title="Ver">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('cursos.edit', $curso) }}" class="btn btn-sm btn-warning" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('cursos.destroy', $curso) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar" 
                                        onclick="return confirm('¿Estás seguro de eliminar este curso?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            <a href="{{ route('cursos.estudiantes', $curso) }}" class="btn btn-sm btn-success" title="Ver estudiantes">
                                <i class="bi bi-people"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay cursos registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $cursos->links() }}
        </div>
    </div>
</div>
@endsection