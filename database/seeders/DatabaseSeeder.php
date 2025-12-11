<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            CasaSeeder::class,
            ClaseSeeder::class,
            HechizoSeeder::class,
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@arcanum.com',
            'password' => bcrypt('password'),
            'casa_id' => 1, // Gryffindor
        ]);
    }
}
