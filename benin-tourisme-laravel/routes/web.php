<?php

declare(strict_types=1);

use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
 * L'admin est entierement gere par Filament via AdminPanelProvider :
 *  - /admin -> dashboard
 *  - /admin/login -> page de login native Filament (filament.admin.auth.login)
 *  - /admin/* -> ressources Filament (restaurants, pages, utilisateurs...)
 * Les anciennes routes custom (AuthController, PageAdminController) sont
 * supprimees pour eviter le conflit avec les routes Filament.
 */

/*
 * Le sitemap est publié avant la route attrape-tout, pour ne pas être avalé
 * par elle. Il liste toutes les pages du registre en une seule requête.
 */
Route::get('/sitemap.xml', [SitemapController::class, 'xml'])->name('sitemap');

/*
 * Endpoint d'upload d'images depuis l'editeur HTML du back-office.
 * Protege par le middleware 'auth' + check du role 'editor' cote controller.
 */
Route::middleware(['web', 'auth'])->prefix('admin/media')->name('admin.media.')->group(function () {
    Route::post('/upload',  [\App\Http\Controllers\Admin\MediaController::class, 'upload'])->name('upload');
    Route::post('/replace', [\App\Http\Controllers\Admin\MediaController::class, 'replace'])->name('replace');
    Route::post('/destroy', [\App\Http\Controllers\Admin\MediaController::class, 'destroy'])->name('destroy');
});

/*
 * Recherche globale (option B) : moteur Laravel natif qui remplace l'ancien
 * composant web `<woody-search-engine>` (dependait d'une API Woody externe).
 * Interroge restaurants, pages editoriales et evenements.
 */
Route::get('/recherche', [SearchController::class, 'index'])->name('recherche');
Route::get('/recherche/suggest', [SearchController::class, 'suggest'])->name('recherche.suggest');

/*
 * Vestige WordPress : le script `eskalad-default.js` (analytics du thème) appelle
 * `/wp-json/woody/cookie-toolbox` en dur. Sans cet endpoint, le catch-all
 * répond 404 et Eskalad log « Unable to create cookie toolbox ». On lui rend un
 * JSON vide pour qu'il se taise sans avoir à retirer le script.
 */
Route::get('/wp-json/woody/cookie-toolbox', fn () => response()->json([
    // Format attendu par eskalad-default.js : `s.options.customize` doit
    // exister, `s.toolbox` doit être une chaîne HTML (vide = pas de bandeau).
    'options' => [
        'customize' => (object) [],
        'services'  => [],
        'consent'   => (object) [],
    ],
    'toolbox' => '',
]));

/*
 * Page dédiée à la carte interactive du Bénin (4 niveaux : monde, Afrique
 * de l'Ouest, golfe de Guinée, 12 départements). Publiée en route explicite
 * plutôt qu'ajoutée au registre pour que le fichier fourni reste isolé
 * — un simple retrait de la route et du fichier vue suffit à rollback.
 */
