@extends('pages.espace.base')

@section('espace')
<section class="esp-auth esp-auth--large" aria-labelledby="t-ins">
    <h1 id="t-ins" class="esp-auth__titre">{{ $t('creer') }}</h1>
    <p class="esp-auth__sous">{{ $t('ins_sous') }}</p>

    <form method="post" action="{{ route('espace.inscription') }}" class="esp-form">
        @csrf
        <div class="esp-piege" aria-hidden="true"><label>Site web <input type="text" name="site_web" tabindex="-1" autocomplete="off"></label></div>
        <label class="esp-champ"><span>{{ $t('champ_nom') }}</span><input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120" autofocus></label>
        <label class="esp-champ"><span>{{ $t('champ_email') }}</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="190"></label>
        <div class="esp-ligne">
            <label class="esp-champ"><span>{{ $t('champ_tel') }} <em>{{ $t('facultatif') }}</em></span><input type="tel" name="telephone" value="{{ old('telephone') }}" autocomplete="tel" maxlength="40" placeholder="+229 …"></label>
            <label class="esp-champ"><span>{{ $t('champ_pays') }} <em>{{ $t('facultatif') }}</em></span><input type="text" name="pays" value="{{ old('pays') }}" autocomplete="country-name" maxlength="80"></label>
        </div>
        <div class="esp-ligne">
            <label class="esp-champ"><span>{{ $t('champ_mdp') }}</span><span class="ba-mdp"><input type="password" name="password" autocomplete="new-password" required minlength="10"><button type="button" class="ba-mdp__oeil" aria-pressed="false" aria-label="{{ $t('voir_mdp') }}" data-voir="{{ $t('voir_mdp') }}" data-cacher="{{ $t('cacher_mdp') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="barre" d="M4 4l16 16"/></svg></button></span></label>
            <label class="esp-champ"><span>{{ $t('champ_mdp_conf') }}</span><span class="ba-mdp"><input type="password" name="password_confirmation" autocomplete="new-password" required minlength="10"><button type="button" class="ba-mdp__oeil" aria-pressed="false" aria-label="{{ $t('voir_mdp') }}" data-voir="{{ $t('voir_mdp') }}" data-cacher="{{ $t('cacher_mdp') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="barre" d="M4 4l16 16"/></svg></button></span></label>
        </div>
        <p class="esp-aide">{{ $t('mdp_regle') }}</p>
        <label class="esp-case"><input type="checkbox" name="accord" value="1" required @checked(old('accord'))> <span>{{ $t('accord_a') }} <a href="/mentions-legales">{{ $t('accord_lien') }}</a>{{ $t('accord_b') }}</span></label>
        <button type="submit" class="esp-btn esp-btn--plein">{{ $t('creer') }}</button>
    </form>

    <p class="esp-auth__bas">{{ $t('deja') }} <a href="{{ route('espace.connexion') }}">{{ $t('btn_connexion') }}</a></p>
</section>
@endsection
