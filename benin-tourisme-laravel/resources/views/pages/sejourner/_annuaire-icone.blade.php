{{-- Pictogrammes au trait des rubriques Organisez (24×24, couleur du texte). --}}
@php
    $traces = [
        'lune' => '<path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/><path d="M16 3v3M14.5 4.5h3"/>',
        'note' => '<path d="M9 18V5l11-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="17" cy="16" r="3"/>',
        'verre' => '<path d="M6 3h12l-1 8a5 5 0 0 1-10 0z"/><path d="M12 16v5M8 21h8"/><path d="M7 7h10"/>',
        'vague' => '<circle cx="12" cy="8" r="3.5"/><path d="M2 15c2.5-2 4.5-2 7 0s4.5 2 7 0 4.5-2 6 0"/><path d="M2 19.5c2.5-2 4.5-2 7 0s4.5 2 7 0 4.5-2 6 0"/>',
        'masque' => '<path d="M4 4c5 1.5 11 1.5 16 0v7a8 8 0 0 1-16 0z"/><path d="M8 10h2M14 10h2"/><path d="M9 15c2 1.5 4 1.5 6 0"/>',
        'musee' => '<path d="M3 9l9-6 9 6"/><path d="M5 9v9M9.5 9v9M14.5 9v9M19 9v9"/><path d="M3 21h18"/>',
        'palette' => '<path d="M12 3a9 9 0 1 0 0 18c1.4 0 2-1 1.5-2.2-.6-1.4.4-2.8 1.9-2.8H18a3 3 0 0 0 3-3c0-5.5-4-10-9-10z"/><circle cx="7.5" cy="11" r="1.2"/><circle cx="10" cy="7" r="1.2"/><circle cx="15" cy="7.5" r="1.2"/>',
        'film' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 5v14M17 5v14M3 9.5h4M3 14.5h4M17 9.5h4M17 14.5h4"/>',
        'feuille' => '<path d="M5 19c0-9 5-14 15-15-1 10-6 15-15 15z"/><path d="M5 19l8-8"/>',
        'famille' => '<circle cx="8" cy="6" r="2.5"/><circle cx="16.5" cy="9" r="2"/><path d="M4 21v-6a4 4 0 0 1 8 0v6"/><path d="M13.5 21v-4a3 3 0 0 1 6 0v4"/>',
        'camera' => '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>',
        'voiture' => '<path d="M3 16v-4l2.5-5h13L21 12v4"/><path d="M3 12h18"/><rect x="2" y="16" width="20" height="2.5" rx="1"/><circle cx="7" cy="18.5" r="1.8"/><circle cx="17" cy="18.5" r="1.8"/>',
        'avion' => '<path d="M10.5 3.5c0-1 .7-1.5 1.5-1.5s1.5.5 1.5 1.5V9l8 5v2l-8-2.5V18l2.5 2v1.5L12 20.5l-4 1V20l2.5-2v-4.5L2.5 16v-2l8-5z"/>',
        'moto' => '<circle cx="5.5" cy="17" r="3"/><circle cx="18.5" cy="17" r="3"/><path d="M5.5 17l4-6h5l4 6"/><path d="M13 6h3l2.5 5"/><path d="M8 11h4"/>',
        'bus' => '<rect x="4" y="3" width="16" height="15" rx="2"/><path d="M4 11h16M8 3v8M16 3v8"/><circle cx="8" cy="15" r="1"/><circle cx="16" cy="15" r="1"/><path d="M6 18v3M18 18v3"/>',
        'pirogue' => '<path d="M2 14c3 3 17 3 20 0"/><path d="M12 3v11"/><path d="M12 4l6 7h-6"/><path d="M2 20c2.5-1.5 4.5-1.5 7 0s4.5 1.5 7 0 4.5-1.5 6 0"/>',
        'gant' => '<path d="M7 10V7a4 4 0 0 1 4-4h3a4 4 0 0 1 4 4v5a5 5 0 0 1-5 5H9a3 3 0 0 1-3-3v-1.5"/><path d="M7 10H5.5A1.5 1.5 0 0 0 4 11.5v1A1.5 1.5 0 0 0 5.5 14H7"/><path d="M8 17v4h8v-4"/><path d="M11 3v5h7"/>',
        'haltere' => '<path d="M6.5 6.5v11M17.5 6.5v11M3.5 9v6M20.5 9v6M6.5 12h11"/>',
        'course' => '<circle cx="14.5" cy="4" r="2"/><path d="M7 21l3.5-6 3 2.5V21"/><path d="M5 11.5l3.5-3.5 4.5.5 2.5 4h3.5"/><path d="M10.5 15l2.5-6.5"/>',
        'velo' => '<circle cx="5.5" cy="16.5" r="3.5"/><circle cx="18.5" cy="16.5" r="3.5"/><path d="M5.5 16.5L9 9h6.5l3 7.5"/><path d="M9 9l3.5 7.5H5.5"/><path d="M14 5.5h3l-1.5 3.5"/>',
        'ballon' => '<circle cx="12" cy="12" r="9"/><path d="M12 7.5l4 2.9-1.5 4.6h-5L8 10.4z"/><path d="M12 3v4.5M16 10.4l4.3-1.5M14.5 15l2.6 3.8M9.5 15l-2.6 3.8M8 10.4L3.7 8.9"/>',
        'raquette' => '<ellipse cx="9.5" cy="9.5" rx="5.5" ry="6.5" transform="rotate(-45 9.5 9.5)"/><path d="M13.5 13.5L20.5 20.5"/><circle cx="19" cy="5" r="1.8"/>',
        'golf' => '<path d="M8 21V3l9 3.5L8 10"/><path d="M3.5 21h11"/><circle cx="18.5" cy="19.5" r="1.5"/>',
        'surf' => '<path d="M5 18.5C7 11 12 5.5 19.5 3.5 18.5 10.5 13 16.5 5 18.5z"/><path d="M8.5 15l6-6"/><path d="M2 21.5c2.5-1.5 4.5-1.5 7 0s4.5 1.5 7 0 4.5-1.5 6 0"/>',
        'montagne' => '<path d="M2 20L9 8l4 6.5 3-4.5 6 10z"/><path d="M7.2 11l1.8 1.6 1.8-1.6"/><path d="M17 4.5v3M15.5 6h3"/>',
        'cheval' => '<path d="M5 21v-5.5L3 12l3.5-6.5L11 3l1 2.5 3.5 1.5 3 4.5-2 2-3.5-2-1 4.5 2 5"/><circle cx="9.5" cy="7.5" r=".6"/>',
        'train' => '<rect x="5" y="3" width="14" height="13" rx="3"/><path d="M5 10h14"/><circle cx="9" cy="13" r="1"/><circle cx="15" cy="13" r="1"/><path d="M8 16l-3 5M16 16l3 5M7 19h10"/>',
    ];
@endphp
<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">{!! $traces[$nom] ?? $traces['lune'] !!}</svg>
