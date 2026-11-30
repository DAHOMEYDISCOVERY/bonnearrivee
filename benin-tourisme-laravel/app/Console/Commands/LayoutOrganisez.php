<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\SiteSetting;
use App\Support\SiteLayout;
use Illuminate\Console\Command;

/**
 * Met à jour les cartes du sous-menu « Organisez » dans l'en-tête enregistré
 * depuis le back-office (« Mise en page »), avec celles de config/site_layout.php :
 * Où dormir, Où manger, Où sortir, Se déplacer, Se divertir.
 *
 * Seul le bloc de cartes de l'entrée « Organisez » change : les autres entrées
 * du menu, leur ordre et le pied de page restent tels qu'enregistrés.
 * L'ancienne valeur est sauvegardée dans storage/app/backups/ avant écriture.
 */
final class LayoutOrganisez extends Command
{
    protected $signature = 'layout:organisez {--dry-run : Affiche le changement sans rien enregistrer}';

    protected $description = 'Remplace les cartes du sous-menu « Organisez » de l\'en-tête enregistré par celles du code.';

    public function handle(): int
    {
        $saved = SiteSetting::read(SiteLayout::HEADER_KEY);
        if (! is_array($saved) || empty($saved['menu']) || ! is_array($saved['menu'])) {
            $this->info('Aucun en-tête enregistré dans le back-office : le menu du code s\'applique déjà.');

            return self::SUCCESS;
        }

        $defaut = $this->organisez(SiteLayout::defaultHeader()['menu'] ?? []);
        if ($defaut === null) {
            $this->error('Entrée « Organisez » introuvable dans config/site_layout.php.');

            return self::FAILURE;
        }
        $cartesDefaut = $this->blocCartes($defaut['item']);
        if ($cartesDefaut === null) {
            $this->error('Bloc de cartes « Organisez » introuvable dans config/site_layout.php.');

            return self::FAILURE;
        }
        $nouvelles = $defaut['item']['blocks'][$cartesDefaut]['items'];

        $cible = $this->organisez($saved['menu']);
        if ($cible === null) {
            $this->error('Entrée « Organisez » (lien /sejourner) introuvable dans le menu enregistré. Rien n\'a été modifié.');

            return self::FAILURE;
        }
        $item = $cible['item'];
        $bloc = $this->blocCartes($item);
        $avant = $bloc !== null ? array_map(fn ($c) => ($c['title'] ?? '?').' → '.($c['url'] ?? '?'), $item['blocks'][$bloc]['items'] ?? []) : [];

        if ($bloc === null) {
            // Pas de bloc de cartes reconnu : on reprend le bloc du code tel quel.
            $item['blocks'] = array_values(array_merge($item['blocks'] ?? [], [$defaut['item']['blocks'][$cartesDefaut]]));
        } else {
            $item['blocks'][$bloc]['items'] = $nouvelles;
        }

        $this->line('Avant :');
        foreach ($avant ?: ['(aucune carte)'] as $l) {
            $this->line('  '.$l);
        }
        $this->line('Après :');
        foreach ($nouvelles as $c) {
            $this->line('  '.($c['title'] ?? '?').' → '.($c['url'] ?? '?'));
        }

        if ($this->option('dry-run')) {
            $this->warn('Simulation : rien n\'a été enregistré.');

            return self::SUCCESS;
        }

        $dossier = storage_path('app/backups');
        if (! is_dir($dossier)) {
            mkdir($dossier, 0775, true);
        }
        $fichier = $dossier.'/layout-header-'.date('Ymd-His').'.json';
        file_put_contents($fichier, json_encode($saved, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $saved['menu'][$cible['index']] = $item;
        SiteSetting::write(SiteLayout::HEADER_KEY, $saved);

        $this->info('Menu « Organisez » mis à jour. Ancienne version sauvegardée : '.$fichier);

        return self::SUCCESS;
    }

    /** @return array{index:int, item:array<string,mixed>}|null */
    private function organisez(array $menu): ?array
    {
        foreach ($menu as $i => $m) {
            if (! is_array($m)) {
                continue;
            }
            $url = rtrim((string) ($m['url'] ?? ''), '/');
            if ($url === '/sejourner' || stripos((string) ($m['label'] ?? ''), 'organis') !== false) {
                return ['index' => $i, 'item' => $m];
            }
        }

        return null;
    }

    /** Index du bloc de cartes qui contient les liens /sejourner/… */
    private function blocCartes(array $item): ?int
    {
        foreach (($item['blocks'] ?? []) as $i => $b) {
            foreach (($b['items'] ?? []) as $c) {
                if (str_starts_with((string) ($c['url'] ?? ''), '/sejourner/')) {
                    return $i;
                }
            }
        }

        return null;
    }
}
