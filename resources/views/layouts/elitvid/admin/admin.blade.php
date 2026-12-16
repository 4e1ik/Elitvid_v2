<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <meta name="description" content="Miminium Admin Template v.1">
    <meta name="author" content="Isna Nur Azis">
    <meta name="keyword" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elitvid Admin</title>

    <!-- start: Css -->
    <link rel="stylesheet" type="text/css" href="{{asset('/elitvid_assets//css/bootstrap.min.css')}}">

    <!-- plugins -->
    <link rel="stylesheet" type="text/css" href="{{asset('/elitvid_assets/css/plugins/font-awesome.min.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('/elitvid_assets/css/plugins/simple-line-icons.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('/elitvid_assets/css/plugins/animate.min.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('/elitvid_assets/css/plugins/fullcalendar.min.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('/elitvid_assets/css/plugins/dropzone.css')}}"/>
    <link href="{{asset('/elitvid_assets/css/style.css')}}" rel="stylesheet">
    <!-- end: Css -->

    <link rel="shortcut icon" href="{{asset('/elitvid_assets/img/logomi.png')}}">
    <style>
        /* Ограничение длины текста в таблицах админки — контент не выходит за экран */
        #content .admin-table-cell-truncate {
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        #content .admin-table-cell-truncate--short { max-width: 120px; }
        #content .admin-table-cell-truncate--medium { max-width: 180px; }
        #content .admin-table-cell-truncate--long { max-width: 280px; }
        .admin-flash-alert {
            position: fixed;
            top: 70px;
            right: 20px;
            left: 240px;
            z-index: 1050;
            max-width: 720px;
            margin-left: auto;
        }
        @media (max-width: 768px) {
            .admin-flash-alert {
                left: 20px;
                right: 20px;
                max-width: none;
            }
        }
    </style>
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
{{--    <script src="https://cdn.tiny.cloud/1/mdjp1eslo1j3haievd435v10sarfluypkdbgvsfg9v49pt1e/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>--}}
    <script src="https://cdn.tiny.cloud/1/5tqxeiuo652g8b1elyvstf5y8cvuzvr9c3oduhku638ncvqs/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.overrideDefaults({
            font_family_formats: 'Montserrat=Montserrat-Regular,sans-serif; Andale Mono=andale mono,times; Arial=arial,helvetica,sans-serif; Arial Black=arial black,avant garde; Book Antiqua=book antiqua,palatino; Comic Sans MS=comic sans ms,sans-serif; Courier New=courier new,courier; Georgia=georgia,palatino; Helvetica=helvetica; Impact=impact,chicago; Symbol=symbol; Tahoma=tahoma,arial,helvetica,sans-serif; Terminal=terminal,monaco; Times New Roman=times new roman,times; Trebuchet MS=trebuchet ms,geneva; Verdana=verdana,geneva; Webdings=webdings; Wingdings=wingdings,zapf dingbats',
            style_formats_merge: true,
            style_formats: [
                { title: 'Montserrat Light 24', inline: 'span', styles: { 'font-family': 'Montserrat-Light, sans-serif', 'font-size': '24px' } },
                { title: 'Montserrat Medium 32', inline: 'span', styles: { 'font-family': 'Montserrat-Medium, sans-serif', 'font-size': '32px' } }
            ],
            content_style: "@font-face{font-family:'Montserrat-Regular';src:url('{{ asset('/elitvid_assets/newDesign/newDesign/fonts/Montserrat-Regular.woff2') }}') format('woff2');font-weight:400;font-style:normal;font-display:swap}@font-face{font-family:'Montserrat-Light';src:url('{{ asset('/elitvid_assets/newDesign/newDesign/fonts/Montserrat-Light-cyrillic.woff2') }}') format('woff2');font-weight:300;font-style:normal;font-display:swap;unicode-range:U+0301,U+0400-045F,U+0490-0491,U+04B0-04B1,U+2116}@font-face{font-family:'Montserrat-Light';src:url('{{ asset('/elitvid_assets/newDesign/newDesign/fonts/Montserrat-Light-latin.woff2') }}') format('woff2');font-weight:300;font-style:normal;font-display:swap;unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}@font-face{font-family:'Montserrat-Medium';src:url('{{ asset('/elitvid_assets/newDesign/newDesign/fonts/Montserrat-Medium.woff2') }}') format('woff2');font-weight:500;font-style:normal;font-display:swap}"
        });
    </script>
</head>

