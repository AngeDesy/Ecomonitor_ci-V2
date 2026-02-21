<?php

namespace App\Services;

use App\Models\Alerte;
use App\Models\Animal;
use App\Models\Notification;
use App\Models\Position;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class GeoSurveillanceService
{
    /**
     * Analyse une nouvelle position d'animal
     */
    public function analyserPosition(Position $position): array
    {
        $alertes = [];
        $animal = $position->animal;

        // Déterminer la zone actuelle
        $zone = $this->determinerZone($position);

        if ($zone) {
            $position->update(['zone_id' => $zone->id]);
        }

        // Vérifier si l'animal est hors de sa zone habituelle
        if ($this->estHorsZoneHabituelle($position, $animal)) {
            $position->update(['hors_zone_habituelle' => true]);
            $alerte = $this->creerAlerteHorsZone($position, $animal);
            if ($alerte) {
                $alertes[] = $alerte;
            }
        }

        // Vérifier si l'animal est dans une zone dangereuse
        if ($this->estDansZoneDangereuse($position)) {
            $position->update(['zone_dangereuse' => true]);
            $alerte = $this->creerAlerteZoneDangereuse($position, $animal);
            if ($alerte) {
                $alertes[] = $alerte;
            }
        }

        // Détecter des comportements anormaux
        $alerteComportement = $this->detecterComportementAnormal($position, $animal);
        if ($alerteComportement) {
            $alertes[] = $alerteComportement;
        }

        // Vérifier la batterie du traceur
        if ($position->niveau_batterie_traceur !== null && $position->niveau_batterie_traceur < 20) {
            $alerte = $this->creerAlerteBatterieFaible($position, $animal);
            if ($alerte) {
                $alertes[] = $alerte;
            }
        }

        return array_filter($alertes);
    }

    /**
     * Détermine dans quelle zone se trouve la position
     */
    public function determinerZone(Position $position): ?Zone
    {
        $zones = Zone::actif()->get();

        foreach ($zones as $zone) {
            if ($this->pointDansZone($position->latitude, $position->longitude, $zone)) {
                return $zone;
            }
        }

        return null;
    }

    /**
     * Vérifie si un point est dans une zone (algorithme point-in-polygon simplifié)
     */
    private function pointDansZone(float $lat, float $lon, Zone $zone): bool
    {
        if (!$zone->coordonnees_polygone) {
            // Si pas de polygone, vérifier avec le centre et une distance approximative
            if ($zone->centre_latitude && $zone->centre_longitude) {
                $distance = $this->calculerDistance(
                    $lat,
                    $lon,
                    $zone->centre_latitude,
                    $zone->centre_longitude
                );
                // Approximation: rayon basé sur la superficie
                $rayonKm = $zone->superficie_km2 ? sqrt($zone->superficie_km2 / M_PI) : 10;
                return $distance <= $rayonKm * 1000;
            }
            return false;
        }

        // Algorithme Ray-casting pour point-in-polygon
        $polygon = $zone->coordonnees_polygone;

        if (isset($polygon['coordinates'])) {
            // Format GeoJSON
            $coordinates = $polygon['coordinates'][0] ?? [];
        } else {
            // Format simple [[lat, lon], ...]
            $coordinates = $polygon;
        }

        if (count($coordinates) < 3) {
            return false;
        }

        return $this->raycastingPointInPolygon($lat, $lon, $coordinates);
    }

    /**
     * Algorithme Ray-casting pour vérifier si un point est dans un polygone
     */
    private function raycastingPointInPolygon(float $lat, float $lon, array $polygon): bool
    {
        $n = count($polygon);
        $inside = false;

        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            $xi = $polygon[$i][1] ?? $polygon[$i]['lng'] ?? 0; // longitude
            $yi = $polygon[$i][0] ?? $polygon[$i]['lat'] ?? 0; // latitude
            $xj = $polygon[$j][1] ?? $polygon[$j]['lng'] ?? 0;
            $yj = $polygon[$j][0] ?? $polygon[$j]['lat'] ?? 0;

            if ((($yi > $lat) !== ($yj > $lat)) &&
                ($lon < ($xj - $xi) * ($lat - $yi) / ($yj - $yi) + $xi)
            ) {
                $inside = !$inside;
            }
        }

        return $inside;
    }

    /**
     * Vérifie si l'animal est hors de sa zone habituelle
     */
    private function estHorsZoneHabituelle(Position $position, Animal $animal): bool
    {
        if (!$animal->zone_principale_id) {
            return false;
        }

        // L'animal est hors zone si sa position actuelle n'est pas dans sa zone principale
        return $position->zone_id !== $animal->zone_principale_id;
    }

    /**
     * Vérifie si la position est dans une zone dangereuse
     */
    private function estDansZoneDangereuse(Position $position): bool
    {
        // Définir les zones dangereuses (limites du parc, zones de braconnage connues)
        $zonesDangereuses = $this->getZonesDangereuses();

        foreach ($zonesDangereuses as $zoneDangereuse) {
            $distance = $this->calculerDistance(
                $position->latitude,
                $position->longitude,
                $zoneDangereuse['latitude'],
                $zoneDangereuse['longitude']
            );

            if ($distance <= $zoneDangereuse['rayon_m']) {
                return true;
            }
        }

        // Vérifier la proximité avec les limites du parc (< 500m)
        if ($this->estProcheLimitesParc($position)) {
            return true;
        }

        return false;
    }

    /**
     * Récupère les zones dangereuses connues
     */
    private function getZonesDangereuses(): array
    {
        // À terme, récupérer depuis la base de données
        // Pour l'instant, retourner un tableau vide
        return [];
    }

    /**
     * Vérifie si la position est proche des limites du parc
     */
    private function estProcheLimitesParc(Position $position): bool
    {
        // Vérifier si l'animal est à moins de 500m d'une zone de type "tampon"
        $zonesTampon = Zone::where('niveau_protection', 'tampon')->actif()->get();

        foreach ($zonesTampon as $zone) {
            if ($this->pointDansZone($position->latitude, $position->longitude, $zone)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Détecte des comportements anormaux basés sur les positions
     */
    private function detecterComportementAnormal(Position $position, Animal $animal): ?Alerte
    {
        // Récupérer les dernières positions
        $dernieresPositions = Position::where('animal_id', $animal->id)
            ->where('date_position', '>=', now()->subHours(24))
            ->orderBy('date_position', 'desc')
            ->limit(50)
            ->get();

        if ($dernieresPositions->count() < 5) {
            return null;
        }

        // Détecter immobilité prolongée (aucun mouvement > 6h)
        $immobile = $this->detecterImmobilite($dernieresPositions);
        if ($immobile) {
            return $this->creerAlerteImmobilite($position, $animal);
        }

        // Détecter déplacement rapide anormal (fuite)
        if ($position->vitesse_kmh !== null && $position->vitesse_kmh > $this->getVitesseMaxNormale($animal)) {
            return $this->creerAlerteFuite($position, $animal);
        }

        return null;
    }

    /**
     * Détecte une immobilité prolongée
     */
    private function detecterImmobilite(Collection $positions): bool
    {
        if ($positions->count() < 10) {
            return false;
        }

        $premiere = $positions->last();
        $derniere = $positions->first();

        // Vérifier si les positions couvrent au moins 6 heures
        $dureeHeures = $premiere->date_position->diffInHours($derniere->date_position);
        if ($dureeHeures < 6) {
            return false;
        }

        // Calculer la distance totale parcourue
        $distanceTotale = $positions->sum('distance_depuis_precedent_m') ?? 0;

        // Si moins de 50m parcourus en 6h+, c'est suspect
        return $distanceTotale < 50;
    }

    /**
     * Retourne la vitesse maximale normale pour une espèce
     */
    private function getVitesseMaxNormale(Animal $animal): float
    {
        // Vitesses maximales approximatives par catégorie (km/h)
        $vitessesMax = [
            'mammifere' => 40,
            'oiseau' => 60,
            'reptile' => 15,
            'amphibien' => 10,
            'poisson' => 30,
            'insecte' => 20,
        ];

        return $vitessesMax[$animal->categorie] ?? 30;
    }

    /**
     * Crée une alerte animal hors zone
     */
    private function creerAlerteHorsZone(Position $position, Animal $animal): ?Alerte
    {
        // Vérifier s'il n'y a pas déjà une alerte similaire
        $alerteExistante = Alerte::where('animal_id', $animal->id)
            ->where('type', 'animale')
            ->where('titre', 'like', '%hors zone%')
            ->whereIn('statut', ['nouvelle', 'vue', 'en_cours'])
            ->where('date_detection', '>=', now()->subHours(6))
            ->first();

        if ($alerteExistante) {
            return null;
        }

        $alerte = Alerte::create([
            'code_alerte' => Alerte::genererCodeAlerte('animale'),
            'titre' => "🦁 {$animal->espece} hors zone habituelle",
            'description' => sprintf(
                "L'animal %s (%s) a été détecté hors de sa zone habituelle. " .
                    "Position actuelle: %.6f, %.6f. " .
                    "Surveillance renforcée recommandée.",
                $animal->nom ?? $animal->identifiant_unique,
                $animal->espece,
                $position->latitude,
                $position->longitude
            ),
            'type' => 'animale',
            'niveau' => $animal->estEnDanger() ? 'alerte' : 'attention',
            'statut' => 'nouvelle',
            'zone_id' => $position->zone_id,
            'latitude' => $position->latitude,
            'longitude' => $position->longitude,
            'animal_id' => $animal->id,
            'source_detection' => 'ia',
            'score_confiance_ia' => 90,
            'date_detection' => now(),
            'donnees_contexte' => [
                'zone_habituelle_id' => $animal->zone_principale_id,
                'zone_actuelle_id' => $position->zone_id,
                'distance_zone_habituelle' => $this->calculerDistanceZoneHabituelle($position, $animal),
            ],
        ]);

        $this->notifierAlerteAnimale($alerte, $animal);

        return $alerte;
    }

    /**
     * Crée une alerte zone dangereuse
     */
    private function creerAlerteZoneDangereuse(Position $position, Animal $animal): ?Alerte
    {
        $alerteExistante = Alerte::where('animal_id', $animal->id)
            ->where('type', 'securite')
            ->whereIn('statut', ['nouvelle', 'vue', 'en_cours'])
            ->where('date_detection', '>=', now()->subHours(2))
            ->first();

        if ($alerteExistante) {
            return null;
        }

        $alerte = Alerte::create([
            'code_alerte' => Alerte::genererCodeAlerte('securite'),
            'titre' => "⚠️ {$animal->espece} en zone à risque",
            'description' => sprintf(
                "ATTENTION: L'animal %s (%s) est entré dans une zone à risque " .
                    "(proximité limites du parc ou zone de braconnage connue). " .
                    "Intervention immédiate recommandée. Position: %.6f, %.6f",
                $animal->nom ?? $animal->identifiant_unique,
                $animal->espece,
                $position->latitude,
                $position->longitude
            ),
            'type' => 'securite',
            'niveau' => 'critique',
            'statut' => 'nouvelle',
            'zone_id' => $position->zone_id,
            'latitude' => $position->latitude,
            'longitude' => $position->longitude,
            'animal_id' => $animal->id,
            'source_detection' => 'ia',
            'score_confiance_ia' => 95,
            'date_detection' => now(),
        ]);

        $this->notifierAlerteAnimale($alerte, $animal, true);

        return $alerte;
    }

    /**
     * Crée une alerte immobilité
     */
    private function creerAlerteImmobilite(Position $position, Animal $animal): ?Alerte
    {
        $alerteExistante = Alerte::where('animal_id', $animal->id)
            ->where('titre', 'like', '%immobile%')
            ->whereIn('statut', ['nouvelle', 'vue', 'en_cours'])
            ->where('date_detection', '>=', now()->subHours(12))
            ->first();

        if ($alerteExistante) {
            return null;
        }

        return Alerte::create([
            'code_alerte' => Alerte::genererCodeAlerte('sante_animale'),
            'titre' => "🏥 {$animal->espece} immobile depuis +6h",
            'description' => sprintf(
                "L'animal %s (%s) n'a pas bougé depuis plus de 6 heures. " .
                    "Cela peut indiquer un problème de santé ou un piège. " .
                    "Vérification sur site recommandée. Position: %.6f, %.6f",
                $animal->nom ?? $animal->identifiant_unique,
                $animal->espece,
                $position->latitude,
                $position->longitude
            ),
            'type' => 'sante_animale',
            'niveau' => 'alerte',
            'statut' => 'nouvelle',
            'zone_id' => $position->zone_id,
            'latitude' => $position->latitude,
            'longitude' => $position->longitude,
            'animal_id' => $animal->id,
            'source_detection' => 'ia',
            'score_confiance_ia' => 75,
            'date_detection' => now(),
        ]);
    }

    /**
     * Crée une alerte fuite
     */
    private function creerAlerteFuite(Position $position, Animal $animal): ?Alerte
    {
        return Alerte::create([
            'code_alerte' => Alerte::genererCodeAlerte('securite'),
            'titre' => "🏃 {$animal->espece} en fuite rapide",
            'description' => sprintf(
                "L'animal %s (%s) se déplace à une vitesse anormalement élevée (%.1f km/h). " .
                    "Cela peut indiquer une fuite face à un prédateur ou braconnier. " .
                    "Position: %.6f, %.6f",
                $animal->nom ?? $animal->identifiant_unique,
                $animal->espece,
                $position->vitesse_kmh,
                $position->latitude,
                $position->longitude
            ),
            'type' => 'securite',
            'niveau' => 'alerte',
            'statut' => 'nouvelle',
            'zone_id' => $position->zone_id,
            'latitude' => $position->latitude,
            'longitude' => $position->longitude,
            'animal_id' => $animal->id,
            'source_detection' => 'ia',
            'score_confiance_ia' => 70,
            'date_detection' => now(),
            'donnees_contexte' => [
                'vitesse_kmh' => $position->vitesse_kmh,
                'direction' => $position->direction_degres,
            ],
        ]);
    }

    /**
     * Crée une alerte batterie faible
     */
    private function creerAlerteBatterieFaible(Position $position, Animal $animal): ?Alerte
    {
        $alerteExistante = Alerte::where('animal_id', $animal->id)
            ->where('type', 'equipement')
            ->where('titre', 'like', '%batterie%')
            ->whereIn('statut', ['nouvelle', 'vue', 'en_cours'])
            ->where('date_detection', '>=', now()->subDays(1))
            ->first();

        if ($alerteExistante) {
            return null;
        }

        return Alerte::create([
            'code_alerte' => Alerte::genererCodeAlerte('equipement'),
            'titre' => "🔋 Batterie traceur faible - {$animal->identifiant_unique}",
            'description' => sprintf(
                "Le traceur de l'animal %s (%s) a une batterie faible: %d%%. " .
                    "Planifier le remplacement ou la recharge.",
                $animal->nom ?? $animal->identifiant_unique,
                $animal->espece,
                $position->niveau_batterie_traceur
            ),
            'type' => 'equipement',
            'niveau' => 'attention',
            'statut' => 'nouvelle',
            'zone_id' => $position->zone_id,
            'latitude' => $position->latitude,
            'longitude' => $position->longitude,
            'animal_id' => $animal->id,
            'source_detection' => 'systeme',
            'date_detection' => now(),
            'donnees_contexte' => [
                'niveau_batterie' => $position->niveau_batterie_traceur,
            ],
        ]);
    }

    /**
     * Calcule la distance en mètres entre deux points (Haversine)
     */
    private function calculerDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $rayonTerre = 6371000; // mètres

        $lat1Rad = deg2rad($lat1);
        $lat2Rad = deg2rad($lat2);
        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLon = deg2rad($lon2 - $lon1);

        $a = sin($deltaLat / 2) ** 2 +
            cos($lat1Rad) * cos($lat2Rad) *
            sin($deltaLon / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $rayonTerre * $c;
    }

    /**
     * Calcule la distance par rapport à la zone habituelle
     */
    private function calculerDistanceZoneHabituelle(Position $position, Animal $animal): ?float
    {
        if (!$animal->zone_principale_id) {
            return null;
        }

        $zoneHabituelle = Zone::find($animal->zone_principale_id);

        if (!$zoneHabituelle || !$zoneHabituelle->centre_latitude) {
            return null;
        }

        return $this->calculerDistance(
            $position->latitude,
            $position->longitude,
            $zoneHabituelle->centre_latitude,
            $zoneHabituelle->centre_longitude
        );
    }

    /**
     * Notifie une alerte liée à un animal
     */
    private function notifierAlerteAnimale(Alerte $alerte, Animal $animal, bool $urgente = false): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $canaux = ['app'];

            if ($urgente || $alerte->niveau === 'critique') {
                $canaux[] = 'sms';
                $canaux[] = 'push';
            } elseif ($alerte->niveau === 'alerte') {
                $canaux[] = 'email';
            }

            Notification::creerDepuisAlerte($alerte, $user, $canaux);
        }
    }

    /**
     * Récupère les positions récentes de tous les animaux pour la carte
     */
    public function getPositionsTempsReel(): Collection
    {
        return Animal::with(['dernierePosition', 'zonePrincipale'])
            ->suiviActif()
            ->avecTraceur()
            ->get()
            ->map(function ($animal) {
                $position = $animal->dernierePosition;

                if (!$position) {
                    return null;
                }

                return [
                    'id' => $animal->id,
                    'identifiant' => $animal->identifiant_unique,
                    'nom' => $animal->nom,
                    'espece' => $animal->espece,
                    'categorie' => $animal->categorie,
                    'statut_conservation' => $animal->statut_conservation,
                    'latitude' => $position->latitude,
                    'longitude' => $position->longitude,
                    'date_position' => $position->date_position->toIso8601String(),
                    'activite' => $position->activite,
                    'vitesse_kmh' => $position->vitesse_kmh,
                    'hors_zone' => $position->hors_zone_habituelle,
                    'zone_dangereuse' => $position->zone_dangereuse,
                    'batterie_traceur' => $position->niveau_batterie_traceur,
                ];
            })
            ->filter();
    }
}
