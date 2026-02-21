<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Créer l'utilisateur admin seulement s'il n'existe pas
        if (!User::where('email', 'admin@eco2.ci')->exists()) {
            User::factory()->create([
                'name' => 'Admin Eco2',
                'email' => 'admin@eco2.ci',
            ]);
        }

        // Seeder les données environnementales
        $this->call([
            ZoneSeeder::class,
            StationSeeder::class,
            SeuilAlerteSeeder::class,
            AnimalSeeder::class,
            PositionSeeder::class,
            MesureSeeder::class,
            AgentSeeder::class,
            AlerteSeeder::class,
        ]);
    }
}
