@extends('layouts.app')

@section('title', 'Crear Curso')

@section('content')
<div class="mb-4">
    <h2>Crear Nuevo Curso</h2>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('cursos.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre *</label>
                <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                       id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                          id="descripcion" name="descripcion" rows="3">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="duracion_horas" class="form-label">Duración (horas) *</label>
                <input type="number" class="form-control @error('duracion_horas') is-invalid @enderror" 
                       id="duracion_horas" name="duracion_horas" value="{{ old('duracion_horas') }}" min="1" required>
                @error('duracion_horas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="nivel" class="form-label">Nivel *</label>
                <select class="form-select @error('nivel') is-invalid @enderror" id="nivel" name="nivel" required>
                    <option value="">Seleccione un nivel</option>
                    <option value="principiante" {{ old('nivel') == 'principiante' ? 'selected' : '' }}>Principiante</option>
                    <option value="intermedio" {{ old('nivel') == 'intermedio' ? 'selected' : '' }}>Intermedio</option>
                    <option value="avanzado" {{ old('nivel') == 'avanzado' ? 'selected' : '' }}>Avanzado</option>
                </select>
                @error('nivel')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" {{ old('activo', true) ? 'checked' : '' }}>
                <label class="form-check-label" for="activo">Curso activo</label>
            </div>
            
            <div class="d-flex justify-content-end">
                <a href="{{ route('cursos.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>
@endsection