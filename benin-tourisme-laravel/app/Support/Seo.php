<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Title et meta description des pages (audit SEO, décembre 2026).
 *
 * Les textes visés sont dans config/seo.php. Avec seo.imposer (par défaut),
 * ils passent devant le title et la description de l'écran « Pages » ; sinon
 * ils ne remplacent que le texte d'origine. Toute description de plus de 155
 * caractères est raccourcie au dernier mot entier.
 */
final class Seo
{
    /** @var array<string, array<string, mixed>>|null */
    private static ?array $origine = null;

    /**
     * @param  string|null  $title  title transmis à la vue
     * @param  string|null  $description  description transmise à la vue
     * @return array{title: ?string, description: ?string}
     */
    public static function pour(string $path, ?string $title, ?string $description): array
    {
        $path = ContentLayer::normalisePath($path);
        $cible = (array) (config('seo.pages')[$path] ?? []);
        $origine = self::origine()[$path] ?? null;

        // Textes de l'audit prioritaires sur ceux de l'écran « Pages » (décision du
        // 3 décembre 2026). « Textes et images » reste appliqué après, et
        // `php artisan seo:appliquer` y inscrit ces mêmes textes.
        $imposer = (bool) config('seo.imposer', true);

        if (! empty($cible['title']) && ($imposer || self::nonModifie($title, $origine['title'] ?? null))) {
            $title = self::titre((string) $cible['title']);
        }

        if (! empty($cible['description']) && ($imposer || self::nonModifie($description, $origine['description'] ?? null))) {
            $description = (string) $cible['description'];
        }

        return ['title' => $title, 'description' => self::court($description)];
    }

    /**
     * Palette et motif de la page (config seo.themes / seo.theme_pages) : le
     * préfixe le plus long qui correspond l'emporte, « decouvrir » sinon.
     *
     * @return array{cle: string, fonce: string, accent: string, doux: string, motif: string, nom: string}
     */
    public static function theme(string $path): array
    {
        $path = ContentLayer::normalisePath($path);
        $cle = 'decouvrir';
        $long = -1;
        foreach ((array) config('seo.theme_pages', []) as $prefixe => $theme) {
            if (($path === $prefixe || str_starts_with($path, rtrim($prefixe, '/').'/')) && strlen($prefixe) > $long) {
                $cle = (string) $theme;
                $long = strlen($prefixe);
            }
        }
        $themes = (array) config('seo.themes', []);
        $t = (array) ($themes[$cle] ?? $themes['decouvrir'] ?? []);

        return ['cle' => $cle] + $t + ['fonce' => '#0b3d2c', 'accent' => '#fcd116', 'doux' => '#f6f3ec', 'motif' => 'rose', 'nom' => ''];
    }

    /** « Texte | Bonne Arrivée » si le tout tient en 60 caractères, sinon le texte seul. */
    public static function titre(string $texte): string
    {
        $suffixe = (string) config('seo.suffixe', ' | Bonne Arrivée');
        $max = (int) config('seo.max_title', 60);

        return mb_strlen($texte.$suffixe) <= $max ? $texte.$suffixe : $texte;
    }

    /** Description ramenée à 155 caractères au plus, coupée au dernier mot entier. */
    public static function court(?string $texte): ?string
    {
        if ($texte === null) {
            return null;
        }

        $texte = trim((string) preg_replace('/\s+/u', ' ', $texte));
        $max = (int) config('seo.max_description', 155);
        if (mb_strlen($texte) <= $max) {
            return $texte;
        }

        $coupe = mb_substr($texte, 0, $max - 1);
        $espace = mb_strrpos($coupe, ' ');
        if ($espace !== false && $espace > $max / 2) {
            $coupe = mb_substr($coupe, 0, $espace);
        }

        return rtrim($coupe, " ,;:.-–—").'…';
    }

    /**
     * Le texte actuel est-il celui d'origine ? Vrai pour les pages hors registre
     * (titre défini dans le code) et pour les pages du registre que le
     * back-office n'a pas modifiées.
     */
    private static function nonModifie(?string $actuel, ?string $origine): bool
    {
        if ($origine === null) {
            return true;
        }

        $norm = static fn (?string $s) => trim((string) preg_replace('/\s+/u', ' ', (string) $s));

        return $actuel === null || $norm($actuel) === '' || $norm($actuel) === $norm($origine);
    }

    /** @return array<string, array<string, mixed>> */
    private static function origine(): array
    {
        if (self::$origine === null) {
            try {
                self::$origine = (new FilePageRepository(resource_path('pages.php')))->all();
            } catch (\Throwable $e) {
                report($e);
                self::$origine = [];
            }
        }

        return self::$origine;
    }
}
