<?php

namespace App\Services;

use App\Models\Alerte;
use App\Models\Mesure;
use App\Models\Notification;
use App\Models\SeuilAlerte;
use App\Models\Station;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class AlerteDetectionService
{
    /**
     * Analyse une mesure et génère des alertes si nécessaire
     */
    public function analyserMesure(Mesure $mesure): array
    {
        $alertes = [];
        $station = $mesure->station;

        // Récupérer les seuils applicables (globaux + zone)
        $seuils = $this->getSeuilsApplicables($station->zone_id);

        // Liste des paramètres à analyser
        $parametres = [
            'temperature_air',
            'humidite_air',
            'pression_atmospherique',
            'vitesse_vent',
            'pm25',
            'pm10',
            'co2',
            'co',
            'no2',
            'o3',
            'temperature_eau',
            'ph_eau',
            'oxygene_dissous',
            'turbidite',
            'temperature_sol',
            'humidite_sol',
            'niveau_sonore_db',
        ];

        foreach ($parametres as $parametre) {
            $valeur = $mesure->$parametre;

            if ($valeur === null) {
                continue;
            }

            $seuil = $seuils->firstWhere('parametre', $parametre);

            if (!$seuil) {
                continue;
            }

            $niveau = $seuil->evaluerNiveau($valeur);

            if ($niveau !== null) {
                $alerte = $this->creerAlerte($mesure, $station, $seuil, $parametre, $valeur, $niveau);
                if ($alerte) {
                    $alertes[] = $alerte;
                }
            }
        }

        // Analyse IA avancée
        $alertesIA = $this->analyseIAAvancee($mesure, $station);
        $alertes = array_merge($alertes, $alertesIA);

        return $alertes;
    }

    /**
     * Récupère les seuils applicables pour une zone
     */
    private function getSeuilsApplicables(?int $zoneId): Collection
    {
        return SeuilAlerte::actif()
            ->where(function ($query) use ($zoneId) {
                $query->whereNull('zone_id');
                if ($zoneId) {
                    $query->orWhere('zone_id', $zoneId);
                }
            })
            ->get()
            ->groupBy('parametre')
            ->map(function ($seuils) {
                // Prioriser le seuil spécifique à la zone
                return $seuils->sortByDesc('zone_id')->first();
            });
    }

    /**
     * Crée une alerte
     */
    private function creerAlerte(
        Mesure $mesure,
        Station $station,
        SeuilAlerte $seuil,
        string $parametre,
        float $valeur,
        string $niveau
    ): ?Alerte {
        // Vérifier s'il n'y a pas déjà une alerte similaire récente
        $alerteExistante = Alerte::where('station_id', $station->id)
            ->where('parametre_concerne', $parametre)
            ->where('niveau', $niveau)
            ->whereIn('statut', ['nouvelle', 'vue', 'en_cours'])
            ->where('date_detection', '>=', now()->subMinutes($seuil->duree_confirmation_minutes))
            ->first();

        if ($alerteExistante) {
            // Mettre à jour les données de l'alerte existante
            $alerteExistante->update([
                'valeur_declencheur' => $valeur,
                'mesure_id' => $mesure->id,
            ]);
            return null;
        }

        $titre = $this->genererTitreAlerte($parametre, $niveau, $valeur, $seuil->unite);
        $description = $this->genererDescriptionAlerte($parametre, $niveau, $valeur, $seuil, $station);

        $alerte = Alerte::create([
            'code_alerte' => Alerte::genererCodeAlerte('environnementale'),
            'titre' => $titre,
            'description' => $description,
            'type' => 'environnementale',
            'niveau' => $niveau,
            'statut' => 'nouvelle',
            'zone_id' => $station->zone_id,
            'station_id' => $station->id,
            'latitude' => $station->latitude,
            'longitude' => $station->longitude,
            'mesure_id' => $mesure->id,
            'seuil_alerte_id' => $seuil->id,
            'parametre_concerne' => $parametre,
            'valeur_declencheur' => $valeur,
            'seuil_depasse' => $this->getSeuilDepasse($seuil, $niveau, $valeur),
            'source_detection' => 'capteur',
            'date_detection' => now(),
            'donnees_contexte' => [
                'station_nom' => $station->nom,
                'zone_nom' => $station->zone?->nom,
                'unite' => $seuil->unite,
                'actions_recommandees' => $seuil->actions_recommandees,
            ],
        ]);

        // Envoyer des notifications
        $this->notifierAlerte($alerte);

        Log::info('Alerte créée', [
            'code' => $alerte->code_alerte,
            'type' => $alerte->type,
            'niveau' => $alerte->niveau,
            'station' => $station->code_station,
        ]);

        return $alerte;
    }

    /**
     * Analyse IA avancée pour détecter des patterns
     */
    private function analyseIAAvancee(Mesure $mesure, Station $station): array
    {
        $alertes = [];

        // Détection de feu de forêt (combinaison de facteurs)
        if ($this->detecterRisqueFeu($mesure)) {
            $alertes[] = $this->creerAlerteFeu($mesure, $station);
        }

        // Détection de pollution anormale
        if ($this->detecterPollutionAnormale($mesure, $station)) {
            $alertes[] = $this->creerAlertePollution($mesure, $station);
        }

        // Détection de conditions météo dangereuses
        if ($this->detecterMeteoDangereuse($mesure)) {
            $alertes[] = $this->creerAlerteMeteo($mesure, $station);
        }

        return array_filter($alertes);
    }

    /**
     * Détecte un risque de feu de forêt
     */
    private function detecterRisqueFeu(Mesure $mesure): bool
    {
        $temperature = $mesure->temperature_air;
        $humidite = $mesure->humidite_air;
        $vent = $mesure->vitesse_vent;
        $co = $mesure->co;

        if ($temperature === null || $humidite === null) {
            return false;
        }

        // Indice de risque simple
        $risque = 0;

        if ($temperature > 35) $risque += 2;
        elseif ($temperature > 30) $risque += 1;

        if ($humidite < 20) $risque += 2;
        elseif ($humidite < 40) $risque += 1;

        if ($vent !== null && $vent > 30) $risque += 1;
        if ($co !== null && $co > 10) $risque += 2; // Fumée détectée

        return $risque >= 4;
    }

    /**
     * Crée une alerte feu
     */
    private function creerAlerteFeu(Mesure $mesure, Station $station): ?Alerte
    {
        $alerteExistante = Alerte::where('station_id', $station->id)
            ->where('type', 'environnementale')
            ->where('titre', 'like', '%feu%')
            ->whereIn('statut', ['nouvelle', 'vue', 'en_cours'])
            ->where('date_detection', '>=', now()->subHours(2))
            ->first();

        if ($alerteExistante) {
            return null;
        }

        return Alerte::create([
            'code_alerte' => Alerte::genererCodeAlerte('environnementale'),
            'titre' => '🔥 Risque de feu de forêt détecté',
            'description' => sprintf(
                "Conditions propices à un incendie détectées à la station %s. " .
                    "Température: %.1f°C, Humidité: %.1f%%, Vent: %.1f km/h. " .
                    "Vérification immédiate recommandée.",
                $station->nom,
                $mesure->temperature_air,
                $mesure->humidite_air,
                $mesure->vitesse_vent ?? 0
            ),
            'type' => 'environnementale',
            'niveau' => 'critique',
            'statut' => 'nouvelle',
            'zone_id' => $station->zone_id,
            'station_id' => $station->id,
            'latitude' => $station->latitude,
            'longitude' => $station->longitude,
            'mesure_id' => $mesure->id,
            'source_detection' => 'ia',
            'score_confiance_ia' => 85,
            'date_detection' => now(),
            'donnees_contexte' => [
                'temperature' => $mesure->temperature_air,
                'humidite' => $mesure->humidite_air,
                'vent' => $mesure->vitesse_vent,
                'co' => $mesure->co,
            ],
        ]);
    }

    /**
     * Détecte une pollution anormale
     */
    private function detecterPollutionAnormale(Mesure $mesure, Station $station): bool
    {
        // Comparer avec la moyenne des dernières 24h
        $moyennes = Mesure::where('station_id', $station->id)
            ->where('date_mesure', '>=', now()->subHours(24))
            ->selectRaw('AVG(pm25) as avg_pm25, AVG(pm10) as avg_pm10, AVG(co2) as avg_co2')
            ->first();

        if (!$moyennes->avg_pm25) {
            return false;
        }

        // Détecter une augmentation brutale (> 200%)
        if ($mesure->pm25 !== null && $moyennes->avg_pm25 > 0) {
            if ($mesure->pm25 > $moyennes->avg_pm25 * 3) {
                return true;
            }
        }

        if ($mesure->co2 !== null && $moyennes->avg_co2 > 0) {
            if ($mesure->co2 > $moyennes->avg_co2 * 2) {
                return true;
            }
        }

        return false;
    }

    /**
     * Crée une alerte pollution
     */
    private function creerAlertePollution(Mesure $mesure, Station $station): ?Alerte
    {
        return Alerte::create([
            'code_alerte' => Alerte::genererCodeAlerte('environnementale'),
            'titre' => '⚠️ Pic de pollution détecté',
            'description' => sprintf(
                "Augmentation anormale des niveaux de pollution à la station %s. " .
                    "PM2.5: %.1f µg/m³, PM10: %.1f µg/m³, CO2: %.0f ppm. " .
                    "Enquête recommandée pour identifier la source.",
                $station->nom,
                $mesure->pm25 ?? 0,
                $mesure->pm10 ?? 0,
                $mesure->co2 ?? 0
            ),
            'type' => 'environnementale',
            'niveau' => 'alerte',
            'statut' => 'nouvelle',
            'zone_id' => $station->zone_id,
            'station_id' => $station->id,
            'latitude' => $station->latitude,
            'longitude' => $station->longitude,
            'mesure_id' => $mesure->id,
            'source_detection' => 'ia',
            'score_confiance_ia' => 78,
            'date_detection' => now(),
        ]);
    }

    /**
     * Détecte des conditions météo dangereuses
     */
    private function detecterMeteoDangereuse(Mesure $mesure): bool
    {
        // Tempête (vent > 80 km/h)
        if ($mesure->vitesse_vent !== null && $mesure->vitesse_vent > 80) {
            return true;
        }

        // Précipitations intenses (> 50mm)
        if ($mesure->precipitation !== null && $mesure->precipitation > 50) {
            return true;
        }

        return false;
    }

    /**
     * Crée une alerte météo
     */
    private function creerAlerteMeteo(Mesure $mesure, Station $station): ?Alerte
    {
        $titre = $mesure->vitesse_vent > 80
            ? '🌪️ Tempête détectée'
            : '🌧️ Précipitations intenses';

        return Alerte::create([
            'code_alerte' => Alerte::genererCodeAlerte('meteo'),
            'titre' => $titre,
            'description' => sprintf(
                "Conditions météorologiques dangereuses à la station %s. " .
                    "Vent: %.1f km/h, Précipitations: %.1f mm. " .
                    "Mise à l'abri du personnel recommandée.",
                $station->nom,
                $mesure->vitesse_vent ?? 0,
                $mesure->precipitation ?? 0
            ),
            'type' => 'meteo',
            'niveau' => 'alerte',
            'statut' => 'nouvelle',
            'zone_id' => $station->zone_id,
            'station_id' => $station->id,
            'latitude' => $station->latitude,
            'longitude' => $station->longitude,
            'mesure_id' => $mesure->id,
            'source_detection' => 'ia',
            'score_confiance_ia' => 95,
            'date_detection' => now(),
        ]);
    }

    /**
     * Crée une alerte équipement
     */
    public function creerAlerteEquipement(Station $station, ?string $erreur = null): Alerte
    {
        $description = "La station {$station->nom} ({$station->code_station}) signale un problème. ";

        if ($station->niveau_batterie !== null && $station->niveau_batterie < 15) {
            $description .= "Niveau de batterie critique: {$station->niveau_batterie}%. ";
        }

        if ($erreur) {
            $description .= "Erreur: {$erreur}";
        }

        $alerte = Alerte::create([
            'code_alerte' => Alerte::genererCodeAlerte('equipement'),
            'titre' => "⚙️ Problème station {$station->code_station}",
            'description' => $description,
            'type' => 'equipement',
            'niveau' => $station->statut === 'hors_service' ? 'critique' : 'attention',
            'statut' => 'nouvelle',
            'zone_id' => $station->zone_id,
            'station_id' => $station->id,
            'latitude' => $station->latitude,
            'longitude' => $station->longitude,
            'source_detection' => 'systeme',
            'date_detection' => now(),
            'donnees_contexte' => [
                'niveau_batterie' => $station->niveau_batterie,
                'statut' => $station->statut,
                'erreur' => $erreur,
            ],
        ]);

        $this->notifierAlerte($alerte);

        return $alerte;
    }

    /**
     * Génère un titre d'alerte
     */
    private function genererTitreAlerte(string $parametre, string $niveau, float $valeur, string $unite): string
    {
        $labels = [
            'temperature_air' => 'Température air',
            'humidite_air' => 'Humidité air',
            'pm25' => 'PM2.5',
            'pm10' => 'PM10',
            'co2' => 'CO2',
            'co' => 'CO',
            'ph_eau' => 'pH eau',
            'oxygene_dissous' => 'Oxygène dissous',
        ];

        $emojis = [
            'info' => 'ℹ️',
            'attention' => '⚠️',
            'alerte' => '🚨',
            'critique' => '🔴',
        ];

        $label = $labels[$parametre] ?? $parametre;
        $emoji = $emojis[$niveau] ?? '⚠️';

        return "{$emoji} {$label}: {$valeur} {$unite}";
    }

    /**
     * Génère une description d'alerte
     */
    private function genererDescriptionAlerte(
        string $parametre,
        string $niveau,
        float $valeur,
        SeuilAlerte $seuil,
        Station $station
    ): string {
        return sprintf(
            "Le paramètre %s a atteint un niveau %s à la station %s. " .
                "Valeur mesurée: %.2f %s. %s",
            $seuil->nom,
            $niveau,
            $station->nom,
            $valeur,
            $seuil->unite,
            $seuil->actions_recommandees ?? ''
        );
    }

    /**
     * Récupère le seuil dépassé
     */
    private function getSeuilDepasse(SeuilAlerte $seuil, string $niveau, float $valeur): ?float
    {
        $seuilMin = $seuil->{"seuil_{$niveau}_min"};
        $seuilMax = $seuil->{"seuil_{$niveau}_max"};

        if ($seuilMin !== null && $valeur < $seuilMin) {
            return $seuilMin;
        }
        if ($seuilMax !== null && $valeur > $seuilMax) {
            return $seuilMax;
        }

        return null;
    }

    /**
     * Envoie des notifications pour une alerte
     */
    private function notifierAlerte(Alerte $alerte): void
    {
        // Récupérer les utilisateurs à notifier selon le niveau
        $users = $this->getUtilisateursANotifier($alerte);

        foreach ($users as $user) {
            $canaux = ['app'];

            if ($alerte->niveau === 'critique') {
                $canaux[] = 'sms';
                $canaux[] = 'push';
            } elseif ($alerte->niveau === 'alerte') {
                $canaux[] = 'email';
            }

            Notification::creerDepuisAlerte($alerte, $user, $canaux);
        }
    }

    /**
     * Récupère les utilisateurs à notifier
     */
    private function getUtilisateursANotifier(Alerte $alerte): Collection
    {
        // Pour l'instant, notifier tous les utilisateurs
        // À améliorer avec un système de rôles/permissions
        return User::all();
    }
}
