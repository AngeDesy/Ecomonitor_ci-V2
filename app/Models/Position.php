<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Position extends Model
{
    use HasFactory;

    protected $fillable = [
        'animal_id',
        'latitude',
        'longitude',
        'altitude_m',
        'precision_m',
        'date_position',
        'vitesse_kmh',
        'direction_degres',
        'distance_depuis_precedent_m',
        'zone_id',
        'hors_zone_habituelle',
        'zone_dangereuse',
        'source',
        'observateur_id',
        'activite',
        'notes',
        'donnees_valides',
        'niveau_batterie_traceur',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'altitude_m' => 'decimal:2',
        'precision_m' => 'decimal:2',
        'date_position' => 'datetime',
        'vitesse_kmh' => 'decimal:2',
        'direction_degres' => 'integer',
        'distance_depuis_precedent_m' => 'decimal:2',
        'hors_zone_habituelle' => 'boolean',
        'zone_dangereuse' => 'boolean',
        'donnees_valides' => 'boolean',
        'niveau_batterie_traceur' => 'integer',
    ];

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function observateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'observateur_id');
    }

    public function scopeRecent($query, int $heures = 24)
    {
        return $query->where('date_position', '>=', now()->subHours($heures));
    }

    public function scopeValide($query)
    {
        return $query->where('donnees_valides', true);
    }

    public function scopeHorsZone($query)
    {
        return $query->where('hors_zone_habituelle', true);
    }

    public function scopeZoneDangereuse($query)
    {
        return $query->where('zone_dangereuse', true);
    }

    /**
     * Calcule la distance en mètres vers un autre point
     */
    public function distanceVers(float $latitude, float $longitude): float
    {
        return $this->calculerDistanceHaversine(
            $this->latitude,
            $this->longitude,
            $latitude,
            $longitude
        );
    }

    /**
     * Formule Haversine pour calculer la distance entre deux points GPS
     */
    private function calculerDistanceHaversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $rayonTerre = 6371000; // Rayon de la Terre en mètres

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
     * Vérifie si la position est dans une zone donnée (approximation rectangulaire)
     */
    public function estDansZone(Zone $zone): bool
    {
        if (!$zone->coordonnees_polygone) {
            return false;
        }

        // Implémentation simplifiée - à améliorer avec un vrai algorithme point-in-polygon
        // Pour l'instant, on vérifie juste si la zone_id correspond
        return $this->zone_id === $zone->id;
    }
}
