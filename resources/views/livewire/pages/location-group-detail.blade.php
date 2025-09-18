<div>
@section('title', $locationGroup->name)
@section('seo_title', "Автовокзалы {$locationGroup->name} - расписание автобусов 2025")
@section('seo_description', "Расписание автобусов с автовокзалов группы {$locationGroup->name}. Междугородние и международные рейсы 2025. Выберите автовокзал и удобное время отправления.")

<main class="page">
    <div class="page__container">
        <!-- Хлебные крошки -->
        <nav class="breadcrumbs">
            <div class="breadcrumbs__wrapper">
                <a href="{{ route('home') }}" class="breadcrumbs__link">Главная</a>
                <span class="breadcrumbs__separator">/</span>
                <a href="{{ route('cities') }}" class="breadcrumbs__link">Города</a>
                <span class="breadcrumbs__separator">/</span>
                <span class="breadcrumbs__current">{{ $locationGroup->name }}</span>
            </div>
        </nav>

        <!-- Компонент поиска -->
        <section class="search-section">
            <div class="search-section__wrapper">
                <h1 class="search-section__title">Поиск билетов на автобус</h1>
                <livewire:modules.search-trip />
            </div>
        </section>

        <!-- Заголовок группы автовокзалов -->
        <section class="location-group-header">
            <div class="location-group-header__wrapper">
                <h2 class="location-group-header__title">{{ $locationGroup->name }}</h2>
                <p class="location-group-header__count">
                    Автовокзалов в группе: {{ $locations->count() }}
                </p>
            </div>
        </section>

        <!-- Информация о группе автовокзалов -->
        <section class="location-group-info">
            <div class="location-group-info__wrapper">
                <div class="location-group-info__content">
                    <h3>Информация о группе автовокзалов</h3>
                    <div class="location-group-info__details">
                        <div class="location-group-info__item">
                            <strong>Название группы:</strong> {{ $locationGroup->name }}
                        </div>
                        <div class="location-group-info__item">
                            <strong>Количество автовокзалов:</strong> {{ $locations->count() }}
                        </div>
                        @if($locationGroup->cities->count() > 0)
                            <div class="location-group-info__item">
                                <strong>Города:</strong> 
                                {{ $locationGroup->cities->pluck('name')->join(', ') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- Список автовокзалов -->
        @if($locations->count() > 0)
            <section class="locations-section">
                <div class="locations-section__wrapper">
                    <h3 class="locations-section__title">Автовокзалы в группе {{ $locationGroup->name }}</h3>
                    <div class="locations-section__grid">
                        @foreach($locations as $location)
                            <div class="locations-section__item">
                                <div class="locations-section__card">
                                    <h4 class="locations-section__card-title">
                                        {{ $location->display_name }}
                                    </h4>
                                    @if($location->address)
                                        <p class="locations-section__card-address">
                                            <strong>Адрес:</strong> {{ $location->address }}
                                        </p>
                                    @endif
                                    @if($location->region_title)
                                        <p class="locations-section__card-region">
                                            <strong>Регион:</strong> {{ $location->region_title }}
                                        </p>
                                    @endif
                                    <div class="locations-section__card-actions">
                                        <a href="{{ route('home') }}?location={{ $location->id }}" 
                                           class="btn btn-primary">
                                            Найти рейсы
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @else
            <section class="no-locations">
                <div class="no-locations__wrapper">
                    <p class="no-locations__message">
                        В группе {{ $locationGroup->name }} пока нет доступных автовокзалов.
                    </p>
                </div>
            </section>
        @endif

        <!-- Дополнительная информация -->
        <section class="location-group-additional-info">
            <div class="location-group-additional-info__wrapper">
                <div class="location-group-additional-info__content">
                    <h3>Планирование поездки с автовокзалов {{ $locationGroup->name }}</h3>
                    <p>
                        Используйте наш сервис для поиска и бронирования билетов на автобусы с автовокзалов группы {{ $locationGroup->name }}. 
                        Мы предоставляем актуальное расписание, цены и возможность онлайн-покупки билетов.
                    </p>
                    <div class="location-group-additional-info__actions">
                        <a href="{{ route('buy-ticket') }}" class="btn btn-primary">
                            Купить билет
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-secondary">
                            Найти рейсы
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<style>
.breadcrumbs {
    margin-bottom: 2rem;
}

.breadcrumbs__wrapper {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
}

.breadcrumbs__link {
    color: #007bff;
    text-decoration: none;
}

.breadcrumbs__link:hover {
    text-decoration: underline;
}

.breadcrumbs__separator {
    color: #6c757d;
}

.breadcrumbs__current {
    color: #495057;
    font-weight: 500;
}

.search-section {
    margin-bottom: 3rem;
    background: #f8f9fa;
    padding: 2rem;
    border-radius: 0.5rem;
    border: 1px solid #dee2e6;
}

.search-section__title {
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
    color: #212529;
    text-align: center;
}

.location-group-header {
    margin-bottom: 3rem;
    text-align: center;
}

.location-group-header__title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #212529;
    margin-bottom: 0.5rem;
}

.location-group-header__count {
    font-size: 1.2rem;
    color: #6c757d;
}

.location-group-info {
    margin-bottom: 3rem;
}

.location-group-info__content h3 {
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: #212529;
}

.location-group-info__details {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 0.5rem;
    border: 1px solid #dee2e6;
}

.location-group-info__item {
    margin-bottom: 0.5rem;
    font-size: 1rem;
    line-height: 1.5;
}

.location-group-info__item strong {
    color: #495057;
}

.locations-section {
    margin-bottom: 3rem;
}

.locations-section__title {
    font-size: 1.8rem;
    margin-bottom: 2rem;
    color: #212529;
    text-align: center;
}

.locations-section__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.locations-section__card {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
    padding: 1.5rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: box-shadow 0.3s ease;
}

.locations-section__card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.locations-section__card-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: #212529;
    margin-bottom: 1rem;
}

.locations-section__card-address,
.locations-section__card-region {
    color: #6c757d;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.locations-section__card-address strong,
.locations-section__card-region strong {
    color: #495057;
}

.locations-section__card-actions {
    margin-top: 1rem;
}

.no-locations {
    margin-bottom: 3rem;
    text-align: center;
}

.no-locations__message {
    font-size: 1.1rem;
    color: #6c757d;
    padding: 2rem;
    background: #f8f9fa;
    border-radius: 0.5rem;
    border: 1px solid #dee2e6;
}

.location-group-additional-info {
    margin-bottom: 3rem;
}

.location-group-additional-info__content h3 {
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: #212529;
}

.location-group-additional-info__content p {
    font-size: 1rem;
    line-height: 1.6;
    color: #495057;
    margin-bottom: 2rem;
}

.location-group-additional-info__actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
    padding: 0.75rem 1.5rem;
    font-size: 1rem;
    font-weight: 500;
    text-align: center;
    text-decoration: none;
    border-radius: 0.375rem;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background-color: #007bff;
    color: #fff;
}

.btn-primary:hover {
    background-color: #0056b3;
    color: #fff;
    text-decoration: none;
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
}

.btn-secondary:hover {
    background-color: #545b62;
    color: #fff;
    text-decoration: none;
}

@media (max-width: 768px) {
    .location-group-header__title {
        font-size: 2rem;
    }
    
    .location-group-additional-info__actions {
        flex-direction: column;
    }
    
    .locations-section__grid {
        grid-template-columns: 1fr;
    }
    
    .search-section {
        padding: 1rem;
    }
}
</style>
</div>
