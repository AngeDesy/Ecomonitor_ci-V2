<?php

namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zones = [
            // ========== PARC NATIONAL DE TAÏ ==========
            [
                'nom' => 'Zone Nord - Taï',
                'code' => 'TAI-NORD',
                'description' => 'Zone de forêt dense primaire au nord du parc de Taï',
                'parc_naturel' => 'Parc National de Taï',
                'superficie_km2' => 1800,
                'centre_latitude' => 5.8500,
                'centre_longitude' => -7.1500,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'foret_dense',
            ],
            [
                'nom' => 'Zone Sud - Taï',
                'code' => 'TAI-SUD',
                'description' => 'Zone tampon au sud du parc, habitats de chimpanzés',
                'parc_naturel' => 'Parc National de Taï',
                'superficie_km2' => 1500,
                'centre_latitude' => 5.5000,
                'centre_longitude' => -7.2000,
                'niveau_protection' => 'modere',
                'type_ecosysteme' => 'foret_dense',
            ],
            [
                'nom' => 'Zone Centrale - Taï',
                'code' => 'TAI-CENTRE',
                'description' => 'Cœur de la forêt primaire, zone de recherche',
                'parc_naturel' => 'Parc National de Taï',
                'superficie_km2' => 2064,
                'centre_latitude' => 5.7000,
                'centre_longitude' => -7.0000,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'foret_dense',
            ],

            // ========== PARC NATIONAL DE LA COMOÉ ==========
            [
                'nom' => 'Savane Comoé Nord',
                'code' => 'COM-NORD',
                'description' => 'Savane arborée avec points d\'eau',
                'parc_naturel' => 'Parc National de la Comoé',
                'superficie_km2' => 4000,
                'centre_latitude' => 9.6000,
                'centre_longitude' => -3.8000,
                'niveau_protection' => 'modere',
                'type_ecosysteme' => 'savane',
            ],
            [
                'nom' => 'Zone Rivière Comoé',
                'code' => 'COM-RIVIERE',
                'description' => 'Zone humide le long de la rivière Comoé',
                'parc_naturel' => 'Parc National de la Comoé',
                'superficie_km2' => 2500,
                'centre_latitude' => 9.2000,
                'centre_longitude' => -3.6000,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'zone_humide',
            ],
            [
                'nom' => 'Savane Comoé Sud',
                'code' => 'COM-SUD',
                'description' => 'Savane guinéenne et forêts-galeries',
                'parc_naturel' => 'Parc National de la Comoé',
                'superficie_km2' => 5000,
                'centre_latitude' => 8.8000,
                'centre_longitude' => -3.5000,
                'niveau_protection' => 'modere',
                'type_ecosysteme' => 'savane',
            ],

            // ========== PARC NATIONAL DU BANCO ==========
            [
                'nom' => 'Forêt du Banco',
                'code' => 'BANCO-CENTRE',
                'description' => 'Forêt urbaine d\'Abidjan, poumon vert de la ville',
                'parc_naturel' => 'Parc National du Banco',
                'superficie_km2' => 30,
                'centre_latitude' => 5.3833,
                'centre_longitude' => -4.0500,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'foret_dense',
            ],

            // ========== PARC NATIONAL DU MONT SANGBÉ ==========
            [
                'nom' => 'Zone Montagneuse Sangbé',
                'code' => 'SANGBE-MONT',
                'description' => 'Zone de montagne avec forêts d\'altitude',
                'parc_naturel' => 'Parc National du Mont Sangbé',
                'superficie_km2' => 500,
                'centre_latitude' => 7.9500,
                'centre_longitude' => -7.6500,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'mixte',
            ],
            [
                'nom' => 'Zone Basse Sangbé',
                'code' => 'SANGBE-BAS',
                'description' => 'Savanes et forêts de piedmont',
                'parc_naturel' => 'Parc National du Mont Sangbé',
                'superficie_km2' => 450,
                'centre_latitude' => 7.8000,
                'centre_longitude' => -7.7000,
                'niveau_protection' => 'modere',
                'type_ecosysteme' => 'savane',
            ],

            // ========== PARC NATIONAL D'AZAGNY ==========
            [
                'nom' => 'Zone Lagunaire Azagny',
                'code' => 'AZAGNY-LAG',
                'description' => 'Forêts marécageuses et mangroves',
                'parc_naturel' => 'Parc National d\'Azagny',
                'superficie_km2' => 100,
                'centre_latitude' => 5.2333,
                'centre_longitude' => -4.8333,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'zone_humide',
            ],
            [
                'nom' => 'Forêt Dense Azagny',
                'code' => 'AZAGNY-FORET',
                'description' => 'Forêt tropicale humide',
                'parc_naturel' => 'Parc National d\'Azagny',
                'superficie_km2' => 90,
                'centre_latitude' => 5.2500,
                'centre_longitude' => -4.8000,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'foret_dense',
            ],

            // ========== PARC NATIONAL DE LA MARAHOUÉ ==========
            [
                'nom' => 'Zone Centrale Marahoué',
                'code' => 'MARAH-CENTRE',
                'description' => 'Forêt semi-décidue et savane',
                'parc_naturel' => 'Parc National de la Marahoué',
                'superficie_km2' => 600,
                'centre_latitude' => 7.0500,
                'centre_longitude' => -5.9000,
                'niveau_protection' => 'modere',
                'type_ecosysteme' => 'foret_dense',
            ],
            [
                'nom' => 'Zone Rivière Marahoué',
                'code' => 'MARAH-RIVIERE',
                'description' => 'Galeries forestières le long du fleuve',
                'parc_naturel' => 'Parc National de la Marahoué',
                'superficie_km2' => 400,
                'centre_latitude' => 7.1000,
                'centre_longitude' => -5.8500,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'zone_humide',
            ],

            // ========== PARC NATIONAL DU MONT PÉKO ==========
            [
                'nom' => 'Zone Sommitale Péko',
                'code' => 'PEKO-SOMMET',
                'description' => 'Forêts de montagne, sommet à 1010m',
                'parc_naturel' => 'Parc National du Mont Péko',
                'superficie_km2' => 170,
                'centre_latitude' => 7.0167,
                'centre_longitude' => -7.0167,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'mixte',
            ],

            // ========== PARC NATIONAL DES ÎLES EHOTILÉ ==========
            [
                'nom' => 'Archipel Ehotilé',
                'code' => 'EHOTILE-ILES',
                'description' => 'Ensemble des 6 îles de l\'archipel',
                'parc_naturel' => 'Parc National des Îles Ehotilé',
                'superficie_km2' => 105,
                'centre_latitude' => 5.1500,
                'centre_longitude' => -3.1500,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'zone_humide',
            ],

            // ========== RÉSERVE DE FAUNE D'ABOKOUAMÉKRO ==========
            [
                'nom' => 'Zone Safari Abokouamékro',
                'code' => 'ABOKO-SAFARI',
                'description' => 'Zone de réintroduction de faune',
                'parc_naturel' => 'Réserve de Faune d\'Abokouamékro',
                'superficie_km2' => 120,
                'centre_latitude' => 6.6500,
                'centre_longitude' => -5.0500,
                'niveau_protection' => 'modere',
                'type_ecosysteme' => 'savane',
            ],
            [
                'nom' => 'Zone Tampon Abokouamékro',
                'code' => 'ABOKO-TAMPON',
                'description' => 'Zone périphérique de la réserve',
                'parc_naturel' => 'Réserve de Faune d\'Abokouamékro',
                'superficie_km2' => 84,
                'centre_latitude' => 6.6000,
                'centre_longitude' => -5.1000,
                'niveau_protection' => 'tampon',
                'type_ecosysteme' => 'savane',
            ],

            // ========== RÉSERVE NATURELLE DU MONT NIMBA ==========
            [
                'nom' => 'Zone Sommitale Nimba',
                'code' => 'NIMBA-SOMMET',
                'description' => 'Prairies d\'altitude et forêts montagnardes',
                'parc_naturel' => 'Réserve Naturelle Intégrale du Mont Nimba',
                'superficie_km2' => 50,
                'centre_latitude' => 7.6167,
                'centre_longitude' => -8.4000,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'mixte',
            ],

            // ========== RÉSERVE DE FAUNE DU HAUT BANDAMA ==========
            [
                'nom' => 'Zone Nord Haut Bandama',
                'code' => 'HBAND-NORD',
                'description' => 'Savane boisée du nord de la réserve',
                'parc_naturel' => 'Réserve de Faune du Haut Bandama',
                'superficie_km2' => 500,
                'centre_latitude' => 8.7000,
                'centre_longitude' => -5.2000,
                'niveau_protection' => 'modere',
                'type_ecosysteme' => 'savane',
            ],
            [
                'nom' => 'Zone Rivière Bandama',
                'code' => 'HBAND-RIVIERE',
                'description' => 'Forêts-galeries le long du Bandama',
                'parc_naturel' => 'Réserve de Faune du Haut Bandama',
                'superficie_km2' => 623,
                'centre_latitude' => 8.5000,
                'centre_longitude' => -5.1000,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'zone_humide',
            ],

            // ========== RÉSERVE DE FAUNE DU N'ZO ==========
            [
                'nom' => 'Zone Forestière N\'Zo',
                'code' => 'NZO-FORET',
                'description' => 'Forêt dense humide, corridor écologique',
                'parc_naturel' => 'Réserve de Faune du N\'Zo',
                'superficie_km2' => 950,
                'centre_latitude' => 6.2000,
                'centre_longitude' => -7.5000,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'foret_dense',
            ],

            // ========== FORÊT CLASSÉE DU HAUT-SASSANDRA ==========
            [
                'nom' => 'Zone Centrale Haut-Sassandra',
                'code' => 'HSASS-CENTRE',
                'description' => 'Forêt dense semi-décidue',
                'parc_naturel' => 'Forêt Classée du Haut-Sassandra',
                'superficie_km2' => 1024,
                'centre_latitude' => 6.8500,
                'centre_longitude' => -6.5500,
                'niveau_protection' => 'modere',
                'type_ecosysteme' => 'foret_dense',
            ],

            // ========== RÉSERVE NATURELLE DE LAMTO ==========
            [
                'nom' => 'Station Écologique Lamto',
                'code' => 'LAMTO-ECO',
                'description' => 'Savane guinéenne, station de recherche',
                'parc_naturel' => 'Réserve Scientifique de Lamto',
                'superficie_km2' => 26,
                'centre_latitude' => 6.2167,
                'centre_longitude' => -5.0167,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'savane',
            ],

            // ========== FORÊT DES MARAIS TANOÉ-EHY ==========
            [
                'nom' => 'Marais Tanoé-Ehy',
                'code' => 'TANOE-MARAIS',
                'description' => 'Forêt marécageuse, dernière forêt des marais d\'Afrique de l\'Ouest',
                'parc_naturel' => 'Forêt des Marais Tanoé-Ehy',
                'superficie_km2' => 120,
                'centre_latitude' => 5.1500,
                'centre_longitude' => -2.8500,
                'niveau_protection' => 'strict',
                'type_ecosysteme' => 'zone_humide',
            ],
        ];

        foreach ($zones as $zone) {
            Zone::create($zone);
        }
    }
}
