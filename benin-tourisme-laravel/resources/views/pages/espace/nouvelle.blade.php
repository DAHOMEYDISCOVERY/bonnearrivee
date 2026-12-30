@extends('pages.espace.base')

@section('espace')
<nav class="esp-onglets" aria-label="Type de demande">
    <a href="{{ route('espace.nouvelle', ['type' => 'conseiller']) }}" @if ($type === 'conseiller') aria-current="page" @endif>Conseiller voyage</a>
    <a href="{{ route('espace.nouvelle', ['type' => 'regie']) }}" @if ($type === 'regie') aria-current="page" @endif>Espace publicitaire</a>
    <a href="{{ route('espace.nouvelle', ['type' => 'referencement']) }}" @if ($type === 'referencement') aria-current="page" @endif>Référencer mon activité</a>
</nav>

<section class="esp-carte" aria-labelledby="t-nv">
    <form method="post" action="{{ route('espace.demandes') }}" class="esp-form" enctype="multipart/form-data">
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
        @elseif ($type === 'referencement')
            <h2 id="t-nv" class="esp-h2">Référencer mon activité sur Bonne Arrivée</h2>
            <p>Agence, hôtel, restaurant, guide, chauffeur, artisan… Présentez votre activité : notre équipe la vérifie puis la publie dans la rubrique qui lui correspond. Le référencement est gratuit.</p>
            <div class="esp-ligne">
                <label class="esp-champ"><span>Type d’activité</span>
                    <select name="activite" required><option value="">Choisir</option>@foreach ($activites as $cle => $libelle)<option value="{{ $cle }}" @selected(old('activite') === $cle)>{{ $libelle }}</option>@endforeach</select>
                </label>
                <label class="esp-champ"><span>Vous êtes</span>
                    <select name="forme" required>@foreach ($formes as $cle => $libelle)<option value="{{ $cle }}" @selected(old('forme', 'entreprise') === $cle)>{{ $libelle }}</option>@endforeach</select>
                </label>
            </div>
            <label class="esp-champ"><span>Nom de l’activité ou de l’établissement</span><input type="text" name="nom" value="{{ old('nom') }}" required maxlength="160" placeholder="Par exemple : Maison d’hôtes Akwaba, Jean K., guide à Ouidah"></label>
            <div class="esp-ligne">
                <label class="esp-champ"><span>Ville ou commune</span><input type="text" name="ville" value="{{ old('ville') }}" required maxlength="120" placeholder="Cotonou, Ouidah, Natitingou…"></label>
                <label class="esp-champ"><span>Adresse ou quartier <em>facultatif</em></span><input type="text" name="adresse" value="{{ old('adresse') }}" maxlength="255"></label>
            </div>
            <div class="esp-ligne">
                <label class="esp-champ"><span>Téléphone</span><input type="tel" name="telephone" value="{{ old('telephone', $membre->telephone) }}" required maxlength="40" placeholder="+229 …"></label>
                <label class="esp-champ"><span>WhatsApp <em>facultatif</em></span><input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" maxlength="40"></label>
            </div>
            <div class="esp-ligne">
                <label class="esp-champ"><span>E-mail professionnel <em>facultatif</em></span><input type="email" name="email_pro" value="{{ old('email_pro') }}" maxlength="190"></label>
                <label class="esp-champ"><span>Site web ou réseaux <em>facultatif</em></span><input type="text" name="site" value="{{ old('site') }}" maxlength="255" placeholder="https://… ou @compte"></label>
            </div>
            <div class="esp-ligne">
                <label class="esp-champ"><span>Horaires <em>facultatif</em></span><input type="text" name="horaires" value="{{ old('horaires') }}" maxlength="255" placeholder="Tous les jours, 8 h - 22 h"></label>
                <label class="esp-champ"><span>Prix indicatifs <em>facultatif</em></span><input type="text" name="prix" value="{{ old('prix') }}" maxlength="255" placeholder="Chambre dès 25 000 FCFA, visite 10 000 FCFA…"></label>
            </div>
            <label class="esp-champ"><span>Agrément ou autorisation <em>facultatif</em></span><input type="text" name="agrement" value="{{ old('agrement') }}" maxlength="160" placeholder="Numéro d’agrément, carte de guide, registre de commerce…"></label>
            <label class="esp-champ"><span>Présentation de votre activité</span><textarea name="message" rows="6" required minlength="30" maxlength="4000" placeholder="Ce que vous proposez, ce qui vous distingue, les langues parlées, les moyens de paiement…">{{ old('message') }}</textarea></label>
            <label class="esp-champ"><span>Photos <em>facultatif, 6 au maximum, 8 Mo chacune</em></span><input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple class="esp-fichier"></label>
            <label class="esp-case"><input type="checkbox" name="atteste" value="1" required @checked(old('atteste'))> <span>J’atteste représenter cette activité et que les informations fournies sont exactes. J’autorise Bonne Arrivée à les publier après vérification.</span></label>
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
