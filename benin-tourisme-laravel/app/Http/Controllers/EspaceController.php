<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Mail\EspaceMail;
use App\Models\AdCampaign;
use App\Models\Demande;
use App\Models\Membre;
use App\Support\EspaceTextes;
use App\Support\RapportTextes;
use App\Support\Regie;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as RegleMdp;
use Illuminate\View\View;

/**
 * « Mon espace » : inscription, connexion, mot de passe oublié, profil voyageur et
 * demandes (conseiller voyage, espace publicitaire) suivies par l'équipe Bonne Arrivée.
 * Garde d'authentification « membre », distincte du back-office.
 */
final class EspaceController extends Controller
{
    private const EQUIPE = 'contact@bonnearrivee.bj';

    public const INTERETS = [
        'culture' => 'Histoire et culture', 'vodun' => 'Vodun et spiritualité', 'nature' => 'Nature et parcs',
        'plages' => 'Plages et lagunes', 'gastronomie' => 'Gastronomie', 'fetes' => 'Fêtes et festivals',
        'racines' => 'Retour aux racines', 'affaires' => 'Voyage d’affaires',
    ];

    public const BESOINS = [
        'hebergement' => 'Hébergement', 'vehicule' => 'Véhicule avec chauffeur', 'guide' => 'Guide accompagnateur',
        'transfert' => 'Transfert aéroport', 'visa' => 'Visa / e-Visa', 'circuit' => 'Circuit organisé',
    ];

    /** Activités qui peuvent demander leur référencement sur le site. */
    public const ACTIVITES = [
        'agence' => 'Agence de voyage ou réceptive', 'hebergement' => 'Hôtel, auberge, maison d’hôtes',
        'restaurant' => 'Restaurant, maquis, café', 'sortie' => 'Bar, club, lieu de sortie',
        'activite' => 'Activité, loisir, visite', 'transport' => 'Transport, location de véhicule',
        'guide' => 'Guide touristique', 'artisan' => 'Artisan, boutique, marché',
        'evenement' => 'Événementiel, festival', 'bien-etre' => 'Bien-être, sport',
        'autre' => 'Autre activité liée au voyage',
    ];

    /** Forme : entreprise, professionnel indépendant ou particulier. */
    public const FORMES = [
        'entreprise' => 'Entreprise ou établissement', 'independant' => 'Professionnel indépendant', 'particulier' => 'Particulier',
    ];

    public const BUDGETS = [
        'moins-500k' => 'Moins de 500 000 FCFA', '500k-1-5m' => '500 000 à 1 500 000 FCFA',
        '1-5m-3m' => '1 500 000 à 3 000 000 FCFA', 'plus-3m' => 'Plus de 3 000 000 FCFA', 'inconnu' => 'Je ne sais pas encore',
    ];

    /** Langue de la page en cours (fr, en, es, pt, zh), fixée par langue(). */
    private string $l = 'fr';

    /** Choisit la langue de la requête et la retient pour le membre connecté. */
    private function langue(Request $request): string
    {
        $this->l = EspaceTextes::depuisRequete($request);
        $m = $this->garde()->user();
        if ($m instanceof Membre && $m->langue !== $this->l) {
            try {
                $m->forceFill(['langue' => $this->l])->saveQuietly();
            } catch (\Throwable) {
                // Sans conséquence pour la page.
            }
        }

        return $this->l;
    }

    private function t(string $cle, array $vars = []): string
    {
        return EspaceTextes::t($this->l, $cle, $vars);
    }

    /** E-mail au membre, dans sa langue (bonjour, texte, bouton, phrase de fin). */
    private function mailMembre(string $l, string $sujet, string $titre, array $paragraphes, string $bouton, string $lien): EspaceMail
    {
        $t = fn (string $c, array $v = []) => EspaceTextes::t($l, $c, $v);

        return new EspaceMail($sujet, $titre, [...$paragraphes, $t('mail_question')], $bouton, $lien, [], $l);
    }

