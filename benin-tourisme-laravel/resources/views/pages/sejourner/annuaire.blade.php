{{-- Carnet d'adresses des rubriques « Organisez » : Où sortir, Se déplacer, Se divertir.
     Une seule vue pour les trois pages ; les contenus viennent de resources/data/organisez.php.
     En tête, la bande des cinq rubriques (Où dormir, Où manger, Où sortir, Se déplacer,
     Se divertir), puis un filtre par sous-catégorie et les fiches, groupées.
     Les blocs de l'écosystème (Dahomey Discovery, Petit Train) suivent. --}}
@extends('layouts.app')

@php
    $data = require resource_path('data/organisez.php');
    $r = $data[$rubrique];
    $rubriques = $data['rubriques'];
    $chemin = $rubriques[$rubrique]['url'];

    // Nombre de fiches par rubrique (affiché sur les tuiles, comme un annuaire)
    $compte = [];
    foreach (['ou-sortir', 'se-deplacer', 'se-divertir'] as $k) {
        $compte[$k] = count($data[$k]['adresses']);
    }
    try {
        $compte['ou-manger'] = \App\Models\Restaurant::published()->count() ?: null;
    } catch (\Throwable $e) {
        $compte['ou-manger'] = null;
    }

    // Fiches groupées par sous-catégorie, dans l'ordre des catégories
    $groupes = [];
    foreach ($r['cats'] as $cle => $cat) {
        $groupes[$cle] = array_values(array_filter($r['adresses'], fn ($a) => $a['cat'] === $cle));
    }
    // Fiches valables partout : toujours visibles, quelle que soit la ville choisie
    $partout = ['Partout', 'Tout le Bénin', 'Tout le pays', 'Gares routières'];
    $villes = collect($r['adresses'])->pluck('ville')
        ->flatMap(fn ($v) => preg_split('/\s*(?:,| et )\s*/u', $v))
        ->reject(fn ($v) => in_array($v, $partout, true) || $v === 'grandes villes')
        ->unique()->sort()->values();

    $carte = fn (string $q) => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($q.', Bénin');
    $h = $r['hero'];
@endphp

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page has-hero ba-annuaire-page')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection

@section('headSchema')<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => $r['titre'].' — Bonne Arrivée',
    'url' => 'https://www.bonnearrivee.bj'.$chemin,
    'description' => $r['chapo'],
    'breadcrumb' => ['@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://www.bonnearrivee.bj/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Organisez', 'item' => 'https://www.bonnearrivee.bj/sejourner'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $r['titre'], 'item' => 'https://www.bonnearrivee.bj'.$chemin],
    ]],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>@endsection
@section('headImageOg')<meta property="og:image" content="/assets/img/{{ $h }}-1920x960.webp"/>@endsection

