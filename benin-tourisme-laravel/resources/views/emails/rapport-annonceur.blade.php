@php
    // Phrases préparées ici : aucune directive au milieu du texte (sinon elle s'affiche telle quelle).
    $intro = count($titres)
        ? 'Votre campagne « '.implode(' », « ', $titres).' » est en ligne sur bonnearrivee.bj.'
        : 'Votre espace publicitaire sur bonnearrivee.bj est prêt.';
    $detailPages = count($pages) ? 'le détail par page : '.implode(', ', $pages).'.' : 'le détail par page.';
@endphp
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<title>Votre rapport de diffusion sur Bonne Arrivée</title>
<style>
    body{margin:0;padding:0;-webkit-text-size-adjust:100%}
    @media only screen and (max-width:620px){
        .cadre{padding:16px 10px !important}
        .carte{width:100% !important;border-radius:10px !important}
        .entete{padding:22px 20px !important}
        .corps{padding:24px 20px !important}
        .pied{padding:14px 20px !important}
        .titre{font-size:21px !important}
        .bouton{display:block !important;text-align:center !important;padding:15px 20px !important}
    }
</style>
</head>
<body style="margin:0;padding:0;background:#f6f4ef;font-family:'Segoe UI',Roboto,Arial,sans-serif;color:#0b3d2c">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f6f4ef">
    <tr><td class="cadre" align="center" style="padding:32px 16px">
    <table role="presentation" class="carte" width="580" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:580px;background:#ffffff;border-radius:14px;overflow:hidden">
        <tr><td class="entete" style="background:#0b3d2c;padding:26px 32px;color:#ffffff">
            <div style="font-size:12px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#fcd116">Bonne Arrivée · Régie publicitaire</div>
            <div class="titre" style="font-size:24px;font-weight:800;margin-top:8px;line-height:1.25;color:#ffffff">Votre rapport de diffusion</div>
        </td></tr>
        <tr><td class="corps" style="padding:32px">
            <p style="margin:0 0 16px;font-size:16px;line-height:1.6">Bonjour,</p>
            @if ($mot !== '')
            <p style="margin:0 0 16px;font-size:16px;line-height:1.6">{!! nl2br(e($mot)) !!}</p>
            @endif
            <p style="margin:0 0 16px;font-size:16px;line-height:1.6">{{ $intro }} Vous pouvez suivre ses résultats à tout moment, en direct, sur votre rapport personnel.</p>
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td align="center" style="padding:14px 0 28px">
                <a class="bouton" href="{{ $lien }}" style="display:inline-block;padding:15px 34px;background:#fcd116;color:#0b3d2c;text-decoration:none;border-radius:999px;font-weight:800;font-size:16px">Voir mon rapport</a>
            </td></tr></table>
            <p style="margin:0 0 8px;font-size:15px;line-height:1.6">Vous y trouverez :</p>
            <ul style="margin:0 0 18px;padding-left:20px;font-size:15px;line-height:1.7">
                <li>le nombre d’affichages et de clics vers votre site, et le taux de clic ;</li>
                <li>l’évolution jour par jour, sur 7, 30 ou 90 jours ;</li>
                <li>{{ $detailPages }}</li>
            </ul>
            <p style="margin:0 0 18px;font-size:15px;line-height:1.6">Les chiffres se mettent à jour en continu. Gardez ce lien dans vos favoris : il reste valable pour toutes vos campagnes, présentes et à venir. Le rapport peut aussi être enregistré en PDF.</p>
            <p style="margin:0 0 6px;font-size:13px;line-height:1.55;color:#5b6b63">Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :</p>
            <p style="margin:0 0 20px;font-size:13px;line-height:1.5;word-break:break-all"><a href="{{ $lien }}" style="color:#0b3d2c">{{ $lien }}</a></p>
            <p style="margin:0;font-size:13px;line-height:1.55;color:#5b6b63">Ce lien vous est réservé : merci de ne pas le diffuser. Une question ? Répondez simplement à cet e-mail.</p>
        </td></tr>
        <tr><td class="pied" style="background:#f6f4ef;padding:16px 32px;color:#5b6b63;font-size:12px;line-height:1.6;text-align:center">
            Bonne Arrivée · contact@bonnearrivee.bj · +229 01 67 11 01 10
        </td></tr>
    </table>
    </td></tr>
</table>
</body>
</html>
