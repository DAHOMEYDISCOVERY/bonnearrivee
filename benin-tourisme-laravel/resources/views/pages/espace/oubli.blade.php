@extends('pages.espace.base')

@section('espace')
<section class="esp-auth" aria-labelledby="t-oubli">
    <h1 id="t-oubli" class="esp-auth__titre">{{ $t('oubli_titre') }}</h1>
    <p class="esp-auth__sous">{{ $t('oubli_sous') }}</p>
    <form method="post" action="{{ route('espace.oubli') }}" class="esp-form">
        @csrf
        <label class="esp-champ"><span>{{ $t('champ_email') }}</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
        <button type="submit" class="esp-btn esp-btn--plein">{{ $t('oubli_btn') }}</button>
    </form>
    <p class="esp-auth__bas"><a href="{{ route('espace.connexion') }}">{{ $t('retour_cnx') }}</a></p>
</section>
@endsection
