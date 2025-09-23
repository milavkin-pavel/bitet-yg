<section id="sectionSearchTrip" class="tickets mt-2">
    <div class="tickets__bg">
        <x-responsive-picture 
            image="main_bg_new"
            alt="{{ $title }}"
            :width="1920"
            :height="1080"
            priority
            class="w-full h-auto"
        />
    </div>
    <div class="page-heading">{{ $title }}</div>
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
                    <!-- Поле поиска отображается при открытом селекте -->
                    <input 
                        x-show="isOpen"
                        type="text" 
                        x-model="searchQuery" 
                        @input="filterOptions()"
                        @click.stop
                        x-ref="searchInput"
                        placeholder="Поиск городов..."
                        class="custom-select__search-input"
                    >
                    <!-- Выбранное значение или плейсхолдер при закрытом селекте -->
                    <div x-show="!isOpen">
                        <div class="custom-select__placeholder" x-show="!selectedText">Откуда</div>
                        <div class="custom-select__selected" x-show="selectedText">
                            <div class="custom-select__selected-name" x-text="selectedText"></div>
                            <div class="custom-select__selected-region" x-show="selectedRegion" x-text="selectedRegion"></div>
                        </div>
                    </div>
                    <i class="custom-select__arrow" :class="{ 'open': isOpen }"></i>
                </div>
                <div class="custom-select__dropdown" x-show="isOpen" x-transition>
                    <div class="custom-select__options" x-ref="options">
                        <template x-if="filteredOptions.length === 0 && searchQuery.length > 0">
                            <div class="custom-select__option custom-select__option--empty custom-select__option--no-results">
                                <div class="custom-select__option-content">
                                    <div class="custom-select__empty-message">
                                        <div class="custom-select__empty-icon">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 1 0-.7.7l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0A4.5 4.5 0 1 1 14 9.5 4.5 4.5 0 0 1 9.5 14z" fill="currentColor"/>
                                            </svg>
                                        </div>
                                        <div class="custom-select__empty-text">
                                            <span class="custom-select__empty-title">Ничего не найдено</span>
                                            <span class="custom-select__empty-subtitle">Попробуйте изменить запрос</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template x-for="option in filteredOptions" :key="option._uniqueKey || option._selector">
                            <div 
                                class="custom-select__option" 
                                :class="{ 'selected': selectedValue === option._selector }"
                                @click="selectOption(option._selector, option._name)"
                            >
                                <div class="custom-select__option-content">
                                    <span x-text="option._name"></span>
                                    <span x-show="option._region" x-text="option._region" class="custom-select__option-region"></span>
                                </div>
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
                    <!-- Поле поиска отображается при открытом селекте -->
                    <input 
                        x-show="isOpen"
                        type="text" 
                        x-model="searchQuery" 
                        @input="filterOptions()"
                        @click.stop
                        x-ref="searchInput"
                        placeholder="Поиск городов..."
                        class="custom-select__search-input"
                    >
                    <!-- Выбранное значение или плейсхолдер при закрытом селекте -->
                    <div x-show="!isOpen">
                        <div class="custom-select__placeholder" x-show="!selectedText">Куда</div>
                        <div class="custom-select__selected" x-show="selectedText">
                            <div class="custom-select__selected-name" x-text="selectedText"></div>
                            <div class="custom-select__selected-region" x-show="selectedRegion" x-text="selectedRegion"></div>
                        </div>
                    </div>
                    <i class="custom-select__arrow" :class="{ 'open': isOpen }"></i>
                </div>
                <div class="custom-select__dropdown" x-show="isOpen" x-transition>
                    <div class="custom-select__options" x-ref="options">
                        <template x-if="filteredOptions.length === 0 && searchQuery.length === 0">
                            <div class="custom-select__option custom-select__option--empty custom-select__option--highlight">
                                <div class="custom-select__option-content">
                                    <div class="custom-select__empty-message">
                                        <div class="custom-select__empty-icon">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12 2L13.09 8.26L18 7L16.74 12.74L22 14L16.74 16.26L18 22L13.09 20.74L12 27L10.91 20.74L6 22L7.26 16.26L2 14L7.26 12.74L6 7L10.91 8.26L12 2Z" fill="currentColor"/>
                                            </svg>
                                        </div>
                                        <div class="custom-select__empty-text">
                                            <span class="custom-select__empty-title">Выберите пункт отправления</span>
                                            <span class="custom-select__empty-subtitle">Сначала укажите откуда едете</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template x-if="filteredOptions.length === 0 && searchQuery.length > 0">
                            <div class="custom-select__option custom-select__option--empty custom-select__option--no-results">
                                <div class="custom-select__option-content">
                                    <div class="custom-select__empty-message">
                                        <div class="custom-select__empty-icon">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 1 0-.7.7l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0A4.5 4.5 0 1 1 14 9.5 4.5 4.5 0 0 1 9.5 14z" fill="currentColor"/>
                                            </svg>
                                        </div>
                                        <div class="custom-select__empty-text">
                                            <span class="custom-select__empty-title">Ничего не найдено</span>
                                            <span class="custom-select__empty-subtitle">Попробуйте изменить запрос</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template x-for="option in filteredOptions" :key="option._uniqueKey || option._selector">
                            <div 
                                class="custom-select__option" 
                                :class="{ 'selected': selectedValue === option._selector }"
                                @click="selectOption(option._selector, option._name)"
                            >
                                <div class="custom-select__option-content">
                                    <span x-text="option._name"></span>
                                    <span x-show="option._region" x-text="option._region" class="custom-select__option-region"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="tickets__calendar-wrapper" x-data="customCalendar()" @click="toggle()">
            <input wire:model="tripDateSelected" id="tripDateInput" class="tickets__calendar" readonly style="color: transparent; user-select: none;">
            <span class="tickets__calendar-display" x-text="$wire.tripDateSelected ? getDisplayDate() : 'Когда'"></span>
            <i class="icon-arrow"></i>
            
            <!-- Кастомный календарь -->
            <div class="custom-calendar" x-show="isOpen" x-transition>
                <div class="custom-calendar__header">
                    <button type="button" @click.stop="previousMonth()" class="custom-calendar__nav-btn" title="Предыдущий месяц">
                        <span class="custom-calendar__nav-text">‹</span>
                    </button>
                    <div class="custom-calendar__month-year">
                        <span x-text="monthNames[currentMonth]"></span>
                        <span x-text="currentYear"></span>
                    </div>
                    <button type="button" @click.stop="nextMonth()" class="custom-calendar__nav-btn" title="Следующий месяц">
                        <span class="custom-calendar__nav-text">›</span>
                    </button>
                </div>
                
                <div class="custom-calendar__weekdays">
                    <template x-for="day in weekDays" :key="day">
                        <div class="custom-calendar__weekday" x-text="day"></div>
                    </template>
                </div>
                
                <div class="custom-calendar__days">
                    <template x-for="day in calendarDays" :key="`${day.date}-${day.month}-${day.year}`">
                        <button 
                            type="button"
                            class="custom-calendar__day"
                            :class="{
                                'custom-calendar__day--other-month': !day.isCurrentMonth,
                                'custom-calendar__day--today': day.isToday,
                                'custom-calendar__day--selected': day.isSelected,
                                'custom-calendar__day--disabled': day.isDisabled
                            }"
                            :disabled="day.isDisabled"
                            @click.stop="selectDate(day)"
                            x-text="day.date"
                        ></button>
                    </template>
                </div>
                
                <div class="custom-calendar__footer">
                    <button type="button" @click.stop="selectToday()" class="custom-calendar__today-btn">
                        Сегодня
                    </button>
                    <button type="button" @click.stop="clearDate()" class="custom-calendar__clear-btn">
                        Очистить
                    </button>
                </div>
            </div>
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

    <style>
    /* Простая стилизация для сообщения "Выберите пункт отправления" */
    .custom-select__option--highlight {
        background: #f8f9fa !important;
        border: 2px solid #e9ecef !important;
        margin: 8px !important;
        border-radius: 8px !important;
        position: relative;
    }

    .custom-select__empty-message {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        color: #6c757d;
    }

    .custom-select__empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        background: #e9ecef;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .custom-select__empty-icon svg {
        width: 14px;
        height: 14px;
        color: #6c757d;
    }

    .custom-select__empty-text {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .custom-select__empty-title {
        font-weight: 500;
        font-size: 14px;
        line-height: 1.3;
        color: #495057;
    }

    .custom-select__empty-subtitle {
        font-size: 12px;
        line-height: 1.3;
        color: #6c757d;
        font-weight: 400;
    }

    /* Простой hover эффект */
    .custom-select__option--highlight:hover {
        background: #e9ecef !important;
        border-color: #dee2e6 !important;
        transition: all 0.2s ease !important;
    }

    /* Увеличение размеров dropdown */
    .custom-select__dropdown {
        width: 150% !important;
        min-height: 150% !important;
        max-height: 300px !important;
    }

    .custom-select__options {
        max-height: 250px !important;
        overflow-y: auto !important;
    }

    /* Убираем эффекты hover, focus и blur для поля поиска */
    .custom-select__search-input:hover,
    .custom-select__search-input:focus,
    .custom-select__search-input:blur,
    .custom-select__search-input {
        outline: none !important;
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
    }

    /* Ограничиваем высоту региона одной строкой */
    .custom-select__selected-region {
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        max-height: 1.2em !important;
        line-height: 1.2 !important;
        width: 100% !important;
    }

    /* Стили для сообщения "Ничего не найдено" */
    .custom-select__option--no-results {
        background: #fff3cd !important;
        border: 2px solid #ffeaa7 !important;
        margin: 8px !important;
        border-radius: 8px !important;
        position: relative;
    }

    .custom-select__option--no-results .custom-select__empty-message {
        color: #856404;
    }

    .custom-select__option--no-results .custom-select__empty-icon {
        background: #ffeaa7;
    }

    .custom-select__option--no-results .custom-select__empty-icon svg {
        color: #856404;
    }

    .custom-select__option--no-results .custom-select__empty-title {
        color: #856404;
    }

    .custom-select__option--no-results .custom-select__empty-subtitle {
        color: #6c5f3f;
    }
    </style>
</section>

<script>
// Инициализируем после загрузки Livewire
document.addEventListener('livewire:init', () => {
    Alpine.data('customSelect', (type) => ({
        isOpen: false,
        searchQuery: '',
        selectedText: '',
        selectedRegion: '',
        selectedValue: '',
        filteredOptions: [],
        allOptions: [],
        
        init() {
            // Инициализируем filteredOptions как пустой массив для безопасности
            this.filteredOptions = [];
            this.loadOptions();
            this.setupClickOutside();
            this.setupKeyboardNavigation();
        },
        
        loadOptions() {
            // Получаем данные из Livewire через $wire
            if (type === 'from') {
                this.allOptions = Array.isArray(this.$wire.from) ? this.$wire.from : [];
                this.selectedValue = this.$wire.fromSelected || '';
                const selectedData = this.getSelectedData(this.selectedValue, this.allOptions);
                this.selectedText = selectedData.name;
                this.selectedRegion = selectedData.region;
            } else {
                this.allOptions = Array.isArray(this.$wire.to) ? this.$wire.to : [];
                this.selectedValue = this.$wire.toSelected || '';
                const selectedData = this.getSelectedData(this.selectedValue, this.allOptions);
                this.selectedText = selectedData.name;
                this.selectedRegion = selectedData.region;
            }
            this.filteredOptions = this.validateAndFilterOptions(this.allOptions);
        },
        
        getSelectedData(selectedValue, options) {
            if (!selectedValue) return { name: '', region: '' };
            const selected = options.find(option => option && option._selector === selectedValue);
            if (!selected) return { name: '', region: '' };
            
            return {
                name: selected._name || '',
                region: selected._region || ''
            };
        },
        
        toggle() {
            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.searchQuery = '';
                this.filterOptions();
                this.$nextTick(() => {
                    // Фокусируемся на поле поиска при открытии
                    if (this.$refs.searchInput) {
                        this.$refs.searchInput.focus();
                    }
                    this.$refs.options.scrollTop = 0;
                });
            }
        },
        
        selectOption(value, text) {
            this.selectedValue = value;
            this.selectedText = text;
            this.selectedRegion = '';
            this.isOpen = false;
            this.searchQuery = '';
            
            // Находим выбранную опцию для получения региона
            const selectedOption = this.allOptions.find(option => option && option._selector === value);
            if (selectedOption && selectedOption._region) {
                this.selectedRegion = selectedOption._region;
            }
            
            // Обновляем Livewire через $wire
            if (type === 'from') {
                this.$wire.set('fromSelected', value);
            } else {
                this.$wire.set('toSelected', value);
            }
        },
        
        filterOptions() {
            if (!this.searchQuery) {
                this.filteredOptions = this.validateAndFilterOptions(this.allOptions);
            } else {
                this.filteredOptions = this.allOptions.filter(option => 
                    option && 
                    option._name && 
                    option._selector && 
                    option._name.toLowerCase().includes(this.searchQuery.toLowerCase())
                );
            }
        },
        
        validateAndFilterOptions(options) {
            // Фильтруем undefined/null элементы и добавляем уникальные ключи
            const validOptions = [];
            const seenKeys = new Set();
            
            options.forEach((option, index) => {
                if (option && option._name && option._selector) {
                    // Создаем уникальный ключ, добавляя индекс если нужно
                    let uniqueKey = option._selector;
                    let counter = 0;
                    
                    while (seenKeys.has(uniqueKey)) {
                        counter++;
                        uniqueKey = `${option._selector}-${counter}`;
                    }
                    
                    seenKeys.add(uniqueKey);
                    validOptions.push({
                        ...option,
                        _uniqueKey: uniqueKey
                    });
                }
            });
            
            return validOptions;
        },
        
        setupClickOutside() {
            document.addEventListener('click', (e) => {
                if (!this.$el.contains(e.target)) {
                    this.isOpen = false;
                }
            });
        },
        
        setupKeyboardNavigation() {
            // Обработка клавиатуры для поля поиска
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
                        // Снимаем фокус с поля поиска при закрытии
                        if (this.$refs.searchInput) {
                            this.$refs.searchInput.blur();
                        }
                        break;
                }
            });
        }
    }));
    
    // Кастомный календарь
    Alpine.data('customCalendar', () => ({
        isOpen: false,
        currentMonth: new Date().getMonth(),
        currentYear: new Date().getFullYear(),
        selectedDate: null,
        
        monthNames: [
            'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
            'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
        ],
        
        weekDays: ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'],
        
        init() {
            this.setupClickOutside();
            this.loadSelectedDate();
            
            // Слушаем изменения в Livewire
            this.$watch('$wire.tripDateSelected', (newValue) => {
                if (newValue) {
                    this.selectedDate = new Date(newValue);
                    this.currentMonth = this.selectedDate.getMonth();
                    this.currentYear = this.selectedDate.getFullYear();
                } else {
                    this.selectedDate = null;
                }
            });
        },
        
        getDisplayDate() {
            // Используем данные из Livewire
            const tripDate = this.$wire.tripDateSelected;
            if (tripDate) {
                try {
                    const date = new Date(tripDate);
                    if (!isNaN(date.getTime())) {
                        return this.formatDateForDisplay(date);
                    }
                } catch (e) {
                    console.warn('Invalid date format:', tripDate);
                }
            }
            return '';
        },
        
        get calendarDays() {
            const firstDay = new Date(this.currentYear, this.currentMonth, 1);
            const lastDay = new Date(this.currentYear, this.currentMonth + 1, 0);
            const firstDayOfWeek = (firstDay.getDay() + 6) % 7; // Понедельник = 0
            const daysInMonth = lastDay.getDate();
            const days = [];
            
            // Дни предыдущего месяца
            const prevMonth = new Date(this.currentYear, this.currentMonth - 1, 0);
            for (let i = firstDayOfWeek - 1; i >= 0; i--) {
                const date = prevMonth.getDate() - i;
                days.push({
                    date,
                    month: this.currentMonth - 1,
                    year: this.currentYear,
                    isCurrentMonth: false,
                    isToday: false,
                    isSelected: false,
                    isDisabled: true
                });
            }
            
            // Дни текущего месяца
            const today = new Date();
            for (let i = 1; i <= daysInMonth; i++) {
                const isToday = i === today.getDate() && 
                               this.currentMonth === today.getMonth() && 
                               this.currentYear === today.getFullYear();
                const isSelected = this.selectedDate && 
                                 i === this.selectedDate.getDate() && 
                                 this.currentMonth === this.selectedDate.getMonth() && 
                                 this.currentYear === this.selectedDate.getFullYear();
                const isDisabled = new Date(this.currentYear, this.currentMonth, i) < new Date().setHours(0, 0, 0, 0);
                
                days.push({
                    date: i,
                    month: this.currentMonth,
                    year: this.currentYear,
                    isCurrentMonth: true,
                    isToday,
                    isSelected,
                    isDisabled
                });
            }
            
            // Дни следующего месяца
            const remainingDays = 42 - days.length; // 6 недель * 7 дней
            for (let i = 1; i <= remainingDays; i++) {
                days.push({
                    date: i,
                    month: this.currentMonth + 1,
                    year: this.currentYear,
                    isCurrentMonth: false,
                    isToday: false,
                    isSelected: false,
                    isDisabled: true
                });
            }
            
            return days;
        },
        
        loadSelectedDate() {
            // Используем данные из Livewire вместо input
            const tripDate = this.$wire.tripDateSelected;
            if (tripDate) {
                this.selectedDate = new Date(tripDate);
                this.currentMonth = this.selectedDate.getMonth();
                this.currentYear = this.selectedDate.getFullYear();
            }
        },
        
        toggle() {
            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.loadSelectedDate();
            }
        },
        
        previousMonth() {
            if (this.currentMonth === 0) {
                this.currentMonth = 11;
                this.currentYear--;
            } else {
                this.currentMonth--;
            }
        },
        
        nextMonth() {
            if (this.currentMonth === 11) {
                this.currentMonth = 0;
                this.currentYear++;
            } else {
                this.currentMonth++;
            }
        },
        
        selectDate(day) {
            if (day.isDisabled) return;
            
            this.selectedDate = new Date(day.year, day.month, day.date);
            const formattedDate = this.formatDate(this.selectedDate);
            
            // Обновляем Livewire (это автоматически обновит input через wire:model)
            this.$wire.set('tripDateSelected', formattedDate);
            
            this.isOpen = false;
        },
        
        selectToday() {
            const today = new Date();
            this.currentMonth = today.getMonth();
            this.currentYear = today.getFullYear();
            this.selectDate({
                date: today.getDate(),
                month: today.getMonth(),
                year: today.getFullYear(),
                isCurrentMonth: true,
                isDisabled: false
            });
        },
        
        clearDate() {
            this.selectedDate = null;
            this.$wire.set('tripDateSelected', '');
            this.isOpen = false;
        },
        
        formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        },
        
        formatDateForDisplay(date) {
            const months = [
                'Января', 'Февраля', 'Марта', 'Апреля', 'Мая', 'Июня',
                'Июля', 'Августа', 'Сентября', 'Октября', 'Ноября', 'Декабря'
            ];
            
            const day = date.getDate();
            const month = months[date.getMonth()];
            const year = date.getFullYear();
            
            return `${day} ${month} ${year}`;
        },
        
        setupClickOutside() {
            document.addEventListener('click', (e) => {
                if (!this.$el.contains(e.target)) {
                    this.isOpen = false;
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