@section('content')
<div class="content-wrapper">
    <div class="woody-component woody-component-hero has-title has-pretitle tpl_02 isRel bgimg-op100 bg-black has-bgimg">
        <div class="hero-bg backgroundMedia img">
            <x-media.figure
                src="/assets/img/{{ $h }}-1920x480.webp"
                alt="{{ $r['hero_alt'] }}"
                loading="eager"
                srcset="/assets/img/{{ $h }}-360x90.webp 360w, /assets/img/{{ $h }}-640x160.webp 640w, /assets/img/{{ $h }}-1200x300.webp 1200w, /assets/img/{{ $h }}-1920x480.webp 1920w"
                caption="{{ $r['hero_alt'] }}"
                :nosnippet="true"
            />
        </div>
        <div class="fullcenterbox fcbCol grid-container padd-top-md padd-bottom-md">
            <div class="hero-titles flex-container flex-dir-column align-center align-middle text-center"><div class="hero-texts has-pretitle has-title"><span class="hero-pretitle block-span">{{ $r['surtitre'] }}</span><h1 class="hero-title">{{ $r['titre'] }}</h1></div></div>
        </div>
    </div>

    <header class="page-teaser" id="the-page-teaser">
        <div class="woody-component woody-component-teaser trip-info-banner tpl_02 padd-bottom-md content-center">
            <div class="woody-component-breadcrumb breadcrumb-wrapper padd-all-sm"><ol class="flex-container align-middle wrap grid-container"><li><a href="/"><span>Accueil</span></a></li><span class="wicon wicon-034-fleche-suivant"></span><li><a href="/sejourner"><span>Organisez</span></a></li><span class="wicon wicon-034-fleche-suivant"></span><li><span>{{ $r['titre'] }}</span></li></ol></div>
        </div>
    </header>

    <div class="ban">
        {{-- Les cinq rubriques --}}
        <nav class="ban-rub" aria-label="Rubriques Organisez">
            <ul>
                @foreach($rubriques as $cle => $rb)
                    <li>
                        <a href="{{ $rb['url'] }}" class="ban-tuile{{ $cle === $rubrique ? ' est-ici' : '' }}" @if($cle === $rubrique) aria-current="page" @endif>
                            <img src="{{ $rb['image'] }}" alt="" loading="lazy" decoding="async" width="640" height="320">
                            @if(! empty($compte[$cle]))<b class="ban-nb">{{ $compte[$cle] }}</b>@endif
                            <span class="ban-tuile-txt">
                                <strong>{{ $rb['titre'] }}</strong>
                                <small>{{ $rb['sous'] }}</small>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <p class="ban-chapo">{{ $r['chapo'] }}</p>

        {{-- Filtres --}}
        <div class="ban-filtres" data-ban-filtres>
            <div class="ban-puces" role="group" aria-label="Filtrer par catégorie">
                <button type="button" class="ban-puce est-actif" data-cat="*" aria-pressed="true">Tout <span>{{ count($r['adresses']) }}</span></button>
                @foreach($r['cats'] as $cle => $cat)
                    <button type="button" class="ban-puce" data-cat="{{ $cle }}" aria-pressed="false" style="--t:var(--ban-{{ $cat['teinte'] }})">{{ $cat['label'] }} <span>{{ count($groupes[$cle]) }}</span></button>
                @endforeach
            </div>
            @if($villes->count() > 2)
                <label class="ban-ville">
                    <span>Ville</span>
                    <select data-ban-ville>
                        <option value="*">Toutes les villes</option>
                        @foreach($villes as $v)
                            <option value="{{ $v }}">{{ $v }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
        </div>

        {{-- Fiches --}}
        @foreach($r['cats'] as $cle => $cat)
            @continue(empty($groupes[$cle]))
            <section class="ban-groupe" data-groupe="{{ $cle }}" style="--t:var(--ban-{{ $cat['teinte'] }})">
                <h2 class="ban-groupe-titre"><span class="ban-ico">@include('pages.sejourner._annuaire-icone', ['nom' => $cat['icone']])</span>{{ $cat['label'] }} <small>{{ count($groupes[$cle]) }}</small></h2>
                <div class="ban-grille">
                    @foreach($groupes[$cle] as $i => $a)
                        <article class="ban-fiche{{ ! empty($a['partenaire']) ? ' est-partenaire' : '' }}" data-ville="{{ in_array($a['ville'], $partout, true) ? '*' : $a['ville'] }}" style="--d:{{ ($i % 3) * 70 }}ms">
                            <div class="ban-fiche-motif" aria-hidden="true"><span class="ban-ico">@include('pages.sejourner._annuaire-icone', ['nom' => $cat['icone']])</span></div>
                            <div class="ban-fiche-corps">
                                @if(! empty($a['partenaire']))<span class="ban-badge">Partenaire Bonne Arrivée</span>@endif
                                <h3>{{ $a['nom'] }}</h3>
                                <p class="ban-lieu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $a['ville'] }}@if(! empty($a['lieu'])) · {{ $a['lieu'] }}@endif</p>
                                <p class="ban-texte">{{ $a['texte'] }}</p>
                                @if(! empty($a['tags']))
                                    <ul class="ban-tags">@foreach($a['tags'] as $t)<li>{{ $t }}</li>@endforeach</ul>
                                @endif
                                <div class="ban-actions">
                                    @if(! empty($a['site']))
                                        <a class="ban-btn ban-btn-plein" href="{{ $a['site'] }}" target="_blank" rel="noopener noreferrer">{{ ! empty($a['partenaire']) ? 'Réserver' : 'Site officiel' }} <span aria-hidden="true">↗</span></a>
                                    @endif
                                    @if(! empty($a['page']))
                                        <a class="ban-btn" href="{{ $a['page'] }}">En savoir plus <span aria-hidden="true">→</span></a>
                                    @endif
                                    @if(! empty($a['carte']))
                                        <a class="ban-btn" href="{{ $carte($a['carte']) }}" target="_blank" rel="noopener noreferrer">Voir sur la carte <span aria-hidden="true">↗</span></a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
        <p class="ban-vide" data-ban-vide hidden>Aucune adresse pour cette combinaison. Essayez une autre ville ou une autre catégorie.</p>

        {{-- Conseils --}}
        <section class="ban-conseils" aria-labelledby="ban-conseils-t">
            <h2 id="ban-conseils-t">Le bon réflexe</h2>
            <div class="ban-conseils-g">
                @foreach($r['conseils'] as $n => $c)
                    <div class="ban-conseil"><b>{{ str_pad((string) ($n + 1), 2, '0', STR_PAD_LEFT) }}</b><h3>{{ $c['titre'] }}</h3><p>{{ $c['texte'] }}</p></div>
                @endforeach
            </div>
        </section>

        {{-- Bandeau partenaire --}}
        <section class="ban-dd">
            <div class="ban-dd-in">
                <img src="/assets/img/partenaires/ba-logo-dahomey-discovery.webp" alt="Dahomey Discovery" loading="lazy" width="120" height="120" onerror="this.remove()">
                <div>
                    <span class="ban-dd-sur">Avec notre partenaire Dahomey Discovery</span>
                    <h2>{{ $r['partenaire']['titre'] }}</h2>
                    <p>{{ $r['partenaire']['texte'] }}</p>
                </div>
                <a class="ban-btn ban-btn-or" href="{{ $r['partenaire']['lien'] }}" target="_blank" rel="noopener noreferrer">{{ $r['partenaire']['bouton'] }} <span aria-hidden="true">↗</span></a>
            </div>
        </section>
    </div>

    {{-- Flux de l'écosystème --}}
    @if(! empty($r['flux']))
        <x-aggregator.vehicles-transfers-block
            pretitle="Dahomey Discovery"
            title="Véhicules et transferts à réserver"
            description="Les offres de location et de transfert de notre partenaire, mises à jour en continu."
            :limit="6" />
    @endif
    @if(in_array($rubrique, ['se-deplacer', 'se-divertir'], true))
        <x-aggregator.petit-train-block title="Découvrir Cotonou en petit train" />
    @endif
    @if($rubrique === 'ou-sortir')
        <x-aggregator.vehicles-transfers-block
            pretitle="Pour rentrer sereinement"
            title="Un véhicule avec chauffeur pour vos soirées"
            :limit="3" />
    @endif

    <div class="ban">
        <section class="ban-cta">
            <h2>Vous tenez une adresse au Bénin ?</h2>
            <p>Bar, salle de spectacle, musée, loueur ou transporteur : faites-la connaître aux voyageurs de Bonne Arrivée.</p>
            <a class="ban-btn ban-btn-plein" href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Proposer mon établissement <span aria-hidden="true">→</span></a>
        </section>
    </div>

    <x-aggregator.ecosysteme-block />
</div>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&display=swap">
<link rel="stylesheet" href="/assets/ba-annuaire.css?v={{ @filemtime(public_path('assets/ba-annuaire.css')) }}">
<script src="/assets/ba-annuaire.js?v={{ @filemtime(public_path('assets/ba-annuaire.js')) }}" defer></script>
@endsection
