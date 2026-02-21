<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    use HasFactory;

    protected $table = 'animaux';

    protected $fillable = [
        'nom',
        'espece',
        'nom_scientifique',
        'identifiant_unique',
        'sexe',
        'date_naissance_estimee',
        'age_estime_annees',
        'poids_kg',
        'categorie',
        'statut_conservation',
        'type_traceur',
        'numero_traceur',
        'date_pose_traceur',
        'batterie_traceur_pct',
        'etat_sante',
        'notes_sante',
        'dernier_examen',
        'zone_principale_id',
        'statut',
        'notes',
        'photo_url',
    ];

    protected $casts = [
        'date_naissance_estimee' => 'date',
        'date_pose_traceur' => 'date',
        'dernier_examen' => 'date',
        'poids_kg' => 'decimal:2',
        'age_estime_annees' => 'integer',
        'batterie_traceur_pct' => 'integer',
    ];

    public function zonePrincipale(): BelongsTo
    {
        return $this->belongsTo(Zone::class, 'zone_principale_id');
    }

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    public function dernierePosition()
    {
        return $this->hasOne(Position::class)->latestOfMany('date_position');
    }

    public function scopeSuiviActif($query)
    {
        return $query->where('statut', 'suivi_actif');
    }

    public function scopeEspece($query, string $espece)
    {
        return $query->where('espece', $espece);
    }

    public function scopeEnDanger($query)
    {
        return $query->whereIn('statut_conservation', ['VU', 'EN', 'CR']);
    }

    public function scopeAvecTraceur($query)
    {
        return $query->where('type_traceur', '!=', 'aucun');
    }

    /**
     * Vérifie si l'animal est en danger (espèce menacée)
     */
    public function estEnDanger(): bool
    {
        return in_array($this->statut_conservation, ['VU', 'EN', 'CR']);
    }

    /**
     * Vérifie si le traceur a besoin d'être rechargé
     */
    public function traceurBatterieFaible(): bool
    {
        return $this->batterie_traceur_pct !== null && $this->batterie_traceur_pct < 20;
    }

    /**
     * Retourne le libellé du statut de conservation
     */
    public function getStatutConservationLibelleAttribute(): string
    {
        $libelles = [
            'LC' => 'Préoccupation mineure',
            'NT' => 'Quasi menacé',
            'VU' => 'Vulnérable',
            'EN' => 'En danger',
            'CR' => 'En danger critique',
            'EW' => 'Éteint à l\'état sauvage',
            'EX' => 'Éteint',
        ];

        return $libelles[$this->statut_conservation] ?? $this->statut_conservation;
    }
}
