{{-- Ambassades au Bénin — direction « Protocole » : encre bleu nuit, ivoire et or, aplats unis.
     Données : resources/data/ambassades.php. Filtres et apparitions : public/assets/ba-ambassades.js. --}}
@extends('layouts.app')

@php
    $D = require resource_path('data/ambassades.php');
    $reps = $D['representations'];
    $zones = $D['zones'];
    $quartiers = $D['quartiers'];
    $slug = fn (string $p) => \Illuminate\Support\Str::slug($p);
    $tel = fn (string $n) => '+229'.preg_replace('/\D/', '', $n);
    $plan = fn (string $q) => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($q);
    $parZone = [];
    foreach ($reps as $r) { $parZone[$r['zone']][] = $r; }
    $parQuartier = [];
    foreach ($reps as $r) { if (! empty($r['quartier'])) { $parQuartier[$r['quartier']][] = $r; } }
    $nbAmbassades = count(array_filter($reps, fn ($r) => $r['type'] === 'Ambassade'));
    $nbPays = count(array_filter($reps, fn ($r) => $r['zone'] !== 'missions'));
    $nbContinents = count(array_filter(array_keys($parZone), fn ($z) => $z !== 'missions'));
@endphp

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page has-hero ba-ambassades')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('headSchema')<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => 'Ambassades au Bénin — Bonne Arrivée',
    'url' => 'https://www.bonnearrivee.bj/ambassades-au-benin',
    'description' => 'Annuaire des ambassades et représentations diplomatiques à Cotonou : adresses, téléphones, e-mails, horaires et plans d’accès.',
    'mainEntity' => ['@type' => 'ItemList', 'numberOfItems' => count($reps), 'itemListElement' => array_map(fn ($r, $i) => [
        '@type' => 'ListItem', 'position' => $i + 1,
        'item' => array_filter(['@type' => 'GovernmentOffice', 'name' => $r['type'].' — '.$r['pays'], 'address' => $r['adresse'].', Cotonou, Bénin', 'telephone' => isset($r['tel'][0]) ? $tel($r['tel'][0]) : null, 'url' => $r['site'] ?? null]),
    ], $reps, array_keys($reps))],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>@endsection
@section('headImageOg')<meta property="og:image" content="/assets/img/ambassades/ambassades-hero-1920x960.webp"/>@endsection
@section('headImageTwitter')<meta property="twitter:image" content="/assets/img/ambassades/ambassades-hero-1920x960.webp"/>@endsection

