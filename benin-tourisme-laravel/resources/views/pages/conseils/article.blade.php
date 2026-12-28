{{-- Article de la rubrique « Le Bénin en questions » (données : resources/data/conseils.php).
     Styles : public/assets/ba-conseils.css — encre, papier et une couleur par thème. --}}
@extends('layouts.app')

@php
    $cv = \App\Support\Conseils::donnees();
    $a = $cv['articles'][$article];
    // Article programmé : invisible avant sa date de publication (heure du Bénin).
    if (! \App\Support\Conseils::estPublie($a)) {
        abort(404);
    }
    $auteur = \App\Support\Conseils::auteur($a);
    $theme = $cv['themes'][$a['theme']];
    $img = '/assets/img/'.$a['image'];
    $css = public_path('assets/ba-conseils.css');
    $date = \App\Support\Conseils::date($a);
    $dateLisible = \App\Support\Conseils::dateLisible($date);
    $publies = \App\Support\Conseils::publies();
    $memes = array_filter($publies, fn ($x, $s) => $x['theme'] === $a['theme'] && $s !== $article, ARRAY_FILTER_USE_BOTH);
    if (count($memes) < 3) {
        $memes += array_filter($publies, fn ($x, $s) => $s !== $article && ! isset($memes[$s]), ARRAY_FILTER_USE_BOTH);
    }
    $memes = array_slice($memes, 0, 3, true);
    $ld = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $a['seo'],
        'description' => $a['description'],
        'image' => url($img.'-1920x960.webp'),
        'datePublished' => $date,
        'dateModified' => $date,
        'inLanguage' => app()->getLocale(),
        'author' => $auteur === 'La rédaction' ? ['@type' => 'Organization', 'name' => 'Bonne Arrivée'] : ['@type' => 'Person', 'name' => $auteur],
        'publisher' => ['@type' => 'Organization', 'name' => 'Bonne Arrivée', 'url' => url('/')],
        'mainEntityOfPage' => url()->current(),
        'articleSection' => $theme['libelle'],
    ];
@endphp

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page has-hero ba-guide ba-cv')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('headImageOg')<meta property="og:image" content="{{ $img }}-1920x960.webp"/>@endsection
@section('headImageTwitter')<meta property="twitter:image" content="{{ $img }}-1920x960.webp"/>@endsection

@section('content')
<link rel="stylesheet" href="/assets/ba-conseils.css?v={{ @filemtime($css) }}">
<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<div class="content-wrapper">
    <div class="woody-component woody-component-hero has-title has-pretitle tpl_02 isRel bgimg-op100 bg-black has-bgimg">
        <div class="hero-bg backgroundMedia img">
            <x-media.figure src="{{ $img }}-1920x960.webp" alt="" loading="eager" caption="" :nosnippet="true" />
        </div>
        <div class="fullcenterbox fcbCol grid-container padd-top-md padd-bottom-md">
            <div class="hero-titles flex-container flex-dir-column align-center align-middle text-center"><div class="hero-texts has-pretitle has-title"><span class="hero-pretitle block-span">{{ $theme['libelle'] }}</span><h1 class="hero-title">{{ $a['titre'] }}</h1>
</div></div>
        </div>
    </div>
    <header class="page-teaser" id="the-page-teaser">
        <div class="woody-component woody-component-teaser trip-info-banner tpl_02 padd-bottom-md content-center">
            <div class="woody-component-breadcrumb breadcrumb-wrapper padd-all-sm"><ol class="flex-container align-middle wrap grid-container">
<li><a href="/"><span>Accueil</span></a></li><span class="wicon wicon-034-fleche-suivant"></span>
<li><a href="/conseils-voyage"><span>Le Bénin en questions</span></a></li><span class="wicon wicon-034-fleche-suivant"></span>
<li><span>{{ $a['seo'] }}</span></li>
            </ol></div>
        </div>
    </header>

<article class="cv" style="--ac: {{ $theme['couleur'] }}">
    <div class="cv-in cv-tete">
        <p class="cv-meta"><span class="cv-pastille">{{ $theme['libelle'] }}</span><span>Par {{ $auteur }}</span><span>{{ $dateLisible }}</span><span>{{ $a['minutes'] }}&nbsp;min de lecture</span></p>
        <p class="cv-chapo">{!! $a['chapo'] !!}</p>
    </div>

    <div class="cv-in cv-grille">
        <div class="cv-corps">{!! $a['html'] !!}</div>
        <aside class="cv-cote" aria-label="Pour aller plus loin">
            @if(count($a['sommaire']) > 1)
            <nav class="cv-sommaire" aria-label="Dans cet article">
                <p class="cv-cote__t">Dans cet article</p>
                <ol>
                    @foreach($a['sommaire'] as [$id, $h])
                        <li><a href="#{{ $id }}">{!! $h !!}</a></li>
                    @endforeach
                </ol>
            </nav>
            @endif
            <a class="cv-fiche" href="{{ $a['ref'] }}">
                <span class="cv-cote__t">La fiche complète</span>
                <strong>{{ $a['ref_label'] }}</strong>
                <span class="cv-fiche__lien">Lire la fiche <span aria-hidden="true">→</span></span>
            </a>
            <div class="cv-appel">
                <p class="cv-cote__t">Un conseiller vous répond</p>
                <p>Gratuitement, par téléphone ou sur WhatsApp.</p>
                <a href="tel:+2290167110110">+229&nbsp;01&nbsp;67&nbsp;11&nbsp;01&nbsp;10</a>
            </div>
        </aside>
    </div>

    <section class="cv-conseil" aria-label="Contacter un conseiller">
        <div class="cv-in cv-conseil__in">
            <p class="cv-conseil__t">Une question sur votre voyage au Bénin&nbsp;? Un conseiller Bonne Arrivée vous répond gratuitement.</p>
            <div class="cv-conseil__actions">
                <a class="cv-btn cv-btn--plein" href="tel:+2290167110110">Appeler le +229&nbsp;01&nbsp;67&nbsp;11&nbsp;01&nbsp;10</a>
                <a class="cv-btn" href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Écrire à la rédaction</a>
            </div>
        </div>
    </section>

    <section class="cv-in cv-suite" aria-labelledby="cv-suite-t">
        <h2 id="cv-suite-t">Dans la même rubrique</h2>
        <ul class="cv-cartes">
            @foreach($memes as $s => $m)
                <li>
                    <a href="/conseils-voyage/{{ $s }}">
                        <img src="/assets/img/{{ $m['image'] }}-640x480.webp" alt="" width="640" height="480" loading="lazy" decoding="async">
                        <span class="cv-carte__theme">{{ $cv['themes'][$m['theme']]['libelle'] }}</span>
                        <strong>{{ $m['titre'] }}</strong>
                        <span class="cv-carte__min">{{ $m['minutes'] }}&nbsp;min de lecture</span>
                    </a>
                </li>
            @endforeach
        </ul>
        <p class="cv-tout"><a href="/conseils-voyage">Toutes les questions sur le Bénin <span aria-hidden="true">→</span></a></p>
    </section>
</article>
</div>
@endsection
