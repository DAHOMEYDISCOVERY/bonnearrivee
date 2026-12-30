{{-- Gabarit commun des pages « Mon espace ». Textes : resources/data/espace-textes.php (5 langues), via $t(). --}}
@extends('layouts.app')

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page ba-espace-page')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('styles')<meta name="robots" content="noindex, nofollow"><link rel="stylesheet" href="/assets/ba-espace.css?v={{ @filemtime(public_path('assets/ba-espace.css')) }}">@endsection

@section('content')
<div class="content-wrapper no-terms">
{{-- « Mon espace » est un outil : ni grande photo d'ouverture, ni fil d'Ariane, ni guirlande ; il va droit au contenu. --}}
<div class="esp{{ ($sansHero ?? false) ? ' esp--auth' : '' }}" data-ba-just="non" translate="no">
    <div class="esp-in">
        @if (! ($sansHero ?? false))
            <h1 class="esp-titre">{{ $titrePage }}</h1>
        @endif
        @if ($membre)
            <nav class="esp-nav" aria-label="{{ $t('mon_espace') }}">
                <a href="{{ route('espace') }}" @if (request()->routeIs('espace')) aria-current="page" @endif>{{ $t('nav_tableau') }}</a>
                <a href="{{ route('espace.demandes') }}" @if (request()->routeIs('espace.demandes', 'espace.demande')) aria-current="page" @endif>{{ $t('nav_demandes') }}</a>
                <a href="{{ route('espace.nouvelle') }}" @if (request()->routeIs('espace.nouvelle')) aria-current="page" @endif>{{ $t('nav_nouvelle') }}</a>
                <a href="{{ route('espace.profil') }}" @if (request()->routeIs('espace.profil')) aria-current="page" @endif>{{ $t('nav_profil') }}</a>
                <form method="post" action="{{ route('espace.deconnexion') }}" class="esp-nav__sortie">@csrf<button type="submit">{{ $t('nav_sortie') }}</button></form>
            </nav>
        @endif

        @if (session('espace_ok'))
            <p class="esp-alerte esp-alerte--ok" role="status">{{ session('espace_ok') }}</p>
        @endif
        @if ($errors->any())
            <div class="esp-alerte esp-alerte--err" role="alert">
                <p>{{ $t('erreurs_titre') }}</p>
                <ul>@foreach ($errors->all() as $erreur)<li>{{ $erreur }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('espace')
    </div>
</div>
</div>
{{-- Bouton « œil » des champs mot de passe : affiche le mot de passe en clair, puis le masque à nouveau. --}}
<script>
document.addEventListener('click', function (e) {
    var b = e.target.closest && e.target.closest('.esp .ba-mdp__oeil');
    if (!b) return;
    e.preventDefault();
    var champ = b.parentNode.querySelector('input');
    if (!champ) return;
    var voir = champ.type === 'password';
    champ.type = voir ? 'text' : 'password';
    b.setAttribute('aria-pressed', voir ? 'true' : 'false');
    b.setAttribute('aria-label', voir ? b.dataset.cacher : b.dataset.voir);
    champ.focus({ preventScroll: true });
});
// Le mot de passe est toujours remasqué à l'envoi du formulaire.
document.addEventListener('submit', function (e) {
    e.target.querySelectorAll && e.target.querySelectorAll('.ba-mdp input').forEach(function (c) { c.type = 'password'; });
}, true);
</script>
@endsection
