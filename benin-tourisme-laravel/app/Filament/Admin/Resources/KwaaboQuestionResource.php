<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KwaaboQuestionResource\Pages;
use App\Models\KwaaboQuestion;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Journal des questions posées au guide KWAABO (lecture seule).
 *
 * Sert surtout à repérer les sujets que le site ne couvre pas encore : les questions
 * dont la réponse est venue du web, ou qui sont restées sans réponse, sont autant
 * d'idées de pages ou d'articles à écrire.
 */
class KwaaboQuestionResource extends Resource
{
    protected static ?string $model = KwaaboQuestion::class;
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $modelLabel = 'Question à Kwaabo';
    protected static ?string $pluralModelLabel = 'Questions à Kwaabo';
    protected static ?string $navigationLabel = 'Questions à Kwaabo';
    protected static ?string $navigationGroup = 'Kwaabo, le guide';
    protected static ?int $navigationSort = 50;

    /** Libellés lisibles de l'origine de la réponse. */
    public const ORIGINES = [
        'site' => 'Trouvée sur le site',
        'site+web' => 'Site et web',
        'web' => 'Trouvée sur le web',
        'aucune' => 'Sans réponse',
        'salutation' => 'Salutation',
        'hors_sujet' => 'Hors sujet',
        'erreur' => 'Erreur technique',
    ];

    public const LANGUES = ['fr' => 'Français', 'en' => 'Anglais', 'es' => 'Espagnol', 'pt' => 'Portugais', 'zh' => 'Chinois'];

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label('Date')
                    ->dateTime('d/m/Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('question')->label('Question')
                    ->searchable()->wrap()->limit(220),
                Tables\Columns\TextColumn::make('origine')->label('Réponse')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => self::ORIGINES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'site' => 'success',
                        'site+web' => 'info',
                        'web' => 'warning',
                        'aucune', 'erreur' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('locale')->label('Langue')
                    ->formatStateUsing(fn (string $state): string => self::LANGUES[$state] ?? $state)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('pages')->label('Pages lues')
                    ->formatStateUsing(fn ($state): string => is_array($state) ? implode("\n", $state) : (string) $state)
                    ->listWithLineBreaks()->limitList(3)->expandableLimitedList()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('sources')->label('Sources web et site')
                    ->listWithLineBreaks()->limitList(3)->expandableLimitedList()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('duree_ms')->label('Durée')
                    ->formatStateUsing(fn ($state): string => number_format(((int) $state) / 1000, 1, ',', ' ').' s')
                    ->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('origine')->label('Réponse')
                    ->options(self::ORIGINES)->multiple(),
                Tables\Filters\SelectFilter::make('locale')->label('Langue')
                    ->options(self::LANGUES),
            ])
            ->actions([])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKwaaboQuestions::route('/'),
        ];
    }

    public static function canViewAny(): bool { return self::isAdmin(); }
    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }
    public static function canDelete($record): bool { return self::isAdmin(); }
    public static function canDeleteAny(): bool { return self::isAdmin(); }

    private static function isAdmin(): bool
    {
        $u = auth()->user();

        return $u instanceof User && $u->isAdmin();
    }
}
