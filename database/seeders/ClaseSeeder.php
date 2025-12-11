<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClaseSeeder extends Seeder
{
    public function run(): void
    {
        $clases = [
            ['nombre' => 'Transformaciones', 'descripcion' => 'Arte de cambiar la forma y apariencia de un objeto'],
            ['nombre' => 'Pociones', 'descripcion' => 'Arte de crear mezclas con efectos mágicos'],
            ['nombre' => 'Defensa Contra las Artes Oscuras', 'descripcion' => 'Aprender a defenderse de magias oscuras'],
            ['nombre' => 'Encantamientos', 'descripcion' => 'Hechizos que añaden propiedades a objetos o seres'],
        ];

        foreach ($clases as $clase) {
            \App\Models\Clase::create($clase);
        }
    }
}
