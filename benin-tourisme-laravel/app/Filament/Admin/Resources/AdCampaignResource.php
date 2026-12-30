<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\AdCampaignResource\Pages;
use App\Models\AdCampaign;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Gestion des campagnes publicitaires partenaires : carrousel Liens utiles et
 * bannières propres à chaque page Organisez (un onglet par page dans la liste).
 *
 * Espace commercial, distinct du répertoire officiel des agences agréées :
 * une campagne ne vaut pas agrément.
 */
class AdCampaignResource extends Resource
{
    protected static ?string $model = AdCampaign::class;
    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $modelLabel = 'Campagne partenaire';
    protected static ?string $pluralModelLabel = 'Campagnes partenaires';
    protected static ?string $navigationGroup = 'Espace publicitaire';
    protected static ?int $navigationSort = 20;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Annonce')->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Titre de la campagne')->required()->maxLength(120),
                Forms\Components\TextInput::make('advertiser')
                    ->label('Annonceur / partenaire')->maxLength(120),
                Forms\Components\Textarea::make('description')
                    ->label('Texte descriptif')->rows(3)->maxLength(400)
                    ->helperText('Court : une ou deux phrases suffisent.')->columnSpanFull(),
            ])->columns(2),

            Forms\Components\Section::make('Visuel')->schema([
                Forms\Components\FileUpload::make('image_path')
                    ->label('Image / visuel publicitaire')
                    ->image()->imageEditor()
                    ->disk('public')->directory('campagnes')
                    ->required()
                    ->helperText('Bannières des pages Organisez : visuel pleine largeur, idéalement 1920 × 600 px (rognage centré). Carrousels : au moins 1600 × 900 px.')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('image_alt')
                    ->label("Texte alternatif de l'image")
                    ->maxLength(160)
                    ->helperText('Décrit l’image pour l’accessibilité et le référencement.')
                    ->columnSpanFull(),
            ]),

            Forms\Components\Section::make('Action')->schema([
                Forms\Components\TextInput::make('button_label')
                    ->label('Libellé du bouton')->maxLength(40)
                    ->placeholder('Découvrir l’offre'),
                Forms\Components\TextInput::make('url')
                    ->label('URL de destination')->url()->maxLength(300)
                    ->placeholder('https://…'),
            ])->columns(2),

            Forms\Components\Section::make('Diffusion')->schema([
                Forms\Components\DatePicker::make('starts_at')
                    ->label('Début de diffusion')->native(false),
                Forms\Components\DatePicker::make('ends_at')
                    ->label('Fin de diffusion')->native(false)
                    ->after('starts_at')
                    ->helperText('Laisser vide pour une diffusion sans date de fin.'),
                Forms\Components\Select::make('placement')
                    ->label('Emplacement')
                    ->options(AdCampaign::EMPLACEMENTS)
                    ->default('agences')->required()->native(false)->searchable()
                    ->helperText('Chaque page a ses propres bannières : la campagne ne s’affiche qu’à l’emplacement choisi.'),
                Forms\Components\Toggle::make('is_active')
                    ->label('Active')->default(true),
                Forms\Components\TextInput::make('sort_order')
                    ->label('Ordre d’affichage')->numeric()->default(0),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // Audience des 30 derniers jours (affichages et clics mesurés sur le site).
            // Sous-requêtes simples (sans passer par la relation) : compatibles avec les onglets et le tri.
            ->modifyQueryUsing(fn (\Illuminate\Database\Eloquent\Builder $query) => \Illuminate\Support\Facades\Schema::hasTable('ad_stats')
                ? $query->addSelect([
                    'vues_30' => \Illuminate\Support\Facades\DB::table('ad_stats')->selectRaw('COALESCE(SUM(vues), 0)')
                        ->whereColumn('ad_stats.ad_campaign_id', 'ad_campaigns.id')->where('jour', '>=', now()->subDays(29)->toDateString()),
                    'clics_30' => \Illuminate\Support\Facades\DB::table('ad_stats')->selectRaw('COALESCE(SUM(clics), 0)')
                        ->whereColumn('ad_stats.ad_campaign_id', 'ad_campaigns.id')->where('jour', '>=', now()->subDays(29)->toDateString()),
                ])
                : $query)
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')->label('Visuel')->disk('public'),
                Tables\Columns\TextColumn::make('title')->label('Titre')->searchable()->sortable()->wrap(),
                Tables\Columns\TextColumn::make('advertiser')->label('Annonceur')->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('placement')->label('Emplacement')->badge()
                    ->formatStateUsing(fn (string $state): string => AdCampaign::libelleEmplacement($state))->wrap(),
                Tables\Columns\TextColumn::make('tarif')->label('Tarif / mois')
                    ->state(fn (AdCampaign $r): string => ($p = \App\Support\Regie::prix($r->placement)) !== null ? \App\Support\Regie::format($p) : '—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('starts_at')->label('Début')->date('d/m/Y')->placeholder('—'),
                Tables\Columns\TextColumn::make('ends_at')->label('Fin')->date('d/m/Y')->placeholder('—'),
                Tables\Columns\TextColumn::make('vues_30')->label('Affichages (30 j)')
                    ->numeric(thousandsSeparator: ' ')->default(0)->sortable()->alignEnd(),
                Tables\Columns\TextColumn::make('clics_30')->label('Clics (30 j)')
                    ->numeric(thousandsSeparator: ' ')->default(0)->sortable()->alignEnd(),
                Tables\Columns\TextColumn::make('taux_30')->label('Taux de clic')->alignEnd()->toggleable()
                    ->state(fn (AdCampaign $r): string => (int) $r->vues_30 > 0 ? number_format((int) $r->clics_30 * 100 / (int) $r->vues_30, 1, ',', '').' %' : '—'),
                Tables\Columns\IconColumn::make('is_active')->label('Active')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')->label('Ordre')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('placement')->label('Emplacement')
                    ->options(AdCampaign::EMPLACEMENTS)->searchable(),
                Tables\Filters\TernaryFilter::make('is_active')->label('Active'),
            ])
            ->actions([
                Tables\Actions\Action::make('rapport')
                    ->label('Rapport annonceur')->icon('heroicon-o-chart-bar')->color('gray')
                    ->visible(fn (AdCampaign $r): bool => filled($r->advertiser))
                    ->modalHeading(fn (AdCampaign $r): string => 'Rapport de diffusion : '.$r->advertiser)
                    ->modalDescription('Lien privé à transmettre à l’annonceur : affichages, clics et taux de clic de toutes ses campagnes, jour par jour et par emplacement. La page n’est pas référencée par les moteurs de recherche.')
                    ->form(fn (AdCampaign $r): array => [
                        Forms\Components\TextInput::make('lien')->label('Lien du rapport')
                            ->default(AdCampaign::lienRapport((string) $r->advertiser))->readOnly()
                            ->suffixAction(Forms\Components\Actions\Action::make('ouvrir')->icon('heroicon-o-arrow-top-right-on-square')
                                ->url(AdCampaign::lienRapport((string) $r->advertiser), shouldOpenInNewTab: true)),
                    ])
                    ->modalSubmitAction(false)->modalCancelActionLabel('Fermer'),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAdCampaigns::route('/'),
            'create' => Pages\CreateAdCampaign::route('/create'),
            'edit'   => Pages\EditAdCampaign::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool { return self::isAdmin(); }
    public static function canCreate(): bool  { return self::isAdmin(); }
    public static function canEdit($record): bool   { return self::isAdmin(); }
    public static function canDelete($record): bool { return self::isAdmin(); }

    private static function isAdmin(): bool
    {
        $u = auth()->user();
        return $u instanceof User && $u->isAdmin();
    }
}