<body id="mimin" class="dashboard">
<!-- start: Header -->
<nav class="navbar navbar-default header navbar-fixed-top">
    <div class="col-md-12 nav-wrapper">
        <div class="navbar-header" style="width:100%;">
            <div class="opener-left-menu is-open">
                <span class="top"></span>
                <span class="middle"></span>
                <span class="bottom"></span>
            </div>
            <a href="{{route('admin')}}" class="navbar-brand">
                <b>ELITVID</b>
            </a>

            <ul class="nav navbar-nav navbar-right user-nav">
                <li class="user-name">
                    <span>{{\Illuminate\Support\Facades\Auth::user()['username']}}</span>
                    @php $authRole = auth()->user()->role ?? null; @endphp
                    @if($authRole)
                        <span class="label label-default" style="margin-left: 6px;">{{ $authRole->label() }}</span>
                    @endif
                </li>
                <li class="dropdown avatar-dropdown">
                    <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" class="img-circle avatar" alt="user name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"/>
                    <ul class="dropdown-menu user-dropdown">
                        <li><a href="#"><span class="fa fa-user"></span> My Profile</a></li>
                        <li><a href="#"><span class="fa fa-calendar"></span> My Calendar</a></li>
                        <li role="separator" class="divider"></li>
                        <li class="more">
                            <ul>
                                <li><a href=""><span class="fa fa-cogs"></span></a></li>
                                <li><a href=""><span class="fa fa-lock"></span></a></li>
                                <li><a href=""><span class="fa fa-power-off "></span></a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="{{route('logout')}}">Выйти</a>
                </li>

            </ul>
        </div>
    </div>
</nav>
<!-- end: Header -->

<div class="container-fluid mimin-wrapper">

    <!-- start:Left Menu -->
    <div id="left-menu">
        <div class="sub-left-menu scroll">
            <ul class="nav nav-list">
                <li><div class="left-bg"></div></li>
                <li class="time">
                    <h1 class="animated fadeInLeft">21:00</h1>
                    <p class="animated fadeInRight">Sat,October 1st 2029</p>
                </li>
                <li class="ripple">
                    <a class="tree-toggle nav-header">
                        <span class="icon-drawar icons"></span> Кашпо
                        <span class="fa-angle-right fa right-arrow text-right"></span>
                    </a>
                    <ul class="nav nav-list tree" style="display: none;">
                        <li><a href="{{route('admin_round_pots')}}">Круглые кашпо</a></li>
                        <li><a href="{{route('admin_square_rectangular_pots')}}">Квадратные и прямоугольные кашпо</a></li>
                    </ul>
                </li>
                <li><a href="{{route('admin_urns')}}"><span class="fa fa-cube"></span> Урны</a></li>
                <li><a href="{{route('admin_plants.index')}}"><span class="fa fa-leaf"></span> Растения</a></li>
                <li><a href="{{route('admin_flowers.index')}}"><span class="fa fa-pagelines"></span> Цветы</a></li>
                <li class="ripple">
                    <a class="tree-toggle nav-header">
                        <span class="icon-vector icons"></span> Скамейки
                        <span class="fa-angle-right fa right-arrow text-right"></span>
                    </a>
                    <ul class="nav nav-list tree" style="display: none;">
                        <li><a href="{{route('admin_benches_verona')}}">Коллекция Verona</a></li>
                        <li><a href="{{route('admin_benches_stones')}}">Коллекция Stones</a></li>
                        <li><a href="{{route('admin_benches_solo')}}">Коллекция Solo</a></li>
                        <li><a href="{{route('admin_benches_lines')}}">Коллекция lines</a></li>
                        <li><a href="{{route('admin_benches_street_furniture')}}">Коллекция Street furniture</a></li>
                    </ul>
                </li>
                <li class="ripple">
                    <a class="tree-toggle nav-header">
                        <span class="fa-image fa"></span> Картинки
                        <span class="fa-angle-right fa right-arrow text-right"></span>
                    </a>
                    <ul class="nav nav-list tree" style="display: none;">
                        <li><a href="{{route('admin_static_images', ['page' => 'index'])}}">Главная страница</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'benches'])}}">Скамейки</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'bench_product_page'])}}">Страница товара скамейки</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'lines_benches'])}}">Коллекция lines</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'solo_benches'])}}">Коллекция Solo</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'stones_benches'])}}">Коллекция Stones</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'verona_benches'])}}">Коллекция Verona</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'street_furniture_benches'])}}">Коллекция Street furniture</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'bollards_and_fencing'])}}">Болларды и ограждения</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'decorations'])}}">Декоративные элементы</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'directions'])}}">Наши направления</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'facade_stucco_molding_and_panels'])}}">Фасадная лепнина и панели</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'parklets_and_canopies'])}}">Парклеты, навесы</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'pillars_and_covers'])}}">Столбы, накрывки</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'rotundas_and_colonnades'])}}">Ротонды и колоны</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'small_architectural_forms'])}}">Малые архитектурные формы</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'pots'])}}">Кашпо</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'pot_product_page'])}}">Страница товара кашпо</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'round_pots'])}}">Круглые кашпо</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'square_rectangular_pots'])}}">Квадратные и прямоугольные кашпо</a></li>
                    </ul>
                </li>
                <li><a href="{{route('admin_page_contents.index')}}"><span class="fa fa-file-text-o"></span>Страницы</a></li>
                <li><a href="{{route('admin_blog')}}"><span class="fa fa-newspaper-o"></span>Блог</a></li>
                <li><a href="{{route('admin_mails.index')}}"><span class="fa fa-envelope-o"></span> Письма</a></li>
                <li><a href="{{route('admin_orders.index')}}"><span class="fa fa-shopping-cart"></span> Заказы</a></li>
                <li><a href="{{route('users.index')}}"><span class="fa fa-users"></span> Пользователи</a></li>
            </ul>
        </div>
    </div>

