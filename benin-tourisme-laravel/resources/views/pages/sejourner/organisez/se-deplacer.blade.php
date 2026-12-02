{{-- Se déplacer — direction « Départs » : fond sable uni, panneaux directionnels, tableau des
     départs noir et jaune pour filtrer, fiches en cartes d'embarquement. --}}
@extends('layouts.app')

@php
    extract(\App\Support\Organisez::donnees('se-deplacer'));
    $O = \App\Support\Organisez::class;
    $codes = [];
    $i = 0;
    foreach ($r['cats'] as $cle => $cat) { $codes[$cle] = 'L'.(++$i); }
@endphp

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page has-hero ba-organisez ba-org-departs')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('headSchema')<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => $r['titre'].' — Bonne Arrivée', 'url' => 'https://www.bonnearrivee.bj'.$chemin, 'description' => $r['chapo']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>@endsection
@section('headImageOg')<meta property="og:image" content="/assets/img/{{ $r['hero'] }}-1920x960.webp"/>@endsection

@section('content')
<div class="content-wrapper">
    @include('pages.sejourner.organisez._hero', ['r' => $r])

    <div class="dp" data-annuaire>
        <div class="dp-in">
            {{-- Rubriques : panneaux directionnels --}}
            <nav class="dp-rub" aria-label="Rubriques Organisez">
                <ul data-defile>
                    @foreach($rubriques as $cle => $rb)
                        <li><a href="{{ $rb['url'] }}" @if($cle === 'se-deplacer') aria-current="page" @endif><span>{{ $rb['titre'] }}</span>@if(! empty($compte[$cle]))<em>{{ $compte[$cle] }}</em>@endif<i aria-hidden="true">→</i></a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="dp-intro">
                <h2>Toutes les directions</h2>
                <p>{{ $r['chapo'] }}</p>
            </div>

            <x-pub.banniere emplacement="se-deplacer-haut" page="Se déplacer" ton="departs" class="dp-pub" />

            {{-- Tableau des départs : chaque ligne filtre les fiches --}}
            <div class="dp-tableau" data-filtres>
                <div class="dp-tableau-tete"><span>Départs</span><label><span>Ville</span>
                    <select data-filtre-ville>
                        <option value="*">Toutes les villes</option>
                        @foreach($villes as $v)<option value="{{ $v }}">{{ $v }}</option>@endforeach
                    </select></label></div>
                <div class="dp-lignes" role="group" aria-label="Filtrer par catégorie">
                    <button type="button" class="est-actif" data-filtre-cat="*" aria-pressed="true"><b>—</b><span>Toutes les solutions</span><em>{{ count($r['adresses']) }}</em></button>
                    @foreach($r['cats'] as $cle => $cat)
                        <button type="button" data-filtre-cat="{{ $cle }}" aria-pressed="false"><b>{{ $codes[$cle] }}</b><span>{{ $cat['label'] }}</span><em>{{ count($groupes[$cle]) }}</em></button>
                    @endforeach
                </div>
            </div>

            {{-- Cartes d'embarquement --}}
            @foreach($r['cats'] as $cle => $cat)
                @continue(empty($groupes[$cle]))
                <section class="dp-groupe" data-groupe="{{ $cle }}">
                    <h2 class="dp-groupe-t"><span class="dp-code">{{ $codes[$cle] }}</span>{{ $cat['label'] }}</h2>
                    <div class="dp-grille">
                        @foreach($groupes[$cle] as $a)
                            <article class="dp-pass{{ ! empty($a['partenaire']) ? ' est-partenaire' : '' }}" data-fiche data-ville="{{ $O::ville($a) }}">
                                <div class="dp-pass-main">
                                    @if(! empty($a['image']))<figure class="dp-photo"><img src="{{ $a['image'] }}" alt="{{ $a['image_alt'] ?? '' }}" loading="lazy" decoding="async" width="800" height="600"></figure>@endif
                                    <p class="dp-pass-sur"><span class="dp-ico">@include('pages.sejourner._annuaire-icone', ['nom' => $cat['icone']])</span>{{ $cat['label'] }}@if(! empty($a['partenaire']))<strong>Partenaire</strong>@endif</p>
                                    <h3>{{ $a['nom'] }}</h3>
                                    <p class="dp-trajet"><span>{{ $a['ville'] }}</span>@if(! empty($a['lieu']))<i aria-hidden="true">→</i><span>{{ $a['lieu'] }}</span>@endif</p>
                                    <p class="dp-txt">{{ $a['texte'] }}</p>
                                    @if(! empty($a['tags']))<ul class="dp-tags">@foreach($a['tags'] as $t)<li>{{ $t }}</li>@endforeach</ul>@endif
                                </div>
                                <div class="dp-pass-talon">
                                    <span class="dp-talon-code">{{ $codes[$cle] }}</span>
                                    @if(! empty($a['site']))<a class="dp-btn-plein" href="{{ $a['site'] }}" target="_blank" rel="noopener noreferrer">{{ ! empty($a['partenaire']) ? 'Réserver' : 'Site officiel' }} <span aria-hidden="true">↗</span></a>@endif
                                    @if(! empty($a['page']))<a href="{{ $a['page'] }}">En savoir plus <span aria-hidden="true">→</span></a>@endif
                                    @if(! empty($a['carte']))<a href="{{ $O::carte($a['carte']) }}" target="_blank" rel="noopener noreferrer">Voir sur la carte <span aria-hidden="true">↗</span></a>@endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
            <p class="dp-vide" data-vide hidden>Aucune adresse pour cette combinaison. Essayez une autre ville ou une autre catégorie.</p>

            {{-- Conseils : panneaux d'avertissement --}}
            <section class="dp-conseils">
                <h2>Code de la route, version béninoise</h2>
                <div class="dp-conseils-g">
                    @foreach($r['conseils'] as $c)
                        <div class="dp-conseil"><span class="dp-panneau" aria-hidden="true">!</span><h3>{{ $c['titre'] }}</h3><p>{{ $c['texte'] }}</p></div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Partenaire : aplat vert --}}
        <section class="dp-dd">
            <div class="dp-dd-in">
                <div>
                    <span class="dp-dd-sur">Avec Dahomey Discovery</span>
                    <h2>{{ $r['partenaire']['titre'] }}</h2>
                    <p>{{ $r['partenaire']['texte'] }}</p>
                </div>
                <a href="{{ $r['partenaire']['lien'] }}" target="_blank" rel="noopener noreferrer">{{ $r['partenaire']['bouton'] }} <span aria-hidden="true">↗</span></a>
            </div>
        </section>
    </div>

    <x-aggregator.vehicles-transfers-block pretitle="Dahomey Discovery" title="Véhicules et transferts à réserver" description="Les offres de location et de transfert de notre partenaire, mises à jour en continu." :limit="6" />
    <x-aggregator.petit-train-block title="Découvrir Cotonou en petit train" />

    <x-pub.banniere emplacement="se-deplacer-bas" page="Se déplacer" ton="departs" class="pub--section" />

    <section class="dp-cta">
        <h2>Vous êtes loueur ou transporteur ?</h2>
        <p>Location, transferts, bus, bateaux : faites connaître votre service aux voyageurs de Bonne Arrivée.</p>
        <a href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Proposer mon service <span aria-hidden="true">→</span></a>
    </section>

    <x-aggregator.ecosysteme-block />
</div>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Space+Mono:wght@700&display=swap">
<link rel="stylesheet" href="/assets/ba-org-departs.css?v={{ @filemtime(public_path('assets/ba-org-departs.css')) }}">
<script src="/assets/ba-organisez.js?v={{ @filemtime(public_path('assets/ba-organisez.js')) }}" defer></script>
@endsection