Route::view('/carte-du-benin', 'pages.carte-du-benin', [
    'title' => 'Carte interactive du Bénin',
    'description' => 'Explorez le Bénin en quatre niveaux : les vols directs depuis Cotonou, l\'Afrique de l\'Ouest, le golfe de Guinée, et les 12 départements.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('carte-du-benin');

/*
 * Page « Bénin en Fête » : agenda des grands événements culturels
 * (Vodun Days, Festival des Masques, JISTNA, La Gaani, Weloveya).
 * Elle figure aussi au registre des pages (back-office « Pages ») : la route
 * passe donc par PageController, sans quoi elle masquait la version enregistrée
 * au back-office. Même vue, même titre, même description qu'avant.
 */
Route::get('/benin-en-fete', [PageController::class, 'show'])
    ->defaults('path', '/benin-en-fete')
    ->name('benin-en-fete');

/*
 * Fiches détaillées d'un événement de « Bénin en Fête ». Le slug est
 * résolu par le contrôleur qui charge le tableau `resources/data/events.php`.
 */
Route::get('/benin-en-fete/{slug}', function (string $slug) {
    $events = require resource_path('data/benin-events.php');
    abort_unless(isset($events[$slug]), 404, "Aucun événement pour « {$slug} ».");
    $e = $events[$slug];
    // Identité propre de la fiche : ordre, titres, section « signature »,
    // photos (resources/data/benin-events-identite.php).
    $identites = is_file(resource_path('data/benin-events-identite.php')) ? require resource_path('data/benin-events-identite.php') : [];
    $identite = $identites[$slug] ?? [];
    $e = array_replace_recursive($e, $identite['remplace'] ?? []);
    unset($identite['remplace']);
    $e = array_replace($e, $identite);

    return view('pages.benin-en-fete.event', [
        'title' => $e['title'] . ' | Bonne Arrivée',
        'description' => $e['description'],
        'activeMenu' => null,
        'headProfile' => 'standard',
        'customContent' => null,
        'event' => $e,
        'slug' => $slug,
    ]);
})->where('slug', '[a-z0-9-]+')->name('benin-en-fete.event');

/*
 * Page « À propos » — présentation de Dahomey Discovery et du portail
 * Bonne Arrivée. Remplace l'ancien /a-propos-de-lanpt (nom hérité).
 */
/*
 * Page listing thématique « La vie s'émerveille au Bénin » — équivalent du
 * « La vie s'invente à Mayotte » de l'original. Onze escales illustrées vers
 * les fiches éditoriales existantes. Route explicite pour rester hors du
 * registre (fichier de vue autonome).
 */
Route::view('/explorez/la-vie-semerveille-au-benin', 'pages.explorez.la-vie-semerveille-au-benin', [
    'title' => 'La vie s\'émerveille au Bénin | Bonne Arrivée',
    'description' => 'Onze escales pour comprendre le Bénin : Pendjari, Ganvié, Abomey, Ouidah, Atacora, Tanougou, vodun, betammaribé, cuisine du terroir.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('la-vie-semerveille');

Route::get('/sejourner/restaurants', function () {
    // Répertoire libre (plus de paiement sur cette page) : toutes les fiches
    // publiées, les adresses testées par Dahomey Discovery en premier.
    $restos = collect();
    try {
        $restos = \App\Models\Restaurant::published()
            ->orderByDesc('coup_de_coeur')
            ->orderBy('sort_order')
            ->orderBy('nom')
            ->get();
    } catch (\Throwable $e) {
        report($e);
    }

    return view('pages.sejourner.restaurants', [
        'title' => 'Où manger au Bénin — restaurants, maquis, cafés | Bonne Arrivée',
        'description' => 'Le répertoire gratuit des restaurants, maquis, cafés et bars du Bénin. Les adresses marquées d’une étoile ont été testées par la rédaction.',
        'activeMenu' => null,
        'headProfile' => 'standard',
        'customContent' => null,
        'restos' => $restos,
    ]);
})->name('restaurants');

/*
 * Rubriques « Organisez » : carnets d'adresses Où sortir, Se déplacer, Se divertir, Se dépenser.
 * Une vue et un design propres à chaque rubrique (pages.sejourner.organisez.*),
 * contenus communs dans resources/data/organisez.php (lus par App\Support\Organisez).
 * Où dormir (/sejourner/hebergements) et Où manger (/sejourner/restaurants) restent
 * servis par leurs pages existantes.
 */
foreach ([
    'ou-sortir' => ['Où sortir au Bénin — bars, musique live, plages au couchant', 'Bars et terrasses, musique live, plages au coucher du soleil et scènes du Bénin : les adresses et les quartiers où sortir à Cotonou, Porto-Novo, Ouidah et Grand-Popo.'],
    'se-deplacer' => ['Se déplacer au Bénin — location de véhicules, transferts, bus', 'Location de voiture avec chauffeur et transferts aéroport avec Dahomey Discovery, zémidjans, applications, bus vers le Nord, pirogues : toutes les solutions pour circuler au Bénin.'],
    'se-divertir' => ['Se divertir au Bénin — musées, art, cinéma, sorties en famille', 'Musées et palais royaux, art contemporain, cinéma, nature et sorties en famille : les meilleures idées pour se divertir au Bénin.'],
    'se-depenser' => ['Se dépenser au Bénin — marathons, vélo, golf, surf, randonnée', 'Marathons de Cotonou et Parakou, Tour cycliste du Bénin, golf à Ouidah, padel, surf, pagaie sur le lac Ahémé et randonnée dans l’Atacora : où faire du sport au Bénin.'],
] as $__slug => [$__titre, $__desc]) {
    Route::view('/sejourner/'.$__slug, 'pages.sejourner.organisez.'.$__slug, [
        'title' => $__titre.' | Bonne Arrivée',
        'description' => $__desc,
        'activeMenu' => null,
        'headProfile' => 'standard',
        'customContent' => null,
        'rubrique' => $__slug,
    ])->name('organisez.'.$__slug);
}

/*
 * Ambassades au Bénin : annuaire des représentations diplomatiques à Cotonou
 * (données dans resources/data/ambassades.php). Lien dans le pied de page.
 */
Route::view('/ambassades-au-benin', 'pages.ambassades', [
    'title' => 'Ambassades au Bénin — adresses, contacts et plans à Cotonou | Bonne Arrivée',
    'description' => 'Toutes les ambassades et représentations diplomatiques au Bénin : adresses à Cotonou, téléphones, e-mails, horaires, quartiers et conseils pour vos démarches consulaires.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('ambassades');

/*
 * Guides pratiques (audit SEO, décembre 2026) : une vue commune, contenus dans
 * resources/data/guides.php. Title et description : config/seo.php.
 */
foreach ([
    '/explorez/que-voir-au-benin' => ['que-voir-au-benin', 'Que voir au Bénin : les incontournables', 'guide.que-voir'],
    '/explorez/cotonou' => ['cotonou', 'Que faire à Cotonou ? Visites, marchés, sorties', 'guide.cotonou'],
    '/sejourner/toutes-les-infos-pratiques/budget' => ['budget', 'Budget voyage au Bénin : combien prévoir ?', 'guide.budget'],
    '/activites/sur-les-traces-de-lhistoire/retour-aux-racines' => ['retour-aux-racines', 'Retour aux racines : tourisme de mémoire au Bénin', 'guide.racines'],
    '/explorez/itineraires/benin-en-7-jours' => ['itineraire-7-jours', 'Le Bénin en 7 jours : itinéraire jour par jour', 'guide.itineraire-7'],
    '/explorez/itineraires/benin-en-10-jours' => ['itineraire-10-jours', 'Le Bénin en 10 jours : de la côte à l’Atacora', 'guide.itineraire-10'],
    '/explorez/itineraires/benin-en-14-jours' => ['itineraire-14-jours', 'Le Bénin en 14 jours : le grand tour du pays', 'guide.itineraire-14'],
    '/explorez/les-cinq-benin/le-centre-mystique/dassa-zoume' => ['dassa-zoume', 'Dassa-Zoumè : collines, grotte d’Arigbo, que voir', 'guide.dassa-zoume'],
    '/explorez/les-cinq-benin/le-grand-nord/natitingou' => ['natitingou', 'Natitingou : que voir, chutes de Kota, tata somba', 'guide.natitingou'],
    '/explorez/les-cinq-benin/le-grand-nord/parakou' => ['parakou', 'Parakou : palais royal, marchés, que faire', 'guide.parakou'],
    '/explorez/les-cinq-benin/le-grand-nord/tata-somba' => ['tata-somba', 'Tata somba : visiter les maisons de l’Atacora', 'guide.tata-somba'],
    '/explorez/les-cinq-benin/le-grand-nord/djougou' => ['djougou', 'Djougou et les villages taneka : que voir', 'guide.djougou'],
    '/explorez/le-littoral-et-les-lacs/lac-aheme-possotome' => ['lac-aheme-possotome', 'Lac Ahémé et Possotomè : pirogue, source, villages', 'guide.lac-aheme'],
] as $__chemin => [$__guide, $__titre, $__nom]) {
    // Les tata somba ont leur propre mise en page éditoriale.
    Route::view($__chemin, $__guide === 'tata-somba' ? 'pages.guides.tata-somba' : 'pages.guides.guide', [
        'title' => $__titre,
        'description' => null,
        'activeMenu' => null,
        'headProfile' => 'standard',
        'customContent' => null,
        'guide' => $__guide,
    ])->name($__nom);
}

/*
 * Rubrique « Le Bénin en questions » : sommaire et articles de conseil
 * (contenu : resources/data/conseils.php ; vues : resources/views/pages/conseils).
 */
Route::view('/conseils-voyage', 'pages.conseils.index', [
    'title' => 'Conseils de voyage au Bénin : vos questions, nos réponses',
    'description' => 'Sécurité, budget, visa, vaccins, guide, transports, où dormir, que voir : 39 réponses franches aux questions des voyageurs avant de partir au Bénin.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('conseils.index');
foreach ((require resource_path('data/conseils.php'))['articles'] as $__slug => $__art) {
    Route::view('/conseils-voyage/'.$__slug, 'pages.conseils.article', [
        'title' => $__art['seo'],
        'description' => $__art['description'],
        'activeMenu' => null,
        'headProfile' => 'standard',
        'customContent' => null,
        'article' => $__slug,
    ])->name('conseils.'.$__slug);
}

/*
 * Régie publicitaire : offre, emplacements, tarifs (App\Support\Regie, prix
 * modifiables dans l'admin) et demande de réservation. Lien dans le pied de page.
 */
Route::view('/regie-publicitaire', 'pages.regie-publicitaire', [
    'title' => 'Régie publicitaire — bannières et tarifs | Bonne Arrivée',
    'description' => 'Annoncez sur bonnearrivee.bj, le portail du tourisme au Bénin : bannières pleine largeur sur les pages Où dormir, Où manger, Où sortir, Se déplacer, Se divertir et Se dépenser. Tarifs, emplacements et réservation.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('regie');

// Wa Dùnù — flow commande + magic link + catalogue prive
// Limites de débit : 10 commandes et 30 validations par minute et par visiteur,
// pour empêcher le remplissage de la table des commandes et les essais en série.
Route::post('/restaurants/order', [\App\Http\Controllers\WadunuController::class, 'createOrder'])
    ->middleware('throttle:10,1')
    ->name('wadunu.order.create');
// GET : redirection de KKiaPay vers l'URL `callback` après paiement ;
// POST : appel AJAX de la page à l'événement « success » du widget.
Route::match(['get', 'post'], '/restaurants/paid/{order}', [\App\Http\Controllers\WadunuController::class, 'paidCallback'])
    ->middleware('throttle:30,1')
    ->name('wadunu.paid.callback');
Route::get('/mes-restos/{token}', [\App\Http\Controllers\WadunuController::class, 'catalog'])
    ->name('wadunu.catalog');
Route::get('/mes-restos/{token}/pdf', [\App\Http\Controllers\WadunuController::class, 'catalogPdf'])
    ->name('wadunu.catalog.pdf');

Route::view('/quand-partir', 'pages.quand-partir', [
    'title' => 'Quand partir au Bénin ? Climat et saisons | Bonne Arrivée',
    'description' => 'Grille climat 12 mois × 5 régions du Bénin. Saison sèche, saison des pluies, harmattan : choisir la meilleure période selon votre destination.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('quand-partir');

Route::view('/guide-conversation', 'pages.guide-conversation', [
    'title' => 'Guide de conversation Fon / Yoruba | Bonne Arrivée',
    'description' => 'Les phrases utiles en fon et en yoruba : bonjour, merci, au marché, se repérer. Vingt-cinq expressions pour dialoguer avec les Béninois.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('guide-conversation');

Route::view('/timeline-benin', 'pages.timeline-benin', [
    'title' => 'Timeline historique du Bénin | Bonne Arrivée',
    'description' => 'Une brève histoire du Bénin en trente-cinq dates : des royaumes fon d\'Abomey aux Vodun Days d\'aujourd\'hui.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('timeline-benin');

Route::view('/convertisseur', 'pages.convertisseur', [
    'title' => 'Convertisseur XOF ↔ EUR / USD | Bonne Arrivée',
    'description' => 'Convertissez le franc CFA en euro, dollar ou livre sterling. Parité XOF/EUR fixe, repères de prix courants au Bénin.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('convertisseur');

Route::view('/agenda', 'pages.agenda', [
    'title' => 'Agenda annuel du Bénin | Bonne Arrivée',
    'description' => 'Douze mois de festivals, fêtes coutumières et temps forts culturels au Bénin. Vodun Days, JISTNA, Weloveya, Festival des Masques, La Gaani.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('agenda');

Route::view('/checklist', 'pages.checklist', [
    'title' => 'Checklist voyage au Bénin | Bonne Arrivée',
    'description' => 'Trente-cinq points cochables pour préparer votre séjour : documents, santé, argent, bagages. Sauvegarde automatique sur votre appareil.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('checklist');

// Galerie photo « Regards » (albums : resources/data/galerie.php).
Route::view('/galerie', 'pages.galerie', [
    'title' => 'Galerie photo : Ouidah, du sel à la mer | Bonne Arrivée',
    'description' => 'Trente-cinq photographies de Ouidah : le sel de la lagune, la Porte du Non-Retour, la mangrove, les pirogues de la Route des Pêches et les rues du centre ancien.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('galerie');

// Page « Vous êtes hors ligne » de l'application installable (servie par public/sw.js sans réseau).
Route::view('/hors-ligne', 'pages.hors-ligne', [
    'title' => 'Vous êtes hors ligne | Bonne Arrivée',
    'description' => 'Pages de Bonne Arrivée consultables sans connexion.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('hors-ligne');

Route::view('/a-propos', 'pages.a-propos.index', [
    'title' => 'À propos — Bonne Arrivée',
    'description' => 'Bonne Arrivée, Portail du Tourisme et de l’Attractivité au Bénin : un site d’information ; les services pratiques sont assurés par les partenaires de son écosystème.',
    'activeMenu' => null,
    'headProfile' => 'standard',
    'customContent' => null,
])->name('a-propos');

/*
 * Redirection permanente de l'ancien URL /a-propos-de-lanpt vers /a-propos.
 * Préserve les backlinks externes (moteurs, réseaux sociaux).
 */
Route::redirect('/a-propos-de-lanpt', '/a-propos', 301);

/*
 * Bascule de langue : mémorise le choix dans un cookie (1 an) puis redirige
 * vers la page demandée dans la bonne langue. Permet notamment de revenir au
 * français même si une autre langue est mémorisée dans le cookie (voir SetLocale).
 */
Route::get('/langue/{loc}', function (string $loc) {
    $loc = \App\Support\Locales::supported($loc) ? $loc : 'fr';
    $to = (string) request()->query('to', '/');
    $to = '/'.ltrim($to, '/');
    if (! preg_match('#^/[A-Za-z0-9/_\-.]*$#', $to)) {
        $to = '/';
    }
    $target = \App\Support\Locales::path($loc, $to);

    return redirect($target)->withCookie(cookie('ba_locale', $loc, 525600));
})->where('loc', implode('|', \App\Support\Locales::codes()))->name('langue');

/*
 * Le site est entièrement éditorial : une route unique résout n'importe quel
 * chemin auprès du registre des pages. Les URL du miroir sont conservées à
 * l'identique, sans « index.html » ni extension.
 */
// KWAABO, le guide virtuel : questions du chat (POST, voir KwaaboController et config/kwaabo.php).
Route::post('/kwaabo/question', [\App\Http\Controllers\KwaaboController::class, 'question'])
    ->middleware('throttle:20,1')->name('kwaabo.question');

// « Mon espace » : comptes visiteurs (garde « membre »), profil voyageur et demandes
// (conseiller voyage, espace publicitaire) traitées dans le back-office. Voir EspaceController.
Route::prefix('espace')->group(function () {
    $E = \App\Http\Controllers\EspaceController::class;
    Route::get('/inscription', [$E, 'inscription'])->name('espace.inscription');
    Route::post('/inscription', [$E, 'inscrire'])->middleware('throttle:6,1')->name('espace.inscrire');
    Route::get('/connexion', [$E, 'connexion'])->name('espace.connexion');
    Route::get('/etat', [$E, 'etat'])->middleware('throttle:60,1')->name('espace.etat');
    Route::post('/connexion', [$E, 'connecter'])->middleware('throttle:10,1')->name('espace.connecter');
    Route::get('/mot-de-passe-oublie', [$E, 'oubli'])->name('espace.oubli');
    Route::post('/mot-de-passe-oublie', [$E, 'envoyerLien'])->middleware('throttle:5,1')->name('espace.oubli.envoyer');
    Route::get('/reinitialiser/{token}', [$E, 'reinitialisation'])->name('espace.reinitialiser');
    Route::post('/reinitialiser', [$E, 'reinitialiser'])->middleware('throttle:10,1')->name('espace.reinitialiser.enregistrer');

    Route::middleware('auth:membre')->group(function () use ($E) {
        Route::post('/deconnexion', [$E, 'deconnecter'])->name('espace.deconnexion');
        Route::get('/profil', [$E, 'profil'])->name('espace.profil');
        Route::post('/profil', [$E, 'majProfil'])->name('espace.profil.enregistrer');
        Route::post('/mot-de-passe', [$E, 'majMotDePasse'])->name('espace.mdp');
        Route::get('/demandes', [$E, 'demandes'])->name('espace.demandes');
        Route::get('/demandes/nouvelle', [$E, 'nouvelle'])->name('espace.nouvelle');
        Route::post('/demandes', [$E, 'enregistrer'])->middleware('throttle:10,1')->name('espace.demandes.enregistrer');
        Route::get('/demandes/{demande}', [$E, 'demande'])->name('espace.demande');
        Route::post('/demandes/{demande}/annuler', [$E, 'annuler'])->name('espace.annuler');
    });
});
Route::get('/espace', [\App\Http\Controllers\EspaceController::class, 'tableau'])->middleware('auth:membre')->name('espace');

// Régie : mesure des affichages et des clics des annonces (voir PubStatsController et
// /assets/ba-pub-stats.js), et rapport privé de chaque annonceur (lien secret, non indexé).
Route::post('/pub/mesure', [\App\Http\Controllers\PubStatsController::class, 'mesure'])
    ->middleware('throttle:120,1')->name('pub.mesure');
Route::get('/pub/rapport/{jeton}', [\App\Http\Controllers\PubStatsController::class, 'rapport'])
    ->middleware('throttle:30,1')->name('pub.rapport');

// Lettre mensuelle : inscription (POST), confirmation et désinscription par lien.
Route::post('/lettre/inscription', [\App\Http\Controllers\NewsletterController::class, 'inscrire'])
    ->middleware('throttle:6,1')->name('lettre.inscription');
Route::get('/lettre/confirmer/{token}', [\App\Http\Controllers\NewsletterController::class, 'confirmer'])
    ->where('token', '[A-Za-z0-9]{20,64}')->name('lettre.confirmer');
Route::get('/lettre/desinscription/{token}', [\App\Http\Controllers\NewsletterController::class, 'desinscrire'])
    ->where('token', '[A-Za-z0-9]{20,64}')->name('lettre.desinscription');

Route::get('/{path?}', [PageController::class, 'show'])
    ->where('path', '.*')
    ->name('page');
