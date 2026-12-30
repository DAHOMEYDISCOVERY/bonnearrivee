{{-- Galerie photo « Regards » : albums de Bonne Arrivée (données : resources/data/galerie.php).
     Protection des photos, comme sur les sites de photographie professionnels :
       - seules des copies réduites sont publiées (480, 960 et 1920 px), jamais les originaux ;
       - la signature Bonne Arrivée est intégrée à l'image : toute copie la conserve ;
       - les fichiers portent la mention de copyright (métadonnées), sans données de l'appareil ni GPS ;
       - le bouton « Télécharger » fournit la version signée ; la haute définition se demande par la page contact ;
       - pas de menu contextuel ni de glisser-déposer sur les images (simple frein, la signature fait foi). --}}
@extends('layouts.app')

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page ba-galerie-page')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection

@php
    $g = require resource_path('data/galerie.php');
    $album = $g['albums']['ouidah'];
    $dossier = $album['dossier'];
    $photos = $album['photos'];
    $chapitres = $album['chapitres'];
    $total = count($photos);
    $contact = \App\Support\Locales::path(app()->getLocale(), '/sejourner/toutes-les-infos-pratiques/nous-contacter');
    $src = fn (array $p, int $w) => $dossier.$p['nom'].'-'.$w.'.webp';
    // Photo d'ouverture : hors de la grille, pour qu'aucune image n'apparaisse deux fois.
    $couverture = ['nom' => $album['couverture']];

    // Données structurées : galerie d'images, avec droits et page de licence (lues par Google Images).
    $ld = [
        '@context' => 'https://schema.org',
        '@type' => 'ImageGallery',
        'name' => 'Regards — '.$album['titre'],
        'description' => $total.' photographies de Ouidah par Bonne Arrivée : le sel de la lagune, la Porte du Non-Retour, la mangrove, le rivage et la ville.',
        'url' => url('/galerie'),
        'author' => ['@type' => 'Organization', 'name' => 'Bonne Arrivée', 'url' => url('/')],
        'image' => array_map(fn ($p) => [
            '@type' => 'ImageObject',
            'contentUrl' => url($src($p, 1920)),
            'thumbnailUrl' => url($src($p, 480)),
            'caption' => $p['legende'],
            'width' => $p['w'],
            'height' => $p['h'],
            'creditText' => 'Bonne Arrivée',
            'creator' => ['@type' => 'Organization', 'name' => 'Bonne Arrivée'],
            'copyrightNotice' => '© Bonne Arrivée. Tous droits réservés.',
            'license' => url('/mentions-legales'),
            'acquireLicensePage' => url($contact),
        ], $photos),
    ];
@endphp

@section('headImageOg')<meta property="og:image" content="{{ url($src($couverture, 1920)) }}"/>@endsection
@section('styles')<link rel="preload" as="image" href="{{ $src($couverture, 1920) }}" imagesrcset="{{ $src($couverture, 960) }} 960w, {{ $src($couverture, 1920) }} 1920w" imagesizes="100vw">@endsection

@section('content')
<div class="content-wrapper no-terms">

    {{-- En-tête commun des pages du site (même gabarit que Où dormir, Conseils, Le vodun…) :
         titre centré sur la photo ; c'est aussi lui qui rend l'en-tête du site transparent. --}}
    <div class="woody-component woody-component-hero has-title has-pretitle tpl_02 isRel bgimg-op100 bg-black has-bgimg">
        <div class="hero-bg backgroundMedia img">
            <figure class="isRel imageObject">
                <img width="1920" height="1280" class="imageObject-img img-responsive" src="{{ $src($couverture, 1920) }}" srcset="{{ $src($couverture, 960) }} 960w, {{ $src($couverture, 1920) }} 1920w" sizes="100vw" alt="Pirogues de pêche tirées sur la plage de Ouidah" fetchpriority="high" decoding="async" draggable="false">
            </figure>
        </div>
        <div class="fullcenterbox fcbCol grid-container padd-top-md padd-bottom-md">
            <div class="hero-titles flex-container flex-dir-column align-center align-middle text-center">
                <div class="hero-texts has-pretitle has-title">
                    <span class="hero-pretitle block-span">Regards, la galerie photo</span>
                    <h1 class="hero-title">{{ $album['titre'] }}</h1>
                </div>
            </div>
        </div>
    </div>

