@section('title', 'Мои билеты')
<main class="page">
    <div class="page__container">
        <div class="breadcrumbs">
            <ul>
                <li>
                    <a href="{{route('home')}}">Главная</a>
                </li>
                <li>
                    Мои билеты
                </li>
            </ul>
        </div>
        <section class="user-tickets">
            <h1>Ваши билеты</h1>
            <div class="user-tickets__slider swiper swiper-initialized swiper-horizontal swiper-pointer-events swiper-autoheight swiper-backface-hidden">
                <div class="user-tickets__nav-btns">
                    <div class="user-tickets__prev-btn icon-arrow swiper-button-disabled"></div>
                    <div class="user-tickets__next-btn icon-arrow"></div>
                </div>
                <div class="user-tickets__swiper swiper-wrapper" >
                    <div class="user-tickets__slide ticket swiper-slide swiper-slide-active">
                        <div class="ticket__top">
                            <div class="ticket__block">
                                <p>
                                    Отправление: <span>15.11.2024, 07:59</span>
                                </p>
                            </div>
                            <div class="ticket__block">
                                <p>
                                    Заказ: <span>Lorem ipsum dolor sit amet, consectetu</span>
                                </p>
                                <p>
                                    Дата заказа: <span>11.11.2024, 12:24:15</span>
                                </p>
                                <div class="ticket__double-block">
                                    <p>
                                        Билетов: <span>1</span>
                                    </p>
                                    <p>
                                        Багажа: <span>1</span>
                                    </p>
                                </div>
                            </div>
                            <div class="ticket__block">
                                <p>
                                    Статус заказа: <span class="ticket__green">Заказ оплачен</span>
                                </p>
                                <p>
                                    Оплачено: <span class="ticket__red">96.76&nbsp;Р</span>
                                </p>
                            </div>
                        </div>
                        <div class="ticket__middle">
                            <div class="ticket__middle-left">
                                <p class="icon-pin">Пятигорск</p>
                                <span>
                                    Ставропольский кр., г. Пятигорск, ул. Бунимовича, 34
                                </span>
                            </div>
                            <div class="ticket__middle-middle">
                                <div class="ticket__line"></div>
                                <p>Рейс: <span>(928) Астрахань-Ессентуки ОП</span></p>
                            </div>
                            <div class="ticket__middle-right">
                                <p class="icon-pin">Ессентуки</p>
                                <span>
                                    Ставропольский кр., г. Ессентуки, Суворовское шоссе, 1
                                </span>
                            </div>
                        </div>
                        <div class="ticket__bottom">
                            <div class="ticket__block">
                                <div class="ticket__name">
                                    <p>1</p>
                                    <p>Марина Вячеславовна Харченко</p>
                                </div>
                                <p class="ticket__bold">
                                    Билет №: <span class="ticket__green">ПЯ00280639</span>
                                </p>
                            </div>
                            <div class="ticket__block">
                                <div class="ticket__double-block">
                                    <p class="ticket__bold">
                                        Место: <span class="ticket__green">22</span>
                                    </p>
                                    <p class="ticket__bold">
                                        Место багажа: <span class="ticket__green">22</span>
                                    </p>
                                </div>
                                <p class="ticket__bold">
                                    Статус: <span class="ticket__green">Возвращен, 11.11.2024, 13:34</span>
                                </p>
                            </div>
                            <div class="ticket__block">
                                <p class="ticket__bold">
                                    Стоимость: <span class="ticket__red">96.76&nbsp;Р</span>
                                </p>
                                <p class="ticket__bold">
                                    К возврату: <span class="ticket__red">91.00&nbsp;Р</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="user-tickets__slide ticket swiper-slide swiper-slide-next" style="width: 1360px; margin-right: 10px;">
                        <div class="ticket__top">
                            <div class="ticket__block">
                                <p>
                                    Отправление: <span>15.11.2024, 07:59</span>
                                </p>
                            </div>
                            <div class="ticket__block">
                                <p>
                                    Заказ: <span>Lorem ipsum dolor sit amet, consectetu</span>
                                </p>
                                <p>
                                    Дата заказа: <span>11.11.2024, 12:24:15</span>
                                </p>
                                <div class="ticket__double-block">
                                    <p>
                                        Билетов: <span>1</span>
                                    </p>
                                    <p>
                                        Багажа: <span>1</span>
                                    </p>
                                </div>
                            </div>
                            <div class="ticket__block">
                                <p>
                                    Статус заказа: <span class="ticket__green">Заказ оплачен</span>
                                </p>
                                <p>
                                    Оплачено: <span class="ticket__red">96.76&nbsp;Р</span>
                                </p>
                            </div>
                        </div>
                        <div class="ticket__middle">
                            <div class="ticket__middle-left">
                                <p class="icon-pin">Пятигорск</p>
                                <span>
                                    Ставропольский кр., г. Пятигорск, ул. Бунимовича, 34
                                </span>
                            </div>
                            <div class="ticket__middle-middle">
                                <div class="ticket__line"></div>
                                <p>Рейс: <span>(928) Астрахань-Ессентуки ОП</span></p>
                            </div>
                            <div class="ticket__middle-right">
                                <p class="icon-pin">Ессентуки</p>
                                <span>
                                    Ставропольский кр., г. Ессентуки, Суворовское шоссе, 1
                                </span>
                            </div>
                        </div>
                        <div class="ticket__bottom">
                            <div class="ticket__block">
                                <div class="ticket__name">
                                    <p>1</p>
                                    <p>Марина Вячеславовна Харченко</p>
                                </div>
                                <p class="ticket__bold">
                                    Билет №: <span class="ticket__green">ПЯ00280639</span>
                                </p>
                            </div>
                            <div class="ticket__block">
                                <div class="ticket__double-block">
                                    <p class="ticket__bold">
                                        Место: <span class="ticket__green">22</span>
                                    </p>
                                    <p class="ticket__bold">
                                        Место багажа: <span class="ticket__green">22</span>
                                    </p>
                                </div>
                                <p class="ticket__bold">
                                    Статус: <span class="ticket__green">Возвращен, 11.11.2024, 13:34</span>
                                </p>
                            </div>
                            <div class="ticket__block">
                                <p class="ticket__bold">
                                    Стоимость: <span class="ticket__red">96.76&nbsp;Р</span>
                                </p>
                                <p class="ticket__bold">
                                    К возврату: <span class="ticket__red">91.00&nbsp;Р</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="user-tickets__pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal"><span class="swiper-pagination-bullet swiper-pagination-bullet-active"></span><span class="swiper-pagination-bullet"></span></div>
            </div>
        </section>
    </div>
</main>