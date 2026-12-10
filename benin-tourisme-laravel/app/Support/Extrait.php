<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Extrait court d'un texte venu d'un flux (articles, hébergements, activités).
 *
 * Les flux livrent souvent des résumés déjà coupés en plein mot (« l’atmosp… »)
 * et l'affichage les recoupait encore au caractère près. On coupe donc toujours
 * à la fin d'un mot entier et on termine par « … » quand le texte est tronqué.
 */
final class Extrait
{
    public static function de(?string $texte, int $max): string
    {
        $texte = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $texte), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($texte === '') {
            return '';
        }

        // Résumé déjà tronqué par la source : on retire le mot coupé et la marque de coupure.
        $tronque = (bool) preg_match('/(\s*\[?(…|\.\.\.)\]?)$/u', $texte);
        if ($tronque) {
            $texte = rtrim((string) preg_replace('/\s*\[?(…|\.\.\.)\]?$/u', '', $texte));
            $texte = rtrim((string) preg_replace('/\s+\S*$/u', '', $texte));
        }

        if (mb_strlen($texte) > $max) {
            $texte = mb_substr($texte, 0, $max + 1);
            $texte = rtrim((string) preg_replace('/\s+\S*$/u', '', $texte));
            $tronque = true;
        }

        return $tronque ? rtrim($texte, " ,;:.-–—").'…' : $texte;
    }
}
