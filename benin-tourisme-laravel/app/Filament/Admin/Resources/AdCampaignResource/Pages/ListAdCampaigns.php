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
        return [Actions\CreateAction::make()];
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
