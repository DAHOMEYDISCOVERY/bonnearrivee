{{-- À propos — présentation du portail Bonne Arrivée et de ses partenaires.
     Refonte novembre 2026 (préfixe apo) : héros photo, mission en trois volets illustrés,
     écosystème en cartes de marque, coordonnées en carte de visite. Textes d'origine conservés.
     Décembre 2026 : héros Grande Mosquée de Porto-Novo (Wikimedia Commons, CC BY-SA 4.0), texte en bas
     du héros avec ancres, bandeau « En bref », rubriques du portail et appel « Faire connaître votre activité ». --}}
@extends('layouts.app')

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page benin-hotels-page')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection

@section('headGlobals')@verbatim<script>window.globals={"ancestors":{"chapter1":"À propos","chapter2":null,"chapter3":null},"context":"website","current_lang":"fr","current_locale":"fr","current_locale_region":"fr_FR","env":"prod","languages":["fr","nl"],"page_type":"basic_page","post_id":9002,"post_title":"À propos","post_type":"page","site_key":"benin","tags":{"places":[],"seasons":[],"themes":[],"targets":[]},"woody_options_pages":{"search_url":2043,"weather_url":0},"woody_timezone":"Europe/Paris","search":{"api":{"uri":"","args":{"size":15,"threshold":0.5}}},"sheet_bordereaux_with_dates":[],"short_date_bordereaux":["FMA","ASC"],"tmaps":{"url_api":"","url_api_lazy":""},"hawwwai":{"sheet_options":{"nearby_distance_max":5000}}}</script>@endverbatim@endsection
@section('headSchema')@verbatim<script type="application/ld+json">{"@context":"https://schema.org","@type":"AboutPage","url":"https://www.bonnearrivee.bj/a-propos","name":"À propos — Bonne Arrivée","description":"Bonne Arrivée, Portail du Tourisme et de l’Attractivité au Bénin : découvrir le pays, préparer son voyage et rencontrer les partenaires de son écosystème."}</script>@endverbatim@endsection

@section('headImageOg')@verbatim<meta property="og:image" content="/assets/img/apropos-porto-novo-1920x960.webp"/>@endverbatim@endsection

