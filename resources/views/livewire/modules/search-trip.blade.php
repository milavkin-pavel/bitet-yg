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
    <form id="sectionSearchTripMainBlock" 
          wire:submit="search" 
          action="#" 
          class="tickets__main-block relative">
        <div class="tickets__selects">
            <!-- Кастомный селектор "Откуда" -->
            <div class="custom-select" 
                 x-data="customSelect('from')" 
                 x-init="init()"
                 x-ref="fromSelect">
                <div class="custom-select__trigger" @click="toggle()" :class="{ 'open': isOpen }">
                    <span class="custom-select__placeholder" x-text="selectedText || 'Откуда'"></span>
                    <i class="custom-select__arrow" :class="{ 'open': isOpen }"></i>
                </div>
                <div class="custom-select__dropdown" x-show="isOpen" x-transition>
                    <div class="custom-select__search">
                        <input 
                            type="text" 
                            x-model="searchQuery" 
                            @input="filterOptions()"
                            placeholder="Поиск..."
                            class="custom-select__search-input"
                        >
                    </div>
                    <div class="custom-select__options" x-ref="options">
                        <div 
                            class="custom-select__option" 
                            :class="{ 'selected': selectedValue === '' }"
                            @click="selectOption('', 'Откуда')"
                        >
                            Откуда
                        </div>
                        <template x-for="option in filteredOptions" :key="option._selector">
                            <div 
                                class="custom-select__option" 
                                :class="{ 'selected': selectedValue === option._selector }"
                                @click="selectOption(option._selector, option._name)"
                            >
                                <span x-text="option._name"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div style="width: 0.75rem;height: 0.3rem;"></div>

            <!-- Кастомный селектор "Куда" -->
            <div class="custom-select" 
                 x-data="customSelect('to')" 
                 x-init="init()"
                 x-ref="toSelect"
                 wire:key="to-selector-{{ md5(json_encode($to)) }}">
                <div class="custom-select__trigger" @click="toggle()" :class="{ 'open': isOpen }">
                    <span class="custom-select__placeholder" x-text="selectedText || 'Куда'"></span>
                    <i class="custom-select__arrow" :class="{ 'open': isOpen }"></i>
                </div>
                <div class="custom-select__dropdown" x-show="isOpen" x-transition>
                    <div class="custom-select__search">
                        <input 
                            type="text" 
                            x-model="searchQuery" 
                            @input="filterOptions()"
                            placeholder="Поиск..."
                            class="custom-select__search-input"
                        >
                    </div>
                    <div class="custom-select__options" x-ref="options">
                        <div 
                            class="custom-select__option" 
                            :class="{ 'selected': selectedValue === '' }"
                            @click="selectOption('', 'Куда')"
                        >
                            Куда
                        </div>
                        <template x-for="option in filteredOptions" :key="option._selector">
                            <div 
                                class="custom-select__option" 
                                :class="{ 'selected': selectedValue === option._selector }"
                                @click="selectOption(option._selector, option._name)"
                            >
                                <span x-text="option._name"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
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

<script>
// Инициализируем после загрузки Livewire
document.addEventListener('livewire:init', () => {
    Alpine.data('customSelect', (type) => ({
        isOpen: false,
        searchQuery: '',
        selectedText: '',
        selectedValue: '',
        filteredOptions: [],
        allOptions: [],
        
        init() {
            this.loadOptions();
            this.setupClickOutside();
            this.setupKeyboardNavigation();
        },
        
        loadOptions() {
            // Получаем данные из Livewire через $wire
            if (type === 'from') {
                this.allOptions = this.$wire.from || [];
                this.selectedValue = this.$wire.fromSelected || '';
                this.selectedText = this.getSelectedText(this.selectedValue, this.allOptions);
            } else {
                this.allOptions = this.$wire.to || [];
                this.selectedValue = this.$wire.toSelected || '';
                this.selectedText = this.getSelectedText(this.selectedValue, this.allOptions);
            }
            this.filteredOptions = [...this.allOptions];
        },
        
        getSelectedText(selectedValue, options) {
            if (!selectedValue) return '';
            const selected = options.find(option => option._selector === selectedValue);
            return selected ? selected._name : '';
        },
        
        toggle() {
            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.searchQuery = '';
                this.filterOptions();
                this.$nextTick(() => {
                    this.$refs.options.scrollTop = 0;
                });
            }
        },
        
        selectOption(value, text) {
            this.selectedValue = value;
            this.selectedText = text;
            this.isOpen = false;
            this.searchQuery = '';
            
            // Обновляем Livewire через $wire
            if (type === 'from') {
                this.$wire.set('fromSelected', value);
            } else {
                this.$wire.set('toSelected', value);
            }
        },
        
        filterOptions() {
            if (!this.searchQuery) {
                this.filteredOptions = [...this.allOptions];
            } else {
                this.filteredOptions = this.allOptions.filter(option => 
                    option._name.toLowerCase().includes(this.searchQuery.toLowerCase())
                );
            }
        },
        
        setupClickOutside() {
            document.addEventListener('click', (e) => {
                if (!this.$el.contains(e.target)) {
                    this.isOpen = false;
                }
            });
        },
        
        setupKeyboardNavigation() {
            this.$el.addEventListener('keydown', (e) => {
                if (!this.isOpen) return;
                
                const options = this.$refs.options.querySelectorAll('.custom-select__option');
                const currentIndex = Array.from(options).findIndex(option => 
                    option.classList.contains('selected')
                );
                
                switch(e.key) {
                    case 'ArrowDown':
                        e.preventDefault();
                        const nextIndex = Math.min(currentIndex + 1, options.length - 1);
                        options[nextIndex]?.scrollIntoView({ block: 'nearest' });
                        break;
                    case 'ArrowUp':
                        e.preventDefault();
                        const prevIndex = Math.max(currentIndex - 1, 0);
                        options[prevIndex]?.scrollIntoView({ block: 'nearest' });
                        break;
                    case 'Enter':
                        e.preventDefault();
                        if (currentIndex >= 0) {
                            options[currentIndex]?.click();
                        }
                        break;
                    case 'Escape':
                        this.isOpen = false;
                        break;
                }
            });
        }
    }));
    
    // Слушаем обновления Livewire для перезагрузки данных
    document.addEventListener('livewire:updated', () => {
        // Обновляем селекторы
        const fromSelect = document.querySelector('[x-ref="fromSelect"]');
        const toSelect = document.querySelector('[x-ref="toSelect"]');
        
        if (fromSelect && fromSelect._x_dataStack) {
            const fromData = fromSelect._x_dataStack[0];
            fromData.loadOptions();
        }
        
        if (toSelect && toSelect._x_dataStack) {
            const toData = toSelect._x_dataStack[0];
            toData.loadOptions();
        }
    });
});
</script>