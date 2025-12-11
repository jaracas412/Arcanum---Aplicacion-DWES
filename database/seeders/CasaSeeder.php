<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CasaSeeder extends Seeder
{
    public function run(): void
    {
        $casas = [
            ['nombre' => 'Gryffindor', 'descripcion' => 'Valor, fuerza y audacia'],
            ['nombre' => 'Slytherin', 'descripcion' => 'Ambición, astucia y determinación'],
            ['nombre' => 'Ravenclaw', 'descripcion' => 'Inteligencia, creatividad y sabiduría'],
            ['nombre' => 'Hufflepuff', 'descripcion' => 'Lealtad, paciencia y trabajo duro'],
        ];

        foreach ($casas as $casa) {
            \App\Models\Casa::create($casa);
        }
    }
}
