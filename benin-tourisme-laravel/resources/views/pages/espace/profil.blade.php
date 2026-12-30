@extends('pages.espace.base')

@section('espace')
<div class="esp-duo">
    <section class="esp-carte" aria-labelledby="t-pr">
        <h2 id="t-pr" class="esp-h2">{{ $t('profil_titre') }}</h2>
        <form method="post" action="{{ route('espace.profil') }}" class="esp-form">
            @csrf
            <label class="esp-champ"><span>{{ $t('champ_nom') }}</span><input type="text" name="name" value="{{ old('name', $membre->name) }}" required maxlength="120"></label>
            <label class="esp-champ"><span>{{ $t('champ_email') }}</span><input type="email" value="{{ $membre->email }}" disabled></label>
            <div class="esp-ligne">
                <label class="esp-champ"><span>{{ $t('champ_tel') }}</span><input type="tel" name="telephone" value="{{ old('telephone', $membre->telephone) }}" maxlength="40"></label>
                <label class="esp-champ"><span>{{ $t('champ_pays') }}</span><input type="text" name="pays" value="{{ old('pays', $membre->pays) }}" maxlength="80"></label>
            </div>
            <div class="esp-ligne esp-ligne--3">
                <label class="esp-champ"><span>{{ $t('champ_arrivee_benin') }}</span><input type="date" name="arrivee" value="{{ old('arrivee', $membre->arrivee?->format('Y-m-d')) }}"></label>
                <label class="esp-champ"><span>{{ $t('champ_depart') }}</span><input type="date" name="depart" value="{{ old('depart', $membre->depart?->format('Y-m-d')) }}"></label>
                <label class="esp-champ"><span>{{ $t('champ_voyageurs') }}</span><input type="number" name="voyageurs" min="1" max="200" value="{{ old('voyageurs', $membre->voyageurs) }}"></label>
            </div>
            <fieldset class="esp-groupe"><legend>{{ $t('interets') }}</legend>
                <div class="esp-puces">
                    @php $choisis = (array) old('interets', $membre->interets ?? []); @endphp
                    @foreach ($liste('interets') as $cle => $libelle)
                        <label class="esp-puce"><input type="checkbox" name="interets[]" value="{{ $cle }}" @checked(in_array($cle, $choisis, true))><span>{{ $libelle }}</span></label>
                    @endforeach
                </div>
            </fieldset>
            <button type="submit" class="esp-btn">{{ $t('enregistrer') }}</button>
        </form>
    </section>
    <aside class="esp-carte esp-carte--mdp">
        <h2 class="esp-h2">{{ $t('champ_mdp') }}</h2>
        <form method="post" action="{{ route('espace.mdp') }}" class="esp-form">
            @csrf
            <label class="esp-champ"><span>{{ $t('champ_mdp_actuel') }}</span><span class="ba-mdp"><input type="password" name="actuel" autocomplete="current-password" required><button type="button" class="ba-mdp__oeil" aria-pressed="false" aria-label="{{ $t('voir_mdp') }}" data-voir="{{ $t('voir_mdp') }}" data-cacher="{{ $t('cacher_mdp') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="barre" d="M4 4l16 16"/></svg></button></span></label>
            <label class="esp-champ"><span>{{ $t('champ_mdp_nouv') }}</span><span class="ba-mdp"><input type="password" name="password" autocomplete="new-password" required minlength="10"><button type="button" class="ba-mdp__oeil" aria-pressed="false" aria-label="{{ $t('voir_mdp') }}" data-voir="{{ $t('voir_mdp') }}" data-cacher="{{ $t('cacher_mdp') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="barre" d="M4 4l16 16"/></svg></button></span></label>
            <label class="esp-champ"><span>{{ $t('confirmez') }}</span><span class="ba-mdp"><input type="password" name="password_confirmation" autocomplete="new-password" required minlength="10"><button type="button" class="ba-mdp__oeil" aria-pressed="false" aria-label="{{ $t('voir_mdp') }}" data-voir="{{ $t('voir_mdp') }}" data-cacher="{{ $t('cacher_mdp') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="barre" d="M4 4l16 16"/></svg></button></span></label>
            <button type="submit" class="esp-btn esp-btn--clair">{{ $t('changer_mdp') }}</button>
        </form>
    </aside>
</div>
@endsection
