{{-- KWAABO, le guide virtuel de Bonne Arrivée : bouton de chat et fenêtre de conversation.
     Inclus sur toutes les pages par partials/footer.blade.php. N'apparaît que si la clé
     ANTHROPIC_API_KEY est renseignée (config/kwaabo.php). Styles : /assets/kwaabo.css,
     comportement : /assets/kwaabo.js. Les textes de l'interface sont fournis ici dans chaque
     langue du site (le JavaScript les affiche) ; data-ba-just="non" la tient à l'écart de la
     justification automatique des textes. --}}
@php
    $kwActif = config('kwaabo.actif') && config('kwaabo.cle');
@endphp
@if ($kwActif)
@php
    $kwLoc = app()->getLocale();
    $kwLoc = \App\Support\Locales::supported($kwLoc) ? $kwLoc : 'fr';
    $kwTextes = [
        'fr' => [
            'fab' => 'Poser une question à Kwaabo',
            'sousTitre' => 'Votre guide accompagnateur',
            'invite' => ['Une question sur votre voyage ?', 'Visa, budget, itinéraire : je vous réponds', 'Kwaabo, votre guide pour le Bénin'],
            'bienvenue' => 'Je suis Kwaabo, votre guide accompagnateur.',
            'suggestions' => ['Faut-il un visa pour le Bénin ?', 'Que voir à Ouidah en une journée ?', 'Quel budget pour une semaine ?', 'Quand ont lieu les Vodun Days ?'],
            'placeholder' => 'Écrivez votre question…',
            'envoyer' => 'Envoyer',
            'fermer' => 'Fermer',
            'nouvelle' => 'Nouvelle conversation',
            'etapes' => ['Je parcours Bonne Arrivée…', 'Je croise les informations…', 'Je vérifie d’autres sources…', 'Je rédige la réponse…'],
            'sourcesSite' => 'Sur Bonne Arrivée',
            'sourcesWeb' => 'Sur le web',
            'noteWeb' => 'Une partie de cette réponse vient du web : vérifiez les informations importantes.',
            'conseiller' => 'Parler à un conseiller',
            'reseau' => 'La connexion a échoué. Vérifiez votre réseau, puis renvoyez votre question.',
            'horsLigne' => 'Vous êtes hors ligne. Kwaabo a besoin d’internet pour vous répondre.',
            'vous' => 'Vous',
        ],
        'en' => [
            'fab' => 'Ask Kwaabo a question',
            'sousTitre' => 'Your companion guide',
            'invite' => ['A question about your trip?', 'Visa, budget, itinerary: just ask', 'Kwaabo, your guide to Benin'],
            'bienvenue' => 'I’m Kwaabo, your companion guide.',
            'suggestions' => ['Do I need a visa for Benin?', 'What to see in Ouidah in one day?', 'What budget for a week?', 'When are the Vodun Days?'],
            'placeholder' => 'Type your question…',
            'envoyer' => 'Send',
            'fermer' => 'Close',
            'nouvelle' => 'New conversation',
            'etapes' => ['Browsing Bonne Arrivée…', 'Cross-checking the information…', 'Checking other sources…', 'Writing the answer…'],
            'sourcesSite' => 'On Bonne Arrivée',
            'sourcesWeb' => 'On the web',
            'noteWeb' => 'Part of this answer comes from the web: please check important details.',
            'conseiller' => 'Talk to an adviser',
            'reseau' => 'The connection failed. Check your network, then send your question again.',
            'horsLigne' => 'You’re offline. Kwaabo needs the internet to answer you.',
            'vous' => 'You',
        ],
        'es' => [
            'fab' => 'Hacer una pregunta a Kwaabo',
            'sousTitre' => 'Su guía acompañante',
            'invite' => ['¿Una pregunta sobre su viaje?', 'Visado, presupuesto, itinerario: pregúnteme', 'Kwaabo, su guía de Benín'],
            'bienvenue' => 'Soy Kwaabo, su guía acompañante.',
            'suggestions' => ['¿Necesito visado para Benín?', '¿Qué ver en Ouidah en un día?', '¿Qué presupuesto para una semana?', '¿Cuándo son los Vodun Days?'],
            'placeholder' => 'Escriba su pregunta…',
            'envoyer' => 'Enviar',
            'fermer' => 'Cerrar',
            'nouvelle' => 'Nueva conversación',
            'etapes' => ['Recorro Bonne Arrivée…', 'Contrasto la información…', 'Consulto otras fuentes…', 'Redacto la respuesta…'],
            'sourcesSite' => 'En Bonne Arrivée',
            'sourcesWeb' => 'En la web',
            'noteWeb' => 'Parte de esta respuesta procede de la web: compruebe la información importante.',
            'conseiller' => 'Hablar con un asesor',
            'reseau' => 'La conexión ha fallado. Compruebe su red y vuelva a enviar su pregunta.',
            'horsLigne' => 'Está sin conexión. Kwaabo necesita internet para responderle.',
            'vous' => 'Usted',
        ],
        'pt' => [
            'fab' => 'Fazer uma pergunta ao Kwaabo',
            'sousTitre' => 'Seu guia acompanhante',
            'invite' => ['Uma pergunta sobre sua viagem?', 'Visto, orçamento, roteiro: pergunte-me', 'Kwaabo, seu guia do Benin'],
            'bienvenue' => 'Eu sou o Kwaabo, seu guia acompanhante.',
            'suggestions' => ['Preciso de visto para o Benim?', 'O que ver em Ouidah em um dia?', 'Qual orçamento para uma semana?', 'Quando são os Vodun Days?'],
            'placeholder' => 'Escreva sua pergunta…',
            'envoyer' => 'Enviar',
            'fermer' => 'Fechar',
            'nouvelle' => 'Nova conversa',
            'etapes' => ['Percorrendo a Bonne Arrivée…', 'Cruzando as informações…', 'Verificando outras fontes…', 'Escrevendo a resposta…'],
            'sourcesSite' => 'Na Bonne Arrivée',
            'sourcesWeb' => 'Na web',
            'noteWeb' => 'Parte desta resposta vem da web: confira as informações importantes.',
            'conseiller' => 'Falar com um consultor',
            'reseau' => 'A conexão falhou. Verifique sua rede e envie sua pergunta de novo.',
            'horsLigne' => 'Você está sem conexão. O Kwaabo precisa de internet para responder.',
            'vous' => 'Você',
        ],
        'zh' => [
            'fab' => '向 Kwaabo 提问',
            'sousTitre' => '您的随行向导',
            'invite' => ['关于旅行有问题吗？', '签证、预算、行程：问我就行', 'Kwaabo，您的贝宁向导'],
            'bienvenue' => '我是 Kwaabo，您的随行向导。',
            'suggestions' => ['去贝宁需要签证吗？', '在维达（Ouidah）一天能看什么？', '一周需要多少预算？', 'Vodun Days 什么时候举行？'],
            'placeholder' => '请输入您的问题……',
            'envoyer' => '发送',
            'fermer' => '关闭',
            'nouvelle' => '新对话',
            'etapes' => ['正在浏览 Bonne Arrivée……', '正在核对信息……', '正在查阅其他来源……', '正在撰写回答……'],
            'sourcesSite' => '来自 Bonne Arrivée',
            'sourcesWeb' => '来自网络',
            'noteWeb' => '本回答部分内容来自网络，请核实重要信息。',
            'conseiller' => '联系顾问',
            'reseau' => '连接失败。请检查网络后重新发送问题。',
            'horsLigne' => '您当前处于离线状态。Kwaabo 需要联网才能回答。',
            'vous' => '您',
        ],
    ];
    // Période des fêtes (15 décembre – 10 janvier, heure du Bénin) : un message de saison
    // ouvre la rotation de la bulle d'invite.
    $kwJour = now('Africa/Porto-Novo');
    if (($kwJour->month === 12 && $kwJour->day >= 15) || ($kwJour->month === 1 && $kwJour->day <= 10)) {
        $kwFetes = [
            'fr' => 'Bonnes fêtes ! Une idée de sortie au Bénin ?',
            'en' => 'Happy holidays! Looking for ideas in Benin?',
            'es' => '¡Felices fiestas! ¿Ideas para salir en Benín?',
            'pt' => 'Boas festas! Procurando ideias no Benin?',
            'zh' => '节日快乐！想在贝宁找点乐子吗？',
        ];
        array_unshift($kwTextes[$kwLoc]['invite'], $kwFetes[$kwLoc] ?? $kwFetes['fr']);
    }
    $kwConfig = [
        'locale' => $kwLoc,
        'url' => '/kwaabo/question',
        'contact' => \App\Support\Locales::path($kwLoc, (string) config('kwaabo.contact')),
        't' => $kwTextes[$kwLoc],
    ];
@endphp
<link rel="stylesheet" href="/assets/kwaabo.css?v={{ @filemtime(public_path('assets/kwaabo.css')) }}">
<div class="kw" id="kwaabo" data-ba-just="non" data-kw="{{ json_encode($kwConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}">
    <button type="button" class="kw-fab" aria-expanded="false" aria-controls="kw-panel" aria-label="{{ $kwConfig['t']['fab'] }}">
        <span class="kw-medaillon" aria-hidden="true">K</span>
        <span class="kw-sr">Kwaabo</span>
    </button>
</div>
<script src="/assets/kwaabo.js?v={{ @filemtime(public_path('assets/kwaabo.js')) }}" defer></script>
@endif
