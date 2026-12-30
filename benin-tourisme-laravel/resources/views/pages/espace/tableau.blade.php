@extends('pages.espace.base')

@section('espace')
<p class="esp-bonjour">{{ $t('bonjour_q', ['prenom' => $membre->prenom()]) }}</p>

<div class="esp-actions">
    <a class="esp-action" href="{{ route('espace.nouvelle', ['type' => 'conseiller']) }}">
        <span class="esp-action__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-5.4-7-11a7 7 0 0 1 14 0c0 5.6-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
        <span class="esp-action__titre">{{ $t('type_conseiller') }}</span>
        <span class="esp-action__txt">{{ $t('carte_conseiller') }}</span>
        <span class="esp-action__go">{{ $t('go_conseiller') }}</span>
    </a>
    <a class="esp-action" href="{{ route('espace.nouvelle', ['type' => 'regie']) }}">
        <span class="esp-action__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11v2a1 1 0 0 0 1 1h2l5 4V6L6 10H4a1 1 0 0 0-1 1z"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M18.5 5.5a9 9 0 0 1 0 13"/></svg></span>
        <span class="esp-action__titre">{{ $t('type_regie') }}</span>
        <span class="esp-action__txt">{{ $t('carte_regie') }}</span>
        <span class="esp-action__go">{{ $t('go_regie') }}</span>
    </a>
    <a class="esp-action" href="{{ route('espace.nouvelle', ['type' => 'referencement']) }}">
        <span class="esp-action__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5 12 4l9 5.5"/><path d="M5 10v9h14v-9"/><path d="M10 19v-5h4v5"/></svg></span>
        <span class="esp-action__titre">{{ $t('onglet_ref') }}</span>
        <span class="esp-action__txt">{{ $t('carte_ref') }}</span>
        <span class="esp-action__go">{{ $t('go_ref') }}</span>
    </a>
</div>

<div class="esp-duo esp-duo--bas">
    <section class="esp-carte" aria-labelledby="t-recentes">
        <div class="esp-tete"><h2 id="t-recentes" class="esp-h2">{{ $t('dernieres') }}</h2>@if ($demandes->count())<a href="{{ route('espace.demandes') }}">{{ $t('tout_voir') }}</a>@endif</div>
        @if ($demandes->count())
            <ul class="esp-demandes">
                @foreach ($demandes as $d)
                    <li><a href="{{ route('espace.demande', $d) }}"><span class="esp-demandes__sujet">{{ $sujet($d) }}</span><span class="esp-demandes__meta">{{ $d->reference }} · {{ $date($d->created_at) }}</span></a>@include('pages.espace._statut', ['d' => $d])</li>
                @endforeach
            </ul>
        @else
            <p class="esp-vide">{{ $t('aucune_demande_tab') }}</p>
        @endif
    </section>
    <aside class="esp-cote">
        <h2 class="esp-h2">{{ $t('mon_sejour') }}</h2>
        @if ($membre->arrivee)
            <p>{{ $t('sejour_du', ['debut' => $date($membre->arrivee)]) }}{{ $membre->depart ? ' '.$t('sejour_au', ['fin' => $date($membre->depart)]) : '' }}{{ $membre->voyageurs ? $t('sejour_voyageurs', ['n' => $membre->voyageurs]) : '' }}.</p>
        @else
            <p>{{ $t('sejour_vide') }}</p>
        @endif
        <a class="esp-btn esp-btn--clair" href="{{ route('espace.profil') }}">{{ $t('completer_profil') }}</a>
    </aside>
</div>
@endsection
