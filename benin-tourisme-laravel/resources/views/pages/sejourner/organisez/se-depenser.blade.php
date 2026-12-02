{{-- Se dépenser — direction « Le stade » : aplats unis anthracite, citron vert et brique de piste.
     Tableau d'affichage pour l'intro, piste à couloirs pour filtrer, fiches en dossards,
     calendrier des courses, et trois bannières publicitaires propres à la page (gérées dans l'admin). --}}
@extends('layouts.app')

@php
    extract(\App\Support\Organisez::donnees('se-depenser'));
    $O = \App\Support\Organisez::class;
    $couloirs = [];
    $i = 0;
    foreach ($r['cats'] as $cle => $cat) { if (! empty($groupes[$cle])) { $couloirs[$cle] = ++$i; } }
    $agenda = array_values(array_filter($r['adresses'], fn ($a) => ! empty($a['quand'])));
    $dossard = 0;
@endphp

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page has-hero ba-organisez ba-org-sport')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('headSchema')<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => $r['titre'].' — Bonne Arrivée', 'url' => 'https://www.bonnearrivee.bj'.$chemin, 'description' => $r['chapo']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>@endsection
@section('headImageOg')<meta property="og:image" content="/assets/img/{{ $r['hero'] }}-1920x960.webp"/>@endsection

@section('content')
<div class="content-wrapper">
    @include('pages.sejourner.organisez._hero', ['r' => $r])

    <div class="sp" data-annuaire>
        {{-- ===== Vestiaire : rubriques, tableau d'affichage, piste ===== --}}
        <div class="sp-noir">
            <div class="sp-in">
                <nav class="sp-rub" aria-label="Rubriques Organisez">
                    <ul data-defile>
                        @foreach($rubriques as $cle => $rb)
                            <li><a href="{{ $rb['url'] }}" @if($cle === 'se-depenser') aria-current="page" @endif>{{ $rb['titre'] }}@if(! empty($compte[$cle]))<em>{{ $compte[$cle] }}</em>@endif</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="sp-tete">
                    <div class="sp-intro">
                        <span class="sp-k">Échauffement</span>
                        <h2>Le Bénin<br>en mouvement</h2>
                        <p>{{ $r['chapo'] }}</p>
                    </div>
                    <dl class="sp-score" aria-label="La rubrique en chiffres">
                        <div><dt>Adresses</dt><dd>{{ str_pad((string) count($r['adresses']), 2, '0', STR_PAD_LEFT) }}</dd></div>
                        <div><dt>Disciplines</dt><dd>{{ str_pad((string) count($couloirs), 2, '0', STR_PAD_LEFT) }}</dd></div>
                        <div><dt>Villes</dt><dd>{{ str_pad((string) count($villes), 2, '0', STR_PAD_LEFT) }}</dd></div>
                        <div class="sp-score-l"><dt>Saison idéale</dt><dd>Nov. → mars</dd></div>
                    </dl>
                </div>

                <x-pub.banniere emplacement="se-depenser-haut" page="Se dépenser" ton="sport" class="sp-pub" />

                {{-- La piste : chaque couloir filtre une discipline --}}
                <div class="sp-piste-bloc" data-filtres>
                    <div class="sp-piste-tete">
                        <h2>Choisissez votre couloir</h2>
                        <label class="sp-ville"><span>Ville</span>
                            <select data-filtre-ville>
                                <option value="*">Toutes les villes</option>
                                @foreach($villes as $v)<option value="{{ $v }}">{{ $v }}</option>@endforeach
                            </select>
                        </label>
                    </div>
                    <div class="sp-piste" role="group" aria-label="Filtrer par discipline">
                        <button type="button" class="est-actif" data-filtre-cat="*" aria-pressed="true"><b>0</b><span>Toutes les disciplines</span><em>{{ count($r['adresses']) }}</em></button>
                        @foreach($couloirs as $cle => $num)
                            <button type="button" data-filtre-cat="{{ $cle }}" aria-pressed="false"><b>{{ $num }}</b><i aria-hidden="true">@include('pages.sejourner._annuaire-icone', ['nom' => $r['cats'][$cle]['icone']])</i><span>{{ $r['cats'][$cle]['label'] }}</span><em>{{ count($groupes[$cle]) }}</em></button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== Les dossards ===== --}}
        <div class="sp-clair">
            <div class="sp-in">
                @foreach($couloirs as $cle => $num)
                    @php $cat = $r['cats'][$cle]; @endphp
                    <section class="sp-groupe" data-groupe="{{ $cle }}">
                        <h2 class="sp-groupe-t"><span class="sp-couloir">{{ $num }}</span><i aria-hidden="true">@include('pages.sejourner._annuaire-icone', ['nom' => $cat['icone']])</i>{{ $cat['label'] }}<small>{{ count($groupes[$cle]) }}</small></h2>
                        <div class="sp-grille">
                            @foreach($groupes[$cle] as $a)
                                @php $dossard++; @endphp
                                <article class="sp-fiche{{ empty($a['image']) ? ' sans-photo' : '' }}{{ ! empty($a['partenaire']) ? ' est-partenaire' : '' }}" data-fiche data-ville="{{ $O::ville($a) }}">
                                    <figure class="sp-photo">
                                        @if(! empty($a['image']))
                                            <img src="{{ $a['image'] }}" alt="{{ $a['image_alt'] ?? '' }}" loading="lazy" decoding="async" width="800" height="600">
                                        @else
                                            <span class="sp-photo-ico" aria-hidden="true">@include('pages.sejourner._annuaire-icone', ['nom' => $cat['icone']])</span>
                                        @endif
                                        <span class="sp-dossard" aria-hidden="true"><small>N°</small>{{ str_pad((string) $dossard, 2, '0', STR_PAD_LEFT) }}</span>
                                        @if(! empty($a['quand']))<span class="sp-quand">{{ $a['quand'] }}</span>@endif
                                    </figure>
                                    <div class="sp-corps">
                                        <p class="sp-lieu">{{ $a['ville'] }}@if(! empty($a['lieu'])) · {{ $a['lieu'] }}@endif</p>
                                        <h3>{{ $a['nom'] }}</h3>
                                        <p class="sp-txt">{{ $a['texte'] }}</p>
                                        @if(! empty($a['tags']))<ul class="sp-tags">@foreach($a['tags'] as $t)<li>{{ $t }}</li>@endforeach</ul>@endif
                                        @if(! empty($a['site']) || ! empty($a['page']) || ! empty($a['carte']))
                                            <div class="sp-act">
                                                @if(! empty($a['site']))<a class="sp-btn" href="{{ $a['site'] }}" target="_blank" rel="noopener noreferrer">Site officiel <span aria-hidden="true">↗</span></a>@endif
                                                @if(! empty($a['page']))<a href="{{ $a['page'] }}">En savoir plus <span aria-hidden="true">→</span></a>@endif
                                                @if(! empty($a['carte']))<a href="{{ $O::carte($a['carte']) }}" target="_blank" rel="noopener noreferrer">Voir sur la carte <span aria-hidden="true">↗</span></a>@endif
                                            </div>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                    @if($loop->iteration === 3)
                        <x-pub.banniere emplacement="se-depenser-milieu" page="Se dépenser" ton="sport" format="compact" class="sp-pub sp-pub-milieu" />
                    @endif
                @endforeach
                <p class="sp-vide" data-vide hidden>Aucune adresse pour cette combinaison. Essayez une autre ville ou une autre discipline.</p>
            </div>
        </div>

        {{-- ===== Calendrier ===== --}}
        @if($agenda)
            <section class="sp-agenda">
                <div class="sp-in">
                    <div class="sp-agenda-tete"><span class="sp-k">Calendrier</span><h2>Les dates à cocher</h2></div>
                    <ol class="sp-agenda-l">
                        @foreach($agenda as $a)
                            <li><b>{{ $a['quand'] }}</b><span>{{ $a['nom'] }}</span><em>{{ $a['ville'] }}</em></li>
                        @endforeach
                    </ol>
                    <p class="sp-agenda-n">Les dates exactes sont publiées par les organisateurs quelques semaines avant chaque épreuve.</p>
                </div>
            </section>
        @endif

        {{-- ===== Consignes d'avant-match ===== --}}
        <section class="sp-conseils">
            <div class="sp-in">
                <h2>Avant le coup d’envoi</h2>
                <div class="sp-conseils-g">
                    @foreach($r['conseils'] as $k => $c)
                        <div class="sp-conseil"><b aria-hidden="true">{{ str_pad((string) ($k + 1), 2, '0', STR_PAD_LEFT) }}</b><h3>{{ $c['titre'] }}</h3><p>{{ $c['texte'] }}</p></div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== Partenaire : aplat brique ===== --}}
        <section class="sp-dd">
            <div class="sp-in sp-dd-in">
                <div>
                    <span class="sp-k">Avec Dahomey Discovery</span>
                    <h2>{{ $r['partenaire']['titre'] }}</h2>
                    <p>{{ $r['partenaire']['texte'] }}</p>
                </div>
                <a href="{{ $r['partenaire']['lien'] }}" target="_blank" rel="noopener noreferrer">{{ $r['partenaire']['bouton'] }} <span aria-hidden="true">↗</span></a>
            </div>
        </section>
    </div>

    <x-pub.banniere emplacement="se-depenser-bas" page="Se dépenser" ton="sport" class="pub--section pub--clair" />

    <section class="sp-cta">
        <div class="sp-in">
            <h2>Vous organisez une course, un tournoi, un club ?</h2>
            <p>Marathons, salles de sport, clubs, écoles de surf ou de golf : faites connaître votre activité aux voyageurs de Bonne Arrivée.</p>
            <a href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Proposer mon activité <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <x-aggregator.ecosysteme-block />
</div>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,600;0,800;1,800&family=Barlow:wght@400;500;700&display=swap">
<link rel="stylesheet" href="/assets/ba-org-sport.css?v={{ @filemtime(public_path('assets/ba-org-sport.css')) }}">
<script src="/assets/ba-organisez.js?v={{ @filemtime(public_path('assets/ba-organisez.js')) }}" defer></script>
@endsection
