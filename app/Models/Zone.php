<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Zone extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'code',
        'description',
        'parc_naturel',
        'superficie_km2',
        'coordonnees_polygone',
        'centre_latitude',
        'centre_longitude',
        'niveau_protection',
        'type_ecosysteme',
        'actif',
    ];

    protected $casts = [
        'coordonnees_polygone' => 'array',
        'superficie_km2' => 'decimal:2',
        'centre_latitude' => 'decimal:8',
        'centre_longitude' => 'decimal:8',
        'actif' => 'boolean',
    ];

    public function stations(): HasMany
    {
        return $this->hasMany(Station::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    public function animaux(): HasMany
    {
        return $this->hasMany(Animal::class, 'zone_principale_id');
    }

    public function agents(): HasMany
    {
        return $this->hasMany(Agent::class, 'zone_principale_id');
    }

    public function seuilsAlertes(): HasMany
    {
        return $this->hasMany(SeuilAlerte::class);
    }

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class);
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopeParc($query, string $parc)
    {
        return $query->where('parc_naturel', $parc);
    }
}
