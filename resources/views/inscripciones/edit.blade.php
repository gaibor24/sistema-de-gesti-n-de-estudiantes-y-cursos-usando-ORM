@extends('layouts.app')

@section('title', 'Editar Inscripción')

@section('content')
<div class="mb-4">
    <h2>Editar Inscripción</h2>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('inscripciones.update', $inscripcione) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="estudiante_id" class="form-label">Estudiante *</label>
                <select class="form-select @error('estudiante_id') is-invalid @enderror" 
                        id="estudiante_id" name="estudiante_id" required>
                    <option value="">Seleccione un estudiante</option>
                    @foreach($estudiantes as $estudiante)
                        <option value="{{ $estudiante->id }}" {{ old('estudiante_id', $inscripcione->estudiante_id) == $estudiante->id ? 'selected' : '' }}>
                            {{ $estudiante->nombre }} - {{ $estudiante->email }}
                        </option>
                    @endforeach
                </select>
                @error('estudiante_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="curso_id" class="form-label">Curso *</label>
                <select class="form-select @error('curso_id') is-invalid @enderror" 
                        id="curso_id" name="curso_id" required>
                    <option value="">Seleccione un curso</option>
                    @foreach($cursos as $curso)
                        <option value="{{ $curso->id }}" {{ old('curso_id', $inscripcione->curso_id) == $curso->id ? 'selected' : '' }}>
                            {{ $curso->nombre }} ({{ ucfirst($curso->nivel) }}) - {{ $curso->duracion_horas }} horas
                        </option>
                    @endforeach
                </select>
                @error('curso_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="fecha_inscripcion" class="form-label">Fecha de Inscripción *</label>
                <input type="datetime-local" class="form-control @error('fecha_inscripcion') is-invalid @enderror" 
                       id="fecha_inscripcion" name="fecha_inscripcion" 
                       value="{{ old('fecha_inscripcion', $inscripcione->fecha_inscripcion->format('Y-m-d\TH:i')) }}" required>
                @error('fecha_inscripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="estado" class="form-label">Estado *</label>
                <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                    <option value="activa" {{ old('estado', $inscripcione->estado) == 'activa' ? 'selected' : '' }}>Activa</option>
                    <option value="completada" {{ old('estado', $inscripcione->estado) == 'completada' ? 'selected' : '' }}>Completada</option>
                    <option value="cancelada" {{ old('estado', $inscripcione->estado) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                </select>
                @error('estado')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-flex justify-content-end">
                <a href="{{ route('inscripciones.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>
@endsection