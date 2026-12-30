@extends('pages.espace.base')

@section('espace')
<section class="esp-auth" aria-labelledby="t-cnx">
    <h1 id="t-cnx" class="esp-auth__titre">{{ $t('cnx_titre') }}</h1>
    <p class="esp-auth__sous">{{ $t('cnx_sous') }}</p>

    <form method="post" action="{{ route('espace.connexion') }}" class="esp-form">
        @csrf
        <label class="esp-champ"><span>{{ $t('champ_email') }}</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
        <label class="esp-champ"><span class="esp-champ__ligne">{{ $t('champ_mdp') }} <a href="{{ route('espace.oubli') }}">{{ $t('mdp_oublie') }}</a></span><span class="ba-mdp"><input type="password" name="password" autocomplete="current-password" required><button type="button" class="ba-mdp__oeil" aria-pressed="false" aria-label="{{ $t('voir_mdp') }}" data-voir="{{ $t('voir_mdp') }}" data-cacher="{{ $t('cacher_mdp') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="barre" d="M4 4l16 16"/></svg></button></span></label>
        <label class="esp-case"><input type="checkbox" name="souvenir" value="1" checked> <span>{{ $t('rester') }}</span></label>
        <button type="submit" class="esp-btn esp-btn--plein">{{ $t('btn_connexion') }}</button>
    </form>

    <p class="esp-auth__bas">{{ $t('pas_compte') }} <a href="{{ route('espace.inscription') }}">{{ $t('creer') }}</a></p>
</section>
@endsection
