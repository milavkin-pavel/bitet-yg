<section id="sectionSearchTrip" class="tickets mt-2">
    <div class="tickets__bg">
        <picture>
            <img src="{{Vite::image('main_bg_new.png')}}" alt="Купить билеты на автобус">
        </picture>
    </div>
    <h1>Купить билеты на автобус</h1>
    <form id="sectionSearchTripMainBlock" wire:submit="search" action="#" class="tickets__main-block relative">
        <div class="tickets__selects">
            <select wire:model.change="fromSelected" data-search data-show-selected data-scroll id="fromCity" name="fromCity" class="tickets__select">
                <option value="" selected>Откуда</option>

                @foreach($from as $fromItem)
                    <option value="{{$fromItem['_uid']}}">{{$fromItem['name']}} @if(!empty($fromItem['address'])) ({{$fromItem['address']}}) @endif</option>
                @endforeach    
            </select>
            {{-- <div class="tickets__switch-btn icon-two-arrows"></div> --}}
            <div style="width: 0.75rem;height: 0.3rem;"></div>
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

        <!-- Спиннер -->
        <div wire:loading.flex wire:target="fromSelected, search" 
         class="absolute left-0 top-0 inset-y-0 right-3 flex items-center justify-center bg-white/60 backdrop-blur-sm w-full h-full rounded-[1.75rem]">
            <div class="animate-spin rounded-full h-9 w-9 border-2 border-blue-500 border-t-transparent"></div>
        </div>


    </form>
</section>