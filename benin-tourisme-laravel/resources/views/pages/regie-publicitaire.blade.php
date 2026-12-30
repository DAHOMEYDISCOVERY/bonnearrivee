{{-- Régie publicitaire — kit média : vert profond du Bénin, sable, jaune des bannières, rouge des prix.
     Tarifs et emplacements : App\Support\Regie (prix modifiables dans l'admin › Tarifs de la régie).
     Maquette interactive, calculateur et message WhatsApp : public/assets/ba-regie.js. --}}
@extends('layouts.app')

@php
    $R = \App\Support\Regie::class;
    $tarifs = $R::tarifs();
    $emps = $R::emplacements();
    $pages = $R::PAGES;
    $nb = count($emps);
    $nbLibres = count(array_filter($emps, fn ($e) => ! $e['occupe']));
    $fmt = fn (int $n) => $R::format($n);
    $nombres = [9 => 'Neuf', 10 => 'Dix', 11 => 'Onze', 12 => 'Douze', 13 => 'Treize', 14 => 'Quatorze', 15 => 'Quinze', 16 => 'Seize'];
    $choix = (string) request()->query('emplacement', '');
@endphp

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page has-hero ba-regie')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('headSchema')<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'OfferCatalog',
    'name' => 'Régie publicitaire de bonnearrivee.bj',
    'url' => 'https://www.bonnearrivee.bj/regie-publicitaire',
    'itemListElement' => array_values(array_map(fn ($e) => [
        '@type' => 'Offer',
        'name' => 'Bannière '.$e['nom_page'].' — '.$e['libelle_position'],
        'price' => $e['prix'], 'priceCurrency' => 'XOF',
        'priceSpecification' => ['@type' => 'UnitPriceSpecification', 'price' => $e['prix'], 'priceCurrency' => 'XOF', 'unitText' => 'mois'],
    ], $emps)),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>@endsection
@section('headImageOg')<meta property="og:image" content="/assets/img/cotonou-1920x960.webp"/>@endsection

@section('content')
<div class="content-wrapper">
    <div class="woody-component woody-component-hero has-title has-pretitle tpl_02 isRel bgimg-op100 bg-black has-bgimg">
        <div class="hero-bg backgroundMedia img">
            <x-media.figure
                src="/assets/img/cotonou-1920x480.webp"
                alt="Cotonou, vue sur la ville"
                loading="eager"
                srcset="/assets/img/cotonou-360x90.webp 360w, /assets/img/cotonou-640x160.webp 640w, /assets/img/cotonou-1200x300.webp 1200w, /assets/img/cotonou-1920x480.webp 1920w"
                caption="Cotonou, vue sur la ville"
                :nosnippet="true"
            />
        </div>
        <div class="fullcenterbox fcbCol grid-container padd-top-md padd-bottom-md">
            <div class="hero-titles flex-container flex-dir-column align-center align-middle text-center"><div class="hero-texts has-pretitle has-title"><span class="hero-pretitle block-span">Annonceurs et partenaires</span><h1 class="hero-title">Régie publicitaire</h1></div></div>
        </div>
    </div>
    <header class="page-teaser" id="the-page-teaser">
        <div class="woody-component woody-component-teaser trip-info-banner tpl_02 padd-bottom-md content-center">
            <div class="woody-component-breadcrumb breadcrumb-wrapper padd-all-sm"><ol class="flex-container align-middle wrap grid-container"><li><a href="/"><span>Accueil</span></a></li><span class="wicon wicon-034-fleche-suivant"></span><li><span>Régie publicitaire</span></li></ol></div>
        </div>
    </header>

    <div class="rg" data-regie data-choix="{{ $choix }}" data-whatsapp="2290167110110">
        <nav class="rg-sommaire" aria-label="Sections de la page">
            <a href="#rg-site">Le site</a><a href="#rg-emplacements">Emplacements</a><a href="#rg-campagne">Tarifs</a><a href="#rg-conditions">Conditions</a><a href="#rg-contact">Contact</a>
        </nav>

        {{-- ===== Le site ===== --}}
        <section class="rg-band" id="rg-site">
            <div class="rg-in">
                <div class="rg-portail">
                    <div class="anim">
                        <h2>bonnearrivee.bj, le portail du tourisme et de l’attractivité au Bénin</h2>
                        <p>Le site présente le pays du golfe à l’Atacora, en français, anglais, espagnol, portugais et chinois. Une carte interactive situe les plages, lacs, chutes et parcs, vingt-neuf étapes sont décrites une à une, et cinq cartes régionales aident à choisir son coin du pays.</p>
                        <p>Le visiteur y passe de l’envie au voyage concret&nbsp;: il découvre, il choisit ses activités, puis il organise son séjour.</p>
                    </div>
                    <figure class="rg-ecran anim">
                        <div class="rg-barre" aria-hidden="true"><i></i><i></i><i></i><code>bonnearrivee.bj</code></div>
                        <img src="/assets/img/regie/portail.webp" alt="Page d’accueil de bonnearrivee.bj : photo plein écran, titre « La vie s’invente au Bénin »" width="1400" height="787" loading="lazy" decoding="async">
                    </figure>
                </div>
                <div class="rg-trois">
                    <div class="rg-carte anim"><span class="rg-num">01</span><h3>Découvrez</h3><p>Le littoral et les lacs, les cinq Bénin, la nature sauvage, les terres de traditions.</p></div>
                    <div class="rg-carte anim"><span class="rg-num">02</span><h3>Vivez</h3><p>Les activités&nbsp;: sur les traces de l’histoire, safari et randonnée, séjour sur le lac, traditions locales.</p></div>
                    <div class="rg-carte rg-carte-or anim"><span class="rg-num">03</span><h3>Organisez</h3><p>Où dormir, où manger, où sortir, se déplacer, se divertir, se dépenser. C’est dans cette rubrique que se trouvent les bannières.</p></div>
                </div>
            </div>
        </section>

        {{-- ===== Offre et maquette interactive ===== --}}
        <section class="rg-offre" id="rg-emplacements">
            <div class="rg-in">
                <div class="rg-offre-tete">
                    <div class="anim">
                        <p class="rg-sur">L’offre</p>
                        <h2>Annoncez là où le voyageur organise son séjour</h2>
                        <p class="rg-lead">{{ $nombres[$nb] ?? $nb }} bannières pleine largeur sur les pages pratiques du portail du tourisme au Bénin&nbsp;: où dormir, où manger, où sortir, comment se déplacer, que visiter, où faire du sport. Votre marque apparaît au moment où le visiteur choisit ses adresses.</p>
                        <p class="rg-dispo"><span></span>{{ $nbLibres }} emplacement{{ $nbLibres > 1 ? 's' : '' }} disponible{{ $nbLibres > 1 ? 's' : '' }} ce mois-ci</p>
                    </div>
                    <div class="rg-prix anim">
                        <table>
                            @foreach ($R::POSITIONS as $k => $l)
                                <tr><td>{{ $l }}</td><td>{{ $fmt($tarifs[$k]) }}</td></tr>
                            @endforeach
                        </table>
                        <span>par mois et par emplacement</span>
                    </div>
                </div>
                <div class="rg-onglets" role="tablist" aria-label="Pages porteuses de bannières" data-rg-onglets>
                    @foreach ($pages as $id => $p)
                        @php $k = count(array_filter($emps, fn ($e) => $e['page'] === $id)); @endphp
                        <button type="button" role="tab" id="rg-t-{{ $id }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" aria-controls="rg-p-{{ $id }}" data-page="{{ $id }}" @if (! $loop->first) tabindex="-1" @endif>{{ $p['nom'] }} · {{ $k }}</button>
                    @endforeach
                </div>
            </div>
        </section>
        <section class="rg-scene" id="rg-scene">
            @foreach ($pages as $id => $p)
                @php $mine = array_filter($emps, fn ($e) => $e['page'] === $id); @endphp
                <div class="rg-in rg-scene-grille" role="tabpanel" id="rg-p-{{ $id }}" aria-labelledby="rg-t-{{ $id }}" data-rg-panneau="{{ $id }}" @if (! $loop->first) hidden @endif>
                    <div class="rg-navigateur">
                        <div class="rg-barre" aria-hidden="true"><i></i><i></i><i></i><code>bonnearrivee.bj{{ $p['url'] }}</code></div>
                        <div class="rg-maquette">
                            @foreach ($p['maquette'] as [$t, $v])
                                @if ($t === 'ad')
                                    @php $e = $emps[$v]; @endphp
                                    <button type="button" class="rg-ad{{ $e['position'] === 'milieu' ? ' is-fin' : '' }}{{ $e['occupe'] ? ' is-pris' : '' }}" data-rg-ad="{{ $v }}" aria-pressed="false">Bannière {{ $e['n'] }}<small>{{ $fmt($e['prix']) }} / mois{{ $e['occupe'] ? ' · réservée' : '' }}</small></button>
                                @else
                                    <div class="rg-blk rg-blk-{{ $t }}">{{ $v }}</div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div class="rg-detail">
                        <h2>{{ $p['nom'] }}&nbsp;: {{ count($mine) > 1 ? count($mine).' bannières' : 'une bannière' }}</h2>
                        <p class="rg-qui">{{ $p['qui'] }}</p>
                        <p><b>Annonceurs naturels&nbsp;:</b> {{ $p['pour'] }}</p>
                        @foreach ($mine as $cle => $e)
                            <div class="rg-slot" data-rg-slot="{{ $cle }}">
                                <b>Bannière {{ $e['n'] }} <span class="rg-etat {{ $e['occupe'] ? 'is-pris' : 'is-libre' }}">{{ $e['occupe'] ? 'Réservée'.($e['jusqua'] ? ' jusqu’au '.$e['jusqua'] : '') : 'Disponible' }}</span></b>
                                <span>{{ $e['ou'] }}</span>
                                <span class="rg-fmt">{{ $e['format'] }} px · {{ mb_strtolower($e['libelle_position']) }} · <strong>{{ $fmt($e['prix']) }}</strong> par mois</span>
                            </div>
                        @endforeach
                        <div class="rg-detail-btns">
                            <button class="rg-btn" type="button" data-rg-ajouter="{{ implode(',', array_keys($mine)) }}">{{ count($mine) > 1 ? 'Ajouter ces '.count($mine).' bannières' : 'Ajouter cette bannière' }} à ma campagne</button>
                            <a class="rg-lien" href="{{ $p['url'] }}">Voir la page <span aria-hidden="true">→</span></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- ===== En situation ===== --}}
        <section class="rg-band rg-situ">
            <div class="rg-in">
                <h2 class="anim">Les emplacements en situation</h2>
                <p class="rg-note anim">Captures du site. Chaque bannière occupe toute la largeur du contenu, avec la mention «&nbsp;Espace publicitaire&nbsp;» et un bouton de réservation tant qu’elle est libre.</p>
                <div class="rg-galerie">
                    @foreach ([
                        ['situ-hebergements', 'Où dormir.', 'Au-dessus des hôtels, gîtes et chambres d’hôtes.', 'Page Où dormir : bannière « Votre marque ici » au-dessus des cartes Hôtels, Gîtes et Chambres d’hôtes'],
                        ['situ-ou-manger', 'Où manger.', 'L’espace partenaires, sous le guide gourmand.', 'Page Où manger : encadré Espace partenaires sous le guide gourmand'],
                        ['situ-ou-sortir', 'Où sortir.', 'La bannière 1, sous l’introduction « Ce soir ».', 'Page Où sortir : bannière sous l’introduction Ce soir'],
                        ['situ-ou-sortir-2', 'Où sortir.', 'La bannière 2, juste après les véhicules avec chauffeur.', 'Page Où sortir : bannière sous les véhicules avec chauffeur'],
                        ['situ-se-divertir', 'Se divertir.', 'La bannière 1, sous l’introduction, avant le plan de visite.', 'Page Se divertir : bannière sous l’introduction, avant le plan de visite'],
                        ['situ-se-depenser', 'Se dépenser.', 'La bannière 1, sous les chiffres clés, dans la charte sportive de la page.', 'Page Se dépenser : bannière sous les chiffres clés'],
                    ] as [$img, $titre, $txt, $alt])
                        <figure class="rg-ecran anim">
                            <img src="/assets/img/regie/{{ $img }}.webp" alt="{{ $alt }}" width="1400" height="787" loading="lazy" decoding="async">
                            <figcaption><b>{{ $titre }}</b> {{ $txt }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== Calculateur ===== --}}
        <section class="rg-band" id="rg-campagne">
            <div class="rg-in">
                <h2 class="anim">Composez votre campagne</h2>
                <p class="rg-note anim">Cochez les emplacements, choisissez la durée&nbsp;: le montant se calcule directement.</p>
                <div class="rg-calc anim">
                    <div class="rg-tableau">
                        <table>
                            <thead><tr><th><span class="show-for-sr">Choisir</span></th><th>Page</th><th>Emplacement</th><th class="rg-cache-s">Format (px)</th><th class="rg-n">Prix / mois</th></tr></thead>
                            <tbody>
                                @foreach ($emps as $cle => $e)
                                    <tr data-rg-ligne="{{ $cle }}" data-prix="{{ $e['prix'] }}" data-libelle="{{ $e['nom_page'] }}, bannière {{ $e['n'] }} ({{ $e['format'] }} px)">
                                        <td><input type="checkbox" id="rg-c-{{ $cle }}" value="{{ $cle }}" data-rg-case aria-label="{{ $e['nom_page'] }}, bannière {{ $e['n'] }}"></td>
                                        <td><label for="rg-c-{{ $cle }}">{{ $e['nom_page'] }}</label></td>
                                        <td>Bannière {{ $e['n'] }} · {{ $e['ou'] }}<span class="rg-etat {{ $e['occupe'] ? 'is-pris' : 'is-libre' }}">{{ $e['occupe'] ? 'Réservée'.($e['jusqua'] ? ' jusqu’au '.$e['jusqua'] : '') : 'Disponible' }}</span></td>
                                        <td class="rg-cache-s rg-n">{{ $e['format'] }}</td>
                                        <td class="rg-n">{{ $fmt($e['prix']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="rg-total">
                        <p data-rg-compte>Aucun emplacement choisi</p>
                        <label for="rg-mois">Durée en mois</label>
                        <div class="rg-pas"><button type="button" data-rg-moins aria-label="Un mois de moins">−</button><input id="rg-mois" type="number" min="1" max="12" value="1" inputmode="numeric" data-rg-mois><button type="button" data-rg-plus aria-label="Un mois de plus">+</button></div>
                        <p class="rg-somme" data-rg-somme>0 F CFA</p>
                        <button class="rg-btn" type="button" data-rg-demander>Demander ces emplacements</button>
                        <p class="rg-mention">{{ $R::mention() }}</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== Inclus ===== --}}
        <section class="rg-band rg-band-serre">
            <div class="rg-in">
                <h2 class="anim">Ce que comprend chaque bannière</h2>
                <div class="rg-quatre">
                    <div class="rg-carte anim"><h3>Un lien au choix</h3><p>Le clic mène vers votre site, votre page Facebook ou Instagram, votre WhatsApp, ou un document&nbsp;: menu, brochure, programme.</p></div>
                    <div class="rg-carte anim"><h3>Un visuel modifiable</h3><p>Nouvelle offre, nouvel événement&nbsp;: le visuel est remplacé en cours de campagne, sans frais.</p></div>
                    <div class="rg-carte anim"><h3>La création si besoin</h3><p>Vous fournissez votre visuel aux dimensions de l’emplacement. Sinon, <a href="https://www.wanilo.studio/" target="_blank" rel="noopener">Wanilo Studio</a> le réalise sur devis.</p></div>
                    <div class="rg-carte anim"><h3>Un relais sur nos réseaux</h3><p>La fiche de l’annonceur est relayée sur les réseaux sociaux de Bonne Arrivée pendant la campagne.</p></div>
                </div>
            </div>
        </section>

        {{-- ===== Conditions ===== --}}
        <section class="rg-band rg-band-serre" id="rg-conditions">
            <div class="rg-in">
                <h2 class="anim">Conditions</h2>
                <div class="rg-conds anim">
                    <div><b>Durée</b><p>Réservation au mois, renouvelable.</p></div>
                    <div><b>Visuels</b><p>JPG ou PNG aux dimensions de l’emplacement, avec le lien de destination.</p></div>
                    <div><b>Mise en ligne</b><p>Dès réception du visuel et du règlement.</p></div>
                    <div><b>Disponibilité</b><p>Un annonceur par emplacement et par mois. Premier arrivé, premier servi.</p></div>
                </div>
            </div>
        </section>

        {{-- ===== Contact ===== --}}
        <section class="rg-contact" id="rg-contact">
            <div class="rg-in rg-contact-grille">
                <div class="anim">
                    <h2>Réserver un emplacement</h2>
                    <p>Envoyez votre demande par WhatsApp ou par mail. Nous confirmons la disponibilité et la date de mise en ligne.</p>
                    <dl>
                        <dt>Mail</dt><dd><a href="mailto:contact@bonnearrivee.bj?subject=R%C3%A9gie%20publicitaire">contact@bonnearrivee.bj</a></dd>
                        <dt>Téléphone</dt><dd><a href="tel:+2290167110110">+229 01 67 11 01 10</a></dd>
                        <dt>WhatsApp</dt><dd><a href="https://wa.me/2290167110110" target="_blank" rel="noopener noreferrer">+229 01 67 11 01 10</a></dd>
                        <dt>Adresse</dt><dd>Rond-point Akpakpa, Ciné Concorde, Cotonou</dd>
                    </dl>
                </div>
                <form class="rg-form anim" data-rg-form novalidate>
                    <label for="rg-nom">Nom et entreprise<input id="rg-nom" autocomplete="organization" data-rg-nom></label>
                    <label for="rg-demande">Votre demande<textarea id="rg-demande" rows="7" data-rg-demande></textarea></label>
                    <div class="rg-form-btns">
                        <button class="rg-btn" type="submit">Envoyer sur WhatsApp</button>
                        <a class="rg-btn rg-btn-2" href="/espace/demandes/nouvelle?type=regie">Réserver depuis mon espace</a>
                        <a class="rg-btn rg-btn-2" href="mailto:contact@bonnearrivee.bj" data-rg-mail>Envoyer par mail</a>
                    </div>
                    <p class="rg-msg" data-rg-msg aria-live="polite"></p>
                </form>
            </div>
        </section>
    </div>

    <x-aggregator.ecosysteme-block />
</div>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&display=swap">
<link rel="stylesheet" href="/assets/ba-regie.css?v={{ @filemtime(public_path('assets/ba-regie.css')) }}">
<script src="/assets/ba-regie.js?v={{ @filemtime(public_path('assets/ba-regie.js')) }}" defer></script>
@endsection
