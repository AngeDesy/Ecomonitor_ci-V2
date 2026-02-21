<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class AnimalSeeder extends Seeder
{
    public function run(): void
    {
        $zones = Zone::all();

        $animaux = [
            // Chimpanzés - Taï
            [
                'nom' => 'Koffi',
                'espece' => 'Chimpanzé',
                'nom_scientifique' => 'Pan troglodytes verus',
                'identifiant_unique' => 'CHIMP-TAI-001',
                'sexe' => 'male',
                'age_estime_annees' => 25,
                'poids_kg' => 52,
                'categorie' => 'mammifere',
                'statut_conservation' => 'EN',
                'type_traceur' => 'collier_gps',
                'numero_traceur' => 'GPS-2024-001',
                'batterie_traceur_pct' => 78,
                'etat_sante' => 'bon',
                'zone_code' => 'TAI-NORD',
                'statut' => 'suivi_actif',
            ],
            [
                'nom' => 'Amara',
                'espece' => 'Chimpanzé',
                'nom_scientifique' => 'Pan troglodytes verus',
                'identifiant_unique' => 'CHIMP-TAI-002',
                'sexe' => 'femelle',
                'age_estime_annees' => 18,
                'poids_kg' => 38,
                'categorie' => 'mammifere',
                'statut_conservation' => 'EN',
                'type_traceur' => 'collier_gps',
                'numero_traceur' => 'GPS-2024-002',
                'batterie_traceur_pct' => 45,
                'etat_sante' => 'bon',
                'zone_code' => 'TAI-NORD',
                'statut' => 'suivi_actif',
            ],
            // Éléphants - Taï
            [
                'nom' => 'Mamadou',
                'espece' => 'Éléphant de forêt',
                'nom_scientifique' => 'Loxodonta cyclotis',
                'identifiant_unique' => 'ELEPH-TAI-001',
                'sexe' => 'male',
                'age_estime_annees' => 35,
                'poids_kg' => 4200,
                'categorie' => 'mammifere',
                'statut_conservation' => 'CR',
                'type_traceur' => 'collier_gps',
                'numero_traceur' => 'GPS-2024-003',
                'batterie_traceur_pct' => 92,
                'etat_sante' => 'bon',
                'zone_code' => 'TAI-SUD',
                'statut' => 'suivi_actif',
            ],
            // Hippopotames pygmées - Taï
            [
                'nom' => 'Yao',
                'espece' => 'Hippopotame pygmée',
                'nom_scientifique' => 'Choeropsis liberiensis',
                'identifiant_unique' => 'HIPPO-TAI-001',
                'sexe' => 'male',
                'age_estime_annees' => 12,
                'poids_kg' => 245,
                'categorie' => 'mammifere',
                'statut_conservation' => 'EN',
                'type_traceur' => 'collier_gps',
                'numero_traceur' => 'GPS-2024-004',
                'batterie_traceur_pct' => 15,
                'etat_sante' => 'bon',
                'zone_code' => 'TAI-SUD',
                'statut' => 'suivi_actif',
                'notes' => 'Batterie du traceur faible, remplacement prévu',
            ],
            // Lions - Comoé
            [
                'nom' => 'Simba',
                'espece' => 'Lion',
                'nom_scientifique' => 'Panthera leo',
                'identifiant_unique' => 'LION-COM-001',
                'sexe' => 'male',
                'age_estime_annees' => 8,
                'poids_kg' => 185,
                'categorie' => 'mammifere',
                'statut_conservation' => 'VU',
                'type_traceur' => 'collier_gps',
                'numero_traceur' => 'GPS-2024-005',
                'batterie_traceur_pct' => 88,
                'etat_sante' => 'bon',
                'zone_code' => 'COM-NORD',
                'statut' => 'suivi_actif',
            ],
            [
                'nom' => 'Nala',
                'espece' => 'Lion',
                'nom_scientifique' => 'Panthera leo',
                'identifiant_unique' => 'LION-COM-002',
                'sexe' => 'femelle',
                'age_estime_annees' => 6,
                'poids_kg' => 125,
                'categorie' => 'mammifere',
                'statut_conservation' => 'VU',
                'type_traceur' => 'collier_gps',
                'numero_traceur' => 'GPS-2024-006',
                'batterie_traceur_pct' => 72,
                'etat_sante' => 'bon',
                'zone_code' => 'COM-NORD',
                'statut' => 'suivi_actif',
            ],
            // Éléphants - Comoé
            [
                'nom' => 'Konan',
                'espece' => 'Éléphant de savane',
                'nom_scientifique' => 'Loxodonta africana',
                'identifiant_unique' => 'ELEPH-COM-001',
                'sexe' => 'male',
                'age_estime_annees' => 40,
                'poids_kg' => 5800,
                'categorie' => 'mammifere',
                'statut_conservation' => 'EN',
                'type_traceur' => 'collier_gps',
                'numero_traceur' => 'GPS-2024-007',
                'batterie_traceur_pct' => 95,
                'etat_sante' => 'bon',
                'zone_code' => 'COM-RIVIERE',
                'statut' => 'suivi_actif',
            ],
            // Buffles - Comoé
            [
                'nom' => null,
                'espece' => 'Buffle d\'Afrique',
                'nom_scientifique' => 'Syncerus caffer',
                'identifiant_unique' => 'BUFF-COM-001',
                'sexe' => 'male',
                'age_estime_annees' => 10,
                'poids_kg' => 750,
                'categorie' => 'mammifere',
                'statut_conservation' => 'NT',
                'type_traceur' => 'collier_gps',
                'numero_traceur' => 'GPS-2024-008',
                'batterie_traceur_pct' => 67,
                'etat_sante' => 'moyen',
                'zone_code' => 'COM-NORD',
                'statut' => 'suivi_actif',
                'notes_sante' => 'Légère boiterie observée',
            ],
            // Singes - Banco
            [
                'nom' => 'Coco',
                'espece' => 'Cercopithèque',
                'nom_scientifique' => 'Cercopithecus petaurista',
                'identifiant_unique' => 'CERCO-BAN-001',
                'sexe' => 'male',
                'age_estime_annees' => 5,
                'poids_kg' => 4.5,
                'categorie' => 'mammifere',
                'statut_conservation' => 'LC',
                'type_traceur' => 'puce_rfid',
                'numero_traceur' => 'RFID-2024-001',
                'batterie_traceur_pct' => null,
                'etat_sante' => 'bon',
                'zone_code' => 'BANCO-CENTRE',
                'statut' => 'suivi_actif',
            ],
        ];

        foreach ($animaux as $animalData) {
            $zoneCode = $animalData['zone_code'];
            unset($animalData['zone_code']);

            $zone = $zones->firstWhere('code', $zoneCode);
            $animalData['zone_principale_id'] = $zone?->id;
            $animalData['date_pose_traceur'] = now()->subMonths(rand(1, 12));

            Animal::create($animalData);
        }
    }
}
