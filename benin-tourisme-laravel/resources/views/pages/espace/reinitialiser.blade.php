@extends('pages.espace.base')

@section('espace')
<section class="esp-auth" aria-labelledby="t-reinit">
    <h1 id="t-reinit" class="esp-auth__titre">{{ $t('reinit_titre') }}</h1>
    <form method="post" action="{{ route('espace.reinitialiser.enregistrer') }}" class="esp-form">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label class="esp-champ"><span>{{ $t('champ_email') }}</span><input type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required></label>
        <label class="esp-champ"><span>{{ $t('champ_mdp_nouv') }}</span><span class="ba-mdp"><input type="password" name="password" autocomplete="new-password" required minlength="10"><button type="button" class="ba-mdp__oeil" aria-pressed="false" aria-label="{{ $t('voir_mdp') }}" data-voir="{{ $t('voir_mdp') }}" data-cacher="{{ $t('cacher_mdp') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="barre" d="M4 4l16 16"/></svg></button></span></label>
        <label class="esp-champ"><span>{{ $t('champ_mdp_conf') }}</span><span class="ba-mdp"><input type="password" name="password_confirmation" autocomplete="new-password" required minlength="10"><button type="button" class="ba-mdp__oeil" aria-pressed="false" aria-label="{{ $t('voir_mdp') }}" data-voir="{{ $t('voir_mdp') }}" data-cacher="{{ $t('cacher_mdp') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="barre" d="M4 4l16 16"/></svg></button></span></label>
        <p class="esp-aide">{{ $t('mdp_regle') }}</p>
        <button type="submit" class="esp-btn esp-btn--plein">{{ $t('enregistrer') }}</button>
    </form>
    <p class="esp-auth__bas"><a href="{{ route('espace.connexion') }}">{{ $t('retour_cnx') }}</a></p>
</section>
@endsection
