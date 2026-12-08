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

        <div class="rd-wrap">
            {{-- строки и пагинация — общие с «Растениями» классы rd-plants / rd-plant --}}
            <section class="rd-section rd-plants">
                <h2>Коллекция цветов</h2>
                <ul class="rd-plants__list">
                    @foreach ($flowers as $product)
                        @php($image = $product->mainImage())
                        <li class="rd-plant">
                            <div class="rd-plant__photo">
                                <img src="{{ $product->mainImageUrl() }}" alt="{{ $image?->description_image ?: $product->name }}" width="180" height="180" loading="lazy">
                            </div>
                            <div class="rd-plant__info">
                                <p class="rd-plant__name">{{ $product->name }}</p>
                                @if ($product->flower->size)
                                    <p class="rd-plant__size">{{ $product->flower->size }}</p>
                                @endif
                                @if ($product->article)
                                    <p class="rd-plant__article">{{ $product->article }}</p>
                                @endif
                            </div>
                            @if ($product->in_cart)
                                <form class="rd-plant__cart" method="post" action="{{ route('cart.update', ['product' => $product->id]) }}">
                                    @csrf
                                    <input type="hidden" name="quantity" value="0">
                                    <button class="rd-btn rd-btn--ghost" type="submit">Удалить</button>
                                </form>
                            @else
                                <form class="rd-plant__cart" method="post" action="{{ route('cart.add') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button class="rd-btn rd-btn--ghost" type="submit">Добавить в корзину</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <x-elitvid.pagination :paginator="$flowers" />
            </section>
            @if($pageContent && $pageContent->category_description)
                <section class="rd-section rd-seo">{!! $pageContent->category_description !!}</section>
            @endif
            @if(isset($pageContent->gallery) && $pageContent->gallery->active && $pageContent->gallery->images->isNotEmpty())
                <x-elitvid.works title="Примеры работ" :images="$pageContent->gallery->images" />
            @endif
        </div>
    </main>
@endsection
