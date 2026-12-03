<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Photo du héros plein écran, choisie dès le rendu serveur.
 *
 * Les pages déclarent un bandeau très allongé (4:1, ex. -1920x480) alors que le
 * héros occupe tout l'écran. Un script remplaçait ensuite la photo par un format
 * plus haut (2:1 sur ordinateur, carré ou portrait sur mobile) : le navigateur
 * affichait donc une première image, puis une seconde — le « saut » visible à
 * chaque ouverture de page. Ici, le bon format est servi d'emblée : une seule
 * image, chargée en priorité, affichée une seule fois.
 */
final class HeroImage
{
    private const BANDEAU = '#^(/assets/img/.+)-(\d+)x(\d+)\.(webp|jpe?g|png)$#i';

    /** @var array<string, bool> */
    private static array $existe = [];

    /**
     * @return array{src:string, srcset:?string, mobile:?string}|null
     *         Bandeau 4:1 : format 2:1 (ou 16:9) pour l'ordinateur ; toute image : format
     *         carré ou portrait pour le mobile. null quand aucun autre format n'existe.
     */
    public static function variantes(string $src): ?array
    {
        if (! preg_match(self::BANDEAU, $src, $m)) {
            return null;
        }
        [$base, $ext] = [$m[1], $m[4]];
        $bandeau = (int) $m[2] >= (int) $m[3] * 3;

        $ordi = null;
        $series = $bandeau ? [[[640, 320], [1200, 600], [1920, 960]], [[640, 360], [1200, 675], [1920, 1080]]] : [];
        foreach ($series as $serie) {
            $dispo = array_values(array_filter($serie, fn ($f) => self::existe("$base-{$f[0]}x{$f[1]}.$ext")));
            if ($dispo) {
                $ordi = $dispo;
                break;
            }
        }

        $mobile = null;
        foreach (['1200x1200', '1920x1440', '1200x900', '640x854'] as $f) {
            if (self::existe("$base-$f.$ext")) {
                $mobile = "$base-$f.$ext";
                break;
            }
        }

        if (! $ordi && ! $mobile) {
            return null;
        }

        $grand = $ordi ? end($ordi) : null;

        return [
            'src' => $grand ? "$base-{$grand[0]}x{$grand[1]}.$ext" : $src,
            'srcset' => $ordi ? implode(', ', array_map(fn ($f) => "$base-{$f[0]}x{$f[1]}.$ext {$f[0]}w", $ordi)) : null,
            'mobile' => $mobile,
        ];
    }

    private static function existe(string $chemin): bool
    {
        return self::$existe[$chemin] ??= is_file(public_path(ltrim($chemin, '/')));
    }
}
