{{-- Où sortir — direction « La nuit » : fond nuit uni, programme façon affiche de concert,
     chaque adresse est une ligne du line-up. Données : resources/data/organisez.php. --}}
@extends('layouts.app')

@php
    extract(\App\Support\Organisez::donnees('ou-sortir'));
    $O = \App\Support\Organisez::class;
@endphp

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page has-hero ba-organisez ba-org-nuit')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('headSchema')<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => $r['titre'].' — Bonne Arrivée', 'url' => 'https://www.bonnearrivee.bj'.$chemin, 'description' => $r['chapo']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>@endsection
@section('headImageOg')<meta property="og:image" content="/assets/img/{{ $r['hero'] }}-1920x960.webp"/>@endsection

@section('content')
<div class="content-wrapper">
    @include('pages.sejourner.organisez._hero', ['r' => $r])

    <div class="nt" data-annuaire>
        <div class="nt-in">
            {{-- Rubriques --}}
            <nav class="nt-rub" aria-label="Rubriques Organisez">
                <ul data-defile>
                    @foreach($rubriques as $cle => $rb)
                        <li><a href="{{ $rb['url'] }}" @if($cle === 'ou-sortir') aria-current="page" @endif>{{ $rb['titre'] }}@if(! empty($compte[$cle]))<sup>{{ $compte[$cle] }}</sup>@endif</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="nt-intro">
                <span class="nt-etiquette">Ce soir</span>
                <p>{{ $r['chapo'] }}</p>
            </div>

            <x-pub.banniere emplacement="ou-sortir-haut" page="Où sortir" ton="nuit" class="nt-pub" />

            {{-- Filtres --}}
            <div class="nt-filtres" data-filtres>
                <div class="nt-puces" role="group" aria-label="Filtrer par catégorie">
                    <button type="button" class="est-actif" data-filtre-cat="*" aria-pressed="true">Tout le programme</button>
                    @foreach($r['cats'] as $cle => $cat)
                        <button type="button" data-filtre-cat="{{ $cle }}" aria-pressed="false">{{ $cat['label'] }}</button>
                    @endforeach
                </div>
                <label class="nt-ville"><span>Ville</span>
                    <select data-filtre-ville>
                        <option value="*">Toutes les villes</option>
                        @foreach($villes as $v)<option value="{{ $v }}">{{ $v }}</option>@endforeach
                    </select>
                </label>
            </div>

            {{-- Le line-up --}}
            @php $n = 0; @endphp
            @foreach($r['cats'] as $cle => $cat)
                @continue(empty($groupes[$cle]))
                <section class="nt-groupe" data-groupe="{{ $cle }}">
                    <h2 class="nt-groupe-t"><span>{{ str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT) }}</span>{{ $cat['label'] }}<small>{{ count($groupes[$cle]) }}</small></h2>
                    <ol class="nt-liste">
                        @foreach($groupes[$cle] as $a)
                            @php $n++; @endphp
                            <li class="nt-ligne{{ ! empty($a['partenaire']) ? ' est-partenaire' : '' }}" data-fiche data-ville="{{ $O::ville($a) }}">
                                <span class="nt-num" aria-hidden="true">{{ str_pad((string) $n, 2, '0', STR_PAD_LEFT) }}</span>
                                <figure class="nt-photo">@if(! empty($a['image']))<img src="{{ $a['image'] }}" alt="{{ $a['image_alt'] ?? '' }}" loading="lazy" decoding="async" width="800" height="600">@endif</figure>
                                <div class="nt-nom">
                                    <h3>{{ $a['nom'] }}</h3>
                                    <p class="nt-lieu">{{ $a['ville'] }}@if(! empty($a['lieu'])) — {{ $a['lieu'] }}@endif</p>
                                </div>
                                <div class="nt-txt">
                                    <p>{{ $a['texte'] }}</p>
                                    @if(! empty($a['tags']))<p class="nt-tags">@foreach($a['tags'] as $t)<span>{{ $t }}</span>@endforeach</p>@endif
                                </div>
                                <div class="nt-act">
                                    @if(! empty($a['site']))<a href="{{ $a['site'] }}" target="_blank" rel="noopener noreferrer">Site officiel <span aria-hidden="true">↗</span></a>@endif
                                    @if(! empty($a['page']))<a href="{{ $a['page'] }}">En savoir plus <span aria-hidden="true">→</span></a>@endif
                                    @if(! empty($a['carte']))<a href="{{ $O::carte($a['carte']) }}" target="_blank" rel="noopener noreferrer">Voir sur la carte <span aria-hidden="true">↗</span></a>@endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endforeach
            <p class="nt-vide" data-vide hidden>Aucune adresse pour cette combinaison. Essayez une autre ville ou une autre catégorie.</p>

            {{-- Conseils --}}
            <section class="nt-conseils">
                <h2>Avant de sortir</h2>
                <div class="nt-conseils-g">
                    @foreach($r['conseils'] as $i => $c)
                        <div><b aria-hidden="true">{{ $i + 1 }}</b><h3>{{ $c['titre'] }}</h3><p>{{ $c['texte'] }}</p></div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Partenaire : aplat or --}}
        <section class="nt-dd">
            <div class="nt-dd-in">
                <span class="nt-dd-sur">Avec Dahomey Discovery</span>
                <h2>{{ $r['partenaire']['titre'] }}</h2>
                <p>{{ $r['partenaire']['texte'] }}</p>
                <a href="{{ $r['partenaire']['lien'] }}" target="_blank" rel="noopener noreferrer">{{ $r['partenaire']['bouton'] }} <span aria-hidden="true">↗</span></a>
            </div>
        </section>
    </div>

    <x-aggregator.vehicles-transfers-block pretitle="Pour rentrer sereinement" title="Un véhicule avec chauffeur pour vos soirées" :limit="3" />

    <x-pub.banniere emplacement="ou-sortir-bas" page="Où sortir" ton="nuit" class="pub--section" />

    <section class="nt-cta">
        <h2>Vous tenez une adresse au Bénin ?</h2>
        <p>Bar, salle de concert, maquis de plage : faites-la connaître aux voyageurs de Bonne Arrivée.</p>
        <a href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Proposer mon établissement <span aria-hidden="true">→</span></a>
    </section>

    <x-aggregator.ecosysteme-block />
</div>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;700&display=swap">
<link rel="stylesheet" href="/assets/ba-org-nuit.css?v={{ @filemtime(public_path('assets/ba-org-nuit.css')) }}">
<script src="/assets/ba-organisez.js?v={{ @filemtime(public_path('assets/ba-organisez.js')) }}" defer></script>
@endsection
