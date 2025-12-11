<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HechizoSeeder extends Seeder
{
    public function run(): void
    {
        $hechizos = [
            ['nombre' => 'Wingardium Leviosa', 'efecto' => 'Hace levitar objetos', 'clase_id' => 4], // Encantamientos
            ['nombre' => 'Expelliarmus', 'efecto' => 'Desarma al oponente', 'clase_id' => 3], // DADA
            ['nombre' => 'Lumos', 'efecto' => 'Crea luz en la varita', 'clase_id' => 4], // Encantamientos
            ['nombre' => 'Vera Verto', 'efecto' => 'Transforma animales en copas de agua', 'clase_id' => 1], // Transformaciones
        ];

        foreach ($hechizos as $hechizo) {
            \App\Models\Hechizo::create($hechizo);
        }
    }
}
