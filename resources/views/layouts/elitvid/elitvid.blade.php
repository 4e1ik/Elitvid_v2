<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="yandex-verification" content="3d561315259a84fe"/>
    <!-- Preload критических ресурсов -->
    <link rel="preload" href="{{asset('/elitvid_assets/newDesign/newDesign/style.css')}}?v=1.10" as="style">
    <link rel="preload" href="{{asset('/elitvid_assets/newDesign/newDesign/imgs/logo/logo.svg')}}" as="image">
    {{-- шрифты плашки cookies, шапки и заголовка первого экрана — вместе с CSS, иначе подмена шрифта сдвигает вёрстку (CLS, спека 033) --}}
    <link rel="preload" href="{{asset('/elitvid_assets/newDesign/newDesign/fonts/Montserrat-Regular.woff2')}}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{asset('/elitvid_assets/newDesign/newDesign/fonts/Montserrat-Medium.woff2')}}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{asset('/elitvid_assets/newDesign/newDesign/fonts/Montserrat-Light-cyrillic.woff2')}}" as="font" type="font/woff2" crossorigin>
    @stack('preload')
    <link rel="stylesheet" href="{{asset('/elitvid_assets/newDesign/newDesign/reset.css')}}">
    {{--    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>--}}
    @stack('swiper')
    <link rel="stylesheet" href="{{asset('/elitvid_assets/newDesign/newDesign/style.css')}}?v=1.10">
    <link rel="stylesheet" href="{{asset('/elitvid_assets/redesign/redesign.css')}}?v=3.69">

    {{--<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>--}}
    {{--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>--}}
    <script defer src="{{asset('/elitvid_assets/newDesign/newDesign/js/jquery-3.7.1.min.js')}}"></script>
    <script defer src="{{asset('/elitvid_assets/newDesign/newDesign/js/jquery-migrate-1.4.1.min.js')}}"></script>
    <script defer src="{{asset('/elitvid_assets/newDesign/newDesign/js/popupSubmitApplication.js')}}?v=1.2"></script>
    {{--<script defer src="{{asset('/elitvid_assets/newDesign/newDesign/js/popupRequestCall.js')}}"></script>--}}
    <script defer src="{{asset('/elitvid_assets/newDesign/newDesign/js/imageUpdater.js')}}?v=2"></script>
    <script defer src="{{asset('/elitvid_assets/newDesign/newDesign/js/test.js')}}"></script>
    <script defer src="{{asset('/elitvid_assets/redesign/redesign.js')}}?v=1.12"></script>

    {{--    <link rel="shortcut icon" type="image/x-icon" href="{{asset('/elitvid_assets/newDesign/newDesign/imgs/logo/logo.svg')}}" >--}}
    {{--    <link rel="shortcut icon" href="{{asset('/favicon.ico')}}" sizes="16x16">--}}
    <link rel="shortcut icon" href="{{asset('/favicon2.webp')}}" sizes="67x67">
    {{--    <link rel="icon" type="image/svg+xml" href="{{asset('/favicon.svg')}}" sizes="16x16">--}}

    @php
        $hasPageContent = isset($pageContent) && $pageContent;
        // мета из админки → из контроллера → запасной текст страницы (секции seoTitle/seoDescription) → общий (спека 036)
        $seoTitle = collect([$hasPageContent ? $pageContent->meta_title : null, $metaTitle ?? null, html_entity_decode(View::yieldContent('seoTitle'))])->first(fn ($v) => filled($v))
            ?? 'Изделия из полистоуна от производителя на заказ - Elitvid.com';
        $seoDescription = collect([$hasPageContent ? $pageContent->meta_description : null, $metaDescription ?? null, html_entity_decode(View::yieldContent('seoDescription'))])->first(fn ($v) => filled($v))
            ?? 'Качественные изделия из полистоуна от производителя Elitvid.com. В нашем каталоге широкий выбор декоративных элементов для интерьера и экстерьера. Надежность, эстетика и доступные цены – только у нас!';
        // canonical: свой у карточки товара (секция cannonicalUrl); у остальных — адрес без параметров, кроме номера страницы списка; у 404 — нет
        $canonical = match (true) {
            View::hasSection('cannonicalUrl') => html_entity_decode(View::yieldContent('cannonicalUrl')),
            View::hasSection('404') => null,
            default => url()->current() . (request()->filled('page') ? '?page=' . (int) request('page') : ''),
        };
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    @yield('404')
    @if ($canonical)
        <link rel="canonical" href="{{ $canonical }}">
    @endif
    {{-- Open Graph (спека 030): картинка — секция ogImage страницы, иначе фото с главной --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Elitvid">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    @if ($canonical)
        <meta property="og:url" content="{{ $canonical }}">
    @endif
    <meta property="og:image" content="@hasSection('ogImage')@yield('ogImage')@else{{ asset('/elitvid_assets/redesign/images/hero.webp') }}@endif">
    @include('includes.elitvid.seo-organization')
</head>
<body class="@yield('body-class')">
<div class="cookie-consent" role="region" aria-label="Согласие на cookies">
    <p class="cookie-consent__text">Мы используем cookies для аналитики посещений.
        Они помогают нам делать сайт удобнее. <a href="{{ route('static_page', ['slug' => config('legal.cookies')]) }}">Политика использования cookie</a></p>
    <div class="cookie-consent__buttons">
        <button class="rd-btn rd-btn--accent" type="button" data-consent="accepted">Принять</button>
        <button class="rd-btn cookie-consent__decline" type="button" data-consent="declined">Отказаться</button>
    </div>
</div>
<script>
    // плашка в начале body и видна в разметке — рисуется в первом кадре (иначе Lighthouse считает её поздним LCP);
    // выбор уже сделан — прячем до отрисовки
    try {
        if (localStorage.getItem('cookie-consent')) document.querySelector('.cookie-consent').hidden = true;
    } catch (e) {
    }
</script>
<x-elitvid.header />

@yield('content')
<x-elitvid.footer />

<script>
    {{--function onClick(e) {--}}
    {{--    e.preventDefault();--}}
    {{--    grecaptcha.ready(function () {--}}
    {{--        grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'send_mail'}).then(function (token) {--}}
    {{--            document.getElementById('g-recaptcha-response').value = token;--}}
    {{--            document.getElementById('mail_form').submit();--}}
    {{--        });--}}
    {{--    });--}}
    {{--}--}}
    async function onClick(e) {
        e.preventDefault();
        // без согласия данные в Google reCAPTCHA не уходят (спека 041)
        if (!document.querySelector('#mail_form input[name="consent"]').checked) {
            showErrors({consent: ['Отметьте согласие на обработку персональных данных.']});
            return;
        }
        clearErrors();
        try {
            // Получаем токен reCAPTCHA
            const token = await new Promise((resolve, reject) => {
                recaptchaReady(async () => {
                    try {
                        const token = await grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {
                            action: 'send_mail'
                        });
                        resolve(token);
                    } catch (error) {
                        reject(error);
                    }
                });
            });

            // Устанавливаем токен в скрытое поле формы
            document.getElementById('g-recaptcha-response').value = token;

            // Отправляем форму через Fetch API
            const form = document.getElementById('mail_form');
            const formData = new FormData(form);

            const response = await fetch('/send_mail', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.getElementsByName('_token')[0].value
                }
            });

            const data = await response.json();

            if (!response.ok) {
                if (response.status === 422 && data.errors) {
                    // Ошибки валидации
                    showErrors(data.errors);
                } else {
                    // Другие ошибки
                    throw new Error(data.message || 'Произошла ошибка при отправке');
                }
                return;
            }

            // Успешная отправка
            // alert(data.message || 'Письмо успешно отправлено!');
            const currentUrl = window.location.href;
            window.location.href = `/thank_you?referrer=${encodeURIComponent(currentUrl)}`;

            form.reset(); // Сброс формы
            clearErrors(); // Очистка ошибок

        } catch (error) {
            // Обработка ошибок
            console.error('Ошибка:', error);
            alert(error.message || 'Произошла ошибка при отправке письма');
        }
    }

    // Функция для отображения ошибок
    function showErrors(errors) {
        // Очищаем предыдущие ошибки
        clearErrors();

        // Показываем новые ошибки
        Object.entries(errors).forEach(([field, messages]) => {
            // Ищем input или textarea по имени
            const inputOrTextarea = document.querySelector(`#mail_form input[name="${field}"], #mail_form textarea[name="${field}"]`);

            if (inputOrTextarea) {
                // Находим контейнер для ошибок
                const errorContainer = inputOrTextarea.closest('.popup__input')?.querySelector('.form_error');

                if (errorContainer) {
                    // Вставляем сообщения об ошибках
                    errorContainer.innerHTML = messages.map(message => `
                        <div class="text-danger">${message}</div>
                    `).join('');
                }

                if (field === 'name_corp') {
                    const name_corp = document.querySelector('.name-corp');
                    name_corp.classList.add('name-corp-error');
                }

                if (field === 'file') {
                    const name_corp = document.querySelector('.popup_content_inputs__file-button');
                    name_corp.classList.add('file-error');
                }
            }
        });
    }

    // Функция для очистки ошибок
    function clearErrors() {
        document.querySelectorAll('.form_error').forEach(el => el.innerHTML = '');
    }
