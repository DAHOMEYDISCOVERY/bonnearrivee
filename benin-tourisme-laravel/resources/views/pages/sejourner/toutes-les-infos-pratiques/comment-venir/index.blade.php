{{-- Comment venir au Bénin — refonte 2026 dans l'esprit de la page Mayotte
     équivalente : hero + compagnies aériennes + arrivée à Cotonou + autres
     portes d'entrée + tuiles infos pratiques + écosystème. --}}
@extends('layouts.app')

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page benin-hotels-page')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection

@section('headGlobals')@verbatim<script>window.globals={"ancestors":{"chapter1":"Organisez","chapter2":"Toutes les infos pratiques","chapter3":"Comment venir"},"context":"website","current_lang":"fr","current_locale":"fr","current_locale_region":"fr_FR","env":"prod","languages":["fr","nl"],"page_type":"basic_page","post_id":812,"post_title":"Comment venir","post_type":"page","site_key":"benin","tags":{"places":[],"seasons":[],"themes":[],"targets":[]},"woody_options_pages":{"search_url":2043,"weather_url":0},"woody_timezone":"Europe/Paris","search":{"api":{"uri":"","args":{"size":15,"threshold":0.5}}},"sheet_bordereaux_with_dates":[],"short_date_bordereaux":["FMA","ASC"],"tmaps":{"url_api":"","url_api_lazy":""},"hawwwai":{"sheet_options":{"nearby_distance_max":5000}}}</script>@endverbatim@endsection
@section('headSchema')@verbatim<script type="application/ld+json">{"@context":"https://schema.org","@type":"WebPage","name":"Comment venir au Bénin | Bonne Arrivée","url":"https://www.bonnearrivee.bj/sejourner/toutes-les-infos-pratiques/comment-venir","description":"Les compagnies aériennes qui desservent l'aéroport de Cotonou, les frontières terrestres et l'arrivée en pratique."}</script>@endverbatim@endsection
@section('headImageOg')@verbatim<meta property="og:image" content="/assets/img/aeroport-1920x960.webp"/>@endverbatim@endsection
@section('styles')@verbatim<link rel='stylesheet' id='benin-carte-css' href='/assets/benin-carte.css?v=d067e2a2' media='all' />@endverbatim@endsection
@section('scripts')@verbatim<script src='/assets/benin-carte.js?v=48eb117a'></script>@endverbatim@endsection

@section('content')
@verbatim
<div class="content-wrapper no-terms">

    <div class="emerv-hero">
        <img class="emerv-hero__img"
             src="/assets/img/aeroport-1920x960.webp"
             srcset="/assets/img/aeroport-640x320.webp 640w, /assets/img/aeroport-1200x600.webp 1200w, /assets/img/aeroport-1920x960.webp 1920w"
             sizes="100vw"
             alt="Aéroport international de Cotonou Cadjèhoun"
             fetchpriority="high">
        <div class="emerv-hero__overlay">
            <nav class="emerv-hero__breadcrumb" aria-label="Fil d'ariane">
                <ol>
                    <li><a href="/">Accueil</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="/sejourner">Organisez</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="/sejourner/toutes-les-infos-pratiques">Infos pratiques</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page">Comment venir</li>
                </ol>
            </nav>
            <div class="emerv-hero__center">
                <p class="emerv-hero__eyebrow">Aéroport COO · Cadjèhoun</p>
                <h1 class="emerv-hero__title">Comment venir au Bénin</h1>
                <p class="emerv-hero__lead">Comment rejoindre Cotonou depuis l'Europe, l'Afrique et le reste du monde ? Et comment sortir de l'aéroport à l'arrivée ?</p>
            </div>
        </div>
    </div>

    <section class="benin-page-chapo">
        <p>Un <strong>aéroport international</strong> à Cotonou, quatre <strong>frontières terrestres</strong> ouvertes, un <strong>port de commerce</strong>. Voici les portes d'entrée du pays et ce qu'elles impliquent.</p>
    </section>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=JetBrains+Mono:wght@500&display=swap"><script>document.documentElement.classList.add("op-embarq")</script><style>html.op-embarq{--bao-vert:#0c3c6e;--bao-vert2:#1565b0;--bao-or:#ff8a3d;--bao-or2:#ffc09a;--bao-sable:#eef5fb;--bao-serif:"Space Grotesk",Helvetica,sans-serif}</style><style>.op *{box-sizing:border-box} .op h2,.op h3{text-transform:none!important;letter-spacing:0!important} .op h2::before,.op h2::after{display:none!important} .op-rv{opacity:0;transform:translateY(24px);transition:opacity .9s ease var(--d,0ms),transform .9s cubic-bezier(.2,.8,.2,1) var(--d,0ms)} .op-rv.on{opacity:1;transform:none} .op a{text-decoration:none!important} @media (prefers-reduced-motion:reduce){.op-rv{opacity:1;transform:none;transition:none}}</style><style>.bp{background:linear-gradient(180deg,#bfe0ff,#eef5fb);padding:clamp(4rem,8vw,6rem) 1.25rem;font-family:"Space Grotesk",sans-serif} .bp-card{max-width:980px;margin:0 auto;display:grid;grid-template-columns:1fr 250px;background:#fff;border-radius:22px;box-shadow:0 40px 80px -40px rgba(12,60,110,.6);overflow:hidden} .bp-m{padding:1.8rem 2rem} .bp-top{display:flex;justify-content:space-between;align-items:center;border-bottom:2px dashed #dbe6f1;padding-bottom:1rem;margin-bottom:1.2rem} .bp-top b{font-size:1.1rem;color:#0c3c6e}.bp-top span{font-family:"JetBrains Mono",monospace;font-size:.8rem;color:#ff8a3d} .bp-route{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:1rem} .bp-route div small{display:block;font-size:.7rem;letter-spacing:.18em;text-transform:uppercase;color:#7a8ea5} .bp-route div b{display:block;font-size:clamp(2.6rem,6vw,4rem);line-height:1;color:#0c3c6e;font-weight:700} .bp-route div span{font-size:.9rem;color:#3b5372} .bp-route div:last-child{text-align:right} .bp-plane{font-size:2rem;color:#ff8a3d;animation:bpF 3s ease-in-out infinite} @keyframes bpF{50%{transform:translateX(10px)}} .bp-info{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-top:1.6rem} .bp-info small{display:block;font-size:.66rem;letter-spacing:.16em;text-transform:uppercase;color:#7a8ea5} .bp-info b{font-family:"JetBrains Mono",monospace;font-size:.98rem;color:#0c3c6e} .bp-stub{background:#0c3c6e;color:#fff;padding:1.8rem 1.4rem;border-left:3px dashed #fff;display:flex;flex-direction:column;justify-content:space-between} .bp-stub h2{font-family:"Space Grotesk",sans-serif!important;font-size:1.7rem!important;line-height:1.1!important;color:#fff!important;margin:0!important;text-align:left!important} .bp-bar{height:64px;margin-top:1rem;background:repeating-linear-gradient(90deg,#fff 0 2px,transparent 2px 4px,#fff 4px 7px,transparent 7px 9px,#fff 9px 10px,transparent 10px 13px)} .bp-steps{max-width:980px;margin:2.4rem auto 0;display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;counter-reset:s} .bp-steps div{background:#fff;border-radius:18px;padding:1.4rem;position:relative} .bp-steps div::before{counter-increment:s;content:counter(s);position:absolute;top:-14px;left:1.2rem;width:30px;height:30px;border-radius:50%;background:#ff8a3d;color:#fff;font-weight:700;display:grid;place-items:center} .bp-steps b{display:block;color:#0c3c6e;margin:.3rem 0}.bp-steps span{font-size:.88rem;color:#3b5372;line-height:1.5} @media (max-width:760px){.bp-card{grid-template-columns:1fr}.bp-stub{border-left:0;border-top:3px dashed #fff}.bp-info{grid-template-columns:1fr 1fr}.bp-steps{grid-template-columns:1fr}}</style><section class="op bp"><div class="bp-card op-rv"><div class="bp-m"><div class="bp-top"><b>Carte d’embarquement</b><span>BONNE ARRIVÉE</span></div><div class="bp-route"><div><small>Départ</small><b>PAR</b><span>Paris · ou votre ville</span></div><div class="bp-plane">✈</div><div><small>Arrivée</small><b>COO</b><span>Cotonou · Cardinal Bernardin Gantin</span></div></div><div class="bp-info"><div><small>Durée</small><b>≈ 6 h</b></div><div><small>Passager</small><b>VOUS</b></div><div><small>Documents</small><b>e-VISA</b></div><div><small>Santé</small><b>FIÈVRE J.</b></div></div></div><div class="bp-stub"><h2>Bienvenue au Bénin</h2><div class="bp-bar"></div></div></div><div class="bp-steps"><div class="op-rv"><b>Police aux frontières</b><span>Passeport, e-visa imprimé, certificat de vaccination.</span></div><div class="op-rv" style="--d:100ms"><b>Bagages et douane</b><span>Gardez vos étiquettes de bagages jusqu’à la sortie.</span></div><div class="op-rv" style="--d:200ms"><b>Transfert</b><span>Taxi officiel, VTC ou accueil personnalisé jusqu’à votre hôtel.</span></div></div></section><script>(function(){function go(){var e=document.querySelectorAll(".op-rv:not(.on)");if(!("IntersectionObserver" in window)){e.forEach(function(x){x.classList.add("on")});return}var o=new IntersectionObserver(function(n){n.forEach(function(x){if(x.isIntersecting){x.target.classList.add("on");o.unobserve(x.target)}})},{threshold:.1});e.forEach(function(x){o.observe(x)})}if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",go);else go()})();</script>

