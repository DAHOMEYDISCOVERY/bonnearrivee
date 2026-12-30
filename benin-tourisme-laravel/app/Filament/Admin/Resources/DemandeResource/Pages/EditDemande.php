<?php

namespace App\Filament\Admin\Resources\DemandeResource\Pages;

use App\Filament\Admin\Resources\DemandeResource;
use App\Mail\EspaceMail;
use App\Models\Demande;
use App\Support\EspaceTextes;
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
            // E-mail dans la langue du visiteur (celle de son espace) ; la réponse reste telle qu'écrite.
            $l = EspaceTextes::valide($d->membre->langue);
            $t = fn (string $c, array $v = []) => EspaceTextes::t($l, $c, $v);
            Mail::to($d->membre->email)->send(new EspaceMail(
                $t('mail_reponse_sujet', ['ref' => $d->reference]),
                $t('mail_reponse_titre'),
                [$t('mail_bonjour', ['prenom' => $d->membre->prenom()]), $t('mail_reponse_intro', ['sujet' => EspaceTextes::sujet($l, $d)]), $reponse, $t('mail_reponse_fin')],
                $t('mail_reponse_btn'),
                route('espace.demande', $d),
                [],
                $l,
            ));
            Notification::make()->title('Réponse envoyée')->body('Le visiteur a reçu la réponse par e-mail.')->success()->send();
        } catch (\Throwable $e) {
            Log::error('Mon espace : réponse non envoyée par e-mail', ['demande' => $d->id, 'erreur' => $e->getMessage()]);
            Notification::make()->title('Réponse enregistrée, e-mail non envoyé')->body('Le visiteur la verra dans son espace. Vérifiez la configuration d’envoi des e-mails.')->warning()->send();
        }
    }
}
