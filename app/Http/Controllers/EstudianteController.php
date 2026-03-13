<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EstudianteController extends Controller
{
    public function index()
    {
        // Obtener estudiantes con sus cursos
        $estudiantes = Estudiante::with('cursos')->paginate(10);
        
        return view('estudiantes.index', compact('estudiantes'));
    }

    public function create()
    {
        return view('estudiantes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:estudiantes',
            'fecha_nacimiento' => 'required|date|before:today',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string|max:20'
        ]);

        $estudiante = Estudiante::create($validated);
        
        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante creado exitosamente.');
    }

    public function show(Estudiante $estudiante)
    {
        $estudiante->load('cursos');
        return view('estudiantes.show', compact('estudiante'));
    }

    public function edit(Estudiante $estudiante)
    {
        return view('estudiantes.edit', compact('estudiante'));
    }

    public function update(Request $request, Estudiante $estudiante)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('estudiantes')->ignore($estudiante->id)],
            'fecha_nacimiento' => 'required|date|before:today',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string|max:20'
        ]);

        $estudiante->update($validated);
        
        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante actualizado exitosamente.');
    }

    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();
        
        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante eliminado exitosamente.');
    }

    public function cursos(Estudiante $estudiante)
    {
        $cursos = $estudiante->cursos;
        return view('estudiantes.cursos', compact('estudiante', 'cursos'));
    }
}