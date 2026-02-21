<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeuilAlerte extends Model
{
    use HasFactory;

    protected $table = 'seuils_alertes';

    protected $fillable = [
        'nom',
        'parametre',
        'unite',
        'zone_id',
        'seuil_info_min',
        'seuil_info_max',
        'seuil_attention_min',
        'seuil_attention_max',
        'seuil_alerte_min',
        'seuil_alerte_max',
        'seuil_critique_min',
        'seuil_critique_max',
        'actif',
        'duree_confirmation_minutes',
        'description',
        'actions_recommandees',
    ];

    protected $casts = [
        'actif' => 'boolean',
        'duree_confirmation_minutes' => 'integer',
        'seuil_info_min' => 'decimal:3',
        'seuil_info_max' => 'decimal:3',
        'seuil_attention_min' => 'decimal:3',
        'seuil_attention_max' => 'decimal:3',
        'seuil_alerte_min' => 'decimal:3',
        'seuil_alerte_max' => 'decimal:3',
        'seuil_critique_min' => 'decimal:3',
        'seuil_critique_max' => 'decimal:3',
    ];

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopePourParametre($query, string $parametre)
    {
        return $query->where('parametre', $parametre);
    }

    /**
     * Évalue le niveau d'alerte pour une valeur donnée
     */
    public function evaluerNiveau(float $valeur): ?string
    {
        // Vérifier critique
        if ($this->estDansPlage($valeur, $this->seuil_critique_min, $this->seuil_critique_max)) {
            return 'critique';
        }

        // Vérifier alerte
        if ($this->estDansPlage($valeur, $this->seuil_alerte_min, $this->seuil_alerte_max)) {
            return 'alerte';
        }

        // Vérifier attention
        if ($this->estDansPlage($valeur, $this->seuil_attention_min, $this->seuil_attention_max)) {
            return 'attention';
        }

        // Vérifier info
        if ($this->estDansPlage($valeur, $this->seuil_info_min, $this->seuil_info_max)) {
            return 'info';
        }

        return null;
    }

    /**
     * Vérifie si une valeur est hors des limites normales
     */
    public function estHorsLimite(float $valeur): bool
    {
        return $this->evaluerNiveau($valeur) !== null;
    }

    /**
     * Vérifie si une valeur est dans une plage donnée
     */
    private function estDansPlage(float $valeur, ?float $min, ?float $max): bool
    {
        if ($min !== null && $valeur < $min) {
            return true;
        }
        if ($max !== null && $valeur > $max) {
            return true;
        }
        return false;
    }
}
