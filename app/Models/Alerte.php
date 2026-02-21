<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alerte extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_alerte',
        'titre',
        'description',
        'type',
        'niveau',
        'statut',
        'zone_id',
        'station_id',
        'latitude',
        'longitude',
        'animal_id',
        'mesure_id',
        'seuil_alerte_id',
        'parametre_concerne',
        'valeur_declencheur',
        'seuil_depasse',
        'donnees_contexte',
        'source_detection',
        'score_confiance_ia',
        'agent_assigne_id',
        'cree_par_id',
        'date_detection',
        'date_prise_en_charge',
        'date_resolution',
        'actions_prises',
        'rapport_resolution',
    ];

    protected $casts = [
        'donnees_contexte' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'valeur_declencheur' => 'decimal:4',
        'seuil_depasse' => 'decimal:4',
        'score_confiance_ia' => 'decimal:2',
        'date_detection' => 'datetime',
        'date_prise_en_charge' => 'datetime',
        'date_resolution' => 'datetime',
    ];

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function mesure(): BelongsTo
    {
        return $this->belongsTo(Mesure::class);
    }

    public function seuilAlerte(): BelongsTo
    {
        return $this->belongsTo(SeuilAlerte::class);
    }

    public function agentAssigne(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_assigne_id');
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    // Scopes
    public function scopeNouvelle($query)
    {
        return $query->where('statut', 'nouvelle');
    }

    public function scopeEnCours($query)
    {
        return $query->whereIn('statut', ['nouvelle', 'vue', 'en_cours']);
    }

    public function scopeNonResolue($query)
    {
        return $query->whereNotIn('statut', ['resolue', 'fermee', 'fausse_alerte']);
    }

    public function scopeNiveau($query, string $niveau)
    {
        return $query->where('niveau', $niveau);
    }

    public function scopeCritique($query)
    {
        return $query->where('niveau', 'critique');
    }

    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeRecent($query, int $heures = 24)
    {
        return $query->where('date_detection', '>=', now()->subHours($heures));
    }

    /**
     * Génère un code d'alerte unique
     */
    public static function genererCodeAlerte(string $type): string
    {
        $prefixes = [
            'environnementale' => 'ENV',
            'animale' => 'ANI',
            'securite' => 'SEC',
            'equipement' => 'EQP',
            'meteo' => 'MET',
            'sante_animale' => 'SAN',
        ];

        $prefix = $prefixes[$type] ?? 'ALT';
        $date = now()->format('Ymd');
        $random = strtoupper(substr(md5(uniqid()), 0, 4));

        return "{$prefix}-{$date}-{$random}";
    }

    /**
     * Marque l'alerte comme vue
     */
    public function marquerVue(): void
    {
        if ($this->statut === 'nouvelle') {
            $this->update(['statut' => 'vue']);
        }
    }

    /**
     * Assigne un agent à l'alerte
     */
    public function assignerAgent(Agent $agent): void
    {
        $this->update([
            'agent_assigne_id' => $agent->id,
            'statut' => 'en_cours',
            'date_prise_en_charge' => now(),
        ]);
    }

    /**
     * Résout l'alerte
     */
    public function resoudre(string $rapport, ?string $actions = null): void
    {
        $this->update([
            'statut' => 'resolue',
            'date_resolution' => now(),
            'rapport_resolution' => $rapport,
            'actions_prises' => $actions,
        ]);
    }

    /**
     * Retourne la couleur associée au niveau
     */
    public function getCouleurNiveauAttribute(): string
    {
        return match ($this->niveau) {
            'info' => 'blue',
            'attention' => 'yellow',
            'alerte' => 'orange',
            'critique' => 'red',
            default => 'gray',
        };
    }

    /**
     * Vérifie si l'alerte est critique
     */
    public function estCritique(): bool
    {
        return $this->niveau === 'critique';
    }
}
