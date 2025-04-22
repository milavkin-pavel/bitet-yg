@section('title', 'Главная')
@section('seo_title', $homeArticle->seo_title)
@section('seo_description', $homeArticle->seo_description)
<main class="page">
    <div class="page__container">

        <livewire:modules.search-trip />
        <livewire:modules.trip-list />

        <section class="slide-block">
            <h2>Популярные рейсы</h2>

            <div class="mx-auto grid grid grid-cols-1 md:grid-cols-2 gap-4 pt-6">
                @foreach($popularBusRoutes as $popularBusRoute)
                <div 
                    @click.prevent="$dispatch('start-search-trip', {fromId : {{$popularBusRoute->fromLocation->api_location_id}}, toId : {{$popularBusRoute->toLocation->api_location_id}}, tripDate : '{{date("d.m.Y")}}' }); $('html, body').animate({scrollTop: $('#sectionSearchTripMainBlock').offset().top - 40}, 1000)"
                    class="bg-white rounded shadow-sm mb-2 p-3 hover:shadow-md transition-shadow cursor-pointer"
                >
                    <div class="flex justify-between items-center">
                        <div class="text-gray-700">{{$popularBusRoute->fromLocation->title}} > {{$popularBusRoute->toLocation->title}}</div>
                        <div class="text-red-500 text-sm">от @money($popularBusRoute->price) руб</div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- <div class="slide-block__slider">
                <div class="slide-block__nav-btns">
                    <div class="slide-block__prev-btn icon-arrow"></div>
                    <div class="slide-block__next-btn icon-arrow"></div>
                </div>
                <div class="slide-block__swiper">

                    @foreach($popularBusRoutes as $popularBusRoute)
                    <div class="slide-block__slide pop-bus-route">
                        <a href="#" @click.prevent="$dispatch('start-search-trip', {fromId : {{$popularBusRoute->fromLocation->api_location_id}}, toId : {{$popularBusRoute->toLocation->api_location_id}}, tripDate : '{{date("d.m.Y")}}' }); $('html, body').animate({scrollTop: $('#sectionSearchTripMainBlock').offset().top - 40}, 1000)" class="slide-block__block">
                            <div class="slide-block__img-block">
                                <picture>
                                    <img src="{{\App\Services\ImageCompress\ImageCompressFacade::compress($popularBusRoute->images[0], 300)}}" alt="placeholder image">
                                </picture>
                            </div>
                            <div class="slide-block__destination icon-location">
                                <p>{{$popularBusRoute->fromLocation->title}} - {{$popularBusRoute->toLocation->title}}</p>
                            </div>
                            <div class="slide-block__price">
                                <p>@money($popularBusRoute->price) руб.</p>
                            </div>
                        </a>
                    </div>
                    @endforeach

                </div>
                <div class="slide-block__pagination"></div>
            </div> --}}

        </section>
        <section class="benefits">
            <div class="benefits__block">
                <div class="benefits__img">
                    <img src="{{Vite::image('icons/1.svg')}}" alt="{{ __('bus_ticket.online_purchase') }}">
                </div>
                <div class="benefits__text-wrapper">
                    <h4>{{ __('bus_ticket.online_purchase') }}</h4>
                    <p>
                        {{ __('bus_ticket.buy_ticket_home') }}
                    </p>
                </div>
            </div>
            <div class="benefits__block">
                <div class="benefits__img">
                    <img src="{{Vite::image('icons/2.svg')}}" alt="{{ __('bus_ticket.secure_payment') }}">
                </div>
                <div class="benefits__text-wrapper">
                    <h4>{{ __('bus_ticket.secure_payment') }}</h4>
                    <p>
                        {{ __('bus_ticket.payment_security_text') }}
                    </p>
                </div>
            </div>
            <div class="benefits__block">
                <div class="benefits__img">
                    <img src="{{Vite::image('icons/3.svg')}}" alt="{{ __('bus_ticket.directions_count') }}">
                </div>
                <div class="benefits__text-wrapper">
                    <h4>{{ __('bus_ticket.directions_count') }}</h4>
                    <p>
                        {{ __('bus_ticket.carriers_choice') }}
                    </p>
                </div>
            </div>
            <div class="benefits__block">
                <div class="benefits__img">
                    <img src="{{Vite::image('icons/4.svg')}}" alt="{{ __('bus_ticket.insurance') }}">
                </div>
                <div class="benefits__text-wrapper">
                    <h4>{{ __('bus_ticket.insurance') }}</h4>
                    <p>
                        {{ __('bus_ticket.insurance_amount') }}
                    </p>
                </div>
            </div>
        </section>
        <section class="rent">
            <h2>Аренда автобусов</h2>
            <p>
                Современные автобусы с водителем на свадьбу, <br> школьную экскурсию или другое событие
            </p>
            <a href="#" data-popup="#rent" class="rent__btn">Заказать автобус</a>
        </section>
        <section class="about">
            <div class="about__img-block">
                <picture>
                    <img src="{{\App\Services\ImageCompress\ImageCompressFacade::compress($aboutCompany->images[0], 700)}}" alt="О компании">
                </picture>
            </div>
            <div class="about__text-block">
                <h2>
                    О компании
                </h2>
                <p>
                    {!! nl2br($aboutCompany->description) !!}
                </p>
                <a href="{{route('page', ['slug' => 'about-the-company'])}}">Подробнее</a>
            </div>
        </section>
        <section class="spoiler">
            <h2>Справочная</h2>
            <div data-spollers class="spollers">

                @foreach($references as $reference)
                <div class="spollers__item">
                    <button type="button" data-spoller class="spollers__title icon-arrow">
                        {{$reference->title}}
                    </button>
                    <div class="spollers__body">
                        {!!$reference->getWrappedContent()!!}
                    </div>
                </div>
                @endforeach

            </div>
        </section>
        <section class="slide-block">
            <h2>Автовокзалы партнеры</h2>
            <div class="slide-block__slider slide-block__slider--triple">
                <div class="slide-block__nav-btns">
                    <div class="slide-block__prev-btn icon-arrow"></div>
                    <div class="slide-block__next-btn icon-arrow"></div>
                </div>

                <div class="slide-block__swiper">
                    @foreach($partnerBusStations as $partnerBusStation)
                    <div class="slide-block__slide">
                        <a href="{{route('partner-station', ['id' => $partnerBusStation->id])}}" class="slide-block__block">
                            <div class="slide-block__img-block">
                                <picture>
                                    <img src="{{\App\Services\ImageCompress\ImageCompressFacade::compress($partnerBusStation->images[0], 300)}}" alt="placeholder image">
                                </picture>
                            </div>
                            <div class="slide-block__title">
                                <p>
                                    {{$partnerBusStation->title}}
                                </p>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
                <div class="slide-block__pagination"></div>
            </div>
        </section>
        <section class="article">
            <div data-showmore="items" class="article__wrapper">
                <div data-showmore-content="3" class="article__content">
                    {!! str($homeArticle->content)->sanitizeHtml() !!}
                </div>
                <button data-showmore-button type="button" class="article__more">
                    <span>Раскрыть</span>
                    <span>Скрыть</span>
                </button>
            </div>
        </section>
    </div>
</main>
