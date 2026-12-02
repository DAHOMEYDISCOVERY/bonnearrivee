<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Données des carnets d'adresses « Organisez » (Où sortir, Se déplacer, Se divertir, Se dépenser),
 * lues dans resources/data/organisez.php et préparées pour les vues de chaque rubrique.
 */
final class Organisez
{
    /** Villes qui valent pour tout le pays : la fiche reste visible quel que soit le filtre. */
    public const PARTOUT = ['Partout', 'Tout le Bénin', 'Tout le pays', 'Gares routières'];

    /** @return array<string, mixed> */
    public static function donnees(string $rubrique): array
    {
        $data = require resource_path('data/organisez.php');
        $r = $data[$rubrique];

        $compte = [];
        foreach (['ou-sortir', 'se-deplacer', 'se-divertir', 'se-depenser'] as $k) {
            $compte[$k] = isset($data[$k]) ? count($data[$k]['adresses']) : null;
        }
        try {
            $compte['ou-manger'] = \App\Models\Restaurant::published()->count() ?: null;
        } catch (\Throwable) {
            $compte['ou-manger'] = null;
        }

        $groupes = [];
        foreach ($r['cats'] as $cle => $cat) {
            $groupes[$cle] = array_values(array_filter($r['adresses'], fn ($a) => $a['cat'] === $cle));
        }

        $villes = collect($r['adresses'])->pluck('ville')
            ->flatMap(fn ($v) => preg_split('/\s*(?:,| et )\s*/u', (string) $v))
            ->reject(fn ($v) => in_array($v, self::PARTOUT, true) || $v === 'grandes villes')
            ->unique()->sort()->values()->all();

        return [
            'r' => $r,
            'rubriques' => $data['rubriques'],
            'chemin' => $data['rubriques'][$rubrique]['url'],
            'compte' => $compte,
            'groupes' => $groupes,
            'villes' => $villes,
        ];
    }

    /** Valeur de l'attribut data-ville d'une fiche (« * » pour les fiches nationales). */
    public static function ville(array $a): string
    {
        return in_array($a['ville'], self::PARTOUT, true) ? '*' : (string) $a['ville'];
    }

    public static function carte(string $q): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($q.', Bénin');
    }
}
