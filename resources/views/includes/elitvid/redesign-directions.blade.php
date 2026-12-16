@php
    $photo = fn (string $name) => asset("/elitvid_assets/redesign/images/{$name}.webp");
    // Картинка меню и название в меню из админки, иначе — картинка и подпись редизайна (спека 040)
    $tileImage = fn (string $key, string $name) => $menuPages->get($key)?->menuImage()?->url() ?? $photo($name);
    $tileLabel = fn (string $key, string $label) => $menuPages->get($key)?->menu_name ?: $label;
    $tileAlt = fn (string $key) => $menuPages->get($key)?->menuImage()?->description_image ?? '';
    $tileUrl = fn (string $key) => \App\Models\StaticPage::tileUrl($key, $menuPages);
@endphp
<div class="rd-mosaic">
    <x-elitvid.direction-card :href="route('flowerbeds')" :image="$tileImage('flowerbeds', 'beds')" :label="$tileLabel('flowerbeds', 'Сборные клумбы')" :alt="$tileAlt('flowerbeds')" />
    <div class="rd-slogan">
        <img class="rd-slogan__star" src="{{ asset('/elitvid_assets/redesign/images/star.webp') }}" alt="" width="486" height="418" loading="lazy">
        <div class="rd-slogan__text">
        <p class="rd-slogan__title">Мы воплотим в реальность любую вашу идею!</p>
        <p>Мы предлагаем широкий спектр услуг, включая доставку во все Республики. Мы стремимся к долгосрочному сотрудничеству и готовы предложить индивидуальные условия и гибкую ценовую политику.</p>
        </div>
    </div>
    <x-elitvid.direction-card :href="route('pots')" :image="$tileImage('pots', 'pots')" :label="$tileLabel('pots', 'Кашпо')" :alt="$tileAlt('pots')" />
    <x-elitvid.direction-card :href="route('flowers')" :image="$tileImage('flowers', 'flowers')" :label="$tileLabel('flowers', 'Цветы')" :alt="$tileAlt('flowers')" />
    <x-elitvid.direction-card :href="route('plants')" :image="$tileImage('plants', 'plants')" :label="$tileLabel('plants', 'Растения')" :alt="$tileAlt('plants')" />
    <x-elitvid.direction-card :href="route('benches')" :image="$tileImage('benches', 'benches')" :label="$tileLabel('benches', 'Скамьи')" :alt="$tileAlt('benches')" />
    <x-elitvid.direction-card :href="$tileUrl('kamennye-rotondy-kolonny')" :image="$tileImage('kamennye-rotondy-kolonny', 'rotunda')" :label="$tileLabel('kamennye-rotondy-kolonny', 'Ротонды и колоннады')" :alt="$tileAlt('kamennye-rotondy-kolonny')" />
    <x-elitvid.direction-card :href="$tileUrl('kamennye-navesy-i-parklety')" :image="$tileImage('kamennye-navesy-i-parklety', 'parklets')" :label="$tileLabel('kamennye-navesy-i-parklety', 'Парклеты, навесы')" :alt="$tileAlt('kamennye-navesy-i-parklety')" />
    <x-elitvid.direction-card :href="$tileUrl('stolby-i-nakryvki-iz-kamnya')" :image="$tileImage('stolby-i-nakryvki-iz-kamnya', 'pillars')" :label="$tileLabel('stolby-i-nakryvki-iz-kamnya', 'Столбы и накрывки')" :alt="$tileAlt('stolby-i-nakryvki-iz-kamnya')" />
    @foreach ($extraStaticPages as $page)
        <x-elitvid.direction-card :href="route('static_page', ['slug' => $page->slug])" :image="$page->menuImage()?->url() ?? $page->mainImage()?->url() ?? $photo('gazebo')" :label="$page->catalogLabel()" :alt="$page->menuImage()?->description_image ?? ''" />
    @endforeach
    <x-elitvid.direction-card :href="route('urns')" :image="$tileImage('urns', 'urns')" :label="$tileLabel('urns', 'Урны')" :alt="$tileAlt('urns')" />
</div>