@if(session('error'))
    <div class="admin-flash-alert">
        <div class="alert alert-warning alert-dismissible" role="alert" style="margin: 0;">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            {{ session('error') }}
        </div>
    </div>
@endif

@if(session('success'))
    <div class="admin-flash-alert">
        <div class="alert alert-success alert-dismissible" role="alert" style="margin: 0;">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            {{ session('success') }}
        </div>
    </div>
@endif

@yield('admin_content')

<div id="right-menu">
    <ul class="nav nav-tabs">
        <li class="active">
            <a data-toggle="tab" href="#right-menu-user">
                <span class="fa fa-comment-o fa-2x"></span>
            </a>
        </li>
        <li>
            <a data-toggle="tab" href="#right-menu-notif">
                <span class="fa fa-bell-o fa-2x"></span>
            </a>
        </li>
        <li>
            <a data-toggle="tab" href="#right-menu-config">
                <span class="fa fa-cog fa-2x"></span>
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <div id="right-menu-user" class="tab-pane fade in active">
            <div class="search col-md-12">
{{--                <input type="text" placeholder="search.."/>--}}
            </div>
            <div class="user col-md-12">
                <ul class="nav nav-list">
                    <li class="online">
                        <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                        <div class="name">
                            <h5><b>Bill Gates</b></h5>
                            <p>Hi there.?</p>
                        </div>
                        <div class="gadget">
                            <span class="fa  fa-mobile-phone fa-2x"></span>
                        </div>
                        <div class="dot"></div>
                    </li>
                    <li class="away">
                        <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                        <div class="name">
                            <h5><b>Bill Gates</b></h5>
                            <p>Hi there.?</p>
                        </div>
                        <div class="gadget">
                            <span class="fa  fa-desktop"></span>
                        </div>
                        <div class="dot"></div>
                    </li>
                    <li class="offline">
                        <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                        <div class="name">
                            <h5><b>Bill Gates</b></h5>
                            <p>Hi there.?</p>
                        </div>
                        <div class="dot"></div>
                    </li>
                    <li class="offline">
                        <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                        <div class="name">
                            <h5><b>Bill Gates</b></h5>
                            <p>Hi there.?</p>
                        </div>
                        <div class="dot"></div>
                    </li>
                    <li class="online">
                        <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                        <div class="name">
                            <h5><b>Bill Gates</b></h5>
                            <p>Hi there.?</p>
                        </div>
                        <div class="gadget">
                            <span class="fa  fa-mobile-phone fa-2x"></span>
                        </div>
                        <div class="dot"></div>
                    </li>
                    <li class="offline">
                        <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                        <div class="name">
                            <h5><b>Bill Gates</b></h5>
                            <p>Hi there.?</p>
                        </div>
                        <div class="dot"></div>
                    </li>
                    <li class="online">
                        <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                        <div class="name">
                            <h5><b>Bill Gates</b></h5>
                            <p>Hi there.?</p>
                        </div>
                        <div class="gadget">
                            <span class="fa  fa-mobile-phone fa-2x"></span>
                        </div>
                        <div class="dot"></div>
                    </li>
                    <li class="offline">
                        <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                        <div class="name">
                            <h5><b>Bill Gates</b></h5>
                            <p>Hi there.?</p>
                        </div>
                        <div class="dot"></div>
                    </li>
                    <li class="offline">
                        <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                        <div class="name">
                            <h5><b>Bill Gates</b></h5>
                            <p>Hi there.?</p>
                        </div>
                        <div class="dot"></div>
                    </li>
                    <li class="online">
                        <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                        <div class="name">
                            <h5><b>Bill Gates</b></h5>
                            <p>Hi there.?</p>
                        </div>
                        <div class="gadget">
                            <span class="fa  fa-mobile-phone fa-2x"></span>
                        </div>
                        <div class="dot"></div>
                    </li>
                    <li class="online">
                        <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                        <div class="name">
                            <h5><b>Bill Gates</b></h5>
                            <p>Hi there.?</p>
                        </div>
                        <div class="gadget">
                            <span class="fa  fa-mobile-phone fa-2x"></span>
                        </div>
                        <div class="dot"></div>
                    </li>

                </ul>
            </div>
            <!-- Chatbox -->
            <div class="col-md-12 chatbox">
                <div class="col-md-12">
                    <a href="#" class="close-chat">X</a><h4>Akihiko Avaron</h4>
                </div>
                <div class="chat-area">
                    <div class="chat-area-content">
                        <div class="msg_container_base">
                            <div class="row msg_container send">
                                <div class="col-md-9 col-xs-9 bubble">
                                    <div class="messages msg_sent">
                                        <p>that mongodb thing looks good, huh?
                                            tiny master db, and huge document store</p>
                                        <time datetime="2009-11-13T20:00">Timothy • 51 min</time>
                                    </div>
                                </div>
                                <div class="col-md-3 col-xs-3 avatar">
                                    <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" class=" img-responsive " alt="user name">
                                </div>
                            </div>

                            <div class="row msg_container receive">
                                <div class="col-md-3 col-xs-3 avatar">
                                    <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" class=" img-responsive " alt="user name">
                                </div>
                                <div class="col-md-9 col-xs-9 bubble">
                                    <div class="messages msg_receive">
                                        <p>that mongodb thing looks good, huh?
                                            tiny master db, and huge document store</p>
                                        <time datetime="2009-11-13T20:00">Timothy • 51 min</time>
                                    </div>
                                </div>
                            </div>

                            <div class="row msg_container send">
                                <div class="col-md-9 col-xs-9 bubble">
                                    <div class="messages msg_sent">
                                        <p>that mongodb thing looks good, huh?
                                            tiny master db, and huge document store</p>
                                        <time datetime="2009-11-13T20:00">Timothy • 51 min</time>
                                    </div>
                                </div>
                                <div class="col-md-3 col-xs-3 avatar">
                                    <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" class=" img-responsive " alt="user name">
                                </div>
                            </div>

                            <div class="row msg_container receive">
                                <div class="col-md-3 col-xs-3 avatar">
                                    <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" class=" img-responsive " alt="user name">
                                </div>
                                <div class="col-md-9 col-xs-9 bubble">
                                    <div class="messages msg_receive">
                                        <p>that mongodb thing looks good, huh?
                                            tiny master db, and huge document store</p>
                                        <time datetime="2009-11-13T20:00">Timothy • 51 min</time>
                                    </div>
                                </div>
                            </div>

                            <div class="row msg_container send">
                                <div class="col-md-9 col-xs-9 bubble">
                                    <div class="messages msg_sent">
                                        <p>that mongodb thing looks good, huh?
                                            tiny master db, and huge document store</p>
                                        <time datetime="2009-11-13T20:00">Timothy • 51 min</time>
                                    </div>
                                </div>
                                <div class="col-md-3 col-xs-3 avatar">
                                    <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" class=" img-responsive " alt="user name">
                                </div>
                            </div>

                            <div class="row msg_container receive">
                                <div class="col-md-3 col-xs-3 avatar">
                                    <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" class=" img-responsive " alt="user name">
                                </div>
                                <div class="col-md-9 col-xs-9 bubble">
                                    <div class="messages msg_receive">
                                        <p>that mongodb thing looks good, huh?
                                            tiny master db, and huge document store</p>
                                        <time datetime="2009-11-13T20:00">Timothy • 51 min</time>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="chat-input">
                    <textarea placeholder="type your message here.."></textarea>
                </div>
                <div class="user-list">
                    <ul>
                        <li class="online">
                            <a href=""  data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <div class="user-avatar"><img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name"></div>
                                <div class="dot"></div>
                            </a>
                        </li>
                        <li class="offline">
                            <a href="" data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                                <div class="dot"></div>
                            </a>
                        </li>
                        <li class="away">
                            <a href="" data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                                <div class="dot"></div>
                            </a>
                        </li>
                        <li class="online">
                            <a href="" data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                                <div class="dot"></div>
                            </a>
                        </li>
                        <li class="offline">
                            <a href="" data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                                <div class="dot"></div>
                            </a>
                        </li>
                        <li class="away">
                            <a href="" data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                                <div class="dot"></div>
                            </a>
                        </li>
                        <li class="offline">
                            <a href="" data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                                <div class="dot"></div>
                            </a>
                        </li>
                        <li class="offline">
                            <a href="" data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                                <div class="dot"></div>
                            </a>
                        </li>
                        <li class="away">
                            <a href="" data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                                <div class="dot"></div>
                            </a>
                        </li>
                        <li class="online">
                            <a href="" data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                                <div class="dot"></div>
                            </a>
                        </li>
                        <li class="away">
                            <a href="" data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                                <div class="dot"></div>
                            </a>
                        </li>
                        <li class="away">
                            <a href="" data-toggle="tooltip" data-placement="left" title="Akihiko avaron">
                                <img src="{{asset('/elitvid_assets/img/avatar.jpg')}}" alt="user name">
                                <div class="dot"></div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div id="right-menu-notif" class="tab-pane fade">

            <ul class="mini-timeline">
                <li class="mini-timeline-highlight">
                    <div class="mini-timeline-panel">
                        <h5 class="time">07:00</h5>
                        <p>Coding!!</p>
                    </div>
                </li>

                <li class="mini-timeline-highlight">
                    <div class="mini-timeline-panel">
                        <h5 class="time">09:00</h5>
                        <p>Playing The Games</p>
                    </div>
                </li>
                <li class="mini-timeline-highlight">
                    <div class="mini-timeline-panel">
                        <h5 class="time">12:00</h5>
                        <p>Meeting with <a href="#">Clients</a></p>
                    </div>
                </li>
                <li class="mini-timeline-highlight mini-timeline-warning">
                    <div class="mini-timeline-panel">
                        <h5 class="time">15:00</h5>
                        <p>Breakdown the Personal PC</p>
                    </div>
                </li>
                <li class="mini-timeline-highlight mini-timeline-info">
                    <div class="mini-timeline-panel">
                        <h5 class="time">15:00</h5>
                        <p>Checking Server!</p>
                    </div>
                </li>
                <li class="mini-timeline-highlight mini-timeline-success">
                    <div class="mini-timeline-panel">
                        <h5 class="time">16:01</h5>
                        <p>Hacking The public wifi</p>
                    </div>
                </li>
                <li class="mini-timeline-highlight mini-timeline-danger">
                    <div class="mini-timeline-panel">
                        <h5 class="time">21:00</h5>
                        <p>Sleep!</p>
                    </div>
                </li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
            </ul>

        </div>
        <div id="right-menu-config" class="tab-pane fade">
            <div class="col-md-12">
                <div class="col-md-6 padding-0">
                    <h5>Notification</h5>
                </div>
                <div class="col-md-6">
                    <div class="mini-onoffswitch onoffswitch-info">
                        <input type="checkbox" name="onoffswitch2" class="onoffswitch-checkbox" id="myonoffswitch1" checked>
                        <label class="onoffswitch-label" for="myonoffswitch1"></label>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-6 padding-0">
                    <h5>Custom Designer</h5>
                </div>
                <div class="col-md-6">
                    <div class="mini-onoffswitch onoffswitch-danger">
                        <input type="checkbox" name="onoffswitch2" class="onoffswitch-checkbox" id="myonoffswitch2" checked>
                        <label class="onoffswitch-label" for="myonoffswitch2"></label>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-6 padding-0">
                    <h5>Autologin</h5>
                </div>
                <div class="col-md-6">
                    <div class="mini-onoffswitch onoffswitch-success">
                        <input type="checkbox" name="onoffswitch2" class="onoffswitch-checkbox" id="myonoffswitch3" checked>
                        <label class="onoffswitch-label" for="myonoffswitch3"></label>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-6 padding-0">
                    <h5>Auto Hacking</h5>
                </div>
                <div class="col-md-6">
                    <div class="mini-onoffswitch onoffswitch-warning">
                        <input type="checkbox" name="onoffswitch2" class="onoffswitch-checkbox" id="myonoffswitch4" checked>
                        <label class="onoffswitch-label" for="myonoffswitch4"></label>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-6 padding-0">
                    <h5>Auto locking</h5>
                </div>
                <div class="col-md-6">
                    <div class="mini-onoffswitch">
                        <input type="checkbox" name="onoffswitch2" class="onoffswitch-checkbox" id="myonoffswitch5" checked>
                        <label class="onoffswitch-label" for="myonoffswitch5"></label>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-6 padding-0">
                    <h5>FireWall</h5>
                </div>
                <div class="col-md-6">
                    <div class="mini-onoffswitch">
                        <input type="checkbox" name="onoffswitch2" class="onoffswitch-checkbox" id="myonoffswitch6" checked>
                        <label class="onoffswitch-label" for="myonoffswitch6"></label>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-6 padding-0">
                    <h5>CSRF Max</h5>
                </div>
                <div class="col-md-6">
                    <div class="mini-onoffswitch onoffswitch-warning">
                        <input type="checkbox" name="onoffswitch2" class="onoffswitch-checkbox" id="myonoffswitch7" checked>
                        <label class="onoffswitch-label" for="myonoffswitch7"></label>
                    </div>
                </div>
            </div>


            <div class="col-md-12">
                <div class="col-md-6 padding-0">
                    <h5>Man In The Middle</h5>
                </div>
                <div class="col-md-6">
                    <div class="mini-onoffswitch onoffswitch-danger">
                        <input type="checkbox" name="onoffswitch2" class="onoffswitch-checkbox" id="myonoffswitch8" checked>
                        <label class="onoffswitch-label" for="myonoffswitch8"></label>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-6 padding-0">
                    <h5>Auto Repair</h5>
                </div>
                <div class="col-md-6">
                    <div class="mini-onoffswitch onoffswitch-success">
                        <input type="checkbox" name="onoffswitch2" class="onoffswitch-checkbox" id="myonoffswitch9" checked>
                        <label class="onoffswitch-label" for="myonoffswitch9"></label>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <input type="button" value="More.." class="btnmore">
            </div>

        </div>
    </div>
