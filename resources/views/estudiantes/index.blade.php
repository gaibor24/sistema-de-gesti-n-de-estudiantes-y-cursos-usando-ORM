@extends('layouts.app')

@section('title', 'Estudiantes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Listado de Estudiantes</h2>
    <a href="{{ route('estudiantes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo Estudiante
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-body">
        @if($estudiantes->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Cursos</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($estudiantes as $estudiante)
                        <tr>
                            <td>{{ $estudiante->id }}</td>
                            <td>{{ $estudiante->nombre }}</td>
                            <td>{{ $estudiante->email }}</td>
                            <td>{{ $estudiante->telefono ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-info">{{ $estudiante->cursos->count() }} cursos</span>
                            </td>
                            <td>
                                <a href="{{ route('estudiantes.show', $estudiante) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('estudiantes.edit', $estudiante) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('estudiantes.destroy', $estudiante) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este estudiante?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                <a href="{{ route('estudiantes.cursos', $estudiante) }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-book"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $estudiantes->links() }}
            </div>
        @else
            <p class="text-center">No hay estudiantes registrados.</p>
            <div class="text-center">
                <a href="{{ route('estudiantes.create') }}" class="btn btn-primary">
                    Crear primer estudiante
                </a>
            </div>
        @endif
    </div>
</div>
@endsection