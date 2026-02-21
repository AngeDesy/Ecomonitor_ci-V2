<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'code_station',
        'description',
        'zone_id',
        'latitude',
        'longitude',
        'altitude_m',
        'type_station',
        'capteurs_installes',
        'source_energie',
        'niveau_batterie',
        'connectivite',
        'statut',
        'derniere_communication',
        'date_installation',
    ];

    protected $casts = [
        'capteurs_installes' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'altitude_m' => 'decimal:2',
        'niveau_batterie' => 'integer',
        'derniere_communication' => 'datetime',
        'date_installation' => 'datetime',
    ];

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function mesures(): HasMany
    {
        return $this->hasMany(Mesure::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    public function derniereMesure()
    {
        return $this->hasOne(Mesure::class)->latestOfMany('date_mesure');
    }

    public function scopeActif($query)
    {
        return $query->where('statut', 'actif');
    }

    public function scopeConnecte($query)
    {
        return $query->where('derniere_communication', '>=', now()->subMinutes(30));
    }

    // Alias pour compatibilité
    public function scopeConnecete($query)
    {
        return $this->scopeConnecte($query);
    }

    public function estConnecte(): bool
    {
        return $this->derniere_communication && $this->derniere_communication->gte(now()->subMinutes(30));
    }

    public function mettreAJourCommunication(): void
    {
        $this->update(['derniere_communication' => now()]);
    }
}
