{{-- Mon compte → Double authentification (Google Authenticator et applications compatibles). --}}
<x-filament-panels::page>
    <style>
        .ba2fa { display: grid; gap: 1.5rem; max-width: 760px; }
        .ba2fa p { margin: 0 0 .75rem; line-height: 1.6; }
        .ba2fa-etat { display: inline-flex; align-items: center; gap: .5rem; padding: .3rem .8rem; border-radius: 999px; font-size: .85rem; font-weight: 600; }
        .ba2fa-etat.on { background: #dcfce7; color: #166534; }
        .ba2fa-etat.off { background: #fef3c7; color: #92400e; }
        .ba2fa-qr { display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: center; }
        .ba2fa-qr-img { width: 200px; height: 200px; padding: 8px; background: #fff; border-radius: 12px; box-shadow: 0 0 0 1px rgba(0,0,0,.08); }
        .ba2fa-qr-img svg { width: 100%; height: 100%; display: block; }
        .ba2fa-cle { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 1rem; letter-spacing: .08em; padding: .6rem .8rem; border-radius: 8px; background: rgba(0,0,0,.05); word-break: break-all; user-select: all; }
        .ba2fa-etapes { margin: 0; padding-left: 1.2rem; line-height: 1.7; }
        .ba2fa-ligne { display: flex; flex-wrap: wrap; gap: .75rem; align-items: flex-start; }
        .ba2fa-ligne .ba2fa-champ { width: 180px; }
        .ba2fa-erreur { color: #dc2626; font-size: .85rem; margin-top: .35rem; }
        .ba2fa-codes { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .4rem 1.5rem; max-width: 360px; font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 1.05rem; padding: 1rem 1.2rem; border-radius: 10px; background: rgba(0,0,0,.05); }
    </style>

    <div class="ba2fa">
        @if ($codesAffiches)
            <x-filament::section>
                <x-slot name="heading">Vos codes de secours</x-slot>
                <p>Notez ou imprimez ces codes et gardez-les en lieu sûr. Chacun permet <strong>une seule</strong> connexion si vous n’avez plus votre téléphone. Ils ne seront plus affichés ensuite.</p>
                <div class="ba2fa-codes">
                    @foreach ($codesAffiches as $c)<span>{{ $c }}</span>@endforeach
                </div>
            </x-filament::section>
        @endif

        <x-filament::section>
            <x-slot name="heading">État</x-slot>
            @if ($actif)
                <p><span class="ba2fa-etat on">● Activée</span> depuis le {{ $depuis?->timezone('Africa/Porto-Novo')->format('d/m/Y à H:i') }}</p>
                <p>À chaque connexion, après votre mot de passe, le code à 6 chiffres de votre application vous est demandé. Codes de secours restants : <strong>{{ $restants }}</strong>.</p>
            @else
                <p><span class="ba2fa-etat off">● Non activée</span></p>
                <p>Protégez votre compte : même si votre mot de passe était découvert, personne ne pourrait se connecter sans votre téléphone.</p>
                @if ($obligatoire)
                    <p><strong>La double authentification est obligatoire sur ce site : activez-la pour continuer.</strong></p>
                @endif
            @endif
        </x-filament::section>

        @if (! $actif && ! $installation)
            <div>
                <x-filament::button wire:click="demarrer" icon="heroicon-o-shield-check">Activer la double authentification</x-filament::button>
            </div>
        @endif

        @if (! $actif && $installation && $secret !== '')
            <x-filament::section>
                <x-slot name="heading">Activation</x-slot>
                <ol class="ba2fa-etapes">
                    <li>Installez <strong>Google Authenticator</strong> (ou Microsoft Authenticator, 2FAS…) sur votre téléphone.</li>
                    <li>Dans l’application, touchez <strong>+</strong> puis <strong>Scanner un code QR</strong>.</li>
                    <li>Saisissez ci-dessous le code à 6 chiffres qui s’affiche pour « Bonne Arrivée ».</li>
                </ol>
                <div class="ba2fa-qr" style="margin-top:1.2rem">
                    <div class="ba2fa-qr-img" wire:key="qr-{{ md5($uri) }}" data-uri="{{ $uri }}"
                         x-data
                         x-init="if (window.qrcode) { const q = qrcode(0, 'M'); q.addData($el.dataset.uri); q.make(); $el.innerHTML = q.createSvgTag({ cellSize: 4, margin: 0, scalable: true }); }"></div>
                    <div style="flex:1;min-width:220px">
                        <p>Impossible de scanner ? Choisissez <strong>Saisir une clé de configuration</strong> et entrez :</p>
                        <div class="ba2fa-cle">{{ $secretLisible }}</div>
                        <p style="margin-top:.5rem;font-size:.85rem;opacity:.75">Type : basé sur l’heure.</p>
                    </div>
                </div>
                <form wire:submit="confirmer" style="margin-top:1.2rem">
                    <div class="ba2fa-ligne">
                        <div class="ba2fa-champ">
                            <x-filament::input.wrapper :valid="! $errors->has('code')">
                                <x-filament::input type="text" wire:model="code" inputmode="numeric" autocomplete="one-time-code" maxlength="7" placeholder="123456" autofocus />
                            </x-filament::input.wrapper>
                            @error('code')<p class="ba2fa-erreur">{{ $message }}</p>@enderror
                        </div>
                        <x-filament::button type="submit">Confirmer</x-filament::button>
                        <x-filament::button color="gray" wire:click="annuler">Annuler</x-filament::button>
                    </div>
                </form>
            </x-filament::section>
        @endif

        @if (! $actif && $installation && $secret === '')
            <x-filament::section>
                <p>La session d’activation a expiré.</p>
                <x-filament::button wire:click="demarrer">Recommencer</x-filament::button>
            </x-filament::section>
        @endif

        @if ($actif)
            <x-filament::section>
                <x-slot name="heading">Gérer</x-slot>
                <p>Pour confirmer une action, saisissez le code actuel de votre application.</p>
                <div class="ba2fa-ligne">
                    <div class="ba2fa-champ">
                        <x-filament::input.wrapper :valid="! $errors->has('code')">
                            <x-filament::input type="text" wire:model="code" inputmode="numeric" autocomplete="one-time-code" maxlength="7" placeholder="123456" />
                        </x-filament::input.wrapper>
                        @error('code')<p class="ba2fa-erreur">{{ $message }}</p>@enderror
                    </div>
                    <x-filament::button color="gray" wire:click="regenererCodes" icon="heroicon-o-arrow-path">Nouveaux codes de secours</x-filament::button>
                    @unless ($obligatoire)
                        <x-filament::button color="danger" wire:click="desactiver" wire:confirm="Désactiver la double authentification ? Votre compte ne sera plus protégé que par le mot de passe." icon="heroicon-o-shield-exclamation">Désactiver</x-filament::button>
                    @endunless
                </div>
                <p style="margin-top:1rem;font-size:.85rem;opacity:.75">Nouveau téléphone ? Désactivez puis réactivez pour scanner un nouveau QR code. Téléphone perdu : connectez-vous avec un code de secours.</p>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
