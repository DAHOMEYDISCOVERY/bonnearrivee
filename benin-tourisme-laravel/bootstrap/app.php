<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Langue de la requête (FR par défaut, /en pour l'anglais). Global,
        // donc exécuté AVANT le routage pour réécrire le chemin /en -> FR.
        $middleware->prepend(\App\Http\Middleware\SetLocale::class);

        // Adresse unique pour le référencement : http → https, www → sans www,
        // et « noindex » sur le sous-domaine d'administration. Placé avant la
        // langue pour rediriger avant tout traitement (voir CanonicalHost).
        $middleware->prepend(\App\Http\Middleware\CanonicalHost::class);

        // Le site est éditorial ; le seul espace authentifié est /admin (Filament).
        // Sans cette redirection, une visite non authentifiée sur /admin lève
        // AuthenticationException que Laravel tente de rediriger vers route('login')
        // — laquelle n'existe pas ici, d'où un 500. On redirige vers /admin/login.
        // Visiteur non connecté : « Mon espace » renvoie vers sa propre page de connexion,
        // le reste (back-office) vers celle de l'administration.
        $middleware->redirectGuestsTo(fn (\Illuminate\Http\Request $request) => $request->is('espace', 'espace/*')
            ? route('espace.connexion')
            : route('filament.admin.auth.login'));

        // Administration sur son sous-domaine (si ADMIN_DOMAIN est renseigné) :
        // /admin du site y renvoie, et le sous-domaine ne sert pas le site public.
        $middleware->web(prepend: [\App\Http\Middleware\AdminHost::class]);

        // Feuilles de style déclarées dans le contenu remontées dans le <head> : la
        // page s'affiche directement mise en forme, sans « saut » au chargement
        // (voir HoistStylesheets). Placé en tête pour traiter la page finale.
        $middleware->web(prepend: [\App\Http\Middleware\HoistStylesheets::class]);

        // Référencement : JSON-LD calculé (WebSite, WebPage, fil d'Ariane, lieux),
        // og:locale par langue (voir SeoMarkup). Traite la page finale, traduite.
        $middleware->web(prepend: [\App\Http\Middleware\SeoMarkup::class]);

        // Bibliothèques JavaScript du thème chargées seulement si la page en a
        // l'usage (lecteur vidéo, dates, curseurs) : voir AllegerScripts.
        $middleware->web(prepend: [\App\Http\Middleware\AllegerScripts::class]);

        // Cache des pages : la page finale est resservie telle quelle aux
        // visiteurs suivants (voir PageCache). Placé en tête du groupe web pour
        // éviter tout recalcul ; la réécriture des liens par langue (SetLocale,
        // global) reste appliquée.
        $middleware->web(prepend: [\App\Http\Middleware\PageCache::class]);

        // Inscription à la lettre : formulaire de l'accueil, page mise en cache.
        // Protégée par pot de miel, limite de débit et double confirmation par
        // e-mail ; le jeton CSRF d'une page en cache ne serait pas celui du visiteur.
        // Même raison pour le chat KWAABO (protégé par même origine, pot de miel et limites).
        $middleware->validateCsrfTokens(except: ['lettre/inscription', 'kwaabo/question', 'pub/mesure']);

        // Une seule version, calculée, pour les CSS/JS du projet sur toutes les
        // pages (voir VersionProjectAssets).
        $middleware->web(append: [\App\Http\Middleware\VersionProjectAssets::class]);

        // « Textes et images » : publie sur chaque page les textes, photos et
        // liens modifiés au back-office (voir ContentLayer).
        $middleware->web(append: [\App\Http\Middleware\ApplyContentLayer::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
