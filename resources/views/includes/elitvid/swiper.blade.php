{{-- Слайдер только на страницах с разметкой .swiper (спека 034): main_slider.js без библиотеки падает --}}
@once
    @push('swiper')
        <link rel="stylesheet" href="{{asset('/elitvid_assets/newDesign/newDesign/swiper-bundle.min.css')}}"/>
        <script defer src="{{asset('/elitvid_assets/newDesign/newDesign/swiper-bundle.min.js')}}"></script>
        <script defer src="{{asset('/elitvid_assets/newDesign/newDesign/js/sliders/main_slider.js')}}"></script>
    @endpush
@endonce
