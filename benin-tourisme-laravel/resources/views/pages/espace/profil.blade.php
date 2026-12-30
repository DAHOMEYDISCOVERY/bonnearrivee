@extends('pages.espace.base')

@section('espace')
<div class="esp-duo">
    <section class="esp-carte" aria-labelledby="t-pr">
        <h2 id="t-pr" class="esp-h2">Mon profil voyageur</h2>
        <form method="post" action="{{ route('espace.profil') }}" class="esp-form">
            @csrf
            <label class="esp-champ"><span>Nom et prénom</span><input type="text" name="name" value="{{ old('name', $membre->name) }}" required maxlength="120"></label>
            <label class="esp-champ"><span>Adresse e-mail</span><input type="email" value="{{ $membre->email }}" disabled></label>
            <div class="esp-ligne">
                <label class="esp-champ"><span>Téléphone ou WhatsApp</span><input type="tel" name="telephone" value="{{ old('telephone', $membre->telephone) }}" maxlength="40"></label>
                <label class="esp-champ"><span>Pays de résidence</span><input type="text" name="pays" value="{{ old('pays', $membre->pays) }}" maxlength="80"></label>
            </div>
            <div class="esp-ligne esp-ligne--3">
                <label class="esp-champ"><span>Arrivée au Bénin</span><input type="date" name="arrivee" value="{{ old('arrivee', $membre->arrivee?->format('Y-m-d')) }}"></label>
                <label class="esp-champ"><span>Départ</span><input type="date" name="depart" value="{{ old('depart', $membre->depart?->format('Y-m-d')) }}"></label>
                <label class="esp-champ"><span>Voyageurs</span><input type="number" name="voyageurs" min="1" max="200" value="{{ old('voyageurs', $membre->voyageurs) }}"></label>
            </div>
            <fieldset class="esp-groupe"><legend>Centres d’intérêt</legend>
                <div class="esp-puces">
                    @php $choisis = (array) old('interets', $membre->interets ?? []); @endphp
                    @foreach ($interets as $cle => $libelle)
                        <label class="esp-puce"><input type="checkbox" name="interets[]" value="{{ $cle }}" @checked(in_array($cle, $choisis, true))><span>{{ $libelle }}</span></label>
                    @endforeach
                </div>
            </fieldset>
            <button type="submit" class="esp-btn">Enregistrer</button>
        </form>
    </section>
    <aside class="esp-cote">
        <h2 class="esp-h2">Mot de passe</h2>
        <form method="post" action="{{ route('espace.mdp') }}" class="esp-form">
            @csrf
            <label class="esp-champ"><span>Mot de passe actuel</span><input type="password" name="actuel" autocomplete="current-password" required></label>
            <label class="esp-champ"><span>Nouveau mot de passe</span><input type="password" name="password" autocomplete="new-password" required minlength="10"></label>
            <label class="esp-champ"><span>Confirmez</span><input type="password" name="password_confirmation" autocomplete="new-password" required minlength="10"></label>
            <button type="submit" class="esp-btn esp-btn--clair">Changer le mot de passe</button>
        </form>
    </aside>
</div>
@endsection
