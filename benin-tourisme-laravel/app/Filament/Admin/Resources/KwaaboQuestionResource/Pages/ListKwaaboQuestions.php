<?php

namespace App\Filament\Admin\Resources\KwaaboQuestionResource\Pages;

use App\Filament\Admin\Resources\KwaaboQuestionResource;
use App\Models\KwaaboQuestion;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListKwaaboQuestions extends ListRecords
{
    protected static string $resource = KwaaboQuestionResource::class;

    public function getSubheading(): ?string
    {
        return 'Les questions « Trouvée sur le web » et « Sans réponse » montrent les sujets que le site ne couvre pas encore.';
    }

    /** Onglets : tout, à couvrir sur le site, trouvées sur le site. */
    public function getTabs(): array
    {
        return [
            'toutes' => Tab::make('Toutes'),
            'a_couvrir' => Tab::make('À couvrir sur le site')
                ->modifyQueryUsing(fn (Builder $q) => $q->whereIn('origine', ['web', 'site+web', 'aucune']))
                ->badge(fn () => KwaaboQuestion::query()->whereIn('origine', ['web', 'aucune'])->where('created_at', '>=', now()->subDays(30))->count() ?: null),
            'site' => Tab::make('Trouvées sur le site')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('origine', 'site')),
        ];
    }
}
