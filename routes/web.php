<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController; // Añadir esta línea
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\InscripcionController;

// Rutas públicas
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Rutas protegidas
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard - actualizar esta línea
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Estudiantes
    Route::resource('estudiantes', EstudianteController::class);
    Route::get('/estudiantes/{estudiante}/cursos', [EstudianteController::class, 'cursos'])
        ->name('estudiantes.cursos');
    
    // CRUD Cursos
    Route::resource('cursos', CursoController::class);
    Route::get('/cursos/{curso}/estudiantes', [CursoController::class, 'estudiantes'])
        ->name('cursos.estudiantes');
    
    // CRUD Inscripciones
    Route::resource('inscripciones', InscripcionController::class);
    Route::get('/inscripciones/por-curso/{curso}', [InscripcionController::class, 'listarPorCurso'])
        ->name('inscripciones.por-curso');
    Route::get('/inscripciones/por-estudiante/{estudiante}', [InscripcionController::class, 'listarPorEstudiante'])
        ->name('inscripciones.por-estudiante');
});