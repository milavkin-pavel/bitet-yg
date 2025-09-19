<div>
    @section('title', $city->name)
    @section('seo_title', $city->seo_title ?: "Расписание автобусов {$city->name} - автовокзалы {$city->name} 2025")
    @section('seo_description', $city->seo_description ?: "Расписание автобусов из {$city->name}. Междугородние и международные рейсы 2025. Выберите автовокзал, маршрут и удобное время отправления.")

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

            <livewire:modules.search-trip :title="'Автовокзалы ' . $city->name" />
            <livewire:modules.trip-list />

            <div style="background-color: #fff; border-radius: 1.8125rem; padding: 2.5rem;">

                <!-- Заголовок города -->
                <section class="city-header">
                    <div class="city-header__wrapper">
                        <h1 class="city-header__title">Автовокзалы и автостанции {{ $city->name }}</h1>
                        <p class="city-header__subtitle">Всего {{ $locationGroups->count() }} {{ $locationGroups->count() == 1 ? 'точка отправления' : 'точки отправления' }}</p>

                        <div class="city-header__stations">
                            @foreach($locationGroups as $locationGroup)
                            <a href="{{ $locationGroup->url }}" class="city-header__station-link">
                                {{ $locationGroup->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </section>

                <!-- Список групп автовокзалов -->
                @if($locationGroups->count() > 0)
                <section class="location-groups-section">
                    <div class="location-groups-section__wrapper">

                        <div class="location-groups-section__list">
                            @foreach($locationGroups as $locationGroup)
                            <div class="location-group-card">
                                <h3 class="location-group-card__title">{{ $locationGroup->name }}</h3>
                                
                                @if($locationGroup->address || $locationGroup->phone || $locationGroup->working_hours)
                                <div class="location-group-card__contact">
                                    @if($locationGroup->address)
                                    <div class="location-group-card__info-item">
                                        <strong>Адрес:</strong> {{ $locationGroup->address }}
                                    </div>
                                    @endif

                                    @if($locationGroup->phone)
                                    <div class="location-group-card__info-item">
                                        <strong>Телефон:</strong>
                                        <a href="tel:{{ $locationGroup->phone }}" class="location-group-card__phone-link">
                                            {{ $locationGroup->phone }}
                                        </a>
                                    </div>
                                    @endif

                                    @if($locationGroup->working_hours)
                                    <div class="location-group-card__info-item">
                                        <strong>Режим работы:</strong> {{ $locationGroup->working_hours }}
                                    </div>
                                    @endif
                                </div>
                                @endif

                                @if($locationGroup->how_to_get)
                                <div class="location-group-card__directions">
                                    <strong>Как добраться:</strong>
                                    <div class="location-group-card__directions-content">
                                        {!! nl2br(e($locationGroup->how_to_get)) !!}
                                    </div>
                                </div>
                                @endif

                                @if($locationGroup->description)
                                <div class="location-group-card__description">
                                    <strong>Описание:</strong>
                                    <div class="location-group-card__description-content">
                                        {!! $locationGroup->description !!}
                                    </div>
                                </div>
                                @endif

                                <div class="location-group-card__actions">
                                    <a href="{{ $locationGroup->url }}" class="location-group-card__btn">
                                        Подробнее о расписании
                                    </a>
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

            </div>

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
            text-align: left;
        }

        .city-header__title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 0.5rem;
        }

        .city-header__subtitle {
            font-size: 1.1rem;
            color: #6c757d;
            margin-bottom: 2rem;
        }

        .city-header__stations {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start;
            gap: 1rem 2rem;
            max-width: 800px;
        }

        .city-header__station-link {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        .city-header__station-link:hover {
            color: #0056b3;
            text-decoration: underline;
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
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #212529;
            text-align: center;
            font-weight: 700;
        }

        .location-groups-section__subtitle {
            font-size: 1.1rem;
            color: #6c757d;
            text-align: center;
            margin-bottom: 2rem;
        }

        .location-groups-section__list {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .location-group-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .location-group-card__title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            margin: 0 0 1rem 0;
        }

        .location-group-card__contact,
        .location-group-card__directions,
        .location-group-card__description {
            margin-bottom: 1rem;
        }

        .location-group-card__info-item {
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            line-height: 1.4;
        }

        .location-group-card__info-item strong {
            color: #333;
        }

        .location-group-card__phone-link {
            color: #007bff;
            text-decoration: none;
        }

        .location-group-card__phone-link:hover {
            text-decoration: underline;
        }

        .location-group-card__directions-content,
        .location-group-card__description-content {
            font-size: 0.95rem;
            line-height: 1.5;
            color: #555;
            margin-top: 0.5rem;
        }

        .location-group-card__actions {
            margin-top: 1rem;
            text-align: center;
        }

        .location-group-card__btn {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .location-group-card__btn:hover {
            background: #0056b3;
            color: white;
            text-decoration: none;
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


        @media (max-width: 768px) {
            .city-header__title {
                font-size: 2rem;
            }

            .city-header__stations {
                gap: 0.75rem 1.5rem;
            }

            .city-header__station-link {
                font-size: 0.9rem;
            }

            .location-groups-section__title {
                font-size: 1.5rem;
            }

            .location-group-card {
                padding: 1rem;
            }

            .location-group-card__title {
                font-size: 1.2rem;
            }
        }
    </style>
</div>