</div>
<!-- end: right menu -->

</div>

<!-- start: Mobile -->
<div id="mimin-mobile" class="reverse">
    <div class="mimin-mobile-menu-list">
        <div class="col-md-12 sub-mimin-mobile-menu-list animated fadeInLeft">
            <ul class="nav nav-list">
                <li class="ripple">
                    <a class="tree-toggle nav-header">
                        <span class="icon-drawar icons"></span> Кашпо
                        <span class="fa-angle-right fa right-arrow text-right"></span>
                    </a>
                    <ul class="nav nav-list tree" style="display: none;">
                        <li><a href="{{route('admin_round_pots')}}">Круглые кашпо</a></li>
                        <li><a href="{{route('admin_square_rectangular_pots')}}">Квадратные и прямоугольные кашпо</a></li>
                    </ul>
                </li>
                <li><a href="{{route('admin_urns')}}"><span class="fa fa-cube"></span> Урны</a></li>
                <li><a href="{{route('admin_plants.index')}}"><span class="fa fa-leaf"></span> Растения</a></li>
                <li><a href="{{route('admin_flowers.index')}}"><span class="fa fa-pagelines"></span> Цветы</a></li>
                <li class="ripple">
                    <a class="tree-toggle nav-header">
                        <span class="icon-vector icons"></span> Скамейки
                        <span class="fa-angle-right fa right-arrow text-right"></span>
                    </a>
                    <ul class="nav nav-list tree" style="display: none;">
                        <li><a href="{{route('admin_benches_verona')}}">Коллекция Verona</a></li>
                        <li><a href="{{route('admin_benches_stones')}}">Коллекция Stones</a></li>
                        <li><a href="{{route('admin_benches_solo')}}">Коллекция Solo</a></li>
                        <li><a href="{{route('admin_benches_lines')}}">Коллекция lines</a></li>
                        <li><a href="{{route('admin_benches_street_furniture')}}">Коллекция Street furniture</a></li>
                    </ul>
                </li>
                <li class="ripple">
                    <a class="tree-toggle nav-header">
                        <span class="fa-image fa"></span> Картинки
                        <span class="fa-angle-right fa right-arrow text-right"></span>
                    </a>
                    <ul class="nav nav-list tree" style="display: none;">
                        <li><a href="{{route('admin_static_images', ['page' => 'index'])}}">Главная страница</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'benches'])}}">Скамейки</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'bench_product_page'])}}">Страница товара скамейки</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'lines_benches'])}}">Коллекция lines</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'solo_benches'])}}">Коллекция Solo</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'stones_benches'])}}">Коллекция Stones</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'verona_benches'])}}">Коллекция Verona</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'street_furniture_benches'])}}">Коллекция Street furniture</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'bollards_and_fencing'])}}">Болларды и ограждения</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'decorations'])}}">Декоративные элементы</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'directions'])}}">Наши направления</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'facade_stucco_molding_and_panels'])}}">Фасадная лепнина и панели</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'parklets_and_canopies'])}}">Парклеты, навесы</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'pillars_and_covers'])}}">Столбы, накрывки</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'rotundas_and_colonnades'])}}">Ротонды и колоны</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'small_architectural_forms'])}}">Малые архитектурные формы</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'pots'])}}">Кашпо</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'pot_product_page'])}}">Страница товара кашпо</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'round_pots'])}}">Круглые кашпо</a></li>
                        <li><a href="{{route('admin_static_images', ['page' => 'square_rectangular_pots'])}}">Квадратные и прямоугольные кашпо</a></li>
                    </ul>
                </li>
                <li><a href="{{route('admin_page_contents.index')}}"><span class="fa fa-file-text-o"></span>Страницы</a></li>
                <li><a href="{{route('admin_blog')}}"><span class="fa fa-newspaper-o"></span>Блог</a></li>
                <li><a href="{{route('admin_mails.index')}}"><span class="fa fa-envelope-o"></span> Письма</a></li>
                <li><a href="{{route('admin_orders.index')}}"><span class="fa fa-shopping-cart"></span> Заказы</a></li>
                <li><a href="{{route('users.index')}}"><span class="fa fa-users"></span> Пользователи</a></li>

            </ul>
        </div>
    </div>
