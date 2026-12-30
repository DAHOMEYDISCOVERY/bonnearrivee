@extends('pages.espace.base')

@section('espace')
<nav class="esp-onglets" aria-label="{{ $t('type_demande') }}">
    <a href="{{ route('espace.nouvelle', ['type' => 'conseiller']) }}" @if ($type === 'conseiller') aria-current="page" @endif>{{ $t('type_conseiller') }}</a>
    <a href="{{ route('espace.nouvelle', ['type' => 'regie']) }}" @if ($type === 'regie') aria-current="page" @endif>{{ $t('type_regie') }}</a>
    <a href="{{ route('espace.nouvelle', ['type' => 'referencement']) }}" @if ($type === 'referencement') aria-current="page" @endif>{{ $t('onglet_ref') }}</a>
</nav>

<section class="esp-carte" aria-labelledby="t-nv">
    <form method="post" action="{{ route('espace.demandes') }}" class="esp-form" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="esp-piege" aria-hidden="true"><label>Site web <input type="text" name="site_web" tabindex="-1" autocomplete="off"></label></div>

        @if ($type === 'conseiller')
            <h2 id="t-nv" class="esp-h2">{{ $t('cons_titre') }}</h2>
            <p>{{ $t('cons_intro') }}</p>
            <div class="esp-ligne esp-ligne--3">
                <label class="esp-champ"><span>{{ $t('champ_arrivee') }}</span><input type="date" name="arrivee" value="{{ old('arrivee', $membre->arrivee?->format('Y-m-d')) }}"></label>
                <label class="esp-champ"><span>{{ $t('champ_depart') }}</span><input type="date" name="depart" value="{{ old('depart', $membre->depart?->format('Y-m-d')) }}"></label>
                <label class="esp-champ"><span>{{ $t('champ_voyageurs') }}</span><input type="number" name="voyageurs" min="1" max="200" value="{{ old('voyageurs', $membre->voyageurs) }}"></label>
            </div>
            <label class="esp-champ"><span>{{ $t('champ_villes') }} <em>{{ $t('facultatif') }}</em></span><input type="text" name="villes" value="{{ old('villes') }}" maxlength="300" placeholder="Cotonou, Ouidah, Ganvié, Pendjari…"></label>
            <fieldset class="esp-groupe"><legend>{{ $t('vos_interets') }}</legend>
                <div class="esp-puces">
                    @php $choisis = (array) old('interets', $membre->interets ?? []); @endphp
                    @foreach ($liste('interets') as $cle => $libelle)
                        <label class="esp-puce"><input type="checkbox" name="interets[]" value="{{ $cle }}" @checked(in_array($cle, $choisis, true))><span>{{ $libelle }}</span></label>
                    @endforeach
                </div>
            </fieldset>
            <fieldset class="esp-groupe"><legend>{{ $t('vos_besoins') }}</legend>
                <div class="esp-puces">
                    @foreach ($liste('besoins') as $cle => $libelle)
                        <label class="esp-puce"><input type="checkbox" name="besoins[]" value="{{ $cle }}" @checked(in_array($cle, (array) old('besoins', []), true))><span>{{ $libelle }}</span></label>
                    @endforeach
                </div>
            </fieldset>
            <label class="esp-champ"><span>{{ $t('champ_budget') }} <em>{{ $t('facultatif') }}</em></span>
                <select name="budget"><option value="">{{ $t('choisir') }}</option>@foreach ($liste('budgets') as $cle => $libelle)<option value="{{ $cle }}" @selected(old('budget') === $cle)>{{ $libelle }}</option>@endforeach</select>
            </label>
            <label class="esp-champ"><span>{{ $t('champ_projet') }}</span><textarea name="message" rows="6" required minlength="10" maxlength="4000" placeholder="{{ $t('ph_projet') }}">{{ old('message') }}</textarea></label>
        @elseif ($type === 'referencement')
            <h2 id="t-nv" class="esp-h2">{{ $t('ref_titre') }}</h2>
            <p>{{ $t('ref_intro') }}</p>
            <div class="esp-ligne">
                <label class="esp-champ"><span>{{ $t('champ_activite') }}</span>
                    <select name="activite" required><option value="">{{ $t('choisir') }}</option>@foreach ($liste('activites') as $cle => $libelle)<option value="{{ $cle }}" @selected(old('activite') === $cle)>{{ $libelle }}</option>@endforeach</select>
                </label>
                <label class="esp-champ"><span>{{ $t('champ_forme') }}</span>
                    <select name="forme" required>@foreach ($liste('formes') as $cle => $libelle)<option value="{{ $cle }}" @selected(old('forme', 'entreprise') === $cle)>{{ $libelle }}</option>@endforeach</select>
                </label>
            </div>
            <label class="esp-champ"><span>{{ $t('champ_nom_activite') }}</span><input type="text" name="nom" value="{{ old('nom') }}" required maxlength="160" placeholder="{{ $t('ph_nom_activite') }}"></label>
            <div class="esp-ligne">
                <label class="esp-champ"><span>{{ $t('champ_ville') }}</span><input type="text" name="ville" value="{{ old('ville') }}" required maxlength="120" placeholder="Cotonou, Ouidah, Natitingou…"></label>
                <label class="esp-champ"><span>{{ $t('champ_adresse') }} <em>{{ $t('facultatif') }}</em></span><input type="text" name="adresse" value="{{ old('adresse') }}" maxlength="255"></label>
            </div>
            <div class="esp-ligne">
                <label class="esp-champ"><span>{{ $t('champ_telephone') }}</span><input type="tel" name="telephone" value="{{ old('telephone', $membre->telephone) }}" required maxlength="40" placeholder="+229 …"></label>
                <label class="esp-champ"><span>WhatsApp <em>{{ $t('facultatif') }}</em></span><input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" maxlength="40"></label>
            </div>
            <div class="esp-ligne">
                <label class="esp-champ"><span>{{ $t('champ_email_pro') }} <em>{{ $t('facultatif') }}</em></span><input type="email" name="email_pro" value="{{ old('email_pro') }}" maxlength="190"></label>
                <label class="esp-champ"><span>{{ $t('champ_site_reseaux') }} <em>{{ $t('facultatif') }}</em></span><input type="text" name="site" value="{{ old('site') }}" maxlength="255" placeholder="https://… / @compte"></label>
            </div>
            <div class="esp-ligne">
                <label class="esp-champ"><span>{{ $t('champ_horaires') }} <em>{{ $t('facultatif') }}</em></span><input type="text" name="horaires" value="{{ old('horaires') }}" maxlength="255" placeholder="{{ $t('ph_horaires') }}"></label>
                <label class="esp-champ"><span>{{ $t('champ_prix') }} <em>{{ $t('facultatif') }}</em></span><input type="text" name="prix" value="{{ old('prix') }}" maxlength="255" placeholder="{{ $t('ph_prix') }}"></label>
            </div>
            <label class="esp-champ"><span>{{ $t('champ_agrement') }} <em>{{ $t('facultatif') }}</em></span><input type="text" name="agrement" value="{{ old('agrement') }}" maxlength="160" placeholder="{{ $t('ph_agrement') }}"></label>
            <label class="esp-champ"><span>{{ $t('champ_presentation') }}</span><textarea name="message" rows="6" required minlength="30" maxlength="4000" placeholder="{{ $t('ph_presentation') }}">{{ old('message') }}</textarea></label>
            <label class="esp-champ"><span>{{ $t('champ_photos') }} <em>{{ $t('photos_aide') }}</em></span><input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple class="esp-fichier"></label>
            <label class="esp-case"><input type="checkbox" name="atteste" value="1" required @checked(old('atteste'))> <span>{{ $t('atteste') }}</span></label>
        @else
            <h2 id="t-nv" class="esp-h2">{{ $t('regie_titre') }}</h2>
            <p>{{ $t('regie_intro') }} <a href="/regie-publicitaire">{{ $t('regie_lien') }}</a>.</p>
            <div class="esp-ligne">
                <label class="esp-champ"><span>{{ $t('champ_entreprise') }}</span><input type="text" name="entreprise" value="{{ old('entreprise') }}" required maxlength="160"></label>
                <label class="esp-champ"><span>{{ $t('champ_site') }} <em>{{ $t('facultatif') }}</em></span><input type="text" name="site" value="{{ old('site') }}" maxlength="200" placeholder="https://…"></label>
            </div>
            <fieldset class="esp-groupe"><legend>{{ $t('emplacements_souhaites') }}</legend>
                @php $empl = (array) old('emplacements', $emplacementChoisi ? [$emplacementChoisi] : []); @endphp
                @foreach ($emplacements as $page => $liste_)
                    <p class="esp-groupe__page">{{ $page }}</p>
                    <div class="esp-puces">
                        @foreach ($liste_ as $cle => $libelle)
                            <label class="esp-puce"><input type="checkbox" name="emplacements[]" value="{{ $cle }}" @checked(in_array($cle, $empl, true))><span>{{ $libelle }}</span></label>
                        @endforeach
                    </div>
                @endforeach
            </fieldset>
            <div class="esp-ligne">
                <label class="esp-champ"><span>{{ $t('champ_debut') }} <em>{{ $t('facultatif') }}</em></span><input type="date" name="debut" value="{{ old('debut') }}"></label>
                <label class="esp-champ"><span>{{ $t('champ_duree') }} <em>{{ $t('facultatif') }}</em></span><input type="number" name="duree" min="1" max="24" value="{{ old('duree') }}"></label>
            </div>
            <label class="esp-champ"><span>{{ $t('champ_message') }}</span><textarea name="message" rows="5" required minlength="10" maxlength="4000" placeholder="{{ $t('ph_regie') }}">{{ old('message') }}</textarea></label>
        @endif

        <button type="submit" class="esp-btn">{{ $t('envoyer_demande') }}</button>
    </form>
</section>
@endsection
