@extends('layouts.elitvid.elitvid')
@section('ogImage', asset('/elitvid_assets/redesign/images/plants-hero.webp'))

@section('body-class', 'rd-page')
@section('seoTitle', 'Растения — Elitvid')
@section('seoDescription', 'Растения в каталоге Elitvid: фото, описание и заявка на сайте.')

{{-- картинка первого экрана задана в CSS — браузер иначе находит её поздно (LCP, спека 023) --}}
@push('preload')
    <link rel="preload" href="{{ asset('elitvid_assets/redesign/images/plants-hero.webp') }}" as="image">
@endpush

@section('content')
    <main>
        @include('includes.elitvid.popup_application')
        <section class="rd-hero rd-hero--crumbs rd-hero--plants">
            <div class="rd-wrap">
                <x-elitvid.breadcrumbs />
                <h1>Растения</h1>
                <p>Доверьте нам свои идеи, и мы поможем Вам воплотить их в жизнь. Свяжитесь с нами сегодня и начните реализацию своего проекта!</p>
                <div class="rd-hero__photo" role="img" aria-label="Растения в горшках"></div>
                {{-- «Скачать каталог» — когда появится PDF каталога растений (open-questions.md) --}}
                <button class="rd-btn rd-btn--accent open_popup_application" type="button">Оставить заявку</button>
            </div>
        </section>

        <div class="rd-wrap">
            <h2 class="rd-flowers__title" id="plants-collection">Коллекция растений</h2>
        </div>
        {{-- светлый фон списка и «Примеров работ», как у «Цветов» (спека 038) --}}
        <div class="rd-light">
        <div class="rd-wrap">
            <section class="rd-section rd-plants" aria-labelledby="plants-collection">
                <ul class="rd-plants__list">
                    @foreach ($plants as $product)
                        @php($image = $product->mainImage())
                        <li class="rd-plant">
                            <div class="rd-plant__photo">
                                <img src="{{ $product->mainImageUrl() }}" alt="{{ $image?->description_image ?: $product->name }}" width="176" height="264" loading="lazy">
                            </div>
                            <div class="rd-plant__info">
                                <p class="rd-plant__name">{{ $product->name }}</p>
                                @if ($product->plant->sizes())
                                    <x-elitvid.dimensions :sizes="$product->plant->sizes()" />
                                @endif
                                @if ($product->article)
                                    <p class="rd-plant__article">{{ $product->article }}</p>
                                @endif
                            </div>
                            @if ($product->in_cart)
                                <form class="rd-plant__cart" method="post" action="{{ route('cart.update', ['product' => $product->id]) }}">
                                    @csrf
                                    <input type="hidden" name="quantity" value="0">
                                    <button class="rd-btn rd-cart-btn rd-cart-btn--remove" type="submit">Удалить</button>
                                </form>
                            @else
                                <form class="rd-plant__cart" method="post" action="{{ route('cart.add') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button class="rd-btn rd-cart-btn" type="submit">Добавить в корзину</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <x-elitvid.pagination :paginator="$plants" />
            </section>
            @if($pageContent && $pageContent->category_description)
                <section class="rd-section rd-seo">{!! $pageContent->category_description !!}</section>
            @endif
            @if(isset($pageContent->gallery) && $pageContent->gallery->active && $pageContent->gallery->images->isNotEmpty())
                <x-elitvid.works title="Примеры работ" :images="$pageContent->gallery->images" />
            @endif
        </div>
        </div>
    </main>
@endsection
