<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'alerte_id',
        'titre',
        'message',
        'type',
        'priorite',
        'envoi_app',
        'envoi_email',
        'envoi_sms',
        'envoi_push',
        'envoye_app_at',
        'envoye_email_at',
        'envoye_sms_at',
        'envoye_push_at',
        'lu',
        'lu_at',
        'action_url',
        'action_data',
        'expire_at',
    ];

    protected $casts = [
        'action_data' => 'array',
        'envoi_app' => 'boolean',
        'envoi_email' => 'boolean',
        'envoi_sms' => 'boolean',
        'envoi_push' => 'boolean',
        'lu' => 'boolean',
        'envoye_app_at' => 'datetime',
        'envoye_email_at' => 'datetime',
        'envoye_sms_at' => 'datetime',
        'envoye_push_at' => 'datetime',
        'lu_at' => 'datetime',
        'expire_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alerte(): BelongsTo
    {
        return $this->belongsTo(Alerte::class);
    }

    public function scopeNonLue($query)
    {
        return $query->where('lu', false);
    }

    public function scopeLue($query)
    {
        return $query->where('lu', true);
    }

    public function scopePourUtilisateur($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopePriorite($query, string $priorite)
    {
        return $query->where('priorite', $priorite);
    }

    public function scopeUrgente($query)
    {
        return $query->where('priorite', 'urgente');
    }

    public function scopeNonExpiree($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expire_at')
                ->orWhere('expire_at', '>', now());
        });
    }

    /**
     * Marque la notification comme lue
     */
    public function marquerLue(): void
    {
        if (!$this->lu) {
            $this->update([
                'lu' => true,
                'lu_at' => now(),
            ]);
        }
    }

    /**
     * Marque l'envoi par un canal
     */
    public function marquerEnvoye(string $canal): void
    {
        $colonne = "envoye_{$canal}_at";
        if (in_array($colonne, ['envoye_app_at', 'envoye_email_at', 'envoye_sms_at', 'envoye_push_at'])) {
            $this->update([$colonne => now()]);
        }
    }

    /**
     * Vérifie si la notification est expirée
     */
    public function estExpiree(): bool
    {
        return $this->expire_at && $this->expire_at->lt(now());
    }

    /**
     * Crée une notification à partir d'une alerte
     */
    public static function creerDepuisAlerte(Alerte $alerte, User $user, array $canaux = ['app']): self
    {
        $priorite = match ($alerte->niveau) {
            'critique' => 'urgente',
            'alerte' => 'haute',
            'attention' => 'normale',
            default => 'basse',
        };

        return self::create([
            'user_id' => $user->id,
            'alerte_id' => $alerte->id,
            'titre' => $alerte->titre,
            'message' => $alerte->description,
            'type' => 'alerte',
            'priorite' => $priorite,
            'envoi_app' => in_array('app', $canaux),
            'envoi_email' => in_array('email', $canaux),
            'envoi_sms' => in_array('sms', $canaux),
            'envoi_push' => in_array('push', $canaux),
            'action_url' => "/alertes/{$alerte->id}",
        ]);
    }
}