    private function garde(): \Illuminate\Contracts\Auth\StatefulGuard
    {
        return Auth::guard('membre');
    }

    private function membre(): Membre
    {
        /** @var Membre */
        return $this->garde()->user();
    }

    /** Données communes aux vues (titre de page, profil d'en-tête du site). */
    private function vue(string $vue, string $titre, array $donnees = []): View
    {
        $l = $this->l;

        return view('pages.espace.'.$vue, $donnees + [
            'title' => $titre.' | Bonne Arrivée',
            'description' => EspaceTextes::t($l, 'page_desc'),
            'langueEspace' => $l,
            // Sélecteur de langue de l'en-tête : langue réelle de l'espace (adresse sans préfixe).
            'baLocale' => $l,
            't' => fn (string $cle, array $vars = []) => EspaceTextes::t($l, $cle, $vars),
            'liste' => fn (string $nom) => EspaceTextes::liste($l, $nom),
            'date' => fn ($d, bool $heure = false) => EspaceTextes::date($l, $d, $heure),
            'sujet' => fn (Demande $d) => EspaceTextes::sujet($l, $d),
            'libelleDetail' => fn (string $cle) => EspaceTextes::libelleDetail($l, $cle),
            'valeurDetail' => fn (string $cle, $val) => EspaceTextes::valeurDetail($l, $cle, (string) $val),
            'activeMenu' => null,
            'headProfile' => 'standard',
            'customContent' => null,
            'titrePage' => $titre,
            'membre' => $this->garde()->user(),
            // Connexion, inscription, mot de passe : page sobre, sans grande photo d'ouverture.
            'sansHero' => in_array($vue, ['connexion', 'inscription', 'oubli', 'reinitialiser'], true),
        ]);
    }

    /* ---------- Inscription et connexion ---------- */

    public function inscription(Request $request): View|RedirectResponse
    {
        $this->langue($request);

        return $this->garde()->check() ? redirect()->route('espace') : $this->vue('inscription', $this->t('page_inscription'));
    }

    public function inscrire(Request $request): RedirectResponse
    {
        $l = $this->langue($request);
        if (filled($request->input('site_web'))) {
            return redirect()->route('espace.inscription'); // pot de miel : robot
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190', 'unique:membres,email'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'pays' => ['nullable', 'string', 'max:80'],
            'password' => ['required', 'confirmed', RegleMdp::min(10)->letters()->numbers()],
            'accord' => ['accepted'],
        ], [
            'email.unique' => $this->t('err_email_pris'),
            'accord.accepted' => $this->t('err_accord'),
        ]);

        $membre = Membre::create([
            'name' => trim($data['name']), 'email' => mb_strtolower(trim($data['email'])), 'password' => $data['password'],
            'telephone' => $data['telephone'] ?? null, 'pays' => $data['pays'] ?? null, 'langue' => $l,
        ]);
        $this->garde()->login($membre, true);
        $request->session()->regenerate();
        $membre->forceFill(['derniere_connexion' => now()])->save();

        $this->envoyer($membre->email, $this->mailMembre($l,
            $this->t('mail_bienvenue_sujet'), $this->t('mail_bienvenue_titre', ['prenom' => $membre->prenom()]),
            [$this->t('mail_bienvenue_txt')],
            $this->t('mail_bienvenue_btn'), route('espace'),
        ));

