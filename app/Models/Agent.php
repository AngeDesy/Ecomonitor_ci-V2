<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'matricule',
        'prenom',
        'nom',
        'telephone',
        'telephone_urgence',
        'zone_principale_id',
        'role',
        'grade',
        'statut',
        'disponible_urgence',
        'competences',
        'derniere_latitude',
        'derniere_longitude',
        'derniere_position_at',
        'localisation_active',
        'numero_radio',
        'equipements_assignes',
        'date_embauche',
        'date_fin_contrat',
        'notes',
        'photo_url',
    ];

    protected $casts = [
        'competences' => 'array',
        'equipements_assignes' => 'array',
        'disponible_urgence' => 'boolean',
        'localisation_active' => 'boolean',
        'derniere_latitude' => 'decimal:8',
        'derniere_longitude' => 'decimal:8',
        'derniere_position_at' => 'datetime',
        'date_embauche' => 'date',
        'date_fin_contrat' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function zonePrincipale(): BelongsTo
    {
        return $this->belongsTo(Zone::class, 'zone_principale_id');
    }

    public function alertesAssignees(): HasMany
    {
        return $this->hasMany(Alerte::class, 'agent_assigne_id');
    }

    public function scopeActif($query)
    {
        return $query->where('statut', 'actif');
    }

    public function scopeDisponibleUrgence($query)
    {
        return $query->where('disponible_urgence', true)
            ->where('statut', 'actif');
    }

    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    public function scopeDansZone($query, int $zoneId)
    {
        return $query->where('zone_principale_id', $zoneId);
    }

    public function scopeLocalisationActive($query)
    {
        return $query->where('localisation_active', true);
    }

    /**
     * Retourne le nom complet de l'agent
     */
    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    /**
     * Met à jour la position de l'agent
     */
    public function mettreAJourPosition(float $latitude, float $longitude): void
    {
        $this->update([
            'derniere_latitude' => $latitude,
            'derniere_longitude' => $longitude,
            'derniere_position_at' => now(),
        ]);
    }

    /**
     * Vérifie si l'agent a une position récente
     */
    public function aPositionRecente(int $minutes = 30): bool
    {
        return $this->derniere_position_at &&
            $this->derniere_position_at->gte(now()->subMinutes($minutes));
    }

    /**
     * Retourne le libellé du rôle
     */
    public function getRoleLibelleAttribute(): string
    {
        $libelles = [
            'garde_forestier' => 'Garde forestier',
            'technicien' => 'Technicien',
            'superviseur' => 'Superviseur',
            'coordinateur' => 'Coordinateur',
            'veterinaire' => 'Vétérinaire',
            'chercheur' => 'Chercheur',
        ];

        return $libelles[$this->role] ?? $this->role;
    }
}
