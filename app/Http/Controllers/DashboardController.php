<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Curso;
use App\Models\Inscripcion;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Verificar si las tablas existen antes de consultar
        try {
            $totalEstudiantes = Estudiante::count();
            $totalCursos = Curso::count();
            $inscripcionesActivas = Inscripcion::where('estado', 'activa')->count();
            $totalInscripciones = Inscripcion::count();
            
            $estudiantesRecientes = Estudiante::latest()->take(5)->get();
            $cursosPopulares = Curso::withCount('estudiantes')->orderBy('estudiantes_count', 'desc')->take(5)->get();
            $inscripcionesRecientes = Inscripcion::with(['estudiante', 'curso'])->latest()->take(5)->get();
            
            $estadisticasNiveles = Curso::select('nivel', DB::raw('count(*) as total'))
                ->groupBy('nivel')
                ->get();
        } catch (\Exception $e) {
            // Si hay error (tablas no existen), mostrar valores por defecto
            $totalEstudiantes = 0;
            $totalCursos = 0;
            $inscripcionesActivas = 0;
            $totalInscripciones = 0;
            $estudiantesRecientes = collect([]);
            $cursosPopulares = collect([]);
            $inscripcionesRecientes = collect([]);
            $estadisticasNiveles = collect([]);
        }
        
        return view('dashboard', compact(
            'totalEstudiantes',
            'totalCursos', 
            'inscripcionesActivas',
            'totalInscripciones',
            'estudiantesRecientes',
            'cursosPopulares',
            'inscripcionesRecientes',
            'estadisticasNiveles'
        ));
    }
}