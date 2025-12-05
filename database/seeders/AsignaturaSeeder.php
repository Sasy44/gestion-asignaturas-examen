<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asignatura;

class AsignaturaSeeder extends Seeder
{
    public function run()
    {
        Asignatura::create(['nombre' => 'Programación I', 'nivel' => 'Básico']);
        Asignatura::create(['nombre' => 'Estructuras de Datos', 'nivel' => 'Intermedio']);
        Asignatura::create(['nombre' => 'Bases de Datos', 'nivel' => 'Intermedio']);
    }
}