@section('content')
@verbatim
<style>.content-wrapper>.emerv-hero.apo-hero{background:#1b211e}.apo-hero .emerv-hero__overlay{background:rgba(8,22,16,.22)!important;padding:0!important}.apo-hero .emerv-hero__center{flex:1 1 auto;display:flex;flex-direction:column;justify-content:flex-end;align-items:stretch;text-align:left;width:100%;max-width:1180px;margin:0 auto;padding:0 clamp(1.25rem,4vw,2.5rem) clamp(2rem,5vh,3.5rem)}.apo-hero__bloc{max-width:780px;padding:clamp(1.4rem,3vw,2.2rem) clamp(1.4rem,3vw,2.4rem);border-radius:26px;background:rgba(11,32,24,.74);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);box-shadow:inset 0 0 0 1px rgba(255,255,255,.14),0 30px 60px -30px rgba(0,0,0,.6)}.apo-hero .emerv-hero__eyebrow{margin:0 0 .7rem;text-shadow:none}.apo-hero .emerv-hero__title{max-width:none;margin:0 0 .9rem;font-size:clamp(2.1rem,4.4vw,3.5rem);text-shadow:none}.apo-hero .emerv-hero__title span{white-space:nowrap}.apo-hero .emerv-hero__lead{max-width:none;text-shadow:none}.apo-hero .emerv-hero__lead p{margin:0;font-size:clamp(1rem,1.35vw,1.14rem);line-height:1.65;color:rgba(255,255,255,.9)}.apo-ancres{display:flex;flex-wrap:wrap;gap:.5rem;margin-top:1.3rem}.apo-ancres a{display:inline-flex;align-items:center;gap:.45rem;padding:.5rem .95rem;border-radius:99px;background:rgba(255,255,255,.12);box-shadow:inset 0 0 0 1px rgba(255,255,255,.28);color:#fff!important;font-size:.86rem;font-weight:600;text-decoration:none!important;transition:background .25s,color .25s}.apo-ancres a:hover,.apo-ancres a:focus-visible{background:#fcd116;color:#0b3d2c!important;box-shadow:none}.apo-lieu{position:absolute;right:clamp(1.25rem,4vw,2.5rem);top:calc(var(--ba-header-h,84px) + 1.5rem);z-index:3;display:inline-flex;align-items:center;gap:.5rem;padding:.45rem .85rem;border-radius:99px;background:rgba(255,255,255,.92);color:#0b3d2c;font-size:.8rem;font-weight:600}.apo-lieu svg{width:14px;height:14px;fill:#e8112d}.apo{--vert:#00844d;--vert2:#0b3d2c;--or:#fcd116;--rouge:#e8112d;--ink:#17241d;--soft:#4d5a53;--sable:#f6f2e9;background:#fff;color:var(--ink)}.apo-in{max-width:1180px;margin:0 auto;padding:0 clamp(1.25rem,4vw,2.5rem)}.apo h2{margin:0 0 1rem;font-size:clamp(1.9rem,3.6vw,2.8rem);line-height:1.08;letter-spacing:-.015em;color:var(--vert2)}.apo p{font-size:1.05rem;line-height:1.8;color:var(--soft)}.apo-k{display:block;margin-bottom:.8rem;font-size:.74rem;font-weight:700;letter-spacing:.24em;text-transform:uppercase;color:var(--vert)}.apo-sec{padding:clamp(3.5rem,8vw,6rem) 0}.apo-split{display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(2rem,5vw,4.5rem);align-items:center}.apo-photo{position:relative;border-radius:28px;overflow:hidden;aspect-ratio:4/5;box-shadow:0 30px 60px -36px rgba(11,61,44,.55)}.apo-photo img{width:100%;height:100%;object-fit:cover}.apo-photo figcaption{position:absolute;left:1rem;bottom:1rem;padding:.4rem .75rem;border-radius:99px;background:rgba(255,255,255,.92);font-size:.8rem;font-weight:600;color:var(--vert2)}.apo-mission{background:var(--sable)}.apo-head{max-width:720px;margin-bottom:clamp(2rem,4vw,3rem)}.apo-trio{display:grid;grid-template-columns:repeat(3,1fr);gap:1.2rem;margin:0;padding:0;list-style:none}.apo-trio li{margin:0;border-radius:24px;overflow:hidden;background:#fff;box-shadow:0 1px 0 rgba(16,40,28,.05),0 22px 44px -30px rgba(16,40,28,.45)}.apo-trio img{width:100%;aspect-ratio:4/3;object-fit:cover}.apo-trio div{padding:1.3rem 1.4rem 1.5rem;font-size:1rem;line-height:1.7;color:var(--soft);text-align:justify;hyphens:auto}.apo-trio strong{display:block;margin-bottom:.35rem;font-size:1.35rem;color:var(--vert2);text-align:left}.apo-trio strong::after{content:none}.apo-pas{display:grid;grid-template-columns:auto 1fr;gap:1.2rem;align-items:center;margin-top:clamp(1.8rem,4vw,2.6rem);padding:1.4rem 1.6rem;border-radius:22px;background:var(--vert2);color:#fff}.apo-pas b{display:grid;place-items:center;width:3rem;height:3rem;border-radius:50%;background:var(--or);color:var(--vert2);font-size:1.4rem}.apo-pas p{margin:0;color:rgba(255,255,255,.88)}.apo-pas p strong{color:#fff}.apo-eco-g{display:grid;grid-template-columns:repeat(3,1fr);gap:1.2rem;margin:0 0 1.4rem;padding:0;list-style:none}.apo-eco-g li{margin:0}.apo-eco-g a{display:flex;flex-direction:column;height:100%;padding:1.6rem;border-radius:24px;background:#fff;color:var(--ink)!important;text-decoration:none!important;box-shadow:inset 0 0 0 1px rgba(16,40,28,.08),0 22px 44px -32px rgba(16,40,28,.5);transition:transform .3s,box-shadow .3s}.apo-eco-g a:hover{transform:translateY(-4px);box-shadow:inset 0 0 0 1px var(--c),0 28px 50px -30px rgba(16,40,28,.55)}.apo-eco-g .apo-logo{display:grid;place-items:center;width:4.25rem;height:4.25rem;margin-bottom:1.2rem;border-radius:18px;background:#fff;box-shadow:inset 0 0 0 1px rgba(16,40,28,.1)}.apo-eco-g .apo-logo img{width:78%;height:78%;object-fit:contain}.apo-eco-g strong{display:flex;align-items:center;gap:.5rem;font-size:1.25rem;color:var(--vert2)}.apo-eco-g strong i{width:.6rem;height:.6rem;border-radius:50%;background:var(--c)}.apo-eco-g span.apo-d{margin-top:.6rem;font-size:.97rem;line-height:1.65;color:var(--soft)}.apo-eco-g span.apo-go{margin-top:auto;padding-top:1.2rem;font-size:.9rem;font-weight:700;color:var(--vert)}.apo-visite{position:relative;isolation:isolate;padding:clamp(4rem,9vw,7rem) 0;color:#fff}.apo-visite::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(11,61,44,.95) 0%,rgba(11,61,44,.8) 45%,rgba(11,61,44,.25) 100%),url(/assets/img/zemidjan-1200x600.webp) center/cover}.apo-visite h2{color:#fff}.apo-carte{max-width:520px;padding:clamp(1.6rem,3vw,2.2rem);border-radius:26px;background:rgba(255,255,255,.1);backdrop-filter:blur(6px);box-shadow:inset 0 0 0 1px rgba(255,255,255,.22)}.apo-carte p{margin:0;font-size:1.08rem;line-height:2;color:#fff}.apo-carte a{color:var(--or)!important;font-weight:600}@media (max-width:1000px){.apo-split{grid-template-columns:1fr}.apo-trio,.apo-eco-g{grid-template-columns:1fr}.apo-photo{aspect-ratio:16/11}}.apo-trio div{text-align:left!important;hyphens:manual!important}.apo [id]{scroll-margin-top:calc(var(--ba-header-h,84px) + 1rem)}.apo-bref{background:var(--vert2);color:#fff}.apo-bref ul{display:grid;grid-template-columns:repeat(4,1fr);margin:0;padding:0;list-style:none}.apo-bref li{margin:0;padding:clamp(1.4rem,3vw,2rem) clamp(1rem,2vw,1.6rem);display:flex;gap:.9rem;align-items:flex-start}.apo-bref li+li{box-shadow:inset 1px 0 0 rgba(255,255,255,.14)}.apo-bref .ic{flex:none;display:grid;place-items:center;width:2.6rem;height:2.6rem;border-radius:50%;background:#fcd116;color:var(--vert2)}.apo-bref .ic svg{width:1.2rem;height:1.2rem;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}.apo-bref strong{display:block;font-size:1.05rem;color:#fff;line-height:1.3}.apo-bref span.t{display:block;margin-top:.25rem;font-size:.9rem;line-height:1.5;color:rgba(255,255,255,.75)}.apo-rub{display:grid;grid-template-columns:repeat(3,1fr);gap:1.2rem;margin:0;padding:0;list-style:none}.apo-rub li{margin:0}.apo-rub a{position:relative;display:block;aspect-ratio:4/5;border-radius:24px;overflow:hidden;color:#fff!important;text-decoration:none!important;isolation:isolate;background:#1b211e}.apo-rub img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-2;transition:transform .6s}.apo-rub a::before{content:"";position:absolute;inset:0;z-index:-1;background:rgba(8,22,16,.38);transition:background .3s}.apo-rub a:hover img{transform:scale(1.05)}.apo-rub a:hover::before{background:rgba(8,22,16,.5)}.apo-rub .bloc{position:absolute;left:1rem;right:1rem;bottom:1rem;padding:1rem 1.1rem;border-radius:18px;background:rgba(11,32,24,.78);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px)}.apo-rub strong{display:flex;justify-content:space-between;align-items:center;gap:.6rem;font-size:1.2rem;color:#fff}.apo-rub strong::after{content:"→";flex:none;display:grid;place-items:center;width:2rem;height:2rem;border-radius:50%;background:#fcd116;color:#0b3d2c;font-size:1rem;transition:transform .3s}.apo-rub a:hover strong::after{transform:translateX(3px)}.apo-rub span{display:block;margin-top:.3rem;font-size:.9rem;line-height:1.5;color:rgba(255,255,255,.82)}.apo-pro{background:var(--sable)}.apo-pro .apo-in{display:grid;grid-template-columns:1.2fr .8fr;gap:clamp(1.5rem,4vw,3rem);align-items:center}.apo-btns{display:flex;flex-wrap:wrap;gap:.7rem}.apo-btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:.9rem 1.4rem;border-radius:99px;font-weight:700;font-size:.95rem;text-decoration:none!important;transition:transform .25s,background .25s}.apo-btn:hover{transform:translateY(-2px)}.apo-btn--plein{background:var(--vert2);color:#fff!important}.apo-btn--plein:hover{background:var(--vert)}.apo-btn--or{background:#fcd116;color:var(--vert2)!important}.apo-btn--ligne{box-shadow:inset 0 0 0 2px var(--vert2);color:var(--vert2)!important}.apo-visite .apo-btns{margin-top:1.4rem}.apo-visite .apo-btn--ligne{box-shadow:inset 0 0 0 2px rgba(255,255,255,.7);color:#fff!important}@media (max-width:1000px){.apo-bref ul{grid-template-columns:1fr 1fr}.apo-bref li:nth-child(3){box-shadow:none}.apo-bref li:nth-child(n+3){box-shadow:inset 0 1px 0 rgba(255,255,255,.14)}.apo-bref li:nth-child(4){box-shadow:inset 0 1px 0 rgba(255,255,255,.14),inset 1px 0 0 rgba(255,255,255,.14)}.apo-rub{grid-template-columns:1fr 1fr}.apo-pro .apo-in{grid-template-columns:1fr}}@media (max-width:767.98px){.apo-hero .emerv-hero__center{padding:0 1rem 1.2rem}.apo-hero__bloc{padding:1.3rem 1.2rem;border-radius:22px}html:not(#ba) body:not(#ba) main .emerv-hero.apo-hero .emerv-hero__title{font-size:clamp(1.55rem,7.2vw,2.2rem)!important;line-height:1.12!important}.apo-hero .emerv-hero__lead p{font-size:.98rem}.apo-ancres{gap:.4rem;margin-top:1rem}.apo-ancres a{padding:.42rem .8rem;font-size:.8rem}.apo-lieu{top:calc(var(--ba-header-h,84px) + .6rem);right:1rem;font-size:.74rem}html:not(#ba) body:not(#ba) main .emerv-hero.apo-hero .emerv-hero__overlay{justify-content:flex-end!important;align-items:stretch!important;padding:calc(var(--ba-header-h,84px) + 3rem) 0 calc(5rem + env(safe-area-inset-bottom,0px))!important}html:not(#ba) body:not(#ba) main .emerv-hero.apo-hero .emerv-hero__center{justify-content:flex-end!important;align-items:stretch!important;text-align:left!important;padding:0 1rem!important}.apo-rub a{aspect-ratio:4/3}.apo-rub{grid-template-columns:1fr}}@media (max-width:560px){.apo-bref ul{grid-template-columns:1fr}.apo-bref li,.apo-bref li:nth-child(n){box-shadow:none}.apo-bref li+li{box-shadow:inset 0 1px 0 rgba(255,255,255,.14)!important}}@media (prefers-reduced-motion:reduce){.apo-rub img,.apo-btn,.apo-rub strong::after{transition:none}}</style>

<div class="content-wrapper no-terms">

    <div class="emerv-hero apo-hero">
        <picture style="display:contents"><source media="(max-width: 767.98px)" srcset="/assets/img/apropos-porto-novo-1200x1200.webp"><img class="emerv-hero__img" src="/assets/img/apropos-porto-novo-1920x960.webp" srcset="/assets/img/apropos-porto-novo-640x320.webp 640w, /assets/img/apropos-porto-novo-1200x600.webp 1200w, /assets/img/apropos-porto-novo-1920x960.webp 1920w" sizes="100vw" alt="La Grande Mosquée de Porto-Novo, joyau de l'architecture afro-brésilienne, et la nouvelle mosquée en arrière-plan" width="1920" height="960" fetchpriority="high" data-ba-hero data-ba-hero-mobile="/assets/img/apropos-porto-novo-1200x1200.webp"></picture>
        <div class="emerv-hero__overlay">
            <nav class="emerv-hero__breadcrumb" aria-label="Fil d'ariane">
                <ol>
                    <li><a href="/">Accueil</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page">À propos</li>
                </ol>
            </nav>
            <div class="emerv-hero__center">
                <div class="apo-hero__bloc">
                    <p class="emerv-hero__eyebrow">Portail du Tourisme et de l'Attractivité</p>
                    <h1 class="emerv-hero__title page-main-title">Qui <span>sommes-nous ?</span></h1>
                    <div class="emerv-hero__lead page-main-description">
                        <p><strong>Bonne Arrivée</strong> est le Portail du Tourisme et de l'Attractivité au Bénin. Il fait connaître le pays, ses destinations, sa culture et ses infos pratiques, et oriente les visiteurs vers les professionnels de son écosystème.</p>
                    </div>
                    <nav class="apo-ancres" aria-label="Sur cette page">
                        <a href="#apo-histoire">Notre histoire</a>
                        <a href="#apo-mission">Notre mission</a>
                        <a href="#apo-ecosysteme">L'écosystème</a>
                        <a href="#apo-rencontrer">Nous rencontrer</a>
                    </nav>
                </div>
            </div>
        </div>
        <span class="apo-lieu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>Grande Mosquée de Porto-Novo</span>
    </div>

    <div class="apo">
        <section class="apo-bref" aria-label="En bref">
            <ul class="apo-in">
                <li><span class="ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s-7-7.6-7-12a7 7 0 0 1 14 0c0 4.4-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></svg></span><div><strong>Basé à Cotonou</strong><span class="t">Une rédaction béninoise, au cœur du pays.</span></div></li>
                <li><span class="ic" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg></span><div><strong>5 langues</strong><span class="t">Français, English, Español, Português, <span lang="zh" style="white-space:nowrap">中文</span>.</span></div></li>
                <li><span class="ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span><div><strong>Infos vérifiées</strong><span class="t">Des contenus recoupés sur le terrain.</span></div></li>
                <li><span class="ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 11V7a5 5 0 0 1 10 0v4"/><rect x="4" y="11" width="16" height="10" rx="2"/></svg></span><div><strong>Réservation directe</strong><span class="t">Auprès des professionnels partenaires.</span></div></li>
            </ul>
        </section>
        <section class="apo-sec" id="apo-histoire">
            <div class="apo-in apo-split">
                <div>
                    <span class="apo-k">Notre histoire</span>
                    <h2>Un portail né du terroir</h2>
                    <p>Bonne Arrivée est porté par <strong>Mme Zoulfati HASSAN DERBY</strong>, avec une conviction simple : le Bénin mérite d'être raconté par les Béninois eux-mêmes. Depuis Cotonou, la rédaction du portail fait découvrir un Bénin qui va au-delà de la carte postale — vodun vécu, palais royaux d'Abomey, village lacustre de Ganvié, parc de la Pendjari, plages de Grand-Popo — avec des informations vérifiées sur le terrain.</p>
                </div>
                <figure class="apo-photo"><img src="/assets/img/artisanat-640x854.webp" alt="Une vannière au travail, artisanat béninois" loading="lazy" decoding="async" width="640" height="854"><figcaption>Le Bénin raconté de l'intérieur</figcaption></figure>
            </div>
        </section>

        <section class="apo-sec apo-mission" id="apo-mission">
            <div class="apo-in">
                <div class="apo-head"><span class="apo-k">Notre mission</span><h2>Ce que fait le portail</h2></div>
                <ul class="apo-trio">
                    <li><img src="/assets/img/ganvie-640x480.webp" alt="Ganvié, la cité lacustre" loading="lazy" decoding="async"><div><strong>Informer</strong> — destinations, patrimoine, traditions, nature, agenda des fêtes et infos pratiques (visa, santé, argent, sécurité).</div></li>
                    <li><img src="/assets/img/hotel-640x480.webp" alt="Une chambre d'hôtel au Bénin" loading="lazy" decoding="async"><div><strong>Orienter</strong> — vers les professionnels de l'écosystème : agences réceptives, hébergeurs, restaurateurs, transporteurs, guides.</div></li>
                    <li><img src="/assets/img/wikimedia/lever-de-soleil-sur-l-esplanade-de-l-amazone-a-cotonou.webp" alt="Lever de soleil sur l'esplanade de l'Amazone, à Cotonou" loading="lazy" decoding="async"><div><strong>Valoriser</strong> — l'attractivité du Bénin auprès des visiteurs, des médias et des investisseurs.</div></li>
                </ul>
                <div class="apo-pas"><b aria-hidden="true">→</b><p><strong>Le portail vous inspire, nos partenaires vous accueillent.</strong> Circuits, hébergements, transports, assurances : pour passer de l'envie au voyage, vous réservez directement auprès des professionnels de l'écosystème, qui vous accompagnent de bout en bout.</p></div>
            </div>
        </section>

        <section class="apo-sec" id="apo-portail">
            <div class="apo-in">
                <div class="apo-head"><span class="apo-k">Le portail</span><h2>Tout le Bénin, rubrique par rubrique</h2></div>
                <ul class="apo-rub">
                    <li><a href="/explorez"><img src="/assets/img/envies-cinq-benin-640x480.webp" alt="Les cinq Bénin, du littoral à l'Atacora" loading="lazy" decoding="async"><span class="bloc"><strong>Découvrez</strong><span>Destinations, paysages et grands sites du pays.</span></span></a></li>
                    <li><a href="/activites"><img src="/assets/img/abomey-palais-640x480.webp" alt="Les palais royaux d'Abomey" loading="lazy" decoding="async"><span class="bloc"><strong>Vivez</strong><span>Histoire, safaris, randonnées et séjours sur le lac.</span></span></a></li>
                    <li><a href="/sejourner"><img src="/assets/img/dantokpa-640x480.webp" alt="Le marché Dantokpa à Cotonou" loading="lazy" decoding="async"><span class="bloc"><strong>Organisez</strong><span>Hébergements, restaurants, sorties et déplacements.</span></span></a></li>
                    <li><a href="/benin-en-fete"><img src="/assets/img/fete-vodun-days-640x480.webp" alt="Les Vodun Days à Ouidah" loading="lazy" decoding="async"><span class="bloc"><strong>Bénin en fête</strong><span>Les grandes fêtes et l'agenda des événements.</span></span></a></li>
                    <li><a href="/sejourner/toutes-les-infos-pratiques"><img src="/assets/img/sante-640x480.webp" alt="Infos pratiques pour voyager au Bénin" loading="lazy" decoding="async"><span class="bloc"><strong>Infos pratiques</strong><span>Visa, santé, argent, sécurité : l'essentiel avant le départ.</span></span></a></li>
                    <li><a href="/ambassades-au-benin"><img src="/assets/img/ambassades/palais-de-la-marina.webp" alt="Le Palais de la Marina à Cotonou" loading="lazy" decoding="async"><span class="bloc"><strong>Ambassades au Bénin</strong><span>Les représentations diplomatiques à Cotonou.</span></span></a></li>
                </ul>
            </div>
        </section>

        <section class="apo-sec" id="apo-ecosysteme">
            <div class="apo-in">
                <div class="apo-head"><span class="apo-k">Nos partenaires</span><h2>L'écosystème</h2><p>Les services pratiques sont assurés par les partenaires de l'écosystème :</p></div>
                <ul class="apo-eco-g">
                    <li><a href="https://dahomeydiscovery.com" target="_blank" rel="noopener noreferrer" style="--c:#00844d"><span class="apo-logo"><img src="/assets/img/partenaires/ba-logo-dahomey-discovery.webp" alt="" loading="lazy"></span><strong><i></i>Dahomey Discovery</strong><span class="apo-d">agence réceptive au Bénin : circuits sur mesure, hébergements, transferts et immersions culturelles.</span><span class="apo-go">dahomeydiscovery.com →</span></a></li>
                    <li><a href="https://www.petit-train-cotonou.com" target="_blank" rel="noopener noreferrer" style="--c:#e8112d"><span class="apo-logo"><img src="/assets/img/partenaires/ba-logo-petit-train-cotonou.webp" alt="" loading="lazy"></span><strong><i></i>Le Petit Train de Cotonou</strong><span class="apo-d">trois circuits commentés (15 min, 30 min, 1 h) pour découvrir la capitale économique du Bénin en famille, en groupe ou en privatisation.</span><span class="apo-go">petit-train-cotonou.com →</span></a></li>
                    <li><a href="https://www.wanilo.studio" target="_blank" rel="noopener noreferrer" style="--c:#fcd116"><span class="apo-logo"><img src="/assets/img/partenaires/ba-logo-wanilo-studio.webp" alt="" loading="lazy"></span><strong><i></i>Wanilo Studio</strong><span class="apo-d">studio audiovisuel béninois basé à Cotonou : production vidéo, podcast, photo, décors professionnels et équipe technique.</span><span class="apo-go">wanilo.studio →</span></a></li>
                </ul>
                <p><strong>Bonne Arrivée</strong> les fait connaître ; chaque réservation se fait directement auprès d'eux.</p>
            </div>
        </section>

        <section class="apo-sec apo-pro" id="apo-professionnels">
            <div class="apo-in">
                <div>
                    <span class="apo-k">Professionnels du tourisme</span>
                    <h2>Faites connaître votre activité</h2>
                    <p>Hébergeurs, restaurateurs, agences, transporteurs, organisateurs d'événements : le portail met en valeur les acteurs qui accueillent les visiteurs au Bénin, à travers l'écosystème et des espaces publicitaires dédiés.</p>
                </div>
                <div class="apo-btns">
                    <a class="apo-btn apo-btn--plein" href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Nous contacter</a>
                    <a class="apo-btn apo-btn--ligne" href="/regie-publicitaire">Régie publicitaire</a>
                </div>
            </div>
        </section>

        <section class="apo-visite" id="apo-rencontrer">
            <div class="apo-in">
                <span class="apo-k" style="color:#fcd116">À Cotonou</span>
                <h2>Nous rencontrer</h2>
                <div class="apo-carte">
                    <p>
                        Rond-point Akpakpa, Ciné Concorde<br>
                        Cotonou — Bénin<br>
                        Tél. : <a href="tel:+2290167110110">+229 01 67 11 01 10</a><br>
                        WhatsApp : <a href="https://wa.me/2290154292929" target="_blank" rel="noopener noreferrer">+229 01 54 29 29 29</a><br>
                        E-mail : <a href="mailto:contact@bonnearrivee.bj">contact@bonnearrivee.bj</a>
                    </p>
                </div>
                <div class="apo-btns">
                    <a class="apo-btn apo-btn--or" href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Écrire à la rédaction</a>
                    <a class="apo-btn apo-btn--ligne" href="https://wa.me/2290154292929" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                </div>
            </div>
        </section>
    </div>

</div>
@endverbatim
{{-- BEGIN ecosysteme --}}
<x-aggregator.ecosysteme-block />
{{-- END ecosysteme --}}
@verbatim
@endverbatim
@endsection
