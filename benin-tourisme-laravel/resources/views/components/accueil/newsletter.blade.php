{{-- Section newsletter — layout éditorial 2 colonnes : à gauche un titre
     serif + une accroche, à droite un formulaire d'inscription sobre.
     Conserve le fond bg-primary (vert Dahomey Discovery) du thème Woody. --}}
<div class="page-section page-section-4" id="pageSection-4">
    <span id="lettre" class="benin-newsletter__ancre" aria-hidden="true"></span>
    <section class="section bg-primary benin-newsletter padd-top-md padd-bottom-md marg-top-none marg-bottom-none">
        <div class="grid-container">
            <div class="benin-newsletter__inner">
                <div class="benin-newsletter__lead">
                    <span class="benin-newsletter__eyebrow">L'infolettre</span>
                    <h2 class="benin-newsletter__title">Le Bénin, chaque mois dans votre boîte.</h2>
                    <p class="benin-newsletter__intro">Récits de voyage, agenda culturel et coups de cœur de la rédaction. Une seule édition par mois, jamais de spam.</p>
                </div>
                {{-- Inscription en POST (l'adresse n'apparaît jamais dans l'URL),
                     enregistrée sur le site avec double confirmation par e-mail
                     (App\Http\Controllers\NewsletterController). --}}
                <form action="/lettre/inscription" method="post" class="benin-newsletter__form" aria-label="Formulaire d'inscription à l'infolettre">
                    @csrf
                    <div class="benin-newsletter__piege" aria-hidden="true" style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden">
                        <label for="benin-nl-site">Ne pas remplir</label>
                        <input type="text" id="benin-nl-site" name="site_web" tabindex="-1" autocomplete="off">
                    </div>
                    <label for="benin-nl-email" class="benin-newsletter__label">Votre adresse e-mail</label>
                    <div class="benin-newsletter__row">
                        <input type="email"
                               id="benin-nl-email"
                               name="email"
                               class="benin-newsletter__input"
                               placeholder="prenom.nom@exemple.com"
                               autocomplete="email"
                               required>
                        <button type="submit" class="benin-newsletter__button">
                            <span>S'inscrire</span>
                            <span aria-hidden="true" class="benin-newsletter__arrow">→</span>
                        </button>
                    </div>
@php
    $__lettre = session('lettre_statut');
    $__lettreMsg = [
        'envoye' => 'Merci ! Un e-mail de confirmation vient de vous être envoyé : cliquez sur le lien qu\'il contient pour valider votre inscription.',
        'deja' => 'Cette adresse est déjà inscrite : vous recevez bien la lettre.',
        'confirme' => 'C\'est confirmé ! Vous recevrez la prochaine lettre de Bonne Arrivée.',
        'desinscrit' => 'Votre désinscription est prise en compte. Vous pouvez vous réinscrire quand vous le souhaitez.',
        'lien' => 'Ce lien n\'est plus valide. Inscrivez-vous de nouveau ci-dessus.',
        'erreur' => 'L\'inscription n\'a pas pu aboutir. Merci de réessayer dans quelques minutes.',
    ][$__lettre] ?? null;
@endphp
@if ($__lettreMsg)
                    <p class="benin-newsletter__statut" role="status" style="margin:.9rem 0 0;padding:.8rem 1rem;border-radius:12px;background:#ffffff;color:#0b3d2c;font-weight:600;line-height:1.45">{{ $__lettreMsg }}</p>
@endif
@error('email')
                    <p class="benin-newsletter__statut" role="alert" style="margin:.9rem 0 0;padding:.8rem 1rem;border-radius:12px;background:#ffffff;color:#8a1c1c;font-weight:600">Merci d'indiquer une adresse e-mail valide.</p>
@enderror
                    <p class="benin-newsletter__legal">
                        En vous inscrivant, vous acceptez notre <a href="/mentions-legales">politique de confidentialité</a>. Confirmation par e-mail, désabonnement en un clic.
                    </p>
                </form>
            </div>
        </div>
    </section>
</div>
