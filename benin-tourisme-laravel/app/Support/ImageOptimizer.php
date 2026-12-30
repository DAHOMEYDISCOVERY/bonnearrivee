<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Log;

/**
 * Allège les photos envoyées depuis l'administration (téléphone, appareil photo,
 * images générées) : souvent 2 à 5 Mo et 4000 px de large, alors qu'un écran
 * n'en affiche jamais plus de 1920.
 *
 * Le fichier garde son nom et son adresse (aucun lien du site à modifier) :
 * il est redimensionné à 1920 px au plus, remis dans le bon sens (photos de
 * téléphone) et recompressé. L'original est conservé, intact, dans
 * storage/app/images-originales/ avant toute modification.
 *
 * Sans l'extension GD, ou si le résultat n'est pas plus léger, rien ne change.
 */
final class ImageOptimizer
{
    public const LARGEUR_MAX = 1920;

    /** En dessous de ce poids et de cette largeur, l'image est laissée telle quelle. */
    public const POIDS_OK = 350 * 1024;

    private const QUALITE_JPEG = 80;

    private const QUALITE_WEBP = 80;

    /**
     * @return array{statut:string, avant:int, apres:int}
     *               statut : optimisee | deja-legere | ignoree | echec
     */
    public static function optimiser(string $chemin, bool $simulation = false): array
    {
        $avant = is_file($chemin) ? (int) filesize($chemin) : 0;
        $res = ['statut' => 'ignoree', 'avant' => $avant, 'apres' => $avant];

        $ext = strtolower(pathinfo($chemin, PATHINFO_EXTENSION));
        if ($avant === 0 || ! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || ! function_exists('imagecreatetruecolor')) {
            return $res;
        }

        $info = @getimagesize($chemin);
        if (! $info) {
            return $res;
        }
        [$l, $h] = $info;
        // Déjà traitée une fois (original sauvegardé) : on ne recompresse jamais deux fois.
        if (is_file(self::copie($chemin)) || ($l <= self::LARGEUR_MAX && $avant <= self::POIDS_OK)) {
            return ['statut' => 'deja-legere'] + $res;
        }
        if ($simulation) {
            return ['statut' => 'optimisee'] + $res;
        }

        $memoire = ini_get('memory_limit');
        @ini_set('memory_limit', '768M');

        try {
            $img = match ($info[2]) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($chemin),
                IMAGETYPE_PNG => @imagecreatefrompng($chemin),
                IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($chemin) : false,
                default => false,
            };
            if (! $img) {
                return ['statut' => 'echec'] + $res;
            }

            // Photos de téléphone : l'orientation est dans les métadonnées, que GD ne garde pas.
            if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
                $o = (int) (@exif_read_data($chemin)['Orientation'] ?? 1);
                $angle = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
                if ($angle !== 0 && ($r = imagerotate($img, $angle, 0))) {
                    imagedestroy($img);
                    $img = $r;
                }
            }

            $l = imagesx($img);
            $h = imagesy($img);
            if ($l > self::LARGEUR_MAX) {
                $nh = (int) round($h * self::LARGEUR_MAX / $l);
                $petit = imagecreatetruecolor(self::LARGEUR_MAX, $nh);
                if ($info[2] !== IMAGETYPE_JPEG) {
                    imagealphablending($petit, false);
                    imagesavealpha($petit, true);
                }
                imagecopyresampled($petit, $img, 0, 0, 0, 0, self::LARGEUR_MAX, $nh, $l, $h);
                imagedestroy($img);
                $img = $petit;
            }

            $tmp = $chemin.'.tmp-'.bin2hex(random_bytes(3));
            $ok = match ($info[2]) {
                IMAGETYPE_JPEG => (function () use ($img, $tmp) { imageinterlace($img, true); return imagejpeg($img, $tmp, self::QUALITE_JPEG); })(),
                IMAGETYPE_PNG => imagepng($img, $tmp, 9),
                IMAGETYPE_WEBP => imagewebp($img, $tmp, self::QUALITE_WEBP),
            };
            imagedestroy($img);

            $apres = $ok && is_file($tmp) ? (int) filesize($tmp) : 0;
            if ($apres === 0 || $apres >= $avant) {
                @unlink($tmp);

                return ['statut' => 'deja-legere'] + $res;
            }

            self::sauvegarder($chemin);
            if (! @rename($tmp, $chemin)) {
                @unlink($tmp);

                return ['statut' => 'echec'] + $res;
            }
            @chmod($chemin, 0644);

            return ['statut' => 'optimisee', 'avant' => $avant, 'apres' => $apres];
        } catch (\Throwable $e) {
            Log::warning('ImageOptimizer : '.$e->getMessage(), ['fichier' => $chemin]);

            return ['statut' => 'echec'] + $res;
        } finally {
            @ini_set('memory_limit', (string) $memoire);
        }
    }

    /** Copie l'original, une seule fois, dans storage/app/images-originales/ (même arborescence). */
    private static function copie(string $chemin): string
    {
        $relatif = ltrim(str_replace('\\', '/', substr($chemin, strlen(base_path()))), '/');

        return storage_path('app/images-originales/'.$relatif);
    }

    private static function sauvegarder(string $chemin): void
    {
        $copie = self::copie($chemin);
        if (is_file($copie)) {
            return;
        }
        if (! is_dir(dirname($copie))) {
            @mkdir(dirname($copie), 0775, true);
        }
        @copy($chemin, $copie);
    }
}
