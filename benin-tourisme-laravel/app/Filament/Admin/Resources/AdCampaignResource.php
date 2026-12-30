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

    /** Accès par Espace publicitaire › Annonceurs (une ligne par entreprise, puis ses campagnes). */
    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Annonce')->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Titre de la campagne')->required()->maxLength(120),
                Forms\Components\TextInput::make('advertiser')
                    ->label('Annonceur / partenaire')->maxLength(120),
                Forms\Components\TextInput::make('advertiser_email')
                    ->label('E-mail de l’annonceur')->email()->maxLength(190)
                    ->helperText('Sert à lui envoyer le lien de son rapport de diffusion (bouton « Envoyer le rapport »).'),
                Forms\Components\Select::make('advertiser_locale')
                    ->label('Langue de l’annonceur')->options(\App\Support\RapportTextes::langues())
                    ->placeholder('Français')->native(false)
                    ->helperText('Langue de l’e-mail et de la page du rapport.'),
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
                Tables\Filters\SelectFilter::make('advertiser')->label('Annonceur')
                    ->options(fn (): array => AdCampaign::query()->whereNotNull('advertiser')->where('advertiser', '!=', '')
                        ->distinct()->orderBy('advertiser')->pluck('advertiser', 'advertiser')->all())
                    ->searchable(),
                Tables\Filters\SelectFilter::make('placement')->label('Emplacement')
                    ->options(AdCampaign::EMPLACEMENTS)->searchable(),
                Tables\Filters\TernaryFilter::make('is_active')->label('Active'),
            ])
            ->actions([
                Tables\Actions\Action::make('rapport')
                    ->label('Rapport annonceur')->icon('heroicon-o-chart-bar')->color('gray')
                    ->visible(fn (AdCampaign $r): bool => filled($r->advertiser))
                    ->modalHeading(fn (AdCampaign $r): string => 'Rapport de diffusion : '.$r->advertiser)
                    ->modalDescription('Lien privé à transmettre à l’annonceur : affichages, clics et taux de clic de toutes ses campagnes, jour par jour et par emplacement.')
                    ->form(fn (AdCampaign $r): array => [
                        Forms\Components\TextInput::make('lien')->label('Lien du rapport')
                            ->default(AdCampaign::lienRapport((string) $r->advertiser))->readOnly()
                            ->helperText('Langue du rapport : '.(\App\Support\RapportTextes::langues()[AdCampaign::langueAnnonceur((string) $r->advertiser)] ?? 'Français').'.')
                            ->suffixAction(Forms\Components\Actions\Action::make('ouvrir')->icon('heroicon-o-arrow-top-right-on-square')
                                ->url(AdCampaign::lienRapport((string) $r->advertiser), shouldOpenInNewTab: true)),
                    ])
                    ->modalSubmitAction(false)->modalCancelActionLabel('Fermer'),
                Tables\Actions\Action::make('envoyerRapport')
                    ->label('Envoyer le rapport')->icon('heroicon-o-paper-airplane')->color('primary')
                    ->visible(fn (AdCampaign $record): bool => filled($record->advertiser))
                    ->modalHeading(fn (AdCampaign $record): string => 'Envoyer le rapport à '.$record->advertiser)
                    ->modalDescription('L’annonceur reçoit un e-mail avec le lien unique de son rapport : un seul lien pour toutes ses campagnes, mis à jour en direct.')
                    ->form(fn (AdCampaign $record): array => [
                        // Champ vide à chaque envoi : l'adresse se saisit à nouveau (aucune adresse précédente reprise).
                        Forms\Components\TextInput::make('email')->label('E-mail du destinataire')->email()->required()
                            ->placeholder('nom@entreprise.com')->autocomplete('off'),
                        Forms\Components\Select::make('langue')->label('Langue de l’e-mail et du rapport')
                            ->options(\App\Support\RapportTextes::langues())->required()->native(false)
                            ->default(AdCampaign::langueAnnonceur((string) $record->advertiser)),
                        Forms\Components\Textarea::make('message')->label('Message personnel (facultatif)')->rows(3)->maxLength(800)
                            ->placeholder('Par exemple : Merci pour votre confiance, voici le suivi de votre campagne.')
                            ->helperText('Envoyé tel quel : écrivez-le dans la langue choisie.'),
                    ])
                    ->modalSubmitActionLabel('Envoyer l’e-mail')
                    ->action(function (AdCampaign $record, array $data): void {
                        $email = mb_strtolower(trim((string) $data['email']));
                        $langue = \App\Support\RapportTextes::valide((string) ($data['langue'] ?? 'fr'));
                        try {
                            \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\RapportAnnonceur((string) $record->advertiser, (string) ($data['message'] ?? ''), $langue));
                        } catch (\Throwable $e) {
                            \Illuminate\Support\Facades\Log::error('Régie : envoi du rapport annonceur impossible', ['annonceur' => $record->advertiser, 'erreur' => $e->getMessage()]);
                            \Filament\Notifications\Notification::make()->title('L’e-mail n’a pas pu partir')
                                ->body('Vérifiez la configuration d’envoi des e-mails du site. Le lien reste disponible avec le bouton « Rapport annonceur ».')->danger()->send();

                            return;
                        }
                        // La langue choisie devient celle de l'annonceur (e-mail et rapport).
                        AdCampaign::query()->where('advertiser', $record->advertiser)->update(['advertiser_locale' => $langue]);
                        \Illuminate\Support\Facades\Log::info('Régie : rapport annonceur envoyé', ['annonceur' => $record->advertiser, 'email' => $email]);
                        \Filament\Notifications\Notification::make()->title('Rapport envoyé')->body('Le lien a été envoyé à '.$email.'.')->success()->send();
                    }),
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
