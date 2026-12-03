<x-filament-panels::page>
    <div class="space-y-6">
        <form wire:submit="save">
            {{ $this->form }}
            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <x-filament::button type="button" color="gray" wire:click="resetDefaults" wire:confirm="Revenir aux tarifs par défaut (90 000 / 70 000 / 50 000 F CFA) ?">
                    Tarifs par défaut
                </x-filament::button>
                <x-filament::button type="submit" size="lg" color="primary">
                    Enregistrer les tarifs
                </x-filament::button>
            </div>
        </form>

        <div class="fi-section rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <h2 class="text-lg font-semibold text-gray-950 dark:text-white">Emplacements commercialisés</h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Disponibilité calculée d’après les campagnes actives (Espace publicitaire › Campagnes partenaires). Page publique : <a href="/regie-publicitaire" target="_blank" class="text-primary-600 underline">/regie-publicitaire</a>.</p>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead><tr class="border-b border-gray-200 dark:border-white/10"><th class="py-2 pr-4">Page</th><th class="py-2 pr-4">Bannière</th><th class="py-2 pr-4">Position</th><th class="py-2 pr-4">Format</th><th class="py-2 pr-4 text-right">Prix / mois</th><th class="py-2">État</th></tr></thead>
                    <tbody>
                    @foreach ($emplacements as $e)
                        <tr class="border-b border-gray-100 dark:border-white/5">
                            <td class="py-2 pr-4 font-medium">{{ $e['nom_page'] }}</td>
                            <td class="py-2 pr-4">{{ $e['n'] }} · {{ $e['ou'] }}</td>
                            <td class="py-2 pr-4">{{ $e['libelle_position'] }}</td>
                            <td class="py-2 pr-4">{{ $e['format'] }} px</td>
                            <td class="py-2 pr-4 text-right font-semibold">{{ \App\Support\Regie::format($e['prix']) }}</td>
                            <td class="py-2">
                                @if ($e['occupe'])
                                    <span class="rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-800 dark:bg-amber-950/50 dark:text-amber-200">Occupé{{ $e['jusqua'] ? ' jusqu’au '.$e['jusqua'] : '' }}</span>
                                @else
                                    <span class="rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-800 dark:bg-green-950/50 dark:text-green-200">Disponible</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-filament-panels::page>
