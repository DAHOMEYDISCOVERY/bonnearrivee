<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\MembreResource\Pages;
use App\Models\Membre;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Comptes « Mon espace » des visiteurs (lecture seule) : qui s'est inscrit, quand,
 * et combien de demandes il a envoyées. Ces comptes n'ont aucun accès à l'administration.
 */
class MembreResource extends Resource
{
    protected static ?string $model = Membre::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $modelLabel = 'Visiteur inscrit';
    protected static ?string $pluralModelLabel = 'Visiteurs inscrits';
    protected static ?string $navigationGroup = 'Mon espace (visiteurs)';
    protected static ?int $navigationSort = 20;

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (\Illuminate\Database\Eloquent\Builder $query) => $query->withCount('demandes'))
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nom')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->label('E-mail')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('telephone')->label('Téléphone')->placeholder('—')->toggleable(),
                Tables\Columns\TextColumn::make('pays')->label('Pays')->placeholder('—')->toggleable(),
                Tables\Columns\TextColumn::make('arrivee')->label('Arrivée')->date('d/m/Y')->placeholder('—')->sortable(),
                Tables\Columns\TextColumn::make('demandes_count')->label('Demandes')->alignEnd()->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('Inscrit le')->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('derniere_connexion')->label('Dernière connexion')->since()->placeholder('—')->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\Action::make('demandes')->label('Ses demandes')->icon('heroicon-o-inbox')
                    ->url(fn (Membre $record): string => DemandeResource::getUrl('index', ['tableSearch' => $record->email])),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListMembres::route('/')];
    }

    public static function canViewAny(): bool { return self::equipe(); }
    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }
    public static function canDelete($record): bool { return false; }

    private static function equipe(): bool
    {
        $u = auth()->user();

        return $u instanceof User && $u->isEditor();
    }
}
