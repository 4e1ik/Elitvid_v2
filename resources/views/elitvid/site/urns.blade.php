@extends('layouts.elitvid.elitvid')
@section('ogImage', asset('/elitvid_assets/redesign/images/urns-hero.webp'))

@section('body-class', 'rd-page')
@section('seoTitle', 'Урны из полистоуна — Elitvid')
@section('seoDescription', 'Урны из полистоуна в каталоге Elitvid: фото, описание и заявка на сайте.')

@section('content')
    <main>
        @include('includes.elitvid.popup_application')
        <section class="rd-hero rd-hero--crumbs rd-hero--urns" @if ($heroPhoto = $pageContent?->mainImage()?->url()) style="--rd-hero-photo: url('{{ $heroPhoto }}')"@endif>
            <div class="rd-wrap">
                <x-elitvid.breadcrumbs />
                <h1>{!! $pageContent?->title ?: 'Урны из полистоуна' !!}</h1>
                <p>{!! $pageContent?->subtitle ?: 'Уличные урны из полистоуна — стильное и практичное решение для благоустройства современных пространств. Урны устойчивы к атмосферным воздействиям и оснащаются съёмными металлическими вкладышами. Разнообразие форм, размеров и цветовых решений позволяет гармонично вписать их в любую архитектурную среду. <b>ЭЛИТ ВИД</b> предлагает как готовые модели, так и изготовление урн по индивидуальным проектам.' !!}</p>
                <div class="rd-hero__photo" role="img" aria-label="Урны из полистоуна"></div>
                <button class="rd-btn rd-btn--accent open_popup_application" type="button">Оставить заявку</button>
            </div>
        </section>

        <div class="rd-wrap">
            <section class="rd-section">
                <div class="rd-grid">
                    @foreach ($products as $product)
                        <x-elitvid.direction-card
                            class="rd-card--product"
                            :href="route('show_urn_product', ['slug' => $product->slug])"
                            :image="$product->mainImageUrl()"
                            :alt="$product->mainImage()?->description_image ?: $product->name"
                            :label="$product->name" />
                    @endforeach
                </div>
            </section>
            @if($pageContent && $pageContent->category_description)
                <section class="rd-section rd-seo editor-html">{!! $pageContent->category_description !!}</section>
            @endif
            @if(isset($pageContent->gallery) && $pageContent->gallery->active)
                <x-elitvid.works title="Примеры работ" :images="$pageContent->gallery->images" />
            @endif
        </div>
    </main>
@endsection
