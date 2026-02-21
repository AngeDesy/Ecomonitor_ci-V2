<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    public function run(): void
    {
        $zones = Zone::all();

        $agents = [
            [
                'matricule' => 'ECO2-001',
                'nom' => 'Kouassi',
                'prenom' => 'Jean-Baptiste',
                'telephone' => '+225 07 12 34 56 78',
                'telephone_urgence' => '+225 07 00 00 00 01',
                'role' => 'superviseur',
                'grade' => 'responsable_zone',
                'statut' => 'actif',
                'disponible_urgence' => true,
                'competences' => ['gestion_alertes', 'coordination', 'formation'],
                'numero_radio' => 'RADIO-001',
                'date_embauche' => '2020-03-15',
            ],
            [
                'matricule' => 'ECO2-002',
                'nom' => 'Traoré',
                'prenom' => 'Aminata',
                'telephone' => '+225 05 98 76 54 32',
                'telephone_urgence' => '+225 05 00 00 00 02',
                'role' => 'technicien',
                'grade' => 'agent',
                'statut' => 'actif',
                'disponible_urgence' => true,
                'competences' => ['maintenance_iot', 'electronique', 'reseaux'],
                'numero_radio' => 'RADIO-002',
                'date_embauche' => '2021-06-01',
            ],
            [
                'matricule' => 'ECO2-003',
                'nom' => 'Diallo',
                'prenom' => 'Mamadou',
                'telephone' => '+225 01 23 45 67 89',
                'telephone_urgence' => '+225 01 00 00 00 03',
                'role' => 'garde_forestier',
                'grade' => 'chef_equipe',
                'statut' => 'actif',
                'disponible_urgence' => true,
                'competences' => ['surveillance_faune', 'anti_braconnage', 'pistage'],
                'numero_radio' => 'RADIO-003',
                'date_embauche' => '2019-01-10',
            ],
            [
                'matricule' => 'ECO2-004',
                'nom' => 'Koné',
                'prenom' => 'Fatou',
                'telephone' => '+225 07 11 22 33 44',
                'role' => 'chercheur',
                'grade' => 'agent',
                'statut' => 'actif',
                'disponible_urgence' => false,
                'competences' => ['analyse_donnees', 'ecologie', 'statistiques'],
                'date_embauche' => '2022-09-01',
            ],
            [
                'matricule' => 'ECO2-005',
                'nom' => 'Yao',
                'prenom' => 'Serge',
                'telephone' => '+225 05 55 66 77 88',
                'telephone_urgence' => '+225 05 00 00 00 05',
                'role' => 'technicien',
                'grade' => 'agent',
                'statut' => 'actif',
                'disponible_urgence' => true,
                'competences' => ['installation_capteurs', 'gps', 'trackers'],
                'numero_radio' => 'RADIO-005',
                'date_embauche' => '2021-11-15',
            ],
            [
                'matricule' => 'ECO2-006',
                'nom' => 'Bamba',
                'prenom' => 'Oumar',
                'telephone' => '+225 01 99 88 77 66',
                'telephone_urgence' => '+225 01 00 00 00 06',
                'role' => 'garde_forestier',
                'grade' => 'agent',
                'statut' => 'mission',
                'disponible_urgence' => true,
                'competences' => ['anti_braconnage', 'armes', 'survie'],
                'numero_radio' => 'RADIO-006',
                'date_embauche' => '2020-07-20',
            ],
            [
                'matricule' => 'ECO2-007',
                'nom' => 'Coulibaly',
                'prenom' => 'Awa',
                'telephone' => '+225 07 44 55 66 77',
                'telephone_urgence' => '+225 07 00 00 00 07',
                'role' => 'coordinateur',
                'grade' => 'directeur',
                'statut' => 'actif',
                'disponible_urgence' => true,
                'competences' => ['management', 'coordination', 'planification'],
                'numero_radio' => 'RADIO-007',
                'date_embauche' => '2018-02-01',
            ],
            [
                'matricule' => 'ECO2-008',
                'nom' => 'N\'Guessan',
                'prenom' => 'Koffi',
                'telephone' => '+225 05 33 22 11 00',
                'role' => 'veterinaire',
                'grade' => 'agent',
                'statut' => 'conge',
                'disponible_urgence' => false,
                'competences' => ['soins_animaux', 'chirurgie', 'pharmacologie'],
                'date_embauche' => '2021-04-01',
            ],
        ];

        foreach ($agents as $index => $agentData) {
            // Créer un utilisateur pour chaque agent
            $user = User::create([
                'name' => $agentData['prenom'] . ' ' . $agentData['nom'],
                'email' => strtolower(substr($agentData['prenom'], 0, 1) . '.' . $agentData['nom']) . '@eco2.ci',
                'password' => bcrypt('password'),
            ]);

            // Assigner une zone aléatoire
            $zone = $zones->isNotEmpty() ? $zones->random() : null;

            Agent::create([
                'user_id' => $user->id,
                'matricule' => $agentData['matricule'],
                'nom' => $agentData['nom'],
                'prenom' => $agentData['prenom'],
                'telephone' => $agentData['telephone'],
                'telephone_urgence' => $agentData['telephone_urgence'] ?? null,
                'zone_principale_id' => $zone?->id,
                'role' => $agentData['role'],
                'grade' => $agentData['grade'],
                'statut' => $agentData['statut'],
                'disponible_urgence' => $agentData['disponible_urgence'],
                'competences' => $agentData['competences'],
                'numero_radio' => $agentData['numero_radio'] ?? null,
                'date_embauche' => $agentData['date_embauche'],
                'localisation_active' => $index < 4, // 4 premiers agents avec localisation active
            ]);
        }
    }
}
