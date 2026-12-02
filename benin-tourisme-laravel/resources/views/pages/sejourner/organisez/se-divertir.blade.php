{{-- Se divertir — direction « La galerie » : murs blancs, plan de visite par salles, chaque
     adresse présentée comme le cartel d'une œuvre. Aplats unis : blanc, terre cuite, indigo. --}}
@extends('layouts.app')

@php
    extract(\App\Support\Organisez::donnees('se-divertir'));
    $O = \App\Support\Organisez::class;
    $romains = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII'];
    $salle = [];
    $i = 0;
    foreach ($r['cats'] as $cle => $cat) { $salle[$cle] = $romains[$i++] ?? (string) $i; }
    $teintes = ['terre' => '#a4532a', 'rouge' => '#b8322a', 'nuit' => '#1f2b55', 'vert' => '#2f6b4a', 'or' => '#c9932a', 'lagune' => '#1d6b7a'];
@endphp

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page has-hero ba-organisez ba-org-galerie')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('headSchema')<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => $r['titre'].' — Bonne Arrivée', 'url' => 'https://www.bonnearrivee.bj'.$chemin, 'description' => $r['chapo']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>@endsection
@section('headImageOg')<meta property="og:image" content="/assets/img/{{ $r['hero'] }}-1920x960.webp"/>@endsection

@section('content')
<div class="content-wrapper">
    @include('pages.sejourner.organisez._hero', ['r' => $r])

    <div class="gl" data-annuaire>
        <div class="gl-in">
            {{-- Rubriques : onglets discrets --}}
            <nav class="gl-rub" aria-label="Rubriques Organisez">
                <ul data-defile>
                    @foreach($rubriques as $cle => $rb)
                        <li><a href="{{ $rb['url'] }}" @if($cle === 'se-divertir') aria-current="page" @endif>{{ $rb['titre'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="gl-intro">
                <p>{{ $r['chapo'] }}</p>
            </div>

            <x-pub.banniere emplacement="se-divertir-haut" page="Se divertir" ton="galerie" class="gl-pub" />

            {{-- Plan de visite : une case par salle --}}
            <div class="gl-plan" data-filtres>
                <div class="gl-plan-tete">
                    <h2>Plan de visite</h2>
                    <label><span>Ville</span>
                        <select data-filtre-ville>
                            <option value="*">Toutes les villes</option>
                            @foreach($villes as $v)<option value="{{ $v }}">{{ $v }}</option>@endforeach
                        </select>
                    </label>
                </div>
                <div class="gl-salles" role="group" aria-label="Filtrer par catégorie">
                    <button type="button" class="est-actif" data-filtre-cat="*" aria-pressed="true"><small>Toutes les salles</small><span>Le parcours complet</span><em>{{ count($r['adresses']) }}</em></button>
                    @foreach($r['cats'] as $cle => $cat)
                        <button type="button" data-filtre-cat="{{ $cle }}" aria-pressed="false" style="--t:{{ $teintes[$cat['teinte']] ?? '#a4532a' }}"><small>Salle {{ $salle[$cle] }}</small><span>{{ $cat['label'] }}</span><em>{{ count($groupes[$cle]) }}</em></button>
                    @endforeach
                </div>
            </div>

            {{-- Les salles et leurs cartels --}}
            @foreach($r['cats'] as $cle => $cat)
                @continue(empty($groupes[$cle]))
                <section class="gl-salle" data-groupe="{{ $cle }}" style="--t:{{ $teintes[$cat['teinte']] ?? '#a4532a' }}">
                    <h2 class="gl-salle-t"><small>Salle {{ $salle[$cle] }}</small>{{ $cat['label'] }}</h2>
                    <div class="gl-grille">
                        @foreach($groupes[$cle] as $a)
                            <article class="gl-cartel{{ ! empty($a['partenaire']) ? ' est-partenaire' : '' }}" data-fiche data-ville="{{ $O::ville($a) }}">
                                @if(! empty($a['image']))
                                    <figure class="gl-oeuvre a-photo"><img src="{{ $a['image'] }}" alt="{{ $a['image_alt'] ?? '' }}" loading="lazy" decoding="async"></figure>
                                @else
                                    <div class="gl-oeuvre" aria-hidden="true"><span>@include('pages.sejourner._annuaire-icone', ['nom' => $cat['icone']])</span></div>
                                @endif
                                <p class="gl-meta">{{ $a['ville'] }}@if(! empty($a['lieu'])) · {{ $a['lieu'] }}@endif</p>
                                <h3>{{ $a['nom'] }}</h3>
                                @if(! empty($a['tags']))<p class="gl-tech">{{ implode(', ', $a['tags']) }}</p>@endif
                                <p class="gl-txt">{{ $a['texte'] }}</p>
                                @if(! empty($a['partenaire']))<p class="gl-collection">Partenaire Bonne Arrivée</p>@endif
                                <div class="gl-act">
                                    @if(! empty($a['site']))<a href="{{ $a['site'] }}" target="_blank" rel="noopener noreferrer">{{ ! empty($a['partenaire']) ? 'Réserver' : 'Site officiel' }} <span aria-hidden="true">↗</span></a>@endif
                                    @if(! empty($a['page']))<a href="{{ $a['page'] }}">En savoir plus <span aria-hidden="true">→</span></a>@endif
                                    @if(! empty($a['carte']))<a href="{{ $O::carte($a['carte']) }}" target="_blank" rel="noopener noreferrer">Voir sur la carte <span aria-hidden="true">↗</span></a>@endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
            <p class="gl-vide" data-vide hidden>Aucune adresse pour cette combinaison. Essayez une autre ville ou une autre catégorie.</p>

            {{-- Conseils --}}
            <section class="gl-guide">
                <h2>Le guide de visite</h2>
                <ol>
                    @foreach($r['conseils'] as $k => $c)
                        <li><b aria-hidden="true">{{ $romains[$k] }}</b><div><h3>{{ $c['titre'] }}</h3><p>{{ $c['texte'] }}</p></div></li>
                    @endforeach
                </ol>
            </section>
        </div>

        {{-- Partenaire : aplat indigo --}}
        <section class="gl-dd">
            <div class="gl-dd-in">
                <span class="gl-dd-sur">Avec Dahomey Discovery</span>
                <h2>{{ $r['partenaire']['titre'] }}</h2>
                <p>{{ $r['partenaire']['texte'] }}</p>
                <a href="{{ $r['partenaire']['lien'] }}" target="_blank" rel="noopener noreferrer">{{ $r['partenaire']['bouton'] }} <span aria-hidden="true">↗</span></a>
            </div>
        </section>
    </div>

    <x-aggregator.petit-train-block title="Découvrir Cotonou en petit train" />

    <x-pub.banniere emplacement="se-divertir-bas" page="Se divertir" ton="galerie" class="pub--section" />

    <section class="gl-cta">
        <h2>Vous tenez un lieu culturel ou de loisirs ?</h2>
        <p>Musée, galerie, salle, parc ou activité : faites-le connaître aux voyageurs de Bonne Arrivée.</p>
        <a href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Proposer mon lieu <span aria-hidden="true">→</span></a>
    </section>

    <x-aggregator.ecosysteme-block />
</div>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&display=swap">
<link rel="stylesheet" href="/assets/ba-org-galerie.css?v={{ @filemtime(public_path('assets/ba-org-galerie.css')) }}">
<script src="/assets/ba-organisez.js?v={{ @filemtime(public_path('assets/ba-organisez.js')) }}" defer></script>
@endsection
