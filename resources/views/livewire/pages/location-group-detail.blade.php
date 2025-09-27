<div>
    @section('title', $locationGroup->name)
    @section('seo_title', $locationGroup->seo_title ?: "Автовокзал {$locationGroup->name} - расписание автобусов 2025")
    @section('seo_description', $locationGroup->seo_description ?: "Расписание автобусов с автовокзала {$locationGroup->name}. Междугородние и международные рейсы 2025. Выберите удобное время отправления.")

    <main class="page">
        <div class="page__container">

            <livewire:modules.search-trip :title="'Автовокзал ' . $locationGroup->name" :fromSelected="'location_group-' . $locationGroup->id" />
            <livewire:modules.trip-list />

            <!-- Хлебные крошки -->
            <div class="breadcrumbs">
                <ul>
                    <li>
                        <a href="{{ route('home') }}">Главная</a>
                    </li>
                    <li>
                        <a href="{{ route('cities') }}">Города</a>
                    </li>
                    <li>{{ $locationGroup->name }}</li>
                </ul>
            </div>

            <!-- Основная информация об автовокзале -->
            <section class="article">
                <div class="article__wrapper">
                    <div class="article__content">
                        <h2>Информация об автовокзале</h2>

                        <div class="station-info">
                            @if($locationGroup->address)
                            <div class="station-info__item">
                                <div class="station-info__icon">
                                    <i class="icon-location"></i>
                                </div>
                                <div class="station-info__content">
                                    <h4>Адрес</h4>
                                    <p>{{ $locationGroup->address }}</p>
                                </div>
                            </div>
                            @endif

                            @if($locationGroup->phone)
                            <div class="station-info__item">
                                <div class="station-info__icon">
                                    <i class="icon-phone"></i>
                                </div>
                                <div class="station-info__content">
                                    <h4>Телефон</h4>
                                    <p><a href="tel:{{ $locationGroup->phone }}">{{ $locationGroup->phone }}</a></p>
                                </div>
                            </div>
                            @endif

                            @if($locationGroup->working_hours)
                            <div class="station-info__item">
                                <div class="station-info__icon">
                                    <i class="icon-calendar"></i>
                                </div>
                                <div class="station-info__content">
                                    <h4>Режим работы</h4>
                                    <p>{{ $locationGroup->working_hours }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <!-- Дополнительная информация -->
            @if(
            !empty($locationGroup->how_to_get) ||
            !empty($locationGroup->description) ||
            !empty($locationGroup->yandex_map_script)
            )
            <section class="article">
                <div class="article__wrapper">
                    <div class="article__content">
                        @if(!empty($locationGroup->how_to_get))
                        <h3>Как добраться</h3>
                        <div class="station-details">
                            {!! nl2br(e($locationGroup->how_to_get)) !!}
                        </div>
                        @endif

                        @if(!empty($locationGroup->description))
                        <h3>О автовокзале</h3>
                        <div class="station-details">
                            {!! $locationGroup->description !!}
                        </div>
                        @endif

                        @if(!empty($locationGroup->yandex_map_script))
                        <section class="city-yandex-map">
                            <div class="city-yandex-map__wrapper">
                                {!! $locationGroup->yandex_map_script !!}
                            </div>
                        </section>
                        @endif

                    </div>
                </div>
            </section>
            @endif

        </div>
    </main>

    <style>
        /* Стили в соответствии с дизайном проекта */
        .station-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .station-info__item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 1rem;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .station-info__item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: #dd2a1b;
        }

        .station-info__icon {
            width: 3rem;
            height: 3rem;
            background: linear-gradient(135deg, #dd2a1b, #b91c1c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .station-info__icon i {
            font-size: 1.25rem;
        }

        .station-info__content {
            flex: 1;
        }

        .station-info__content h4 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #212529;
            margin: 0 0 0.5rem 0;
        }

        .station-info__content p {
            font-size: 1rem;
            color: #495057;
            line-height: 1.5;
            margin: 0;
        }

        .station-info__content a {
            color: #dd2a1b;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .station-info__content a:hover {
            color: #b91c1c;
            text-decoration: underline;
        }

        .station-details {
            background: #f8f9fa;
            border-radius: 0.75rem;
            padding: 1.5rem;
            border-left: 4px solid #dd2a1b;
            margin: 1rem 0;
        }

        .station-details p {
            margin: 0 0 1rem 0;
            line-height: 1.6;
        }

        .station-details p:last-child {
            margin-bottom: 0;
        }

        /* Адаптивность */
        @media (max-width: 768px) {
            .station-info {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .station-info__item {
                padding: 1rem;
                flex-direction: column;
                text-align: center;
            }

            .station-info__icon {
                width: 2.5rem;
                height: 2.5rem;
                font-size: 1rem;
                margin: 0 auto;
            }

            .station-info__content h4 {
                font-size: 1.125rem;
            }
        }

        @media (max-width: 480px) {
            .station-info__item {
                padding: 0.75rem;
            }

            .station-info__icon {
                width: 2rem;
                height: 2rem;
                font-size: 0.875rem;
            }

            .station-info__content h4 {
                font-size: 1rem;
            }

            .station-details {
                padding: 1rem;
            }
        }
    </style>
</div>