@section('content')
<div class="content-wrapper">
    {{-- Héros standard du site, puis le fil d'Ariane --}}
    <div class="woody-component woody-component-hero has-title has-pretitle tpl_02 isRel bgimg-op100 bg-black has-bgimg">
        <div class="hero-bg backgroundMedia img">
            <x-media.figure
                src="/assets/img/ambassades/ambassades-hero-1920x480.webp"
                alt="Haie Vive, à Cotonou, la nuit"
                loading="eager"
                srcset="/assets/img/ambassades/ambassades-hero-360x90.webp 360w, /assets/img/ambassades/ambassades-hero-640x160.webp 640w, /assets/img/ambassades/ambassades-hero-1200x300.webp 1200w, /assets/img/ambassades/ambassades-hero-1920x480.webp 1920w"
                caption="Haie Vive, à Cotonou, la nuit"
                :nosnippet="true"
            />
        </div>
        <div class="fullcenterbox fcbCol grid-container padd-top-md padd-bottom-md">
            <div class="hero-titles flex-container flex-dir-column align-center align-middle text-center"><div class="hero-texts has-pretitle has-title"><span class="hero-pretitle block-span">Toutes les infos pratiques</span><h1 class="hero-title">Ambassades au Bénin</h1></div></div>
        </div>
    </div>
    <header class="page-teaser" id="the-page-teaser">
        <div class="woody-component woody-component-teaser trip-info-banner tpl_02 padd-bottom-md content-center">
            <div class="woody-component-breadcrumb breadcrumb-wrapper padd-all-sm"><ol class="flex-container align-middle wrap grid-container"><li><a href="/"><span>Accueil</span></a></li><span class="wicon wicon-034-fleche-suivant"></span><li><a href="/sejourner"><span>Organisez</span></a></li><span class="wicon wicon-034-fleche-suivant"></span><li><a href="/sejourner/toutes-les-infos-pratiques"><span>Toutes les infos pratiques</span></a></li><span class="wicon wicon-034-fleche-suivant"></span><li><span>Ambassades au Bénin</span></li></ol></div>
        </div>
    </header>

    <div class="amb" data-amb>
        {{-- ===== Ouverture : Cotonou, capitale diplomatique ===== --}}
        <section class="amb-ouv" aria-labelledby="amb-ouv-titre">
            <div class="amb-in amb-ouv-grille">
                <div class="amb-ouv-txt anim">
                    <p class="amb-sur">Le Bénin et le monde</p>
                    <h2 id="amb-ouv-titre">Cotonou, capitale diplomatique</h2>
                    <p class="amb-lead">Porto-Novo est la capitale officielle, mais c’est à Cotonou que bat le cœur de la diplomatie béninoise. Ambassades, nonciature, délégation européenne&nbsp;: toutes les chancelleries y sont installées, souvent à quelques rues les unes des autres.</p>
                    <p>Passeport perdu, visa pour la suite du voyage, inscription consulaire ou simple démarche administrative&nbsp;: retrouvez ici chaque représentation, son adresse, ses contacts et le chemin pour s’y rendre.</p>
                </div>
                <ul class="amb-chiffres anim" aria-label="En chiffres">
                    <li><strong data-compte="{{ count($reps) }}">{{ count($reps) }}</strong><span>représentations à Cotonou</span></li>
                    <li><strong data-compte="{{ $nbPays }}">{{ $nbPays }}</strong><span>pays représentés</span></li>
                    <li><strong data-compte="{{ $nbContinents }}">{{ $nbContinents }}</strong><span>continents</span></li>
                    <li><strong data-compte="2">2</strong><span>ambassades ouvertes en 2026</span></li>
                </ul>
            </div>
            <div class="amb-ruban" aria-hidden="true">
                <div class="amb-ruban-piste">
                    @foreach ([1, 2] as $__tour)
                        @foreach ($reps as $r)
                            <img src="/assets/img/drapeaux/{{ $r['drapeau'] }}.webp" alt="" loading="lazy" decoding="async">
                        @endforeach
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== Filtres ===== --}}
        <div class="amb-filtres" data-amb-filtres>
            <div class="amb-in amb-filtres-in">
                <div class="amb-puces" role="group" aria-label="Filtrer par continent">
                    <button type="button" class="amb-puce is-on" data-zone="toutes" aria-pressed="true">Toutes <span>{{ count($reps) }}</span></button>
                    @foreach ($zones as $cle => $nom)
                        @if (! empty($parZone[$cle]))
                            <button type="button" class="amb-puce" data-zone="{{ $cle }}" aria-pressed="false">{{ $nom }} <span>{{ count($parZone[$cle]) }}</span></button>
                        @endif
                    @endforeach
                </div>
                <label class="amb-cherche">
                    <span class="show-for-sr">Rechercher un pays</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    <input type="search" placeholder="Rechercher un pays…" data-amb-cherche autocomplete="off">
                </label>
            </div>
        </div>

        {{-- ===== Annuaire ===== --}}
        <div class="amb-annuaire">
            <div class="amb-in">
                <p class="amb-compte" data-amb-compte aria-live="polite">{{ count($reps) }} représentations</p>
                @foreach ($zones as $cle => $nom)
                    @continue(empty($parZone[$cle]))
                    <section class="amb-groupe" data-amb-groupe="{{ $cle }}" aria-labelledby="amb-g-{{ $cle }}">
                        <header class="amb-groupe-tete">
                            <h2 id="amb-g-{{ $cle }}">{{ $nom }}</h2>
                            <span>{{ count($parZone[$cle]) }} {{ count($parZone[$cle]) > 1 ? 'représentations' : 'représentation' }}</span>
                        </header>
                        <div class="amb-grille">
                            @foreach ($parZone[$cle] as $r)
                                <article class="amb-fiche anim{{ ! empty($r['photo']) ? ' a-photo' : '' }}" id="amb-{{ $slug($r['pays']) }}" data-amb-fiche data-zone="{{ $r['zone'] }}" data-nom="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($r['pays'].' '.$r['type'].' '.($quartiers[$r['quartier'] ?? '']['nom'] ?? ''))) }}">
                                    @if (! empty($r['photo']))
                                        <figure class="amb-fiche-photo">
                                            <img src="{{ $r['photo'][0] }}" alt="{{ $r['photo'][1] }}" width="800" height="500" loading="lazy" decoding="async">
                                            <figcaption>{{ $r['photo'][1] }}</figcaption>
                                        </figure>
                                    @endif
                                    <div class="amb-fiche-corps">
                                        <div class="amb-fiche-tete">
                                            <img class="amb-drapeau" src="/assets/img/drapeaux/{{ $r['drapeau'] }}.webp" alt="Drapeau : {{ $r['pays'] }}" height="44" loading="lazy" decoding="async">
                                            <div>
                                                <p class="amb-type">{{ $r['type'] }}@if (! empty($r['nouveau'])) <span class="amb-neuf">Nouveau</span>@endif</p>
                                                <h3>{{ $r['pays'] }}</h3>
                                            </div>
                                        </div>
                                        @if (! empty($r['quartier']))
                                            <p class="amb-quartier"><a href="#quartier-{{ $r['quartier'] }}">{{ $quartiers[$r['quartier']]['nom'] }}</a></p>
                                        @endif
                                        @if (! empty($r['note']))
                                            <p class="amb-note">{{ $r['note'] }}</p>
                                        @endif
                                        <ul class="amb-infos">
                                            <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg><span><span class="show-for-sr">Adresse : </span>{{ $r['adresse'] }}{{ str_contains($r['adresse'], 'Cotonou') ? '' : ', Cotonou' }}</span></li>
                                            @if (! empty($r['tel']))
                                                <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><span><span class="show-for-sr">Téléphone : </span>@foreach ($r['tel'] as $t)<a href="tel:{{ $tel($t) }}">+229 {{ $t }}</a>@if (! $loop->last) · @endif @endforeach</span></li>
                                            @endif
                                            @if (! empty($r['email']))
                                                <li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/></svg><span><span class="show-for-sr">E-mail : </span><a href="mailto:{{ $r['email'] }}">{{ $r['email'] }}</a></span></li>
                                            @endif
                                            @if (! empty($r['horaires']))
                                                <li><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span><span class="show-for-sr">Horaires : </span>{{ $r['horaires'] }}</span></li>
                                            @endif
                                        </ul>
                                        <div class="amb-actions">
                                            <a class="amb-btn" href="{{ $plan($r['plan'] ?? ($r['type'].' '.$r['pays'].', Cotonou')) }}" target="_blank" rel="noopener noreferrer">Itinéraire <span class="show-for-sr">(nouvel onglet)</span></a>
                                            @if (! empty($r['site']))
                                                <a class="amb-btn amb-btn-2" href="{{ $r['site'] }}" target="_blank" rel="noopener noreferrer">Site officiel <span class="show-for-sr">(nouvel onglet)</span></a>
                                            @elseif (! empty($r['tel']))
                                                <a class="amb-btn amb-btn-2" href="tel:{{ $tel($r['tel'][0]) }}">Appeler</a>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
                <p class="amb-vide" data-amb-vide hidden>Aucune représentation ne correspond à votre recherche. Essayez un autre nom de pays, ou consultez les consulats plus bas.</p>
            </div>
        </div>

        {{-- ===== Les quartiers diplomatiques ===== --}}
        <section class="amb-quartiers" aria-labelledby="amb-q-titre">
            <div class="amb-in">
                <header class="amb-section-tete anim">
                    <p class="amb-sur">Se repérer</p>
                    <h2 id="amb-q-titre">Les adresses diplomatiques de Cotonou</h2>
                    <p>Les chancelleries se regroupent dans quelques quartiers, entre l’océan et l’aéroport. Repérez le vôtre avant de partir&nbsp;: un zémidjan ou un taxi vous y conduira en quelques minutes.</p>
                </header>
                <div class="amb-q-grille">
                    @foreach ($quartiers as $cle => $q)
                        @continue(empty($parQuartier[$cle]))
                        <article class="amb-q anim" id="quartier-{{ $cle }}">
                            <figure class="amb-q-photo">
                                <img src="{{ $q['photo'] }}" alt="{{ $q['legende'] }}" width="900" height="640" loading="lazy" decoding="async">
                                <figcaption>{{ $q['legende'] }}</figcaption>
                            </figure>
                            <div class="amb-q-corps">
                                <h3>{{ $q['nom'] }}</h3>
                                <p>{{ $q['texte'] }}</p>
                                <ul class="amb-q-liste">
                                    @foreach ($parQuartier[$cle] as $r)
                                        <li><a href="#amb-{{ $slug($r['pays']) }}"><img src="/assets/img/drapeaux/{{ $r['drapeau'] }}.webp" alt="" height="16" loading="lazy" decoding="async">{{ $r['pays'] }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== Récit : le Palais de la Marina ===== --}}
        <section class="amb-recit" aria-labelledby="amb-r-titre">
            <div class="amb-in amb-recit-grille">
                <figure class="amb-recit-photo anim">
                    <img src="/assets/img/ambassades/palais-de-la-marina.webp" alt="Le Palais de la Marina, siège de la présidence de la République, à Cotonou" width="1200" height="800" loading="lazy" decoding="async">
                    <figcaption>Le Palais de la Marina, siège de la présidence de la République</figcaption>
                </figure>
                <div class="amb-recit-txt anim">
                    <p class="amb-sur">Protocole</p>
                    <h2 id="amb-r-titre">Les lettres de créance, au Palais de la Marina</h2>
                    <p>Tout nouvel ambassadeur commence sa mission au Palais de la Marina, sur le front de mer de Cotonou. Il y remet au président de la République ses <em>lettres de créance</em>, le document par lequel son chef d’État l’accrédite auprès du Bénin.</p>
                    <p>Le 14 novembre 2024, douze ambassadeurs y ont ainsi été reçus le même jour, parmi lesquels ceux de France, de l’Union européenne et du Venezuela. En 2026, le Tchad, au mois de janvier, puis le Canada, au mois d’août, ont ouvert leur toute première ambassade à Cotonou.</p>
                    <p class="amb-recit-chute">Le signe d’un pays qui compte, au carrefour de l’Afrique de l’Ouest.</p>
                </div>
            </div>
        </section>

        {{-- ===== Consulats et pays sans ambassade ===== --}}
        <section class="amb-consulats" aria-labelledby="amb-c-titre">
            <div class="amb-in amb-c-grille">
                <div class="anim">
                    <p class="amb-sur">Aussi à Cotonou</p>
                    <h2 id="amb-c-titre">Consulats et bureaux</h2>
                    <p>Ces pays sont représentés au Bénin par un consulat, souvent honoraire&nbsp;; leur ambassadeur réside dans un pays voisin.</p>
                    <ul class="amb-c-liste">
                        @foreach ($D['consulats'] as $c)
                            <li><img src="/assets/img/drapeaux/{{ $c['drapeau'] }}.webp" alt="" height="28" loading="lazy" decoding="async"><span><strong>{{ $c['pays'] }}</strong>{{ $c['type'] }} · {{ $c['lieu'] }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="amb-ailleurs anim">
                    <h3>Votre pays n’a pas d’ambassade à Cotonou&nbsp;?</h3>
                    <p>Son ambassade compétente se trouve alors le plus souvent à Abuja, Accra, Lomé ou Abidjan. Notez son adresse avant le départ.</p>
                    @foreach ($D['ailleurs'] as $a)
                        <p class="amb-ailleurs-pays"><img src="/assets/img/drapeaux/{{ $a['drapeau'] }}.webp" alt="" height="22" loading="lazy" decoding="async"><span><strong>{{ $a['pays'] }}</strong> {{ $a['texte'] }}</span></p>
                    @endforeach
                    <p>Bon à savoir&nbsp;: lorsque leur pays n’est pas représenté, les citoyens de l’Union européenne peuvent demander l’aide de l’ambassade de tout autre État membre présent sur place.</p>
                </div>
            </div>
        </section>

        {{-- ===== Conseils pratiques ===== --}}
        <section class="amb-conseils" aria-labelledby="amb-k-titre">
            <div class="amb-in">
                <header class="amb-section-tete anim">
                    <p class="amb-sur">Avant de vous déplacer</p>
                    <h2 id="amb-k-titre">Les bons réflexes</h2>
                </header>
                <ol class="amb-k-grille">
                    <li class="anim"><strong>Prenez rendez-vous</strong><p>La plupart des ambassades reçoivent sur rendez-vous, et les après-midi du vendredi sont courts. Appelez ou écrivez avant de vous déplacer.</p></li>
                    <li class="anim"><strong>Composez le 01</strong><p>Depuis fin 2024, tous les numéros béninois ont dix chiffres et commencent par 01. Depuis l’étranger, faites précéder du +229.</p></li>
                    <li class="anim"><strong>Passeport perdu ou volé</strong><p>Faites d’abord une déclaration au commissariat le plus proche, puis présentez-la à votre ambassade avec une photo d’identité et une copie de votre passeport.</p></li>
                    <li class="anim"><strong>Signalez votre présence</strong><p>Beaucoup de pays proposent une inscription en ligne des voyageurs (Ariane pour la France, STEP pour les États-Unis…)&nbsp;: votre ambassade peut ainsi vous joindre en cas de besoin.</p></li>
                    <li class="anim"><strong>Pièce d’identité et téléphone</strong><p>Munissez-vous de votre passeport. À l’entrée, les téléphones et les sacs sont souvent laissés au contrôle de sécurité.</p></li>
                    <li class="anim"><strong>Jours de fermeture</strong><p>Les ambassades ferment lors des fêtes de leur pays et des jours fériés béninois, comme les fêtes du vodun en janvier.</p></li>
                </ol>
                <p class="amb-liens anim">À lire aussi&nbsp;: <a href="/sejourner/toutes-les-infos-pratiques/formalites-et-visa">Formalités et visa</a> · <a href="/sejourner/toutes-les-infos-pratiques/securite">Sécurité</a> · <a href="/sejourner/toutes-les-infos-pratiques/sante-et-vaccins">Santé et vaccins</a> · <a href="/sejourner/toutes-les-infos-pratiques/les-liens-utiles">Les liens utiles</a></p>
            </div>
        </section>

        {{-- ===== Sources et appel ===== --}}
        <section class="amb-cta">
            <div class="amb-in">
                <h2>Une adresse a changé&nbsp;?</h2>
                <p>Coordonnées vérifiées en décembre 2026 auprès du ministère béninois des Affaires étrangères, des sites officiels des ambassades et d’annuaires diplomatiques. Ambassades et services consulaires, aidez-nous à garder cette page à jour.</p>
                <a href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Signaler une mise à jour <span aria-hidden="true">→</span></a>
            </div>
        </section>
    </div>

    <x-aggregator.ecosysteme-block />
</div>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap">
<link rel="stylesheet" href="/assets/ba-ambassades.css?v={{ @filemtime(public_path('assets/ba-ambassades.css')) }}">
<script src="/assets/ba-ambassades.js?v={{ @filemtime(public_path('assets/ba-ambassades.js')) }}" defer></script>
@endsection