</div>
<button id="mimin-mobile-menu-opener" class="animated rubberBand btn btn-circle btn-danger">
    <span class="fa fa-bars"></span>
</button>
<!-- end: Mobile -->

<!-- start: Javascript -->
<script src="{{asset('/elitvid_assets/js/jquery.min.js')}}"></script>
<script src="{{asset('/elitvid_assets/js/jquery.ui.min.js')}}"></script>
<script src="{{asset('/elitvid_assets/js/bootstrap.min.js')}}"></script>


<!-- plugins -->
<script src="{{asset('/elitvid_assets/js/plugins/moment.min.js')}}"></script>
<script src="{{asset('/elitvid_assets/js/plugins/fullcalendar.min.js')}}"></script>
<script src="{{asset('/elitvid_assets/js/plugins/jquery.nicescroll.js')}}"></script>
<script src="{{asset('/elitvid_assets/js/plugins/jquery.vmap.min.js')}}"></script>
<script src="{{asset('/elitvid_assets/js/plugins/maps/jquery.vmap.world.js')}}"></script>
<script src="{{asset('/elitvid_assets/js/plugins/jquery.vmap.sampledata.js')}}"></script>
<script src="{{asset('/elitvid_assets/js/plugins/chart.min.js')}}"></script>
<script src="{{asset('/elitvid_assets/js/plugins/moment.min.js')}}"></script>
<script src="{{asset('/elitvid_assets/js/plugins/dropzone.js')}}"></script>
<script>
    // Отключаем автообнаружение Dropzone, чтобы избежать ошибок на страницах без форм загрузки
    if (typeof Dropzone !== 'undefined') {
        Dropzone.autoDiscover = false;
    }
