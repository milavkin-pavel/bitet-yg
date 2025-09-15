@section('title', 'Главная')
@section('seo_title', $homeArticle->seo_title)
@section('seo_description', $homeArticle->seo_description)
<main class="page">
    <div class="page__container">

        <livewire:modules.search-trip />
        <livewire:modules.trip-list />

        <section class="slide-block">
            <div class="title-section">Популярные рейсы</div>
            <div class="mx-auto grid grid-cols-1 md:grid-cols-2 gap-4 pt-6">
                @foreach($popularBusRoutes ?? [] as $popularBusRoute)
                    @if($popularBusRoute && 
                        isset($popularBusRoute->fromLocation, $popularBusRoute->toLocation) && 
                        $popularBusRoute->fromLocation && 
                        $popularBusRoute->toLocation)
                        <div
                            @click.prevent="$dispatch('start-search-trip', {
                                fromId : 'location-{{$popularBusRoute->fromLocation->id}}', 
                                toId : 'location-{{$popularBusRoute->toLocation->id}}', 
                                tripDate : {{ Js::from(date('d.m.Y')) }} 
                            }); $('html, body').animate({scrollTop: $('#sectionSearchTripMainBlock').offset().top - 40}, 1000)"
                            class="grid grid-cols-[auto_1fr_auto] items-center border-b border-gray-100 group cursor-pointer relative overflow-hidden transition-all duration-300 ease-in-out hover:bg-blue-50 rounded-lg py-2 md:py-4 md:p-4"
                        >
                            <div class="relative z-10">
                                <i class="fas fa-bus text-blue-500 mr-3 group-hover:text-blue-600 transition-colors duration-300"></i>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-[auto_auto_auto] items-center">
                                <span class="md:w-[50%] text-gray-700 font-medium group-hover:text-blue-700 transition-colors duration-300">
                                    {{ $popularBusRoute->fromLocation->title ?? 'Неизвестно' }}
                                </span>
                                <span class="md:mx-2 my-1 md:my-0 text-blue-400 group-hover:text-blue-500 transition-colors duration-300">
                                    <i class="fas fa-long-arrow-alt-down md:!hidden"></i>
                                    <i class="!hidden md:!inline fas fa-long-arrow-alt-right"></i>
                                </span>
                                <span class="text-gray-700 font-medium group-hover:text-blue-700 transition-colors duration-300">
                                    {{ $popularBusRoute->toLocation->title ?? 'Неизвестно' }}
                                </span>
                            </div>

                            <div class="text-red-500 font-semibold group-hover:text-red-600 transition-colors duration-300">
                                @if(isset($popularBusRoute->price) && $popularBusRoute->price > 0)
                                    от @money($popularBusRoute->price, 0) руб
                                @else
                                    Уточняйте цену
                                @endif
                            </div>

                            <div class="absolute bottom-0 left-0 h-0.5 w-0 bg-blue-400 group-hover:w-full transition-all duration-500 ease-in-out"></div>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
        <section class="benefits">
            <div class="benefits__block">
                <div class="benefits__img">
                    <img src="{{Vite::image('icons/1.svg')}}" alt="{{ __('bus_ticket.online_purchase') }}">
                </div>
                <div class="benefits__text-wrapper">
                    <div class="title-small">{{ __('bus_ticket.online_purchase') }}</div>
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
                    <div class="title-small">{{ __('bus_ticket.secure_payment') }}</div>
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
                    <div class="title-small">{{ __('bus_ticket.directions_count') }}</div>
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
                    <div class="title-small">{{ __('bus_ticket.insurance') }}</div>
                    <p>
                        {{ __('bus_ticket.insurance_amount') }}
                    </p>
                </div>
            </div>
        </section>
        <section class="rent">
            <div class="title-section">Аренда автобусов</div>
            <p>
                Современные автобусы с водителем на свадьбу, <br> школьную экскурсию или другое событие
            </p>
            <a href="#" data-popup="#rent" class="rent__btn">Заказать автобус</a>
        </section>
        <section class="about">
            <div class="about__img-block">
                <picture>
                    <source srcset="{{ \App\Services\ImageCompress\ImageCompressFacade::compress($aboutCompany->images[0], 350) }}" media="(max-width: 600px)">
                    <img src="{{ \App\Services\ImageCompress\ImageCompressFacade::compress($aboutCompany->images[0], 700) }}" alt="О компании">
                </picture>
            </div>
            <div class="about__text-block">
                <div class="title-section">
                    О компании
                </div>
                <p>
                    {!! nl2br($aboutCompany->description) !!}
                </p>
                <a href="{{route('page', ['slug' => 'about-the-company'])}}">Подробнее</a>
            </div>
        </section>
        <section class="spoiler">
            <div class="title-section">Справочная</div>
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
            <div class="title-section">Автовокзалы партнеры</div>
            <div class="slide-block__slider slide-block__slider--triple">
                <div class="slide-block__nav-btns">
                    <div class="slide-block__prev-btn icon-arrow"></div>
                    <div class="slide-block__next-btn icon-arrow"></div>
                </div>

                <div class="slide-block__swiper">
                    @foreach($partnerBusStations as $partnerBusStation)
                    <div class="slide-block__slide">
                        <a href="{{$partnerBusStation->url}}" class="slide-block__block">
                            <div class="slide-block__img-block">
                                <picture>
                                    <img src="{{\App\Services\ImageCompress\ImageCompressFacade::compress($partnerBusStation->firstImage()->path, 300)}}" alt="{{ $partnerBusStation->firstImage()->alt }}" 
                                                 title="{{ $partnerBusStation->firstImage()->title }}">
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
                <div data-showmore-content="3" class="article__content" style="height: 248px; overflow: hidden;">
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
