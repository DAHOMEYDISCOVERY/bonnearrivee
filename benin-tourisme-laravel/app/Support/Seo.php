<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Title et meta description des pages (audit SEO, décembre 2026).
 *
 * Les textes visés sont dans config/seo.php. Ils remplacent le texte d'origine
 * seulement : un title ou une description modifiés au back-office (table
 * `pages`) restent ceux du back-office. Toute description de plus de 155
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

        if (! empty($cible['title']) && self::nonModifie($title, $origine['title'] ?? null)) {
            $title = self::titre((string) $cible['title']);
        }

        if (! empty($cible['description']) && self::nonModifie($description, $origine['description'] ?? null)) {
            $description = (string) $cible['description'];
        }

        return ['title' => $title, 'description' => self::court($description)];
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
