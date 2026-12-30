@extends('pages.espace.base')

@section('espace')
<section class="esp-auth" aria-labelledby="t-oubli">
    <h1 id="t-oubli" class="esp-auth__titre">Mot de passe oublié</h1>
    <p class="esp-auth__sous">Indiquez l’adresse de votre espace : vous recevrez un lien pour choisir un nouveau mot de passe.</p>
    <form method="post" action="{{ route('espace.oubli') }}" class="esp-form">
        @csrf
        <label class="esp-champ"><span>Adresse e-mail</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
        <button type="submit" class="esp-btn esp-btn--plein">Recevoir le lien</button>
    </form>
    <p class="esp-auth__bas"><a href="{{ route('espace.connexion') }}">Retour à la connexion</a></p>
</section>
@endsection
