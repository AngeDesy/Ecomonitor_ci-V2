<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Position;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $animaux = Animal::with('zonePrincipale')->get();

        foreach ($animaux as $animal) {
            if ($animal->type_traceur === 'aucun') {
                continue;
            }

            $zone = $animal->zonePrincipale;
            $baseLat = $zone?->centre_latitude ?? 7.5;
            $baseLng = $zone?->centre_longitude ?? -5.5;

            // Générer des positions pour les dernières 48 heures
            $currentLat = $baseLat;
            $currentLng = $baseLng;

            for ($i = 96; $i >= 0; $i--) {
                $datePosition = now()->subMinutes($i * 30);

                // Mouvement aléatoire (déplacement réaliste)
                $currentLat += (rand(-100, 100) / 100000);
                $currentLng += (rand(-100, 100) / 100000);

                // Un animal va parfois hors zone
                $horsZone = rand(1, 100) > 95;
                $zoneDangereuse = rand(1, 100) > 98;

                if ($horsZone) {
                    $currentLat += (rand(-500, 500) / 100000);
                    $currentLng += (rand(-500, 500) / 100000);
                }

                $activites = ['repos', 'deplacement', 'alimentation', 'inconnu'];
                $activite = $activites[array_rand($activites)];

                // Vitesse selon l'activité
                $vitesse = match ($activite) {
                    'repos' => rand(0, 5) / 10,
                    'deplacement' => rand(10, 80) / 10,
                    'alimentation' => rand(1, 20) / 10,
                    default => rand(0, 30) / 10,
                };

                Position::create([
                    'animal_id' => $animal->id,
                    'latitude' => $currentLat,
                    'longitude' => $currentLng,
                    'altitude_m' => ($zone?->centre_latitude ? 100 : 50) + rand(-20, 50),
                    'precision_m' => rand(3, 15),
                    'date_position' => $datePosition,
                    'vitesse_kmh' => $vitesse,
                    'direction_degres' => rand(0, 360),
                    'distance_depuis_precedent_m' => rand(0, 500),
                    'zone_id' => $horsZone ? null : $zone?->id,
                    'hors_zone_habituelle' => $horsZone,
                    'zone_dangereuse' => $zoneDangereuse,
                    'source' => $animal->type_traceur === 'collier_gps' ? 'gps_collier' : 'rfid',
                    'activite' => $activite,
                    'donnees_valides' => true,
                    'niveau_batterie_traceur' => $animal->batterie_traceur_pct,
                ]);
            }
        }
    }
}
