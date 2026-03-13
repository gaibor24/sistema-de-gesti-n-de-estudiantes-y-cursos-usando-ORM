<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Estudiante;
use App\Models\Inscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InscripcionController extends Controller
{
    public function index()
    {
        $inscripciones = Inscripcion::with(['estudiante', 'curso'])->paginate(10);
        return view('inscripciones.index', compact('inscripciones'));
    }

    public function create()
    {
        $estudiantes = Estudiante::all();
        $cursos = Curso::where('activo', true)->get();
        return view('inscripciones.create', compact('estudiantes', 'cursos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'curso_id' => 'required|exists:cursos,id',
            'fecha_inscripcion' => 'required|date',
            'estado' => 'required|in:activa,completada,cancelada'
        ]);

        DB::transaction(function () use ($validated) {
            Inscripcion::create($validated);
        });

        return redirect()->route('inscripciones.index')
            ->with('success', 'Inscripción realizada exitosamente.');
    }

    public function edit(Inscripcion $inscripcione)
    {
        $estudiantes = Estudiante::all();
        $cursos = Curso::where('activo', true)->get();
        return view('inscripciones.edit', compact('inscripcione', 'estudiantes', 'cursos'));
    }

    public function update(Request $request, Inscripcion $inscripcione)
    {
        $validated = $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'curso_id' => 'required|exists:cursos,id',
            'fecha_inscripcion' => 'required|date',
            'estado' => 'required|in:activa,completada,cancelada'
        ]);

        DB::transaction(function () use ($inscripcione, $validated) {
            $inscripcione->update($validated);
        });

        return redirect()->route('inscripciones.index')
            ->with('success', 'Inscripción actualizada exitosamente.');
    }

    public function destroy(Inscripcion $inscripcione)
    {
        $inscripcione->delete();
        
        return redirect()->route('inscripciones.index')
            ->with('success', 'Inscripción eliminada exitosamente.');
    }

    public function listarPorCurso(Curso $curso)
    {
        $estudiantes = $curso->estudiantes;
        return view('inscripciones.por-curso', compact('curso', 'estudiantes'));
    }

    public function listarPorEstudiante(Estudiante $estudiante)
    {
        $cursos = $estudiante->cursos;
        return view('inscripciones.por-estudiante', compact('estudiante', 'cursos'));
    }
}