</script>
<script src="{{asset('/elitvid_assets/js/plugins/jquery.nicescroll.js')}}"></script>


<!-- custom -->
<script src="{{asset('/elitvid_assets/js/main.js')}}"></script>
<script src="{{asset('/elitvid_assets/newDesign/newDesign/js/rowTableProduct.js')}}"></script>

<script type="text/javascript">
    $(document).ready(function(){

    });
</script>
<script type="text/javascript">
    (function(jQuery){

        // start: Chart =============

        Chart.defaults.global.pointHitDetectionRadius = 1;
        Chart.defaults.global.customTooltips = function(tooltip) {

            var tooltipEl = $('#chartjs-tooltip');

            if (!tooltip) {
                tooltipEl.css({
                    opacity: 0
                });
                return;
            }

            tooltipEl.removeClass('above below');
            tooltipEl.addClass(tooltip.yAlign);

            var innerHtml = '';
            if (undefined !== tooltip.labels && tooltip.labels.length) {
                for (var i = tooltip.labels.length - 1; i >= 0; i--) {
                    innerHtml += [
                        '<div class="chartjs-tooltip-section">',
                        '   <span class="chartjs-tooltip-key" style="background-color:' + tooltip.legendColors[i].fill + '"></span>',
                        '   <span class="chartjs-tooltip-value">' + tooltip.labels[i] + '</span>',
                        '</div>'
                    ].join('');
                }
                tooltipEl.html(innerHtml);
            }

            tooltipEl.css({
                opacity: 1,
                left: tooltip.chart.canvas.offsetLeft + tooltip.x + 'px',
                top: tooltip.chart.canvas.offsetTop + tooltip.y + 'px',
                fontFamily: tooltip.fontFamily,
                fontSize: tooltip.fontSize,
                fontStyle: tooltip.fontStyle
            });
        };
        var randomScalingFactor = function() {
            return Math.round(Math.random() * 100);
        };
        @if(isset($chart_data))
        var chartDistribution = @json($chart_data['distribution']);
        var chartWeeks = @json($chart_data['weeks']);
        var chartMailsPerWeek = @json($chart_data['mails_per_week']);

        var pieData = [
            { value: chartDistribution.blog || 0, color: "#129352", highlight: "#15BA67", label: "Блог" },
            { value: chartDistribution.bench_products || 0, color: "#FF6656", highlight: "#FF6656", label: "Скамейки" },
            { value: chartDistribution.pot_products || 0, color: "#FDB45C", highlight: "#15BA67", label: "Кашпо" }
        ];

        var barMailsData = {
            labels: chartWeeks,
            datasets: [{
                label: "Заявки",
                fillColor: "rgba(21,113,186,0.6)",
                strokeColor: "rgba(21,113,186,1)",
                highlightFill: "rgba(21,113,186,0.4)",
                highlightStroke: "rgba(21,113,186,1)",
                data: chartMailsPerWeek
            }]
        };
        @else
        var pieData = [];
        var barMailsData = { labels: [], datasets: [{ data: [] }] };
        @endif

        window.onload = function(){
            if ($(".pie-chart-distribution").length > 0 && pieData.length > 0) {
                var ctxPie = $(".pie-chart-distribution")[0].getContext("2d");
                window.myPie = new Chart(ctxPie).Pie(pieData, {
                    responsive: true,
                    showTooltips: true,
                    maintainAspectRatio: false
                });
            }
            if ($(".bar-chart-mails").length > 0 && barMailsData.labels.length > 0) {
                var canvasMails = $(".bar-chart-mails")[0];
                var parentMails = canvasMails.parentNode;
                canvasMails.width = parentMails.offsetWidth;
                canvasMails.height = parentMails.offsetHeight;
                window.myBarMails = new Chart(canvasMails.getContext("2d")).Bar(barMailsData, {
                    responsive: false,
                    showTooltips: true,
                    maintainAspectRatio: false
                });
            }
        };

        //  end:  Chart =============

        // start: Calendar =========
        $('.dashboard .calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay'
            },
            defaultDate: '2015-02-12',
            businessHours: true, // display business hours
            editable: true,
            events: [
                {
                    title: 'Business Lunch',
                    start: '2015-02-03T13:00:00',
                    constraint: 'businessHours'
                },
                {
                    title: 'Meeting',
                    start: '2015-02-13T11:00:00',
                    constraint: 'availableForMeeting', // defined below
                    color: '#20C572'
                },
                {
                    title: 'Conference',
                    start: '2015-02-18',
                    end: '2015-02-20'
                },
                {
                    title: 'Party',
                    start: '2015-02-29T20:00:00'
                },

                // areas where "Meeting" must be dropped
                {
                    id: 'availableForMeeting',
                    start: '2015-02-11T10:00:00',
                    end: '2015-02-11T16:00:00',
                    rendering: 'background'
                },
                {
                    id: 'availableForMeeting',
                    start: '2015-02-13T10:00:00',
                    end: '2015-02-13T16:00:00',
                    rendering: 'background'
                },

                // red areas where no events can be dropped
                {
                    start: '2015-02-24',
                    end: '2015-02-28',
                    overlap: false,
                    rendering: 'background',
                    color: '#FF6656'
                },
                {
                    start: '2015-02-06',
                    end: '2015-02-08',
                    overlap: true,
                    rendering: 'background',
                    color: '#FF6656'
                }
            ]
        });
        // end : Calendar==========

        // start: Maps============

        if (jQuery('.maps').length > 0) {
            jQuery('.maps').vectorMap({
                map: 'world_en',
                backgroundColor: null,
                color: '#fff',
                hoverOpacity: 0.7,
                selectedColor: '#666666',
                enableZoom: true,
                showTooltip: true,
                values: sample_data,
                scaleColors: ['#C8EEFF', '#006491'],
                normalizeFunction: 'polynomial'
            });
        }

        // end: Maps==============

    })(jQuery);
</script>

<script type="text/javascript">
    tinymce.init({
        selector: 'input#input',
        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
        toolbar: 'undo redo | blocks styles fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
    });
</script>
<script>
    // Спека 024: файл больше 10 МБ или запрос больше 100 МБ сервер не примет — говорим до отправки.
    document.addEventListener('submit', function (e) {
        var files = [].concat.apply([], [].map.call(e.target.querySelectorAll('input[type="file"]'), function (i) { return [].slice.call(i.files || []); }));
        var mb = 1024 * 1024, big = files.filter(function (f) { return f.size > 10 * mb; });
        var total = files.reduce(function (s, f) { return s + f.size; }, 0);
        var msg = big.length ? 'Файл «' + big[0].name + '» превышает 10 МБ. Уменьшите его и выберите снова.'
            : total > 100 * mb ? 'Файлы формы вместе весят ' + Math.round(total / mb) + ' МБ, можно до 100 МБ. Загрузите их в несколько приёмов.' : '';
        if (msg) { e.preventDefault(); alert(msg); }
    }, true);
</script>
<!-- end: Javascript -->
</body>
</html>
