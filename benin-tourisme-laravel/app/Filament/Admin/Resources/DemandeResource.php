<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\DemandeResource\Pages;
use App\Models\Demande;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

/**
 * Demandes envoyées depuis « Mon espace » (conseiller voyage, espace publicitaire) :
 * l'équipe change le statut et rédige la réponse, envoyée par e-mail au visiteur.
 */
class DemandeResource extends Resource
{
    protected static ?string $model = Demande::class;
    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';
    protected static ?string $modelLabel = 'Demande';
    protected static ?string $pluralModelLabel = 'Demandes';
    protected static ?string $navigationGroup = 'Mon espace (visiteurs)';
    protected static ?int $navigationSort = 10;

    public static function getNavigationBadge(): ?string
    {
        try {
            $n = Demande::query()->where('statut', 'nouvelle')->count();
        } catch (\Throwable) {
            return null;
        }

        return $n ? (string) $n : null;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Demande')->schema([
                Forms\Components\Placeholder::make('ref')->label('Référence')->content(fn (?Demande $record) => $record?->reference),
                Forms\Components\Placeholder::make('typeLib')->label('Service')->content(fn (?Demande $record) => $record?->libelleType()),
                Forms\Components\Placeholder::make('visiteur')->label('Visiteur')
                    ->content(fn (?Demande $record) => $record?->membre ? new HtmlString(e($record->membre->name).'<br>'.e($record->membre->email).($record->membre->telephone ? '<br>'.e($record->membre->telephone) : '').($record->membre->pays ? '<br>'.e($record->membre->pays) : '')) : '—'),
                Forms\Components\Placeholder::make('envoyee')->label('Envoyée le')->content(fn (?Demande $record) => $record?->created_at?->format('d/m/Y à H:i')),
                Forms\Components\Placeholder::make('sujetLib')->label('Sujet')->content(fn (?Demande $record) => $record?->sujet)->columnSpanFull(),
                Forms\Components\Placeholder::make('detailsLib')->label('Détails')->columnSpanFull()
                    ->content(fn (?Demande $record) => new HtmlString(collect($record?->details ?? [])->reject(fn ($v, $k) => str_starts_with((string) $k, '_'))->map(fn ($v, $k) => $k === 'Photos'
                        ? '<strong>Photos</strong> :<br><span style="display:flex;flex-wrap:wrap;gap:8px;margin-top:6px">'.collect(preg_split('/\R/', (string) $v))->map(fn ($p) => '<a href="'.e($p).'" target="_blank" rel="noopener"><img src="'.e($p).'" alt="" style="width:120px;height:90px;object-fit:cover;border-radius:8px"></a>')->implode('').'</span>'
                        : '<strong>'.e($k).'</strong> : '.nl2br(e((string) $v)))->implode('<br>') ?: '—')),
                Forms\Components\Placeholder::make('messageLib')->label('Message du visiteur')->columnSpanFull()
                    ->content(fn (?Demande $record) => new HtmlString(nl2br(e((string) $record?->message)))),
            ])->columns(2),
            Forms\Components\Section::make('Traitement')->schema([
                Forms\Components\Select::make('statut')->label('Statut')->options(Demande::STATUTS)->required()->native(false),
                Forms\Components\Textarea::make('reponse')->label('Réponse au visiteur')->rows(8)->maxLength(8000)
                    ->helperText('À l’enregistrement, une réponse nouvelle ou modifiée est envoyée par e-mail au visiteur et s’affiche dans son espace. Le statut passe alors à « Réponse envoyée ».')
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference')->label('Référence')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('type')->label('Service')->badge()
                    ->formatStateUsing(fn (string $state): string => Demande::TYPES[$state] ?? $state),
                Tables\Columns\TextColumn::make('sujet')->label('Sujet')->wrap()->searchable(),
                Tables\Columns\TextColumn::make('membre.name')->label('Visiteur')->description(fn (Demande $record) => $record->membre?->email)->searchable(['name', 'email']),
                Tables\Columns\TextColumn::make('statut')->label('Statut')->badge()
                    ->formatStateUsing(fn (string $state): string => Demande::STATUTS[$state] ?? $state)
                    ->color(fn (string $state): string => Demande::COULEURS[$state] ?? 'gray'),
                Tables\Columns\TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('statut')->label('Statut')->options(Demande::STATUTS),
                Tables\Filters\SelectFilter::make('type')->label('Service')->options(Demande::TYPES),
            ])
            ->actions([Tables\Actions\EditAction::make()->label('Traiter')]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDemandes::route('/'),
            'edit' => Pages\EditDemande::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool { return self::equipe(); }
    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return self::equipe(); }
    public static function canDelete($record): bool { return false; }

    private static function equipe(): bool
    {
        $u = auth()->user();

        return $u instanceof User && $u->isEditor();
    }
}
