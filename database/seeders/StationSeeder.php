<?php

namespace Database\Seeders;

use App\Models\Station;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class StationSeeder extends Seeder
{
    public function run(): void
    {
        $zones = Zone::all();

        $stations = [
            // Stations Taï Nord
            [
                'nom' => 'Station Météo Taï Alpha',
                'code_station' => 'TAI-MET-001',
                'description' => 'Station météorologique principale zone nord',
                'zone_code' => 'TAI-NORD',
                'latitude' => 5.8600,
                'longitude' => -7.1400,
                'altitude_m' => 180,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'humidite', 'pression', 'vent', 'pluie', 'pm25', 'pm10', 'co2'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 87,
                'connectivite' => 'gsm',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(5),
            ],
            [
                'nom' => 'Station Qualité Air Taï',
                'code_station' => 'TAI-AIR-001',
                'description' => 'Surveillance qualité de l\'air',
                'zone_code' => 'TAI-NORD',
                'latitude' => 5.8450,
                'longitude' => -7.1600,
                'altitude_m' => 175,
                'type_station' => 'qualite_air',
                'capteurs_installes' => ['pm25', 'pm10', 'co2', 'co', 'no2', 'o3'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 92,
                'connectivite' => 'gsm',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(3),
            ],
            [
                'nom' => 'Station Rivière Taï',
                'code_station' => 'TAI-HYD-001',
                'description' => 'Surveillance hydrologique rivière',
                'zone_code' => 'TAI-SUD',
                'latitude' => 5.5100,
                'longitude' => -7.1900,
                'altitude_m' => 120,
                'type_station' => 'hydrologique',
                'capteurs_installes' => ['temperature_eau', 'ph', 'oxygene', 'turbidite', 'niveau_eau'],
                'source_energie' => 'hybride',
                'niveau_batterie' => 65,
                'connectivite' => 'lora',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(12),
            ],
            [
                'nom' => 'Station Centrale Taï',
                'code_station' => 'TAI-MET-002',
                'description' => 'Station de recherche zone centrale',
                'zone_code' => 'TAI-CENTRE',
                'latitude' => 5.7100,
                'longitude' => -7.0100,
                'altitude_m' => 160,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'humidite', 'pression', 'pluie', 'luminosite'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 78,
                'connectivite' => 'gsm',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(7),
            ],
            
            // Stations Comoé
            [
                'nom' => 'Station Savane Comoé',
                'code_station' => 'COM-MET-001',
                'description' => 'Station météo principale savane',
                'zone_code' => 'COM-NORD',
                'latitude' => 9.6100,
                'longitude' => -3.7900,
                'altitude_m' => 280,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'humidite', 'vent', 'pluie', 'uv', 'pm25'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 95,
                'connectivite' => 'satellite',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(8),
            ],
            [
                'nom' => 'Station Rivière Comoé',
                'code_station' => 'COM-HYD-001',
                'description' => 'Surveillance niveau rivière Comoé',
                'zone_code' => 'COM-RIVIERE',
                'latitude' => 9.2100,
                'longitude' => -3.5900,
                'altitude_m' => 240,
                'type_station' => 'hydrologique',
                'capteurs_installes' => ['niveau_eau', 'debit', 'temperature_eau', 'turbidite'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 72,
                'connectivite' => 'satellite',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(15),
            ],
            [
                'nom' => 'Station Feux Comoé',
                'code_station' => 'COM-FEU-001',
                'description' => 'Détection précoce feux de brousse',
                'zone_code' => 'COM-SUD',
                'latitude' => 8.8200,
                'longitude' => -3.5100,
                'altitude_m' => 260,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'fumee', 'ir', 'vent', 'humidite'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 88,
                'connectivite' => 'satellite',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(4),
            ],
            
            // Stations Banco
            [
                'nom' => 'Station Banco Centrale',
                'code_station' => 'BAN-MET-001',
                'description' => 'Station principale forêt du Banco',
                'zone_code' => 'BANCO-CENTRE',
                'latitude' => 5.3850,
                'longitude' => -4.0480,
                'altitude_m' => 50,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'humidite', 'pm25', 'pm10', 'co2', 'bruit'],
                'source_energie' => 'hybride',
                'niveau_batterie' => 83,
                'connectivite' => 'wifi',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(2),
            ],
            
            // Stations Mont Sangbé
            [
                'nom' => 'Station Sommet Sangbé',
                'code_station' => 'SAN-MET-001',
                'description' => 'Station altitude Mont Sangbé',
                'zone_code' => 'SANGBE-MONT',
                'latitude' => 7.9600,
                'longitude' => -7.6400,
                'altitude_m' => 1250,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'humidite', 'pression', 'vent', 'pluie'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 76,
                'connectivite' => 'satellite',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(20),
            ],
            
            // Stations Azagny
            [
                'nom' => 'Station Lagune Azagny',
                'code_station' => 'AZA-HYD-001',
                'description' => 'Surveillance zone lagunaire',
                'zone_code' => 'AZAGNY-LAG',
                'latitude' => 5.2350,
                'longitude' => -4.8300,
                'altitude_m' => 5,
                'type_station' => 'hydrologique',
                'capteurs_installes' => ['niveau_eau', 'salinite', 'temperature_eau', 'ph'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 91,
                'connectivite' => 'gsm',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(6),
            ],
            
            // Stations Marahoué
            [
                'nom' => 'Station Marahoué Centre',
                'code_station' => 'MAR-MET-001',
                'description' => 'Station surveillance forêt',
                'zone_code' => 'MARAH-CENTRE',
                'latitude' => 7.0600,
                'longitude' => -5.8900,
                'altitude_m' => 220,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'humidite', 'pm25'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 45,
                'connectivite' => 'gsm',
                'statut' => 'maintenance',
                'derniere_communication' => now()->subHours(3),
            ],
            
            // Stations Îles Ehotilé
            [
                'nom' => 'Station Îles Ehotilé',
                'code_station' => 'EHO-MET-001',
                'description' => 'Station surveillance archipel',
                'zone_code' => 'EHOTILE-ILES',
                'latitude' => 5.1520,
                'longitude' => -3.1480,
                'altitude_m' => 3,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'humidite', 'niveau_eau', 'salinite'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 89,
                'connectivite' => 'gsm',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(10),
            ],
            
            // Stations Abokouamékro
            [
                'nom' => 'Station Safari Abokouamékro',
                'code_station' => 'ABO-MET-001',
                'description' => 'Station surveillance safari',
                'zone_code' => 'ABOKO-SAFARI',
                'latitude' => 6.6550,
                'longitude' => -5.0450,
                'altitude_m' => 180,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'humidite', 'camera'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 94,
                'connectivite' => 'gsm',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(3),
            ],
            
            // Stations Mont Nimba
            [
                'nom' => 'Station Nimba Sommet',
                'code_station' => 'NIM-MET-001',
                'description' => 'Station haute altitude Mont Nimba',
                'zone_code' => 'NIMBA-SOMMET',
                'latitude' => 7.6200,
                'longitude' => -8.3950,
                'altitude_m' => 1700,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'humidite', 'pression', 'vent', 'uv'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 67,
                'connectivite' => 'satellite',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(25),
            ],
            
            // Stations Haut Bandama
            [
                'nom' => 'Station Bandama Nord',
                'code_station' => 'HBA-MET-001',
                'description' => 'Station savane nord',
                'zone_code' => 'HBAND-NORD',
                'latitude' => 8.7100,
                'longitude' => -5.1900,
                'altitude_m' => 350,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'humidite', 'vent', 'fumee'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 82,
                'connectivite' => 'satellite',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(12),
            ],
            
            // Stations N'Zo
            [
                'nom' => 'Station Forêt N\'Zo',
                'code_station' => 'NZO-MET-001',
                'description' => 'Station corridor écologique',
                'zone_code' => 'NZO-FORET',
                'latitude' => 6.2100,
                'longitude' => -7.4900,
                'altitude_m' => 200,
                'type_station' => 'multifonction',
                'capteurs_installes' => ['temperature', 'humidite', 'pluie', 'son'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 71,
                'connectivite' => 'gsm',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(18),
            ],
            
            // Stations Tanoé-Ehy
            [
                'nom' => 'Station Marais Tanoé',
                'code_station' => 'TAN-HYD-001',
                'description' => 'Station surveillance marais',
                'zone_code' => 'TANOE-MARAIS',
                'latitude' => 5.1550,
                'longitude' => -2.8450,
                'altitude_m' => 8,
                'type_station' => 'hydrologique',
                'capteurs_installes' => ['niveau_eau', 'temperature_eau', 'ph', 'son'],
                'source_energie' => 'solaire',
                'niveau_batterie' => 85,
                'connectivite' => 'gsm',
                'statut' => 'actif',
                'derniere_communication' => now()->subMinutes(9),
            ],
        ];

        foreach ($stations as $stationData) {
            $zoneCode = $stationData['zone_code'];
            unset($stationData['zone_code']);

            $zone = $zones->firstWhere('code', $zoneCode);
            
            if ($zone) {
                $stationData['zone_id'] = $zone->id;
                $stationData['date_installation'] = now()->subMonths(rand(1, 24));
                Station::create($stationData);
            }
        }
    }
}