<div class="rg" data-ba-just="non">

    {{-- Navigation par chapitre, collée en haut pendant le défilement --}}
    <nav class="rg-nav" id="rg-album" aria-label="Chapitres de l’album">
        <ul>
            @foreach($chapitres as $cle => $c)
                @php $n = collect($photos)->where('chapitre', $cle)->count(); @endphp
                <li><a href="#rg-{{ $cle }}" data-rg-lien="{{ $cle }}">{{ $c['titre'] }} <span>{{ $n }}</span></a></li>
            @endforeach
        </ul>
    </nav>

    <div class="rg-intro">
        <p>{{ $total }} photographies, une journée à Ouidah, entre la lagune et l’Atlantique. Le sel qu’on fait bouillir au bord de l’eau, la mémoire de la traite face à l’océan, les passerelles de la mangrove, les pirogues sous les cocotiers et les rues ocre du centre ancien. Touchez une photo pour l’ouvrir en grand.</p>
    </div>

    {{-- Les chapitres --}}
    @php $i = 0; @endphp
    @foreach($chapitres as $cle => $c)
        <section class="rg-chap" id="rg-{{ $cle }}" data-rg-chap="{{ $cle }}" aria-labelledby="rg-t-{{ $cle }}">
            <div class="rg-chap__tete">
                <h2 class="rg-chap__titre" id="rg-t-{{ $cle }}">{{ $c['titre'] }}</h2>
                <p class="rg-chap__intro">{{ $c['intro'] }}</p>
            </div>
            <div class="rg-grille" data-rg-grille>
                @foreach($photos as $p)
                    @continue($p['chapitre'] !== $cle)
                    @php $i++; @endphp
                    <a class="rg-photo" href="#photo-{{ $i }}" data-rg-i="{{ $i - 1 }}" style="--r:{{ round($p['w'] / $p['h'], 4) }};background-color:{{ $p['couleur'] }}" aria-label="Ouvrir la photo {{ $i }} : {{ $p['legende'] }}">
                        <img src="{{ $src($p, 480) }}" srcset="{{ $src($p, 480) }} 480w, {{ $src($p, 960) }} 960w" sizes="(min-width: 768px) 480px, 50vw" width="{{ $p['w'] }}" height="{{ $p['h'] }}" alt="{{ $p['legende'] }}" loading="lazy" decoding="async" draggable="false">
                        <span class="rg-photo__leg" aria-hidden="true">{{ $p['legende'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endforeach

    {{-- Droits et utilisation --}}
    <aside class="rg-droits" aria-labelledby="rg-droits-t">
        <div class="rg-droits__in">
            <h2 id="rg-droits-t">Ces photos vous plaisent ?</h2>
            <p>Toutes les photographies de cette galerie appartiennent à Bonne Arrivée. Le téléchargement libre est réservé à un usage personnel et conserve notre signature. Pour la presse, un partenaire ou une version en haute définition sans signature, écrivez-nous : nous répondons à chaque demande.</p>
            <a class="rg-droits__btn" href="{{ $contact }}">Demander une photo en haute définition</a>
        </div>
    </aside>
</div>
</div>

{{-- Visionneuse plein écran --}}
<div class="rg-vis" id="rg-vis" role="dialog" aria-modal="true" aria-label="Visionneuse de photos" hidden data-ba-just="non">
    <div class="rg-vis__barre">
        <p class="rg-vis__compte" aria-live="polite"><b data-rg-num>1</b> / {{ $total }} <span data-rg-chapitre></span></p>
        <div class="rg-vis__actions">
            <a class="rg-vis__bouton" data-rg-telecharger href="#" download>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11m0 0-4.5-4.5M12 15l4.5-4.5M5 19.5h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Télécharger</span>
            </a>
            <button type="button" class="rg-vis__bouton" data-rg-partager>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 15V4m0 0L8 8m4-4 4 4M6 12v6.5A1.5 1.5 0 0 0 7.5 20h9a1.5 1.5 0 0 0 1.5-1.5V12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span data-rg-partager-txt>Partager</span>
            </button>
            <button type="button" class="rg-vis__bouton rg-vis__fermer" data-rg-fermer aria-label="Fermer la visionneuse">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
        </div>
    </div>
    <figure class="rg-vis__scene">
        <img class="rg-vis__img" data-rg-img alt="" draggable="false">
        <figcaption class="rg-vis__leg" data-rg-leg></figcaption>
    </figure>
    <button type="button" class="rg-vis__fleche rg-vis__fleche--g" data-rg-prec aria-label="Photo précédente">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <button type="button" class="rg-vis__fleche rg-vis__fleche--d" data-rg-suiv aria-label="Photo suivante">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
</div>

<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/json" id="rg-donnees">{!! json_encode([
    'photos' => array_map(fn ($p) => ['g' => $src($p, 1920), 'm' => $src($p, 960), 't' => $src($p, 480), 'l' => $p['legende'], 'c' => $chapitres[$p['chapitre']]['titre'], 'n' => $p['nom'], 'r' => round($p['w'] / $p['h'], 4)], $photos),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

<style>
/* ---------- Regards : 3 couleurs — encre (vert très sombre), papier, or ---------- */
.rg{--encre:#12201a;--papier:#f4efe6;--or:#d9a520;background:var(--papier);color:var(--encre)}
.rg img,.woody-component-hero img{-webkit-user-drag:none;user-select:none;-webkit-touch-callout:none}


/* Chapitres : barre collée en haut */
.rg-nav{position:sticky;top:0;z-index:20;background:var(--encre)}
.rg-nav ul{display:flex;gap:.35rem;margin:0 auto;padding:.7rem clamp(1rem,4vw,3rem);max-width:1440px;list-style:none;overflow-x:auto;scrollbar-width:none}
.rg-nav ul::-webkit-scrollbar{display:none}
.rg-nav a{display:inline-flex;align-items:center;gap:.5rem;white-space:nowrap;min-height:40px;padding:0 1rem;border-radius:999px;color:var(--papier)!important;text-decoration:none!important;font-weight:600;font-size:.92rem;transition:background-color .2s,color .2s}
.rg-nav a span{font-size:.78rem;opacity:.6}
.rg-nav a:hover{background:rgba(244,239,230,.12)}
.rg-nav a.is-actif{background:var(--or);color:var(--encre)!important}
.rg-nav a.is-actif span{opacity:.8}
.rg-nav a:focus-visible{outline:2px solid var(--or);outline-offset:2px}

.rg-intro{max-width:760px;margin:0 auto;padding:clamp(2.5rem,6vw,4.5rem) 1.25rem 0}
.rg-intro p{margin:0;font-size:clamp(1.05rem,1.6vw,1.3rem);line-height:1.65;text-align:justify;hyphens:auto}

.rg-chap{max-width:1440px;margin:0 auto;padding:clamp(3rem,7vw,5.5rem) clamp(1rem,3vw,2.5rem) 0;scroll-margin-top:64px}
.rg-chap__tete{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.3fr);gap:clamp(1rem,4vw,4rem);align-items:end;margin:0 0 clamp(1.25rem,3vw,2rem);padding:0 .25rem}
.rg-chap__titre{margin:0;font-size:clamp(1.9rem,4vw,3.2rem);line-height:1.05;font-weight:800;letter-spacing:-.015em;color:var(--encre)}
.rg-chap__intro{margin:0;font-size:1rem;line-height:1.6;text-align:justify;hyphens:auto;max-width:62ch}

/* Grille en rangées justifiées (calculées en JS ; sans JS, grille simple) */
.rg-grille{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:8px}
.rg-grille.is-justifiee{display:flex;flex-wrap:wrap;gap:8px}
.rg-photo{position:relative;display:block;overflow:hidden;border-radius:4px;aspect-ratio:var(--r);cursor:zoom-in;outline:none}
.rg-grille.is-justifiee .rg-photo{aspect-ratio:auto}
.rg-photo img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .6s cubic-bezier(.2,.7,.2,1),opacity .4s;opacity:0}
.rg-photo img.is-chargee{opacity:1}
.rg-photo:hover img{transform:scale(1.035)}
.rg-photo__leg{position:absolute;left:0;right:0;bottom:0;padding:1.6rem .9rem .75rem;background:rgba(18,32,26,.72);color:var(--papier);font-size:.85rem;line-height:1.4;transform:translateY(100%);transition:transform .3s}
.rg-photo:hover .rg-photo__leg,.rg-photo:focus-visible .rg-photo__leg{transform:none}
.rg-photo:focus-visible{box-shadow:0 0 0 3px var(--papier),0 0 0 5px var(--encre)}

.rg-droits{margin-top:clamp(4rem,9vw,7rem);background:var(--encre);color:var(--papier)}
.rg-droits__in{max-width:760px;margin:0 auto;padding:clamp(3rem,7vw,5rem) 1.25rem}
.rg-droits h2{margin:0 0 1rem;font-size:clamp(1.6rem,3vw,2.3rem);color:var(--papier)}
.rg-droits p{margin:0 0 1.75rem;line-height:1.65;text-align:justify;hyphens:auto;opacity:.92}
.rg-droits__btn{display:inline-flex;align-items:center;min-height:48px;padding:0 1.5rem;border-radius:999px;background:var(--or);color:var(--encre)!important;font-weight:700;text-decoration:none!important}
.rg-droits__btn:focus-visible{outline:2px solid var(--papier);outline-offset:3px}

/* Visionneuse */
.rg-vis{position:fixed;inset:0;z-index:2147483600;display:grid;grid-template-rows:auto 1fr;background:#12201a;color:#f4efe6;-webkit-user-select:none;user-select:none}
.rg-vis[hidden]{display:none}
.rg-vis__barre{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:.75rem clamp(.75rem,2vw,1.5rem)}
.rg-vis__compte{margin:0;font-size:.9rem;opacity:.85}
.rg-vis__compte b{font-weight:700}
.rg-vis__compte span{margin-left:.6rem;color:#d9a520}
.rg-vis__actions{display:flex;gap:.4rem}
.rg-vis__bouton{display:inline-flex;align-items:center;gap:.45rem;min-height:42px;padding:0 .9rem;border:0;border-radius:999px;background:rgba(244,239,230,.1);color:#f4efe6!important;font:inherit;font-size:.88rem;font-weight:600;text-decoration:none!important;cursor:pointer;transition:background-color .2s}
.rg-vis__bouton:hover{background:rgba(244,239,230,.2)}
.rg-vis__bouton svg{width:19px;height:19px}
.rg-vis__fermer{width:42px;padding:0;justify-content:center}
.rg-vis__bouton:focus-visible,.rg-vis__fleche:focus-visible{outline:2px solid #d9a520;outline-offset:2px}
.rg-vis__scene{display:grid;grid-template-rows:minmax(0,1fr) auto;justify-items:center;gap:.9rem;min-height:0;margin:0;padding:0 clamp(.5rem,6vw,6rem) clamp(1rem,3vh,2rem)}
/* L'image occupe tout l'espace disponible : la vignette (déjà chargée) s'affiche en grand, floutée,
   puis le grand format la remplace, net, dès qu'il est arrivé. */
.rg-vis__img{display:block;width:100%;height:100%;min-height:0;object-fit:contain;transition:filter .35s;-webkit-user-drag:none;-webkit-touch-callout:none}
.rg-vis__img.is-sombre{filter:blur(10px)}
.rg-vis__leg{max-width:70ch;margin:0;text-align:center;font-size:.95rem;line-height:1.5;opacity:.9}
.rg-vis__fleche{position:absolute;top:50%;display:grid;place-items:center;width:52px;height:52px;margin-top:-26px;border:0;border-radius:50%;background:rgba(244,239,230,.1);color:#f4efe6;cursor:pointer;transition:background-color .2s}
.rg-vis__fleche:hover{background:rgba(244,239,230,.22)}
.rg-vis__fleche svg{width:24px;height:24px}
.rg-vis__fleche--g{left:clamp(.5rem,1.5vw,1.5rem)}
.rg-vis__fleche--d{right:clamp(.5rem,1.5vw,1.5rem)}
html.rg-vis-ouverte,html.rg-vis-ouverte body{overflow:hidden}
html.rg-vis-ouverte .kw-fab,html.rg-vis-ouverte .ba-eco,html.rg-vis-ouverte .kw-invite{visibility:hidden}

@media (max-width:767.98px){
    .rg-chap__tete{grid-template-columns:1fr;gap:.75rem}
    .rg-grille,.rg-grille.is-justifiee{gap:4px}
    .rg-photo{border-radius:2px}
    .rg-photo__leg{display:none}
    .rg-vis__bouton span{display:none}
    .rg-vis__bouton{width:42px;padding:0;justify-content:center}
    .rg-vis__fleche{display:none}
    .rg-vis__scene{padding:0 0 1rem}
    .rg-vis__leg{padding:0 1rem;font-size:.9rem}
    .rg-vis__img.is-sombre{filter:blur(6px)}
}
@media (prefers-reduced-motion:reduce){
    .rg-photo img,.rg-photo__leg,.rg-vis__img{transition:none}
    .rg-photo:hover img{transform:none}
}
</style>
@endsection

@section('scripts')
<script>
(function () {
    'use strict';
    var donnees = JSON.parse(document.getElementById('rg-donnees').textContent);
    var photos = donnees.photos;

    // Connexion lente ou « économie de données » : pas de préchargement en avance (il occuperait la ligne).
    var cnx = navigator.connection || {};
    var bonneConnexion = !cnx.saveData && !/(^|-)2g$|^3g$/.test(cnx.effectiveType || '');

    /* ---------- Les images apparaissent en fondu une fois chargées ---------- */
    document.querySelectorAll('.rg-photo img').forEach(function (img) {
        if (img.complete) img.classList.add('is-chargee');
        else img.addEventListener('load', function () { img.classList.add('is-chargee'); }, { once: true });
    });

    /* ---------- Protection simple : ni menu contextuel ni glisser-déposer sur les photos ---------- */
    document.addEventListener('contextmenu', function (e) {
        if (e.target.closest && e.target.closest('.rg-photo, .rg-vis__img, .woody-component-hero')) e.preventDefault();
    });
    document.addEventListener('dragstart', function (e) {
        if (e.target.closest && e.target.closest('.rg, .woody-component-hero')) e.preventDefault();
    });

    /* ---------- Rangées justifiées : chaque rangée remplit la largeur, à hauteur égale ---------- */
    function justifier() {
        var cible = window.innerWidth >= 1200 ? 330 : window.innerWidth >= 768 ? 250 : 165;
        document.querySelectorAll('[data-rg-grille]').forEach(function (grille) {
            grille.classList.add('is-justifiee');
            var ecart = window.innerWidth < 768 ? 4 : 8;
            var largeur = grille.clientWidth;
            var items = Array.prototype.slice.call(grille.children), rangee = [], somme = 0;
            function poser(liste, s, derniere) {
                var h = (largeur - ecart * (liste.length - 1)) / s;
                if (derniere && h > cible * 1.25) h = cible;   // dernière rangée incomplète : hauteur normale
                liste.forEach(function (el) {
                    var r = parseFloat(el.style.getPropertyValue('--r')) || 1.5;
                    el.style.width = Math.floor(h * r) + 'px';
                    el.style.height = Math.floor(h) + 'px';
                    el.style.flex = derniere && h === cible ? '0 0 auto' : '1 1 auto';
                });
            }
            items.forEach(function (el, i) {
                var r = parseFloat(el.style.getPropertyValue('--r')) || 1.5;
                rangee.push(el); somme += r;
                if ((largeur - ecart * (rangee.length - 1)) / somme <= cible) { poser(rangee, somme, false); rangee = []; somme = 0; }
            });
            if (rangee.length) poser(rangee, somme, true);
        });
    }
    justifier();
    var attente;
    window.addEventListener('resize', function () { clearTimeout(attente); attente = setTimeout(justifier, 120); }, { passive: true });

    /* ---------- Barre des chapitres : juste sous l'en-tête du site quand il redescend ---------- */
    var barre = document.querySelector('.rg-nav'), entete = document.querySelector('.site-header');
    if (barre && entete) {
        var suivi = 0;
        var caler = function () {
            var bas = entete.getBoundingClientRect().bottom;
            barre.style.top = Math.max(0, Math.round(bas)) + 'px';
            if (performance.now() < suivi) requestAnimationFrame(caler);
        };
        // L'en-tête glisse avec une animation : on suit sa position pendant le défilement et un peu après.
        window.addEventListener('scroll', function () {
            var relancer = performance.now() >= suivi;
            suivi = performance.now() + 700;
            if (relancer) requestAnimationFrame(caler);
        }, { passive: true });
        caler();
    }

    /* ---------- Chapitre actif dans la barre ---------- */
    var liens = {};
    document.querySelectorAll('[data-rg-lien]').forEach(function (a) { liens[a.getAttribute('data-rg-lien')] = a; });
    if ('IntersectionObserver' in window) {
        var obs = new IntersectionObserver(function (entrees) {
            entrees.forEach(function (e) {
                if (!e.isIntersecting) return;
                var cle = e.target.getAttribute('data-rg-chap');
                Object.keys(liens).forEach(function (k) { liens[k].classList.toggle('is-actif', k === cle); });
                var a = liens[cle];
                if (a && a.scrollIntoView && a.parentNode.parentNode.scrollWidth > a.parentNode.parentNode.clientWidth) {
                    a.parentNode.parentNode.scrollTo({ left: a.offsetLeft - 16, behavior: 'smooth' });
                }
            });
        }, { rootMargin: '-35% 0px -60% 0px' });
        document.querySelectorAll('[data-rg-chap]').forEach(function (s) { obs.observe(s); });
    }

    /* ---------- Visionneuse ---------- */
    var vis = document.getElementById('rg-vis');
    var img = vis.querySelector('[data-rg-img]');
    var leg = vis.querySelector('[data-rg-leg]');
    var num = vis.querySelector('[data-rg-num]');
    var chap = vis.querySelector('[data-rg-chapitre]');
    var dl = vis.querySelector('[data-rg-telecharger]');
    var partTxt = vis.querySelector('[data-rg-partager-txt]');
    var courant = 0, retourFocus = null;

    function prechargement(i) {
        if (!bonneConnexion) return;
        [i - 1, i + 1].forEach(function (k) {
            var p = photos[(k + photos.length) % photos.length];
            var im = new Image(); im.src = window.innerWidth < 1100 ? p.m : p.g;
        });
    }
    function afficher(i) {
        courant = (i + photos.length) % photos.length;
        var p = photos[courant];
        // La vignette (déjà chargée dans la grille) s'affiche aussitôt ; le grand format la remplace dès qu'il arrive.
        var voulue = window.innerWidth < 1100 ? p.m : p.g;
        img.alt = p.l;
        img.src = p.t;
        img.classList.add('is-sombre');
        var nouvelle = new Image();
        try { nouvelle.fetchPriority = 'high'; } catch (e) { /* navigateur ancien */ }
        // Les photos voisines ne se chargent qu'une fois la photo affichée prête : elle passe en premier.
        nouvelle.onload = function () { if (photos[courant] === p) { img.src = voulue; img.classList.remove('is-sombre'); prechargement(courant); } };
        nouvelle.src = voulue;
        leg.textContent = p.l;
        num.textContent = courant + 1;
        chap.textContent = p.c;
        dl.href = p.g;
        dl.setAttribute('download', 'bonne-arrivee-' + p.n + '.webp');
        partTxt.textContent = 'Partager';
        history.replaceState(null, '', '#photo-' + (courant + 1));
    }
    function ouvrir(i) {
        retourFocus = document.activeElement;
        vis.hidden = false;
        document.documentElement.classList.add('rg-vis-ouverte');
        afficher(i);
        vis.querySelector('[data-rg-fermer]').focus();
    }
    function fermer() {
        vis.hidden = true;
        document.documentElement.classList.remove('rg-vis-ouverte');
        history.replaceState(null, '', location.pathname + location.search);
        if (retourFocus && retourFocus.focus) retourFocus.focus();
    }

    var dejaPrecharge = {};
    document.querySelectorAll('[data-rg-i]').forEach(function (a) {
        var k = parseInt(a.getAttribute('data-rg-i'), 10);
        a.addEventListener('click', function (e) { e.preventDefault(); ouvrir(k); });
        // Survol ou appui : le grand format se charge déjà, il sera prêt à l'ouverture.
        var precharger = function () {
            if (dejaPrecharge[k] || !bonneConnexion) return;
            dejaPrecharge[k] = true;
            var im = new Image(); im.src = window.innerWidth < 1100 ? photos[k].m : photos[k].g;
        };
        a.addEventListener('pointerenter', precharger, { passive: true });
        a.addEventListener('touchstart', precharger, { passive: true });
    });
    vis.querySelector('[data-rg-prec]').addEventListener('click', function () { afficher(courant - 1); });
    vis.querySelector('[data-rg-suiv]').addEventListener('click', function () { afficher(courant + 1); });
    vis.querySelector('[data-rg-fermer]').addEventListener('click', fermer);
    vis.addEventListener('click', function (e) { if (e.target === vis || e.target.classList.contains('rg-vis__scene')) fermer(); });
    document.addEventListener('keydown', function (e) {
        if (vis.hidden) return;
        if (e.key === 'Escape') fermer();
        else if (e.key === 'ArrowLeft') afficher(courant - 1);
        else if (e.key === 'ArrowRight') afficher(courant + 1);
        else if (e.key === 'Tab') {
            // Le focus reste dans la visionneuse.
            var f = vis.querySelectorAll('a[href], button:not([hidden])'), premier = f[0], dernier = f[f.length - 1];
            if (e.shiftKey && document.activeElement === premier) { e.preventDefault(); dernier.focus(); }
            else if (!e.shiftKey && document.activeElement === dernier) { e.preventDefault(); premier.focus(); }
        }
    });

    // Balayage du doigt : gauche / droite pour naviguer, vers le bas pour fermer.
    var x0 = null, y0 = null;
    vis.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; }, { passive: true });
    vis.addEventListener('touchend', function (e) {
        if (x0 === null) return;
        var dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) afficher(courant + (dx < 0 ? 1 : -1));
        else if (dy > 90 && Math.abs(dy) > Math.abs(dx)) fermer();
        x0 = y0 = null;
    }, { passive: true });

    // Partager : feuille de partage du téléphone, sinon copie du lien.
    vis.querySelector('[data-rg-partager]').addEventListener('click', function () {
        var url = location.origin + location.pathname + '#photo-' + (courant + 1);
        var titre = photos[courant].l + ' — Bonne Arrivée';
        if (navigator.share) { navigator.share({ title: titre, url: url }).catch(function () {}); return; }
        if (navigator.clipboard) navigator.clipboard.writeText(url).then(function () { partTxt.textContent = 'Lien copié'; });
    });

    // Lien direct vers une photo : /galerie#photo-12
    var m = /^#photo-(\d+)$/.exec(location.hash);
    if (m) { var k = parseInt(m[1], 10) - 1; if (k >= 0 && k < photos.length) ouvrir(k); }
})();
</script>
@endsection
