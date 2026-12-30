<!doctype html>
<html lang="{{ $langueMail ?? 'fr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<title>{{ $titreMail }}</title>
<style>
    body{margin:0;padding:0;-webkit-text-size-adjust:100%}
    @media only screen and (max-width:620px){
        .cadre{padding:16px 10px !important}
        .carte{width:100% !important;border-radius:10px !important}
        .entete{padding:22px 20px !important}
        .corps{padding:24px 20px !important}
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
            <div style="font-size:12px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#fcd116">{{ $marque ?? 'Bonne Arrivée · Mon espace' }}</div>
            <div class="titre" style="font-size:24px;font-weight:800;margin-top:8px;line-height:1.25;color:#ffffff">{{ $titreMail }}</div>
        </td></tr>
        <tr><td class="corps" style="padding:32px">
            @foreach ($paras as $p)
            <p style="margin:0 0 16px;font-size:16px;line-height:1.6">{!! nl2br(e($p)) !!}</p>
            @endforeach
            @if (count($infos))
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:4px 0 18px;background:#f6f4ef;border-radius:10px">
                @foreach ($infos as $cle => $val)
                <tr><td style="padding:9px 16px;font-size:13px;color:#5b6b63;width:38%;vertical-align:top">{{ $cle }}</td><td style="padding:9px 16px;font-size:14px;vertical-align:top">{!! nl2br(e((string) $val)) !!}</td></tr>
                @endforeach
            </table>
            @endif
            @if ($libelleBouton && $url)
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td align="center" style="padding:10px 0 24px">
                <a class="bouton" href="{{ $url }}" style="display:inline-block;padding:15px 34px;background:#fcd116;color:#0b3d2c;text-decoration:none;border-radius:999px;font-weight:800;font-size:16px">{{ $libelleBouton }}</a>
            </td></tr></table>
            <p style="margin:0;font-size:12px;line-height:1.5;color:#5b6b63;word-break:break-all">{{ $url }}</p>
            @endif
        </td></tr>
        <tr><td style="background:#f6f4ef;padding:16px 32px;color:#5b6b63;font-size:12px;line-height:1.6;text-align:center">
            Bonne Arrivée · contact@bonnearrivee.bj · +229 01 67 11 01 10
        </td></tr>
    </table>
    </td></tr>
</table>
</body>
</html>
