{{-- JSON-LD BreadcrumbList (спека 030): весь путь с «Главной»; подключается внутри видимых крошек, поэтому есть только там, где они видны --}}
@if (\Tabuna\Breadcrumbs\Breadcrumbs::has())
    @php
        $breadcrumbList = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => \Tabuna\Breadcrumbs\Breadcrumbs::current()->values()->map(fn ($crumb, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $crumb->title(),
                'item' => $crumb->url() ?: url()->current(),
            ])->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($breadcrumbList, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endif
