<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" xmlns:livewire="http://www.w3.org/1999/html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{\Illuminate\Support\Facades\Vite::asset('resources/images/AK-icon.png')}}"/>
    <link rel="apple-touch-icon" href="{{\Illuminate\Support\Facades\Vite::asset('resources/images/AK-icon.png')}}">
    <title>@yield('title', 'Page') - Билет ЮГ</title>
    <meta property="og:image"
          content="@yield('og-image', \Illuminate\Support\Facades\Vite::asset('resources/images/AK-icon.png') )"/>
    <meta property="og:image:secure_url"
          content="@yield('og-image', \Illuminate\Support\Facades\Vite::asset('resources/images/AK-icon.png') )"/>
    {{--    <meta property="og:image:width" content="1590"/>--}}
    {{--    <meta property="og:image:height" content="400"/>--}}
    <meta property="og:title" content="@yield('title') - Билет ЮГ"/>
    <meta property="og:description" content="@yield('og-description')"/>
    <meta property="og:url" content="{{\Illuminate\Support\Facades\URL::current()}}"/>
    <meta property="og:site_name" content="Билет ЮГ"/>
    <meta property="og:type" content="website"/>
    <meta name="description" content=""/>
    @livewireStyles
    @vite([
        'resources/css/app.css',
        'resources/js/app.min.js',
    ])
