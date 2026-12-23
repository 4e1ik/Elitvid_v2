@extends('layouts.elitvid.elitvid')
@section('ogImage', asset('/elitvid_assets/redesign/images/flowerbeds-hero.webp'))

@section('body-class', 'rd-page')
@section('seoTitle', 'Сборные клумбы — Elitvid')
@section('seoDescription', 'Сборные клумбы в каталоге Elitvid: фото, описание и заявка на сайте.')

@section('content')
    <main>
        @include('includes.elitvid.popup_application')
        <section class="rd-hero rd-hero--crumbs rd-hero--flowerbeds" @if ($heroPhoto = $pageContent?->mainImage()?->url()) style="--rd-hero-photo: url('{{ $heroPhoto }}')"@endif>
            <div class="rd-wrap">
                <x-elitvid.breadcrumbs />
                <h1>{!! $pageContent?->title ?: 'Сборные клумбы' !!}</h1>
                <p>{!! $pageContent?->subtitle ?: 'Клумбы из полистоуна на заказ — индивидуальные размеры и формы | ЭЛИТ ВИД' !!}</p>
                <div class="rd-hero__photo" role="img" aria-label="Сборные клумбы из полистоуна"></div>
                <button class="rd-btn rd-btn--accent open_popup_application" type="button">Оставить заявку</button>
            </div>
        </section>

        <div class="rd-wrap">
            @if($pageContent && $pageContent->category_description)
                <section class="rd-section rd-text editor-html">{!! $pageContent->category_description !!}</section>
            @endif
            @if(isset($pageContent->gallery) && $pageContent->gallery->active && $pageContent->gallery->images->isNotEmpty())
                <x-elitvid.works title="Примеры работ" :images="$pageContent->gallery->images" />
            @endif
        </div>
    </main>
@endsection
