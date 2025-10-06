<div>
    @section('title', $city->name)
    @section('seo_title', $city->seo_title ?: "Расписание автобусов {$city->name} - автовокзалы {$city->name} 2025")
    @section('seo_description', $city->seo_description ?: "Расписание автобусов из {$city->name}. Междугородние и международные рейсы 2025. Выберите автовокзал, маршрут и удобное время отправления.")

    <main class="page">
        <div class="page__container">

            <livewire:modules.search-trip :title="'Автовокзалы ' . $city->name" :fromSelected="$this->getCitySearchSelector()" />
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
                    <li>{{ $city->name }}</li>
                </ul>
            </div>


            <div class="city-content">

                <!-- Навигация по автовокзалам -->
                @if($locationGroups->count() > 0)
                <section class="location-groups-nav">
                    <div class="title-section">Автовокзалы {{ $city->name }}</div>
                    <div class="location-groups-nav__grid">
                        @foreach($locationGroups as $index => $locationGroup)
                        <a href="#location-group-{{ $index }}" class="location-group-nav-link">
                            {{ $locationGroup->name }}
                        </a>
                        @endforeach
                    </div>
                </section>
                @endif

                <!-- Детальная информация об автовокзалах -->
                @if($locationGroups->count() > 0)
                <section class="location-groups-detail">
                    <div class="title-section">Подробная информация об автовокзалах</div>
                    <div class="location-groups-detail__grid">
                        @foreach($locationGroups as $index => $locationGroup)
                        <div id="location-group-{{ $index }}" class="location-group-detail-card">
                            <div class="location-group-detail-card__header">
                                <div class="location-group-detail-card__icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="location-group-detail-card__title">{{ $locationGroup->name }}</div>
                            </div>

                            <div class="location-group-detail-card__content">
                                @if($locationGroup->address)
                                <div class="location-group-detail-card__info">
                                    <div class="location-group-detail-card__info-icon">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div class="location-group-detail-card__info-content">
                                        <strong>Адрес:</strong>
                                        <span>{{ $locationGroup->address }}</span>
                                    </div>
                                </div>
                                @endif

                                @if($locationGroup->phone)
                                <div class="location-group-detail-card__info">
                                    <div class="location-group-detail-card__info-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="location-group-detail-card__info-content">
                                        <strong>Телефон:</strong>
                                        <div class="location-group-detail-card__phones">
                                            @foreach(explode("\n", trim($locationGroup->phone)) as $phone)
                                                @if(trim($phone))
                                                <a href="tel:{{ trim($phone) }}" class="location-group-detail-card__phone">{{ trim($phone) }}</a>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @if($locationGroup->working_hours)
                                <div class="location-group-detail-card__info">
                                    <div class="location-group-detail-card__info-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="location-group-detail-card__info-content">
                                        <strong>Режим работы:</strong>
                                        <span>{{ $locationGroup->working_hours }}</span>
                                    </div>
                                </div>
                                @endif
                            </div>

                            @if($locationGroup->how_to_get || $locationGroup->description)
                            <div class="location-group-detail-card__additional">
                                @if($locationGroup->how_to_get)
                                <div class="location-group-detail-card__section">
                                    <div class="location-group-detail-card__section-title">
                                        <i class="fas fa-route"></i>
                                        Как добраться
                                    </div>
                                    <div class="location-group-detail-card__section-content">
                                        {!! nl2br(e($locationGroup->how_to_get)) !!}
                                    </div>
                                </div>
                                @endif

                                @if($locationGroup->description)
                                <div class="location-group-detail-card__section">
                                    <div class="location-group-detail-card__section-title">
                                        <i class="fas fa-info-circle"></i>
                                        Описание
                                    </div>
                                    <div class="location-group-detail-card__section-content">
                                        {!! $locationGroup->description !!}
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endif

                            @if($locationGroup->yandex_map_script)
                            <div class="location-group-detail-card__map">
                                <div class="location-group-detail-card__section-title">
                                    <i class="fas fa-map-marked-alt"></i>
                                    Расположение на карте
                                </div>
                                <div class="location-group-detail-card__map-container">
                                    {!! $locationGroup->yandex_map_script !!}
                                </div>
                            </div>
                            @endif

                        </div>
                        @endforeach
                    </div>
                </section>
                @else
                <section class="no-location-groups">
                    <div class="no-location-groups__content">
                        <div class="no-location-groups__icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="no-location-groups__title">Автовокзалы не найдены</div>
                        <p>В городе {{ $city->name }} пока нет доступных автовокзалов.</p>
                    </div>
                </section>
                @endif

                @if(!empty($city->description) || !empty($city->yandex_map_script))
                <section class="article">
                    <div class="article__wrapper">
                        <div class="article__content">
                            @if(!empty($city->description))
                            {!! $city->description !!}
                            @endif
                            @if(!empty($city->yandex_map_script))
                            <section class="city-yandex-map">
                                <div class="city-yandex-map__wrapper">
                                    {!! $city->yandex_map_script !!}
                                </div>
                            </section>
                            @endif
                        </div>
                    </div>
                </section>
                @endif

            </div>

        </div>
    </main>

    <style>
        /* Основные стили контента */
        .city-content {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
        }

        .city-subtitle {
            font-size: 1.1rem;
            color: #64748b;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        /* Стили для навигации по автовокзалам */
        .location-groups-nav {
            margin-bottom: 3rem;
        }

        .location-groups-nav__grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 2rem;
        }

        .location-group-nav-link {
            display: block;
            padding: 0.75rem 0.1rem;
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        /* Стили для станций в заголовке */
        .city-stations {
            margin-top: 2rem;
        }

        .city-stations h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 1.5rem;
        }

        .city-stations__grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
        }

        .city-station-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .city-station-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-color: #3b82f6;
        }

        .city-station-card__icon {
            width: 3rem;
            height: 3rem;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }

        .city-station-card__content h4 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0 0 0.25rem 0;
        }

        .city-station-card__address {
            font-size: 0.9rem;
            color: #64748b;
            margin: 0;
        }

        /* Стили для детальной информации об автовокзалах */
        .location-groups-detail {
            margin-top: 3rem;
        }

        .location-groups-detail__grid {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            margin-top: 2rem;
        }

        .location-group-detail-card {
            background: #ffffff;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .location-group-detail-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6, #06b6d4);
        }

        .location-group-detail-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .location-group-detail-card__header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .location-group-detail-card__icon {
            width: 3rem;
            height: 3rem;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }

        .location-group-detail-card__title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .location-group-detail-card__content {
            margin-bottom: 1.5rem;
        }

        .location-group-detail-card__info {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1rem;
            padding: 0.75rem;
            background: #fefefe;
            border-radius: 0.5rem;
            border: 1px solid #f1f5f9;
        }

        .location-group-detail-card__info-icon {
            width: 1.5rem;
            height: 1.5rem;
            color: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .location-group-detail-card__info-content {
            flex: 1;
        }

        .location-group-detail-card__info-content strong {
            color: #374151;
            font-weight: 600;
            display: block;
            margin-bottom: 0.25rem;
        }

        .location-group-detail-card__phones {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .location-group-detail-card__phone {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
            display: block;
            padding: 0.25rem 0;
            transition: color 0.2s ease;
        }

        .location-group-detail-card__phone:hover {
            text-decoration: underline;
            color: #1d4ed8;
        }

        .location-group-detail-card__additional {
            margin-bottom: 1.5rem;
        }

        .location-group-detail-card__section {
            margin-bottom: 1.5rem;
        }

        .location-group-detail-card__section-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.75rem;
        }

        .location-group-detail-card__section-title i {
            color: #3b82f6;
        }

        .location-group-detail-card__section-content {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            line-height: 1.6;
            color: #4b5563;
        }

        .location-group-detail-card__map {
            margin-top: 1.5rem;
        }

        .location-group-detail-card__map-container {
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 0.75rem;
        }

        .location-group-detail-card__map-container iframe {
            width: 100%;
            height: 400px;
            border: none;
            display: block;
        }

        .location-group-detail-card__map-container ymaps {
            border-radius: 0.75rem;
        }

        .location-group-detail-card__actions {
            text-align: center;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .location-group-detail-card__btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(59, 130, 246, 0.3);
        }

        .location-group-detail-card__btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(59, 130, 246, 0.4);
            color: white;
            text-decoration: none;
        }

        /* Стили для пустого состояния */
        .no-location-groups {
            text-align: center;
            padding: 4rem 2rem;
        }

        .no-location-groups__content {
            max-width: 400px;
            margin: 0 auto;
        }

        .no-location-groups__icon {
            width: 4rem;
            height: 4rem;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 1.5rem;
        }

        .no-location-groups__title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.75rem;
        }

        .no-location-groups p {
            color: #64748b;
            font-size: 1rem;
            line-height: 1.5;
        }

        /* Адаптивность */
        @media (max-width: 768px) {
            .city-content {
                padding: 1.5rem;
                margin-top: 1rem;
            }

            .location-groups-nav__grid {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }

            .location-group-nav-link {
                padding: 1rem;
                font-size: 1rem;
            }

            .city-stations__grid {
                grid-template-columns: 1fr;
            }

            .location-groups-detail__grid {
                gap: 1.5rem;
            }

            .location-group-detail-card {
                padding: 1.5rem;
            }

            .location-group-detail-card__header {
                flex-direction: column;
                text-align: center;
                gap: 0.75rem;
            }

            .city-station-card {
                flex-direction: column;
                text-align: center;
            }

            .city-station-card__icon {
                width: 2.5rem;
                height: 2.5rem;
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .city-content {
                padding: 1rem;
                border-radius: 1rem;
            }

            .location-groups-nav__grid {
                gap: 0.5rem;
            }

            .location-group-nav-link {
                padding: 0.875rem;
                font-size: 0.95rem;
            }

            .location-group-detail-card {
                padding: 1rem;
            }

            .location-group-detail-card__title {
                font-size: 1.25rem;
            }

            .location-group-detail-card__map-container iframe {
                height: 300px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Плавный скролл для навигационных ссылок
            const navLinks = document.querySelectorAll('.location-group-nav-link[href^="#"]');

            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    const targetId = this.getAttribute('href').substring(1);
                    const targetElement = document.getElementById(targetId);

                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
</div>