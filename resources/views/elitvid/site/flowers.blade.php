@extends('layouts.elitvid.elitvid')
@section('ogImage', asset('/elitvid_assets/redesign/images/flowers-hero.webp'))

@section('body-class', 'rd-page')
@section('seoTitle', 'Цветы — Elitvid')
@section('seoDescription', 'Цветы в каталоге Elitvid: фото, описание и заявка на сайте.')

{{-- картинка первого экрана задана в CSS — браузер иначе находит её поздно (LCP, спека 023) --}}
@push('preload')
    <link rel="preload" href="{{ asset('elitvid_assets/redesign/images/flowers-hero.webp') }}" as="image">
@endpush

@section('content')
    <main>
        @include('includes.elitvid.popup_application')
        <section class="rd-hero rd-hero--crumbs rd-hero--flowers">
            <div class="rd-wrap">
                <x-elitvid.breadcrumbs />
                <h1>Цветы</h1>
                <p>Доверьте нам свои идеи, и мы поможем Вам воплотить их в жизнь. Свяжитесь с нами сегодня и начните реализацию своего проекта!</p>
                <div class="rd-hero__photo" role="img" aria-label="Букет цветов"></div>
                {{-- «Скачать каталог» — когда появится PDF каталога цветов (open-questions.md) --}}
                <button class="rd-btn rd-btn--accent open_popup_application" type="button">Оставить заявку</button>
            </div>
        </section>

        {{-- светлый фон списка и «Примеров работ» — только у «Цветов» (спека 038) --}}
        <div class="rd-wrap">
            <h2 class="rd-flowers__title" id="flowers-collection">Коллекция цветов</h2>
        </div>
        <div class="rd-light">
        <div class="rd-wrap">
            {{-- строка — группа цветов, стрелки листают её виды; без JS виден первый вид (спека 038) --}}
            <section class="rd-section rd-plants rd-flowers" aria-labelledby="flowers-collection">
                <ul class="rd-plants__list">
                    @foreach ($groups as $group)
                        <li class="rd-plant rd-flower" data-flower-group="{{ $group->id }}">
                            @if ($group->flowers->count() > 1)
                                <button class="rd-flower__arrow rd-flower__arrow--prev" type="button" data-step="-1" aria-label="Предыдущий вид">
                                    <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M13.3333 7.33333H5.22L8.94667 3.60667L8 2.66667L2.66667 8L8 13.3333L8.94 12.3933L5.22 8.66667H13.3333V7.33333Z" fill="currentColor"/></svg>
                                </button>
                                <button class="rd-flower__arrow rd-flower__arrow--next" type="button" data-step="1" aria-label="Следующий вид">
                                    <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 2.66667L7.06 3.60667L10.78 7.33333H2.66667V8.66667H10.78L7.06 12.3933L8 13.3333L13.3333 8L8 2.66667Z" fill="currentColor"/></svg>
                                </button>
                            @endif
                            @foreach ($group->flowers as $flower)
                                @php($product = $flower->product)
                                @php($image = $product->mainImage())
                                @php([$width, $height] = $product->mainImageSize())
                                <div class="rd-flower__variant" @if (! $loop->first) hidden @endif>
                                    <button class="rd-plant__photo rd-flower__photo" type="button" aria-label="Открыть фото: {{ $product->name }}">
                                        <img src="{{ $product->mainImageUrl() }}" alt="{{ $image?->description_image ?: $product->name }}" width="{{ $width }}" height="{{ $height }}" loading="lazy">
                                    </button>
                                    <div class="rd-plant__info">
                                        <p class="rd-plant__name">{{ $product->name }}</p>
                                        @if ($flower->size)
                                            <p class="rd-plant__size">{{ $flower->size }}</p>
                                        @endif
                                        @if ($product->article)
                                            <p class="rd-plant__article">{{ $product->article }}</p>
                                        @endif
                                    </div>
                                    @if ($product->in_cart)
                                        <form class="rd-plant__cart" method="post" action="{{ route('cart.update', ['product' => $product->id]) }}">
                                            @csrf
                                            <input type="hidden" name="quantity" value="0">
                                            <button class="rd-btn rd-cart-btn rd-cart-btn--remove" type="submit">Удалить из корзины</button>
                                        </form>
                                    @else
                                        <form class="rd-plant__cart" method="post" action="{{ route('cart.add') }}">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <button class="rd-btn rd-cart-btn" type="submit">Добавить в корзину</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </li>
                    @endforeach
                </ul>
                <x-elitvid.pagination :paginator="$groups" />
            </section>
            @if($pageContent && $pageContent->category_description)
                <section class="rd-section rd-seo">{!! $pageContent->category_description !!}</section>
            @endif
            @if(isset($pageContent->gallery) && $pageContent->gallery->active && $pageContent->gallery->images->isNotEmpty())
                <x-elitvid.works title="Примеры работ" :images="$pageContent->gallery->images" />
            @endif
        </div>
        </div>

        {{-- попап цветка: показывает вид из строки, закрывается кликом по подложке и Esc — как окно заявки --}}
        <div class="popup rd-flower-popup" hidden>
            <div class="rd-flower-popup__panel" role="dialog" aria-modal="true" aria-label="Цветок">
                <div class="rd-flower-popup__media">
                    <button class="rd-flower__arrow" type="button" data-step="-1" aria-label="Предыдущий вид">
                        <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M13.3333 7.33333H5.22L8.94667 3.60667L8 2.66667L2.66667 8L8 13.3333L8.94 12.3933L5.22 8.66667H13.3333V7.33333Z" fill="currentColor"/></svg>
                    </button>
                    <img class="rd-flower-popup__img" src="" alt="">
                    <button class="rd-flower__arrow" type="button" data-step="1" aria-label="Следующий вид">
                        <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 2.66667L7.06 3.60667L10.78 7.33333H2.66667V8.66667H10.78L7.06 12.3933L8 13.3333L13.3333 8L8 2.66667Z" fill="currentColor"/></svg>
                    </button>
                </div>
                <div class="rd-flower-popup__body"></div>
            </div>
        </div>
    </main>
@endsection
