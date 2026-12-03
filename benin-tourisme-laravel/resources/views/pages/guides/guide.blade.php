{{-- Guides pratiques (audit SEO, décembre 2026) : Que voir au Bénin, Que faire à Cotonou,
     Budget voyage, Retour aux racines. Contenus : resources/data/guides.php.
     Mise en forme : public/assets/ba-guides.css (aplats unis, colonne de lecture). --}}
@extends('layouts.app')

@php
    $G = (require resource_path('data/guides.php'))[$guide];
    $css = public_path('assets/ba-guides.css');
@endphp

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page has-hero ba-guide')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('headImageOg')<meta property="og:image" content="{{ $G['hero'] }}"/>@endsection
@section('headImageTwitter')<meta property="twitter:image" content="{{ $G['hero'] }}"/>@endsection

@section('content')
<link rel="stylesheet" href="/assets/ba-guides.css?v={{ @filemtime($css) }}">
<div class="content-wrapper">
    <div class="woody-component woody-component-hero has-title has-pretitle tpl_02 isRel bgimg-op100 bg-black has-bgimg">
        <div class="hero-bg backgroundMedia img">
            <x-media.figure
                src="{{ $G['hero'] }}"
                alt="{{ $G['hero_alt'] }}"
                loading="eager"
                caption="{{ $G['hero_alt'] }}"
                :nosnippet="true"
            />
        </div>
        <div class="fullcenterbox fcbCol grid-container padd-top-md padd-bottom-md">
            <div class="hero-titles flex-container flex-dir-column align-center align-middle text-center"><div class="hero-texts has-pretitle has-title"><span class="hero-pretitle block-span">{{ $G['surtitre'] }}</span><h1 class="hero-title">{{ $G['h1'] }}</h1></div></div>
        </div>
    </div>
    <header class="page-teaser" id="the-page-teaser">
        <div class="woody-component woody-component-teaser trip-info-banner tpl_02 padd-bottom-md content-center">
            <div class="woody-component-breadcrumb breadcrumb-wrapper padd-all-sm"><ol class="flex-container align-middle wrap grid-container">
@foreach ($G['fil'] as $__i => [$__nom, $__url])
@if ($__i > 0)<span class="wicon wicon-034-fleche-suivant"></span>@endif
@if ($__url)<li><a href="{{ $__url }}"><span>{{ $__nom }}</span></a></li>@else<li><span>{{ $__nom }}</span></li>@endif
@endforeach
            </ol></div>
        </div>
    </header>

    <article class="bg-guide">
        <div class="bg-guide__in">
            <p class="bg-guide__chapo">{{ $G['chapo'] }}</p>

            <nav class="bg-guide__sommaire" aria-label="Sommaire">
                <p class="bg-guide__sommaire-t">Dans ce guide</p>
                <ol>
@foreach ($G['sections'] as $__s)
                    <li><a href="#{{ $__s['id'] }}">{{ $__s['h2'] }}</a></li>
@endforeach
                </ol>
            </nav>

@foreach ($G['sections'] as $__s)
            <section class="bg-guide__sec" id="{{ $__s['id'] }}">
                <h2>{{ $__s['h2'] }}</h2>
                <div class="bg-guide__txt">{!! $__s['html'] !!}</div>
@if (! empty($__s['cartes']))
                <ul class="bg-guide__cartes">
@foreach ($__s['cartes'] as [$__u, $__img, $__t, $__d])
                    <li><a href="{{ $__u }}"><img src="{{ $__img }}" alt="{{ $__t }} — {{ $__d }}" width="640" height="480" loading="lazy" decoding="async"><span><strong>{{ $__t }}</strong>{{ $__d }}</span></a></li>
@endforeach
                </ul>
@endif
            </section>
@endforeach

@if (! empty($G['liens']))
            <aside class="bg-guide__liens" aria-label="Pour préparer votre voyage">
                <p class="bg-guide__liens-t">Pour préparer votre voyage</p>
                <ul>
@foreach ($G['liens'] as $__u => $__t)
                    <li><a href="{{ $__u }}">{{ $__t }}</a></li>
@endforeach
                </ul>
            </aside>
@endif

            <p class="bg-guide__cta">Une question, un voyage à organiser ? <a href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Contactez la rédaction</a>.</p>
        </div>
    </article>
</div>
@endsection
