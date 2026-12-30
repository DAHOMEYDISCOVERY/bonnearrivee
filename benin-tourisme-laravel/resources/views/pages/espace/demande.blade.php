@extends('pages.espace.base')

@section('espace')
<section class="esp-carte" aria-labelledby="t-d">
    <div class="esp-tete"><h2 id="t-d" class="esp-h2">{{ $sujet($demande) }}</h2>@include('pages.espace._statut', ['d' => $demande])</div>
    <p class="esp-demandes__meta">{{ $t('meta_demande', ['type' => $t('type_'.$demande->type), 'ref' => $demande->reference, 'date' => $date($demande->created_at, true)]) }}</p>

    @if ($demande->reponse)
        <div class="esp-reponse">
            <p class="esp-reponse__titre">{{ $t('reponse_titre') }} @if ($demande->repondu_at)<span>· {{ $date($demande->repondu_at) }}</span>@endif</p>
            <div class="esp-reponse__txt">{!! nl2br(e($demande->reponse)) !!}</div>
        </div>
    @elseif ($demande->annulable())
        <p class="esp-attente">{{ $t('attente') }}</p>
    @endif

    @if (! empty($details))
        <dl class="esp-details">
            @foreach ($details as $cle => $val)
                @if ($cle === 'Photos')
                    <div class="esp-details__photos"><dt>{{ $t('det_Photos') }}</dt><dd>@foreach (preg_split('/\R/', (string) $val) as $photo)<a href="{{ $photo }}" target="_blank" rel="noopener"><img src="{{ $photo }}" alt="" loading="lazy"></a>@endforeach</dd></div>
                @else
                    <div><dt>{{ $libelleDetail($cle) }}</dt><dd>{!! nl2br(e($valeurDetail($cle, (string) $val))) !!}</dd></div>
                @endif
            @endforeach
        </dl>
    @endif
    <h3 class="esp-h3">{{ $t('votre_message') }}</h3>
    <div class="esp-message">{!! nl2br(e($demande->message)) !!}</div>

    <div class="esp-pied">
        <a href="{{ route('espace.demandes') }}">{{ $t('toutes_demandes') }}</a>
        @if ($demande->annulable())
            <form method="post" action="{{ route('espace.annuler', $demande) }}" data-confirmer="{{ $t('annuler_confirmer') }}" onsubmit="return confirm(this.dataset.confirmer)">@csrf<button type="submit" class="esp-btn esp-btn--clair esp-btn--petit">{{ $t('annuler') }}</button></form>
        @endif
    </div>
</section>
@endsection
