<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Votre rapport de diffusion sur Bonne Arrivée</title>
</head>
<body style="margin:0;padding:0;background:#f6f4ef;font-family:'Segoe UI',Roboto,Arial,sans-serif;color:#0b3d2c">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f6f4ef;padding:32px 16px">
    <tr><td align="center">
    <table role="presentation" width="580" cellpadding="0" cellspacing="0" style="max-width:580px;width:100%;background:#fff;border-radius:14px;overflow:hidden">
        <tr><td style="background:#0b3d2c;padding:26px 32px;color:#fff">
            <div style="font-size:12px;letter-spacing:.18em;text-transform:uppercase;font-weight:700;color:#fcd116">Bonne Arrivée · Régie publicitaire</div>
            <div style="font-size:24px;font-weight:800;margin-top:8px;line-height:1.25">Votre rapport de diffusion</div>
        </td></tr>
        <tr><td style="padding:32px">
            <p style="margin:0 0 16px;font-size:16px;line-height:1.6">Bonjour,</p>
            @if ($mot !== '')
                <p style="margin:0 0 16px;font-size:16px;line-height:1.6">{!! nl2br(e($mot)) !!}</p>
            @endif
            <p style="margin:0 0 16px;font-size:16px;line-height:1.6">
                @if (count($titres))Votre campagne « {{ implode(' », « ', $titres) }} » est en ligne sur <strong>bonnearrivee.bj</strong>@else Votre espace publicitaire sur <strong>bonnearrivee.bj</strong> est prêt@endif.
                Vous pouvez suivre ses résultats à tout moment, en direct, sur votre rapport personnel.
            </p>
            <div style="text-align:center;margin:30px 0">
                <a href="{{ $lien }}" style="display:inline-block;padding:15px 34px;background:#fcd116;color:#0b3d2c;text-decoration:none;border-radius:999px;font-weight:800;font-size:16px">Voir mon rapport</a>
            </div>
            <p style="margin:0 0 8px;font-size:15px;line-height:1.6">Vous y trouverez :</p>
            <ul style="margin:0 0 18px;padding-left:20px;font-size:15px;line-height:1.7">
                <li>le nombre d’affichages et de clics vers votre site, et le taux de clic ;</li>
                <li>l’évolution jour par jour, sur 7, 30 ou 90 jours ;</li>
                <li>le détail par page@if (count($pages)) ({{ implode(', ', $pages) }})@endif.</li>
            </ul>
            <p style="margin:0 0 18px;font-size:15px;line-height:1.6">Les chiffres se mettent à jour en continu : gardez ce lien dans vos favoris, il reste valable pour toutes vos campagnes, présentes et à venir. Le rapport peut aussi être enregistré en PDF.</p>
            <p style="margin:0 0 6px;font-size:13px;line-height:1.55;color:#5b6b63">Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :</p>
            <p style="margin:0 0 20px;font-size:13px;line-height:1.5;word-break:break-all"><a href="{{ $lien }}" style="color:#0b3d2c">{{ $lien }}</a></p>
            <p style="margin:0;font-size:13px;line-height:1.55;color:#5b6b63">Ce lien vous est réservé : merci de ne pas le diffuser. Une question ? Répondez simplement à cet e-mail.</p>
        </td></tr>
        <tr><td style="background:#f6f4ef;padding:16px 32px;color:#5b6b63;font-size:12px;text-align:center">
            Bonne Arrivée · contact@bonnearrivee.bj · +229 01 67 11 01 10
        </td></tr>
    </table>
    </td></tr>
</table>
</body>
</html>
