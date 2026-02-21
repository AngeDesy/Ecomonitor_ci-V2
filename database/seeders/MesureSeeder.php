<?php

namespace Database\Seeders;

use App\Models\Mesure;
use App\Models\Station;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MesureSeeder extends Seeder
{
    public function run(): void
    {
        $stations = Station::all();

        foreach ($stations as $station) {
            // Générer des mesures pour les dernières 24 heures
            for ($i = 0; $i < 48; $i++) {
                $dateMesure = now()->subMinutes($i * 30);

                $mesure = [
                    'station_id' => $station->id,
                    'date_mesure' => $dateMesure,
                    'donnees_valides' => true,
                ];

                // Données selon le type de station
                if (in_array('temperature', $station->capteurs_installes ?? [])) {
                    // Température réaliste pour la Côte d'Ivoire (25-35°C)
                    $baseTemp = $station->zone?->type_ecosysteme === 'foret_dense' ? 26 : 30;
                    $mesure['temperature_air'] = $baseTemp + rand(-30, 50) / 10;
                }

                if (in_array('humidite', $station->capteurs_installes ?? [])) {
                    $baseHumid = $station->zone?->type_ecosysteme === 'foret_dense' ? 85 : 60;
                    $mesure['humidite_air'] = min(100, max(30, $baseHumid + rand(-150, 100) / 10));
                }

                if (in_array('pression', $station->capteurs_installes ?? [])) {
                    $mesure['pression_atmospherique'] = 1013 + rand(-50, 50) / 10;
                }

                if (in_array('vent', $station->capteurs_installes ?? [])) {
                    $mesure['vitesse_vent'] = rand(0, 250) / 10;
                    $mesure['direction_vent'] = rand(0, 360);
                }

                if (in_array('pluie', $station->capteurs_installes ?? [])) {
                    $mesure['precipitation'] = rand(0, 10) > 7 ? rand(0, 200) / 10 : 0;
                }

                if (in_array('uv', $station->capteurs_installes ?? [])) {
                    $mesure['indice_uv'] = rand(30, 110) / 10;
                }

                if (in_array('pm25', $station->capteurs_installes ?? [])) {
                    // PM2.5 généralement bas en forêt, plus variable en ville
                    $basePm = $station->zone?->parc_naturel === 'Parc National du Banco' ? 25 : 8;
                    $mesure['pm25'] = max(1, $basePm + rand(-50, 150) / 10);
                }

                if (in_array('pm10', $station->capteurs_installes ?? [])) {
                    $basePm = $station->zone?->parc_naturel === 'Parc National du Banco' ? 40 : 15;
                    $mesure['pm10'] = max(1, $basePm + rand(-80, 200) / 10);
                }

                if (in_array('co2', $station->capteurs_installes ?? [])) {
                    $mesure['co2'] = 400 + rand(-50, 150);
                }

                if (in_array('co', $station->capteurs_installes ?? [])) {
                    $mesure['co'] = rand(0, 20) / 10;
                }

                if (in_array('no2', $station->capteurs_installes ?? [])) {
                    $mesure['no2'] = rand(5, 50) / 100;
                }

                if (in_array('o3', $station->capteurs_installes ?? [])) {
                    $mesure['o3'] = rand(20, 80) / 100;
                }

                if (in_array('temperature_eau', $station->capteurs_installes ?? [])) {
                    $mesure['temperature_eau'] = 24 + rand(-20, 40) / 10;
                }

                if (in_array('ph', $station->capteurs_installes ?? [])) {
                    $mesure['ph_eau'] = 7 + rand(-10, 15) / 10;
                }

                if (in_array('oxygene', $station->capteurs_installes ?? [])) {
                    $mesure['oxygene_dissous'] = 7 + rand(-20, 30) / 10;
                }

                if (in_array('turbidite', $station->capteurs_installes ?? [])) {
                    $mesure['turbidite'] = rand(5, 100);
                }

                if (in_array('niveau_eau', $station->capteurs_installes ?? [])) {
                    $mesure['niveau_eau'] = 2 + rand(-50, 100) / 100;
                }

                if (in_array('conductivite', $station->capteurs_installes ?? [])) {
                    $mesure['conductivite'] = 200 + rand(-50, 150);
                }

                if (in_array('bruit', $station->capteurs_installes ?? [])) {
                    $mesure['niveau_sonore_db'] = rand(35, 75);
                    $mesure['detection_mouvement'] = rand(0, 10) > 7;
                }

                Mesure::create($mesure);
            }
        }
    }
}
