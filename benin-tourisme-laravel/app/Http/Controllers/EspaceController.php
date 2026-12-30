<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Mail\EspaceMail;
use App\Models\AdCampaign;
use App\Models\Demande;
use App\Models\Membre;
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
        return view('pages.espace.'.$vue, $donnees + [
            'title' => $titre.' | Bonne Arrivée',
            'description' => 'Votre espace Bonne Arrivée : demandes au conseiller voyage et à la régie publicitaire, suivi et réponses.',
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

    public function inscription(): View|RedirectResponse
    {
        return $this->garde()->check() ? redirect()->route('espace') : $this->vue('inscription', 'Créer mon espace');
    }

    public function inscrire(Request $request): RedirectResponse
    {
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
            'email.unique' => 'Un espace existe déjà avec cette adresse : connectez-vous ou utilisez « Mot de passe oublié ».',
            'accord.accepted' => 'Merci d’accepter les conditions d’utilisation de vos données.',
        ], ['name' => 'nom', 'password' => 'mot de passe', 'telephone' => 'téléphone']);

        $membre = Membre::create([
            'name' => trim($data['name']), 'email' => mb_strtolower(trim($data['email'])), 'password' => $data['password'],
            'telephone' => $data['telephone'] ?? null, 'pays' => $data['pays'] ?? null,
        ]);
        $this->garde()->login($membre, true);
        $request->session()->regenerate();
        $membre->forceFill(['derniere_connexion' => now()])->save();

        $this->envoyer($membre->email, new EspaceMail(
            'Bienvenue dans votre espace Bonne Arrivée', 'Bienvenue, '.$membre->prenom().' !',
            ['Votre espace Bonne Arrivée est prêt. Vous pouvez y demander l’aide de notre conseiller voyage pour préparer votre séjour au Bénin, réserver un espace publicitaire sur le site et suivre nos réponses.',
             'Une question ? Répondez simplement à cet e-mail.'],
            'Ouvrir mon espace', route('espace'),
        ));

        return redirect()->route('espace')->with('espace_ok', 'Bienvenue ! Votre espace est créé.');
    }

    public function connexion(): View|RedirectResponse
    {
        return $this->garde()->check() ? redirect()->route('espace') : $this->vue('connexion', 'Connexion');
    }

    public function connecter(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (! $this->garde()->attempt(['email' => mb_strtolower(trim($data['email'])), 'password' => $data['password']], $request->boolean('souvenir'))) {
            // Formulaire de l'en-tête ou de la page : l'erreur s'affiche sur la page de connexion.
            return redirect()->route('espace.connexion')->withInput($request->only('email'))->withErrors(['email' => 'Adresse ou mot de passe incorrect.']);
        }
        $request->session()->regenerate();
        $this->membre()->forceFill(['derniere_connexion' => now()])->save();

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
        $this->garde()->logout();
        $request->session()->regenerateToken();

        return redirect()->route('espace.connexion')->with('espace_ok', 'Vous êtes déconnecté. À bientôt !');
    }

    /* ---------- Mot de passe oublié ---------- */

    public function oubli(): View
    {
        return $this->vue('oubli', 'Mot de passe oublié');
    }

    public function envoyerLien(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);
        try {
            Password::broker('membres')->sendResetLink(['email' => mb_strtolower(trim((string) $request->input('email')))]);
        } catch (\Throwable $e) {
            Log::error('Mon espace : envoi du lien de mot de passe impossible', ['erreur' => $e->getMessage()]);
        }

        // Même message que l'adresse existe ou non : rien n'indique qui est inscrit.
        return back()->with('espace_ok', 'Si un espace existe avec cette adresse, un e-mail vient de vous être envoyé avec un lien pour choisir un nouveau mot de passe.');
    }

    public function reinitialisation(Request $request, string $token): View
    {
        return $this->vue('reinitialiser', 'Nouveau mot de passe', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function reinitialiser(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'], 'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', RegleMdp::min(10)->letters()->numbers()],
        ], [], ['password' => 'mot de passe']);

        $statut = Password::broker('membres')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Membre $membre, string $mdp): void {
                $membre->forceFill(['password' => $mdp, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($membre));
            }
        );

        return $statut === Password::PASSWORD_RESET
            ? redirect()->route('espace.connexion')->with('espace_ok', 'Mot de passe changé : vous pouvez vous connecter.')
            : back()->withInput($request->only('email'))->withErrors(['email' => 'Ce lien n’est plus valable. Demandez-en un nouveau.']);
    }

    /* ---------- Tableau de bord et profil ---------- */

    public function tableau(): View
    {
        return $this->vue('tableau', 'Mon espace', ['demandes' => $this->membre()->demandes()->limit(5)->get()]);
    }

    public function profil(): View
    {
        return $this->vue('profil', 'Mon profil voyageur', ['interets' => self::INTERETS]);
    }

    public function majProfil(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'pays' => ['nullable', 'string', 'max:80'],
            'arrivee' => ['nullable', 'date'],
            'depart' => ['nullable', 'date', 'after_or_equal:arrivee'],
            'voyageurs' => ['nullable', 'integer', 'min:1', 'max:200'],
            'interets' => ['nullable', 'array'],
            'interets.*' => ['in:'.implode(',', array_keys(self::INTERETS))],
        ], [], ['name' => 'nom', 'arrivee' => 'date d’arrivée', 'depart' => 'date de départ']);
        $this->membre()->update($data + ['interets' => []]);

        return back()->with('espace_ok', 'Profil enregistré.');
    }

    public function majMotDePasse(Request $request): RedirectResponse
    {
        $request->validate([
            'actuel' => ['required', 'current_password:membre'],
            'password' => ['required', 'confirmed', RegleMdp::min(10)->letters()->numbers()],
        ], ['actuel.current_password' => 'Le mot de passe actuel est incorrect.'], ['password' => 'nouveau mot de passe']);
        $this->membre()->forceFill(['password' => $request->input('password')])->save();

        return back()->with('espace_ok', 'Mot de passe modifié.');
    }

    /* ---------- Demandes ---------- */

    public function demandes(): View
    {
        return $this->vue('demandes', 'Mes demandes', ['demandes' => $this->membre()->demandes()->paginate(15)]);
    }

    public function nouvelle(Request $request): View
    {
        $type = array_key_exists((string) $request->query('type'), Demande::TYPES) ? (string) $request->query('type') : 'conseiller';
        $emplacements = [];
        foreach (AdCampaign::EMPLACEMENTS as $groupe => $liste) {
            foreach ($liste as $cle => $libelle) {
                $prix = Regie::prix($cle);
                $emplacements[str_replace('Organisez — ', '', $groupe)][$cle] = $libelle.($prix !== null ? ' · '.Regie::format($prix).' / mois' : '');
            }
        }

        return $this->vue('nouvelle', Demande::TYPES[$type], [
            'type' => $type, 'interets' => self::INTERETS, 'besoins' => self::BESOINS, 'budgets' => self::BUDGETS,
            'activites' => self::ACTIVITES, 'formes' => self::FORMES,
            'emplacements' => $emplacements, 'emplacementChoisi' => (string) $request->query('emplacement'),
        ]);
    }

    public function enregistrer(Request $request): RedirectResponse
    {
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
            ], [], ['arrivee' => 'date d’arrivée', 'depart' => 'date de départ']);
            $details = [
                'Arrivée' => $data['arrivee'] ?? null, 'Départ' => $data['depart'] ?? null, 'Voyageurs' => $data['voyageurs'] ?? null,
                'Villes ou régions' => $data['villes'] ?? null,
                'Centres d’intérêt' => implode(', ', array_map(fn ($k) => self::INTERETS[$k], $data['interets'] ?? [])) ?: null,
                'Besoins' => implode(', ', array_map(fn ($k) => self::BESOINS[$k], $data['besoins'] ?? [])) ?: null,
                'Budget' => isset($data['budget']) ? self::BUDGETS[$data['budget']] : null,
            ];
            $sujet = 'Séjour au Bénin'.(! empty($data['arrivee']) ? ' à partir du '.\Illuminate\Support\Carbon::parse($data['arrivee'])->format('d/m/Y') : '');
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
                'atteste.accepted' => 'Merci de confirmer que vous représentez cette activité et que les informations sont exactes.',
                'photos.max' => 'Six photos au maximum.', 'photos.*.max' => 'Chaque photo doit peser moins de 8 Mo.',
                'photos.*.image' => 'Les photos doivent être des images (JPG, PNG ou WebP).',
                'message.min' => 'Présentez votre activité en quelques phrases (30 caractères au minimum).',
            ], ['nom' => 'nom de l’activité', 'ville' => 'ville', 'telephone' => 'téléphone', 'message' => 'présentation']);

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
        } else {
            $cles = array_keys(AdCampaign::emplacements());
            $data = $request->validate([
                'entreprise' => ['required', 'string', 'max:160'], 'site' => ['nullable', 'string', 'max:200'],
                'emplacements' => ['required', 'array', 'min:1'], 'emplacements.*' => ['in:'.implode(',', $cles)],
                'debut' => ['nullable', 'date'], 'duree' => ['nullable', 'integer', 'min:1', 'max:24'],
                'message' => ['required', 'string', 'min:10', 'max:4000'],
            ], ['emplacements.required' => 'Choisissez au moins un emplacement.']);
            $details = [
                'Entreprise' => $data['entreprise'], 'Site web' => $data['site'] ?? null,
                'Emplacements' => implode("\n", array_map(fn ($k) => AdCampaign::libelleEmplacement($k), $data['emplacements'])),
                'Début souhaité' => $data['debut'] ?? null, 'Durée' => ! empty($data['duree']) ? $data['duree'].' mois' : null,
            ];
            $sujet = 'Espace publicitaire : '.$data['entreprise'];
        }
        $details = array_filter($details, fn ($v) => filled($v));

        $demande = $this->membre()->demandes()->create([
            'type' => $type, 'statut' => 'nouvelle', 'sujet' => $sujet, 'details' => $details, 'message' => trim($data['message']),
        ])->refresh();
        $m = $this->membre();

        $this->envoyer($m->email, new EspaceMail(
            'Demande reçue : '.$demande->reference, 'Nous avons bien reçu votre demande',
            ['Bonjour '.$m->prenom().',', 'Merci ! Votre demande « '.$demande->sujet.' » est bien enregistrée sous la référence '.$demande->reference.'. Notre équipe vous répond en général sous 24 à 48 heures ouvrées. Vous serez prévenu par e-mail et retrouverez la réponse dans votre espace.'],
            'Suivre ma demande', route('espace.demande', $demande),
        ));
        $this->envoyer(self::EQUIPE, new EspaceMail(
            'Nouvelle demande '.$demande->reference.' ('.$demande->libelleType().')', 'Nouvelle demande : '.$demande->libelleType(),
            [$m->name.' ('.$m->email.($m->telephone ? ', '.$m->telephone : '').') a envoyé une demande depuis Mon espace.', 'Message : '.$demande->message],
            'Traiter dans l’admin', $this->lienAdmin($demande), $details,
        ));

        return redirect()->route('espace.demande', $demande)->with('espace_ok', 'Demande envoyée. Référence : '.$demande->reference.'.');
    }

    public function demande(Demande $demande): View
    {
        abort_unless($demande->membre_id === $this->membre()->id, 404);

        return $this->vue('demande', 'Demande '.$demande->reference, ['demande' => $demande]);
    }

    public function annuler(Demande $demande): RedirectResponse
    {
        abort_unless($demande->membre_id === $this->membre()->id, 404);
        if ($demande->annulable()) {
            $demande->update(['statut' => 'annulee']);
            $this->envoyer(self::EQUIPE, new EspaceMail('Demande annulée : '.$demande->reference, 'Demande annulée par le visiteur',
                [$this->membre()->name.' a annulé sa demande « '.$demande->sujet.' ».'], 'Voir dans l’admin', $this->lienAdmin($demande)));
        }

        return back()->with('espace_ok', 'Demande annulée.');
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