</head>
<body>

    <div class="wrapper">
        <div class="blackout"></div>
        <header class="header">
            <div class="header__container">
                <div class="header__wrapper">
                    <a href="{{route('home')}}" class="header__logo">
                        <img src="{{Vite::image('logo.svg')}}" alt="logo">
                    </a>
                    <ul>
                        <li><a href="#">Купить билет</a></li>
                        <li><a href="#">Аренда автобуса</a></li>
                        <li><a href="#">О нас</a></li>
                        <li><a href="#">Контакты</a></li>
                    </ul>
                    <div class="header__user-buttons">
                        <a href="#" data-popup="#sign-in" class="header__tickets-btn">Мои билеты</a>
                        <a href="#" data-popup="#sign-in" class="header__return-btn">Вернуть билет</a>
                    </div>
                    <div class="header__menu menu">
                        <button type="button" class="menu__icon icon-menu"><span></span></button>
                        <nav class="menu__body">
                            <ul>
                                <li><a href="#">Купить билет</a></li>
                                <li><a href="#">Аренда автобуса</a></li>
                                <li><a href="#">О нас</a></li>
                                <li><a href="#">Контакты</a></li>
                            </ul>
                            <div class="header__user-buttons header__user-buttons--small">
                                <a href="#" data-popup="#sign-in" class="header__tickets-btn">Мои билеты</a>
                                <a href="#" data-popup="#sign-in" class="header__return-btn">Вернуть билет</a>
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
                        <button type="button" data-spoller class="footer__title">Заголовок спойлера</button>
                        <ul class="footer__body">
                            <li>
                                Общество с ограниченной ответственностью «111»
                            </li>
                            <li>
                                355017, Россия, Ростов-на-Дону
                            </li>
                            <li>
                                ИНН 2634065555
                            </li>
                            <li>
                                КПП 263401555
                            </li>
                            <li>
                                ОГРН 1052600305555
                            </li>
                        </ul>
                    </div>
                    <div class="footer__item">
                        <button type="button" data-spoller class="footer__title">Как с нами связаться</button>
                        <ul class="footer__body">
                            <li>
                                <a href="mailto:upport@vvvv.ru">upport@vvvv.ru</a>
                            </li>
                            <li>
                                <a href="tel:+79383333333">+7(938)333-33-33</a>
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
                                <a href="#" class="footer__underline">
                                    Политика конфиденциальности
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="footer__item">
                        <button type="button" data-spoller class="footer__title">Дополнительно</button>
                        <ul class="footer__body">
                            <li><a href="#">Пассажирам</a></li>
                            <li><a href="#">Справочная</a></li>
                            <li><a href="#">Сотрудничество</a></li>
                            <li><a href="#">Публичная оферта</a></li>
                            <li><a href="#">Заявление о возврате</a></li>
                            <li><a href="#">Аренда автобуса</a></li>
                            <li><a href="#">Статьи</a></li>
                            <li><a href="#">О компании</a></li>
                            <li><a href="#">Новости</a></li>
                        </ul>
                    </div>
                </div>
                <div class="footer__bottom">
                    <p class="footer__bottom-left">
                        2024 Все права защищены
                    </p>
                    <div class="footer__bottom-right">
                        <p>
                            Разработано в <a href="https://web-ra.com/" target="_blank">Web-ra.com</a>
                        </p>
                        <img src="img/icons/webra.svg" alt="webra">
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <div id="sign-in" aria-hidden="true" class="popup">
        <div class="popup__wrapper">
            <div class="popup__content">
                <button data-close type="button" class="popup__close"></button>
                <div class="popup__text">
                    <h2>Вход в личный кабинет</h2>
                    <form action="#" class="popup__form">
                        <div class="popup__form-input-block icon-mail">
                            <input autocomplete="off" type="email" data-required="email" data-validate name="form[]" data-error placeholder="Введите ваш e-mail" class="popup__form-input">
                        </div>
                        <div class="popup__form-input-block icon-lock">
                            <input autocomplete="off" type="password" data-required data-validate name="form[]" data-error placeholder="Введите пароль" class="popup__form-input">
                        </div>
                        <div class="popup__captcha"></div>
                        <button class="popup__form-btn icon-user">Войти</button>
                    </form>
                </div>
                <div class="popup__bottom">
                    <a href="#" data-popup="#password-restore" class="popup__bottom-btn icon-lock-question">
                        Забыли пароль?
                    </a>
                    <a href="#" data-popup="#sign-up" class="popup__bottom-btn icon-user-plus">
                        Регистрация
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="sign-up" aria-hidden="true" class="popup">
        <div class="popup__wrapper">
            <div class="popup__content">
                <button data-close type="button" class="popup__close"></button>
                <div class="popup__text">
                    <h2>Регистрация</h2>
                    <form action="#" class="popup__form">
                        <div class="popup__form-input-block icon-mail">
                            <input autocomplete="off" type="email" data-required="email" data-validate name="form[]" data-error placeholder="Введите ваш e-mail" class="popup__form-input">
                        </div>
                        <div class="popup__form-input-block icon-lock">
                            <input autocomplete="off" type="password" data-required data-validate name="form[]" data-error placeholder="Придумайте пароль" class="popup__form-input">
                        </div>
                        <div class="popup__form-input-block icon-lock">
                            <input autocomplete="off" type="password" data-required data-validate name="form[]" data-error placeholder="Повторите пароль" class="popup__form-input">
                        </div>
                        <div class="popup__captcha"></div>
                        <button class="popup__form-btn icon-user-plus">Зарегистрироваться</button>
                    </form>
                </div>
                <div class="popup__bottom popup__bottom--single">
                    <p>
                        Уже есть аккаунт? <a href="#" data-popup="#sign-in">Войти</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div id="password-restore" aria-hidden="true" class="popup">
        <div class="popup__wrapper">
            <div class="popup__content">
                <button data-close type="button" class="popup__close"></button>
                <div class="popup__text">
                    <h2>Восстановление пароля</h2>
                    <form action="#" class="popup__form">
                        <div class="popup__form-input-block icon-mail">
                            <input autocomplete="off" type="email" data-required="email" data-validate name="form[]" data-error placeholder="Введите ваш e-mail" class="popup__form-input">
                        </div>
                        <div class="popup__captcha"></div>
                        <button class="popup__form-btn icon-lock">Восстановить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="rent" aria-hidden="true" class="popup">
        <div class="popup__wrapper">
            <div class="popup__content">
                <button data-close type="button" class="popup__close"></button>
                <div class="popup__text">
                    <h2>Заказать автобус</h2>
                    <form action="#" class="popup__form">
                        <div class="popup__form-input-block icon-user">
                            <input autocomplete="off" type="text" data-required data-validate name="form[]" data-error placeholder="Ваше имя" class="popup__form-input">
                        </div>
                        <div class="popup__form-input-block icon-phone">
                            <input autocomplete="off" type="text" data-required data-validate name="form[]" data-error placeholder="Ваш телефон" class="popup__form-input phone-input">
                        </div>
                        <button class="popup__form-btn">Оставить заявку</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="message" aria-hidden="true" class="popup">
        <div class="popup__wrapper">
            <div class="popup__content">
                <button data-close type="button" class="popup__close"></button>
                <div class="popup__text">
                    <h2>Оставить сообщение</h2>
                    <form action="#" class="popup__form">
                        <div class="popup__form-input-block icon-user">
                            <input autocomplete="off" type="text" data-required data-validate name="form[]" data-error placeholder="Ваше имя" class="popup__form-input">
                        </div>
                        <div class="popup__form-input-block icon-phone">
                            <input autocomplete="off" type="text" data-required data-validate name="form[]" data-error placeholder="Ваш телефон" class="popup__form-input phone-input">
                        </div>
                        <div class="popup__form-input-block icon-message">
                            <textarea autocomplete="off" name="form[]" placeholder="Ваше сообщение" data-required data-validate data-error class="popup__form-input"></textarea>
                        </div>
                        <button class="popup__form-btn">Отправить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>
