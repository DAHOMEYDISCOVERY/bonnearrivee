@extends('pages.espace.base')

@section('espace')
<section class="esp-carte" aria-labelledby="t-d">
    <div class="esp-tete"><h2 id="t-d" class="esp-h2">{{ $demande->sujet }}</h2>@include('pages.espace._statut', ['d' => $demande])</div>
    <p class="esp-demandes__meta">{{ $demande->libelleType() }} · référence {{ $demande->reference }} · envoyée le {{ $demande->created_at->format('d/m/Y à H:i') }}</p>

    @if ($demande->reponse)
        <div class="esp-reponse">
            <p class="esp-reponse__titre">Réponse de Bonne Arrivée @if ($demande->repondu_at)<span>· {{ $demande->repondu_at->format('d/m/Y') }}</span>@endif</p>
            <div class="esp-reponse__txt">{!! nl2br(e($demande->reponse)) !!}</div>
        </div>
    @elseif ($demande->annulable())
        <p class="esp-attente">Votre demande est entre nos mains : nous vous répondons en général sous 24 à 48 heures ouvrées. Vous serez prévenu par e-mail.</p>
    @endif

    @if (! empty($demande->details))
        <dl class="esp-details">
            @foreach ($demande->details as $cle => $val)
                @if ($cle === 'Photos')
                    <div class="esp-details__photos"><dt>{{ $cle }}</dt><dd>@foreach (preg_split('/\R/', (string) $val) as $photo)<a href="{{ $photo }}" target="_blank" rel="noopener"><img src="{{ $photo }}" alt="" loading="lazy"></a>@endforeach</dd></div>
                @else
                    <div><dt>{{ $cle }}</dt><dd>{!! nl2br(e((string) $val)) !!}</dd></div>
                @endif
            @endforeach
        </dl>
    @endif
    <h3 class="esp-h3">Votre message</h3>
    <div class="esp-message">{!! nl2br(e($demande->message)) !!}</div>

    <div class="esp-pied">
        <a href="{{ route('espace.demandes') }}">Toutes mes demandes</a>
        @if ($demande->annulable())
            <form method="post" action="{{ route('espace.annuler', $demande) }}" onsubmit="return confirm('Annuler cette demande ?')">@csrf<button type="submit" class="esp-btn esp-btn--clair esp-btn--petit">Annuler la demande</button></form>
        @endif
    </div>
</section>
@endsection
