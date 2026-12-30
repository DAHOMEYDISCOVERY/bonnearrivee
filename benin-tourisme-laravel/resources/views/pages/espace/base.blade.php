{{-- Gabarit commun des pages « Mon espace » : bloc d'ouverture du site, fil d'Ariane, navigation du compte. --}}
@extends('layouts.app')

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page ba-espace-page')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('styles')<meta name="robots" content="noindex, nofollow"><link rel="stylesheet" href="/assets/ba-espace.css?v={{ @filemtime(public_path('assets/ba-espace.css')) }}">@endsection

@section('content')
<div class="content-wrapper no-terms">
@if (! ($sansHero ?? false))
<div class="woody-component woody-component-hero has-title has-pretitle tpl_02 isRel bgimg-op100 bg-black has-bgimg"><div class="hero-bg backgroundMedia img"><figure class="isRel imageObject"><img width="1920" height="1080" class="imageObject-img img-responsive" src="/assets/img/cotonou-1920x1080.webp" sizes="100vw" alt="Cotonou, place de l’Amazone au lever du jour" fetchpriority="high" decoding="async"></figure></div><div class="fullcenterbox fcbCol grid-container padd-top-md padd-bottom-md"><div class="hero-titles flex-container flex-dir-column align-center align-middle text-center"><div class="hero-texts has-pretitle has-title"><span class="hero-pretitle block-span">Bonne Arrivée · Mon espace</span><h1 class="hero-title">{{ $titrePage }}</h1></div></div></div></div>
@endif
@if (! ($sansHero ?? false))
<header class="page-teaser" id="the-page-teaser"><div class="woody-component woody-component-teaser tpl_02 content-center"><div class="woody-component-breadcrumb breadcrumb-wrapper padd-all-sm"><ol vocab="https://schema.org/" typeof="BreadcrumbList" class="flex-container align-middle wrap grid-container"><li property="itemListElement" typeof="ListItem"><a property="item" typeof="WebPage" href="/"><span property="name">Accueil</span></a><meta property="position" content="1"></li><span class="wicon wicon-034-fleche-suivant"></span><li property="itemListElement" typeof="ListItem"><a property="item" typeof="WebPage" href="/espace"><span property="name">Mon espace</span></a><meta property="position" content="2"></li>@if ($titrePage !== 'Mon espace')<span class="wicon wicon-034-fleche-suivant"></span><li property="itemListElement" typeof="ListItem"><span property="item" typeof="WebPage"><span property="name">{{ $titrePage }}</span></span><meta property="position" content="3"></li>@endif</ol></div></div></header>
@endif

<div class="esp{{ ($sansHero ?? false) ? ' esp--auth' : '' }}" data-ba-just="non">
    <div class="esp-in">
        @if ($membre)
            <nav class="esp-nav" aria-label="Mon espace">
                <a href="{{ route('espace') }}" @if (request()->routeIs('espace')) aria-current="page" @endif>Tableau de bord</a>
                <a href="{{ route('espace.demandes') }}" @if (request()->routeIs('espace.demandes', 'espace.demande')) aria-current="page" @endif>Mes demandes</a>
                <a href="{{ route('espace.nouvelle') }}" @if (request()->routeIs('espace.nouvelle')) aria-current="page" @endif>Nouvelle demande</a>
                <a href="{{ route('espace.profil') }}" @if (request()->routeIs('espace.profil')) aria-current="page" @endif>Mon profil</a>
                <form method="post" action="{{ route('espace.deconnexion') }}" class="esp-nav__sortie">@csrf<button type="submit">Se déconnecter</button></form>
            </nav>
        @endif

        @if (session('espace_ok'))
            <p class="esp-alerte esp-alerte--ok" role="status">{{ session('espace_ok') }}</p>
        @endif
        @if ($errors->any())
            <div class="esp-alerte esp-alerte--err" role="alert">
                <p>Merci de vérifier ces points :</p>
                <ul>@foreach ($errors->all() as $erreur)<li>{{ $erreur }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('espace')
    </div>
</div>
</div>
@endsection
