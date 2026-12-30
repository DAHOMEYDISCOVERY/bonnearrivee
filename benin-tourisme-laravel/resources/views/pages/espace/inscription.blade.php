@extends('pages.espace.base')

@section('espace')
<section class="esp-auth esp-auth--large" aria-labelledby="t-ins">
    <h1 id="t-ins" class="esp-auth__titre">Créer mon espace</h1>
    <p class="esp-auth__sous">Demandez l’aide de notre conseiller voyage, réservez un espace publicitaire et suivez nos réponses au même endroit.</p>

    <form method="post" action="{{ route('espace.inscription') }}" class="esp-form">
        @csrf
        <div class="esp-piege" aria-hidden="true"><label>Site web <input type="text" name="site_web" tabindex="-1" autocomplete="off"></label></div>
        <label class="esp-champ"><span>Nom et prénom</span><input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120" autofocus></label>
        <label class="esp-champ"><span>Adresse e-mail</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="190"></label>
        <div class="esp-ligne">
            <label class="esp-champ"><span>Téléphone ou WhatsApp <em>facultatif</em></span><input type="tel" name="telephone" value="{{ old('telephone') }}" autocomplete="tel" maxlength="40" placeholder="+229 …"></label>
            <label class="esp-champ"><span>Pays de résidence <em>facultatif</em></span><input type="text" name="pays" value="{{ old('pays') }}" autocomplete="country-name" maxlength="80"></label>
        </div>
        <div class="esp-ligne">
            <label class="esp-champ"><span>Mot de passe</span><input type="password" name="password" autocomplete="new-password" required minlength="10"></label>
            <label class="esp-champ"><span>Confirmez le mot de passe</span><input type="password" name="password_confirmation" autocomplete="new-password" required minlength="10"></label>
        </div>
        <p class="esp-aide">10 caractères au minimum, avec des lettres et des chiffres.</p>
        <label class="esp-case"><input type="checkbox" name="accord" value="1" required @checked(old('accord'))> <span>J’accepte que Bonne Arrivée conserve ces informations pour traiter mes demandes (voir les <a href="/mentions-legales">mentions légales</a>).</span></label>
        <button type="submit" class="esp-btn esp-btn--plein">Créer mon espace</button>
    </form>

    <p class="esp-auth__bas">Déjà inscrit ? <a href="{{ route('espace.connexion') }}">Se connecter</a></p>
</section>
@endsection
