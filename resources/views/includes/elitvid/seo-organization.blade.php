{{-- JSON-LD Organization (спека 030). Контакты — те же, что в шапке и подвале: меняются там — менять и здесь --}}
@php
    $organization = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Elitvid',
        'url' => url('/'),
        'logo' => asset('/elitvid_assets/newDesign/newDesign/imgs/logo/logo.svg'),
        'email' => 'el_vid@mail.ru',
        'contactPoint' => array_map(fn (array $phone) => [
            '@type' => 'ContactPoint',
            'telephone' => $phone[0],
            'contactType' => 'sales',
            'areaServed' => $phone[1],
        ], [['+79104184777', 'RU'], ['+79190409605', 'RU'], ['+375297665012', 'BY'], ['+375297034014', 'BY']]),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($organization, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
