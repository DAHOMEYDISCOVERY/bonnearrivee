<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\ImageOptimizer;
use Illuminate\Console\Command;

/**
 * Allège les photos déjà envoyées depuis l'administration (pages, menus,
 * restaurants, campagnes) : 1920 px au plus, recompressées, même nom et même adresse.
 * Les originaux sont copiés dans storage/app/images-originales/ avant toute modification.
 *
 *   php artisan images:optimiser --simulation   liste ce qui serait allégé, sans rien toucher
 *   php artisan images:optimiser                allège
 */
final class ImagesOptimiser extends Command
{
    protected $signature = 'images:optimiser {--simulation : affiche seulement ce qui serait allégé}';

    protected $description = 'Allège les photos envoyées depuis l’administration (originaux conservés)';

    public function handle(): int
    {
        if (! function_exists('imagecreatetruecolor')) {
            $this->error('L’extension PHP GD n’est pas disponible sur ce serveur : rien n’a été modifié.');

            return self::FAILURE;
        }

        $dossiers = array_filter([public_path('assets/img/uploads'), storage_path('app/public')], 'is_dir');
        $simulation = (bool) $this->option('simulation');
        $n = 0;
        $avant = 0;
        $apres = 0;

        foreach ($dossiers as $dossier) {
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dossier, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) {
                if (! $f->isFile() || ! preg_match('/\.(jpe?g|png|webp)$/i', $f->getFilename())) {
                    continue;
                }
                $r = ImageOptimizer::optimiser($f->getPathname(), $simulation);
                if ($r['statut'] !== 'optimisee') {
                    if ($r['statut'] === 'echec') {
                        $this->warn('  ! non traitée : '.$this->court($f->getPathname()));
                    }

                    continue;
                }
                $n++;
                $avant += $r['avant'];
                $apres += $r['apres'];
                $this->line(sprintf('  %s  %s%s', $this->court($f->getPathname()), $this->ko($r['avant']), $simulation ? '' : ' → '.$this->ko($r['apres'])));
            }
        }

        if ($n === 0) {
            $this->info('Aucune photo à alléger.');
        } elseif ($simulation) {
            $this->info($n.' photo(s) à alléger ('.$this->ko($avant).' au total). Relancez sans --simulation pour les traiter.');
        } else {
            $this->info($n.' photo(s) allégée(s) : '.$this->ko($avant).' → '.$this->ko($apres).'. Originaux dans storage/app/images-originales/.');
        }

        return self::SUCCESS;
    }

    private function court(string $p): string
    {
        return ltrim(str_replace([base_path(), '\\'], ['', '/'], $p), '/');
    }

    private function ko(int $o): string
    {
        return $o >= 1048576 ? number_format($o / 1048576, 1, ',', ' ').' Mo' : round($o / 1024).' Ko';
    }
}
