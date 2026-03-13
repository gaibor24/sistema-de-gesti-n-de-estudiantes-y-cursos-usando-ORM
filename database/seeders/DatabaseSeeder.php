<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Estudiante;
use App\Models\Curso;
use App\Models\Inscripcion;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar tablas (opcional, si quieres empezar desde cero)
        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        // Inscripcion::truncate();
        // Estudiante::truncate();
        // Curso::truncate();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Crear 20 estudiantes de prueba
        $estudiantes = [
            [
                'nombre' => 'Juan Pérez',
                'email' => 'juan.perez@email.com',
                'fecha_nacimiento' => '1995-05-15',
                'direccion' => 'Av. Principal 123',
                'telefono' => '123456789',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'María García',
                'email' => 'maria.garcia@email.com',
                'fecha_nacimiento' => '1998-08-22',
                'direccion' => 'Calle Secundaria 456',
                'telefono' => '987654321',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Carlos López',
                'email' => 'carlos.lopez@email.com',
                'fecha_nacimiento' => '1997-03-10',
                'direccion' => 'Av. Central 789',
                'telefono' => '456789123',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Ana Martínez',
                'email' => 'ana.martinez@email.com',
                'fecha_nacimiento' => '1996-11-30',
                'direccion' => 'Calle Norte 321',
                'telefono' => '789123456',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Pedro Rodríguez',
                'email' => 'pedro.rodriguez@email.com',
                'fecha_nacimiento' => '1994-07-18',
                'direccion' => 'Av. Sur 654',
                'telefono' => '321654987',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        foreach ($estudiantes as $estudiante) {
            Estudiante::create($estudiante);
        }

        // Crear 10 cursos de prueba
        $cursos = [
            [
                'nombre' => 'PHP Básico',
                'descripcion' => 'Aprende los fundamentos de PHP desde cero',
                'duracion_horas' => 40,
                'nivel' => 'principiante',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Laravel Avanzado',
                'descripcion' => 'Domina el framework Laravel con proyectos reales',
                'duracion_horas' => 60,
                'nivel' => 'avanzado',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'JavaScript Moderno',
                'descripcion' => 'ES6, async/await, promesas y más',
                'duracion_horas' => 50,
                'nivel' => 'intermedio',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'HTML5 y CSS3',
                'descripcion' => 'Diseño web responsive desde cero',
                'duracion_horas' => 30,
                'nivel' => 'principiante',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Vue.js Intermedio',
                'descripcion' => 'Componentes, Vuex, Router y más',
                'duracion_horas' => 45,
                'nivel' => 'intermedio',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Base de Datos MySQL',
                'descripcion' => 'Diseño y administración de bases de datos',
                'duracion_horas' => 35,
                'nivel' => 'principiante',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'API REST con Laravel',
                'descripcion' => 'Crea APIs profesionales con Laravel',
                'duracion_horas' => 55,
                'nivel' => 'avanzado',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Git y GitHub',
                'descripcion' => 'Control de versiones para desarrolladores',
                'duracion_horas' => 20,
                'nivel' => 'principiante',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        foreach ($cursos as $curso) {
            Curso::create($curso);
        }

        // Crear inscripciones (relaciones muchos-a-muchos)
        $inscripciones = [
            ['estudiante_id' => 1, 'curso_id' => 1, 'fecha_inscripcion' => now(), 'estado' => 'activa'],
            ['estudiante_id' => 1, 'curso_id' => 2, 'fecha_inscripcion' => now(), 'estado' => 'activa'],
            ['estudiante_id' => 2, 'curso_id' => 1, 'fecha_inscripcion' => now(), 'estado' => 'activa'],
            ['estudiante_id' => 2, 'curso_id' => 3, 'fecha_inscripcion' => now(), 'estado' => 'activa'],
            ['estudiante_id' => 3, 'curso_id' => 2, 'fecha_inscripcion' => now(), 'estado' => 'activa'],
            ['estudiante_id' => 3, 'curso_id' => 4, 'fecha_inscripcion' => now(), 'estado' => 'completada'],
            ['estudiante_id' => 4, 'curso_id' => 5, 'fecha_inscripcion' => now(), 'estado' => 'activa'],
            ['estudiante_id' => 4, 'curso_id' => 6, 'fecha_inscripcion' => now(), 'estado' => 'activa'],
            ['estudiante_id' => 5, 'curso_id' => 7, 'fecha_inscripcion' => now(), 'estado' => 'activa'],
            ['estudiante_id' => 5, 'curso_id' => 8, 'fecha_inscripcion' => now(), 'estado' => 'cancelada'],
        ];

        foreach ($inscripciones as $inscripcion) {
            Inscripcion::create($inscripcion);
        }

        $this->command->info('Datos de prueba creados exitosamente!');
        $this->command->info('Estudiantes: ' . Estudiante::count());
        $this->command->info('Cursos: ' . Curso::count());
        $this->command->info('Inscripciones: ' . Inscripcion::count());
    }
}