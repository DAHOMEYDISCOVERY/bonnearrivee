@extends('pages.espace.base')

@section('espace')
<section class="esp-auth" aria-labelledby="t-cnx">
    <h1 id="t-cnx" class="esp-auth__titre">Connexion à mon espace</h1>
    <p class="esp-auth__sous">Retrouvez vos demandes au conseiller voyage et à la régie publicitaire.</p>

    <form method="post" action="{{ route('espace.connexion') }}" class="esp-form">
        @csrf
        <label class="esp-champ"><span>Adresse e-mail</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
        <label class="esp-champ"><span class="esp-champ__ligne">Mot de passe <a href="{{ route('espace.oubli') }}">Mot de passe oublié ?</a></span><input type="password" name="password" autocomplete="current-password" required></label>
        <label class="esp-case"><input type="checkbox" name="souvenir" value="1" checked> <span>Rester connecté sur cet appareil</span></label>
        <button type="submit" class="esp-btn esp-btn--plein">Se connecter</button>
    </form>

    <p class="esp-auth__bas">Pas encore de compte ? <a href="{{ route('espace.inscription') }}">Créer mon espace</a></p>
</section>
@endsection
