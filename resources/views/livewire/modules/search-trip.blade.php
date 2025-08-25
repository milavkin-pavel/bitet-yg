<section id="sectionSearchTrip" class="tickets mt-2">
    <div class="tickets__bg">
        <x-responsive-picture 
            image="main_bg_new"
            alt="Купить билеты на автобус"
            :width="1920"
            :height="1080"
            priority
            class="w-full h-auto"
        />
    </div>
    <div class="title">Купить билеты на автобус</div>
    <form id="sectionSearchTripMainBlock" wire:submit="search" action="#" class="tickets__main-block relative">
        <div class="tickets__selects">
            <select data-init-js wire:model.change="fromSelected" data-search data-show-selected data-scroll id="fromCity" name="fromCity" class="tickets__select">
                <option value="" selected>Откуда</option>

                @foreach($from as $fromItem)
                    <option value="{{$fromItem['_selector']}}">{{$fromItem['_name']}}</option>
                @endforeach    
            </select>
            {{-- <div class="tickets__switch-btn icon-two-arrows"></div> --}}
            <div style="width: 0.75rem;height: 0.3rem;"></div>
            <select data-init-js wire:model="toSelected" data-search data-show-selected data-scroll id="toCity" name="toCity" class="tickets__select">
                <option value="" selected>Куда</option>
                @foreach($to as $toItem)
                    <option value="{{$toItem['_selector']}}">{{$toItem['_name']}}</option>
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