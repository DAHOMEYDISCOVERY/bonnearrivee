<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Une campagne publicitaire partenaire. Chaque campagne est rattachée à UN emplacement
 * (colonne « placement ») : carrousel « Liens utiles », bannières des pages Organisez, etc.
 * Administrée depuis le back-office (AdCampaignResource).
 */
final class AdCampaign extends Model
{
    /**
     * Emplacements disponibles, regroupés par page. La clé est stockée dans « placement ».
     * Chaque bannière d'une page a sa propre clé : une campagne n'apparaît que là où on l'a placée.
     *
     * @var array<string, array<string, string>>
     */
    public const EMPLACEMENTS = [
        'Organisez — Où dormir' => [
            'ou-dormir-haut' => 'Où dormir — bannière principale',
            'ou-dormir-bas' => 'Où dormir — bannière de bas de page',
        ],
        'Organisez — Où manger' => [
            'restaurants' => 'Où manger — carrousel principal',
            'ou-manger-bas' => 'Où manger — bannière de bas de page',
        ],
        'Organisez — Où sortir' => [
            'ou-sortir-haut' => 'Où sortir — bannière principale',
            'ou-sortir-bas' => 'Où sortir — bannière de bas de page',
        ],
        'Organisez — Se déplacer' => [
            'se-deplacer-haut' => 'Se déplacer — bannière principale',
            'se-deplacer-bas' => 'Se déplacer — bannière de bas de page',
        ],
        'Organisez — Se divertir' => [
            'se-divertir-haut' => 'Se divertir — bannière principale',
            'se-divertir-bas' => 'Se divertir — bannière de bas de page',
        ],
        'Organisez — Se dépenser' => [
            'se-depenser-haut' => 'Se dépenser — bannière principale',
            'se-depenser-milieu' => 'Se dépenser — bannière au milieu des adresses',
            'se-depenser-bas' => 'Se dépenser — bannière de bas de page',
        ],
        'Infos pratiques' => [
            'agences' => 'Liens utiles — carrousel (agences agréées)',
            'compagnies' => 'Comment venir — bannière latérale (compagnies)',
        ],
    ];

    /** Liste à plat clé => libellé. @return array<string, string> */
    public static function emplacements(): array
    {
        return array_merge(...array_values(self::EMPLACEMENTS));
    }

    public static function libelleEmplacement(?string $cle): string
    {
        return self::emplacements()[(string) $cle] ?? (string) $cle;
    }

    /** Clés des emplacements d'un groupe (une page). @return list<string> */
    public static function emplacementsDuGroupe(string $groupe): array
    {
        return array_keys(self::EMPLACEMENTS[$groupe] ?? []);
    }

    /** Campagnes diffusables pour un emplacement, sans jamais faire échouer la page. */
    public static function pour(string $emplacement): \Illuminate\Support\Collection
    {
        try {
            if (! \Illuminate\Support\Facades\Schema::hasTable('ad_campaigns')) {
                return collect();
            }

            return self::query()->visible()->where('placement', $emplacement)->get();
        } catch (\Throwable) {
            return collect();
        }
    }

    protected $fillable = [
        'title', 'advertiser', 'placement', 'image_path', 'image_alt', 'description',
        'button_label', 'url', 'starts_at', 'ends_at', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at'   => 'date',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Campagnes réellement diffusables : actives et dans leur fenêtre de dates.
     * Une date de début/fin vide signifie « pas de borne » de ce côté.
     */
    public function scopeVisible(Builder $query): Builder
    {
        $today = now()->startOfDay();

        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $today))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $today))
            ->orderBy('sort_order')
            ->orderByDesc('id');
    }

    /** URL publique de l'image (disque public lié via storage:link). */
    public function getImageUrlAttribute(): string
    {
        $path = (string) $this->image_path;
        if ($path === '') {
            return '';
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return '/storage/'.ltrim($path, '/');
    }
}
