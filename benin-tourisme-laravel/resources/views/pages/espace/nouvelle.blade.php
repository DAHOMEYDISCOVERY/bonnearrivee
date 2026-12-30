@extends('pages.espace.base')

@section('espace')
<nav class="esp-onglets" aria-label="Type de demande">
    <a href="{{ route('espace.nouvelle', ['type' => 'conseiller']) }}" @if ($type === 'conseiller') aria-current="page" @endif>Conseiller voyage</a>
    <a href="{{ route('espace.nouvelle', ['type' => 'regie']) }}" @if ($type === 'regie') aria-current="page" @endif>Espace publicitaire</a>
</nav>

<section class="esp-carte" aria-labelledby="t-nv">
    <form method="post" action="{{ route('espace.demandes') }}" class="esp-form">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="esp-piege" aria-hidden="true"><label>Site web <input type="text" name="site_web" tabindex="-1" autocomplete="off"></label></div>

        @if ($type === 'conseiller')
            <h2 id="t-nv" class="esp-h2">Préparer mon séjour avec un conseiller</h2>
            <p>Décrivez votre projet : un conseiller Bonne Arrivée vous répond avec des propositions concrètes (itinéraire, hébergements, transport, formalités).</p>
            <div class="esp-ligne esp-ligne--3">
                <label class="esp-champ"><span>Arrivée</span><input type="date" name="arrivee" value="{{ old('arrivee', $membre->arrivee?->format('Y-m-d')) }}"></label>
                <label class="esp-champ"><span>Départ</span><input type="date" name="depart" value="{{ old('depart', $membre->depart?->format('Y-m-d')) }}"></label>
                <label class="esp-champ"><span>Voyageurs</span><input type="number" name="voyageurs" min="1" max="200" value="{{ old('voyageurs', $membre->voyageurs) }}"></label>
            </div>
            <label class="esp-champ"><span>Villes ou régions qui vous intéressent <em>facultatif</em></span><input type="text" name="villes" value="{{ old('villes') }}" maxlength="300" placeholder="Cotonou, Ouidah, Ganvié, Pendjari…"></label>
            <fieldset class="esp-groupe"><legend>Vos centres d’intérêt</legend>
                <div class="esp-puces">
                    @php $choisis = (array) old('interets', $membre->interets ?? []); @endphp
                    @foreach ($interets as $cle => $libelle)
                        <label class="esp-puce"><input type="checkbox" name="interets[]" value="{{ $cle }}" @checked(in_array($cle, $choisis, true))><span>{{ $libelle }}</span></label>
                    @endforeach
                </div>
            </fieldset>
            <fieldset class="esp-groupe"><legend>Ce dont vous avez besoin</legend>
                <div class="esp-puces">
                    @foreach ($besoins as $cle => $libelle)
                        <label class="esp-puce"><input type="checkbox" name="besoins[]" value="{{ $cle }}" @checked(in_array($cle, (array) old('besoins', []), true))><span>{{ $libelle }}</span></label>
                    @endforeach
                </div>
            </fieldset>
            <label class="esp-champ"><span>Budget par personne, hors vols <em>facultatif</em></span>
                <select name="budget"><option value="">Choisir</option>@foreach ($budgets as $cle => $libelle)<option value="{{ $cle }}" @selected(old('budget') === $cle)>{{ $libelle }}</option>@endforeach</select>
            </label>
            <label class="esp-champ"><span>Votre projet en quelques lignes</span><textarea name="message" rows="6" required minlength="10" maxlength="4000" placeholder="Par exemple : premier voyage au Bénin en famille, envie de culture et de plage, besoin d’un chauffeur…">{{ old('message') }}</textarea></label>
        @else
            <h2 id="t-nv" class="esp-h2">Réserver un espace publicitaire</h2>
            <p>Choisissez les pages où votre annonce sera vue par les voyageurs : nous vous confirmons la disponibilité, le tarif et la marche à suivre. <a href="/regie-publicitaire">Voir les emplacements et les tarifs</a>.</p>
            <div class="esp-ligne">
                <label class="esp-champ"><span>Entreprise ou marque</span><input type="text" name="entreprise" value="{{ old('entreprise') }}" required maxlength="160"></label>
                <label class="esp-champ"><span>Site web <em>facultatif</em></span><input type="text" name="site" value="{{ old('site') }}" maxlength="200" placeholder="https://…"></label>
            </div>
            <fieldset class="esp-groupe"><legend>Emplacements souhaités</legend>
                @php $empl = (array) old('emplacements', $emplacementChoisi ? [$emplacementChoisi] : []); @endphp
                @foreach ($emplacements as $page => $liste)
                    <p class="esp-groupe__page">{{ $page }}</p>
                    <div class="esp-puces">
                        @foreach ($liste as $cle => $libelle)
                            <label class="esp-puce"><input type="checkbox" name="emplacements[]" value="{{ $cle }}" @checked(in_array($cle, $empl, true))><span>{{ $libelle }}</span></label>
                        @endforeach
                    </div>
                @endforeach
            </fieldset>
            <div class="esp-ligne">
                <label class="esp-champ"><span>Début souhaité <em>facultatif</em></span><input type="date" name="debut" value="{{ old('debut') }}"></label>
                <label class="esp-champ"><span>Durée en mois <em>facultatif</em></span><input type="number" name="duree" min="1" max="24" value="{{ old('duree') }}"></label>
            </div>
            <label class="esp-champ"><span>Votre message</span><textarea name="message" rows="5" required minlength="10" maxlength="4000" placeholder="Votre activité, votre public, vos questions…">{{ old('message') }}</textarea></label>
        @endif

        <button type="submit" class="esp-btn">Envoyer ma demande</button>
    </form>
</section>
@endsection
