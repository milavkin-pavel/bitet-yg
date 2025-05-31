<section id="sectionSearchTrip" class="tickets">
    <div class="tickets__bg">
        <picture>
            <source srcset="{{Vite::image('mainBg.webp')}}" type="image/webp">
            <img src="{{Vite::image('mainBg.png')}}" alt="Купить билеты на автобус">
        </picture>
    </div>
    <h1>Купить билеты на автобус</h1>
    <form id="sectionSearchTripMainBlock" wire:submit="search" action="#" class="tickets__main-block">
        <div class="tickets__selects">
            <select wire:model.change="fromSelected" data-search data-show-selected data-scroll id="fromCity" name="fromCity" class="tickets__select">
                <option value="" selected>Откуда</option>

                @foreach($from as $fromItem)
                    <option value="{{$fromItem['_uid']}}">{{$fromItem['address']}}</option>
                @endforeach    
            </select>
            <div class="tickets__switch-btn icon-two-arrows"></div>
            <select wire:model="toSelected" data-search data-show-selected data-scroll id="toCity" name="toCity" class="tickets__select">
                <option value="" selected>Куда</option>
                @foreach($to as $toItem)
                    <option value="{{$toItem['id']}}">{{$toItem['name']}} {{$toItem['regionName']}}</option>
                @endforeach
            </select>
        </div>
        <div class="tickets__calendar-wrapper">
            <input wire:model="tripDateSelected" id="calendarInput" class="tickets__calendar" data-placeholder-nohide placeholder="Когда">
            <i class="icon-arrow"></i>
        </div>

        <button 
            @disabled($inSearchState) 
            type="submit" 
            class="tickets__btn icon-search"
            @click="$('html, body').animate({scrollTop: $('#sectionSearchTripMainBlock').offset().top - 40}, 1000)"
        >
        Найти <span></span> 
        </button>

    </form>
</section>