@extends('pages.espace.base')

@section('espace')
<p class="esp-bonjour">Bonjour {{ $membre->prenom() }}, que pouvons-nous faire pour vous ?</p>

<div class="esp-actions">
    <a class="esp-action" href="{{ route('espace.nouvelle', ['type' => 'conseiller']) }}">
        <span class="esp-action__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-5.4-7-11a7 7 0 0 1 14 0c0 5.6-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
        <span class="esp-action__titre">Conseiller voyage</span>
        <span class="esp-action__txt">Itinéraire sur mesure, hébergement, transport, formalités : décrivez votre projet, nous vous répondons.</span>
        <span class="esp-action__go">Faire une demande</span>
    </a>
    <a class="esp-action" href="{{ route('espace.nouvelle', ['type' => 'regie']) }}">
        <span class="esp-action__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11v2a1 1 0 0 0 1 1h2l5 4V6L6 10H4a1 1 0 0 0-1 1z"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M18.5 5.5a9 9 0 0 1 0 13"/></svg></span>
        <span class="esp-action__titre">Espace publicitaire</span>
        <span class="esp-action__txt">Faites connaître votre activité auprès des voyageurs : choisissez vos pages et votre période.</span>
        <span class="esp-action__go">Réserver un espace</span>
    </a>
    <a class="esp-action" href="{{ route('espace.nouvelle', ['type' => 'referencement']) }}">
        <span class="esp-action__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5 12 4l9 5.5"/><path d="M5 10v9h14v-9"/><path d="M10 19v-5h4v5"/></svg></span>
        <span class="esp-action__titre">Référencer mon activité</span>
        <span class="esp-action__txt">Agence, établissement, guide, chauffeur, artisan : faites figurer votre activité sur Bonne Arrivée, gratuitement.</span>
        <span class="esp-action__go">Me référencer</span>
    </a>
</div>

<div class="esp-duo esp-duo--bas">
    <section class="esp-carte" aria-labelledby="t-recentes">
        <div class="esp-tete"><h2 id="t-recentes" class="esp-h2">Mes dernières demandes</h2>@if ($demandes->count())<a href="{{ route('espace.demandes') }}">Tout voir</a>@endif</div>
        @if ($demandes->count())
            <ul class="esp-demandes">
                @foreach ($demandes as $d)
                    <li><a href="{{ route('espace.demande', $d) }}"><span class="esp-demandes__sujet">{{ $d->sujet }}</span><span class="esp-demandes__meta">{{ $d->reference }} · {{ $d->created_at->format('d/m/Y') }}</span></a>@include('pages.espace._statut', ['d' => $d])</li>
                @endforeach
            </ul>
        @else
            <p class="esp-vide">Aucune demande pour l’instant. Choisissez un service ci-dessus pour commencer.</p>
        @endif
    </section>
    <aside class="esp-cote">
        <h2 class="esp-h2">Mon séjour</h2>
        @if ($membre->arrivee)
            @php
                $sejour = 'Du '.$membre->arrivee->format('d/m/Y')
                    .($membre->depart ? ' au '.$membre->depart->format('d/m/Y') : '')
                    .($membre->voyageurs ? ', '.$membre->voyageurs.' voyageur'.($membre->voyageurs > 1 ? 's' : '') : '').'.';
            @endphp
            <p>{{ $sejour }}</p>
        @else
            <p>Indiquez vos dates et vos envies : nos réponses seront plus précises.</p>
        @endif
        <a class="esp-btn esp-btn--clair" href="{{ route('espace.profil') }}">Compléter mon profil</a>
    </aside>
</div>
@endsection
