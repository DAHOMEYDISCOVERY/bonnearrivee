<?php

namespace App\Filament\Admin\Pages;

use App\Models\SiteSetting;
use App\Support\Regie;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/**
 * Tarifs de la régie publicitaire : prix mensuel par position de bannière
 * (haut, milieu, bas de page). Ils s'affichent sur la page publique
 * /regie-publicitaire (grille, maquette, calculateur) et dans la liste des campagnes.
 */
class RegieTarifsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Tarifs de la régie';
    protected static ?string $navigationGroup = 'Espace publicitaire';
    protected static ?string $title = 'Tarifs de la régie publicitaire';
    protected static ?int $navigationSort = 21;
    protected static string $view = 'filament.admin.pages.regie-tarifs';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        $u = \auth()->user();

        return $u instanceof \App\Models\User && $u->isAdmin();
    }

    public function mount(): void
    {
        $this->form->fill(Regie::tarifs() + ['mention' => Regie::mention()]);
    }

    public function form(Form $form): Form
    {
        $prix = fn (string $cle, string $label) => TextInput::make($cle)
            ->label($label)->numeric()->minValue(0)->step(1000)->required()
            ->suffix('F CFA / mois');

        return $form
            ->schema([
                Section::make('Prix par emplacement')
                    ->description('Prix mensuel d’une bannière selon sa position dans la page. Il s’applique à toutes les pages Organisez.')
                    ->schema([
                        $prix('haut', 'Haut de page'),
                        $prix('milieu', 'Milieu de page'),
                        $prix('bas', 'Bas de page'),
                    ])->columns(3),
                Section::make('Mention')
                    ->schema([
                        TextInput::make('mention')->label('Mention sous le calculateur')->maxLength(160)
                            ->placeholder('Tarifs hors frais de création de visuel.'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $s = $this->form->getState();
        SiteSetting::write(Regie::CLE, [
            'haut' => (int) $s['haut'],
            'milieu' => (int) $s['milieu'],
            'bas' => (int) $s['bas'],
            'mention' => trim((string) ($s['mention'] ?? '')),
        ]);

        Notification::make()->title('Tarifs enregistrés')->body('La page Régie publicitaire affiche désormais ces prix.')->success()->send();
    }

    public function resetDefaults(): void
    {
        SiteSetting::forgetKey(Regie::CLE);
        $this->form->fill(Regie::tarifs() + ['mention' => Regie::mention()]);
        Notification::make()->title('Tarifs par défaut rétablis')->success()->send();
    }

    public function getViewData(): array
    {
        return ['emplacements' => Regie::emplacements()];
    }
}
