<?php

namespace App\Providers;

use App\Models\Page;
use App\Services\Aggregator\DahomeyDiscoverySource;
use App\Services\Aggregator\PetitTrainSource;
use App\Services\Aggregator\WpRestClient;
use App\Support\DatabasePageRepository;
use App\Support\FilePageRepository;
use App\Support\PageRepository;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bascule progressive vers la base : dès que la table `pages` existe et
        // qu'elle est peuplée, elle est la source autoritative ; sinon on
        // retombe sur `resources/pages.php`. Ce fallback couvre l'installation
        // minimale (sans migration) et le premier boot avant seeder.
        $this->app->singleton(
            PageRepository::class,
            function (): PageRepository {
                if ($this->baseAlimentée()) {
                    return new DatabasePageRepository;
                }

                return new FilePageRepository(resource_path('pages.php'));
            },
        );

        // Aggregator : chaque source reçoit son propre client, préconfiguré
        // avec l'URL et les éventuelles clés WooCommerce du site correspondant.
        $this->app->singleton(DahomeyDiscoverySource::class, function ($app) {
            $cfg = config('services.aggregator.dahomey');
            $verify = (bool) config('services.aggregator.verify_ssl', true);

            return new DahomeyDiscoverySource(
                new WpRestClient($cfg['base_url'], $cfg['consumer_key'] ?? null, $cfg['consumer_secret'] ?? null, $verify),
            );
        });

        $this->app->singleton(PetitTrainSource::class, function ($app) {
            $cfg = config('services.aggregator.petit_train');
            $verify = (bool) config('services.aggregator.verify_ssl', true);

            return new PetitTrainSource(
                new WpRestClient($cfg['base_url'], $cfg['consumer_key'] ?? null, $cfg['consumer_secret'] ?? null, $verify),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Cache des pages : toute modification enregistrée (pages, textes et images,
        // mise en page, publicités, restaurants…) le vide. Les inscriptions à la
        // lettre et les commandes ne changent pas les pages.
        foreach (['eloquent.saved: *', 'eloquent.deleted: *'] as $__evt) {
            \Illuminate\Support\Facades\Event::listen($__evt, static function (string $evenement): void {
                foreach (['NewsletterSubscriber', 'RestoOrder', 'RestoAccessToken', 'User'] as $__ignore) {
                    if (str_ends_with($evenement, '\\'.$__ignore)) {
                        return;
                    }
                }
                \App\Http\Middleware\PageCache::invalider();
            });
        }

        // Référencement : title et meta description visés par page (config/seo.php,
        // voir App\Support\Seo), appliqués aux trois gabarits de <head>.
        \Illuminate\Support\Facades\View::composer(
            ['partials.head.standard', 'partials.head.listing', 'partials.head.offre'],
            static function (\Illuminate\View\View $view): void {
                try {
                    $data = $view->getData();
                    $partage = \Illuminate\Support\Facades\View::shared('baUrlFr');
                    $chemin = is_string($partage) && $partage !== '' ? $partage : request()->getPathInfo();
                    $seo = \App\Support\Seo::pour(
                        $chemin,
                        isset($data['title']) ? (string) $data['title'] : null,
                        isset($data['description']) ? (string) $data['description'] : null,
                    );
                    if ($seo['title'] !== null) {
                        $view->with('title', $seo['title']);
                    }
                    $view->with('description', $seo['description']);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        );
    }

    /**
     * La table `pages` existe et contient au moins une entrée.
     *
     * On isole le test de schéma dans un try/catch : sur une installation neuve
     * sans migration, `Schema::hasTable` peut lever, et on doit alors retomber
     * proprement sur le fichier plutôt que planter le boot de l'application.
     */
    private function baseAlimentée(): bool
    {
        try {
            return Schema::hasTable('pages') && Page::query()->exists();
        } catch (\Throwable) {
            return false;
        }
    }
}
