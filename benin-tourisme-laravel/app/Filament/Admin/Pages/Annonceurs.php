<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Filament\Admin\Resources\AdCampaignResource;
use App\Models\AdCampaign;
use App\Models\User;
use Filament\Actions\Action as PageAction;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Espace publicitaire › Annonceurs : une ligne par entreprise (Yela, Dahomey Discovery…),
 * avec ses chiffres des 30 derniers jours. Un clic sur une entreprise ouvre ses campagnes.
 *
 * Les campagnes sont regroupées dans une sous-requête : la table voit une ligne par annonceur
 * (identifiant = plus petite campagne de l'entreprise), ce qui garde le tri, la recherche et
 * la pagination de Filament compatibles avec MySQL en mode strict.
 */
class Annonceurs extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationGroup = 'Espace publicitaire';
    protected static ?string $navigationLabel = 'Annonceurs';
    protected static ?string $title = 'Annonceurs';
    protected static ?string $slug = 'annonceurs';
    protected static ?int $navigationSort = 19;
    protected static string $view = 'filament.admin.pages.annonceurs';

    public static function canAccess(): bool
    {
        $u = auth()->user();

        return $u instanceof User && $u->isAdmin();
    }

    protected function getHeaderActions(): array
    {
        return [
            PageAction::make('toutes')->label('Toutes les campagnes')->color('gray')->icon('heroicon-o-queue-list')
                ->url(AdCampaignResource::getUrl('index')),
            PageAction::make('nouvelle')->label('Nouvelle campagne')->icon('heroicon-o-plus')
                ->url(AdCampaignResource::getUrl('create')),
        ];
    }

    private function requete(): Builder
    {
        $depuis = now()->subDays(29)->toDateString();
        $stats = Schema::hasTable('ad_stats');
        $somme = fn (string $col) => $stats
            ? "(SELECT COALESCE(SUM(s.$col), 0) FROM ad_stats s JOIN ad_campaigns c2 ON c2.id = s.ad_campaign_id WHERE COALESCE(c2.advertiser, '') = COALESCE(c.advertiser, '') AND s.jour >= ?)"
            : '0';

        $groupes = DB::table('ad_campaigns as c')
            ->selectRaw('MIN(c.id) as id, c.advertiser as advertiser, COUNT(*) as nb_campagnes, SUM(CASE WHEN c.is_active = 1 THEN 1 ELSE 0 END) as nb_actives')
            ->selectRaw($somme('vues').' as vues_30', $stats ? [$depuis] : [])
            ->selectRaw($somme('clics').' as clics_30', $stats ? [$depuis] : [])
            ->groupBy('c.advertiser');

        return AdCampaign::query()->fromSub($groupes, 'ad_campaigns');
    }

    private static function lienCampagnes(?string $annonceur): string
    {
        return filled($annonceur)
            ? AdCampaignResource::getUrl('index', ['tableFilters' => ['advertiser' => ['value' => $annonceur]]])
            : AdCampaignResource::getUrl('index');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => $this->requete())
            ->columns([
                Tables\Columns\TextColumn::make('advertiser')->label('Entreprise')
                    ->placeholder('Sans annonceur')->weight('bold')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('nb_campagnes')->label('Campagnes')->alignEnd()->sortable(),
                Tables\Columns\TextColumn::make('nb_actives')->label('En diffusion')->alignEnd()->badge()
                    ->color(fn ($state): string => (int) $state > 0 ? 'success' : 'gray'),
                Tables\Columns\TextColumn::make('vues_30')->label('Affichages (30 j)')
                    ->numeric(thousandsSeparator: ' ')->alignEnd()->sortable(),
                Tables\Columns\TextColumn::make('clics_30')->label('Clics (30 j)')
                    ->numeric(thousandsSeparator: ' ')->alignEnd()->sortable(),
                Tables\Columns\TextColumn::make('taux_30')->label('Taux de clic')->alignEnd()
                    ->state(fn (AdCampaign $record): string => (int) $record->vues_30 > 0 ? number_format((int) $record->clics_30 * 100 / (int) $record->vues_30, 1, ',', '').' %' : '—'),
            ])
            ->defaultSort('advertiser')
            ->recordUrl(fn (AdCampaign $record): string => self::lienCampagnes($record->advertiser))
            ->actions([
                Tables\Actions\Action::make('campagnes')->label('Voir les campagnes')->icon('heroicon-o-arrow-right')
                    ->url(fn (AdCampaign $record): string => self::lienCampagnes($record->advertiser)),
                Tables\Actions\Action::make('rapport')->label('Rapport')->icon('heroicon-o-chart-bar')->color('gray')
                    ->visible(fn (AdCampaign $record): bool => filled($record->advertiser))
                    ->url(fn (AdCampaign $record): string => AdCampaign::lienRapport((string) $record->advertiser), shouldOpenInNewTab: true),
            ])
            ->emptyStateHeading('Aucun annonceur pour l’instant')
            ->emptyStateDescription('Créez une première campagne : son annonceur apparaîtra ici.')
            ->paginated([10, 25, 50]);
    }
}
