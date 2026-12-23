@extends('layouts.elitvid.elitvid')
@section('ogImage', asset('/elitvid_assets/redesign/images/blog-hero.webp'))

@section('body-class', 'rd-page')

@section('content')
    <main>
        @include('includes.elitvid.popup_application')
        <section class="rd-hero rd-hero--blog" @if ($heroPhoto = $pageContent?->mainImage()?->url()) style="--rd-hero-photo: url('{{ $heroPhoto }}')"@endif>
            <div class="rd-wrap">
                <h1>{!! $pageContent?->title ?: 'Наши<br> новости' !!}</h1>
                @if ($pageContent?->subtitle)
                    <p>{!! $pageContent->subtitle !!}</p>
                @endif
                <div class="rd-hero__photo" role="img" aria-label="Сад с дорожкой и ручьём"></div>
                <button class="rd-btn rd-btn--accent open_popup_application rd-narrow" type="button">Оставить заявку</button>
            </div>
        </section>
        <div class="rd-wrap">
            <section class="rd-section">
                <div class="rd-grid">
                    @foreach($blogs as $blog)
                        @php
                            $mainImage = $blog->images()->where('main_image', true)->first();
                            $imagePath = $mainImage ? $mainImage->image : ($blog->attributes['main_image'] ?? null);
                            $imageUrl = $imagePath ? asset('storage/'.str_replace('public/','',$imagePath)) : null;
                        @endphp
                        <x-elitvid.blog-card
                            :href="route('show_blog_post', ['slug' => $blog->slug])"
                            :image="$imageUrl"
                            :title="$blog->title"
                            :description="$blog->description" />
                    @endforeach
                </div>
            </section>
            @if($category)
                <section class="rd-section editor-html">{!! $category !!}</section>
            @endif
        </div>
    </main>
@endsection
