<?php

namespace App\Support;

/**
 * Répartition équilibrée de cartes sur une grille de 12 colonnes.
 *
 * Aucune ligne à moitié vide : les cartes sont réparties en rangées de
 * tailles proches (les plus remplies d'abord), et chaque carte reçoit la
 * largeur qui remplit exactement sa rangée.
 *   5 cartes, 4 max par ligne -> 3 + 2 (largeurs 4,4,4 puis 6,6)
 *   7 cartes                  -> 4 + 3
 *   3 cartes, 2 max par ligne -> 2 + 1 (la dernière en pleine largeur)
 */
final class Equilibre
{
    /** @return list<int> largeur (sur 12) de chaque carte, dans l'ordre */
    public static function largeurs(int $n, int $parLigne = 4): array
    {
        if ($n <= 0) {
            return [];
        }
        $parLigne = max(1, min(4, $parLigne));
        $rangees = (int) ceil($n / $parLigne);
        $base = intdiv($n, $rangees);
        $reste = $n % $rangees;
        $largeurs = [];
        for ($r = 0; $r < $rangees; $r++) {
            $k = $base + ($r < $reste ? 1 : 0);
            // 12 est divisible par 1, 2, 3 et 4.
            $largeurs = array_merge($largeurs, array_fill(0, $k, intdiv(12, $k)));
        }

        return $largeurs;
    }
}