</script>
<script>
    // Чат — после загрузки страницы, аналитика — только после «Принять» (спека 027), reCAPTCHA — только при отправке формы с согласием (спека 041).
    // Заглушки копят вызовы до загрузки; скрипты Метрики, GTM, gtag и чата сами разбирают эти очереди.
    window.ym = window.ym || function () {
        (ym.a = ym.a || []).push(arguments);
    };
    ym.l = 1 * new Date();
    ym(90164998, "init", {
        clickmap: true,
        trackLinks: true,
        accurateTrackBounce: true,
        webvisor: true
    });

    window.dataLayer = window.dataLayer || [];
    dataLayer.push({'gtm.start': new Date().getTime(), event: 'gtm.js'});

    function gtag() {
        dataLayer.push(arguments);
    }

    gtag('js', new Date());
    gtag('config', 'G-27WP3P8931');

    window['Chat-Widget'] = 'mw';
    window.mw = window.mw || function () {
        (mw.q = mw.q || []).push(arguments);
    };
    mw({
        urlToWidget: 'https://s2.writer-cloud.com/chat/widget/?token=elitvid-com-widget',
        urlToButtonCss: 'https://s2.writer-cloud.com/chat/widgetloader/flowerpot/css/button.css',
        customerId: 'flowerpot1775032341',
        popupMode: 'byUser'
    });

    (function () {
        var RECAPTCHA = 'https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}';
        var ANALYTICS = [
            'https://mc.yandex.ru/metrika/tag.js',
            'https://www.googletagmanager.com/gtm.js?id=GTM-N2MNKNDW',
            'https://www.googletagmanager.com/gtag/js?id=G-27WP3P8931'
        ];
        var loaded = {};

        function load(src, id) {
            if (loaded[src]) return;
            loaded[src] = true;
            var script = document.createElement('script');
            script.async = true;
            script.src = src;
            if (id) script.id = id;
            document.body.appendChild(script);
        }

        function loadAnalytics() {
            ANALYTICS.forEach(function (src) {
                load(src);
            });
        }

        // Форма отправлена раньше, чем reCAPTCHA загрузилась: грузим сейчас, а cb кладём в очередь
        // ___grecaptcha_cfg.fns — api.js выполняет её при загрузке (приём из документации reCAPTCHA).
        window.recaptchaReady = function (cb) {
            load(RECAPTCHA);
            if (window.grecaptcha && grecaptcha.ready) return grecaptcha.ready(cb);
            var cfg = window.___grecaptcha_cfg = window.___grecaptcha_cfg || {};
            (cfg.fns = cfg.fns || []).push(cb);
        };

        var choice = null;
        try {
            choice = localStorage.getItem('cookie-consent');
        } catch (e) {
        }
        var banner = document.querySelector('.cookie-consent');
        banner.addEventListener('click', function (event) {
            var button = event.target.closest('[data-consent]');
            if (!button) return;
            try {
                localStorage.setItem('cookie-consent', button.dataset.consent);
            } catch (e) {
            }
            banner.hidden = true;
            if (button.dataset.consent === 'accepted') loadAnalytics();
        });
        // «Настройки cookie» в подвале снова показывают плашку; новый выбор — со следующей загрузки (спека 041)
        document.addEventListener('click', function (event) {
            if (event.target.closest('[data-cookie-settings]')) banner.hidden = false;
        });

        function afterLoad() {
            load('https://s2.writer-cloud.com/chat/widgetloader/widget-loader.js?v=' + Math.round(new Date().getMinutes() / 5), 'mw');
            if (choice === 'accepted') loadAnalytics();
        }

        if (document.readyState === 'complete') afterLoad();
        else window.addEventListener('load', afterLoad);
    })();
</script>
</body>
</html>




