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
            
            @if(count($tickets) == 0)
                <h1 style="text-align: center;">У Вас пока нет билетов</h1>
            @else

                <h1>Ваши билеты</h1>
                <div class="user-tickets__slider swiper swiper-initialized swiper-horizontal swiper-pointer-events swiper-autoheight swiper-backface-hidden">
                    <div class="user-tickets__nav-btns">
                        <div class="user-tickets__prev-btn icon-arrow swiper-button-disabled"></div>
                        <div class="user-tickets__next-btn icon-arrow"></div>
                    </div>
                    <div class="user-tickets__swiper swiper-wrapper" >
                        
                        @foreach($tickets as $ticket)
                            <livewire:pages.orders-item :$ticket :key="$ticket->id">
                        @endforeach

                    </div>
                    <div class="user-tickets__pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal"><span class="swiper-pagination-bullet swiper-pagination-bullet-active"></span><span class="swiper-pagination-bullet"></span></div>
                </div>

            @endif

        </section>
    </div>
</main>