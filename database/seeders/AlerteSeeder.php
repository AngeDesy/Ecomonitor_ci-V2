<?php

namespace Database\Seeders;

use App\Models\Alerte;
use App\Models\Station;
use App\Models\Animal;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class AlerteSeeder extends Seeder
{
    public function run(): void
    {
        $stations = Station::with('zone')->get();
        $animaux = Animal::with('zonePrincipale')->get();

        $alertes = [
            // Alertes environnementales
            [
                'titre' => '🌡️ Température élevée - Station Taï Alpha',
                'description' => 'La température a atteint 38.5°C à la station TAI-MET-001, dépassant le seuil d\'alerte de 38°C. Risque de stress thermique pour la faune.',
                'type' => 'environnementale',
                'niveau' => 'alerte',
                'statut' => 'nouvelle',
                'station_code' => 'TAI-MET-001',
                'parametre_concerne' => 'temperature_air',
                'valeur_declencheur' => 38.5,
                'seuil_depasse' => 38,
                'source_detection' => 'capteur',
                'date_detection' => now()->subHours(2),
            ],
            [
                'titre' => '🔥 Risque de feu de forêt détecté',
                'description' => 'Combinaison dangereuse: température 36°C, humidité 22%, vent 25 km/h. Surveillance renforcée activée.',
                'type' => 'environnementale',
                'niveau' => 'critique',
                'statut' => 'en_cours',
                'station_code' => 'TAI-AIR-001',
                'source_detection' => 'ia',
                'score_confiance_ia' => 87,
                'date_detection' => now()->subHours(1),
            ],
            [
                'titre' => '🌫️ Pic de pollution PM2.5',
                'description' => 'Niveau de PM2.5 à 68 µg/m³ au Banco, probablement dû à la circulation environnante.',
                'type' => 'environnementale',
                'niveau' => 'attention',
                'statut' => 'vue',
                'station_code' => 'BAN-MET-001',
                'parametre_concerne' => 'pm25',
                'valeur_declencheur' => 68,
                'seuil_depasse' => 55,
                'source_detection' => 'capteur',
                'date_detection' => now()->subHours(4),
            ],
            // Alertes animales
            [
                'titre' => '🦁 Lion hors zone habituelle',
                'description' => 'Le lion Simba (LION-COM-001) a été détecté à 3.2 km de sa zone habituelle, en direction de la limite est du parc.',
                'type' => 'animale',
                'niveau' => 'attention',
                'statut' => 'nouvelle',
                'animal_identifiant' => 'LION-COM-001',
                'source_detection' => 'ia',
                'score_confiance_ia' => 92,
                'date_detection' => now()->subMinutes(45),
            ],
            [
                'titre' => '🐘 Éléphant proche limite du parc',
                'description' => 'L\'éléphant Mamadou (ELEPH-TAI-001) se trouve à moins de 500m de la limite sud du parc. Risque de conflit homme-faune.',
                'type' => 'securite',
                'niveau' => 'alerte',
                'statut' => 'en_cours',
                'animal_identifiant' => 'ELEPH-TAI-001',
                'source_detection' => 'ia',
                'score_confiance_ia' => 95,
                'date_detection' => now()->subHours(3),
            ],
            // Alertes équipement
            [
                'titre' => '🔋 Batterie critique - Station Comoé Est',
                'description' => 'La station COM-MET-002 a une batterie à 12%. Intervention de maintenance requise.',
                'type' => 'equipement',
                'niveau' => 'attention',
                'statut' => 'nouvelle',
                'station_code' => 'COM-MET-002',
                'source_detection' => 'systeme',
                'date_detection' => now()->subHours(6),
            ],
            [
                'titre' => '⚙️ Station Banco Nord hors service',
                'description' => 'La station BAN-MET-002 ne répond plus depuis 6 heures. Dernière communication: batterie à 0%.',
                'type' => 'equipement',
                'niveau' => 'alerte',
                'statut' => 'en_cours',
                'station_code' => 'BAN-MET-002',
                'source_detection' => 'systeme',
                'date_detection' => now()->subHours(5),
            ],
            [
                'titre' => '🔋 Batterie faible traceur hippopotame',
                'description' => 'Le traceur de l\'hippopotame pygmée Yao (HIPPO-TAI-001) n\'a plus que 15% de batterie.',
                'type' => 'equipement',
                'niveau' => 'attention',
                'statut' => 'nouvelle',
                'animal_identifiant' => 'HIPPO-TAI-001',
                'source_detection' => 'systeme',
                'date_detection' => now()->subHours(8),
            ],
            // Alerte résolue (exemple)
            [
                'titre' => '🌧️ Précipitations intenses terminées',
                'description' => 'Les fortes pluies (52mm/h) à la station Comoé ont cessé. Niveaux d\'eau à surveiller.',
                'type' => 'meteo',
                'niveau' => 'attention',
                'statut' => 'resolue',
                'station_code' => 'COM-HYD-001',
                'source_detection' => 'capteur',
                'date_detection' => now()->subDays(1),
                'date_resolution' => now()->subHours(20),
                'rapport_resolution' => 'Précipitations terminées naturellement. Niveau d\'eau revenu à la normale.',
            ],
        ];

        foreach ($alertes as $alerteData) {
            // Trouver la station si spécifiée
            $station = null;
            if (isset($alerteData['station_code'])) {
                $station = $stations->firstWhere('code_station', $alerteData['station_code']);
                unset($alerteData['station_code']);
            }

            // Trouver l'animal si spécifié
            $animal = null;
            if (isset($alerteData['animal_identifiant'])) {
                $animal = $animaux->firstWhere('identifiant_unique', $alerteData['animal_identifiant']);
                unset($alerteData['animal_identifiant']);
            }

            $alerteData['code_alerte'] = Alerte::genererCodeAlerte($alerteData['type']);
            $alerteData['station_id'] = $station?->id;
            $alerteData['zone_id'] = $station?->zone_id ?? $animal?->zone_principale_id;
            $alerteData['latitude'] = $station?->latitude ?? $animal?->zonePrincipale?->centre_latitude;
            $alerteData['longitude'] = $station?->longitude ?? $animal?->zonePrincipale?->centre_longitude;
            $alerteData['animal_id'] = $animal?->id;

            Alerte::create($alerteData);
        }
    }
}