        return redirect()->to(route('espace'))->with('espace_ok', $this->t('ok_bienvenue'));
    }

    public function connexion(Request $request): View|RedirectResponse
    {
        $this->langue($request);

        return $this->garde()->check() ? redirect()->route('espace') : $this->vue('connexion', $this->t('page_connexion'));
    }

    public function connecter(Request $request): RedirectResponse
    {
        $this->langue($request);
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (! $this->garde()->attempt(['email' => mb_strtolower(trim($data['email'])), 'password' => $data['password']], $request->boolean('souvenir'))) {
            // Formulaire de l'en-tête ou de la page : l'erreur s'affiche sur la page de connexion.
            return redirect()->route('espace.connexion')->withInput($request->only('email'))->withErrors(['email' => $this->t('err_identifiants')]);
        }
        $request->session()->regenerate();
        $this->membre()->forceFill(['derniere_connexion' => now(), 'langue' => $this->l])->save();

        return redirect()->intended(route('espace'));
    }

    /**
     * État de la session pour le panneau de connexion de l'en-tête (pages en cache) :
     * connecté ou non, prénom, et jeton de formulaire propre au visiteur.
     */
    public function etat(Request $request): \Illuminate\Http\JsonResponse
    {
        $m = $this->garde()->user();

        return response()->json([
            'connecte' => (bool) $m,
            'prenom' => $m instanceof Membre ? $m->prenom() : null,
            'jeton' => csrf_token(),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function deconnecter(Request $request): RedirectResponse
    {
        $this->langue($request);
        $this->garde()->logout();
        $request->session()->regenerateToken();

        return redirect()->route('espace.connexion')->with('espace_ok', $this->t('ok_deconnexion'));
    }

    /* ---------- Mot de passe oublié ---------- */

    public function oubli(Request $request): View
    {
        $this->langue($request);

        return $this->vue('oubli', $this->t('page_oubli'));
    }

    public function envoyerLien(Request $request): RedirectResponse
    {
        $l = $this->langue($request);
        $request->validate(['email' => ['required', 'email']]);
        try {
            // E-mail dans la langue de la page où le lien est demandé.
            Password::broker('membres')->sendResetLink(['email' => mb_strtolower(trim((string) $request->input('email')))], function (Membre $membre, string $jeton) use ($l): ?string {
                $membre->forceFill(['langue' => $l])->saveQuietly();
                $membre->sendPasswordResetNotification($jeton);

                return null;
            });
        } catch (\Throwable $e) {
            Log::error('Mon espace : envoi du lien de mot de passe impossible', ['erreur' => $e->getMessage()]);
        }

        // Même message que l'adresse existe ou non : rien n'indique qui est inscrit.
        return back()->with('espace_ok', $this->t('ok_lien'));
    }

    public function reinitialisation(Request $request, string $token): View
    {
        $this->langue($request);

        return $this->vue('reinitialiser', $this->t('page_reinit'), ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function reinitialiser(Request $request): RedirectResponse
    {
        $this->langue($request);
        $request->validate([
            'token' => ['required'], 'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', RegleMdp::min(10)->letters()->numbers()],
        ]);

        $statut = Password::broker('membres')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Membre $membre, string $mdp): void {
                $membre->forceFill(['password' => $mdp, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($membre));
            }
        );

        return $statut === Password::PASSWORD_RESET
            ? redirect()->route('espace.connexion')->with('espace_ok', $this->t('ok_mdp_change'))
            : back()->withInput($request->only('email'))->withErrors(['email' => $this->t('err_lien')]);
    }

    /* ---------- Tableau de bord et profil ---------- */

    public function tableau(Request $request): View
    {
        $this->langue($request);

        return $this->vue('tableau', $this->t('page_tableau'), ['demandes' => $this->membre()->demandes()->limit(5)->get()]);
    }

    public function profil(Request $request): View
    {
        $this->langue($request);

        return $this->vue('profil', $this->t('page_profil'), ['interets' => self::INTERETS]);
    }

    public function majProfil(Request $request): RedirectResponse
    {
        $this->langue($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'pays' => ['nullable', 'string', 'max:80'],
            'arrivee' => ['nullable', 'date'],
            'depart' => ['nullable', 'date', 'after_or_equal:arrivee'],
            'voyageurs' => ['nullable', 'integer', 'min:1', 'max:200'],
            'interets' => ['nullable', 'array'],
            'interets.*' => ['in:'.implode(',', array_keys(self::INTERETS))],
        ]);
        $this->membre()->update($data + ['interets' => []]);

        return back()->with('espace_ok', $this->t('ok_profil'));
    }

    public function majMotDePasse(Request $request): RedirectResponse
    {
        $this->langue($request);
        $request->validate([
            'actuel' => ['required', 'current_password:membre'],
            'password' => ['required', 'confirmed', RegleMdp::min(10)->letters()->numbers()],
        ], ['actuel.current_password' => $this->t('err_mdp_actuel')]);
        $this->membre()->forceFill(['password' => $request->input('password')])->save();

        return back()->with('espace_ok', $this->t('ok_mdp'));
    }

    /* ---------- Demandes ---------- */

    public function demandes(Request $request): View
    {
        $this->langue($request);

        return $this->vue('demandes', $this->t('page_demandes'), ['demandes' => $this->membre()->demandes()->paginate(15)]);
    }

    public function nouvelle(Request $request): View
    {
        $l = $this->langue($request);
        $type = array_key_exists((string) $request->query('type'), Demande::TYPES) ? (string) $request->query('type') : 'conseiller';
        $emplacements = [];
        foreach (AdCampaign::EMPLACEMENTS as $groupe => $liste) {
            foreach ($liste as $cle => $libelle) {
                $prix = Regie::prix($cle);
                // Nom de la page et position traduits ; le français reste celui de la régie.
                $page = $l === 'fr' ? str_replace('Organisez — ', '', $groupe) : RapportTextes::page($l, $cle);
                $complet = $l === 'fr' ? $libelle : RapportTextes::emplacement($l, $cle);
                $position = trim((string) preg_replace('/^'.preg_quote($page, '/').'\s*(—|·)\s*/u', '', $complet));
                $emplacements[$page][$cle] = ($position !== '' ? $position : $complet).($prix !== null ? ' · '.Regie::format($prix).' '.$this->t('par_mois') : '');
            }
        }

        return $this->vue('nouvelle', $this->t('type_'.$type), [
            'type' => $type, 'interets' => self::INTERETS, 'besoins' => self::BESOINS, 'budgets' => self::BUDGETS,
            'activites' => self::ACTIVITES, 'formes' => self::FORMES,
            'emplacements' => $emplacements, 'emplacementChoisi' => (string) $request->query('emplacement'),
        ]);
    }

    public function enregistrer(Request $request): RedirectResponse
    {
        $l = $this->langue($request);
        if (filled($request->input('site_web'))) {
            return redirect()->route('espace.demandes');
        }
        $type = (string) $request->input('type');
        abort_unless(array_key_exists($type, Demande::TYPES), 422);

        if ($type === 'conseiller') {
            $data = $request->validate([
                'arrivee' => ['nullable', 'date'], 'depart' => ['nullable', 'date', 'after_or_equal:arrivee'],
                'voyageurs' => ['nullable', 'integer', 'min:1', 'max:200'], 'villes' => ['nullable', 'string', 'max:300'],
                'interets' => ['nullable', 'array'], 'interets.*' => ['in:'.implode(',', array_keys(self::INTERETS))],
                'besoins' => ['nullable', 'array'], 'besoins.*' => ['in:'.implode(',', array_keys(self::BESOINS))],
                'budget' => ['nullable', 'in:'.implode(',', array_keys(self::BUDGETS))],
                'message' => ['required', 'string', 'min:10', 'max:4000'],
            ]);
            $details = [
                'Arrivée' => $data['arrivee'] ?? null, 'Départ' => $data['depart'] ?? null, 'Voyageurs' => $data['voyageurs'] ?? null,
                'Villes ou régions' => $data['villes'] ?? null,
                'Centres d’intérêt' => implode(', ', array_map(fn ($k) => self::INTERETS[$k], $data['interets'] ?? [])) ?: null,
                'Besoins' => implode(', ', array_map(fn ($k) => self::BESOINS[$k], $data['besoins'] ?? [])) ?: null,
                'Budget' => isset($data['budget']) ? self::BUDGETS[$data['budget']] : null,
            ];
            $sujet = 'Séjour au Bénin'.(! empty($data['arrivee']) ? ' à partir du '.\Illuminate\Support\Carbon::parse($data['arrivee'])->format('d/m/Y') : '');
            $sujetCle = ! empty($data['arrivee'])
                ? ['cle' => 'sujet_conseiller_date', 'vars' => ['date' => \Illuminate\Support\Carbon::parse($data['arrivee'])->format('Y-m-d')]]
                : ['cle' => 'sujet_conseiller', 'vars' => []];
        } elseif ($type === 'referencement') {
            $data = $request->validate([
                'nom' => ['required', 'string', 'max:160'],
                'activite' => ['required', 'in:'.implode(',', array_keys(self::ACTIVITES))],
                'forme' => ['required', 'in:'.implode(',', array_keys(self::FORMES))],
                'ville' => ['required', 'string', 'max:120'], 'adresse' => ['nullable', 'string', 'max:255'],
                'telephone' => ['required', 'string', 'max:40'], 'whatsapp' => ['nullable', 'string', 'max:40'],
                'email_pro' => ['nullable', 'email', 'max:190'], 'site' => ['nullable', 'string', 'max:255'],
                'horaires' => ['nullable', 'string', 'max:255'], 'prix' => ['nullable', 'string', 'max:255'],
                'agrement' => ['nullable', 'string', 'max:160'],
                'message' => ['required', 'string', 'min:30', 'max:4000'],
                'photos' => ['nullable', 'array', 'max:6'],
                'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
                'atteste' => ['accepted'],
            ], [
                'atteste.accepted' => $this->t('err_atteste'),
                'photos.max' => $this->t('err_photos_max'), 'photos.*.max' => $this->t('err_photo_poids'),
                'photos.*.image' => $this->t('err_photo_type'), 'photos.*.mimes' => $this->t('err_photo_type'),
                'message.min' => $this->t('err_presentation'),
            ], [
                'nom' => EspaceTextes::t($l, 'champ_nom_activite'), 'ville' => EspaceTextes::t($l, 'champ_ville'),
                'telephone' => EspaceTextes::t($l, 'champ_telephone'), 'message' => EspaceTextes::t($l, 'champ_presentation'),
            ]);

            // Photos : enregistrées puis allégées (1920 px au plus), originaux conservés.
            $photos = [];
            foreach ((array) $request->file('photos', []) as $f) {
                $chemin = $f->store('referencements/'.now()->format('Y/m'), 'public');
                if ($chemin) {
                    \App\Support\ImageOptimizer::optimiser(storage_path('app/public/'.$chemin));
                    $photos[] = url('/storage/'.$chemin);
                }
            }
            $details = [
                'Activité' => self::ACTIVITES[$data['activite']], 'Forme' => self::FORMES[$data['forme']],
                'Nom' => $data['nom'], 'Ville' => $data['ville'], 'Adresse' => $data['adresse'] ?? null,
                'Téléphone' => $data['telephone'], 'WhatsApp' => $data['whatsapp'] ?? null,
                'E-mail professionnel' => $data['email_pro'] ?? null, 'Site ou réseaux' => $data['site'] ?? null,
                'Horaires' => $data['horaires'] ?? null, 'Prix indicatifs' => $data['prix'] ?? null,
                'Agrément ou autorisation' => $data['agrement'] ?? null,
                'Photos' => $photos ? implode("\n", $photos) : null,
            ];
            $sujet = 'Référencement : '.$data['nom'].' ('.$data['ville'].')';
            $sujetCle = ['cle' => 'sujet_referencement', 'vars' => ['nom' => $data['nom'], 'ville' => $data['ville']]];
        } else {
            $cles = array_keys(AdCampaign::emplacements());
            $data = $request->validate([
                'entreprise' => ['required', 'string', 'max:160'], 'site' => ['nullable', 'string', 'max:200'],
                'emplacements' => ['required', 'array', 'min:1'], 'emplacements.*' => ['in:'.implode(',', $cles)],
                'debut' => ['nullable', 'date'], 'duree' => ['nullable', 'integer', 'min:1', 'max:24'],
                'message' => ['required', 'string', 'min:10', 'max:4000'],
            ], ['emplacements.required' => $this->t('err_emplacements'), 'emplacements.min' => $this->t('err_emplacements')]);
            $details = [
                'Entreprise' => $data['entreprise'], 'Site web' => $data['site'] ?? null,
                'Emplacements' => implode("\n", array_map(fn ($k) => AdCampaign::libelleEmplacement($k), $data['emplacements'])),
                'Début souhaité' => $data['debut'] ?? null, 'Durée' => ! empty($data['duree']) ? $data['duree'].' mois' : null,
            ];
            $sujet = 'Espace publicitaire : '.$data['entreprise'];
            $sujetCle = ['cle' => 'sujet_regie', 'vars' => ['nom' => $data['entreprise']]];
        }
        $details = array_filter($details, fn ($v) => filled($v));
        $detailsEquipe = $details;
        // Clé technique (non affichée) : permet de montrer le sujet dans la langue du visiteur.
        $details['_sujet'] = $sujetCle;

        $demande = $this->membre()->demandes()->create([
            'type' => $type, 'statut' => 'nouvelle', 'sujet' => $sujet, 'details' => $details, 'message' => trim($data['message']),
        ])->refresh();
        $m = $this->membre();

        $this->envoyer($m->email, $this->mailMembre($l,
            $this->t('mail_recue_sujet', ['ref' => $demande->reference]), $this->t('mail_recue_titre'),
            [$this->t('mail_bonjour', ['prenom' => $m->prenom()]), $this->t('mail_recue_txt', ['sujet' => EspaceTextes::sujet($l, $demande), 'ref' => $demande->reference])],
            $this->t('mail_recue_btn'), route('espace.demande', $demande),
        ));
        $this->envoyer(self::EQUIPE, new EspaceMail(
            'Nouvelle demande '.$demande->reference.' ('.$demande->libelleType().')', 'Nouvelle demande : '.$demande->libelleType(),
            [$m->name.' ('.$m->email.($m->telephone ? ', '.$m->telephone : '').') a envoyé une demande depuis Mon espace.', 'Message : '.$demande->message],
            'Traiter dans l’admin', $this->lienAdmin($demande), $detailsEquipe,
        ));

        return redirect()->route('espace.demande', $demande)->with('espace_ok', $this->t('ok_demande', ['ref' => $demande->reference]));
    }

    public function demande(Request $request, Demande $demande): View
    {
        $this->langue($request);
        abort_unless($demande->membre_id === $this->membre()->id, 404);

        return $this->vue('demande', $this->t('page_demande', ['ref' => $demande->reference]), [
            'demande' => $demande, 'details' => EspaceTextes::details($demande),
        ]);
    }

    public function annuler(Request $request, Demande $demande): RedirectResponse
    {
        $this->langue($request);
        abort_unless($demande->membre_id === $this->membre()->id, 404);
        if ($demande->annulable()) {
            $demande->update(['statut' => 'annulee']);
            $this->envoyer(self::EQUIPE, new EspaceMail('Demande annulée : '.$demande->reference, 'Demande annulée par le visiteur',
                [$this->membre()->name.' a annulé sa demande « '.$demande->sujet.' ».'], 'Voir dans l’admin', $this->lienAdmin($demande)));
        }

        return back()->with('espace_ok', $this->t('ok_annulee'));
    }

    /** Lien de la demande dans le back-office (sous-domaine d'administration compris). */
    private function lienAdmin(Demande $demande): string
    {
        try {
            return \App\Filament\Admin\Resources\DemandeResource::getUrl('edit', ['record' => $demande], panel: 'admin');
        } catch (\Throwable) {
            return url('/admin');
        }
    }

    /** Envoi d'e-mail qui ne fait jamais échouer la page (problème d'envoi : journalisé). */
    private function envoyer(string $a, EspaceMail $mail): void
    {
        try {
            Mail::to($a)->send($mail);
        } catch (\Throwable $e) {
            Log::error('Mon espace : e-mail non envoyé', ['sujet' => $mail->sujet, 'erreur' => $e->getMessage()]);
        }
    }
}
