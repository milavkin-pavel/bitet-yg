<div>
@section('title', $city->name)
@section('seo_title', "Расписание автобусов {$city->name} - автовокзалы {$city->name} 2025")
@section('seo_description', "Расписание автобусов из {$city->name}. Междугородние и международные рейсы 2025. Выберите автовокзал, маршрут и удобное время отправления.")

<main class="page">
    <div class="page__container">
        <!-- Хлебные крошки -->
        <nav class="breadcrumbs">
            <div class="breadcrumbs__wrapper">
                <a href="{{ route('home') }}" class="breadcrumbs__link">Главная</a>
                <span class="breadcrumbs__separator">/</span>
                <a href="{{ route('cities') }}" class="breadcrumbs__link">Города</a>
                <span class="breadcrumbs__separator">/</span>
                <span class="breadcrumbs__current">{{ $city->name }}</span>
            </div>
        </nav>

        <!-- Заголовок города -->
        <section class="city-header">
            <div class="city-header__wrapper">
                <h1 class="city-header__title">{{ $city->name }}</h1>
                @if($city->region)
                    <p class="city-header__region">{{ $city->region }}, {{ $city->country }}</p>
                @endif
                @if($city->timezone)
                    <p class="city-header__timezone">Часовой пояс: {{ $city->timezone }}</p>
                @endif
            </div>
        </section>

        <!-- Информация о городе -->
        <section class="city-info">
            <div class="city-info__wrapper">
                <div class="city-info__content">
                    <h2>Информация о городе</h2>
                    <div class="city-info__details">
                        <div class="city-info__item">
                            <strong>Название:</strong> {{ $city->name }}
                        </div>
                        @if($city->region)
                            <div class="city-info__item">
                                <strong>Регион:</strong> {{ $city->region }}
                            </div>
                        @endif
                        <div class="city-info__item">
                            <strong>Страна:</strong> {{ $city->country }}
                        </div>
                        @if($city->timezone)
                            <div class="city-info__item">
                                <strong>Часовой пояс:</strong> {{ $city->timezone }}
                            </div>
                        @endif
                        @if($city->latitude && $city->longitude)
                            <div class="city-info__item">
                                <strong>Координаты:</strong> {{ $city->latitude }}, {{ $city->longitude }}
                            </div>
                        @endif
                        <div class="city-info__item">
                            <strong>Количество групп автовокзалов:</strong> {{ $locationGroups->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Список групп автовокзалов -->
        @if($locationGroups->count() > 0)
            <section class="location-groups-section">
                <div class="location-groups-section__wrapper">
                    <h2 class="location-groups-section__title">Автовокзалы в {{ $city->name }}</h2>
                    <div class="location-groups-section__grid">
                        @foreach($locationGroups as $locationGroup)
                            <div class="location-groups-section__item">
                                <div class="location-groups-section__card">
                                    <h3 class="location-groups-section__card-title">
                                        {{ $locationGroup->name }}
                                    </h3>
                                    <p class="location-groups-section__card-count">
                                        Автовокзалов: {{ $locationGroup->locations_count }}
                                    </p>
                                    @if($locationGroup->locations->count() > 0)
                                        <div class="location-groups-section__locations">
                                            <h4>Список автовокзалов:</h4>
                                            <ul class="location-groups-section__locations-list">
                                                @foreach($locationGroup->locations as $location)
                                                    <li class="location-groups-section__location-item">
                                                        <a href="{{ route('home') }}?location={{ $location->id }}" 
                                                           class="location-groups-section__location-link">
                                                            {{ $location->name }}
                                                            @if($location->address)
                                                                <span class="location-groups-section__address">({{ $location->address }})</span>
                                                            @endif
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @else
            <section class="no-location-groups">
                <div class="no-location-groups__wrapper">
                    <p class="no-location-groups__message">
                        В городе {{ $city->name }} пока нет доступных автовокзалов.
                    </p>
                </div>
            </section>
        @endif

        <!-- Дополнительная информация -->
        <section class="city-additional-info">
            <div class="city-additional-info__wrapper">
                <div class="city-additional-info__content">
                    <h2>Планирование поездки из {{ $city->name }}</h2>
                    <p>
                        Используйте наш сервис для поиска и бронирования билетов на автобусы из {{ $city->name }}. 
                        Мы предоставляем актуальное расписание, цены и возможность онлайн-покупки билетов.
                    </p>
                    <div class="city-additional-info__actions">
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

.city-header {
    margin-bottom: 3rem;
    text-align: center;
}

.city-header__title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #212529;
    margin-bottom: 0.5rem;
}

.city-header__region {
    font-size: 1.2rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
}

.city-header__timezone {
    font-size: 1rem;
    color: #6c757d;
}

.city-info {
    margin-bottom: 3rem;
}

.city-info__content h2 {
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: #212529;
}

.city-info__details {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 0.5rem;
    border: 1px solid #dee2e6;
}

.city-info__item {
    margin-bottom: 0.5rem;
    font-size: 1rem;
    line-height: 1.5;
}

.city-info__item strong {
    color: #495057;
}

.location-groups-section {
    margin-bottom: 3rem;
}

.location-groups-section__title {
    font-size: 1.8rem;
    margin-bottom: 2rem;
    color: #212529;
    text-align: center;
}

.location-groups-section__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.location-groups-section__card {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
    padding: 1.5rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: box-shadow 0.3s ease;
}

.location-groups-section__card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.location-groups-section__card-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: #212529;
    margin-bottom: 0.5rem;
}

.location-groups-section__card-count {
    color: #6c757d;
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.location-groups-section__locations h4 {
    font-size: 1rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

.location-groups-section__locations-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.location-groups-section__location-item {
    margin-bottom: 0.5rem;
}

.location-groups-section__location-link {
    color: #007bff;
    text-decoration: none;
    font-size: 0.9rem;
    display: block;
    padding: 0.25rem 0;
}

.location-groups-section__location-link:hover {
    text-decoration: underline;
}

.location-groups-section__address {
    color: #6c757d;
    font-size: 0.8rem;
}

.no-location-groups {
    margin-bottom: 3rem;
    text-align: center;
}

.no-location-groups__message {
    font-size: 1.1rem;
    color: #6c757d;
    padding: 2rem;
    background: #f8f9fa;
    border-radius: 0.5rem;
    border: 1px solid #dee2e6;
}

.city-additional-info {
    margin-bottom: 3rem;
}

.city-additional-info__content h2 {
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: #212529;
}

.city-additional-info__content p {
    font-size: 1rem;
    line-height: 1.6;
    color: #495057;
    margin-bottom: 2rem;
}

.city-additional-info__actions {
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
    .city-header__title {
        font-size: 2rem;
    }
    
    .city-additional-info__actions {
        flex-direction: column;
    }
    
    .location-groups-section__grid {
        grid-template-columns: 1fr;
    }
}
</style>
</div>
