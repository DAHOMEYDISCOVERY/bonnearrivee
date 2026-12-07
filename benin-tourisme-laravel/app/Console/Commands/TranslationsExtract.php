<?php

namespace App\Console\Commands;

use App\Support\ContentLayer;
use App\Support\JsDictionary;
use App\Support\JsStrings;
use App\Support\PageContentStore;
use App\Support\PageSnapshot;
use App\Support\SitePages;
use App\Support\TranslationStore;
use Illuminate\Console\Command;

/**
 * Extrait les textes traduisibles des pages (via le même repérage que
 * « Textes et images ») et écrit un fichier JSON à traduire. N'écrit rien en
 * base ; ne touche pas au français.
 *
 *   php artisan trad:extract                 # toutes les pages
 *   php artisan trad:extract --path=/sejourner/toutes-les-infos-pratiques/les-liens-utiles
 */
class TranslationsExtract extends Command
{
    protected $signature = 'trad:extract {--path= : Limiter à une page} {--locale=en : Langue cible}';
    protected $description = 'Extrait les textes à traduire (rapport des manquants) vers storage/app/translations.';

    private const TYPES = ['text', 'rich', 'head'];

    public function handle(): int
    {
        $locale = (string) $this->option('locale');
        $pages = SitePages::all();

        if ($only = $this->option('path')) {
            $norm = ContentLayer::normalisePath((string) $only);
            $pages = array_values(array_filter($pages, static fn (array $p) => $p['path'] === $norm));
            if ($pages === []) {
                $this->error("Page introuvable dans la liste éditable : {$norm}");

                return self::FAILURE;
            }
        }

        $out = [];
        $jsTexts = [];
        $total = 0;
        $missing = 0;
        $failed = [];

        foreach ($pages as $page) {
            $html = PageSnapshot::html($page['path']);
            if ($html === null) {
                $failed[] = $page['path'];
                continue;
            }
            // On traduit la page telle qu'elle est affichée en français, avec les
            // modifications « Textes et images » du back-office (sinon les textes
            // modifiés ne seraient jamais traduits).
            $edits = PageContentStore::edits($page['path']);
            if ($edits !== []) {
                try {
                    $html = ContentLayer::apply($html, $edits);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
            // Textes écrits dans les scripts de la page (titres de blocs, chiffres
            // clés, légendes…) : invisibles dans le HTML, traduits à part.
            foreach (JsStrings::fromHtml($html) as $t) {
                $jsTexts[$t] = true;
            }
            $existing = TranslationStore::get($locale, $page['path']);
            $pageOut = [];
            foreach (ContentLayer::extract($html, true) as $item) {
                if (! in_array($item['type'], self::TYPES, true)) {
                    continue;
                }
                $fr = trim((string) ($item['value'] ?? ''));
                if ($fr === '') {
                    continue;
                }
                $tr = $existing[$item['key']]['value'] ?? null;
                // Texte français changé depuis la traduction : elle est à refaire.
                // La source est mémorisée à l'import ; pour l'en-tête (titre et
                // description Google) une traduction sans source connue date d'avant
                // les titres de l'audit SEO et est refaite une fois.
                $source = $existing[$item['key']]['fr'] ?? null;
                if (is_string($tr) && (is_string($source) ? trim($source) !== $fr : $item['type'] === 'head')) {
                    $tr = null;
                }
                $pageOut[$item['key']] = [
                    'type' => $item['type'],
                    'group' => (string) ($item['group'] ?? ''),
                    'fr' => $fr,
                    // Champ nommé d'après la langue cible (en, es, pt).
                    $locale => is_string($tr) ? $tr : null,
                ];
                $total++;
                if ($tr === null) {
                    $missing++;
                }
            }
            if ($pageOut !== []) {
                $out[$page['path']] = $pageOut;
            }
        }

        if ($jsTexts !== []) {
            $dict = JsDictionary::get($locale);
            $jsOut = [];
            $jsMissing = 0;
            foreach (array_keys($jsTexts) as $fr) {
                $fr = (string) $fr;
                $tr = $dict[$fr] ?? null;
                $jsOut[substr(sha1($fr), 0, 16)] = ['type' => 'js', 'group' => '', 'fr' => $fr, $locale => $tr];
                if ($tr === null) {
                    $jsMissing++;
                }
            }
            $out[JsDictionary::PATH] = $jsOut;
            $total += count($jsOut);
            $missing += $jsMissing;
            $this->info('Textes des scripts : '.count($jsOut)." (à traduire : {$jsMissing})");
        }

        $dir = storage_path('app/translations');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $file = $dir.'/extract-'.$locale.'.json';
        file_put_contents($file, json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        $this->info('Pages traitées : '.count($out));
        $this->info("Segments de texte : {$total} (à traduire : {$missing})");
        if ($failed !== []) {
            $this->warn('Pages non rendues (ignorées) : '.implode(', ', $failed));
        }
        $this->line("Fichier écrit : {$file}");
        $this->line("Remplissez les champs \"en\" puis : php artisan trad:import {$file}");

        return self::SUCCESS;
    }
}
