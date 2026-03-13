<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla estudiantes
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('email')->unique();
            $table->date('fecha_nacimiento');
            $table->text('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->timestamps();
        });

        // Tabla cursos
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('duracion_horas');
            $table->enum('nivel', ['principiante', 'intermedio', 'avanzado']);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Tabla inscripciones (pivote)
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained()->onDelete('cascade');
            $table->foreignId('curso_id')->constrained()->onDelete('cascade');
            $table->datetime('fecha_inscripcion');
            $table->enum('estado', ['activa', 'completada', 'cancelada'])->default('activa');
            $table->timestamps();
            
            $table->unique(['estudiante_id', 'curso_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
        Schema::dropIfExists('cursos');
        Schema::dropIfExists('estudiantes');
    }
};