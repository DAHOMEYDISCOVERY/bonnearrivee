{{-- Rubrique « Le Bénin en questions » : sommaire des articles de conseil, classés par thème.
     Données : resources/data/conseils.php. Styles : public/assets/ba-conseils.css. --}}
@extends('layouts.app')

@php
    $cv = \App\Support\Conseils::donnees();
    // Seuls les articles déjà publiés apparaissent (publication programmée : clé « date »).
    $cv['articles'] = \App\Support\Conseils::publies();
    $css = public_path('assets/ba-conseils.css');
    $parTheme = [];
    foreach ($cv['articles'] as $s => $a) {
        $parTheme[$a['theme']][$s] = $a;
    }
    // À la une : la nouveauté la plus récente, sinon l'article d'ouverture de la rubrique.
    $une = array_key_first(\App\Support\Conseils::nouveautes()) ?? 'le-benin-est-il-sur';
    $u = $cv['articles'][$une];
    $ld = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Le Bénin en questions',
        'url' => url('/conseils-voyage'),
        'hasPart' => array_values(array_map(fn ($s) => ['@type' => 'Article', 'headline' => $cv['articles'][$s]['seo'], 'url' => url('/conseils-voyage/'.$s)], array_keys($cv['articles']))),
    ];
@endphp

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page has-hero ba-guide ba-cv')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('headImageOg')<meta property="og:image" content="/assets/img/cv-rubrique-1920x960.webp"/>@endsection
@section('headImageTwitter')<meta property="twitter:image" content="/assets/img/cv-rubrique-1920x960.webp"/>@endsection

@section('content')
<link rel="stylesheet" href="/assets/ba-conseils.css?v={{ @filemtime($css) }}">
<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<div class="content-wrapper">
    <div class="woody-component woody-component-hero has-title has-pretitle tpl_02 isRel bgimg-op100 bg-black has-bgimg">
        <div class="hero-bg backgroundMedia img">
            <x-media.figure src="/assets/img/cv-rubrique-1920x960.webp" alt="" loading="eager" caption="" :nosnippet="true" />
        </div>
        <div class="fullcenterbox fcbCol grid-container padd-top-md padd-bottom-md">
            <div class="hero-titles flex-container flex-dir-column align-center align-middle text-center"><div class="hero-texts has-pretitle has-title"><span class="hero-pretitle block-span">Conseils de voyage</span><h1 class="hero-title">Le Bénin en questions</h1>
</div></div>
        </div>
    </div>
    <header class="page-teaser" id="the-page-teaser">
        <div class="woody-component woody-component-teaser trip-info-banner tpl_02 padd-bottom-md content-center">
            <div class="woody-component-breadcrumb breadcrumb-wrapper padd-all-sm"><ol class="flex-container align-middle wrap grid-container">
<li><a href="/"><span>Accueil</span></a></li><span class="wicon wicon-034-fleche-suivant"></span>
<li><span>Le Bénin en questions</span></li>
            </ol></div>
        </div>
    </header>

<div class="cv cv--hub">
    <section class="cv-in cv-hub-tete">
        <p class="cv-chapo">Est-ce sûr, combien ça coûte, quand partir, faut-il un guide, où se baigner, que rapporter&nbsp;? Voici {{ count($cv['articles']) }} réponses franches aux questions que se posent les voyageurs avant de venir au Bénin, écrites depuis Cotonou par des professionnels qui accueillent des visiteurs toute l’année. Les prix sont donnés en francs CFA et en euros.</p>
        <nav class="cv-themes" aria-label="Thèmes">
            @foreach($cv['themes'] as $k => $t)
                @if(! empty($parTheme[$k]))
                    <a href="#{{ $k }}"><span>{{ $t['libelle'] }}</span><em>{{ count($parTheme[$k]) }}</em></a>
                @endif
            @endforeach
        </nav>
    </section>

    <section class="cv-in cv-une" aria-label="À la une">
        <a href="/conseils-voyage/{{ $une }}">
            <img src="/assets/img/{{ $u['image'] }}-1920x960.webp" alt="" width="1920" height="960" loading="lazy" decoding="async">
            <span class="cv-une__txt">
                <span class="cv-carte__theme">À la une · {{ $cv['themes'][$u['theme']]['libelle'] }}</span>
                <strong>{{ $u['titre'] }}</strong>
                <span class="cv-une__desc">{{ $u['description'] }}</span>
                <span class="cv-une__lire">Lire l’article · {{ $u['minutes'] }}&nbsp;min <span aria-hidden="true">→</span></span>
            </span>
        </a>
    </section>

    @foreach($cv['themes'] as $k => $t)
        @if(! empty($parTheme[$k]))
        <section class="cv-in cv-bloc" id="{{ $k }}" aria-labelledby="t-{{ $k }}">
            <h2 id="t-{{ $k }}"><span>{{ count($parTheme[$k]) }}&nbsp;{{ count($parTheme[$k]) > 1 ? 'questions' : 'question' }}</span>{{ $t['libelle'] }}</h2>
            <ul class="cv-cartes">
                @foreach($parTheme[$k] as $s => $m)
                    <li>
                        <a href="/conseils-voyage/{{ $s }}">
                            <img src="/assets/img/{{ $m['image'] }}-640x480.webp" alt="" width="640" height="480" loading="lazy" decoding="async">
                            <strong>{{ $m['titre'] }}</strong>
                            <span class="cv-carte__min">{{ $m['minutes'] }}&nbsp;min de lecture</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
        @endif
    @endforeach

    <section class="cv-conseil" aria-label="Contacter un conseiller">
        <div class="cv-in cv-conseil__in">
            <p class="cv-conseil__t">Votre question n’est pas dans la liste&nbsp;? Un conseiller Bonne Arrivée vous répond gratuitement.</p>
            <div class="cv-conseil__actions">
                <a class="cv-btn cv-btn--plein" href="tel:+2290167110110">Appeler le +229&nbsp;01&nbsp;67&nbsp;11&nbsp;01&nbsp;10</a>
                <a class="cv-btn" href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Écrire à la rédaction</a>
            </div>
        </div>
    </section>
</div>
</div>
@endsection
