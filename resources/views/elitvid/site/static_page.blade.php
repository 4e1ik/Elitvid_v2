@extends('layouts.elitvid.elitvid')
@include('includes.elitvid.swiper')
@if ($ogPhoto = $pageContent->images()->where('main_image', true)->first())
    @section('ogImage', asset('storage/' . str_replace('public/', '', $ogPhoto->image)))
@endif

@section('content')
    <main>
        @include('includes.elitvid.popup_call')
        @include('includes.elitvid.popup_application')
        @include('includes.elitvid.breadcrumbs')
        <section class="main">
            <div class="description">
                <div class="description-text">
                    <h1>{!! $pageContent->title ?? 'Заголовок новой статической страницы' !!}</h1>
                    <p>{!! $pageContent->subtitle ?? 'Описание новой статической страницы'!!}</p>
                </div>
                <div class="submit-application">
                    <button class="submit-application--button open_popup_application">
                        Оставить заявку
                    </button>
                </div>
            </div>
            {{-- без главной картинки (страницы политик, спека 041) блок с картинкой не выводится --}}
            @if ($mainImage = $pageContent->images()->where('main_image', true)->first())
            <div class="stages">
                <div class="image">
                    <img
                        src="{{ asset('/storage/'.str_replace('public/', '', $mainImage->image)) }}"
                        alt="{{ $mainImage->description_image ?? 'Описание главной страницы статической страницы' }}"
                        class="main-page-up" loading="lazy">
                    <div class="image-gradient-overlay"></div>
                </div>
                <div class="submit-application submit-application--mobile">
                    <button
                        class="submit-application--button open_popup_application1 submit-application-button--mobile">
                        Оставить заявку
                    </button>
                </div>
            </div>
            @endif
        </section>
        @if($pageContent->content)
            <section class="description description-products">
                <div class="text">
                    {!! $pageContent->content !!}
                </div>
            </section>
        @endif
        @if(isset($pageContent->gallery) && $pageContent->gallery->active)
                <section class="works">
                    <h2>Примеры работ</h2>
                    <div class="works-examples">
                        <div class="main__slider swiper">
                            <!-- Additional required wrapper -->
                            <div class="main-swiper-wrapper__slider swiper-wrapper">
                                <!-- Slides -->
                                @foreach($pageContent->gallery->images()->where('main_image', '!=', true)->where('menu_image', '!=', true)->get() as $image)
                                    <div class="swiper-slide"><img
                                            src="{{asset('storage/'.str_replace('public/','',$image->image))}}"
                                            alt="{{$image->description_image ?? ''}}" loading="lazy"></div>
                                @endforeach
                            </div>
                            <div class="swiper-button-prev arrow-left arrow">
                                <svg width="12" height="18" viewBox="0 0 12 18" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path id="Line 1" d="M9.54419 1.5L2.45559 9L9.54419 16.5" stroke="white"
                                          stroke-width="2.99575"
                                          stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="swiper-button-next arrow-right arrow">
                                <svg width="12" height="18" viewBox="0 0 12 18" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path id="Line 1" d="M2.45581 1.5L9.54441 9L2.45581 16.5" stroke="white"
                                          stroke-width="2.99575"
                                          stroke-linecap="round"/>
                                </svg>
                            </div>
                        </div>
                        <div class="thumbs__slider swiper">
                            <!-- Additional required wrapper -->
                            <div class="main-swiper-wrapper__slider swiper-wrapper">
                                <!-- Slides -->
                                @foreach($pageContent->gallery->images()->where('main_image', '!=', true)->where('menu_image', '!=', true)->get() as $image)
                                    <div class="swiper-slide"><img
                                            src="{{asset('storage/'.str_replace('public/','',$image->image))}}"
                                            alt="{{$image->description_image ?? ''}}" loading="lazy"></div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>
        @endif
    </main>
@endsection
