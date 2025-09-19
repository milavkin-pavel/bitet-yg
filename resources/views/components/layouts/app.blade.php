<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" xmlns:livewire="http://www.w3.org/1999/html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{\Illuminate\Support\Facades\Vite::asset('resources/img/logo.png')}}"/>
    <link rel="apple-touch-icon" href="{{\Illuminate\Support\Facades\Vite::asset('resources/img/logo.png')}}">
    <title>@yield('title', 'Page title') — Билет ЮГ</title>
    <meta property="og:image"
          content="@yield('og-image', \Illuminate\Support\Facades\Vite::asset('resources/img/logo.png') )"/>
    <meta property="og:image:secure_url"
          content="@yield('og-image', \Illuminate\Support\Facades\Vite::asset('resources/img/logo.png') )"/>
    {{--    <meta property="og:image:width" content="1590"/>--}}
    {{--    <meta property="og:image:height" content="400"/>--}}
    <meta property="og:title" content="@yield('seo_title') — Билет ЮГ"/>
    <meta property="og:description" content="@yield('seo_description')"/>
    <meta property="og:url" content="{{\Illuminate\Support\Facades\URL::current()}}"/>
    <meta property="og:site_name" content="Билет ЮГ"/>
    <meta property="og:type" content="website"/>
    <meta name="description" content="@yield('seo_description')"/>
    @livewireStyles
    @vite([
        'resources/css/app.css',
        'resources/js/app.min.js',
    ])
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </noscript>
</head>
<body>

    @persist('loader')
    <div
        id="loader"
        class="z-[100] fixed top-0 left-0 w-full h-full bg-[#ececec] grid justify-center place-content-center"
        >
        <div 
            class="w-[250px]"
        >
            <div>
                <img width="100%" src="{{ Vite::image('logo.svg') }}" alt="">
            </div>
            
            <div class="pt-5 pb-5 text-sm text-center tracking-widest text-black" >
                Загрузка...
            </div>
            
            <div id="progress" class="h-[2px] bg-sky-900 w-[0px]"></div>
        </div>
    </div>
    @endpersist
    
    <div class="wrapper">
        <div class="blackout"></div>
        <header class="header">
            <div class="header__container">
                <div class="header__wrapper">
                    <a href="{{route('home')}}" class="header__logo">
                        <img src="{{Vite::image('logo.svg')}}" alt="logo">
                    </a>
                    <ul x-data>

                        @if(Route::currentRouteName() == 'home')
                            <li><a href="{{route('home')}}" @click.prevent="$('html, body').animate({scrollTop: $('#sectionSearchTripMainBlock').offset().top - 40}, 1000)">Купить билет</a></li>
                        @else
                            <li><a href="{{route('home')}}">Купить билет</a></li>
                        @endif

                        {{-- <li><a href="{{route('cities')}}">Автовокзалы</a></li> --}}
                        <li><a href="{{route('page', ['slug' => 'bus-rental'])}}">Аренда автобуса</a></li>
                        <li><a href="{{route('page', ['slug' => 'about-the-company'])}}">О нас</a></li>
                        <li><a href="{{route('page', ['slug' => 'contacts'])}}">Контакты</a></li>
                    </ul>
                    <div class="header__user-buttons">

                        @guest
                            <a href="#" data-popup="#sign-in" class="header__tickets-btn">Мои билеты</a>
                        @endguest

                        @auth
                            <a href="{{route('orders')}}" class="header__tickets-btn">Мои билеты</a>
                            <a href="{{route('logout')}}" class="header__return-btn">Выйти</a>
                        @endauth

                    </div>
                    <div class="header__menu menu">
                        <button type="button" class="menu__icon icon-menu"><span></span></button>
                        <nav class="menu__body">
                            <ul>

                                <li><a href="{{route('home')}}">Купить билет</a></li>

                                <li><a href="{{route('page', ['slug' => 'bus-rental'])}}">Аренда автобуса</a></li>
                                <li><a href="{{route('page', ['slug' => 'about-the-company'])}}">О нас</a></li>
                                <li><a href="{{route('page', ['slug' => 'contacts'])}}">Контакты</a></li>
                            </ul>
                            <div class="header__user-buttons header__user-buttons--small">
                                @guest
                                    <a href="#" data-popup="#sign-in" class="header__tickets-btn">Мои билеты</a>
                                @endguest

                                @auth
                                    <a href="{{route('orders')}}" class="header__tickets-btn">Мои билеты</a>
                                    <a href="{{route('logout')}}" class="header__return-btn">Выйти</a>
                                @endauth
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </header>

        {{ $slot }}
        
        <footer class="footer">
            <div class="footer__container">
                <div data-spollers="700, max" class="footer__top">
                    <div class="footer__item">
                        <button type="button" data-spoller class="footer__title">{{__('footer.block.title')}}</button>
                        <ul class="footer__body">
                            <li>
                                {{__('footer.block.row1')}}
                            </li>
                            <li>
                                {{__('footer.block.row2')}}
                            </li>
                            <li>
                                {{__('footer.block.row3')}}
                            </li>
                            <li>
                                {{__('footer.block.row4')}}
                            </li>
                            <li>
                                {{__('footer.block.row5')}}
                            </li>
                        </ul>
                    </div>
                    <div class="footer__item">
                        <button type="button" data-spoller class="footer__title">Как с нами связаться</button>
                        <ul class="footer__body">
                            <li>
                                <a href="mailto:{{__('footer.contacts.email')}}">{{__('footer.contacts.email')}}</a>
                            </li>
                            <li>
                                <a href="tel:{{__('footer.contacts.phone')}}">{{__('footer.contacts.phone_formated')}}</a>
                            </li>
                            <li>
                                <div class="footer__info-block">
                                    <p>по телефону бронирование или заказ билета не производится</p>
                                </div>
                            </li>
                            <li>
                                <a href="#" data-popup="#message" class="footer__red-link">
                                    Оставить сообщение
                                </a>
                            </li>
                            <li>
                                <a href="{{route('page', ['slug' => 'privacy-policy'])}}" class="footer__underline">
                                    Политика конфиденциальности
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="footer__item">
                        <button type="button" data-spoller class="footer__title">Дополнительно</button>
                        <ul class="footer__body">
                            <li><a href="{{route('page', ['slug' => 'for-passengers'])}}">Пассажирам</a></li>
                            <li><a href="{{route('page', ['slug' => 'reference'])}}">Справочная</a></li>
                            <li><a href="{{route('page', ['slug' => 'cooperation'])}}">Сотрудничество</a></li>
                            <li><a href="{{route('page', ['slug' => 'public-offer'])}}">Публичная оферта</a></li>
                            <li><a href="{{route('page', ['slug' => 'refund-request'])}}">Заявление о возврате</a></li>
                            <li><a href="{{route('page', ['slug' => 'bus-rental'])}}">Аренда автобуса</a></li>
                            <li><a href="{{route('articles')}}">Статьи</a></li>
                            <li><a href="{{route('page', ['slug' => 'about-the-company'])}}">О компании</a></li>
                            <li><a href="{{route('news')}}">Новости</a></li>
                        </ul>
                    </div>
                </div>
                <div class="footer__bottom">
                    <p class="footer__bottom-left">
                        {{date('Y')}} Все права защищены
                    </p>
                    <div class="footer__bottom-right">
                        <p>
                            Разработано в <a href="https://web-ra.com/" target="_blank">Web-ra.com</a>
                        </p>
                        <img src="{{Vite::image('icons/webra.svg')}}" alt="webra">
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <livewire:pop-ups.log-in lazy="on-load">
    <livewire:pop-ups.sign-up lazy="on-load">
    <livewire:pop-ups.recover-password lazy="on-load">
    <livewire:pop-ups.bus-rental lazy="on-load">
    <livewire:pop-ups.leave-message lazy="on-load">
    
    @livewireScripts
    @livewireRecaptcha
</body>
</html>
