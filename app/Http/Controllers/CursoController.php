<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::with('estudiantes')->paginate(10);
        return view('cursos.index', compact('cursos'));
    }

    public function create()
    {
        return view('cursos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'duracion_horas' => 'required|integer|min:1',
            'nivel' => 'required|in:principiante,intermedio,avanzado',
            'activo' => 'boolean'
        ]);

        Curso::create($validated);
        
        return redirect()->route('cursos.index')
            ->with('success', 'Curso creado exitosamente.');
    }

    public function show(Curso $curso)
    {
        $curso->load('estudiantes');
        return view('cursos.show', compact('curso'));
    }

    public function edit(Curso $curso)
    {
        return view('cursos.edit', compact('curso'));
    }

    public function update(Request $request, Curso $curso)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'duracion_horas' => 'required|integer|min:1',
            'nivel' => 'required|in:principiante,intermedio,avanzado',
            'activo' => 'boolean'
        ]);

        $curso->update($validated);
        
        return redirect()->route('cursos.index')
            ->with('success', 'Curso actualizado exitosamente.');
    }

    public function destroy(Curso $curso)
    {
        $curso->delete();
        
        return redirect()->route('cursos.index')
            ->with('success', 'Curso eliminado exitosamente.');
    }

    public function estudiantes(Curso $curso)
    {
        $estudiantes = $curso->estudiantes;
        return view('cursos.estudiantes', compact('curso', 'estudiantes'));
    }
}