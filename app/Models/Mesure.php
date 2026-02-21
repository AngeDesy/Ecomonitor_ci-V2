<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mesure extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id',
        'date_mesure',
        // Météo
        'temperature_air',
        'humidite_air',
        'pression_atmospherique',
        'vitesse_vent',
        'direction_vent',
        'precipitation',
        'rayonnement_solaire',
        'indice_uv',
        // Qualité air
        'pm25',
        'pm10',
        'co2',
        'co',
        'no2',
        'o3',
        'indice_qualite_air',
        // Hydrologie
        'temperature_eau',
        'niveau_eau',
        'ph_eau',
        'oxygene_dissous',
        'turbidite',
        'conductivite',
        // Sol
        'temperature_sol',
        'humidite_sol',
        'ph_sol',
        // Biodiversité
        'niveau_sonore_db',
        'detection_mouvement',
        'sons_detectes',
        // Métadonnées
        'donnees_valides',
        'notes',
    ];

    protected $casts = [
        'date_mesure' => 'datetime',
        'sons_detectes' => 'array',
        'detection_mouvement' => 'boolean',
        'donnees_valides' => 'boolean',
        'temperature_air' => 'decimal:2',
        'humidite_air' => 'decimal:2',
        'pm25' => 'decimal:2',
        'pm10' => 'decimal:2',
        'co2' => 'decimal:2',
    ];

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    public function scopeValide($query)
    {
        return $query->where('donnees_valides', true);
    }

    public function scopeRecent($query, int $minutes = 60)
    {
        return $query->where('date_mesure', '>=', now()->subMinutes($minutes));
    }

    public function scopePourStation($query, int $stationId)
    {
        return $query->where('station_id', $stationId);
    }

    /**
     * Récupère la valeur d'un paramètre spécifique
     */
    public function getValeurParametre(string $parametre): ?float
    {
        return $this->$parametre ?? null;
    }

    /**
     * Retourne toutes les données météo
     */
    public function getDonneesMeteo(): array
    {
        return [
            'temperature_air' => $this->temperature_air,
            'humidite_air' => $this->humidite_air,
            'pression_atmospherique' => $this->pression_atmospherique,
            'vitesse_vent' => $this->vitesse_vent,
            'direction_vent' => $this->direction_vent,
            'precipitation' => $this->precipitation,
            'rayonnement_solaire' => $this->rayonnement_solaire,
            'indice_uv' => $this->indice_uv,
        ];
    }

    /**
     * Retourne toutes les données qualité air
     */
    public function getDonneesQualiteAir(): array
    {
        return [
            'pm25' => $this->pm25,
            'pm10' => $this->pm10,
            'co2' => $this->co2,
            'co' => $this->co,
            'no2' => $this->no2,
            'o3' => $this->o3,
            'indice_qualite_air' => $this->indice_qualite_air,
        ];
    }
}
