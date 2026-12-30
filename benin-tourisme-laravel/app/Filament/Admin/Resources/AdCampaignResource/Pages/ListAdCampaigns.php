<?php

namespace App\Filament\Admin\Resources\AdCampaignResource\Pages;

use App\Filament\Admin\Resources\AdCampaignResource;
use App\Models\AdCampaign;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListAdCampaigns extends ListRecords
{
    protected static string $resource = AdCampaignResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('annonceurs')->label('Tous les annonceurs')->icon('heroicon-o-arrow-left')->color('gray')
                ->url(\App\Filament\Admin\Pages\Annonceurs::getUrl()),
            Actions\CreateAction::make(),
        ];
    }

    /** Titre : nom de l'entreprise quand la liste est filtrée sur un annonceur. */
    public function getTitle(): string
    {
        $annonceur = $this->tableFilters['advertiser']['value'] ?? null;

        return filled($annonceur) ? 'Campagnes de '.$annonceur : 'Campagnes partenaires';
    }

    /** Un onglet par page : les bannières de chaque page se gèrent à part. */
    public function getTabs(): array
    {
        $tabs = ['toutes' => Tab::make('Toutes')];

        foreach (array_keys(AdCampaign::EMPLACEMENTS) as $groupe) {
            $cles = AdCampaign::emplacementsDuGroupe($groupe);
            $tabs[\Illuminate\Support\Str::slug($groupe)] = Tab::make(str_replace('Organisez — ', '', $groupe))
                ->badge(fn () => AdCampaign::query()->whereIn('placement', $cles)->count() ?: null)
                ->modifyQueryUsing(fn (Builder $q) => $q->whereIn('placement', $cles));
        }

        return $tabs;
    }
}
