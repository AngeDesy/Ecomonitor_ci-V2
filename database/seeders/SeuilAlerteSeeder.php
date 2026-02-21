<?php

namespace Database\Seeders;

use App\Models\SeuilAlerte;
use Illuminate\Database\Seeder;

class SeuilAlerteSeeder extends Seeder
{
    public function run(): void
    {
        $seuils = [
            // Température air
            [
                'nom' => 'Température de l\'air',
                'parametre' => 'temperature_air',
                'unite' => '°C',
                'seuil_info_max' => 32,
                'seuil_attention_max' => 35,
                'seuil_alerte_max' => 38,
                'seuil_critique_max' => 42,
                'seuil_attention_min' => 18,
                'seuil_alerte_min' => 15,
                'description' => 'Surveillance des températures extrêmes',
                'actions_recommandees' => 'Vérifier les points d\'eau, surveiller les animaux sensibles',
            ],
            // Humidité
            [
                'nom' => 'Humidité relative',
                'parametre' => 'humidite_air',
                'unite' => '%',
                'seuil_attention_min' => 40,
                'seuil_alerte_min' => 30,
                'seuil_critique_min' => 20,
                'description' => 'Risque de sécheresse et d\'incendie',
                'actions_recommandees' => 'Activer la surveillance incendie, alerter les équipes terrain',
            ],
            // PM2.5
            [
                'nom' => 'Particules fines PM2.5',
                'parametre' => 'pm25',
                'unite' => 'µg/m³',
                'seuil_info_max' => 12,
                'seuil_attention_max' => 35,
                'seuil_alerte_max' => 55,
                'seuil_critique_max' => 150,
                'description' => 'Qualité de l\'air - particules fines',
                'actions_recommandees' => 'Identifier la source, limiter les activités extérieures',
            ],
            // PM10
            [
                'nom' => 'Particules PM10',
                'parametre' => 'pm10',
                'unite' => 'µg/m³',
                'seuil_info_max' => 25,
                'seuil_attention_max' => 50,
                'seuil_alerte_max' => 100,
                'seuil_critique_max' => 200,
                'description' => 'Qualité de l\'air - particules',
            ],
            // CO2
            [
                'nom' => 'Dioxyde de carbone',
                'parametre' => 'co2',
                'unite' => 'ppm',
                'seuil_info_max' => 500,
                'seuil_attention_max' => 800,
                'seuil_alerte_max' => 1000,
                'seuil_critique_max' => 2000,
                'description' => 'Concentration en CO2',
            ],
            // CO (monoxyde de carbone - indicateur de feu)
            [
                'nom' => 'Monoxyde de carbone',
                'parametre' => 'co',
                'unite' => 'ppm',
                'seuil_attention_max' => 5,
                'seuil_alerte_max' => 10,
                'seuil_critique_max' => 25,
                'description' => 'Indicateur potentiel de combustion/incendie',
                'actions_recommandees' => 'Vérifier présence de feu, alerter équipes anti-incendie',
            ],
            // Vitesse du vent
            [
                'nom' => 'Vitesse du vent',
                'parametre' => 'vitesse_vent',
                'unite' => 'km/h',
                'seuil_attention_max' => 50,
                'seuil_alerte_max' => 70,
                'seuil_critique_max' => 90,
                'description' => 'Conditions venteuses dangereuses',
                'actions_recommandees' => 'Sécuriser les équipements, mettre le personnel à l\'abri',
            ],
            // pH eau
            [
                'nom' => 'pH de l\'eau',
                'parametre' => 'ph_eau',
                'unite' => '',
                'seuil_attention_min' => 6.5,
                'seuil_attention_max' => 8.5,
                'seuil_alerte_min' => 6.0,
                'seuil_alerte_max' => 9.0,
                'seuil_critique_min' => 5.5,
                'seuil_critique_max' => 9.5,
                'description' => 'Qualité de l\'eau - acidité',
                'actions_recommandees' => 'Identifier source de pollution, protéger la faune aquatique',
            ],
            // Oxygène dissous
            [
                'nom' => 'Oxygène dissous',
                'parametre' => 'oxygene_dissous',
                'unite' => 'mg/L',
                'seuil_attention_min' => 6,
                'seuil_alerte_min' => 4,
                'seuil_critique_min' => 2,
                'description' => 'Niveau d\'oxygène dans l\'eau',
                'actions_recommandees' => 'Urgence faune aquatique, identifier cause',
            ],
            // Niveau sonore
            [
                'nom' => 'Niveau sonore',
                'parametre' => 'niveau_sonore_db',
                'unite' => 'dB',
                'seuil_attention_max' => 70,
                'seuil_alerte_max' => 85,
                'seuil_critique_max' => 100,
                'description' => 'Bruit anormal pouvant indiquer activité humaine',
                'actions_recommandees' => 'Vérifier présence braconniers, envoyer patrouille',
            ],
        ];

        foreach ($seuils as $seuil) {
            SeuilAlerte::create(array_merge($seuil, [
                'actif' => true,
                'duree_confirmation_minutes' => 5,
            ]));
        }
    }
}
