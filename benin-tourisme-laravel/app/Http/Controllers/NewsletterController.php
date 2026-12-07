<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterConfirmation;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Lettre mensuelle : inscription en POST, double confirmation par e-mail,
 * désinscription en un clic. L'adresse n'apparaît jamais dans une URL.
 */
class NewsletterController extends Controller
{
    public function inscrire(Request $request): RedirectResponse
    {
        $retour = $this->retour($request);

        // Pot de miel : un robot remplit le champ caché, un humain non.
        if (filled($request->input('site_web'))) {
            return redirect($retour)->with('lettre_statut', 'envoye');
        }

        // Adresse invalide : retour vers la page avec le message (adresse avec
        // paramètre « lettre », donc hors du cache des pages).
        $validation = Validator::make($request->only('email'), ['email' => ['required', 'email:rfc', 'max:190']]);
        if ($validation->fails()) {
            return redirect($retour)->withErrors($validation)->withInput();
        }
        $email = Str::lower(trim((string) $validation->validated()['email']));

        try {
            $abonne = NewsletterSubscriber::firstOrNew(['email' => $email]);
        } catch (\Throwable $e) {
            // Table absente (migration non lancée) ou base indisponible.
            Log::error('Lettre : inscription impossible', ['erreur' => $e->getMessage()]);

            return redirect($retour)->with('lettre_statut', 'erreur');
        }
        if (! $abonne->exists || $abonne->token === null) {
            $abonne->token = Str::random(48);
        }
        $abonne->locale = app()->getLocale();
        $abonne->source = Str::limit((string) parse_url($retour, PHP_URL_PATH), 115, '');
        if ($abonne->unsubscribed_at !== null) {
            // Réinscription : nouvelle confirmation demandée.
            $abonne->unsubscribed_at = null;
            $abonne->confirmed_at = null;
        }
        $abonne->save();

        if ($abonne->confirmed_at === null) {
            try {
                Mail::to($abonne->email)->send(new NewsletterConfirmation($abonne));
            } catch (\Throwable $e) {
                Log::warning('Lettre : e-mail de confirmation non envoyé', ['erreur' => $e->getMessage()]);

                return redirect($retour)->with('lettre_statut', 'erreur');
            }
        }

        return redirect($retour)->with('lettre_statut', $abonne->confirmed_at ? 'deja' : 'envoye');
    }

    public function confirmer(string $token): RedirectResponse
    {
        $abonne = NewsletterSubscriber::where('token', $token)->first();
        if ($abonne) {
            $abonne->forceFill(['confirmed_at' => $abonne->confirmed_at ?? now(), 'unsubscribed_at' => null])->save();
        }

        return redirect('/?lettre=1#lettre')->with('lettre_statut', $abonne ? 'confirme' : 'lien');
    }

    public function desinscrire(string $token): RedirectResponse
    {
        $abonne = NewsletterSubscriber::where('token', $token)->first();
        if ($abonne && $abonne->unsubscribed_at === null) {
            $abonne->forceFill(['unsubscribed_at' => now()])->save();
        }

        return redirect('/?lettre=1#lettre')->with('lettre_statut', $abonne ? 'desinscrit' : 'lien');
    }

    private function retour(Request $request): string
    {
        $precedente = url()->previous();
        $hote = parse_url($precedente, PHP_URL_HOST);

        $page = $hote === null || $hote === $request->getHost() ? $precedente : url('/');
        $page = preg_replace('/#.*$/', '', $page) ?? $page;
        $page = rtrim(preg_replace('/([?&])lettre=1(&|$)/', '$1', $page) ?? $page, '?&');

        // Paramètre « lettre » : la page de retour, qui affiche le message, est
        // servie fraîche et non depuis le cache des pages (voir PageCache).
        return $page.(str_contains($page, '?') ? '&' : '?').'lettre=1#lettre';
    }
}
