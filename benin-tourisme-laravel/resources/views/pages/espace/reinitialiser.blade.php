@extends('pages.espace.base')

@section('espace')
<section class="esp-auth" aria-labelledby="t-reinit">
    <h1 id="t-reinit" class="esp-auth__titre">Nouveau mot de passe</h1>
    <form method="post" action="{{ route('espace.reinitialiser.enregistrer') }}" class="esp-form">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label class="esp-champ"><span>Adresse e-mail</span><input type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required></label>
        <label class="esp-champ"><span>Nouveau mot de passe</span><input type="password" name="password" autocomplete="new-password" required minlength="10"></label>
        <label class="esp-champ"><span>Confirmez le mot de passe</span><input type="password" name="password_confirmation" autocomplete="new-password" required minlength="10"></label>
        <p class="esp-aide">10 caractères au minimum, avec des lettres et des chiffres.</p>
        <button type="submit" class="esp-btn esp-btn--plein">Enregistrer</button>
    </form>
    <p class="esp-auth__bas"><a href="{{ route('espace.connexion') }}">Retour à la connexion</a></p>
</section>
@endsection
