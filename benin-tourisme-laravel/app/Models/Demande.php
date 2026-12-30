<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Demande envoyée depuis « Mon espace » : conseiller voyage ou espace publicitaire.
 * Traitée par l'équipe Bonne Arrivée dans le back-office (statut + réponse).
 */
class Demande extends Model
{
    public const TYPES = [
        'conseiller' => 'Conseiller voyage',
        'regie' => 'Espace publicitaire',
        'referencement' => 'Référencement d’une activité',
    ];

    public const STATUTS = [
        'nouvelle' => 'Reçue',
        'en_cours' => 'En cours de traitement',
        'repondue' => 'Réponse envoyée',
        'terminee' => 'Terminée',
        'annulee' => 'Annulée',
    ];

    /** Couleurs des badges (admin et espace). */
    public const COULEURS = [
        'nouvelle' => 'warning', 'en_cours' => 'info', 'repondue' => 'success', 'terminee' => 'gray', 'annulee' => 'danger',
    ];

    protected $fillable = ['membre_id', 'type', 'statut', 'sujet', 'details', 'message', 'reponse', 'repondu_at'];

    protected $casts = ['details' => 'array', 'repondu_at' => 'datetime'];

    protected static function booted(): void
    {
        static::created(function (Demande $d): void {
            if (! $d->reference) {
                $d->forceFill(['reference' => 'BA-'.now()->format('ymd').'-'.str_pad((string) $d->id, 4, '0', STR_PAD_LEFT)])->saveQuietly();
            }
        });
    }

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }

    public function libelleType(): string
    {
        return self::TYPES[$this->type] ?? (string) $this->type;
    }

    public function libelleStatut(): string
    {
        return self::STATUTS[$this->statut] ?? (string) $this->statut;
    }

    public function annulable(): bool
    {
        return in_array($this->statut, ['nouvelle', 'en_cours'], true);
    }
}