@endverbatim

    {{-- Cartographie interactive : Monde → Afrique de l'Ouest → Golfe de Guinée → 12 départements --}}
    <section class="benin-cv-map" aria-label="Situer le Bénin">
        <div class="benin-cv-map__head">
            <p class="benin-cv-map__eyebrow">Situer le Bénin</p>
            <h2 class="benin-cv-map__title">Le Bénin en quatre échelles</h2>
            <p class="benin-cv-map__lead">Du monde entier au niveau des départements : quatre cartes pour saisir la position du Bénin en Afrique de l'Ouest et repérer d'où l'on vient et où l'on va.</p>
        </div>
        <x-carte-du-benin />
    </section>
@verbatim

    <div class="benin-airlines-title">
        <p class="benin-airlines__eyebrow">Lignes régulières · Aéroport de Cotonou (COO)</p>
        <h2>Les compagnies aériennes</h2>
        <p>Cotonou est desservie depuis l'Europe en vol direct (Paris, Bruxelles) et depuis toute l'Afrique par les grands hubs (Addis, Nairobi, Casablanca, Istanbul, Lomé, Dakar, Abidjan).</p>
    </div>

    <div class="page-section page-section-0" id="pageSection-airlines">
        <section class="section padd-top-md padd-bottom-md marg-top-none marg-bottom-none">
            <article class="section-layout-wrapper grid-container grid-default">
                <div class="grid_3col_tpl_01 grid-x medium-up-3 align-center align-middle grid-padding-x grid-padding-y">
@endverbatim
                    @php
                        // Photo dediee par compagnie : depose le fichier sous
                        //   /public/assets/img/airlines/<slug>.jpg
                        // Si le fichier n'existe pas, on affiche le SVG generique
                        // (silhouette d'avion sur ciel bleu) qui evite tout logo.
                        $airlinesDir = public_path('assets/img/airlines');
                        $pick = function (string $slug) use ($airlinesDir) {
                            foreach (['jpg', 'jpeg', 'webp', 'png'] as $ext) {
                                if (is_file("$airlinesDir/$slug.$ext")) {
                                    return "/assets/img/airlines/$slug.$ext";
                                }
                            }
                            return '/assets/img/airlines/_placeholder.svg';
                        };
                        $airlines = [
                            ['name' => 'Air France',         'route' => 'Paris CDG · direct',    'img' => $pick('air-france'),         'url' => 'https://www.airfrance.fr'],
                            ['name' => 'Brussels Airlines',  'route' => 'Bruxelles · direct',    'img' => $pick('brussels-airlines'),  'url' => 'https://www.brusselsairlines.com'],
                            ['name' => 'Turkish Airlines',   'route' => 'Istanbul',              'img' => $pick('turkish-airlines'),   'url' => 'https://www.turkishairlines.com'],
                            ['name' => 'Ethiopian Airlines', 'route' => 'Addis-Abeba',           'img' => $pick('ethiopian-airlines'), 'url' => 'https://www.ethiopianairlines.com'],
                            ['name' => 'Kenya Airways',      'route' => 'Nairobi',               'img' => $pick('kenya-airways'),      'url' => 'https://www.kenya-airways.com'],
                            ['name' => 'Royal Air Maroc',    'route' => 'Casablanca',            'img' => $pick('royal-air-maroc'),    'url' => 'https://www.royalairmaroc.com'],
                            ['name' => 'Amazon Airlines',    'route' => 'Cotonou · nouvelle',    'img' => $pick('amazon-airlines'),    'url' => 'https://flyamazoneair.bj/'],
                            ['name' => 'ASKY Airlines',      'route' => 'Lomé',                  'img' => $pick('asky-airlines'),      'url' => 'https://flyasky.com'],
                            ['name' => 'Air Sénégal',        'route' => 'Dakar',                 'img' => $pick('air-senegal'),        'url' => 'https://www.airsenegal.com'],
                            ['name' => 'Air Côte d’Ivoire',  'route' => 'Abidjan',               'img' => $pick('air-cote-divoire'),   'url' => 'https://www.aircotedivoire.com'],
                        ];
                    @endphp
                    @foreach($airlines as $a)
                        @continue($a['name'] === 'Air Côte d’Ivoire')
                        <div class="cell small-down-order-9">
                            <div class="woody-component woody-component-cta tpl_01 border-secondary bg-primary bg-gradient bg-filigrane isRel padd-all-md no-sessions benin-airline-cta" data-equalizer="data-equalizer">
                                <img class="benin-airline-cta__bg" src="{{ $a['img'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
                                <div class="benin-airline-cta__inner">
                                    <div class="generic-block-header marg-bottom-sm">
                                        <div class="generic-block-titles flex-container flex-dir-column align-center text-left">
                                            <div class="generic-block-texts has-pretitle">
                                                <span class="generic-block-pretitle block-span">{{ $a['name'] }}</span>
                                                <span class="benin-airline-cta__route">{{ $a['route'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid-x grid-padding-x">
                                        <div class="cell medium-8 cta-desc flex-container flex-dir-column"></div>
                                        <div class="cell medium-4 cta-actions flex-container flex-dir-column align-center">
                                            <ul class="list-unstyled flex-container align-right align-middle wrap grid-gap-sm">
                                                <li class="list-item">
                                                    <div class="woody-component-button padd-top-sm">
                                                        <a class="woody-component-button button primary small has-icon" href="{{ $a['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $a['name'] }} (nouvel onglet)">
                                                            <span class="wicon wicon-042-lien"></span>
                                                            <span class="button-label" data-label="{{ $a['name'] }}">{{ $a['name'] }}</span>
                                                            <span class="button-arrow"></span>
                                                        </a>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
@verbatim
                </div>
@endverbatim
@php
    $__airAds = collect();
    try { if (\Illuminate\Support\Facades\Schema::hasTable('ad_campaigns')) { $__airAds = \App\Models\AdCampaign::visible()->where('placement', 'compagnies')->get(); } }
    catch (\Throwable $e) { $__airAds = collect(); }
@endphp
@php
    $__ciAirline = collect($airlines)->firstWhere('name', 'Air Côte d’Ivoire');
@endphp
                <div class="ba-air-sidebar">
@if ($__airAds->count())
                <aside class="ba-air-ads" data-ba-dynamique aria-label="Espace partenaires">
                    <span class="ba-air-ads__tag">Publicité</span>
                    <div class="ba-air-ads__viewport"><div class="ba-air-ads__track">
                        @foreach ($__airAds as $c)
                        <div class="ba-air-ads__slide" data-pub-id="{{ $c->id }}">
                            <div class="ba-air-ads__media"><img src="{{ $c->image_url }}" alt="{{ $c->image_alt ?: $c->title }}" loading="lazy" decoding="async"></div>
                            <div class="ba-air-ads__body">
                                @if ($c->advertiser)<p class="ba-air-ads__advertiser">{{ $c->advertiser }}</p>@endif
                                <h3 class="ba-air-ads__title">{{ $c->title }}</h3>
                                @if ($c->description)<p class="ba-air-ads__desc">{{ $c->description }}</p>@endif
                                @if ($c->url)<a class="ba-air-ads__btn" href="{{ $c->url }}" target="_blank" rel="noopener sponsored">{{ $c->button_label ?: 'En savoir plus' }} &rarr;</a>@endif
                            </div>
                        </div>
                        @endforeach
                    </div></div>
                    @if ($__airAds->count() > 1)<div class="ba-air-ads__dots" role="tablist" aria-label="Choisir une annonce"></div>@endif
                </aside>
                {{-- Sur mobile, cette colonne passe sous la liste des compagnies : l'annonce (seul
                     emplacement publicitaire de la page) est alors remontée en haut, sous l'introduction.
                     Sur ordinateur, elle reste à sa place dans la colonne. --}}
                <style>
                @media (max-width:767.98px){
                  .ba-air-top{margin:1.5rem auto 2rem;padding:0 1.25rem;max-width:560px}
                  .ba-air-top .ba-air-ads{position:static;top:auto;max-width:none;width:100%;margin:0}
                  .ba-air-top .ba-air-ads__tag{text-align:left;font-size:.7rem;color:#0b3d2c;margin-bottom:10px}
                  .ba-air-top .ba-air-ads__btn{align-self:stretch;justify-content:center}
                  .ba-air-top .ba-air-ads__dot{background:rgba(11,61,44,.25)}
                  .ba-air-top .ba-air-ads__dot[aria-selected="true"]{background:#0b3d2c}
                }
                </style>
                <script>
                (function () {
                    var ads = document.querySelector('.ba-air-ads');
                    var chapo = document.querySelector('.benin-page-chapo');
                    if (!ads || !chapo || !window.matchMedia) return;
                    var place = document.createComment('emplacement ba-air-ads');
                    ads.parentNode.insertBefore(place, ads);
                    var haut = document.createElement('div');
                    haut.className = 'ba-air-top';
                    var mq = window.matchMedia('(max-width: 767.98px)');
                    function ranger() {
                        if (mq.matches) {
                            if (!haut.parentNode) chapo.parentNode.insertBefore(haut, chapo.nextSibling);
                            haut.appendChild(ads);
                        } else {
                            place.parentNode.insertBefore(ads, place.nextSibling);
                            if (haut.parentNode) haut.parentNode.removeChild(haut);
                        }
                    }
                    ranger();
                    if (mq.addEventListener) mq.addEventListener('change', ranger); else if (mq.addListener) mq.addListener(ranger);
                })();
                </script>
@endif
@if ($__ciAirline)
                    <div class="ba-air-sidebar__card">
                        <div class="woody-component woody-component-cta tpl_01 border-secondary bg-primary bg-gradient bg-filigrane isRel padd-all-md no-sessions benin-airline-cta">
                            <img class="benin-airline-cta__bg" src="{{ $__ciAirline['img'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
                            <div class="benin-airline-cta__inner">
                                <div class="generic-block-header marg-bottom-sm">
                                    <div class="generic-block-titles flex-container flex-dir-column align-center text-left">
                                        <div class="generic-block-texts has-pretitle">
                                            <span class="generic-block-pretitle block-span">{{ $__ciAirline['name'] }}</span>
                                            <span class="benin-airline-cta__route">{{ $__ciAirline['route'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid-x grid-padding-x">
                                    <div class="cell medium-8 cta-desc flex-container flex-dir-column"></div>
                                    <div class="cell medium-4 cta-actions flex-container flex-dir-column align-center">
                                        <ul class="list-unstyled flex-container align-right align-middle wrap grid-gap-sm">
                                            <li class="list-item">
                                                <div class="woody-component-button padd-top-sm">
                                                    <a class="woody-component-button button primary small has-icon" href="{{ $__ciAirline['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $__ciAirline['name'] }} (nouvel onglet)">
                                                        <span class="wicon wicon-042-lien"></span>
                                                        <span class="button-label" data-label="{{ $__ciAirline['name'] }}">{{ $__ciAirline['name'] }}</span>
                                                        <span class="button-arrow"></span>
                                                    </a>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
@endif
                </div>{{-- /ba-air-sidebar --}}
@verbatim
<script>
(function(){
  var ads=document.querySelector('.ba-air-ads'); if(!ads) return;
  var track=ads.querySelector('.ba-air-ads__track');
  var slides=track?Array.prototype.slice.call(track.children):[];
  var dotsWrap=ads.querySelector('.ba-air-ads__dots');
  if(slides.length<2||!dotsWrap) return;
  var i=0,timer=null,paused=false,reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  slides.forEach(function(_,n){var d=document.createElement('button');d.className='ba-air-ads__dot';d.type='button';d.setAttribute('role','tab');d.setAttribute('aria-label','Annonce '+(n+1));d.addEventListener('click',function(){go(n);restart();});dotsWrap.appendChild(d);});
  var dots=Array.prototype.slice.call(dotsWrap.children);
  function go(n){i=(n+slides.length)%slides.length;track.style.transform='translateX('+(-i*100)+'%)';dots.forEach(function(d,k){d.setAttribute('aria-selected',k===i?'true':'false');});}
  function next(){go(i+1);}function start(){if(reduce||paused)return;timer=setInterval(next,6000);}function stop(){if(timer){clearInterval(timer);timer=null;}}function restart(){stop();start();}
  ['mouseenter','focusin'].forEach(function(e){ads.addEventListener(e,function(){paused=true;stop();});});
  ['mouseleave','focusout'].forEach(function(e){ads.addEventListener(e,function(){paused=false;start();});});
  document.addEventListener('visibilitychange',function(){document.hidden?stop():start();});
  go(0);start();
})();
</script>
            </article>
        </section>
    </div>

    <section class="benin-page-blocks" aria-label="Arrivée et autres portes d'entrée">
        <article class="benin-page-block">
            <span class="benin-page-block__num">01</span>
            <h2 class="benin-page-block__title">À l'arrivée à Cadjèhoun</h2>
            <p>À l'aérogare, on présente le <strong>passeport</strong>, l'<strong>e-visa</strong> imprimé, le <strong>certificat de vaccination contre la fièvre jaune</strong> et le billet de retour. Le détail des formalités figure sur la <a href="/sejourner/toutes-les-infos-pratiques/formalites-et-visa">page qui leur est consacrée</a>.</p>
            <p>L'aéroport est situé dans le quartier de <strong>Cadjèhoun</strong>, à environ <strong>4 km du centre de Cotonou</strong> — 15 à 30 minutes selon le trafic. Prévoyez un accueil : taxi officiel, VTC (Yango, Gozem), transfert privé (notre partenaire Dahomey Discovery) ou navette de votre hôtel.</p>
        </article>

    </section>

    <section class="benin-gateway" aria-label="Autres portes d'entrée au Bénin">
        <div class="benin-gateway__head">
            <p class="benin-gateway__eyebrow">Alternatives à l'aérien</p>
            <h2 class="benin-gateway__title">Les autres portes d'entrée</h2>
        </div>
        <div class="benin-gateway__grid">

            <article class="benin-gateway__card">
                <div class="benin-gateway__media">
                    <img src="/assets/img/gateway/route-benin.jpg" alt="Route nationale inter-État au Bénin" loading="lazy" decoding="async">
                    <span class="benin-gateway__badge">Frontières terrestres</span>
                </div>
                <div class="benin-gateway__body">
                    <span class="benin-gateway__num">02</span>
                    <h3>Par la route</h3>
                    <p>Quatre frontières terrestres ouvertes, deux vraiment praticables pour les voyageurs — le Togo à l'ouest, le Nigeria à l'est.</p>
                    <ul class="benin-gateway__list">
                        <li><strong>Hillacondji</strong> (Togo, route côtière depuis Lomé) — la plus simple, route bonne, transporteurs réguliers</li>
                        <li><strong>Kraké</strong> (Nigeria, vers Lagos) — très fréquentée, attente parfois longue</li>
                        <li><strong>Malanville</strong> (Niger) et postes Burkina — <em>zones actuellement déconseillées</em></li>
                    </ul>
                    <div class="benin-gateway__ctas">
                        <a class="benin-gateway__cta benin-gateway__cta--primary" href="/sejourner/toutes-les-infos-pratiques/securite">
                            Consulter la page Sécurité <span aria-hidden="true">→</span>
                        </a>
                        <a class="benin-gateway__cta benin-gateway__cta--ghost" href="/sejourner/toutes-les-infos-pratiques/se-deplacer">
                            Se déplacer au Bénin
                        </a>
                    </div>
                </div>
            </article>

            <article class="benin-gateway__card">
                <div class="benin-gateway__media">
                    <img src="/assets/img/gateway/port-cotonou.jpg" alt="Navires au Port Autonome de Cotonou" loading="lazy" decoding="async">
                    <span class="benin-gateway__badge">Port de commerce</span>
                </div>
                <div class="benin-gateway__body">
                    <span class="benin-gateway__num">03</span>
                    <h3>Par la mer</h3>
                    <p>Le <strong>Port Autonome de Cotonou</strong> est un port de commerce, l'un des plus actifs du golfe de Guinée. Ce n'est pas une porte d'entrée touristique régulière, mais quelques croisières font escale.</p>
                    <ul class="benin-gateway__list">
                        <li><strong>Trafic marchandises</strong> — hub logistique de l'Afrique de l'Ouest</li>
                        <li><strong>Escales de croisières</strong> — ponctuelles, pas de ligne régulière</li>
                        <li><strong>Sortie du port</strong> — passage par la douane, transfert VTC vers le centre-ville</li>
                    </ul>
                    <div class="benin-gateway__ctas">
                        <a class="benin-gateway__cta benin-gateway__cta--primary" href="https://pac.bj" target="_blank" rel="noopener noreferrer">
                            Port Autonome de Cotonou <span aria-hidden="true">↗</span>
                        </a>
                        <a class="benin-gateway__cta benin-gateway__cta--ghost" href="/sejourner/toutes-les-infos-pratiques/formalites-et-visa">
                            Formalités à l'arrivée
                        </a>
                    </div>
                </div>
            </article>

        </div>
    </section>

    <section class="benin-related-tiles" aria-label="Plus d'infos pratiques">
        <div class="benin-related-tiles__head">
            <p class="benin-related-tiles__eyebrow">Compléter votre préparation</p>
            <h2 class="benin-related-tiles__title">Plus d'infos pratiques</h2>
            <p class="benin-related-tiles__lead">Tout ce qu'il faut savoir avant de faire vos valises : formalités, santé, argent, sécurité et logistique sur place — six pages pour arriver serein au Bénin.</p>
        </div>
        <div class="benin-related-tiles__grid">
            <a class="benin-related-tiles__card" href="/sejourner/toutes-les-infos-pratiques/formalites-et-visa" style="--i: 0">
                <div class="benin-related-tiles__media">
                    <img src="/assets/img/aeroport-640x480.webp" alt="">
                    <span class="benin-related-tiles__scrim" aria-hidden="true"></span>
                </div>
                <div class="benin-related-tiles__body">
                    <span class="benin-related-tiles__eyebrow-mini">Étape 01</span>
                    <h3>Formalités &amp; visa</h3>
                    <p>Passeport, e-visa, certificat de fièvre jaune : le check-list complet des documents à préparer.</p>
                    <span class="benin-related-tiles__arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </div>
            </a>
            <a class="benin-related-tiles__card" href="/sejourner/toutes-les-infos-pratiques/sante-et-vaccins" style="--i: 1">
                <div class="benin-related-tiles__media">
                    <img src="/assets/img/marche-640x480.webp" alt="">
                    <span class="benin-related-tiles__scrim" aria-hidden="true"></span>
                </div>
                <div class="benin-related-tiles__body">
                    <span class="benin-related-tiles__eyebrow-mini">Étape 02</span>
                    <h3>Santé &amp; vaccins</h3>
                    <p>Vaccins obligatoires et recommandés, prévention du paludisme, trousse à médicaments à emporter.</p>
                    <span class="benin-related-tiles__arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </div>
            </a>
            <a class="benin-related-tiles__card" href="/sejourner/toutes-les-infos-pratiques/avant-de-partir" style="--i: 2">
                <div class="benin-related-tiles__media">
                    <img src="/assets/img/paysage-640x480.webp" alt="">
                    <span class="benin-related-tiles__scrim" aria-hidden="true"></span>
                </div>
                <div class="benin-related-tiles__body">
                    <span class="benin-related-tiles__eyebrow-mini">Étape 03</span>
                    <h3>Avant de partir</h3>
                    <p>Meilleure saison, valise, adaptateurs, applications, langues : les basiques à préparer une semaine avant.</p>
                    <span class="benin-related-tiles__arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </div>
            </a>
            <a class="benin-related-tiles__card" href="/sejourner/toutes-les-infos-pratiques/se-deplacer" style="--i: 3">
                <div class="benin-related-tiles__media">
                    <img src="/assets/img/zemidjan-640x480.webp" alt="">
                    <span class="benin-related-tiles__scrim" aria-hidden="true"></span>
                </div>
                <div class="benin-related-tiles__body">
                    <span class="benin-related-tiles__eyebrow-mini">Étape 04</span>
                    <h3>Se déplacer</h3>
                    <p>VTC, taxis, location de voiture, moto-taxi : comment bouger dans Cotonou et rejoindre le reste du pays.</p>
                    <span class="benin-related-tiles__arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </div>
            </a>
            <a class="benin-related-tiles__card" href="/sejourner/toutes-les-infos-pratiques/securite" style="--i: 4">
                <div class="benin-related-tiles__media">
                    <img src="/assets/img/gateway/securite-benin.jpg" alt="">
                    <span class="benin-related-tiles__scrim" aria-hidden="true"></span>
                </div>
                <div class="benin-related-tiles__body">
                    <span class="benin-related-tiles__eyebrow-mini">Étape 05</span>
                    <h3>Sécurité</h3>
                    <p>Zones sûres, zones déconseillées, comportement en ville et en brousse : les vraies consignes du terrain.</p>
                    <span class="benin-related-tiles__arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </div>
            </a>
            <a class="benin-related-tiles__card" href="/sejourner/toutes-les-infos-pratiques/nous-contacter" style="--i: 5">
                <div class="benin-related-tiles__media">
                    <img src="/assets/img/peuple-640x480.webp" alt="">
                    <span class="benin-related-tiles__scrim" aria-hidden="true"></span>
                </div>
                <div class="benin-related-tiles__body">
                    <span class="benin-related-tiles__eyebrow-mini">Étape 06</span>
                    <h3>Nous contacter</h3>
                    <p>Une question qui n'a pas trouvé sa réponse ? L'équipe Bonne Arrivée répond en 24 h ouvrées.</p>
                    <span class="benin-related-tiles__arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </div>
            </a>
        </div>
    </section>
</div>
@endverbatim

<x-aggregator.ecosysteme-block />
@verbatim<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&display=swap"><link rel="stylesheet" href="/assets/ba-org.css?v=20261119e"><script src="/assets/ba-org.js?v=20261119e" defer></script>@endverbatim
@endsection
