<?php

namespace App\Filament\Admin\Resources\DemandeResource\Pages;

use App\Filament\Admin\Resources\DemandeResource;
use App\Mail\EspaceMail;
use App\Models\Demande;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EditDemande extends EditRecord
{
    protected static string $resource = DemandeResource::class;

    private ?string $ancienneReponse = null;

    public function getTitle(): string
    {
        return 'Demande '.$this->record->reference;
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function beforeSave(): void
    {
        $this->ancienneReponse = (string) $this->record->getOriginal('reponse');
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $reponse = trim((string) ($data['reponse'] ?? ''));
        if ($reponse !== '' && $reponse !== trim((string) $this->record->getOriginal('reponse'))) {
            $data['repondu_at'] = now();
            if (in_array($data['statut'] ?? 'nouvelle', ['nouvelle', 'en_cours'], true)) {
                $data['statut'] = 'repondue';
            }
        }

        return $data;
    }

    protected function afterSave(): void
    {
        /** @var Demande $d */
        $d = $this->record;
        $reponse = trim((string) $d->reponse);
        if ($reponse === '' || $reponse === trim((string) $this->ancienneReponse) || ! $d->membre) {
            return;
        }
        try {
            Mail::to($d->membre->email)->send(new EspaceMail(
                'Réponse à votre demande '.$d->reference,
                'Nous avons répondu à votre demande',
                ['Bonjour '.$d->membre->prenom().',', 'Voici notre réponse à votre demande « '.$d->sujet.' » :', $reponse, 'Vous la retrouvez aussi dans votre espace. Pour nous répondre, répondez simplement à cet e-mail.'],
                'Voir dans mon espace',
                route('espace.demande', $d),
            ));
            Notification::make()->title('Réponse envoyée')->body('Le visiteur a reçu la réponse par e-mail.')->success()->send();
        } catch (\Throwable $e) {
            Log::error('Mon espace : réponse non envoyée par e-mail', ['demande' => $d->id, 'erreur' => $e->getMessage()]);
            Notification::make()->title('Réponse enregistrée, e-mail non envoyé')->body('Le visiteur la verra dans son espace. Vérifiez la configuration d’envoi des e-mails.')->warning()->send();
        }
    }
}
