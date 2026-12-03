<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Page;
use App\Support\PageContentStore;
use App\Support\Seo;
use Illuminate\Console\Command;

/**
 * Inscrit dans le back-office les title et meta description de l'audit SEO
 * (config/seo.php) : table `pages` (écran « Pages ») et réglages « Textes et
 * images » (titre de la page et description Google).
 *
 * Les valeurs remplacées sont d'abord sauvegardées dans
 * storage/app/seo-sauvegarde-AAAAMMJJ-HHMMSS.json : rien n'est perdu.
 *
 *   php artisan seo:appliquer --dry-run   (affiche sans rien écrire)
 *   php artisan seo:appliquer
 */
final class SeoAppliquer extends Command
{
    protected $signature = 'seo:appliquer {--dry-run : Affiche les changements sans les écrire}';

    protected $description = 'Inscrit dans le back-office les title et descriptions de l’audit SEO (config/seo.php).';

    public function handle(): int
    {
        $essai = (bool) $this->option('dry-run');
        $pages = (array) config('seo.pages', []);
        $sauvegarde = [];
        $nPages = 0;
        $nTextes = 0;

        foreach ($pages as $chemin => $cible) {
            $titre = ! empty($cible['title']) ? Seo::titre((string) $cible['title']) : null;
            $description = ! empty($cible['description']) ? (string) $cible['description'] : null;

            // 1. Écran « Pages » (table pages).
            try {
                $page = Page::query()->where('path', $chemin)->first();
            } catch (\Throwable) {
                $page = null;
            }
            if ($page !== null) {
                $avant = ['title' => $page->title, 'description' => $page->description];
                $modif = [];
                if ($titre !== null && $page->title !== $titre) {
                    $modif['title'] = $titre;
                }
                if ($description !== null && $page->description !== $description) {
                    $modif['description'] = $description;
                }
                if ($modif !== []) {
                    $sauvegarde[$chemin]['pages'] = $avant;
                    $nPages++;
                    $this->line("Pages      {$chemin} : ".implode(', ', array_keys($modif)));
                    if (! $essai) {
                        $page->fill($modif)->save();
                    }
                }
            }

            // 2. « Textes et images » : titre de la page et description Google.
            $edits = PageContentStore::edits($chemin);
            $avantEdits = $edits;
            $change = false;
            foreach (['head:title' => $titre, 'head:description' => $description] as $cle => $valeur) {
                if ($valeur !== null && isset($edits[$cle]) && is_array($edits[$cle]) && trim((string) ($edits[$cle]['value'] ?? '')) !== $valeur) {
                    $edits[$cle]['value'] = $valeur;
                    $change = true;
                }
            }
            if ($change) {
                $sauvegarde[$chemin]['textes'] = array_intersect_key($avantEdits, ['head:title' => 1, 'head:description' => 1]);
                $nTextes++;
                $this->line("Textes     {$chemin} : titre / description Google");
                if (! $essai) {
                    PageContentStore::save($chemin, $edits);
                }
            }
        }

        if ($sauvegarde === []) {
            $this->info('Rien à changer : le back-office contient déjà les textes de l’audit.');

            return self::SUCCESS;
        }

        if ($essai) {
            $this->info("Essai : {$nPages} page(s) et {$nTextes} réglage(s) « Textes et images » seraient mis à jour.");

            return self::SUCCESS;
        }

        $fichier = 'seo-sauvegarde-'.now()->format('Ymd-His').'.json';
        file_put_contents(storage_path('app/'.$fichier), json_encode($sauvegarde, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $this->info("{$nPages} page(s) et {$nTextes} réglage(s) « Textes et images » mis à jour.");
        $this->info("Anciennes valeurs sauvegardées dans storage/app/{$fichier}.");

        return self::SUCCESS;
    }
}
